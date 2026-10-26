(function ($) {
    "use strict";
    const ndxstudioServicesWidgetHandler = function ($scope) {
        const $holder = $scope.find('.ndxstudio-services-holder');
        if (!$holder.length) {
            return;
        }
        $holder.each(function () {
            const $container = $(this);
            const widgetID = $scope.data('id') || $container.attr('id') || 'unknown';


            // Parse settings
            let settings = $container.data('settings') || {};
            if (typeof settings === 'string') {
                try {
                    settings = JSON.parse(settings);
                } catch (e) {
                    console.warn(`[NDXSTUDIO Services] Failed to parse settings for widget ${widgetID}`);
                    settings = {};
                }
            }

            const showActiveClass = (settings.show_active_class === true || 
                                    settings.show_active_class === "true" || 
                                    settings.show_active_class === 1);


            const $items = $container.find('.ndxstudio-service-item');

            if (!$items.length) {
                return;
            }

            const activeClass = 'ndxstudio-service-active-hover';
            const ns = '.ndxstudioSrvActive-' + widgetID;

            // === If show_active_class is DISABLED ===
            if (!showActiveClass) {
                $items.removeClass(activeClass);
                $items.off(ns);
                $(window).off('resize' + ns);
                return;
            }

            // === If show_active_class is ENABLED ===

            const triggerType = (settings.active_class_trigger === 'click') ? 'click' : 'hover';
            const defaultIndex = (
                settings.default_active_value != null && 
                !isNaN(parseInt(settings.default_active_value))
            ) ? parseInt(settings.default_active_value) - 1 : 0;
            let $currentActive = null;
            let resizeTimer = null;
            function calculateHeights() {
                const $active = $container.find('.' + activeClass).first();
                if (!$active.length) return;
                const buttonHeight = $active.find('.ndxstudio-service-button').outerHeight() || 31;

                $items.each(function () {
                    const $item = $(this);
                    $item.css({
                        '--ndxstudio-service-item-height': $item.outerHeight() + 'px',
                        '--ndxstudio-service-button-height': buttonHeight + 'px'
                    });
                });
            }
            function setActive($el) {
                if (!$el || !$el.length || ($currentActive && $currentActive.is($el))) return;
                $items.removeClass(activeClass);
                $el.addClass(activeClass);
                $currentActive = $el;
                calculateHeights();
            }
            // Set default active
            let $defaultItem = $items.eq(defaultIndex);
            if (!$defaultItem.length) $defaultItem = $items.first();
            setActive($defaultItem);
            // Clean old events
            $items.off(ns);
            $(window).off('resize' + ns);
            // Bind events
            if (triggerType === 'click') {
                $items.on('click' + ns, function () {
                    setActive($(this));
                });
            } else {
                $items.on('mouseenter' + ns, function () {
                    setActive($(this));
                });
                $container.on('mouseleave' + ns, function () {
                    if ($currentActive) {
                        $currentActive.removeClass(activeClass);
                        $currentActive = null;
                    }
                });
            }
            // Resize handler
            $(window).on('resize' + ns, function () {
                clearTimeout(resizeTimer);
                resizeTimer = setTimeout(() => {
                    if ($currentActive) calculateHeights();
                }, 180);
            });
        });
    };
    // Register handler
    $(window).on('elementor/frontend/init', function () {
        elementorFrontend.hooks.addAction(
            'frontend/element_ready/ndxstudio-services.default',
            ndxstudioServicesWidgetHandler
        );
    });
})(jQuery);