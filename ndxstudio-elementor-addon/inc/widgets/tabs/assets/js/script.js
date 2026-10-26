(function ($) {

  const ndxstudioTabsWidgetHandler = function ($scope) {
    const instance = new ndxstudioTabsWidgetHandlerInit($scope);
    instance.init();
  };

  const ndxstudioTabsWidgetHandlerInit = function ($scope) {

    const $self = this;
    const $window = $(window);
    let $device = elementorFrontend.getCurrentDeviceMode();
    let $mobileToggleInitialized = false;
    let $activeItem;
    let $classes = $scope.find('.ndxstudio-tabs-container:first').data('class-items').split(' ');
    let $tabInstance = false;
    let $scrollTabInstance = false;

    $self.init = function () {

      if ($device === 'mobile' || $device === 'mobile_extra') {

        $scope.find('.ndxstudio-tabs-container').addClass('ndxstudio-tabs-toggle-mode');
        $.each($classes, function (key, value) {
          $scope.find('.ndxstudio-tabs-container:first').removeClass(value);
        });

        if (!$mobileToggleInitialized) {
          $self.mobileToggleInit();
        }
        $mobileToggleInitialized = true;

      } else {

        $self.tabInit();

      }

      $window.on('resize', () => {

        $device = elementorFrontend.getCurrentDeviceMode();
        if ($device === 'mobile' || $device === 'mobile_extra') {
        } else {

          setTimeout(function () {

            $.each($classes, function (key, value) {
              $scope.find('.ndxstudio-tabs-container:first').addClass(value);
            });

            $scope.find('.ndxstudio-tabs-container').removeClass('ndxstudio-tabs-toggle-mode');
            $scope.find('.ndxstudio-tabs-list').removeClass('ndxstudio-expanded');
            $scope.find('.ndxstudio-tabs-list li').removeClass('ndxstudio-active');

            $self.tabInit();

          }, 400);

        }

      });

    };

    $self.tabInit = function ($) {

      $scope.find('.ndxstudio-tabs-container').tabs({
        show: { effect: 'fadeIn', duration: 400 },
        hide: { effect: 'fadeOut', duration: 100 },
      });
      $tabInstance = $scope.find('.ndxstudio-tabs-container').tabs('instance');
    };


    $self.mobileToggleInit = function () {

      $scope.find('.ndxstudio-tabs-list li:first').addClass('ndxstudio-active');
      $scope.find('.ndxstudio-tabs-content').fadeOut(100);
      $scope.find('.ndxstudio-tabs-content:first').fadeIn(400);

      $scope.find('.ndxstudio-tabs-list li').on('click', function (e) {
        e.preventDefault();
        if ($(this).parents('.ndxstudio-tabs-container').hasClass('ndxstudio-tabs-toggle-mode')) {
          if (!$(this).hasClass('ndxstudio-active')) {
            $(this).parents('.ndxstudio-tabs-list').removeClass('ndxstudio-expanded');
            $scope.find('.ndxstudio-tabs-list li').removeClass('ndxstudio-active');
            $(this).addClass('ndxstudio-active');
            $scope.find('.ndxstudio-tabs-content').fadeOut(100);
            const id = $(this).find('a').attr('href');
            $scope.find(id).fadeIn(400);
          } else {
            $(this).parents('.ndxstudio-tabs-list').toggleClass('ndxstudio-expanded');
          }
        }
      });

    };

  };

  $(window).on('elementor/frontend/init', function () {
    elementorFrontend.hooks.addAction('frontend/element_ready/ndxstudio-tabs.default', ndxstudioTabsWidgetHandler);
  });

})(jQuery);
