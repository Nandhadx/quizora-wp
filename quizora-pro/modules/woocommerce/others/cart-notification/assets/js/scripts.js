jQuery.noConflict();

jQuery(document).ready(function($){
    "use strict";

    // After adding product to cart
    $('body').on('added_to_cart', function(e) {

        if($('.ndxstudio-shop-cart-widget').hasClass('activate-sidebar-widget')) {

            $('.ndxstudio-shop-cart-widget').addClass('ndxstudio-shop-cart-widget-active');
            $('.ndxstudio-shop-cart-widget-overlay').addClass('ndxstudio-shop-cart-widget-active');

            // Nice scroll script

            var winHeight = $(window).height();
            var headerHeight = $('.ndxstudio-shop-cart-widget-header').height();
            var footerHeight = $('.woocommerce-mini-cart-footer').height();

            var height = parseInt((winHeight-headerHeight-footerHeight), 10);

            $('.ndxstudio-shop-cart-widget-content').height(height).niceScroll({ cursorcolor:"#000", cursorwidth: "5px", background:"rgba(20,20,20,0.3)", cursorborder:"none" });

        }

        if($('.ndxstudio-shop-cart-widget').hasClass('cart-notification-widget')) {

            $('.ndxstudio-shop-cart-widget').addClass('ndxstudio-shop-cart-widget-active');
            $('.ndxstudio-shop-cart-widget-overlay').addClass('ndxstudio-shop-cart-widget-active');
            setTimeout( function(){
                $('.ndxstudio-shop-cart-widget').removeClass('ndxstudio-shop-cart-widget-active');
                $('.ndxstudio-shop-cart-widget-overlay').removeClass('ndxstudio-shop-cart-widget-active');
            }, 2400 );

        }

        e.preventDefault();
    });

    $('body').on('click', '.ndxstudio-shop-cart-widget-close-button, .ndxstudio-shop-cart-widget-overlay', function( e ) {
        $('.ndxstudio-shop-cart-widget').removeClass('ndxstudio-shop-cart-widget-active');
        $('.ndxstudio-shop-cart-widget-overlay').removeClass('ndxstudio-shop-cart-widget-active');
        e.preventDefault();
    });

});