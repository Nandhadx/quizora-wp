(function ($) {

    const ndxstudioHotspotWidgetHandler = function($scope, $) {

        const $this_holder = $scope.find('.ndxstudio-hotspot-holder');
        const $this_holder_item = $this_holder[0];
        const $settings = $this_holder.data('settings');
        const $hotspot_items = $this_holder.find('.ndxstudio-hotspot-repeater-item');
        const $deviceMode = elementorFrontend.getCurrentDeviceMode();

        $hotspot_items.each(function () {

            const $this_hotspot = $(this);
            const $this_hotspot_item = $this_hotspot[0];

            // Determine tooltip placement
            let $tooltipPlacement = $this_hotspot.data('tooltip-position');
            if ($tooltipPlacement === 'global' || $tooltipPlacement === '') {
                $tooltipPlacement = $settings['tooltipPlacement'] || 'top'; // default top
            }

            // Combine image + content safely
            var $tooltipContent = $this_hotspot.data('tooltip-content') || '';
            var $tooltipImage   = $this_hotspot.data('tooltip-image') || '';
            var $tooltipHTML = $('<div>').html($tooltipImage + $tooltipContent).prop('innerHTML');

            // Destroy previous tippy if exists
            if ($this_hotspot_item._tippy) {
                $this_hotspot_item._tippy.destroy();
            }

            const $tooltipTrigger = $settings.tooltipResponsive.tooltip_trigger[$deviceMode] || 'mouseenter';

            const $options = {
                content: $tooltipHTML,
                placement: $tooltipPlacement,
                trigger: $tooltipTrigger,
                arrow: true,
                allowHTML: true,
                interactive: true,
                hideOnClick: $tooltipTrigger !== 'manual',
                 appendTo: $this_holder_item,
                popperOptions: {
                    strategy: 'absolute',
                    modifiers: [
                        {
                            name: 'offset',
                            options: { offset: [0, 10] }
                        },
                        {
                            name: 'preventOverflow',
                            options: { padding: 10 }
                        },
                        {
                            name: 'flip',
                            options: { fallbackPlacements: ['top', 'bottom', 'right', 'left'] }
                        }
                    ]
                },
                onShow() {
                    $this_hotspot.addClass('ndxstudio-hotspot-item-active');
                },
                onHidden() {
                    $this_hotspot.removeClass('ndxstudio-hotspot-item-active');
                },
            };

            if ($tooltipTrigger !== 'manual') {
                $options.animation = $settings['tooltipAnimation'] || 'fade';
                $options.delay = $settings['tooltipDelay'] || [0,0];
            }

            tippy($this_hotspot_item, $options);

            // Manual click trigger
            if ($tooltipTrigger === 'manual') {
                $this_hotspot.on('click', function () {
                    if ($this_hotspot_item._tippy.state.isVisible) {
                        $this_hotspot_item._tippy.hide();
                    } else {
                        $this_hotspot_item._tippy.show();
                    }
                });
            }

        });
    };

    $(window).on('elementor/frontend/init', function () {
        elementorFrontend.hooks.addAction('frontend/element_ready/ndxstudio-hotspot.default', ndxstudioHotspotWidgetHandler);
    });

})(jQuery);