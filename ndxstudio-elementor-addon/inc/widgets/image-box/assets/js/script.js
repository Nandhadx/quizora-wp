(function ($) {

  const ndxstudioImageBoxWidgetHandler = function($scope) {
    const instance = new ndxstudioImageBoxWidgetHandlerInit($scope);
    
    if($scope.find('.ndxstudio-image-box-holder').data('settings')) {
      const settings = $scope.find('.ndxstudio-image-box-holder').data('settings');
      
      // Initialize image popup if enabled
      if(settings['enable_popup']) {
        instance.initImagePopup();
      }
      
      // Initialize video popup
      instance.initVideoPopup();
      
      // Initialize hover class if enabled
      if(settings['enable_hover_class']) {
        instance.hover_active_class();
      }
    }
  };

  const ndxstudioImageBoxWidgetHandlerInit = function($scope) {

    const $self = this;
    
    // Initialize image popup
    $self.initImagePopup = function() {
      const $image_box_content_repeater = $scope.find('.ndxstudio-content-image-wrapper');
      
      $image_box_content_repeater.each(function() {
        const $this_image_box = $(this);
        const $image_url = $this_image_box.find('img').attr('src');
        const $image_title = $this_image_box.find('img').attr('alt') || '';
        
        $this_image_box.magnificPopup({
          items: {
            src: $image_url,
            type: 'image',
          },
          removalDelay: 500,
          showCloseBtn: true,
          enableEscapeKey: true,
          closeOnBgClick: true,
          mainClass: 'ndxstudio-image-box-popup ndxstudio-popup-box-window',
          image: {
            titleSrc: function(item) {
              return $image_title;
            }
          }
        });
      });
    };

    // Initialize video popup
    $self.initVideoPopup = function() {
      const $video_popup_links = $scope.find('.ndxstudio-video-popup-link');
      
      $video_popup_links.each(function() {
        const $this = $(this);
        const videoType = $this.data('video-type');
        const videoUrl = $this.data('video-url') || $this.attr('href');
        
        // For Chrome, we need to handle autoplay differently
        const isChrome = /Chrome/.test(navigator.userAgent) && /Google Inc/.test(navigator.vendor);
        
        $this.magnificPopup({
          items: {
            src: videoUrl,
            type: 'iframe'
          },
          removalDelay: 300,
          preloader: false,
          fixedContentPos: true,
          closeBtnInside: false,
          midClick: true,
          mainClass: 'ndxstudio-video-popup-container mfp-fade',
          iframe: {
            patterns: {
              youtube: {
                index: 'youtube.com',
                id: 'v=',
                src: 'https://www.youtube.com/embed/%id%?autoplay=1&mute=1&enablejsapi=1&rel=0'
              },
              vimeo: {
                index: 'vimeo.com/',
                id: '/',
                src: 'https://player.vimeo.com/video/%id%?autoplay=1&muted=1&byline=0&portrait=0'
              }
            }
          },
          callbacks: {
            open: function() {
              // Add custom class to close button
              $('.mfp-close').addClass('ndxstudio-video-close-btn');
              
              // For Chrome, we need to handle autoplay differently
              if (isChrome) {
                setTimeout(function() {
                  const iframe = $('.mfp-iframe')[0];
                  if (iframe && iframe.contentWindow) {
                    // Try to play the video programmatically
                    try {
                      iframe.contentWindow.postMessage('{"event":"command","func":"playVideo","args":""}', '*');
                    } catch(e) {
                      console.log('Error playing video:', e);
                    }
                  }
                }, 500);
              }
            },
            beforeClose: function() {
              // Pause video when closing
              var iframe = $('.mfp-iframe');
              if(iframe.length) {
                var src = iframe.attr('src');
                // Remove autoplay parameter
                src = src.replace('autoplay=1', 'autoplay=0');
                iframe.attr('src', src.replace('?autoplay=1&', '?'));
              }
            }
          }
        });
      });
      
      // Handle HTML5 video popups
      const $html5_video_popups = $scope.find('.ndxstudio-html5-video-popup');
      
      $html5_video_popups.each(function() {
        const $this = $(this);
        const videoUrl = $this.attr('href');
        
        $this.magnificPopup({
          items: {
            src: '<div class="ndxstudio-html5-video-container">' +
                 '<video controls muted playsinline style="width:100%; max-width:800px;">' +
                 '<source src="' + videoUrl + '" type="video/mp4">' +
                 'Your browser does not support the video tag.' +
                 '</video>' +
                 '</div>',
            type: 'inline'
          },
          removalDelay: 300,
          preloader: false,
          fixedContentPos: true,
          closeBtnInside: false,
          mainClass: 'ndxstudio-video-popup-container mfp-fade',
          callbacks: {
            open: function() {
              $('.mfp-close').addClass('ndxstudio-video-close-btn');
              // Auto-play HTML5 video
              setTimeout(function() {
                const video = $('.ndxstudio-html5-video-container video')[0];
                if (video) {
                  video.play().catch(function(e) {
                    console.log('Autoplay failed:', e);
                    // If autoplay fails, show controls
                    video.controls = true;
                  });
                }
              }, 300);
            },
            beforeClose: function() {
              // Pause HTML5 video
              const video = $('.ndxstudio-html5-video-container video')[0];
              if (video) {
                video.pause();
                video.currentTime = 0;
              }
            }
          }
        });
      });
    };

    $self.hover_active_class = function() {
      var $get_scope_name = $scope.find('.ndxstudio-image-box-holder').hasClass('ndxstudio-carousel-holder');

      if($get_scope_name) {
        var image_box_ndxstudio_swiper = $scope.find('.ndxstudio-image-box-holder .ndxstudio-image-box-container .ndxstudio-image-box-wrapper .swiper-slide');

        $scope.find('.ndxstudio-image-box-holder .ndxstudio-image-box-container .ndxstudio-image-box-wrapper .swiper-slide:first-child').addClass('ndxstudio-active');
        image_box_ndxstudio_swiper.mouseover(function() {
          if(!$(this).hasClass('ndxstudio-active')) {
            $scope.find('.ndxstudio-image-box-holder .ndxstudio-image-box-container .ndxstudio-image-box-wrapper .swiper-slide').removeClass('ndxstudio-active');
            $(this).addClass('ndxstudio-active');
          }
        });
      } else {
        var image_box_ndxstudio_column = $scope.find('.ndxstudio-image-box-holder .ndxstudio-column-wrapper .ndxstudio-column');

        $scope.find('.ndxstudio-image-box-holder .ndxstudio-column-wrapper .ndxstudio-column:first-child').addClass('ndxstudio-active');
        image_box_ndxstudio_column.mouseover(function() {
          if(!$(this).hasClass('ndxstudio-active')) {
            $scope.find('.ndxstudio-image-box-holder .ndxstudio-column-wrapper .ndxstudio-column').removeClass('ndxstudio-active');
            $(this).addClass('ndxstudio-active');
          }
        });
      }
    };
  };

  $(window).on('elementor/frontend/init', function() {
    elementorFrontend.hooks.addAction('frontend/element_ready/ndxstudio-image-box.default', ndxstudioImageBoxWidgetHandler);
  });

})(jQuery);