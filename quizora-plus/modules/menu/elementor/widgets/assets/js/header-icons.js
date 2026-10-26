// Search js
(function ($) {

    var dtHeaderIconsWidgetHandler = function($scope, $){

        $search = $scope.find("div.search-overlay");
        if( $search.length ) {
            if($search.parents('.elementor-element').hasClass('sticky-header-active')) {
                $search.find(".ndxstudio-search-form-container").remove();
            } else {
                $form = $search.find(".ndxstudio-search-form-container").clone();
                $search.find(".ndxstudio-search-form-container").remove();
                $form.appendTo( $("body") );
            }
        }

        $(document).on('click', '.ndxstudio-search-form-close', function(e){
            if ($(this).parents('.ndxstudio-search-form-container').length) {
                $(this).parents('.ndxstudio-search-form-container').removeClass('show');
            } else {
                 $('.ndxstudio-search-form-container').removeClass('show').hide();
            }
        });

        $(document).on('click', '.ndxstudio-search-icon', function(e) {
            e.preventDefault();
             var $searchItem;
            if ($(this).parents('.ndxstudio-header-icons-list-item').hasClass('search-expand')) {
                $searchItem = $(this).closest('.ndxstudio-header-icons-list-item').find('.ndxstudio-search-form-container');
            } else {
                $searchItem = $('body').find('.ndxstudio-search-form-container');
            }
           
            if($searchItem.length) {
                $('.ndxstudio-search-form-container.show').not($searchItem).removeClass('show').hide();

                if ($searchItem.hasClass('show')) {
                    $searchItem.removeClass('show').hide();
                } else {
                    $searchItem.addClass('show').show();
                }
            }
        });

        $(document).on('click', '.sticky-header-active .ndxstudio-search-icon', function(e) {
            e.preventDefault();
            var $searchItem = $(this).closest('.sticky-header-active').find('.ndxstudio-search-form-container');
            
            if ($searchItem.length) {
                $('.sticky-header-active .ndxstudio-search-form-container.show').not($searchItem).removeClass('show').hide();
                
                if (!$searchItem.hasClass('show')) {
                    $searchItem.addClass('show').show();
                }
            }
        });

        $(document).on('click', '.sticky-header-active .ndxstudio-search-form-close', function(e) {
            e.preventDefault();
            
            var $searchFormContainer = $(this).closest('.ndxstudio-search-form-container');
            
            if ($searchFormContainer.length) {
                $searchFormContainer.removeClass('show').hide();
            }
        });

        $(document).on('submit', '.ndxstudio-search-form-container form', function(e){
            var input = $(this).find('input[name="s"]');
            var msgClass = 'ndxstudio-search-msg';

            // remove old message
            $(this).find('.' + msgClass).remove();

            if(!input.val().trim()){
                e.preventDefault();

                input.focus().addClass('ndxstudio-search-error');

                // remove error when typing
                input.on('input', function(){
                    $(this).removeClass('ndxstudio-search-error');
                    $('.'+msgClass).remove();
                });
                input.on('blur', function(){
                    if(!$(this).val().trim()){
                        $(this).removeClass('ndxstudio-search-error');
                    }
                });
            }
        });


        $scope.find('.ndxstudio-shop-menu-cart-icon').on('click', function(e) {

            if($('.ndxstudio-shop-cart-widget').hasClass('activate-sidebar-widget')) {

                $('.ndxstudio-shop-cart-widget').addClass('ndxstudio-shop-cart-widget-active');
                $('.ndxstudio-shop-cart-widget-overlay').addClass('ndxstudio-shop-cart-widget-active');

                // Nice scroll script

                var winHeight = $(window).height();
                var headerHeight = $('.ndxstudio-shop-cart-widget-header').height();
                var footerHeight = $('.woocommerce-mini-cart-footer').height();

                var height = parseInt((winHeight-headerHeight-footerHeight), 10);

                $('.ndxstudio-shop-cart-widget-content').height(height).niceScroll({ cursorcolor:"#000", cursorwidth: "5px", background:"rgba(20,20,20,0.3)", cursorborder:"none" });

                e.preventDefault();
            }

        });

        // Wishlist count update
        $(document).on( 'added_to_wishlist removed_from_wishlist', function(){

            var html = $('.ndxstudio-wishlist-count');
            $.ajax({
                url: yith_wcwl_l10n.ajax_url,
                data: {
                    action: 'yith_wcwl_update_wishlist_count'
                },
                dataType: 'json',
                success: function( data ){
                    html.html( data.count );
                }
            })
        } );
    };

    //Elementor JS Hooks
    $(window).on('elementor/frontend/init', function () {

        elementorFrontend.hooks.addAction('frontend/element_ready/ndxstudio-header-icons.default', dtHeaderIconsWidgetHandler);

    });

})(jQuery);