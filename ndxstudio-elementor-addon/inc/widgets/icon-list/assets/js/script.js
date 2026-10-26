(function ($) {

    const ndxstudioIconListWidgetHandler = function($scope, $) {
    }


    $(window).on('elementor/frontend/init', function () {
        elementorFrontend.hooks.addAction('frontend/element_ready/ndxstudio-iconlist.default', ndxstudioIconListWidgetHandler);
    });
})(jQuery);