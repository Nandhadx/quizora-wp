jQuery.noConflict();

jQuery(document).ready(function($){
    "use strict";

    var currentWidth = window.innerWidth || document.documentElement.clientWidth;

    if(currentWidth < '1200') {
        $('.product-layout-controller').parents('.product-loop-sorting-item').addClass('hidden');
    }

    if(currentWidth < '768') {
        $('.product-display-controller').parents('.product-loop-sorting-item').addClass('hidden');
    }

    // if($('#primary').hasClass('page-with-sidebar')) {
    //     $('.product-layout-controller').parents('.product-loop-sorting-item').addClass('hidden');
    // }


    // Product Change Layout
    if( $('.product-change-layout').length ){
        $('.product-change-layout').find('span').on('click', function(e){

            var this_item = $(this);

            this_item.parents('.container').find('ul.products').addClass('product-loader');


            this_item.parents('.product-change-layout').find('span').removeClass('active');
            this_item.addClass('active');

            if(this_item.parents('section').hasClass('page-with-sidebar')) {

                var $column = this_item.data('column');
                if($column == 1) {
                    var $column_class = 'ndxstudio-col-xs-12 ndxstudio-col-sm-12 ndxstudio-col-md-12 ndxstudio-col-lg-12';
                    var $ndxstudio_column = 'ndxstudio-columns-1';
                } else if($column == 2) {
                    var $column_class = 'ndxstudio-col-xs-12 ndxstudio-col-sm-12 ndxstudio-col-md-6 ndxstudio-col-qxlg-6 ndxstudio-col-qxlg-6 ndxstudio-col-lg-6';
                    var $ndxstudio_column = 'ndxstudio-columns-2';
                } else if($column == 3) {
                    var $column_class = 'ndxstudio-col-xs-12 ndxstudio-col-sm-12 ndxstudio-col-md-6 ndxstudio-col-qxlg-4 ndxstudio-col-hxlg-4 ndxstudio-col-lg-4';
                    var $ndxstudio_column = 'ndxstudio-columns-3';
                } else if($column == 4) {
                    var $column_class = 'ndxstudio-col-xs-12 ndxstudio-col-sm-12 ndxstudio-col-md-6 ndxstudio-col-qxlg-4 ndxstudio-col-hxlg-4 ndxstudio-col-lg-4';
                    var $ndxstudio_column = 'ndxstudio-columns-4';
                } else if($column == 5) {
                    var $column_class = 'ndxstudio-col ndxstudio-col-xs-12 ndxstudio-col-sm-12 ndxstudio-col-md-6 ndxstudio-col-qxlg-4 ndxstudio-col-hxlg-4 ndxstudio-col-lg-4 ndxstudio-col-lg-1b5';
                    var $ndxstudio_column = 'ndxstudio-columns-5';
                }

            } else {

                var $column = this_item.data('column');
                if($column == 1) {
                    var $column_class = 'ndxstudio-col-xs-12 ndxstudio-col-sm-12 ndxstudio-col-md-12 ndxstudio-col-lg-12';
                    var $ndxstudio_column = 'ndxstudio-columns-1';
                } else if($column == 2) {
                    var $column_class = 'ndxstudio-col-xs-12 ndxstudio-col-sm-6 ndxstudio-col-md-6 ndxstudio-col-qxlg-6 ndxstudio-col-hxlg-6 ndxstudio-col-lg-6';
                    var $ndxstudio_column = 'ndxstudio-columns-2';
                } else if($column == 3) {
                    var $column_class = 'ndxstudio-col-xs-12 ndxstudio-col-sm-6 ndxstudio-col-md-6 ndxstudio-col-qxlg-4 ndxstudio-col-hxlg-4 ndxstudio-col-lg-4';
                    var $ndxstudio_column = 'ndxstudio-columns-3';
                } else if($column == 4) {
                    var $column_class = 'ndxstudio-col-xs-12 ndxstudio-col-sm-6 ndxstudio-col-md-6 ndxstudio-col-qxlg-4 ndxstudio-col-hxlg-3 ndxstudio-col-lg-3';
                    var $ndxstudio_column = 'ndxstudio-columns-4';
                } else if($column == 5) {
                    var $column_class = 'ndxstudio-col ndxstudio-col-xs-12 ndxstudio-col-sm-12 ndxstudio-col-md-6 ndxstudio-col-qxlg-4 ndxstudio-col-hxlg-4 ndxstudio-col-lg-4 ndxstudio-col-lg-1b5';
                    var $ndxstudio_column = 'ndxstudio-columns-5';
                }

            }

            var $holder = this_item.parents('.container').find('ul.products .ndxstudio-col');
            var $ndxstudio_col = this_item.parents('.container').find('ul.products');

            $holder.removeClass('ndxstudio-col-xs-12 ndxstudio-col-sm-12 ndxstudio-col-md-12 ndxstudio-col-lg-12 ndxstudio-col-xs-12 ndxstudio-col-sm-12 ndxstudio-col-md-6 ndxstudio-col-qxlg-6 ndxstudio-col-qxlg-6 ndxstudio-col-lg-6 ndxstudio-col-xs-12 ndxstudio-col-sm-12 ndxstudio-col-md-6 ndxstudio-col-qxlg-4 ndxstudio-col-hxlg-4 ndxstudio-col-lg-4 ndxstudio-col-xs-12 ndxstudio-col-sm-12 ndxstudio-col-md-6 ndxstudio-col-qxlg-4 ndxstudio-col-hxlg-4 ndxstudio-col-lg-4 ndxstudio-col-xs-12 ndxstudio-col-sm-12 ndxstudio-col-md-12 ndxstudio-col-lg-12 ndxstudio-col-xs-12 ndxstudio-col-sm-6 ndxstudio-col-md-6 ndxstudio-col-qxlg-6 ndxstudio-col-hxlg-6 ndxstudio-col-lg-6 ndxstudio-col-xs-12 ndxstudio-col-sm-6 ndxstudio-col-md-6 ndxstudio-col-qxlg-4 ndxstudio-col-hxlg-4 ndxstudio-col-lg-4 ndxstudio-col-xs-12 ndxstudio-col-sm-6 ndxstudio-col-md-6 ndxstudio-col-qxlg-4 ndxstudio-col-hxlg-3 ndxstudio-col-lg-3 first');
            $holder.addClass($column_class);

            $ndxstudio_col.removeClass('ndxstudio-columns-4 ndxstudio-columns-3 ndxstudio-columns-2 first');
            $ndxstudio_col.addClass($ndxstudio_column);

            this_item.parents('.container').find('ul.products').removeClass('product-loader');

            // Product Listing Isotope
            setTimeout( function() {
                $('.products-apply-isotope').each(function() {
                    if(!$(this).hasClass('swiper-wrapper')) {
                        $(this).isotope({itemSelector : '.ndxstudio-col', transformsEnabled:false });
                    }
                });
            }, 900 );

            e.preventDefault();

        });
    }

    // Product List Options
    if( $('.product-list-options').length ){
        $('.product-list-options').find('span').on('click', function(e){

            var this_item = $(this);

            this_item.parents('.container').find('ul.products').addClass('product-loader');


            this_item.parents('.product-list-options').find('span').removeClass('active');
            this_item.addClass('active');


            var $list_option = this_item.data('list-option');
            if($list_option == 'right-thumb') {
                var $list_option_class = 'product-list-right-thumb';
            } else {
                var $list_option_class = 'product-list-left-thumb';
            }

            var $holder = this_item.parents('.container').find('ul.products li.product:not(.product-category)');

            $holder.removeClass('product-list-left-thumb product-list-right-thumb');
            $holder.addClass($list_option_class);

            this_item.parents('.container').find('ul.products').removeClass('product-loader');

            e.preventDefault();

        });
    }

    // Product Change Display View
    if( $('.product-change-display').length ){
        $('.product-change-display').find('span').on('click', function(e){

            var this_item = $(this);

            this_item.parents('.container').find('ul.products').addClass('product-loader');
            var display_type = this_item.data('display');
            if( display_type == 'list' ) {
                this_item.parents('.container').find('ul.products').addClass('list-product-active');
            } else {
                this_item.parents('.container').find('ul.products').removeClass('list-product-active');
            }

            this_item.parents('.product-change-display').find('span').removeClass('active');
            this_item.addClass('active');

            var $display = this_item.data('display');

            if($display == 'list') {
                this_item.parents('.product-loop-sorting').find('.product-layout-controller').addClass('hidden');
                this_item.parents('.product-loop-sorting').find('.product-list-options-controller').removeClass('hidden');
            } else {
                this_item.parents('.product-loop-sorting').find('.product-layout-controller').removeClass('hidden');
                this_item.parents('.product-loop-sorting').find('.product-list-options-controller').addClass('hidden');
            }
            this_item.parents('.product-loop-sorting').find('.product-change-layout span').removeClass('active');
            this_item.parents('.product-loop-sorting').find('.product-change-layout span[data-column=4]').addClass('active');

            this_item.parents('.container').find('ul.products').removeClass('ndxstudio-columns-');

            this_item.parents('.product-loop-sorting').find('.product-list-options span').removeClass('active');
            this_item.parents('.product-loop-sorting').find('.product-list-options span[data-list-option=left-thumb]').addClass('active');


            var $holder = this_item.parents('.container').find('ul.products li.product');

            $.each( $holder, function( i, val ) {

                $(val).removeClass('product-grid-view product-list-view product-list-left-thumb product-list-right-thumb');

                if(($display == 'list' && $(val).hasClass('product-category')) || $display == 'grid') {

                    $(val).addClass('product-grid-view');

                    $(val).find('.ndxstudio-col').removeClass('ndxstudio-col-xs-12 ndxstudio-col-sm-12 ndxstudio-col-md-12 ndxstudio-col-lg-12 ndxstudio-col-xs-12 ndxstudio-col-sm-12 ndxstudio-col-md-6 ndxstudio-col-qxlg-6 ndxstudio-col-qxlg-6 ndxstudio-col-lg-6 ndxstudio-col-xs-12 ndxstudio-col-sm-12 ndxstudio-col-md-6 ndxstudio-col-qxlg-4 ndxstudio-col-hxlg-4 ndxstudio-col-lg-4 ndxstudio-col-xs-12 ndxstudio-col-sm-12 ndxstudio-col-md-6 ndxstudio-col-qxlg-4 ndxstudio-col-hxlg-4 ndxstudio-col-lg-4 ndxstudio-col-xs-12 ndxstudio-col-sm-12 ndxstudio-col-md-12 ndxstudio-col-lg-12 ndxstudio-col-xs-12 ndxstudio-col-sm-6 ndxstudio-col-md-6 ndxstudio-col-qxlg-6 ndxstudio-col-hxlg-6 ndxstudio-col-lg-6 ndxstudio-col-xs-12 ndxstudio-col-sm-6 ndxstudio-col-md-6 ndxstudio-col-qxlg-4 ndxstudio-col-hxlg-4 ndxstudio-col-lg-4 ndxstudio-col-xs-12 ndxstudio-col-sm-6 ndxstudio-col-md-6 ndxstudio-col-qxlg-4 ndxstudio-col-hxlg-3 ndxstudio-col-lg-3 first');

                    if(this_item.parents('section').hasClass('page-with-sidebar')) {
                        $(val).find('.ndxstudio-col').addClass('ndxstudio-col ndxstudio-col-xs-12 ndxstudio-col-sm-12 ndxstudio-col-md-6 ndxstudio-col-qxlg-4 ndxstudio-col-hxlg-4 ndxstudio-col-lg-4');
                    } else {
                        $(val).find('.ndxstudio-col').addClass('ndxstudio-col ndxstudio-col-xs-12 ndxstudio-col-sm-6 ndxstudio-col-md-6 ndxstudio-col-qxlg-4 ndxstudio-col-hxlg-3 ndxstudio-col-lg-3');
                    }

                } else {

                    $(val).addClass('product-list-view product-list-left-thumb');

                    $(val).find('.ndxstudio-col').removeClass('ndxstudio-col-xs-12 ndxstudio-col-sm-12 ndxstudio-col-md-12 ndxstudio-col-lg-12 ndxstudio-col-xs-12 ndxstudio-col-sm-12 ndxstudio-col-md-6 ndxstudio-col-qxlg-6 ndxstudio-col-qxlg-6 ndxstudio-col-lg-6 ndxstudio-col-xs-12 ndxstudio-col-sm-12 ndxstudio-col-md-6 ndxstudio-col-qxlg-4 ndxstudio-col-hxlg-4 ndxstudio-col-lg-4 ndxstudio-col-xs-12 ndxstudio-col-sm-12 ndxstudio-col-md-6 ndxstudio-col-qxlg-4 ndxstudio-col-hxlg-4 ndxstudio-col-lg-4 ndxstudio-col-xs-12 ndxstudio-col-sm-12 ndxstudio-col-md-12 ndxstudio-col-lg-12 ndxstudio-col-xs-12 ndxstudio-col-sm-6 ndxstudio-col-md-6 ndxstudio-col-qxlg-6 ndxstudio-col-hxlg-6 ndxstudio-col-lg-6 ndxstudio-col-xs-12 ndxstudio-col-sm-6 ndxstudio-col-md-6 ndxstudio-col-qxlg-4 ndxstudio-col-hxlg-4 ndxstudio-col-lg-4 ndxstudio-col-xs-12 ndxstudio-col-sm-6 ndxstudio-col-md-6 ndxstudio-col-qxlg-4 ndxstudio-col-hxlg-3 ndxstudio-col-lg-3 first');
                    $(val).find('.ndxstudio-col').addClass('ndxstudio-col-xs-12 ndxstudio-col-sm-12 ndxstudio-col-md-12 ndxstudio-col-lg-12');

                }

            });

            this_item.parents('.container').find('ul.products').removeClass('product-loader');

            // Product Listing Isotope
            setTimeout( function() {
                $('.products-apply-isotope').each(function() {
                    if(!$(this).hasClass('swiper-wrapper')) {
                        $(this).isotope({itemSelector : '.ndxstudio-col', transformsEnabled:false });
                    }
                });
            }, 900 );

            e.preventDefault();

        });
    }

    // Product filters
    $('.product-loop-filters-area-group').each(function () {
        $(this).find('.product-loop-filters-area-title').on('click', function(e){
            var $contentItem = $(this).parents('.product-loop-sorting').next('.product-loop-filters-area-content');
            if($contentItem.length) {
                if($contentItem.hasClass('hide')) {
                    $contentItem.slideDown().removeClass('hide');
                } else {
                    $contentItem.slideUp().addClass('hide');
                }
            }
        });
    });
    var $products = $('ul.products');
    var savedView = localStorage.getItem('ndxstudio_product_view');

    if (savedView) {
        if (savedView === 'list') {
            $products.addClass('list-product-active');
            $('.product-change-display span[data-display="list"]').addClass('active');
            $('.product-change-display span[data-display="grid"]').removeClass('active');
            $('.product-loop-sorting .product-layout-controller').addClass('hidden');
            $('.product-loop-sorting .product-list-options-controller').removeClass('hidden');
        } else {
            $products.removeClass('list-product-active');
            $('.product-change-display span[data-display="grid"]').addClass('active');
            $('.product-change-display span[data-display="list"]').removeClass('active');
            $('.product-loop-sorting .product-layout-controller').removeClass('hidden');
            $('.product-loop-sorting .product-list-options-controller').addClass('hidden');
        }
    }
    $('.product-change-display span').on('click', function() {
        var view = $(this).data('display');
        localStorage.setItem('ndxstudio_product_view', view);
    });

});