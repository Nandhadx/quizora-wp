jQuery(document).ready(function() {

	if(!ndxstudiofrontendobject.elementorPreviewMode) {
		ndxstudioPortfolioFrontendUtils.ndxstudioPortfolioListingImageSwiperGallery();
	}

});


( function( $ ) {

	var dtDirectorMediaImagesJs = function($scope, $){
		ndxstudioPortfolioFrontendUtils.ndxstudioPortfolioListingImageSwiperGallery();
	};

    $(window).on('elementor/frontend/init', function(){
		if(ndxstudiofrontendobject.elementorPreviewMode) {
			elementorFrontend.hooks.addAction('frontend/element_ready/ndxstudio-widget-sp-media-images.default', dtDirectorMediaImagesJs);
		}
	});

} )( jQuery );