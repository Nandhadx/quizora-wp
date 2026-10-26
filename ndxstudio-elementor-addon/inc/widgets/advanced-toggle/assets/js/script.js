(function ($) {

  const ndxstudioAdvancedToggleWidgetHandler = function($scope, $) {

    $toggle_button = $scope.find('.ndxstudio-advanced-toggle-container .ndxstudio-advanced-toggle-switcher-container .ndxstudio-advanced-checkbox-toggle');
    $toggle_section = $scope.find('.ndxstudio-advanced-toggle-section .ndxstudio-advanced-toggle-right-section');
    $toggle_section.hide();
    
    $toggle_button.each(function() {
      var scope_val  = $scope;
      var toggle_div = $(this);

      $toggle_left_section = scope_val.find('.ndxstudio-advanced-toggle-section .ndxstudio-advanced-toggle-left-section');
      $toggle_right_section = scope_val.find('.ndxstudio-advanced-toggle-section .ndxstudio-advanced-toggle-right-section');

      toggle_div.click(function() {

        if( toggle_div.is(":checked") == true ) {
          $toggle_left_section.hide();
          $toggle_right_section.show();
        } else {
          $toggle_left_section.show();
          $toggle_right_section.hide();
        }

      });

    });
    
  };

  $(window).on('elementor/frontend/init', function () {
		elementorFrontend.hooks.addAction('frontend/element_ready/ndxstudio-advanced-toggle.default', ndxstudioAdvancedToggleWidgetHandler);
  });

})(jQuery);
