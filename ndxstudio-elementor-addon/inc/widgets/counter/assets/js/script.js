(function ($) {
  const ndxstudioCounterWidgetHandler = function ($scope) {
    const $counters = $scope.find('.ndxstudio-content-counter-number');
    function isInViewport($el) {
      const elementTop = $el.offset().top;
      const elementBottom = elementTop + $el.outerHeight();
      const viewportTop = $(window).scrollTop();
      const viewportBottom = viewportTop + $(window).height();
      return elementBottom > viewportTop && elementTop < viewportBottom;
    }
    function startCounter($el) {
      if ($el.hasClass('ndxstudio-counter-started')) return;
      $el.addClass('ndxstudio-counter-started');
      $el.countTo({
        decimals: 2,
        formatter: function (value, options) {
          let toValue = $(this).data('to');
          return Number.isInteger(toValue)
            ? value.toFixed(0)
            : value.toFixed(options.decimals);
        }
      });
    }
    function checkAndStart() {
      $counters.each(function () {
        const $this = $(this);
        if (isInViewport($this)) {
          startCounter($this);
        }
      });
    }
    checkAndStart();
    $(window).on('scroll', function () {
      checkAndStart();
    });
  };
  $(window).on('elementor/frontend/init', function () {
    elementorFrontend.hooks.addAction(
      'frontend/element_ready/ndxstudio-counter.default',
      ndxstudioCounterWidgetHandler
    );
  });
})(jQuery);