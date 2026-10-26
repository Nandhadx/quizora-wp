( function( $ ) {

	var ndxstudioPortfolioListingsListing = function($scope, $){
		ndxstudioPortfolioFrontend.dtInit();
	};

    $(window).on('elementor/frontend/init', function(){
		elementorFrontend.hooks.addAction('frontend/element_ready/ndxstudio-widget-df-listings-listing.default', ndxstudioPortfolioListingsListing);
    });

} )( jQuery );