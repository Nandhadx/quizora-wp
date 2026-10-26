(function ($) {

    const ndxstudioadvancedvideoHandler = function($scope, $) {

        const advancedvideoContainer = $scope.find('.ndxstudio-advanced-video');
        const videoplayMagnatic = $scope.find('.ndxstudio-magnatic-wrapper');
        const videoplayButton = $scope.find('.ndxstudio-play-button');

        $paly_icon  = advancedvideoContainer.find('input[name = "ndxstudio_video_paly"]').val();
        $pause_icon  = advancedvideoContainer.find('input[name = "ndxstudio_video_pause"]').val();


        function ndxstudioParallaxIt(e, $item) {

          var scrollTop = $(window).scrollTop();
          var boundingRect = $item.find(".ndxstudio-magnatic-wrapper")[0].getBoundingClientRect();

          var relX = e.pageX - boundingRect.left;
          var relY = e.pageY - boundingRect.top;

          var x = (relX - boundingRect.width / 2) * 1;
          var y = (relY - boundingRect.height / 2 - scrollTop) * 1;

          $item.find(".ndxstudio-play-button").css({
            transform: `translate(${x}px, ${y}px)`,
            transition: "transform 0.6s ease-out"
          });

        }

        advancedvideoContainer.each(function () {

          var $this = $(this);
          var $ndxstudio_area = $this.find(".ndxstudio-magnatic-wrapper");
          var $ndxstudio_content = $this.find(".ndxstudio-play-button");

          $ndxstudio_area.on("mousemove", function (e) {
            ndxstudioParallaxIt(e, $this);
          });

          $ndxstudio_area.on("mouseleave", function () {
            $ndxstudio_content.css({
              transform: "translate(0, 0) scale(1)",
              transition: "transform 0.6s ease-in-out"
            });
          });

        });

        videoplayMagnatic.on('click', function (e) {
            if ($(".advanced-video").get(0).paused) {
                $(".advanced-video").trigger("play");
                $(".ndxstudio-control-icons").html($pause_icon);
                if ($pause_icon == '') {
                  $(".ndxstudio-control-icons").html('<i class="fa fa-solid fa-pause"></i>');
                } else {
                  $(".ndxstudio-control-icons").html($pause_icon);
                }
              } else {
                $(".advanced-video").trigger("pause");
                if ($paly_icon == '') {
                  $(".ndxstudio-control-icons").html('<i class="fa fa-solid fa-play"></i>');
                } else {
                  $(".ndxstudio-control-icons").html($paly_icon);
                }
              }

        });


    };
  
    $(window).on('elementor/frontend/init', function () {
          elementorFrontend.hooks.addAction('frontend/element_ready/ndxstudio-advanced-video.default', ndxstudioadvancedvideoHandler);
    });
  
  })(jQuery);