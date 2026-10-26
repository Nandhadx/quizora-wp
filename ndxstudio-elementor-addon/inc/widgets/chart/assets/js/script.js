(function ($) {

  const ndxstudioChartWidgetHandler = function($scope, $) {

    const $chartItem = $scope.find('.ndxstudio-chart-container');
    if (!$chartItem.length) return;

    const settings = $chartItem.data('chart-settings');
    if (!settings) return;

    const canvas = $scope.find('.' + settings.moduleId)[0];
    if (!canvas) return;

    const deviceMode = elementorFrontend.getCurrentDeviceMode();

    /* ===== RESPONSIVE ===== */
    settings.chartLegend.labels.boxWidth = settings.responsiveData.legend_width[deviceMode];
    settings.chartLegend.labels.boxHeight = settings.responsiveData.legend_height[deviceMode];
    settings.chartLegend.labels.padding = settings.responsiveData.legend_margin[deviceMode];
    settings.chartLegend.labels.font.size = settings.responsiveData.legend_font_size[deviceMode];

    /* ===== BASE CONFIG ===== */
    let config = {
      type: settings.chartType,
      data: settings.chartData,

      options: {
        responsive: true,
        maintainAspectRatio: false,

        plugins: {
          legend: settings.chartLegend,
          tooltip: settings.chartTooltip,
        },

        animation: settings.chartAnimation
      }
    };

    // BAR + LINE FIXES
    if (settings.chartType === 'bar' || settings.chartType === 'line') {

      const allValues = config.data.datasets.flatMap(ds => ds.data);
      const maxVal = Math.max(...allValues);
      const step = settings.yAxisStep || 10;

      config.options.scales = {
        x: {
          display: true
        },
        y: {
          min: 0,
          max: Math.ceil(maxVal / step) * step, 
          ticks: {
            stepSize: step
          }
        }
      };

      // BAR specific
      if (settings.chartType === 'bar') {
        config.data.datasets.forEach(function(ds) {
          ds.borderSkipped = false;
        });
      }
    }

    /* ===== DOUGHNUT / PIE FIX ===== */
    if (settings.chartType === 'doughnut' || settings.chartType === 'pie') {
      config.options.cutout = (settings.chartType === 'pie') ? 0 : (settings.chartCutoutPercentage || '50%');
      config.data.datasets.forEach(function(ds) {
        ds.borderAlign = ds.borderAlign || 'inner';
      });
    }

    /* ===== LINE FIX ===== */
    if (settings.chartType === 'line') {
      config.data.datasets.forEach(function(ds) {
        ds.fill = ds.fill || false;
        ds.tension = ds.tension || 0.4;
        ds.pointRadius = 4;
      });

      config.options.interaction = {
        mode: 'index',
        intersect: false
      };
    }

    /* ===== INIT ===== */
    new Chart(canvas, config);

  };

  $(window).on('elementor/frontend/init', function () {
    elementorFrontend.hooks.addAction( 'frontend/element_ready/ndxstudio-chart.default', ndxstudioChartWidgetHandler );
  });

})(jQuery);
