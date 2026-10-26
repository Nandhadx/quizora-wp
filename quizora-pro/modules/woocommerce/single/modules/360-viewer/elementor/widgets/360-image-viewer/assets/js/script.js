( function( $ ) {

    var scriptLoaded = false;

	var ndxstudioShopProductSingleImages360Viewer = function($scope, $){

		if(scriptLoaded) {
			return;
		}

		scriptLoaded = true;


        // Gallery 360 viewer

        var productImage360Viewer = function () {

            if($('#ndxstudio-product-image-360-viewer').length) {
                $('#ndxstudio-product-image-360-viewer').dt360Viewer({
                    totalImages:$('#ndxstudio-product-image-360-viewer').attr('data-count'),
                });
            }

        };

        productImage360Viewer();


        // Image gallery 360 enlarger

        $('body').on('click', '.ndxstudio-product-image-360-viewer-enlarger', function (e) {

            $(this).parents('.ndxstudio-product-image-360-viewer-holder').find('.ndxstudio-product-image-360-viewer-container').addClass('ndxstudio-product-image-360-popup-viewer');
            $(this).parents('.ndxstudio-product-image-360-viewer-holder').find('.ndxstudio-product-image-360-viewer').attr('id', 'ndxstudio-product-image-360-viewer');

            var html_content = $(this).parents('.ndxstudio-product-image-360-viewer-holder').find('.ndxstudio-product-image-360-viewer-container')[0].outerHTML;
            $('body').append(html_content);

            $(this).parents('.ndxstudio-product-image-360-viewer-holder').find('.ndxstudio-product-image-360-viewer-container').removeClass('ndxstudio-product-image-360-popup-viewer');
            $(this).parents('.ndxstudio-product-image-360-viewer-holder').find('.ndxstudio-product-image-360-viewer').removeAttr('id');

            productImage360Viewer();

            e.preventDefault();

        });

        $('body').on('click', '.ndxstudio-product-image-360-viewer-close', function( e ) {
            $('.ndxstudio-product-image-360-popup-viewer').remove();
            e.preventDefault();
        });

	};

    $(window).on('elementor/frontend/init', function(){
		elementorFrontend.hooks.addAction('frontend/element_ready/ndxstudio-shop-product-single-images-360-viewer.default', ndxstudioShopProductSingleImages360Viewer);
    });

    ndxstudioShopProductSingleImages360Viewer('', $);

} )( jQuery );