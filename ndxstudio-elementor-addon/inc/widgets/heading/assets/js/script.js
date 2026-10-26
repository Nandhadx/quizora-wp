(function ($) {

    const ndxstudioHeadingWidgetHandler = function ($scope, $) {

        const $holders = $scope.find('.ndxstudio-heading-holder');

        $holders.each(function () {

            const $holder = $(this);

            if ($holder.hasClass('ndxstudio-processed')) return;
            $holder.addClass('ndxstudio-processed');

            // Skip if no highlighted data
            const rawData = $holder.attr('data-highlighted');
            if (!rawData) return;

            let parsedData = [];
            try {
                parsedData = JSON.parse(rawData);
            } catch (e) {
                console.error('JSON parse error:', e);
                return;
            }

            const $headingTitle = $holder.find('.ndxstudio-heading-title');
            if (!$headingTitle.length) return;

            // Store original HTML
            let originalHTML = $headingTitle.data('original-html');
            if (!originalHTML) {
                originalHTML = $headingTitle.html();
                $headingTitle.data('original-html', originalHTML);
            }

            const tempDiv = $('<div>').html(originalHTML);
            const childNodes = tempDiv[0].childNodes;

            let finalHTMLParts = [];
            let wordIndex = 0;
            let stackConfigs = [];
            let maxPosition = 0;

            parsedData.forEach(item => {
                const pos = parseInt(item.word_position || 0);
                if (pos > maxPosition) maxPosition = pos;
            });

            Array.from(childNodes).forEach(function (node) {

                if (node.nodeType === 3) { // Text node
                    let text = (node.nodeValue || '').trim();
                    if (!text) {
                        finalHTMLParts.push(node.nodeValue || '');
                        return;
                    }

                    const words = text.split(/\s+/);

                    words.forEach((word, idx) => {
                        wordIndex++;

                        const matches = parsedData.filter(item => parseInt(item.word_position) === wordIndex);

                        if (matches.length > 0) {
                            matches.forEach((item) => {
                                stackConfigs.push(item);

                                const texts = item.texts || [];
                                let stackHTML = `<span class="ndxstudio-stack-wrapper"><span class="ndxstudio-stack-inner">`;

                                texts.forEach((txt) => {
                                    stackHTML += `<span class="ndxstudio-word">`;

                                    // ✅ Only add transition-delay if letter split is enabled
                                    // const shouldSplitLetters = $holder.closest('.elementor-widget-ndxstudio-heading').hasClass('ndxstudio-letter-split-enabled') || 
                                    //                           $scope.hasClass('ndxstudio-letter-split-enabled');

                                    const characters = txt.split('');
                                    characters.forEach((char, j) => {
                                        if (shouldSplitLetters) {
                                            stackHTML += `<span class="ndxstudio-split-heading-letter" style="transition-delay:${(j * 0.05).toFixed(2)}s">${char}</span>`;
                                        } else {
                                            stackHTML += `<span class="ndxstudio-split-heading-letter">${char}</span>`;
                                        }
                                    });

                                    stackHTML += `</span>`;
                                });

                                stackHTML += `</span></span>`;

                                finalHTMLParts.push(stackHTML);
                                finalHTMLParts.push(' ');

                                // Push original word aside
                                finalHTMLParts.push(word);
                                finalHTMLParts.push(' ');
                            });
                        } else {
                            finalHTMLParts.push(word);
                            finalHTMLParts.push(' ');
                        }
                    });

                } else if (node.nodeType === 1) {
                    finalHTMLParts.push(node.outerHTML);
                    finalHTMLParts.push(' ');
                }
            });

            // Append at end if position > total words
            if (maxPosition > wordIndex) {
                const remainingMatches = parsedData.filter(item => parseInt(item.word_position) > wordIndex);
                remainingMatches.forEach((item) => {
                    stackConfigs.push(item);

                    const texts = item.texts || [];
                    let stackHTML = `<span class="ndxstudio-stack-wrapper"><span class="ndxstudio-stack-inner">`;

                    texts.forEach((txt) => {
                        stackHTML += `<span class="ndxstudio-word">`;
                        const characters = txt.split('');
                        characters.forEach((char) => {
                            stackHTML += `<span class="ndxstudio-split-heading-letter">${char}</span>`;
                        });
                        stackHTML += `</span>`;
                    });

                    stackHTML += `</span></span>`;

                    finalHTMLParts.push(stackHTML);
                    finalHTMLParts.push(' ');
                });
            }

            $headingTitle.html(finalHTMLParts.join('').trim());

            // ====================== LETTER ANIMATION ======================
            // Only trigger staggered animation if letter split is enabled
            const shouldAnimateLetters = $holder.closest('.elementor-widget-ndxstudio-heading').hasClass('ndxstudio-letter-split-enabled') || 
                                         $scope.hasClass('ndxstudio-letter-split-enabled');

            if (shouldAnimateLetters) {
                setTimeout(() => {
                    $headingTitle.find('.ndxstudio-split-heading-letter').addClass('ndxstudio-letter-animate');
                }, 50);
            }

            // ====================== STACK ANIMATION ======================
            $headingTitle.find('.ndxstudio-stack-inner').each(function (i) {

                const $inner = $(this);
                const $wrapper = $inner.parent('.ndxstudio-stack-wrapper');
                const $words = $inner.find('.ndxstudio-word');

                if ($words.length === 0) return;

                const config = stackConfigs[i] || {};
                const delay = parseInt(config.delay) || 3000;

                const wordHeight = $words.eq(0).outerHeight(true) || 60;

                $wrapper.css({
                    height: wordHeight + 'px',
                    overflow: 'hidden',
                    display: 'inline-block',
                    verticalAlign: 'top'
                });

                let index = 0;

             let currentIndex = 0;

                const updateActiveClass = function () {
                    $words.removeClass('active');
                    $words.eq(currentIndex).addClass('active');
                };

                // Initial active class
                updateActiveClass();

                // Animation loop
                setInterval(() => {
                    currentIndex = (currentIndex + 1) % $words.length;

                    // Change transform
                    $inner.css('transform', `translateY(-${currentIndex * wordHeight}px)`);

                    // Update active class AFTER the slide (small delay for smoother feel)
                    setTimeout(updateActiveClass, 50);

                }, delay);
            });

        });
    };

    $(window).on('elementor/frontend/init', function () {
        elementorFrontend.hooks.addAction(
            'frontend/element_ready/ndxstudio-heading.default',
            ndxstudioHeadingWidgetHandler
        );
    });

})(jQuery);