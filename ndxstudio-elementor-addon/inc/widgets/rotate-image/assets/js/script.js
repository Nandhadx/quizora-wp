(function ($) {
  "use strict";

  	var ndxstudioRotateImageWidgetHandler = function($scope, $) {

		let $settings = $scope.find('.ndxstudio-rotate-image-container').data('settings');
		let $rotation_direction = $settings['rotation_side'] ? $settings['rotation_side'] : 'anti-clock';

		window.addEventListener("scroll", function (event) {
		var scroll = this.scrollY;

		if( $rotation_direction == 'anti-clock' ) {
			$scope.find('.ndxstudio-rotate-image img').each(function() {
				$(this).css('transform', 'rotate(-' + scroll + 'deg)');
			});
		} else {
			$scope.find('.ndxstudio-rotate-image img').each(function() {
				$(this).css('transform', 'rotate(' + scroll + 'deg)');
			});
		}

		});
  	};

$(window).on('elementor/frontend/init', function () {
	elementorFrontend.hooks.addAction('frontend/element_ready/ndxstudio-rotate-image.default', ndxstudioRotateImageWidgetHandler);
});

})(jQuery);
