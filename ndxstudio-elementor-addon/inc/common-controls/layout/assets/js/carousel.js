(function ($) {

    const ndxstudioCarouselWidgetHandler = function ($scope, $) {

        setTimeout(function () {

            const $carouselItem = $scope.find('.ndxstudio-carousel-holder');
            const $moduleId = $carouselItem.data('id');
            const $swiperItem = $carouselItem.find('.swiper');
            const $swiperUniqueId = $swiperItem.attr('id');
            const $swiperWrapper = $carouselItem.find('.swiper-wrapper');
            const $carouselSettings = $swiperItem.data('settings');

            if (!$carouselSettings) return;

            // Extract settings
            const $direction = $carouselSettings.direction || 'horizontal';
            const $effect = $carouselSettings.effect || 'default';
            const $free_mode = $effect === 'free_mode';
            const $slides_to_show = parseInt($carouselSettings.slides_to_show || 1);
            const $speed = parseInt($carouselSettings.speed || 400);
            const $autoplay = $carouselSettings.autoplay === 'yes';
            const $autoplay_speed = parseInt($carouselSettings.autoplay_speed || 20000);
            const $loop = $carouselSettings.loop === 'yes';
            const $centered_slides = $carouselSettings.centered_slides === 'yes';
            const $cursor_grab = $carouselSettings.cursor_grab === 'yes';
            const $pause_on_interaction = $carouselSettings.pause_on_interaction === 'yes';
            const $overflow_opacity = $carouselSettings.overflow_opacity === 'yes';
            const $use_external_pagination = $carouselSettings.use_external_pagination === 'yes';
            const $unequal_height_compatability = $carouselSettings.unequal_height_compatability === 'yes';
            const $space_between_gaps = $carouselSettings.space_between_gaps || {};
            const $mouse_wheel_scroll = $carouselSettings.mouse_wheel_scroll === 'yes';
            const $slideTitles = $carouselSettings.slide_titles || [];
            const $arrows_prev_next_title = $carouselSettings.arrows_prev_next_title === 'yes';
            const $arrows_prev_next_image = $carouselSettings.arrows_prev_next_image === 'yes';

            const $deviceMode = elementorFrontend.getCurrentDeviceMode();
            const $space_between = parseInt($space_between_gaps[$deviceMode] || 0);

            // Adjust height for vertical
            if ($direction === 'vertical') {
                const $height = parseInt($swiperItem.find('.swiper-slide:first .ndxstudio-content-item').height(), 10) + 20;
                $swiperWrapper.css({ 'height': $height + 'px' });
            }

            // Base Swiper options
            const swiperOptions = {
                initialSlide: 0,
                simulateTouch: true,
                keyboardControl: true,
                paginationClickable: true,
                autoHeight: false,
                freeMode: $free_mode,
                grabCursor: $cursor_grab,
                effect: $effect,
                fadeEffect: { crossFade: true },
                coverflowEffect: { rotate: 30, slideShadows: false },
                cubeEffect: { slideShadows: false },
                slidesPerView: $slides_to_show,
                loop: $loop,
                centeredSlides: $centered_slides,
                direction: $direction,
                speed: $speed,
                spaceBetween: $space_between,
                mousewheel: $mouse_wheel_scroll,
                parallax: true,
            };

            // Handle common navigation selectors (for both internal & external)
            let paginationId, paginationType, arrows, $wrapper, $pagination, $arrows;

             if ($use_external_pagination) {
                paginationId = $carouselItem.data('external-pagination-id');
                $wrapper = $(`.ndxstudio-external-pagination-wrapper[data-pagination-id="${paginationId}"]`);
                paginationType = $wrapper.data('pagination-type') || 'bullets';
                moduleIdex = $wrapper.data('module-id') || '';
                paginationId = moduleIdex;
                arrows = $wrapper.data('arrows') === 'yes';
            } else {
                paginationId = $moduleId;
                $pagination = $carouselSettings.pagination || '';
                $arrows = $carouselSettings.arrows === 'yes';
                paginationType = $pagination;
                arrows = $arrows; // normalize naming for below logic
            }

            // --- Common elements (now these will work fine)
            const commonPrev = `.ndxstudio-arrow-pagination-prev-${paginationId}`;
            const commonNext = `.ndxstudio-arrow-pagination-next-${paginationId}`;

            // --- Pagination & Navigation (Unified Logic)
            if (arrows) {
                swiperOptions.navigation = {
                    prevEl: commonPrev,
                    nextEl: commonNext,
                };
            }

            if (paginationType === 'scrollbar') {
                swiperOptions.scrollbar = {
                    el: `.ndxstudio-swiper-scrollbar-${paginationId}`,
                    hide: false,
                    draggable: true,
                };
            } else if (paginationType === 'bullets' || paginationType === 'fraction' || paginationType === 'progressbar') {
                swiperOptions.pagination = {
                    el: `.ndxstudio-swiper-pagination-${paginationId}`,
                    type: paginationType,
                    clickable: true,
                };
            }

            // Responsive breakpoints
            const $responsiveSettings = $carouselSettings.responsive || [];
            const $responsiveData = {};
            $.each($responsiveSettings, function (index, value) {
                $responsiveData[value.breakpoint] = { slidesPerView: value.toshow };
            });
            swiperOptions.breakpoints = $responsiveData;

            // Autoplay
            if ($autoplay) {
                swiperOptions.autoplay = {
                    delay: $autoplay_speed,
                    disableOnInteraction: $pause_on_interaction,
                };
            }

            // Initialize Swiper
            const swiperGallery = new Swiper(`#${$swiperUniqueId}`, swiperOptions);
            // Add even / odd classes to slides
            const $slides = $swiperItem.find('.swiper-slide:not(.swiper-slide-duplicate)');
            $slides.each(function (i) {
                if (i % 2 === 0) {
                    $(this).addClass('even-slide');
                } else {
                    $(this).addClass('odd-slide');
                }
            });

            // --- Arrow Titles/Images (Unified)
            if (($arrows_prev_next_title || $arrows_prev_next_image) && ($arrows || $use_external_pagination)) {
                const $prevArrow = $(`${commonPrev} .ndxstudio-prev-title`);
                const $nextArrow = $(`${commonNext} .ndxstudio-next-title`);
                const $prevArrowImage = $(`${commonPrev} .ndxstudio-prev-image`);
                const $nextArrowImage = $(`${commonNext} .ndxstudio-next-image`);

                let titles = $slideTitles.length ? $slideTitles.slice() : [];
                if (!titles.length) {
                    titles = $swiperItem.find('.swiper-slide:not(.swiper-slide-duplicate)').map(function () {
                        const t =
                            $(this).find('[data-slide-title]').attr('data-slide-title') ||
                            $(this).find('.item_title, .slide-title, .ndxstudio-title').first().text().trim();
                        return t || '';
                    }).get();
                }

                const images = $swiperItem.find('.swiper-slide:not(.swiper-slide-duplicate)').map(function () {
                    return $(this).find('img').first().attr('src') || '';
                }).get();

                function normalizeIndex(i, len) {
                    return (i % len + len) % len;
                }
                function getCurrent() {
                    const ri = typeof swiperGallery.realIndex === 'number'
                        ? swiperGallery.realIndex
                        : swiperGallery.activeIndex || 0;
                    return normalizeIndex(ri, titles.length || images.length);
                }
                function updateArrows() {
                    const ci = getCurrent();
                    const prevIndex = normalizeIndex(ci - 1, titles.length || images.length);
                    const nextIndex = normalizeIndex(ci + 1, titles.length || images.length);

                    if ($arrows_prev_next_title) {
                        $prevArrow.text(titles[prevIndex] || '');
                        $nextArrow.text(titles[nextIndex] || '');
                    }
                    if ($arrows_prev_next_image) {
                        $prevArrowImage.html(images[prevIndex] ? `<img src="${images[prevIndex]}" alt="">` : '');
                        $nextArrowImage.html(images[nextIndex] ? `<img src="${images[nextIndex]}" alt="">` : '');
                    }
                }
                updateArrows();
                swiperGallery.on('slideChange', updateArrows);
                swiperGallery.on('slideChangeTransitionEnd', updateArrows);
            }

            // --- Pagination lock
            const $paginationEl = $scope.find('.ndxstudio-swiper-pagination');
            if (
                swiperGallery &&
                swiperGallery.slides.length <= swiperGallery.params.slidesPerView &&
                !swiperGallery.params.loop
            ) {
                $paginationEl.addClass('swiper-pagination-lock');
            } else {
                $paginationEl.removeClass('swiper-pagination-lock');
            }

            // --- Mouse wheel
            if ($mouse_wheel_scroll && swiperGallery.mousewheel) {
                let currentSlideIndex = 0;
                const totalSlides = swiperGallery.slides.length;
                swiperGallery.on('slideChangeTransitionEnd', function () {
                    currentSlideIndex = swiperGallery.activeIndex;
                    if (currentSlideIndex === totalSlides - 1) {
                        swiperGallery.mousewheel.disable();
                    } else {
                        swiperGallery.mousewheel.enable();
                    }
                });
            }

            // --- Unequal height fix
            if ($direction === 'vertical' && $unequal_height_compatability) {
                swiperGallery.on('slideChangeTransitionStart', function () {
                    const height = parseInt($swiperItem.find('.swiper-slide.swiper-slide-active .ndxstudio-content-item').height(), 10) + 20;
                    $swiperWrapper.animate({ height: height }, 400);
                });
            }

            // --- Overflow opacity
            if ($overflow_opacity) {
                $scope.find('.swiper').css({ overflow: 'visible' });
                $scope.find('.swiper-slide.swiper-slide-active').css({ opacity: 1 })
                    .nextAll(`*:lt(${$slides_to_show - 1})`).css({ opacity: 1 });
            }

            setTimeout(function () {
                $scope.find('.swiper-slide-duplicate .elementor-invisible').removeClass('elementor-invisible');
            }, 400);

        }, 400);
    };

    $(window).on('elementor/frontend/init', function () {

        elementorFrontend.hooks.addAction('frontend/element_ready/ndxstudio-advanced-carousel.default', ndxstudioCarouselWidgetHandler);
        elementorFrontend.hooks.addAction('frontend/element_ready/ndxstudio-counter.default', ndxstudioCarouselWidgetHandler);
        elementorFrontend.hooks.addAction('frontend/element_ready/ndxstudio-instagram.default', ndxstudioCarouselWidgetHandler);
        elementorFrontend.hooks.addAction('frontend/element_ready/ndxstudio-team.default', ndxstudioCarouselWidgetHandler);
        elementorFrontend.hooks.addAction('frontend/element_ready/ndxstudio-testimonial.default', ndxstudioCarouselWidgetHandler);
        elementorFrontend.hooks.addAction('frontend/element_ready/ndxstudio-image-box.default', ndxstudioCarouselWidgetHandler);
        elementorFrontend.hooks.addAction('frontend/element_ready/ndxstudio-events.default', ndxstudioCarouselWidgetHandler);
        elementorFrontend.hooks.addAction('frontend/element_ready/ndxstudio-donations.default', ndxstudioCarouselWidgetHandler);
        elementorFrontend.hooks.addAction('frontend/element_ready/ndxstudio-specifications.default', ndxstudioCarouselWidgetHandler);
        elementorFrontend.hooks.addAction('frontend/element_ready/ndxstudio-services.default', ndxstudioCarouselWidgetHandler);
        elementorFrontend.hooks.addAction('frontend/element_ready/ndxstudio-careers.default', ndxstudioCarouselWidgetHandler);
        elementorFrontend.hooks.addAction('frontend/element_ready/ndxstudio-pricing-slider.default', ndxstudioCarouselWidgetHandler);

    });

})(jQuery);