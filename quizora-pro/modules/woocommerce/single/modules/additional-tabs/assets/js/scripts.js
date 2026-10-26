( function( $ ) {

	var ndxstudioShopProductSingleAdditionalTabsExploded = function($scope, $){

    if($('.ndxstudio-content-scroll').length) {
        $('.ndxstudio-content-scroll').niceScroll({ cursorcolor:"#000", cursorwidth: "2px", background:"rgba(20,20,20,0.3)", cursorborder:"none" });
    }

    $('.elementor-tab-title').each(function() {
      if($(this).parents('.elementor-toggle-item, .elementor-accordion-item').find('.ndxstudio-content-scroll').length) {
          $(this).on('click', function( e ) {
            setTimeout( function(){
              window.dispatchEvent(new Event('resize'));
          }, 600 );
          });
      }
    });

    $('.woocommerce-tabs li a').each(function() {
      if($(this).parents('.elementor').find('.ndxstudio-content-scroll').length) {
          $(this).on('click', function( e ) {
            setTimeout( function(){
              window.dispatchEvent(new Event('resize'));
          }, 600 );
          });
      }
    });

  };

  $(window).on('elementor/frontend/init', function(){
    elementorFrontend.hooks.addAction('frontend/element_ready/ndxstudio-shop-product-single-additional-tabs-exploded.default', ndxstudioShopProductSingleAdditionalTabsExploded);
    elementorFrontend.hooks.addAction('frontend/element_ready/toggle.default', ndxstudioShopProductSingleAdditionalTabsExploded);
  });

} )( jQuery );