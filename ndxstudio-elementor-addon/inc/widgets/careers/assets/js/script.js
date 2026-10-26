(function ($) {
    "use strict";

    var ndxstudioCareersWidgetHandler = function ($scope, $) {

        var careerItems = $scope.find('.ndxstudio-career-item');

        var observer = new IntersectionObserver(entries => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    setTimeout(() => {
                        entry.target.classList.remove('ndxstudio-invisible');
                        entry.target.classList.add('ndxstudio__animated');
                    }, 600);
                }
            });
        }, {
            threshold: 0.5
        });

        careerItems.each(function () {
            this.classList.add('ndxstudio-invisible');
            observer.observe(this);
        });

        /* Popup Script */
        $scope.on('click', '.ndxstudio-career-popup', function (e) {
            e.preventDefault();

            let id = $(this).data('id');
            let $popup = $('#career-popup-' + id);

            if ($popup.length) {

                if (!$popup.parent().is('body')) {
                    $('body').append($popup);
                }

                $popup.fadeIn(200).addClass('active');
                $('body').addClass('career-popup-open');
            }
        });

        $(document).off('click', '.career-popup-close');
        $(document).off('click', '.career-popup-container');

        $(document).on('click', '.career-popup-close', function () {
            $(this).closest('.career-popup-container')
                .fadeOut(200)
                .removeClass('active');

            $('body').removeClass('career-popup-open');
        });

        $(document).on('click', '.career-popup-container', function (e) {
            if ($(e.target).is('.career-popup-container')) {
                $(this).fadeOut(200).removeClass('active');
                $('body').removeClass('career-popup-open');
            }
        });

    };


    $(window).on('elementor/frontend/init', function () {
        elementorFrontend.hooks.addAction( 'frontend/element_ready/ndxstudio-careers.default', ndxstudioCareersWidgetHandler );
    });

})(jQuery);
