// hamburger menu js
(function ($) {

    var hamber_menu_left = $('.ndxstudio-hamburger-header-menu');
    var hamber_menu_left_asign = $('.ndxstudio-hamburger-header-menu > .hamburger-menu-container');
    if( hamber_menu_left.length ) {
        hamber_menu_left.each(function(){
            var hamber_left = $(this).offset().left;
            hamber_menu_left_asign.css('--hamber-left', hamber_left+'px');
        });
    }

    var menu_container = $('#menuToggleNav .hamburger-menu-container ul > li.menu-item-has-children a:has(+ ul)');
    menu_container.click( function() {
        $(this).toggleClass('ndxstudio-active');
    } );

    menu_container.attr('href', 'javascript:void(0)')

})(jQuery);