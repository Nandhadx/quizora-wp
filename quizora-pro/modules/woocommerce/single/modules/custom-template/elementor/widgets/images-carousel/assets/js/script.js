( function( $ ) { 
/* video code start here */
	var videoType = jQuery('.ndxstudio-product-video').data('videotype');
	
    if(videoType === 'video_link') { jQuery('.ndxstudio-product-play').hide();jQuery('.ndxstudio-product-pause').hide(); }
	else { }//jQuery('.ndxstudio-product-play').show();jQuery('.ndxstudio-product-pause').show(); }
 
 
jQuery(document).on('click', '.ndxstudio-product-play', function (e) {
  e.preventDefault(); 
  var $wrapper = jQuery(this).closest('.ndxstudio-product-video');
  var $video = $wrapper.find('video').get(0);  
  if ($video) {
    $video.play(); 
    jQuery(this).hide();
    $wrapper.find('.ndxstudio-product-pause').show();
  }
});

jQuery(document).on('click', '.ndxstudio-product-pause', function (e) {
  e.preventDefault(); 
  var $wrapper = jQuery(this).closest('.ndxstudio-product-video');
  var $video = $wrapper.find('video').get(0);
  
  if ($video) {
    $video.pause(); 
    jQuery(this).hide();
    $wrapper.find('.ndxstudio-product-play').show();
  }
}); 
// jQuery(document).on('play pause ended timeupdate', 'video', function(e) {
//     var $video = jQuery(this);
//     var $wrapper = $video.closest('.ndxstudio-product-video');
    
//     console.log('Event:', e.type, 
//                 'Paused:', this.paused, 
//                 'Ended:', this.ended);
    
//     if (this.ended) {
//       $wrapper.find('.ndxstudio-product-pause').hide();
//       $wrapper.find('.ndxstudio-product-play').show();
//     } 
//     else if (this.paused) {
//       $wrapper.find('.ndxstudio-product-pause').hide();
//       $wrapper.find('.ndxstudio-product-play').show();
//     } 
//     else {
//       $wrapper.find('.ndxstudio-product-play').hide();
//       $wrapper.find('.ndxstudio-product-pause').show();
//     }
//   });

 jQuery('.ndxstudio-product-video video').each(function() {
    var $video = $(this);
    var $wrapper = $video.closest('.ndxstudio-product-video');
    var isAutoplay = $video.prop('autoplay');
    
    // If video is set to autoplay, show pause button initially
    if (isAutoplay) {
      $wrapper.find('.ndxstudio-product-play').hide();
      $wrapper.find('.ndxstudio-product-pause').show();
    } else {
      $wrapper.find('.ndxstudio-product-play').show();
      $wrapper.find('.ndxstudio-product-pause').hide();
    }
    
    // Handle when autoplay is blocked by browser
    $video.on('play', function() {
      $wrapper.find('.ndxstudio-product-play').hide();
      $wrapper.find('.ndxstudio-product-pause').show();
    });
  });

/* video code ends here */
	var ndxstudioShopProductSingleImagesCarousel = function($scope, $){

		$scope.find('.ndxstudio-product-image-gallery-container.swiper-container').each(function() {

			var $swiperItem = jQuery(this);
			const $productmoduleid = $swiperItem.data('moduleid');
			const $productcarouseleffect = $swiperItem.data('carouseleffect');
			const $productcarouselslidesperview = $swiperItem.data('carouselslidesperview');
			const $productcarouselloopmode = $swiperItem.data('carouselloopmode');
			const $productcarouselmousewheelcontrol = $swiperItem.data('carouselmousewheelcontrol');
			const $productcarouselverticaldirection = $swiperItem.data('carouselverticaldirection');
			const $productcarouselbulletpagination = $swiperItem.data('carouselbulletpagination');
			const $productcarouselthumbnailpagination = $swiperItem.data('carouselthumbnailpagination');
			const $productcarouselthumbnailposition = $swiperItem.data('carouselthumbnailposition');
			const $productcarouselslidesperviewthumbnail = $swiperItem.data('carouselslidesperviewthumbnail');
			const $productcarouselarrowpagination = $swiperItem.data('carouselarrowpagination');
			const $productcarouselscrollbar = $swiperItem.data('carouselscrollbar');
			const $productcarouselspacebetween = $swiperItem.data('carouselspacebetween');
			const $carouselresponsive = $swiperItem.data('carouselresponsive');
			if($productcarouselspacebetween=='')
				$productcarouselspacebetweenis=0;
			else
				$productcarouselspacebetweenis=$productcarouselspacebetween;
			// Thumb carousel auto height
			var carouselautoheight = false;
			var thumbdirection = '';
			if($productcarouselthumbnailposition == 'left' || $productcarouselthumbnailposition == 'right') {
				thumbdirection = 'vertical';
				carouselautoheight = true;
			} else {
				thumbdirection = 'horizontal';
			}

			if(thumbdirection == 'vertical') {
				// jQuery('.ndxstudio-product-image-gallery').parents('.ndxstudio-product-image-gallery-holder').find('.ndxstudio-product-image-gallery-thumb-container').height(jQuery('.ndxstudio-product-image-gallery').parents('.ndxstudio-product-image-gallery-holder').find('.ndxstudio-product-image').height());
			}
			// Update breakpoints
			const $responsiveSettings = $carouselresponsive['responsive'];

			const $responsiveThumbData = {};
			jQuery.each($responsiveSettings, function (index, value) {
				$responsiveThumbData[value.breakpoint] = {
					spaceBetween: value.space_between
				};
			});

			// Thumb slider

			function adjustThumbnailHeight() {
				var $galleryHolder = jQuery('.ndxstudio-product-image-gallery').parents('.ndxstudio-product-image-gallery-holder');
				var mainImageHeight = $galleryHolder.find('.ndxstudio-product-image').height();
				$galleryHolder.find('.ndxstudio-product-image-gallery-thumb-container').height(mainImageHeight);
			}
			const productimagegallerythumb = {
				direction: thumbdirection,
				initialSlide: 0,
				//spaceBetween: 20,
				//centeredSlides: true,
				//loop: true, 
				slidesPerView: $productcarouselslidesperviewthumbnail,
				//touchRatio: 0.2,
				
				slideToClickedSlide: true,
				
				on: {
					slideChange: function() {
						if(thumbdirection == 'vertical') {	adjustThumbnailHeight(); }
					},
					resize: function() {
						if(thumbdirection == 'vertical') {	adjustThumbnailHeight(); }
					}
				},

			}
			productimagegallerythumb['breakpoints'] = $responsiveThumbData;
		 	const swiperproductThumbGallery = new Swiper('.ndxstudio-product-image-gallery-thumb-container', productimagegallerythumb);


			var direction = 'horizontal';
			if($productcarouselverticaldirection == true) {
				direction = 'vertical';
			}

			var pagination_class = '';
			var pagination_type = '';

			// Bullets pagination
			if($productcarouselbulletpagination == true ) {
				var pagination_class = '.ndxstudio-product-image-gallery-bullet-pagination';
				var pagination_type = 'bullets';
				var watch_state = true;
			}

			// scrollbar pagination
			var scrollbar_class =  '';

			var	scrollbar_hide = true;
			if($productcarouselscrollbar == true ) {
				scrollbar_class = ".ndxstudio-product-image-gallery-scrollbar";
				scrollbar_hide = false;

			}

			// Create swiper

			const productimagegallery = {
				initialSlide: 0,
				simulateTouch: true,
				// roundLengths: true,
				keyboardControl: true,
				paginationClickable: true,
				autoHeight: carouselautoheight,
				grabCursor: true,

				slidesPerView: $productcarouselslidesperview,
				loop: $productcarouselloopmode,
				// loopFillGroupWithBlank: $productcarouselloopmode,
				direction: direction,

				scrollbar: {
					el: scrollbar_class,
					hide: scrollbar_hide,
					draggable: true,
				},

				pagination: {
					el: pagination_class,
					type: pagination_type,
					clickable: true,
				},

				on: {
					resize: function () {
						if($productcarouselthumbnailposition == 'left' || $productcarouselthumbnailposition == 'right') {
							// Update vertical thumbnail pagination height on resize
							jQuery('.ndxstudio-product-image-gallery').parents('.ndxstudio-product-image-gallery-holder').find('.ndxstudio-product-image-gallery-container').height(jQuery('.ndxstudio-product-image-gallery').parents('.ndxstudio-product-image-gallery-holder').find('.ndxstudio-product-image').height());
						}
					},
				},
			}


			if ($productcarouselspacebetween != ''){
				productimagegallery.spaceBetween = $productcarouselspacebetween;
			}

			if ($productcarouselmousewheelcontrol != ''){
				productimagegallery.mousewheel = $productcarouselmousewheelcontrol;
			}

			if ($productcarouseleffect != ''){
				productimagegallery.effect = $productcarouseleffect;
			}
			const $responsiveData = {};
			jQuery.each($responsiveSettings, function (index, value) {
				$responsiveData[value.breakpoint] = {
					slidesPerView: value.toshow,
					spaceBetween: value.space_between
				};
			});
			productimagegallery['breakpoints'] = $responsiveData;

			// Arrow pagination
			if ($productcarouselarrowpagination == true) {
				productimagegallery.navigation = {
					prevEl: '.ndxstudio-product-image-gallery-arrow-prev',
					nextEl: '.ndxstudio-product-image-gallery-arrow-next',
				};
			}

			// thumbnail pagination
			if ($productcarouselthumbnailpagination == true) {
				productimagegallery.thumbs = {
					swiper: swiperproductThumbGallery,
				};
			}

			const productimagegalleryslider = new Swiper('.ndxstudio-product-image-gallery-'+$productmoduleid, productimagegallery);

		});

		// Image gallery thumb image enlarger

		$('body').on('click', '.ndxstudio-product-image-gallery-thumb-enlarger', function (e) {

			var pswpElement = document.querySelectorAll('.pswp')[0];

			// collect all images
			var items = [];
			var image_gallery = $(this).parents('.ndxstudio-product-image-gallery-container').find('.ndxstudio-product-image');

			if ( image_gallery.length ) {

				image_gallery.each( function( i, el ) {

					var image_tag = $(el).find( 'img' );

					if ( image_tag.length ) {

						var large_image_src = image_tag.attr( 'data-large_image' ),
							large_image_w   = image_tag.attr( 'data-large_image_width' ),
							large_image_h   = image_tag.attr( 'data-large_image_height' ),
							item            = {
								src  : large_image_src,
								w    : large_image_w,
								h    : large_image_h,
								title: image_tag.attr( 'data-caption' ) ? image_tag.attr( 'data-caption' ) : image_tag.attr( 'title' )
							};
						items.push( item );

					}

				} );

			}

			var index = $(this).parents('.ndxstudio-product-image-gallery-container').find('.swiper-slide.swiper-slide-active').index();

			// define options (if needed)
			var options = {
				// optionName: 'option value'
				// for example:
				index: index // start at first slide
			};

			// Initializes and opens PhotoSwipe
			var gallery = new PhotoSwipe( pswpElement, PhotoSwipeUI_Default, items, options);
			gallery.init();

			e.preventDefault();

		});

	};

    $(window).on('elementor/frontend/init', function(){
		elementorFrontend.hooks.addAction('frontend/element_ready/ndxstudio-shop-product-single-images-carousel.default', ndxstudioShopProductSingleImagesCarousel);
    });

} )( jQuery );