var dtCountDownTimerInit = function() {

    jQuery('.ndxstudio-shop-downcount').each(function() {
        var el = jQuery(this);
        el.downCount({
            date    : el.attr('data-date'),
            offset  : el.attr('data-offset')
        });
    });

};


jQuery.noConflict();
jQuery(document).ready(function($){

    "use strict";

    if ( typeof ndxstudioShopObjects !== 'undefined' ) {
        if(ndxstudioShopObjects.enable_countdown_scripts) {
            dtCountDownTimerInit();
        }
    }


});


( function( $ ) {

	var ndxstudioShopCountDownTimerJs = function($scope, $){
        dtCountDownTimerInit();
	};

    $(window).on('elementor/frontend/init', function() {
        elementorFrontend.hooks.addAction('frontend/element_ready/ndxstudio-shop-product-single-summary.default', ndxstudioShopCountDownTimerJs);
	});

} )( jQuery );