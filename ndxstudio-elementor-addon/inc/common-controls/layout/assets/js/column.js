(function ($) {

	const ndxstudioColumnWidgetHandler = function ($scope, $) {
        const $scopeColumn = $scope.find('.ndxstudio-column-wrapper');
        const $deviceMode = elementorFrontend.getCurrentDeviceMode();
    
        if( $scopeColumn.data('column-settings') ) {
            const $customDevices = $scopeColumn.data('column-settings');
            const $get_user_devices = ($customDevices['columnDevices'] !== undefined) ? ($customDevices['columnDevices']) : '';

            if( $get_user_devices != undefined ) {
                if ( $get_user_devices.indexOf($deviceMode) > -1 ) {
                    $scopeColumn.addClass('ndxstudio-snap-scroll');
                    $('.ndxstudio-column-pagination .ndxstudio-snap-scroll-pagination').css({ 'display': 'block' });
                } else {
                    $scopeColumn.removeClass('ndxstudio-snap-scroll');
                    $('.ndxstudio-column-pagination .ndxstudio-snap-scroll-pagination').css({ 'display': 'none' });
                }
            }
        }
    
        function doLayout() {
            const $columns = $scope.find('.ndxstudio-column');
            const $container = $scopeColumn[0];
        
            if (!$container || !$columns.length) {
                return;
            }
        
            const $column_width = $columns.outerWidth(true);
            const $prevButton = $scope.find('.ndxstudio-snap-scroll-pagination .ndxstudio-pagination-prev');
            const $nextButton = $scope.find('.ndxstudio-snap-scroll-pagination .ndxstudio-pagination-next');
        
            const isRTL = $('html').attr('dir') === 'rtl';
        
            if (isRTL) {
                $container.scrollLeft = $container.scrollWidth;
                setTimeout(() => {
                    $container.scrollTo({ left: 0, behavior: 'auto' });
                }, 50);
            }
        
            function updateButtonState() {
                let scrollLeft = $container.scrollLeft;
                let maxScroll = $container.scrollWidth - $container.clientWidth;
        
                if (isRTL) {
                    scrollLeft = Math.abs(scrollLeft);
                    maxScroll = Math.abs(maxScroll);
                }
        
                $prevButton.toggleClass('disabled', scrollLeft <= 0).css('cursor', scrollLeft <= 0 ? 'not-allowed' : '');
                $nextButton.toggleClass('disabled', scrollLeft >= maxScroll).css('cursor', scrollLeft >= maxScroll ? 'not-allowed' : '');
            }
        
            updateButtonState();
        
            $prevButton.off('click').on('click', function () {
                if (!$(this).hasClass('disabled')) {
                    let newScrollLeft;
                    if (isRTL) {
                        newScrollLeft = $container.scrollLeft + $column_width;
                    } else {
                        newScrollLeft = Math.max($container.scrollLeft - $column_width, 0);
                    }
                    $container.scrollTo({ left: newScrollLeft, behavior: 'smooth' });
                }
            });
        
            $nextButton.off('click').on('click', function () {
                if (!$(this).hasClass('disabled')) {
                    let newScrollLeft;
                    if (isRTL) {
                        newScrollLeft = $container.scrollLeft - $column_width;
                    } else {
                        newScrollLeft = Math.min($container.scrollLeft + $column_width, $container.scrollWidth - $container.clientWidth);
                    }
                    $container.scrollTo({ left: newScrollLeft, behavior: 'smooth' });
                }
            });
        
            $container.addEventListener('scroll', updateButtonState);
        }
    
        doLayout();
    };

	$(window).on('elementor/frontend/init', function () {

		elementorFrontend.hooks.addAction('frontend/element_ready/ndxstudio-image-box.default', ndxstudioColumnWidgetHandler);
        elementorFrontend.hooks.addAction('frontend/element_ready/ndxstudio-advanced-carousel.default', ndxstudioColumnWidgetHandler);
		elementorFrontend.hooks.addAction('frontend/element_ready/ndxstudio-counter.default', ndxstudioColumnWidgetHandler);
		elementorFrontend.hooks.addAction('frontend/element_ready/ndxstudio-instagram.default', ndxstudioColumnWidgetHandler);
		elementorFrontend.hooks.addAction('frontend/element_ready/ndxstudio-team.default', ndxstudioColumnWidgetHandler);
		elementorFrontend.hooks.addAction('frontend/element_ready/ndxstudio-testimonial.default', ndxstudioColumnWidgetHandler);
		elementorFrontend.hooks.addAction('frontend/element_ready/ndxstudio-specifications.default', ndxstudioColumnWidgetHandler);
		elementorFrontend.hooks.addAction('frontend/element_ready/ndxstudio-events.default', ndxstudioColumnWidgetHandler);
        elementorFrontend.hooks.addAction('frontend/element_ready/ndxstudio-donations.default', ndxstudioColumnWidgetHandler);
        elementorFrontend.hooks.addAction('frontend/element_ready/ndxstudio-services.default', ndxstudioColumnWidgetHandler);
        elementorFrontend.hooks.addAction('frontend/element_ready/ndxstudio-careers.default', ndxstudioColumnWidgetHandler);
        elementorFrontend.hooks.addAction('frontend/element_ready/ndxstudio-pricing-slider.default', ndxstudioColumnWidgetHandler);

  	});

})(jQuery);