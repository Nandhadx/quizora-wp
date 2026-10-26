(function ($) {

    const ndxstudioButtonWidgetHandler = function($scope, $) {

        $creative_button = $scope.find('.ndxstudio-button-holder');
        $creative_button_effect = $scope.find('.ndxstudio-button-style-rounded-animation');
        if ($creative_button_effect.length > 0) {
            $creative_button_effect
                .on('mouseenter', function (e) {
                    const parentOffset = $(this).offset();
                    const relX = e.pageX - parentOffset.left;
                    const relY = e.pageY - parentOffset.top;
    
                    $(this).find('.ndxstudio_button_animation').css({ top: relY, left: relX });
                })
                .on('mouseout', function (e) {
                    const parentOffset = $(this).offset();
                    const relX = e.pageX - parentOffset.left;
                    const relY = e.pageY - parentOffset.top;

                    $(this).find('.ndxstudio_button_animation').css({ top: relY, left: relX });
                });
        }
    }

    $(window).on('elementor/frontend/init', function () {
		elementorFrontend.hooks.addAction('frontend/element_ready/ndxstudio-button.default', ndxstudioButtonWidgetHandler);
    });

})(jQuery);