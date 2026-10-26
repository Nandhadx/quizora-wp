#!/usr/bin/env python3
"""
HMS WordPress Theme & Plugin Framework Rebranding Tool
======================================================
Rebrands the whole HMS framework (hms, hms-child, hms-pro, hms-plus, hms-shop,
wedesigntech-elementor-addon, wedesigntech-portfolio) by replacing every
occurrence of the old brand with the new one in:

  * file contents   (PHP, CSS, JS, JSON, XML, SVG, .pot/.po, demo-import data, ...)
  * file names      (hms-pro.php  -> quizora-pro.php)
  * folder names    (hms-child/   -> quizora-child/)

Case is preserved automatically:

    hms -> quizora        Hms -> Quizora        HMS -> QUIZORA
    hms_pro -> quizora_pro     HMS_PRO_VERSION -> QUIZORA_PRO_VERSION
    wdthms -> ndxstudioquizora     HmsElementor -> QuizoraElementor

Safety features
---------------
  * Fixes PHP serialized strings (s:3:"hms"; -> s:7:"quizora";) so demo
    import data / customizer exports do not break when the new name has a
    different length than the old one.
  * Protects live demo URLs (e.g. https://wdthms.wpengine.com/about-us/) -
    host AND path - so remote demo images and links keep working.
    Edit EXCLUDE_PATTERNS to change this.
  * Binary files (images, fonts, .mo ...) are never blindly rewritten; font files
    (ttf/otf/woff/woff2/eot) get their internal names patched if fonttools is
    installed, other binaries that contain the old brand are reported.
  * Atomic writes, original encoding / BOM / line endings preserved.
  * Automatic backup, dry-run mode, restore mode, and a final verification
    pass that reports anything the old brand still appears in.
  * The .vscode folder (contains vendor SFTP credentials) is never touched.

Usage
-----
Put this script in the root of your framework folder (the folder that contains
hms/, hms-pro/, hms-plus/ ...) and run:

    python clone_framework.py --dry-run        # preview only, writes nothing
    python clone_framework.py                  # rebrand in place (with backup)
    python clone_framework.py --output ../out  # leave original untouched, write a rebranded copy
    python clone_framework.py --restore PATH   # restore from a backup folder

Configuration is done only in the CONFIGURATION block below.

Optional (for fixing the names stored INSIDE font files):
    pip install fonttools brotli
"""

from __future__ import annotations

import argparse
import concurrent.futures
import datetime
import io
import logging
import os
import re
import shutil
import struct
import sys
import tempfile
import threading
import time
from dataclasses import dataclass, field
from pathlib import Path
from typing import Dict, List, Optional, Set, Tuple

# =============================================================================
# CONFIGURATION – EDIT ONLY THIS BLOCK
# =============================================================================

# >>> Change these two lines to rebrand to something else <<<
NEW_BRAND = "quizora"      # replaces "hms"  (theme / product name)
NEW_COMPANY = "ndxstudio"   # replaces the vendor / company names

# OLD brand -> NEW brand.  Matching is case-insensitive and also matches inside
# larger words (hms_pro, HmsElementor, hms-shop ...).  The case style of every
# match is carried over to the replacement.
OLD_BRANDS: Dict[str, str] = {
    # CSS-class / function / option prefix "wdt" + product ("wdthms_...", ".wdthms-button").
    # Listed whole so it is not turned into "<company>hms" by the short "wdt" key.
    "wdthms": NEW_COMPANY + NEW_BRAND,

    # Theme / product.  Very short keys (<= SHORT_KEY_MAX_LEN) only match at the
    # START of a word, so random strings such as "U274uBMb4mm5hmSKNFf3C" or
    # "...chms_render" are never touched.
    "hms": NEW_BRAND,

    # Company names
    "wedesigntech": NEW_COMPANY,
    "wedesignthemes": NEW_COMPANY,   # (contains "designthemes" – listed so it is replaced whole)
    "designthemes": NEW_COMPANY,
    "buddhathemes": NEW_COMPANY,
    "venusweb": NEW_COMPANY,
    # Short prefix used in CSS classes / function names / options (wdt_init, .wdt-button ...)
    "wdt": NEW_COMPANY,

    # Vendor / author names found in headers, .pot files and docblocks
    "creative brahma": NEW_COMPANY,   # "Maintained by Creative Brahma"
    "iamdesigning": NEW_COMPANY,      # @author iamdesigning11

    # Leftovers copied from the vendor's OTHER products (wrong text domains).
    # Mapped to this product so translations and labels stay consistent.
    "designthemes-theme": NEW_BRAND,  # must stay before "designthemes" (longest wins anyway)
    "luvly": NEW_BRAND,               # 'luvly-pro' text domain in hms-pro
    "bigboss": NEW_BRAND,
}

# Keys this short (or shorter) only match when NOT preceded by a letter/digit.
SHORT_KEY_MAX_LEN = 4

# ---- E-mail addresses -------------------------------------------------------
# EVERY e-mail address found in text files is replaced with this one.
# Set to "" to disable.  Image names such as "chosen-sprite@2x.png" are NOT
# e-mails and are never touched.
EMAIL_REPLACEMENT = "admin@ndxstudio.com"

# Addresses to leave exactly as they are (case-insensitive).
EMAIL_KEEP: List[str] = [
    "info@codestarlive.com",   # third-party Codestar framework credit
]

# Relative folder prefixes where e-mails are left alone (brand replacement still
# happens there).  Example: ["hms-pro/cs-framework/"]
EMAIL_SKIP_PATHS: List[str] = []

# Regex patterns for text that must NEVER be changed, even if it contains a
# brand.  Matches are masked before replacement and restored afterwards.
EXCLUDE_PATTERNS: List[str] = [
    # Live demo server – the WHOLE url (host + path) stays exactly as is, so
    # demo-import images/links still resolve (e.g. .../wdt_services/corporate-finance/).
    # Handles plain and JSON-escaped (https:\/\/host\/path) forms.
    r"https?:(?:\\+/|/){2}wdt[A-Za-z0-9.-]*\.(?:wpengine|wpenginepowered)\.com"
    r"(?:(?:\\+/|/)[A-Za-z0-9._%+~=?&#-]*)*",
    # Bare demo host names (no scheme): wdthms.wpengine.com, wdthms.sftp.wpengine.com ...
    r"wdt[A-Za-z0-9.-]*\.(?:wpengine|wpenginepowered)\.com",
    # Demo video/assets bucket – whole URL, including JSON-escaped forms.
    r"wedesignthemes\.s3[A-Za-z0-9.-]*\.amazonaws\.com(?:(?:\\+/|/)[A-Za-z0-9._%+~-]*)*",
]

# Relative path prefixes (forward slashes) that are skipped entirely.
EXCLUDE_PATHS: List[str] = [
    # "hms-pro/cs-framework/",
]

# Directory names skipped wherever they appear.
EXCLUDE_DIRS: List[str] = [
    # "cs-framework",
]

# Exact file names that are never modified or renamed.
EXCLUDE_FILES: List[str] = [
    # "backup.php",
]

# =============================================================================
# INTERNAL SETTINGS (rarely need changing)
# =============================================================================

# Extensions that are always treated as binary (never opened as text).
BINARY_EXTENSIONS: Set[str] = {
    ".zip", ".exe", ".dll", ".so", ".dylib",
    ".jpg", ".jpeg", ".png", ".gif", ".webp", ".ico", ".bmp", ".tiff", ".tif",
    ".woff", ".woff2", ".ttf", ".otf", ".eot", ".cur",
    ".mp3", ".mp4", ".avi", ".mov", ".webm", ".mkv", ".wav", ".ogg",
    ".pdf", ".doc", ".docx", ".xls", ".xlsx", ".ppt", ".pptx",
    ".mo",  # compiled gettext
    ".pyc", ".pyo", ".class", ".jar",
    ".gz", ".tar", ".bz2", ".7z", ".rar",
}

# Directories skipped entirely.  NOTE: "vendor" and "backup" are deliberately
# NOT listed – frameworks such as Codestar ship real code in folders with
# those names.  (Our own backups are written outside the project folder.)
# ".vscode" holds sftp.json with live server credentials – never rewrite it.
SKIP_DIRS: Set[str] = {
    ".git", ".svn", ".hg", "node_modules", "__pycache__",
    ".idea", ".vscode", ".vs",
}

# This tool's own files – never touched.
SKIP_FILES: Set[str] = {"clone_framework.py", "clone_framework.log"}

MAX_TEXT_SIZE = 50 * 1024 * 1024  # skip text files larger than this
MAX_WORKERS = max(4, (os.cpu_count() or 4) * 2)

# =============================================================================
# CASE-PRESERVING REPLACEMENT ENGINE
# =============================================================================


def match_case(source: str, target: str) -> str:
    """Return ``target`` written in the capitalisation style of ``source``."""
    if not source or not target:
        return target
    if source.isupper():
        return target.upper()
    if source.islower():
        return target.lower()
    if source[0].isupper():
        # Title case (Hms).  Respect capitals the user typed in the
        # target itself (e.g. "QuizOra").
        if any(c.isupper() for c in target[1:]):
            return target[0].upper() + target[1:]
        return target[0].upper() + target[1:].lower()
    return target.lower()


# Matches the opening of a PHP serialized string:  s:7:"   or JSON-escaped  s:7:\"
_SERIAL_OPEN_B = re.compile(rb's:(\d+):(\\?)"')


class Replacer:
    """Case-preserving brand replacement with protected tokens and
    PHP-serialization awareness."""

    def __init__(self, brands: Dict[str, str], protect: List[str]):
        if not brands:
            raise ValueError("OLD_BRANDS is empty")
        self.map = {k.lower(): v for k, v in brands.items()}
        # Longest key first so overlapping keys resolve predictably.
        keys = sorted(self.map, key=len, reverse=True)
        parts = [
            (r"(?<![A-Za-z0-9])" if len(k) <= SHORT_KEY_MAX_LEN else "") + re.escape(k)
            for k in keys
        ]
        self.brand_re = re.compile("|".join(parts), re.IGNORECASE)

        # Byte patterns used to *report* brands inside binary files (ASCII,
        # UTF-16LE, UTF-16BE).  Very short keys are skipped (random false hits).
        bparts: List[bytes] = []
        for k in keys:
            if len(k) <= SHORT_KEY_MAX_LEN:
                continue
            kb = k.encode("ascii", errors="ignore")
            esc = [re.escape(bytes([c])) for c in kb]
            bparts.append(b"".join(esc))
            bparts.append(b"".join(e + b"\x00" for e in esc))
            bparts.append(b"".join(b"\x00" + e for e in esc))
        self.binary_re = re.compile(b"|".join(bparts), re.IGNORECASE) if bparts else None
        self.protect_res: List[re.Pattern] = []
        for pat in protect:
            try:
                self.protect_res.append(re.compile(pat, re.IGNORECASE))
            except re.error as exc:
                raise ValueError(f"Invalid EXCLUDE_PATTERNS entry {pat!r}: {exc}") from exc
        self._token = "\x00PROT{}\x00"  # NUL can't appear in text files we process

        # ---- e-mail handling ------------------------------------------------
        self.email_target = EMAIL_REPLACEMENT.strip()
        self.email_keep = {e.strip().lower() for e in EMAIL_KEEP} | {self.email_target.lower()}
        self.email_skip = [p.replace("\\", "/").strip("/") for p in EMAIL_SKIP_PATHS if p.strip("/\\ ")]
        self.root: Optional[Path] = None
        self.email_re = re.compile(
            r"(?<![A-Za-z0-9._%+-])[A-Za-z0-9._%+-]+@[A-Za-z0-9-]+(?:\.[A-Za-z0-9-]+)*"
            r"\.(?!(?:png|jpe?g|gif|svg|webp|ico|bmp|css|scss|less|js|json|php|html?|xml|map|"
            r"woff2?|ttf|eot|otf|txt|md|pot?|mo)\b)[A-Za-z]{2,}\b"
        ) if self.email_target else None

    def emails_for(self, path: Path) -> bool:
        """Should e-mails be replaced in this file?"""
        if self.email_re is None:
            return False
        if self.root is not None and self.email_skip:
            try:
                rel = path.relative_to(self.root).as_posix()
            except ValueError:
                return True
            if any(rel == p or rel.startswith(p + "/") for p in self.email_skip):
                return False
        return True

    def _hit(self, text: str, emails: bool) -> bool:
        return bool(self.brand_re.search(text) or (emails and self.email_re and self.email_re.search(text)))

    def _replace_emails(self, text: str) -> Tuple[str, int]:
        n = 0

        def sub(m: re.Match) -> str:
            nonlocal n
            if m.group(0).lower() in self.email_keep:
                return m.group(0)
            n += 1
            return self.email_target

        return self.email_re.sub(sub, text), n

    # ---- plain replacement (no serialization handling) --------------------
    def replace(self, text: str, emails: bool = True) -> Tuple[str, int]:
        if not text:
            return text, 0

        # 0. e-mail addresses first (so "x@wedesigntech.com" becomes the admin address
        #    even though it contains a brand / protected host)
        n_email = 0
        if emails and self.email_re is not None:
            text, n_email = self._replace_emails(text)

        saved: List[str] = []

        def mask(m: re.Match) -> str:
            saved.append(m.group(0))
            return self._token.format(len(saved) - 1)

        masked = text
        for rx in self.protect_res:
            masked = rx.sub(mask, masked)

        count = 0

        def sub(m: re.Match) -> str:
            nonlocal count
            count += 1
            return match_case(m.group(0), self.map[m.group(0).lower()])

        result = self.brand_re.sub(sub, masked)

        if saved and count:
            result = re.sub(
                r"\x00PROT(\d+)\x00", lambda m: saved[int(m.group(1))], result
            )
        elif saved:
            return text, n_email
        return result, count + n_email

    # ---- replacement that keeps PHP serialized lengths correct ------------
    def replace_with_serialization(self, text: str, encoding: str,
                                   emails: bool = True) -> Tuple[str, int]:
        """
        Like ``replace`` but rewrites the declared length of PHP serialized
        strings (including serialized data nested inside other serialized
        strings):

            s:3:"hms";  ->  s:7:"quizora";

        Works on bytes so declared lengths (which are byte counts) are exact.
        Only strings whose declared length really matches are touched.
        """
        if "s:" not in text or not self._hit(text, emails):
            return self.replace(text, emails)
        data = text.encode(encoding)
        out, total = self._replace_bytes(data, encoding, emails)
        return out.decode(encoding), total

    def _replace_plain_bytes(self, seg: bytes, encoding: str,
                             emails: bool = True) -> Tuple[bytes, int]:
        new, n = self.replace(seg.decode(encoding), emails)
        return (new.encode(encoding) if n else seg), n

    def _replace_bytes(self, data: bytes, encoding: str,
                       emails: bool = True) -> Tuple[bytes, int]:
        out: List[bytes] = []
        total = 0
        pos = 0   # start of text not yet emitted
        scan = 0
        n_data = len(data)

        while True:
            m = _SERIAL_OPEN_B.search(data, scan)
            if not m:
                break
            declared = int(m.group(1))
            esc = m.group(2)                      # b"" or b"\\"
            start = m.end()
            end = start + declared
            closing = esc + b'";'
            if end > n_data or not data.startswith(closing, end):
                scan = m.end()                    # not a real serialized string
                continue

            content = data[start:end]
            if not self._hit(content.decode(encoding, errors="replace"), emails):
                scan = end + len(closing)
                continue

            # emit untouched/plain text before this string
            before, nb = self._replace_plain_bytes(data[pos:m.start()], encoding, emails)
            total += nb
            out.append(before)

            # recurse: the content may itself be serialized data
            new_content, n = self._replace_bytes(content, encoding, emails)
            total += n
            out.append(b"s:%d:%s\"" % (len(new_content), esc))
            out.append(new_content)
            out.append(closing)

            pos = scan = end + len(closing)

        tail, nt = self._replace_plain_bytes(data[pos:], encoding, emails)
        total += nt
        out.append(tail)
        return b"".join(out), total


# =============================================================================
# FILE / DIRECTORY HELPERS
# =============================================================================


def is_binary_ext(path: Path) -> bool:
    return path.suffix.lower() in BINARY_EXTENSIONS


def looks_binary(raw: bytes) -> bool:
    return b"\x00" in raw[:8192]


def should_skip_dir(name: str) -> bool:
    return name in SKIP_DIRS or name in EXCLUDE_DIRS


def should_skip_file(name: str) -> bool:
    return name in SKIP_FILES or name in EXCLUDE_FILES


def rel_posix(path: Path, root: Path) -> str:
    try:
        return path.relative_to(root).as_posix()
    except ValueError:
        return path.as_posix()


def is_excluded_path(path: Path, root: Path) -> bool:
    rel = rel_posix(path, root)
    for prefix in EXCLUDE_PATHS:
        p = prefix.replace("\\", "/").strip("/")
        if p and (rel == p or rel.startswith(p + "/")):
            return True
    return any(part in EXCLUDE_DIRS for part in Path(rel).parts)


def atomic_write(path: Path, data: bytes) -> None:
    """Write via a temp file in the same folder, keeping permissions."""
    fd, tmp = tempfile.mkstemp(dir=str(path.parent), prefix=".rebrand_", suffix=".tmp")
    try:
        with os.fdopen(fd, "wb") as fh:
            fh.write(data)
        try:
            shutil.copymode(path, tmp)
        except OSError:
            pass
        os.replace(tmp, path)
    except BaseException:
        try:
            os.unlink(tmp)
        except OSError:
            pass
        raise


# =============================================================================
# FONT FILES (names stored INSIDE the binary: family / full name / copyright ...)
# =============================================================================

FONT_EXTS: Set[str] = {".ttf", ".otf", ".woff", ".woff2"}
SCAN_SKIP_EXTS: Set[str] = {
    ".png", ".jpg", ".jpeg", ".gif", ".webp", ".ico", ".bmp", ".tif", ".tiff", ".cur",
    ".mp3", ".mp4", ".webm", ".avi", ".mov", ".mkv", ".wav", ".ogg",
}


class FontToolsMissing(Exception):
    pass


def patch_sfnt(data: bytes, rp: "Replacer") -> Tuple[bytes, int]:
    """Rewrite brand names inside a TTF/OTF/WOFF/WOFF2 font:
         * the 'name' table (family, full name, copyright ...)
         * glyph names (e.g. "hms-arrow-left" in the 'post' table)
    Returns (new_bytes, replacements); unchanged data if nothing matched."""
    try:
        from fontTools.ttLib import TTFont
    except ImportError as exc:
        raise FontToolsMissing from exc

    font = TTFont(io.BytesIO(data), recalcBBoxes=False, recalcTimestamp=False)
    flavor = font.flavor

    # --- glyph names present?  (needs a full structural rewrite) ----------
    glyph_hit = any(rp.replace(g)[1] for g in font.getGlyphOrder())
    if glyph_hit:
        xml_buf = io.BytesIO()
        font.saveXML(xml_buf)
        xml_text = xml_buf.getvalue().decode("utf-8")
        new_xml, total = rp.replace(xml_text)
        if not total:
            return data, 0
        rebuilt = TTFont(None, recalcBBoxes=False, recalcTimestamp=False)
        rebuilt.importXML(io.BytesIO(new_xml.encode("utf-8")))
        rebuilt.flavor = flavor
        out = io.BytesIO()
        rebuilt.save(out)
        return out.getvalue(), total

    # --- only the name table -------------------------------------------------
    if "name" not in font:
        return data, 0
    total = 0
    for rec in font["name"].names:
        try:
            text = rec.toUnicode()
        except Exception:  # noqa: BLE001
            continue
        new, n = rp.replace(text)
        if n:
            rec.string = new
            total += n
    if not total:
        return data, 0
    buf = io.BytesIO()
    font.save(buf)
    return buf.getvalue(), total


def patch_eot(data: bytes, rp: "Replacer") -> Tuple[bytes, int]:
    """Rewrite brand names in an (uncompressed) EOT file: the four name
    strings in the EOT header AND the embedded TrueType font."""
    if len(data) < 82 or struct.unpack_from("<H", data, 34)[0] != 0x504C:
        raise ValueError("not a valid EOT file")
    eot_size, font_size, version, flags = struct.unpack_from("<IIII", data, 0)
    compressed = bool(flags & 0x4)
    font_start = len(data) - font_size
    if font_start < 82:
        raise ValueError("corrupt EOT header")

    # Four name fields: Family, Style, Version, Full  (each: u16 size + UTF-16LE,
    # separated by u16 padding)
    pos = 82
    fields: List[bytes] = []
    pads: List[bytes] = []
    for i in range(4):
        size = struct.unpack_from("<H", data, pos)[0]
        pos += 2
        fields.append(data[pos:pos + size])
        pos += size
        if i < 3:
            pads.append(data[pos:pos + 2])
            pos += 2
    rest = data[pos:font_start]  # padding / root string / etc. – kept verbatim

    total = 0
    new_fields = []
    for raw in fields:
        text = raw.decode("utf-16-le", errors="replace")
        new, n = rp.replace(text)
        total += n
        new_fields.append(new.encode("utf-16-le") if n else raw)

    if compressed:
        if total:
            raise ValueError("compressed (MTX) EOT contains the brand but cannot be edited")
        return data, 0  # nothing detectable in the header; font data is opaque

    font_data = data[font_start:]
    xored = bool(flags & 0x10000000)
    if xored:
        font_data = bytes(b ^ 0x50 for b in font_data)
    new_font, nf = patch_sfnt(font_data, rp)
    total += nf
    if not total:
        return data, 0
    if nf and xored:
        new_font = bytes(b ^ 0x50 for b in new_font)

    out = bytearray(data[:80])
    out += data[80:82]
    for i, f in enumerate(new_fields):
        if i:
            out += pads[i - 1]
        out += struct.pack("<H", len(f)) + f
    out += rest
    out += new_font

    struct.pack_into("<I", out, 0, len(out))                  # EOTSize
    struct.pack_into("<I", out, 4, len(new_font))             # FontDataSize
    if nf:
        try:  # keep CheckSumAdjustment in sync with the embedded font
            from fontTools.ttLib import TTFont
            plain = bytes(b ^ 0x50 for b in new_font) if xored else new_font
            adj = TTFont(io.BytesIO(plain), lazy=True)["head"].checkSumAdjustment
            struct.pack_into("<I", out, 60, adj)
        except Exception:  # noqa: BLE001
            pass
    return bytes(out), total


# =============================================================================
# STATISTICS & LOGGING
# =============================================================================


@dataclass
class Stats:
    files_scanned: int = 0
    files_modified: int = 0
    files_renamed: int = 0
    folders_renamed: int = 0
    content_replacements: int = 0
    skipped_binary: int = 0
    skipped_large: int = 0
    fonts_patched: int = 0
    errors: int = 0
    font_warnings: List[str] = field(default_factory=list)
    binary_with_brand: List[str] = field(default_factory=list)
    leftovers: List[str] = field(default_factory=list)
    lock: threading.Lock = field(default_factory=threading.Lock, repr=False)

    def inc(self, attr: str, amount: int = 1) -> None:
        with self.lock:
            setattr(self, attr, getattr(self, attr) + amount)

    def add(self, attr: str, item: str) -> None:
        with self.lock:
            getattr(self, attr).append(item)


def setup_logging(log_path: Path, verbose: bool) -> None:
    logging.basicConfig(
        level=logging.DEBUG if verbose else logging.INFO,
        format="%(asctime)s [%(levelname)s] %(message)s",
        datefmt="%H:%M:%S",
        handlers=[
            logging.FileHandler(log_path, mode="w", encoding="utf-8"),
            logging.StreamHandler(sys.stdout),
        ],
        force=True,
    )


# =============================================================================
# CORE PROCESSING
# =============================================================================


def decode_text(raw: bytes) -> Tuple[Optional[str], str]:
    """Decode bytes as UTF-8 (BOM-safe) falling back to latin-1."""
    try:
        return raw.decode("utf-8"), "utf-8"
    except UnicodeDecodeError:
        return raw.decode("latin-1"), "latin-1"


def process_file(path: Path, rp: Replacer, stats: Stats, dry_run: bool) -> None:
    stats.inc("files_scanned")
    try:
        if path.is_symlink():
            return
        size = path.stat().st_size
        if size > MAX_TEXT_SIZE:
            stats.inc("skipped_large")
            return

        raw = path.read_bytes()

        # ---- binary: only font files are patched; others are just reported ----
        if is_binary_ext(path) or looks_binary(raw):
            stats.inc("skipped_binary")
            ext = path.suffix.lower()
            data = raw
            try:
                if ext in FONT_EXTS:
                    data, n = patch_sfnt(raw, rp)
                elif ext == ".eot":
                    data, n = patch_eot(raw, rp)
                else:
                    n = 0
            except FontToolsMissing:
                if not any("fonttools" in w for w in stats.font_warnings):
                    stats.add("font_warnings",
                              "Font files not checked – run:  pip install fonttools brotli")
                n = 0
            except Exception as exc:  # noqa: BLE001
                stats.add("font_warnings", f"{path.name}: could not patch ({exc})")
                n = 0
            if n and data != raw:
                stats.inc("fonts_patched")
                stats.inc("content_replacements", n)
                if dry_run:
                    logging.info("[DRY-RUN] would patch font names in %s", path)
                else:
                    atomic_write(path, data)
                    logging.debug("patched font names in %s", path)
            if (ext not in SCAN_SKIP_EXTS and rp.binary_re is not None
                    and rp.binary_re.search(data)):
                stats.add("binary_with_brand", str(path))
            return

        text, enc = decode_text(raw)
        new_text, count = rp.replace_with_serialization(text, enc, rp.emails_for(path))
        if count == 0 or new_text == text:
            return

        stats.inc("content_replacements", count)
        stats.inc("files_modified")

        if dry_run:
            logging.info("[DRY-RUN] would modify %s (%d replacements)", path, count)
            return

        atomic_write(path, new_text.encode(enc))
        logging.debug("modified %s (%d replacements)", path, count)

    except Exception as exc:  # noqa: BLE001
        stats.inc("errors")
        logging.warning("Error processing %s: %s", path, exc)


def rename_path(path: Path, rp: Replacer, stats: Stats, dry_run: bool, is_dir: bool) -> None:
    new_name, count = rp.replace(path.name, emails=False)
    if count == 0 or new_name == path.name:
        return
    target = path.with_name(new_name)
    if target.exists():
        logging.warning("Target exists, not renaming: %s -> %s", path, target)
        stats.inc("errors")
        return
    if not dry_run:
        try:
            path.rename(target)
        except OSError as exc:
            logging.warning("Rename failed %s -> %s: %s", path, target, exc)
            stats.inc("errors")
            return
    stats.inc("folders_renamed" if is_dir else "files_renamed")
    logging.debug("%srenamed %s: %s -> %s", "[DRY-RUN] " if dry_run else "",
                  "folder" if is_dir else "file", path.name, new_name)


def collect_paths(root: Path, self_path: Optional[Path]) -> Tuple[List[Path], List[Path]]:
    """Return (dirs deepest-first, files)."""
    dirs: List[Path] = []
    files: List[Path] = []
    for dirpath, dirnames, filenames in os.walk(root, topdown=True, followlinks=False):
        current = Path(dirpath)
        kept = []
        for d in dirnames:
            if should_skip_dir(d):
                logging.debug("skip dir %s", current / d)
                continue
            if is_excluded_path(current / d, root):
                continue
            kept.append(d)
        dirnames[:] = kept

        for fname in filenames:
            fpath = current / fname
            if should_skip_file(fname) or is_excluded_path(fpath, root):
                continue
            if self_path is not None and fpath.resolve() == self_path:
                continue
            files.append(fpath)

        if current != root:
            dirs.append(current)

    dirs.sort(key=lambda p: len(p.parts), reverse=True)
    return dirs, files


def process_tree(root: Path, rp: Replacer, stats: Stats, dry_run: bool,
                 workers: int, self_path: Optional[Path]) -> None:
    logging.info("Scanning %s ...", root)
    dirs, files = collect_paths(root, self_path)
    logging.info("Found %d folders and %d files", len(dirs), len(files))

    # 1. contents (parallel)
    logging.info("Rewriting file contents ...")
    with concurrent.futures.ThreadPoolExecutor(max_workers=workers) as ex:
        list(ex.map(lambda f: process_file(f, rp, stats, dry_run), files))

    # 2. rename files, then 3. folders deepest-first
    logging.info("Renaming files ...")
    for f in files:
        if f.exists():
            rename_path(f, rp, stats, dry_run, is_dir=False)
    logging.info("Renaming folders ...")
    for d in dirs:
        if d.exists():
            rename_path(d, rp, stats, dry_run, is_dir=True)


def verify_tree(root: Path, rp: Replacer, stats: Stats, self_path: Optional[Path]) -> None:
    """Re-scan after the run; anything still containing the old brand
    (outside protected text) is reported."""
    dirs, files = collect_paths(root, self_path)
    for d in dirs:
        if rp.replace(d.name, emails=False)[1]:
            stats.add("leftovers", f"[folder name] {d}")
    for f in files:
        if rp.replace(f.name, emails=False)[1]:
            stats.add("leftovers", f"[file name]   {f}")
        try:
            if f.is_symlink() or is_binary_ext(f):
                continue
            raw = f.read_bytes()
            if looks_binary(raw):
                continue
            text, _ = decode_text(raw)
            if rp.replace(text, rp.emails_for(f))[1]:
                stats.add("leftovers", f"[content]     {f}")
        except Exception:  # noqa: BLE001
            pass


# =============================================================================
# BACKUP / RESTORE / CLONE
# =============================================================================


def _ignore_own(_dir: str, names: List[str]) -> List[str]:
    return [n for n in names if n in SKIP_FILES]


def create_backup(root: Path, backup_root: Path) -> Path:
    stamp = datetime.datetime.now().strftime("%Y%m%d_%H%M%S")
    dest = backup_root / f"framework_backup_{stamp}"
    logging.info("Creating backup -> %s", dest)
    shutil.copytree(root, dest, symlinks=True, ignore=_ignore_own)
    logging.info("Backup complete.")
    return dest


def restore_backup(backup: Path, target: Path) -> None:
    if not backup.is_dir():
        raise FileNotFoundError(f"Backup not found: {backup}")
    logging.info("Restoring %s -> %s", backup, target)
    for item in target.iterdir():
        if item.name in SKIP_FILES:
            continue
        shutil.rmtree(item) if item.is_dir() and not item.is_symlink() else item.unlink()
    for item in backup.iterdir():
        dest = target / item.name
        if item.is_dir():
            shutil.copytree(item, dest, symlinks=True)
        else:
            shutil.copy2(item, dest)
    logging.info("Restore complete.")


# =============================================================================
# CLI & MAIN
# =============================================================================


def print_summary(stats: Stats, elapsed: float, dry_run: bool) -> None:
    print("\n" + "=" * 62)
    print("  REBRANDING SUMMARY" + ("  (DRY-RUN – nothing written)" if dry_run else ""))
    print("=" * 62)
    print(f"  Files scanned          : {stats.files_scanned}")
    print(f"  Files content-modified : {stats.files_modified}")
    print(f"  Content replacements   : {stats.content_replacements}")
    print(f"  Files renamed          : {stats.files_renamed}")
    print(f"  Folders renamed        : {stats.folders_renamed}")
    print(f"  Font files patched     : {stats.fonts_patched}")
    print(f"  Binary files skipped   : {stats.skipped_binary}")
    print(f"  Large files skipped    : {stats.skipped_large}")
    print(f"  Errors                 : {stats.errors}")
    print(f"  Elapsed                : {elapsed:.2f}s")
    print("=" * 62)
    for w in stats.font_warnings:
        print(f"  ⚠  {w}")
    if stats.binary_with_brand:
        print("  ℹ  Binary files that still contain an old brand (not modifiable):")
        for p in stats.binary_with_brand:
            print(f"       {p}")
    if stats.leftovers:
        print("  ⚠  Old brand still present in:")
        for p in stats.leftovers[:50]:
            print(f"       {p}")
    elif not dry_run and not stats.errors:
        print("  ✓  Verified: no old-brand text remains (except protected items).")
    print()


def parse_args() -> argparse.Namespace:
    ap = argparse.ArgumentParser(
        description="Rebrand the HMS WordPress theme/plugin framework (case-preserving).",
        formatter_class=argparse.RawDescriptionHelpFormatter,
        epilog=__doc__.split("Usage\n-----")[1] if "Usage\n-----" in (__doc__ or "") else "",
    )
    ap.add_argument("--dry-run", action="store_true", help="Preview only; write nothing.")
    ap.add_argument("--no-backup", action="store_true", help="Skip the automatic backup.")
    ap.add_argument("--restore", metavar="BACKUP_DIR", help="Restore from a backup folder.")
    ap.add_argument("--output", type=Path, metavar="DIR",
                    help="Copy the framework to DIR and rebrand the copy (original untouched).")
    ap.add_argument("--root", type=Path, help="Framework root (default: this script's folder).")
    ap.add_argument("--workers", type=int, default=MAX_WORKERS, help="Thread count.")
    ap.add_argument("--no-verify", action="store_true", help="Skip the final verification pass.")
    ap.add_argument("-v", "--verbose", action="store_true", help="Debug logging.")
    return ap.parse_args()


def main() -> int:
    args = parse_args()
    script = Path(__file__).resolve()
    root = (args.root or script.parent).resolve()
    if not root.is_dir():
        print(f"Error: not a directory: {root}", file=sys.stderr)
        return 1

    setup_logging(script.parent / "clone_framework.log", args.verbose)
    logging.info("Framework root : %s", root)

    if args.restore:
        try:
            restore_backup(Path(args.restore).resolve(), root)
            return 0
        except Exception as exc:  # noqa: BLE001
            logging.error("Restore failed: %s", exc)
            return 1

    try:
        rp = Replacer(OLD_BRANDS, EXCLUDE_PATTERNS)
    except ValueError as exc:
        logging.error("%s", exc)
        return 1

    for old, new in OLD_BRANDS.items():
        logging.info("Brand          : %s -> %s", old, new)

    work = root
    self_path: Optional[Path] = script

    # Clone mode
    if args.output:
        out = args.output.resolve()
        if out == root or root in out.parents:
            logging.error("--output must be outside the framework folder.")
            return 1
        if out.exists() and any(out.iterdir()):
            logging.error("--output folder exists and is not empty: %s", out)
            return 1
        if not args.dry_run:
            logging.info("Cloning -> %s", out)
            if out.exists():
                out.rmdir()
            shutil.copytree(root, out, symlinks=True, ignore=_ignore_own)
            work = out
            self_path = None
        else:
            logging.info("[DRY-RUN] would clone to %s", out)

    rp.root = work
    stats = Stats()
    start = time.perf_counter()

    # Backup (in-place mode only)
    if not args.output and not args.dry_run and not args.no_backup:
        backup_root = root.parent / "framework_backups"
        backup_root.mkdir(exist_ok=True)
        try:
            create_backup(root, backup_root)
        except Exception as exc:  # noqa: BLE001
            logging.error("Backup failed (%s) – aborting, nothing changed.", exc)
            return 1

    try:
        process_tree(work, rp, stats, args.dry_run, args.workers, self_path)
        if not args.dry_run and not args.no_verify:
            logging.info("Verifying ...")
            verify_tree(work, rp, stats, self_path)
    except KeyboardInterrupt:
        logging.warning("Interrupted. Use --restore to roll back if needed.")
        return 130
    except Exception as exc:  # noqa: BLE001
        logging.exception("Fatal error: %s", exc)
        return 1

    print_summary(stats, time.perf_counter() - start, args.dry_run)
    return 0 if not stats.errors and not stats.leftovers else 2


if __name__ == "__main__":
    sys.exit(main())
