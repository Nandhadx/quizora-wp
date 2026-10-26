(function ($) {

    const ndxstudioSpecificationsWidgetHandler = function($scope, $) {

        
    };
  
    $(window).on('elementor/frontend/init', function () {
          elementorFrontend.hooks.addAction('frontend/element_ready/ndxstudio-specifications.default', ndxstudioSpecificationsWidgetHandler);
    });
  
  })(jQuery);
  