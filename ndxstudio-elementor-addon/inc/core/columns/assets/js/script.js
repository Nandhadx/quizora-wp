(function ($) {

    const ndxstudioColumnsHandler = function($scope) {
        const instance = new ndxstudioColumnsHandlerInit($scope);
    };

    const ndxstudioColumnsHandlerInit = function($scope) {

		$('.ndxstudio-sticky-css').each(function() {
			const $stickyClass = $(this);
			const stickySettings = $stickyClass.data('ndxstudio-settings');
			if (stickySettings && stickySettings.sticky === true) {
				const container_id = stickySettings.id; 
				const selector = `.ndxstudio-sticky-column-css-${container_id}`;

                var ndxstudio_stickyColumns = document.querySelectorAll(selector);
                
                ndxstudio_stickyColumns.forEach(function(ndxstudio_column) {

                    if (ndxstudio_column.querySelector('.ndxstudio-sticky-inner-wrapper')) {
                        return; 
                    }

                    var ndxstudio_inner__Wrapper = document.createElement('div');
                    ndxstudio_inner__Wrapper.className = 'ndxstudio-sticky-inner-wrapper e-con-inner';
                
                    while (ndxstudio_column.firstChild) {
                        ndxstudio_inner__Wrapper.appendChild(ndxstudio_column.firstChild);
                    }
                
                    ndxstudio_column.appendChild(ndxstudio_inner__Wrapper);
                });
            }

		});
    };

    $(window).on('elementor/frontend/init', function () {
		elementorFrontend.hooks.addAction( 'frontend/element_ready/container', ndxstudioColumnsHandler );
    });

})(jQuery);