jQuery(document).ready(function($) {
    "use strict";
     
    $('.ndxstudio-taxonomy-swiper.swiper-container').each(function() {
        var $swiperContainer = $(this);
        var widget_id = $swiperContainer.data('widget_id'); 
        var $currentSwiperContainer = $('.ndxstudio-taxonomy-swiper.' + widget_id + '.swiper-container');
        
        var settings = $currentSwiperContainer.data('settings');

        if (!settings) {
            return;  
        }

        if (typeof settings === 'string') {
            settings = JSON.parse(settings);
        }

        var currentDeviceMode = typeof elementorFrontend !== 'undefined' ? elementorFrontend.getCurrentDeviceMode() : 'desktop';
        var slidesPerView = settings.slides_to_show;
        var spaceBetween = settings.space_between_gaps && settings.space_between_gaps[currentDeviceMode] ? 
                           settings.space_between_gaps[currentDeviceMode] : 0;
        var loop = settings.loop === "true"; 
        var arrows = settings.arrows === "true"; 
        var bulletpagination = settings.bulletpagination === "true"; 

      
        var breakpoints = {};
        if (settings.responsive && Array.isArray(settings.responsive)) {
            settings.responsive.forEach(function(breakpoint) {
                breakpoints[breakpoint.breakpoint] = {
                    slidesPerView: breakpoint.toshow,
                    spaceBetween: spaceBetween,
                };
            });
        }
 
        var paginationConfig;
        if (bulletpagination) {
            paginationConfig = {
                el: $currentSwiperContainer.find('.swiper-pagination')[0],
                clickable: true,
                renderBullet: function (index, className) {
                    return '<span class="' + className + '"></span>';
                },
            };
        } else {
            paginationConfig = {
                el: $currentSwiperContainer.find('.swiper-pagination')[0],
                type: 'progressbar',
            };
        }
 
        var swiper = new Swiper($currentSwiperContainer[0], {
            slidesPerView: slidesPerView,
            spaceBetween: spaceBetween,
            loop: loop,
            pagination: paginationConfig,
            navigation: {
                nextEl: $currentSwiperContainer.find('.ndxstudio-taxonomy-swiper-button-next')[0],
                prevEl: $currentSwiperContainer.find('.ndxstudio-taxonomy-swiper-button-prev')[0],
            },
            breakpoints: breakpoints,
        });

        swiper.navigation.enabled = arrows;
        swiper.update();
    });
});