(function ($) {
    "use strict";

    function cursorEffects(){

        const cursorInnerEl = document.querySelector('.ndxstudio-cursor-inner');
        const cursorOuterEl = document.querySelector('.ndxstudio-cursor-outer');

        // on mouse move
        window.onmousemove = function (event) {
            cursorOuterEl.style.transform = 'translate('+ event.clientX + 'px, ' + event.clientY + 'px' +')';
            cursorInnerEl.style.transform = 'translate3d('+ event.clientX + 'px, ' + event.clientY + 'px' +', 0px)';
        }

        // Links hover
        $('body').on('mouseenter', 'a, button', function() {
            cursorInnerEl.classList.add('ndxstudio-cursor-link-hover');
            cursorOuterEl.classList.add('ndxstudio-cursor-link-hover');
        });

        $('body').on('mouseleave', 'a, button', function() {
            cursorInnerEl.classList.remove('ndxstudio-cursor-link-hover');
            cursorOuterEl.classList.remove('ndxstudio-cursor-link-hover');
        });

        // Image hover
        $('body').on('mouseenter', '.elementor-widget-ndxstudio-lightbox', function() {
            cursorInnerEl.classList.add('ndxstudio-cursor-lightbox-hover');
            cursorOuterEl.classList.add('ndxstudio-cursor-lightbox-hover');
        });

        $('body').on('mouseleave', '.elementor-widget-ndxstudio-lightbox', function() {
            cursorInnerEl.classList.remove('ndxstudio-cursor-lightbox-hover');
            cursorOuterEl.classList.remove('ndxstudio-cursor-lightbox-hover');
        });

        // Swiper hover
        $('body').on('mouseenter', '.swiper-wrapper, .slick-slider, .pswp', function() {
            cursorInnerEl.classList.add('ndxstudio-carousel-hover');
            cursorOuterEl.classList.add('ndxstudio-carousel-hover');
            if($(this).parents().hasClass('ndxstudio-product-vertical-thumb') || $(this).parents().hasClass('swiper-container-vertical')) {
                cursorInnerEl.classList.add('ndxstudio-vertical-carousel-hover');
                cursorOuterEl.classList.add('ndxstudio-vertical-carousel-hover');
            }
        });

        $('body').on('mouseleave', '.swiper-wrapper, .slick-slider, .pswp', function() {
            cursorInnerEl.classList.remove('ndxstudio-carousel-hover');
            cursorOuterEl.classList.remove('ndxstudio-carousel-hover');
            if($(this).parents().hasClass('ndxstudio-product-vertical-thumb') || $(this).parents().hasClass('swiper-container-vertical')) {
                cursorInnerEl.classList.remove('ndxstudio-vertical-carousel-hover');
                cursorOuterEl.classList.remove('ndxstudio-vertical-carousel-hover');
            }
        });

        cursorInnerEl.style.visibility = 'visible';
        cursorOuterEl.style.visibility = 'visible';

        // Mouse hide after body tag
        $(document).mouseleave(function() { 
            cursorInnerEl.style.visibility = 'hidden';
            cursorOuterEl.style.visibility = 'hidden';
        });

        $(document).mouseenter(function() {
            cursorInnerEl.style.visibility = 'visible';
            cursorOuterEl.style.visibility = 'visible';
        });


    }

    if(ndxstudioCursorObjects.enableCursorEffect) {
        cursorEffects();
    }

})(jQuery);