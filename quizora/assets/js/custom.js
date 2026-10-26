jQuery.noConflict();
jQuery(document).ready(function($){
    "use strict";

    /**
     * Keyboard navigation links
     */
        if( $("ul.ndxstudio-primary-nav").length ) {
            var $children = $("ul.ndxstudio-primary-nav").find(".menu-item-has-children a");
            var $sub_menu = $("ul.ndxstudio-primary-nav").find(".sub-menu a");
            var $a        = $("ul.ndxstudio-primary-nav > li > a");

            var keyboardNavigation = false;
            jQuery(document).on('keydown', function(e){
                if(e.keyCode === 9){
                    keyboardNavigation = true;
                }
            });
            jQuery(document).on('mousedown', function(){
                keyboardNavigation = false;
            });

            $( $a ).focus(function() {
                if(keyboardNavigation){
                    $(this).parent("li").addClass('focus');
                }
            }).blur(function(){
                $(this).parent("li").removeClass('focus');
            });

            $( $children ).focus(function(){
                if(keyboardNavigation){
                    $(this).parents(".menu-item-has-children").addClass('focus');
                }
            }).blur(function(){
                $(this).parents(".menu-item-has-children").removeClass('focus');
            });

            $( $sub_menu ).focus(function(){
                if(keyboardNavigation){
                    $(this).parent("li").addClass('focus');
                }
            }).blur(function(){
                $(this).parent("li").removeClass('focus');
            });
        }

        jQuery(document).on('keydown', function( event ) {

            if(!jQuery('body').hasClass('nav-is-visible')) {
                return;
            }

            var tabKey = event.keyCode === 9;
			var shiftKey = event.shiftKey;
			var escKey = event.keyCode === 27;

            if(escKey) {
                jQuery('.mobile-menu-overlay').trigger('click');
            }

            var activeItem = jQuery(':focus');
            if(activeItem.parent().hasClass('menu-item')) {

                if( shiftKey && tabKey ) {

                    var activeMenuItem = activeItem.parent('.menu-item');
                    if(activeMenuItem.prev().hasClass('menu-item-has-children')) {
                        event.preventDefault();
                        activeMenuItem.prev().find('a:first').focus();
                    }

                } else if( !shiftKey && tabKey ) {

                    var activeMenuItem = activeItem.parent('.menu-item');
                    if(activeMenuItem.next().hasClass('menu-item-has-children')) {
                        event.preventDefault();
                        activeMenuItem.next().find('a:first').focus();
                    } else if(activeMenuItem.hasClass('menu-item-has-children')) {
                        event.preventDefault();
                        activeMenuItem.next().find('a:first').focus();
                    } else if(activeMenuItem.attr('class') == jQuery('.mobile-menu .menu-item:last').attr('class')) {
                        event.preventDefault();
                        jQuery('.mobile-menu').find('.close-nav:first a').focus();
                    } else if(activeMenuItem.attr('class') == activeMenuItem.parent('.sub-menu').find('.menu-item:last').attr('class')) {
                        event.preventDefault();
                        activeMenuItem.parent('.sub-menu').find('.close-nav:first a').focus();
                    }

                }

            } else {

                if( shiftKey && tabKey ) {

                    if(activeItem.parent('li').hasClass('close-nav')){
                        event.preventDefault();
                        if(activeItem.closest('.sub-menu').length){
                            activeItem.closest('.sub-menu').find('.menu-item:last a').focus();
                        } else {
                            jQuery('.mobile-menu .menu-item-depth-0:last a').focus();
                        }
                    }

                }

            }

        });

        // Header Height
        var header_container_height = $('body > .wrapper > .inner-wrapper > #header-wrapper > header');
        var header_assign_height = $('body');
        if( header_container_height.length ) {
            header_container_height.each(function(){
                var foot_height = $(this).height();
                header_assign_height.css('--header-height', foot_height+'px');
            });
        }

        // Footer Height

        var footer_container_height = $('body.ndxstudio-fixed-footer-enabled > .wrapper > .inner-wrapper > footer');
        var footer_assign_height = $('body.ndxstudio-fixed-footer-enabled > .wrapper > .inner-wrapper');

        if( footer_container_height.length ) {
            footer_container_height.each(function(){
                var head_height = $(this).height();
                footer_assign_height.css('--footer-height', head_height+'px');
            });
        }

    /**
     * Desktop Menu Animation
     */

        $('.animate-menu-item').parents('.menu-item').find('a')
            .mouseenter(function() {
                var animation_class = $(this).parents('.menu-item').find('.animate-menu-item').attr('data-animation');
                $(this).parents('.menu-item').find('.animate-menu-item').addClass(animation_class);
            })
            .mouseleave(function() {
                var animation_class = $(this).parents('.menu-item').find('.animate-menu-item').attr('data-animation');
                $(this).parents('.menu-item').find('.animate-menu-item').removeClass(animation_class);
            });

    /**
     * Mobile Menu
     */

        var clicked = "false";
        $('.menu-trigger').on('click', function( event ){
            event.preventDefault();

            if (clicked == "false") {
                $('html, body').css('overflow', 'hidden');
                clicked = "true";

                var menuItem = $(this).parents('.ndxstudio-header-menu').find('.ndxstudio-primary-nav:not(.ndxstudio-secondary-nav)').clone();

                // Remove animation Class
                $('[data-animation]', menuItem ).each(function(ix, ele ){
                    $(ele).removeClass('animate-menu-item');
                });

                $('<div class="mobile-menu" />').appendTo( $("body") );

                menuItem.appendTo('.mobile-menu');

                $('<div class="mobile-menu-overlay"></div>').appendTo( $("body") );

                $('.mobile-menu').toggleClass('nav-is-visible');

                $('.mobile-menu-overlay').toggleClass('is-visible');

                $('body').toggleClass('nav-is-visible');

                $('.mobile-menu').find('.close-nav:first a').focus();

                // Initializing mobile nav
                initializeMobileNav();

            } else {
                closeMobNav();
            }

        });

        // Closing Mobile Nav
        function closeMobNav() {

            var scrollPos = $(window).scrollTop();

            $('html, body').css('overflow', 'auto');
            clicked = "false";

            $('.mobile-menu, .mobile-menu-overlay').removeClass('is-visible');
            $('body').removeClass('nav-is-visible');

            $('.mobile-menu').remove();
            $('.mobile-menu-overlay').remove();

            $('.menu-trigger').focus();

            $(window).scrollTop(scrollPos);
        }

        // Initialize mobile nav
        function initializeMobileNav() {

            $('li.close-nav').on('click', function(event) {
                closeMobNav();
            });

            $('.mobile-menu-overlay').on('click', function(event) {
                closeMobNav();
            });

            // Sub Menu in Mobile Menu
            $('.menu-item-has-children > a, .page_item_has_children > a').on('click', function(event) {
                if ( $('body').hasClass('nav-is-visible') ) {
                    event.preventDefault();
                    var a = $(this).clone();
                    $(this).next('.sub-menu').find('.see-all').html(a);
                }

                var selected = $(this);
                if( selected.next('ul').hasClass('is-hidden') ) {
                    selected.next('ul.sub-menu').removeClass('is-hidden');
                } else {
                    selected.next('ul.sub-menu').addClass('is-hidden');
                }
            });

            $('.menu-item-has-children > a, .page_item_has_children > a').on('click', function(event) {

                var selected = $(this);
                selected.next('.sub-menu:not(.is-hidden)').find('a:first').focus();

            });

            // Go Back in Mobile Menu
            $('.go-back').on('click', function(event) {
                $(this).parent('ul:not(.menu)').addClass('is-hidden');
                event.preventDefault();
                $(this).parents('.menu-item').find('a:first').focus();
            });

        }

        // For Video Post
        if( $("div.ndxstudio-video-wrap").length ) {
           $("div.ndxstudio-video-wrap").fitVids();
        }

        // Smart Resize
        $(window).on("resize", function() {
            // Blog Isotope
            if( $(".apply-isotope").length ) {
                $(".apply-isotope").isotope({itemSelector : '.column',transformsEnabled:false,masonry: { columnWidth: '.grid-sizer' } });
            }
        });

        $(window).on('load', function() {

            // Gallery Post Slider
            if( ($("ul.entry-gallery-post-slider").length) && ( $("ul.entry-gallery-post-slider li").length > 1 ) ){
                $("ul.entry-gallery-post-slider").bxSlider({mode: 'fade', auto:false, video:true, pager:'', autoHover:true, adaptiveHeight:false, responsive: true });
            }

            // Blog Isotope
            if( $(".apply-isotope").length ) {
                $(".apply-isotope").isotope({itemSelector : '.column',transformsEnabled:false,masonry: { columnWidth: '.grid-sizer' } });
            }

            // Blog Equal Height
            if( $('.tpl-blog-holder.apply-equal-height').length ) {
                $(".tpl-blog-holder.apply-equal-height article").matchHeight({ property:"min-height" });
            }
        });

        if( $('.single .entry-thumb.single-preview-img a.mag-pop, a.lightbox-preview-img').length ) {
            $('.single .entry-thumb.single-preview-img a.mag-pop, a.lightbox-preview-img').magnificPopup({
                type: 'image',
                closeOnContentClick: false,
                closeBtnInside: false,
                mainClass: 'mfp-with-zoom mfp-img-mobile',
                image: {
                  verticalFit: true,
                  titleSrc: function(item) {
                    return item.el.attr('title') + ' &middot; <a class="image-source-link" href="'+item.el.attr('href')+'" target="_blank">image source</a>';
                  }
                },
                zoom: {
                  enabled: true,
                  duration: 300, // don't foget to change the duration also in CSS
                  opener: function(element) {
                    return element.find('img');
                  }
                }
            });
        }

        $("select:not(.dt-select-staff,.ndxstudio-sf-field)").each(function() {
            $(this).select2();
        });
        // Wishlist Select2
        function initWishlistSelect2() {
            var $select = jQuery('#tinvwl_product_actions');

            if ($select.length) {

                // Destroy if already initialized
                if ($select.hasClass('select2-hidden-accessible')) {
                    $select.select2('destroy');
                }

                $select.select2({
                    minimumResultsForSearch: -1,
                    width: '100%'
                });
            }
        }

        initWishlistSelect2();
        jQuery(document).ajaxComplete(function () {
            initWishlistSelect2();
        });

        $('form.wpcf7-form input').each(function(){
            $(this).parent("p").addClass('with-spinner');
        });

          // Contact form 7 Date and time picker
        $('form.wpcf7-form').each(function(){
            if (document.querySelector('.ndxstudioDateTimePicker')) {
                flatpickr(".ndxstudioDateTimePicker", {
                    enableTime: true,
                    dateFormat: "Y-m-d H:i",
                    disableMobile: "true"
                });
            }

            if (document.querySelector('.ndxstudioDatePicker')) {
                flatpickr(".ndxstudioDatePicker", {
                    enableTime: false,
                    dateFormat: "Y-m-d",
                    disableMobile: "true"
                });
            }

            if (document.querySelector('.ndxstudioTimePicker')) {
                flatpickr(".ndxstudioTimePicker", {
                    enableTime: true,
                    noCalendar: true,
                    disableMobile: "true",
                    dateFormat: "H:i",
                });
            }
        });

        /* Empty Cart Block */ 
        setTimeout(function() {
            if ($('.wp-block-woocommerce-empty-cart-block').length) {
                $('.wc-block-grid').prev('h2.wp-block-heading').remove();
                $('.wc-block-grid').remove();
            }
        }, 200);

         //comment form validation
         $('#commentform').on('submit', function (e) {
            let isValid = true;

            $('#author-error, #email-error, #comment-error').remove();

            const author = $('[name="author"]').val().trim();
            const email = $('[name="email"]').val().trim();
            const comment = $('[name="comment"]').val().trim();

            if (author.length < 2) {
            $('<div class="error" id="author-error">Please enter your name.</div>')
                .insertAfter('[name="author"]');
            isValid = false;
            }

            if (!/^\S+@\S+\.\S+$/.test(email)) {
            $('<div class="error" id="email-error">Please enter a valid email address.</div>')
                .insertAfter('[name="email"]');
            isValid = false;
            }

            if (comment.length < 4) {
            $('<div class="error" id="comment-error">Please enter a comment (minimum 4 characters).</div>')
                .insertAfter('[name="comment"]');
            isValid = false;
            }

            if (!isValid) {
            e.preventDefault();
            }
        });

});

/* Live Search*/
jQuery(document).on('submit', '.widget_product_search form', function(e){

    var input = jQuery(this).find('input[type="search"], input[name="s"]');
    var value = input.val().trim();

    if(value === ''){
        e.preventDefault();

        input
            .attr('placeholder','Enter search product')
            .addClass('ndxstudio-search-error')
            .focus();

        input.on('input', function(){
            jQuery(this).removeClass('ndxstudio-search-error');
        });

        input.on('blur', function(){
            if(!jQuery(this).val().trim()){
                jQuery(this).removeClass('ndxstudio-search-error');
            }
        });

        return false;
    }

});

jQuery(document).on('submit', '#searchform, .ndxstudio-sidebar-search-form', function(e){

    var input = jQuery(this).find('.text_input');
    var val   = input.val().trim();

    if(val === ''){
        e.preventDefault();
        e.stopImmediatePropagation();

        input
            .attr('placeholder','Enter keyword')
            .addClass('ndxstudio-search-error')
            .focus();

        input.on('blur', function(){
            if(!jQuery(this).val().trim()){
                jQuery(this).removeClass('ndxstudio-search-error');
            }
        });

        return false;
    }

});

jQuery('body').delegate('.text_input', 'keypress', function (e) {

    if (jQuery('.text_input').is(":focus")) {
        var this_item = jQuery(this),
            search_val = this_item.val(),
            security = jQuery('#search_security_nonce').val(); // get nonce value
        if (search_val == "") {
            jQuery('.quick_search_results').html("").removeClass('active');
        } else {
            jQuery.ajax({
                type: "POST",
                url: quizora_urls.ajaxurl,
                data: {
                    action: 'quizora_search_data_fetch',
                    search_val: search_val,
                    ajax_call: true,
                    function_call: 'quizora_search_data_fetch',
                    security: security // pass the form nonce
                },
                success: function (data) {
                    jQuery('.quick_search_results').addClass('active').html(data);
                }
            });
        }

    }
});

jQuery('body').on('keyup', '.text_input', function(e){

    // key codes for delete actions
    if(e.key === "Backspace" || e.key === "Delete"){

        var input = jQuery(this);
        var val   = input.val().trim();

        if(val === ''){
            input.siblings('.quick_search_results')
                 .html('')
                 .removeClass('active');
        }
    }
});

//lightbox image popup loading fix
document.addEventListener("DOMContentLoaded", function () {
    function updateActiveSlideImage() {
        const activeSlide = document.querySelector(".swiper-slide.elementor-lightbox-item.swiper-slide-active");
        if (activeSlide) {
            const zoomImage = activeSlide.querySelector(".swiper-zoom-container img");
            if (zoomImage) {
                const dataSrc = zoomImage.getAttribute("data-src");
                if (dataSrc) {
                    zoomImage.setAttribute("src", dataSrc);
                    zoomImage.removeAttribute("data-src");
                    zoomImage.classList.remove("swiper-lazy");
                    zoomImage.classList.add("swiper-lazy-loaded");
                }
            }
            const lazyPreloader = activeSlide.querySelector(".swiper-lazy-preloader");
            if (lazyPreloader) {
                lazyPreloader.remove();
            }
        }
    }

    document.addEventListener("click", function () {
        const lightboxWidget = document.querySelector(".dialog-widget.dialog-lightbox-widget.dialog-type-buttons.dialog-type-lightbox.elementor-lightbox");
        if (lightboxWidget) {
            setTimeout(updateActiveSlideImage, 1000);
        }
        else {
            setTimeout(updateActiveSlideImage, 100);
        }
        setTimeout(function () {
            const activeSlide = document.querySelector(".swiper-slide.elementor-lightbox-item.swiper-slide-active");
            if (activeSlide) {
                const nextButtons = document.querySelectorAll(".elementor-swiper-button-next");
                const prevButtons = document.querySelectorAll(".elementor-swiper-button-prev");
                nextButtons.forEach(nextButton => {
                    nextButton.addEventListener("click", function () {
                        setTimeout(updateActiveSlideImage, 1000);
                    });
                });
                prevButtons.forEach(prevButton => {
                    prevButton.addEventListener("click", function () {
                        setTimeout(updateActiveSlideImage, 1000);
                    });
                });
            }
        },);
    });
});
document.addEventListener("DOMContentLoaded", function () {

    function fixAllVisibleLazyImages() {

        const visibleImages = document.querySelectorAll(".elementor-lightbox .swiper-slide img");
        visibleImages.forEach(img => {
            const dataSrc = img.getAttribute("data-src");
            if (dataSrc) {
                img.setAttribute("src", dataSrc);
                img.removeAttribute("data-src");
                img.classList.remove("swiper-lazy");
                img.classList.add("swiper-lazy-loaded");
            }
        });

        document.querySelectorAll('.swiper-lazy-preloader').forEach(loader => loader.remove());

        if (typeof elementorProFrontend !== 'undefined' && elementorProFrontend.modules.lightbox) {
            const lightbox = elementorProFrontend.modules.lightbox.getLightboxInstance();
            if (lightbox) {
                lightbox.update();
                if (lightbox.swiper && lightbox.swiper.lazy) {
                    lightbox.swiper.params.lazy.loadPrevNext = true;
                    lightbox.swiper.params.lazy.loadPrevNextAmount = 2;
                    lightbox.swiper.lazy.load();
                }
            }
        }
    }

    document.querySelectorAll(".ndxstudio-gallery-pop-img").forEach(anchor => {
        anchor.addEventListener("click", function () {
            setTimeout(fixAllVisibleLazyImages, 400);
        });
    });

    document.addEventListener("click", function (event) {
        if (event.target.closest(".elementor-swiper-button-next, .elementor-swiper-button-prev")) {
            setTimeout(fixAllVisibleLazyImages, 400);
        }
    });

    document.addEventListener('elementor/popup/show', function () {
        setTimeout(fixAllVisibleLazyImages, 400);
    });
});
document.addEventListener("DOMContentLoaded", function () {
    // Loop through all images on the page
    document.querySelectorAll("img").forEach(function(img) {
        function setDimensions() {
            if (
                (!img.hasAttribute("width") || img.getAttribute("width") === "0") &&
                img.naturalWidth
            ) {
                img.setAttribute("width", img.naturalWidth);
            }
            if (
                (!img.hasAttribute("height") || img.getAttribute("height") === "0") &&
                img.naturalHeight
            ) {
                img.setAttribute("height", img.naturalHeight);
            }
        }
        if (img.complete) {
            setDimensions();
        } else {
            img.addEventListener("load", setDimensions);
        }
    });
});

// wordpress Gallery widget Lightbox
document.addEventListener("DOMContentLoaded", function () {

    document.querySelectorAll(".widget_media_gallery a").forEach(link => {

        const img = link.querySelector("img");
        if (!img) return;

        let full = img.src;

        // remove WP thumbnail size suffix
        full = full.replace(/-\d+x\d+(?=\.(jpg|jpeg|png|webp|gif))/i, "");

        // set full image URL
        link.href = full;

        // lightbox attributes
        link.classList.add("elementor-lightbox");
        link.dataset.elementorOpenLightbox = "yes";
        link.dataset.elementorLightboxSlideshow = "gallery";
        link.dataset.elementorLightboxTitle = img.alt || "";

    });

});

document.addEventListener("click", function () {
    setTimeout(() => {
        document.querySelectorAll(".elementor-lightbox .swiper-slide img").forEach(img => {
            if (img.dataset.src) {
                img.src = img.dataset.src;
                img.removeAttribute("data-src");
            }
        });
    }, 300);

});

document.addEventListener("DOMContentLoaded", function () {

    document.querySelectorAll(".widget_media_gallery a img").forEach(img => {
        img.addEventListener("load", () => {
            if (window.elementorProFrontend?.modules?.lightbox) {
                const lightbox = elementorProFrontend.modules.lightbox.getLightboxInstance();
                if (lightbox?.swiper) {
                    lightbox.swiper.updateSlides();
                    lightbox.swiper.updateProgress();
                }
            }
        });
    });

});


jQuery(document).ready(function ($) {
    document.addEventListener('wpcf7mailsent', function (event) {
        let form = event.target;

        setTimeout(function () {
            $(form).find('select').each(function () {
                $(this).prop('selectedIndex', 0).trigger('change.select2');
            });
        }, 300);
    });
});


jQuery(document).on('submit', '.wpcf7-form', function(e) {
    var fileInput = jQuery(this).find('input[name="resume"]')[0];
    if (fileInput && fileInput.files.length === 0) {
        jQuery(fileInput).addClass('wpcf7-not-valid');
        if (!jQuery(fileInput).siblings('.wpcf7-not-valid-tip').length) {
            jQuery(fileInput).after('<span class="wpcf7-not-valid-tip">Please upload your CV.</span>');
        }
        e.preventDefault();
        return false;
    }
});

jQuery(function ($) {

    if (!$('.ndxstudio-onepage-menu').length) {
        return;
    }

    function getMenuLinks() {
        return $('.ndxstudio-primary-nav a[href^="#"]');
    }

    function updateActiveOnScroll() {

        var scrollPos = $(window).scrollTop();
        var headerOffset = 120; // adjust if needed

        getMenuLinks().each(function () {

            var targetID = $(this).attr('href');
            var $section = $(targetID);

            if ($section.length) {

                var sectionTop = $section.offset().top - headerOffset;
                var sectionBottom = sectionTop + $section.outerHeight();

                if (scrollPos >= sectionTop && scrollPos < sectionBottom) {

                    $('.ndxstudio-primary-nav > li').removeClass('ndxstudio-active');

                    $('.ndxstudio-primary-nav a[href="' + targetID + '"]')
                        .parent('li')
                        .addClass('ndxstudio-active');

                    return false;
                }
            }
        });
    }

    $(document).on('click', '.ndxstudio-primary-nav > li > a', function () {

        var targetID = $(this).attr('href');

        if (targetID.startsWith('#')) {

            $('.ndxstudio-primary-nav > li').removeClass('ndxstudio-active');

            $('.ndxstudio-primary-nav a[href="' + targetID + '"]')
                .parent('li')
                .addClass('ndxstudio-active');
        }
    });

    $(window).on('scroll', function () {
        updateActiveOnScroll();
    });

    setTimeout(function(){
        updateActiveOnScroll();
    }, 300);

});