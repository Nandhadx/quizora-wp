(function ($) {
    const initGalleryPopup = $scope => {
        if (!$.fn.magnificPopup) {
            return;
        }

        $scope.find('.gallery-img').off('click');

        $scope.find('.gallery-items').each(function () {
            const $gallery = $(this);

            if ($gallery.data('magnificPopup')) {
                $gallery.magnificPopup('destroy');
            }

            $gallery.magnificPopup({
                delegate: '.gallery-img',
                type: 'image',
                gallery: {
                    enabled: true,
                    navigateByImgClick: true,
                    preload: [0, 1]
                },
                closeOnContentClick: true,
                midClick: true
            });
        });
    };

    const initLogoTicker = ($scope, isEditMode) => {
        $scope.find('.ndxstudio-logo-ticker-holder').each(function () {
            const holder = this;
            const settings = JSON.parse(holder.dataset.settings || '{}').logoTicker || {};
            const delay = parseInt(settings.autoplaySpeed || 2500, 10);
            const speed = parseInt(settings.speed || 500, 10);
            const sections = [];
            const wrapper = holder.querySelector('.ndxstudio-animation-wrapper');
            const holderStyles = window.getComputedStyle(holder);
            const configuredWidth = holderStyles.getPropertyValue('--ndxstudio-logo-ticker-width').trim();
            const configuredHeight = holderStyles.getPropertyValue('--ndxstudio-logo-ticker-height').trim();
            const hasConfiguredWidth = configuredWidth !== '' && configuredWidth !== 'auto';
            const hasConfiguredHeight = configuredHeight !== '' && configuredHeight !== 'auto';

            clearTimeout(holder.queueTimeout);
            holder.activeSection = -1;
            holder.paused = false;

            holder.style.overflow = 'visible';
            holder.style.maxHeight = 'none';

            if (wrapper) {
                wrapper.style.overflow = 'visible';
                wrapper.style.maxHeight = 'none';
                wrapper.style.flexDirection = 'initial';
                wrapper.style.webkitMaskImage = 'none';
                wrapper.style.maskImage = 'none';
            }

            holder.querySelectorAll('.ndxstudio-logo-ticker-section').forEach(section => {
                const stack = section.querySelector('.ndxstudio-logo-ticker-items');
                const items = Array.from(section.querySelectorAll('.ndxstudio-logo-ticker-entry'));

                if (!stack || items.length === 0) {
                    return;
                }

                const setupSection = retry => {
                    if ((section.offsetWidth === 0 || section.offsetHeight === 0) && isEditMode && retry < 10) {
                        window.setTimeout(() => setupSection(retry + 1), 250);
                        return;
                    }

                    section.style.position = 'relative';
                    section.style.overflow = 'hidden';
                    section.style.flex = '0 0 auto';

                    stack.style.display = 'flex';
                    stack.style.flexDirection = 'column';
                    stack.style.willChange = 'transform';
                    stack.style.transition = `transform ${speed}ms ease`;

                    items.forEach(item => {
                        item.style.flex = '0 0 auto';

                        const logoItem = item.querySelector('.ndxstudio-animation-item.logo-ticker-item');
                        const link = item.querySelector('.ndxstudio-animation-logo-ticker-link');
                        const media = item.querySelector('.ndxstudio-animation-logo-ticker-media');
                        const image = item.querySelector('img');

                        item.style.width = '100%';

                        if (logoItem) {
                            logoItem.style.display = 'flex';
                            logoItem.style.alignItems = 'center';
                            logoItem.style.justifyContent = 'center';
                            logoItem.style.width = '100%';
                            logoItem.style.padding = '0';
                        }

                        if (link) {
                            link.style.display = 'flex';
                            link.style.alignItems = 'center';
                            link.style.justifyContent = 'center';
                            link.style.width = '100%';
                            link.style.height = '100%';
                        }

                        if (media) {
                            media.style.display = 'flex';
                            media.style.alignItems = 'center';
                            media.style.justifyContent = 'center';
                            media.style.width = '100%';
                            media.style.height = '100%';
                        }

                        if (image) {
                            image.style.maxWidth = '100%';
                            image.style.maxHeight = '100%';
                            image.style.objectFit = 'contain';
                            image.style.width = hasConfiguredWidth ? '100%' : 'auto';
                            image.style.height = hasConfiguredHeight ? '100%' : 'auto';
                        }
                    });

                    const setPosition = (index, instant = false, attempt = 0) => {
                        const item = items[index] || items[0];
                        const itemRect = item.getBoundingClientRect();
                        const itemWidth = Math.ceil(item.offsetWidth || itemRect.width);
                        const itemHeight = Math.ceil(item.offsetHeight || itemRect.height);

                        if ((!itemWidth && !hasConfiguredWidth) || (!itemHeight && !hasConfiguredHeight)) {
                            if (attempt < 12) {
                                window.setTimeout(() => setPosition(index, instant, attempt + 1), 120);
                            }
                            return;
                        }

                        items.forEach((entry, entryIndex) => {
                            entry.classList.toggle('active', entryIndex === index);
                        });

                        const sectionWidth = hasConfiguredWidth ? configuredWidth : `${itemWidth}px`;
                        const sectionHeight = hasConfiguredHeight ? configuredHeight : `${itemHeight}px`;

                        section.style.width = sectionWidth;
                        section.style.minWidth = sectionWidth;
                        section.style.height = sectionHeight;
                        section.style.minHeight = sectionHeight;
                        stack.style.width = sectionWidth;
                        stack.style.transition = instant ? 'none' : `transform ${speed}ms ease`;
                        stack.style.transform = `translateY(-${item.offsetTop}px)`;

                        if (instant) {
                            window.requestAnimationFrame(() => {
                                stack.style.transition = `transform ${speed}ms ease`;
                            });
                        }
                    };

                    const controller = {
                        index: 0,
                        count: items.length,
                        refresh(instant = true) {
                            setPosition(this.index, instant);
                        },
                        next() {
                            if (this.count <= 1) {
                                return;
                            }

                            this.index = (this.index + 1) % this.count;
                            setPosition(this.index);
                        }
                    };

                    controller.refresh(true);
                    window.requestAnimationFrame(() => controller.refresh(true));

                    section.querySelectorAll('img').forEach(image => {
                        if (image.complete) {
                            controller.refresh(true);
                            return;
                        }

                        image.addEventListener('load', () => controller.refresh(true), { once: true });
                    });

                    window.addEventListener('resize', () => controller.refresh(true));

                    sections.push(controller);
                };

                setupSection(0);
            });

            $(holder).find('.ndxstudio-logo-ticker-section').off('.ndxstudioLogoTicker');

            if (settings.pauseOnHover) {
                $(holder).find('.ndxstudio-logo-ticker-section').on('mouseenter.ndxstudioLogoTicker', function () {
                    holder.paused = true;
                    clearTimeout(holder.queueTimeout);
                }).on('mouseleave.ndxstudioLogoTicker', function () {
                    holder.paused = false;
                    holder.resumeQueue?.();
                });
            }

            const queueNext = nextDelay => {
                clearTimeout(holder.queueTimeout);

                holder.queueTimeout = window.setTimeout(() => {
                    if (holder.paused || !settings.autoplay || sections.length === 0) {
                        return;
                    }

                    const eligible = sections
                        .map((section, index) => (section.count > 1 ? index : -1))
                        .filter(index => index !== -1);

                    if (eligible.length === 0) {
                        return;
                    }

                    const nextSection = (holder.activeSection + 1 + eligible.length) % eligible.length;
                    const sectionIndex = eligible[nextSection];

                    sections[sectionIndex].next();
                    holder.activeSection = nextSection;
                    queueNext(delay + speed);
                }, nextDelay);
            };

            holder.resumeQueue = () => {
                if (!settings.autoplay || sections.length === 0 || holder.paused) {
                    return;
                }

                queueNext(delay);
            };

            holder.resumeQueue();
        });
    };

    const ndxstudioAnimationWidgetHandler = function ($scope, $) {
        const isEditMode = typeof elementorFrontend !== 'undefined' && elementorFrontend.isEditMode();

        initLogoTicker($scope, isEditMode);

        const $horizontalMarquee = $scope.find('.ndxstudio-animation-holder:not(.vertical):not(.ndxstudio-logo-ticker-holder) .ndxstudio-animation-wrapper div[class*="-marqee"]');
        const horizontalWidth = $horizontalMarquee.width();

        $horizontalMarquee.css({
            '--ndxstudio-marque-width': `${horizontalWidth}px`,
            '--ndxstudio-marque-Margin-Width': `-${horizontalWidth}px`
        });

        const $verticalWrapper = $scope.find('.ndxstudio-animation-holder.vertical:not(.ndxstudio-logo-ticker-holder) .ndxstudio-animation-wrapper');
        const $verticalMarquee = $scope.find('.ndxstudio-animation-holder.vertical:not(.ndxstudio-logo-ticker-holder) .ndxstudio-animation-wrapper div[class*="-marqee"]');
        const verticalHeight = $verticalMarquee.height();

        $verticalMarquee.css({ '--ndxstudio-marque-Margin-height': `-${verticalHeight}px` });
        $verticalWrapper.css({ '--ndxstudio-marque-height': `${verticalHeight}px` });

        initGalleryPopup($scope);
    };

    $(window).on('elementor/frontend/init', function () {
        elementorFrontend.hooks.addAction('frontend/element_ready/ndxstudio-animation.default', ndxstudioAnimationWidgetHandler);
    });
})(jQuery);