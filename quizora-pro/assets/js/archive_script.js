(function($) {
    "use strict";
    function initServiceArchiveActiveClass() {
        const isArchivePage = $('body').hasClass('archive') || 
            $('body').hasClass('post-type-archive-ndxstudio_services') || 
            $('.ndxstudio-service-archive-wrapper').length > 0;
        if (!isArchivePage) return;
        const $container = $('.ndxstudio-service-archive-wrapper');
        if (!$container.length) return;
        const $items = $container.find('.ndxstudio-service-item');
        if (!$items.length) return;
        const activeClass = 'ndxstudio-service-active-hover';
        let $current = $items.filter('.' + activeClass).first();
        if (!$current.length) {
            $current = $items.first();
            $current.addClass(activeClass);
        }
        function updateItemHeights() {
            if (!$current.length) return;
            const buttonH = $current.find('.ndxstudio-service-button').outerHeight(true) || 30;
            $items.each(function() {
                const $this = $(this);
                $this.css({
                    '--ndxstudio-service-item-height': $this.outerHeight(true) + 'px',
                    '--ndxstudio-service-button-height': buttonH + 'px'
                });
            });
        }
        function makeActive($el) {
            if ($el.is($current)) return;
            $items.removeClass(activeClass);
            $el.addClass(activeClass);
            $current = $el;
            updateItemHeights();
        }
        const useClickInsteadOfHover = false;
        $items.off('.ndxstudioArchiveActive');
        $container.off('.ndxstudioArchiveActive');
        $(window).off('resize.ndxstudioArchiveActive');
        if (useClickInsteadOfHover) {
            $items.on('click.ndxstudioArchiveActive', function(e) {
                e.preventDefault();
                makeActive($(this));
            });
        } else {
            $items.on('mouseenter.ndxstudioArchiveActive', function() {
                makeActive($(this));
            });
            $container.on('mouseleave.ndxstudioArchiveActive', function() {});
        }
        updateItemHeights();
        let resizeTimer;
        $(window).on('resize.ndxstudioArchiveActive', function() {
            clearTimeout(resizeTimer);
            resizeTimer = setTimeout(() => {
                updateItemHeights();
            }, 180);
        });
    }
    $(function() {
        initServiceArchiveActiveClass();
    });
})(jQuery);