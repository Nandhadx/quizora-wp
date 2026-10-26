var ndxstudioPortfolioFrontendUtils = {

	ndxstudioPortfolioListingsListingIsotope : function($appended = false) {

	    jQuery('.ndxstudio-listings-item-apply-isotope .ndxstudio-listings-item-container').each(function() {

	    	var this_item = jQuery(this);

	        var $grid = this_item.isotope({
				itemSelector: '.ndxstudio-column',
				percentPosition: true,
				masonry: {
					columnWidth: '.grid-sizer'
				}
	        });

            if($appended) {
                $grid.isotope('reloadItems');
            }

			window.setTimeout(function(){
				this_item.isotope();
			}, 1400);

	    });

        jQuery('.ndxstudio-listings-item-apply-isotope .ndxstudio-listings-item-container').each(function() {

	    	var this_item = jQuery(this);

	        this_item.isotope();

	    });

	    jQuery('.ndxstudio-listings-item-apply-isotope .ndxstudio-listings-item-isotope-filter').each(function() {

	    	var isotope_filter = jQuery(this);

			isotope_filter.find('a').on('click', function() {

				isotope_filter.find('a').removeClass('active-sort');
				var selector = jQuery(this).attr('data-filter');
				jQuery(this).addClass('active-sort');

				ndxstudioPortfolioFrontendUtils.ndxstudioPortfolioImagePopup();

				jQuery(this).parents('.ndxstudio-listings-item-apply-isotope').find('.ndxstudio-listings-item-container').isotope({ filter: selector, masonry: {  }, animationEngine : 'jquery' });

				return false;

			});

	    });


	},

	ndxstudioResponsiveIsotopeFilter: function () {

		jQuery('.ndxstudio-listings-item-isotope-filter').each(function () {

			var container = jQuery(this);

			container.next('.ndxstudio-filter-dropdown').remove();

			if (window.innerWidth < 768) {

				var dropdown = jQuery('<div class="ndxstudio-filter-dropdown"></div>');
				var selected = jQuery('<span class="ndxstudio-selected"></span>');
				var list = jQuery('<ul></ul>');
				var activeText = '';

				container.find('a').each(function () {

					var a = jQuery(this);
					var filterVal = a.attr('data-filter');
					var labelText = a.text().trim();

					var li = jQuery('<li data-filter="'+filterVal+'">'+labelText+'</li>');
					list.append(li);

					if (a.hasClass('active-sort')) {
						activeText = labelText;
						li.addClass('active');
					}

				});

				if (activeText === '') {
					activeText = container.find('a:first').text().trim();
				}

				selected.text(activeText);

				dropdown.append(selected).append(list);
				container.hide().after(dropdown);

				/* toggle dropdown */
				selected.on('click', function () {
					dropdown.toggleClass('open');
				});

				/* select option */
				dropdown.find('li').on('click', function () {

					var li = jQuery(this);
					var value = li.data('filter');
					var text = li.text();

					dropdown.find('li').removeClass('active');
					li.addClass('active');

					selected.text(text);
					dropdown.removeClass('open');

					container.find('a').removeClass('active-sort');
					container.find('a[data-filter="'+value+'"]').addClass('active-sort');

					var wrap = container.closest('.ndxstudio-listings-item-apply-isotope');
					var grid = wrap.find('.ndxstudio-listings-item-container');

					grid.isotope({ filter: value });

					ndxstudioPortfolioFrontendUtils.ndxstudioPortfolioListingsListingIsotope(false);

				});

				/* close when clicking outside */
				jQuery(document).on('click.ndxstudioDropdown', function (e) {
					if (!dropdown.is(e.target) && dropdown.has(e.target).length === 0) {
						dropdown.removeClass('open');
					}
				});

			} else {

				container.show();
				container.next('.ndxstudio-filter-dropdown').remove();

			}

		});

	},
	
	ndxstudioPortfolioListingCarousel : function($scope, $) {

		const $carouselItem = $scope.find('.ndxstudio-listing-output-data-holder');
		const $moduleId = $carouselItem.data('moduleid');
		const $carouselresponsive = $carouselItem.data('carouselresponsive');
	
		const $carouselcarouseleffect = $scope.data('carouseleffect');
		const $carouselcarouselautoplay = $scope.data('carouselautoplay');
		const $carouselslidesperview = $scope.data('carouselslidesperview');
		const $carouselloopmode = $scope.data('carouselloopmode');
		const $carouselmousewheelcontrol = $scope.data('carouselmousewheelcontrol');
		const $carouselbulletpagination = $scope.data('carouselbulletpagination');
		const $carouselarrowpagination = $scope.data('carouselarrowpagination');
		const $carouselspacebetween = $scope.data('carouselspacebetween');	
		
		const swiperOptions = {
			initialSlide: 0,
			simulateTouch: true,
			// roundLengths: true,
			spaceBetween: $carouselspacebetween,
			keyboardControl: true,
			paginationClickable: true,
			autoHeight: true,
			grabCursor: true,

			autoplay: {
				enabled: autoplay_enable,
				delay: $carouselcarouselautoplay,
			},

			slidesPerView: $carouselslidesperview,
			loop:$carouselloopmode,
			mousewheel: $carouselmousewheelcontrol,

			effect: $carouselcarouseleffect,
			coverflowEffect: {
				slideShadows: false,
				rotate: 0,
				stretch: 0,
				depth: 200,
				modifier: 1,
			},
			cubeEffect: {
				slideShadows: true,
				shadow: true,
				shadowOffset: 20,
				shadowScale: 0.94
			},
			
		}

		// Update breakpoints
		const $responsiveSettings = $carouselresponsive['responsive'];
		const $responsiveData = {};
		jQuery.each($responsiveSettings, function (index, value) {
		$responsiveData[value.breakpoint] = {
			slidesPerView: value.toshow,
		};
		});
		swiperOptions['breakpoints'] = $responsiveData;

		// Arrow pagination
		if ($carouselarrowpagination == true) {
			swiperOptions.navigation = {
				prevEl: '.ndxstudio-swiper-arrow-prev-'+$moduleId,
				nextEl: '.ndxstudio-swiper-arrow-next-'+$moduleId
			};
		}

		// Bullets pagination
		if ($carouselbulletpagination == true) {
			swiperOptions.pagination = {
				el: ".ndxstudio-swiper-bullet-pagination",
				type: 'bullets',
				clickable: true,
			};
		}

		//Autoplay
		var autoplay_enable = '';
		if($carouselcarouselautoplay > 0) {
			autoplay_enable = true;	
		} else {
			autoplay_enable = false;	
		}

		const swiperGallery = new Swiper('.ndxstudio-portfolio-module-id-'+$moduleId, swiperOptions);

	
	},

	ndxstudioPortfolioFilterOptions : function() {

		// Keyword
		var keyword = jQuery('.ndxstudio-sf-keyword').val();

		// Categories
		var categories = jQuery('.ndxstudio-sf-categories option:selected').map(function(){
			if(this.value != '') {
				return this.value;
			}
		}).get();
		if(categories.length === 0) {
			var categories = jQuery('.ndxstudio-sf-categories:checked').map(function(){
				if(this.value != '') {
					return this.value;
				}
			}).get();
		}

		// Tags
		var tags = jQuery('.ndxstudio-sf-tags option:selected').map(function(){
			if(this.value != '') {
				return this.value;
			}
		}).get();
		if(tags.length === 0) {
			var tags = jQuery('.ndxstudio-sf-tags:checked').map(function(){
				if(this.value != '') {
					return this.value;
				}
			}).get();
		}

		// Start Date
		var startdate = jQuery('.ndxstudio-sf-startdate').val();

		// Features
		var features_query = {};
		var features_total_query = 0;
		jQuery('.ndxstudio-sf-features-field-holder').each(function () {

			var field_type = jQuery(this).find('.ndxstudio-sf-features-field-type').val();
			var tab_id = jQuery(this).find('.ndxstudio-sf-features-tab-id').val();
			var features_item_data = {};

			features_item_data['field_type'] = field_type;

			if(field_type == 'dropdown' || field_type == 'list') {
				var item_values = jQuery(this).find('.ndxstudio-sf-features option:selected').map(function(){
					if(this.value != '') {
						return this.value;
					}
				}).get();
				if(item_values.length === 0) {
					var item_values = jQuery(this).find('.ndxstudio-sf-features:checked').map(function(){
						if(this.value != '') {
							return this.value;
						}
					}).get();
				}

				features_item_data['item_values'] = item_values;

				if(item_values.length != 0) {
					features_total_query = features_total_query + 1;
				}

			} else if(field_type == 'range') {
				var start = jQuery(this).find('.ndxstudio-sf-features-start').val();
				var end = jQuery(this).find('.ndxstudio-sf-features-end').val();

				features_item_data['start'] = start;
				features_item_data['end'] = end;

				features_total_query = features_total_query + 1;
			}

			features_query[tab_id] = features_item_data;

		});

		// Order By
		var orderby = jQuery('.ndxstudio-sf-orderby option:selected').val();
		if(orderby === undefined) {
			var orderby = jQuery('.ndxstudio-sf-orderby-list a.active').attr('data-itemvalue');
		}

		// Others
		var others = jQuery('.ndxstudio-sf-others-list-item.active').map(function(){
			if(jQuery(this).attr('data-itemvalue') != '') {
				return jQuery(this).attr('data-itemvalue');
			}
		}).get();

		// Create array
		var filter_data = {};
		filter_data['keyword']              = keyword;
		filter_data['categories']           = categories;
		filter_data['tags']                 = tags;
		filter_data['startdate']            = startdate;
		filter_data['features_query']       = features_query;
		filter_data['features_total_query'] = features_total_query;
		filter_data['orderby']              = orderby;
		filter_data['others']               = others;

		return filter_data;

	},

	ndxstudioPortfolioImagePopup : function() {

		var enable_gallery_popup = jQuery('.ndxstudio-listings-item-image-gallery-popup-enable');
		var repeater_items = enable_gallery_popup.find('.ndxstudio-listings-item-container .ndxstudio-listings-item-wrapper');
		
		jQuery(repeater_items).each(function() {
			var $this_item = jQuery(this);
			var $image_gallery = $this_item.find('.ndxstudio-listings-item-image-gallery').attr('data-media-gallery');
			// var $image_src = $this_item.find('img');
			var $image_click = $this_item.find('.ndxstudio-listings-hover-image-icon');
			var $image_type = 'image';	

			if( $image_gallery !== undefined ) {
				$image_gallery = jQuery.parseJSON($image_gallery);

				var $gallery_data = [];
				jQuery.each( $image_gallery, function( key, value ) {

					var $gallery_fields = {};
					$gallery_fields['src'] = value;
					$gallery_fields['type'] = $image_type;

					$gallery_data.push($gallery_fields);

				} );
			}
			ndxstudioPortfolioFrontendUtils.ndxstudioPortfolioLoadPopup($gallery_data, $image_type, $image_click);
		});

	},

	ndxstudioPortfolioLoadPopup : function($gallery_data, $image_type, $image_click) {

		$image_click.magnificPopup({
			items: $gallery_data,
			gallery: {
			enabled: true
			},
			removalDelay: 500,
			showCloseBtn: true,
			enableEscapeKey: true,
			closeOnBgClick: true,
			mainClass: 'ndxstudio-portfolio-listing-image-box-popup ndxstudio-portfolio-image-popup-window',
			type: $image_type // this is default type
		});
	},

	ndxstudioPortfolioLoadDataOutput : function(output_container) {

		var load_data = 'false';

		if(output_container == undefined) {

			var output_container = '';
			if(jQuery('.ndxstudio-listing-output-data-container.ndxstudio-search-list-items').length) {
				var output_container = jQuery('.ndxstudio-listing-output-data-container.ndxstudio-search-list-items');
				load_data = 'true';
			}

			if(load_data == 'false') {
				alert(ndxstudiofrontendobject.outputDivAlert);
				return;
			}

		} else {

			if(output_container.hasClass('ndxstudio-listing-output-data-container')) {
				load_data = 'true';
			} 

		}

		if(load_data == 'true') {
			var parent_item = output_container;
		}

		// Default options

		var enable_carousel = keyword = list_items = categories = tags = startdate = features_query = features_total_query = orderby = others = module_id = '';

		var type = gallery = post_per_page = columns = apply_isotope = excerpt_length = features_image_or_icon = features_include = no_of_cat_to_display = apply_equal_height = '';

		var isotope_filter = apply_child_of = show_isotope_filter_count = featured_items = custom_options = show_image_popup = enable_view_details_btn = '';

        var masonary_one_items = masonary_one_half_items = masonary_one_third_items = masonary_two_third_items = masonary_one_fourth_items = masonary_three_fourth_items = '';

		if(load_data == 'true') {

			type                               = output_container.find('.ndxstudio-listing-output-data-holder').attr('data-type');
			gallery                            = output_container.find('.ndxstudio-listing-output-data-holder').attr('data-gallery');
			post_per_page                      = output_container.find('.ndxstudio-listing-output-data-holder').attr('data-postperpage');
			columns                            = output_container.find('.ndxstudio-listing-output-data-holder').attr('data-columns');
			apply_isotope                      = output_container.find('.ndxstudio-listing-output-data-holder').attr('data-applyisotope');
			excerpt_length                     = output_container.find('.ndxstudio-listing-output-data-holder').attr('data-excerptlength');
			features_image_or_icon             = output_container.find('.ndxstudio-listing-output-data-holder').attr('data-featuresimageoricon');
			features_include                   = output_container.find('.ndxstudio-listing-output-data-holder').attr('data-featuresinclude');
			no_of_cat_to_display               = output_container.find('.ndxstudio-listing-output-data-holder').attr('data-noofcattodisplay');
			apply_equal_height                 = output_container.find('.ndxstudio-listing-output-data-holder').attr('data-applyequalheight');
			pagination_type                    = output_container.find('.ndxstudio-listing-output-data-holder').attr('data-paginationtype');

			isotope_filter                     = output_container.find('.ndxstudio-listing-output-data-holder').attr('data-isotopefilter');
            show_isotope_filter_count          = output_container.find('.ndxstudio-listing-output-data-holder').attr('data-showisotopefiltercount');
			apply_child_of                     = output_container.find('.ndxstudio-listing-output-data-holder').attr('data-applychildof');
			featured_items                     = output_container.find('.ndxstudio-listing-output-data-holder').attr('data-featureditems');
			custom_options                     = output_container.find('.ndxstudio-listing-output-data-holder').attr('data-customoptions');

			show_image_popup 				   = output_container.find('.ndxstudio-listing-output-data-holder').attr('data-showimagepopup');
			enable_view_details_btn     	   = output_container.find('.ndxstudio-listing-output-data-holder').attr('data-enableviewdetailsbtn');

		}

		// Direct item listings

		if((load_data == 'true' && output_container.hasClass('ndxstudio-direct-list-items')) ) {

			var item_type = output_holder_type = '';
			if(load_data == 'true') {
				item_type = 'data';
				output_holder_type = output_container;
			}

			// Filters

			var list_item_ids = output_holder_type.find('.ndxstudio-listing-output-'+item_type+'-holder').attr('data-listitemids');
			if(list_item_ids != undefined && list_item_ids != '') {
				list_items = list_item_ids.split(',');
			}

			var category_ids = output_holder_type.find('.ndxstudio-listing-output-'+item_type+'-holder').attr('data-categoryids');
			if(category_ids != undefined && category_ids != '') {
				categories = category_ids.split(',');
			}

			var tag_ids = output_holder_type.find('.ndxstudio-listing-output-'+item_type+'-holder').attr('data-tagids');
			if(tag_ids != undefined && tag_ids != '') {
				tags = tag_ids.split(',');
			}

            // Masonary

            var masonary_one_item_ids = output_holder_type.find('.ndxstudio-listing-output-'+item_type+'-holder').attr('data-masonaryoneitems');
			if(masonary_one_item_ids != undefined && masonary_one_item_ids != '') {
				masonary_one_items = masonary_one_item_ids.split(',');
			}

            var masonary_one_half_item_ids = output_holder_type.find('.ndxstudio-listing-output-'+item_type+'-holder').attr('data-masonaryonehalfitems');
			if(masonary_one_half_item_ids != undefined && masonary_one_half_item_ids != '') {
				masonary_one_half_items = masonary_one_half_item_ids.split(',');
			}

            var masonary_one_third_item_ids = output_holder_type.find('.ndxstudio-listing-output-'+item_type+'-holder').attr('data-masonaryonethirditems');
			if(masonary_one_third_item_ids != undefined && masonary_one_third_item_ids != '') {
				masonary_one_third_items = masonary_one_third_item_ids.split(',');
			}

            var masonary_two_third_item_ids = output_holder_type.find('.ndxstudio-listing-output-'+item_type+'-holder').attr('data-masonarytwothirditems');
			if(masonary_two_third_item_ids != undefined && masonary_two_third_item_ids != '') {
				masonary_two_third_items = masonary_two_third_item_ids.split(',');
			}

            var masonary_one_fourth_item_ids = output_holder_type.find('.ndxstudio-listing-output-'+item_type+'-holder').attr('data-masonaryonefourthitems');
			if(masonary_one_fourth_item_ids != undefined && masonary_one_fourth_item_ids != '') {
				masonary_one_fourth_items = masonary_one_fourth_item_ids.split(',');
			}

            var masonary_three_fourth_item_ids = output_holder_type.find('.ndxstudio-listing-output-'+item_type+'-holder').attr('data-masonarythreefourthitems');
			if(masonary_three_fourth_item_ids != undefined && masonary_three_fourth_item_ids != '') {
				masonary_three_fourth_items = masonary_three_fourth_item_ids.split(',');
			}

			// Carousel

			var enable_carousel = output_holder_type.attr('data-enablecarousel');
			var module_id = output_holder_type.attr('data-moduleid');


		} else {

			// Filter options

			var filter_data      = ndxstudioPortfolioFrontendUtils.ndxstudioPortfolioFilterOptions();
			keyword              = filter_data.keyword;
			categories           = filter_data.categories;
			tags                 = filter_data.tags;
			startdate            = filter_data.startdate;
			features_query       = filter_data.features_query;
			features_total_query = filter_data.features_total_query;
			orderby              = filter_data.orderby;
			others               = filter_data.others;

			// Filter Option in Output Data Container
			if(categories == '') {
				if(load_data == 'true') {
					var category_ids = output_container.find('.ndxstudio-listing-output-data-holder').attr('data-categoryids');
				} 
				if(category_ids != undefined && category_ids != '') {
					categories = category_ids.split(',');
				}
			}

		}

		var data_apply_isotope = apply_isotope;

		jQuery.ajax({
			type: "POST",
			url: ndxstudiofrontendobject.ajaxurl,
			dataType: "JSON",
			data:
			{
				action                               : 'ndxstudio_generate_load_search_data_ouput',
				current_page                         : 1,
				offset                               : 0,
				type                                 : type,
				gallery                              : gallery,
				post_per_page                        : post_per_page,
				columns                              : columns,
				apply_isotope                        : apply_isotope,
				isotope_filter                       : isotope_filter,
                show_isotope_filter_count            : show_isotope_filter_count,
				apply_child_of                       : apply_child_of,
				featured_items                       : featured_items,
				excerpt_length                       : excerpt_length,
				features_image_or_icon               : features_image_or_icon,
				features_include                     : features_include,
				no_of_cat_to_display                 : no_of_cat_to_display,
				apply_equal_height                   : apply_equal_height,
				pagination_type                      : pagination_type,

				custom_options                       : custom_options,

				keyword                              : keyword,
				list_items                           : list_items,
				categories                           : categories,
				tags                                 : tags,

				show_image_popup 					 : show_image_popup,
				enable_view_details_btn 			 : enable_view_details_btn,

                masonary_one_items         : masonary_one_items,
                masonary_one_half_items    : masonary_one_half_items,
                masonary_one_third_items   : masonary_one_third_items,
                masonary_two_third_items   : masonary_two_third_items,
                masonary_one_fourth_items  : masonary_one_fourth_items,
                masonary_three_fourth_items: masonary_three_fourth_items,

				startdate             : startdate,
				features_query        : features_query,
				features_total_query  : features_total_query,
				orderby               : orderby,
				others                : others,
				module_id 		      : module_id,

				enable_carousel       : enable_carousel,
				load_data             : load_data
			},
			beforeSend: function(){
				ndxstudioPortfolioCommonUtils.ndxstudioPortfolioAjaxBeforeSend(parent_item);
			},
			success: function (response) {

				// Load data
				if(load_data == 'true') {

					output_container.find('.ndxstudio-listing-output-data-holder').html(response.data);
					setTimeout(function () {
					ndxstudioInitListingSlide(output_container[0]);
					}, 100);
					ndxstudioPortfolioFrontendUtils.ndxstudioResponsiveIsotopeFilter();

					if(data_apply_isotope == 'true') {
						// Isotope
						ndxstudioPortfolioFrontendUtils.ndxstudioPortfolioListingsListingIsotope(false);
					} else if(enable_carousel == 'true') {
						// Carousel
						ndxstudioPortfolioFrontendUtils.ndxstudioPortfolioListingCarousel(output_container);
					} else if(apply_equal_height == 'true') {
						//Equal Height
						output_container.find('.ndxstudio-listings-item-wrapper').matchHeight({ property:"min-height" });
					}

					setTimeout(function(){
						ndxstudioPortfolioFrontendUtils.ndxstudioPortfolioListingImageSwiperGallery();
						if(jQuery.fn.niceScroll !== undefined) {
							jQuery('html').getNiceScroll().resize();
						}

						ndxstudioPortfolioFrontendUtils.ndxstudioPortfolioImagePopup();
						ndxstudioPortfolioFrontendUtils.ndxstudioPortfolioImageHoverContent();
					},1000);

				}

			},
			complete: function(){
				ndxstudioPortfolioCommonUtils.ndxstudioPortfolioAjaxAfterSend(parent_item);
			}
		});


	},

	ndxstudioPortfolioImageHoverContent : function() {
		jQuery('.ndxstudio-listings-item-wrapper').mousemove(function(event) {
			x = event.offsetX;
			y = event.offsetY;
			jQuery(this).find('.ndxstudio-listings-item-hover-section').css('transform', 'translate3d(' + x + 'px, '+ y +'px, 0)');
		});
	},

	ndxstudioPortfolioAjaxPagination : function() {

		jQuery( 'body' ).delegate( '.ndxstudio-listing-pagination a:not(.disabled)', 'click', function(e) {

			ndxstudioPortfolioFrontendUtils.ndxstudioPortfolioImageHoverContent();

            e.preventDefault();

			var this_item = jQuery(this);

            if(this_item.parents('.ndxstudio-listing-pagination').hasClass('ndxstudio-loadmore-pagination loaded')){
                return false;
            }

			var listing_options = this_item.parents('.ndxstudio-pagination').attr('data-listing-options');
			listing_options = jQuery.parseJSON(listing_options);

            var pagination_type = listing_options['pagination_type'];

			// Pagination Data
            var current_page;
            if(pagination_type == 'numbered') {
                var dynamic_pagination = false;
                if(this_item.parent().hasClass('prev-post')) {
                    current_page = parseInt(this_item.attr('data-currentpage'), 10)-1;
                } else if(this_item.parent().hasClass('next-post')) {
                    current_page = parseInt(this_item.attr('data-currentpage'), 10)+1;
                } else {
                    current_page = this_item.text();
                }
            } else if(pagination_type == 'loadmore' || pagination_type == 'infinity') {
                var dynamic_pagination = true;
                current_page = parseInt(this_item.attr('data-currentpage'), 10) + 1;
            }

			var post_per_page = listing_options['post_per_page'];

			if(current_page == 1) {
				var offset = 0;
			} else if(current_page > 1) {
				var offset = ((current_page-1)*post_per_page);
			}

			var function_call      = this_item.parents('.ndxstudio-pagination').attr('data-functioncall');
			var output_div         = this_item.parents('.ndxstudio-pagination').attr('data-outputdiv');

			var apply_isotope                      = listing_options['apply_isotope'];
            var show_isotope_filter_count          = listing_options['show_isotope_filter_count'];
			var enable_carousel                    = listing_options['enable_carousel'];
			var loader                             = listing_options['loader'];
			var loader_parent                      = listing_options['loader_parent'];
			var apply_equal_height                 = listing_options['apply_equal_height'];
			var parent_item                        = this_item.parents(loader_parent);

			var default_options =
			{
                dynamic_pagination: dynamic_pagination,
				action       : function_call,
				current_page : current_page,
				offset       : offset
			};

			var list_items = categories = tags = keyword = startdate = features_query = features_total_query = orderby = others = '';


			if(this_item.parents().hasClass('ndxstudio-direct-list-items')) {

				var item_type = '';
				if(this_item.parents('.ndxstudio-direct-list-items').hasClass('ndxstudio-listing-output-data-container')) {
					var output_container = this_item.parents('.ndxstudio-direct-list-items');
					item_type = 'data';
				}

				// Filters

				var list_item_ids = output_container.find('.ndxstudio-listing-output-'+item_type+'-holder').attr('data-listitemids');
				if(list_item_ids != undefined && list_item_ids != '') {
					list_items = list_item_ids.split(',');
				}

				var category_ids = output_container.find('.ndxstudio-listing-output-'+item_type+'-holder').attr('data-categoryids');
				if(category_ids != undefined && category_ids != '') {
					categories = category_ids.split(',');
				}

				var tag_ids = output_container.find('.ndxstudio-listing-output-'+item_type+'-holder').attr('data-tagids');
				if(tag_ids != undefined && tag_ids != '') {
					tags = tag_ids.split(',');
				}

				var unique_options =
				{
					list_items          : list_items,
					categories          : categories,
					tags                : tags
				};

			} else {

				var output_container = jQuery('.ndxstudio-listing-output-data-container');


				// Filter options

				var filter_data      = ndxstudioPortfolioFrontendUtils.ndxstudioPortfolioFilterOptions();
				keyword              = filter_data.keyword;
				categories           = filter_data.categories;
				tags                 = filter_data.tags;
				startdate            = filter_data.startdate;
				features_query       = filter_data.features_query;
				features_total_query = filter_data.features_total_query;
				orderby              = filter_data.orderby;
				others               = filter_data.others;

				// Filter Option in Output Data Container
				if(categories == '') {
					var category_ids = output_container.find('.ndxstudio-listing-output-data-holder').attr('data-categoryids');
					if(category_ids != undefined && category_ids != '') {
						categories = category_ids.split(',');
					}
				}

				var unique_options =
				{
					keyword             : keyword,
					categories          : categories,
					tags                : tags,
					startdate           : startdate,
					features_query      : features_query,
					features_total_query: features_total_query,
					orderby             : orderby,
					others              : others,
				};

			}

			var consolidated_options = Object.assign(default_options, listing_options, unique_options);
			consolidated_options['custom_options'] = consolidated_options['custom_options'] ? JSON.stringify(consolidated_options['custom_options']) : '';

			// ajax call
			jQuery.ajax({
				type: "POST",
				url: ndxstudiocommonobject.ajaxurl,
				dataType: "JSON",
				data: consolidated_options,
				beforeSend: function() {
					if(loader == 'true') {
						ndxstudioPortfolioCommonUtils.ndxstudioPortfolioAjaxBeforeSend(parent_item);
					}
                    if(pagination_type == 'loadmore') {
                        this_item.prepend( '<span><i class="fa fa-spinner fa-spin"></i></span>' );
                    }
				},
				success: function (response) {

                    if(pagination_type == 'numbered') {

                        var offset_top = this_item.parents('.'+output_div).offset().top;

                        this_item.parents('.'+output_div).html(response.data);
						ndxstudioPortfolioFrontendUtils.ndxstudioResponsiveIsotopeFilter();

                        if(apply_isotope == 'true') {
                            // Isotope
                            ndxstudioPortfolioFrontendUtils.ndxstudioPortfolioListingsListingIsotope(false);
                        } else if(enable_carousel == 'true') {
                            // Carousel
                            ndxstudioPortfolioFrontendUtils.ndxstudioPortfolioListingCarousel(output_container);
                        } else if(apply_equal_height == 'true') {
                            //Equal Height
                            output_container.find('.ndxstudio-listings-item-wrapper').matchHeight({ property:"min-height" });
                        }

                        setTimeout(function(){
                            ndxstudioPortfolioFrontendUtils.ndxstudioPortfolioListingImageSwiperGallery();
                            if(jQuery.fn.niceScroll !== undefined) {
                                jQuery('html').getNiceScroll().resize();
                            }
                        },1000);

                        // Scroll to top
                        jQuery('html, body').animate({
                            scrollTop: parseInt(offset_top, 10)-60
                        }, 600);

						ndxstudioPortfolioFrontendUtils.ndxstudioPortfolioImagePopup();

                    } else if(pagination_type == 'loadmore' || pagination_type == 'infinity') {

                        if(response.dataids.length) {

                            this_item.parents('.'+output_div).find('.ndxstudio-listings-item-container').append(response.data);
                            this_item.attr('data-currentpage', current_page);
							ndxstudioPortfolioFrontendUtils.ndxstudioResponsiveIsotopeFilter();

                            if(apply_isotope == 'true') {
                                // Isotope
                                ndxstudioPortfolioFrontendUtils.ndxstudioPortfolioListingsListingIsotope(true);

                                if(show_isotope_filter_count) {
                                    var taxcounts = response.taxcounts;
                                    jQuery('.ndxstudio-listings-item-isotope-filter a').each(function () {
                                        var cat_id = parseInt(jQuery(this).data('catid'), 10);
                                        var existing_count = parseInt(jQuery(this).find('span').html(), 10);
                                        var current_page_count = 0;
                                        var total_count = 0;
                                        if(cat_id == -1) {
                                            total_count = jQuery('.ndxstudio-listings-item-container .ndxstudio-column:not(.grid-sizer)').length;
                                        } else {
                                            if(typeof(taxcounts[cat_id]) != "undefined" && taxcounts[cat_id] !== null) {
                                                current_page_count = taxcounts[cat_id];
                                            }
                                            total_count = current_page_count + existing_count;
                                        }
                                        jQuery(this).find('span').html(total_count);
                                    });

                                }

                            } else if(enable_carousel == 'true') {
                                // Carousel
                                ndxstudioPortfolioFrontendUtils.ndxstudioPortfolioListingCarousel(output_container);
                            } else if(apply_equal_height == 'true') {
                                //Equal Height
                                output_container.find('.ndxstudio-listings-item-wrapper').matchHeight({ property:"min-height" });
                            }

                            setTimeout(function(){
                                ndxstudioPortfolioFrontendUtils.ndxstudioPortfolioListingImageSwiperGallery();
                                if(jQuery.fn.niceScroll !== undefined) {
                                    jQuery('html').getNiceScroll().resize();
                                }
                            },1000);

							ndxstudioPortfolioFrontendUtils.ndxstudioPortfolioImagePopup();

                        } else {
                            this_item.html(ndxstudiofrontendobject.noMorePosts);
                            this_item.parents('.ndxstudio-loadmore-pagination').addClass('loaded');

							ndxstudioPortfolioFrontendUtils.ndxstudioPortfolioImageHoverContent();
                        }

                    }

				},
				complete: function() {
					if(loader == 'true') {
						ndxstudioPortfolioCommonUtils.ndxstudioPortfolioAjaxAfterSend(parent_item);
					}
                    if(pagination_type == 'loadmore') {
                        this_item.find('span').remove();
                    }
				}
			});

		});

        window.addEventListener('scroll', () => {

            let infinityItem = jQuery('.ndxstudio-infinity-pagination');

            if(infinityItem.length) {

                const scrollTop = document.documentElement.scrollTop;

                let infinityItemOffset = infinityItem.offset();
                let infinityItemOffsetTop = Math.floor(infinityItemOffset.top - 400);

                if(scrollTop >= infinityItemOffsetTop) {
                    jQuery('.ndxstudio-listing-pagination a').trigger('click');
                    jQuery('.ndxstudio-listing-pagination a').addClass('disabled');

					this_item.parents('.ndxstudio-loadmore-pagination').addClass('loaded');
                } else {
                    jQuery('.ndxstudio-listing-pagination a').removeClass('disabled');
                }

            }

        });

	},

	ndxstudioPortfolioListingImageSwiperGallery: function () {

		jQuery('.ndxstudio-listings-image-gallery-container').each(function () {
			var $swiperItem = jQuery(this);

			const $mediamoduleId = $swiperItem.data('moduleid');
			const $mediaenablecarousel = $swiperItem.data('enablecarousel');
			const $mediacarouselautoplay = $swiperItem.data('carouselautoplay');
			const $mediacarouselslidesperview = $swiperItem.data('carouselslidesperview');
			const $mediacarouselloopmode = $swiperItem.data('carouselloopmode');
			const $mediacarouselmousewheelcontrol = $swiperItem.data('carouselmousewheelcontrol');
			const $mediacarouselverticaldirection = $swiperItem.data('carouselverticaldirection');
			const $mediacarouselpaginationtype = $swiperItem.data('carouselpaginationtype');
			const $mediacarouselnumberofthumbnails = $swiperItem.data('carouselnumberofthumbnails');
			const $mediacarouselarrowpagination = $swiperItem.data('carouselarrowpagination');
			const $mediacarouselspacebetween = $swiperItem.data('carouselspacebetween');
			const $mediacarouselnoofimages = $swiperItem.data('carouselnoofimages');
			const $carouselresponsive = $swiperItem.data('carouselresponsive');
			const $mediacarouseleffect = $swiperItem.data('carouseleffect');

			let initialSlide = 0;
			let direction = $mediacarouselverticaldirection === true ? 'vertical' : 'horizontal';

			// Swiper thumbnails (if any)
			const mediathumbswiperOptions = {
				initialSlide: initialSlide,
				simulateTouch: true,
				spaceBetween: 10,
				keyboard: {
					enabled: true,
				},
				grabCursor: true,
				slidesPerView: $mediacarouselnumberofthumbnails,
				loop: true,
				mousewheel: true,
			};
			const swiperThumbGallery = new Swiper('.ndxstudio-media-thumb-carousel-module-id', mediathumbswiperOptions);

			// Main swiper options
			const mediaswiperOptions = {
				initialSlide: initialSlide,
				simulateTouch: true,
				keyboard: {
					enabled: true,
				},
				grabCursor: true,
				slidesPerView: $mediacarouselslidesperview,
				loop: $mediacarouselloopmode,
				direction: direction,
			};

			if ($mediacarouselautoplay > 0) {
				mediaswiperOptions.autoplay = {
					enabled: true,
					delay: $mediacarouselautoplay,
				};
			}

			if ($mediacarouselspacebetween != ''){
				mediaswiperOptions.spaceBetween = $mediacarouselspacebetween;
			}

			if ($mediacarouselmousewheelcontrol != ''){
				mediaswiperOptions.mousewheel = $mediacarouselmousewheelcontrol;
			}

			if ($mediacarouseleffect != '') {
				mediaswiperOptions.effect = $mediacarouseleffect;
			}

			// Optional: Pagination
			let pagination_class = '';
			let pagination_type = '';
			if ($mediacarouselpaginationtype === 'bullets') {
				pagination_class = '.ndxstudio-swiper-bullet-pagination';
				pagination_type = 'bullets';
			} else if ($mediacarouselpaginationtype === 'fraction') {
				pagination_class = '.ndxstudio-swiper-fraction-pagination';
				pagination_type = 'fraction';
			} else if ($mediacarouselpaginationtype === 'progressbar') {
				pagination_class = '.ndxstudio-swiper-progress-pagination';
				pagination_type = 'progressbar';
			}

			if (pagination_class && pagination_type) {
				mediaswiperOptions.pagination = {
					el: pagination_class,
					type: pagination_type,
					clickable: true,
				};
			}

			// Optional: Scrollbar
			if ($mediacarouselpaginationtype === 'scrollbar') {
				mediaswiperOptions.scrollbar = {
					el: '.ndxstudio-swiper-scrollbar',
					hide: false,
					draggable: true,
					dragSize: 30,
				};
			}

			// Optional: Responsive breakpoints
			if ($carouselresponsive && $carouselresponsive['responsive']) {
				const $responsiveData = {};
				jQuery.each($carouselresponsive['responsive'], function (index, value) {
					$responsiveData[value.breakpoint] = {
						slidesPerView: value.toshow,
					};
				});
				mediaswiperOptions.breakpoints = $responsiveData;
			}

			// Optional: Arrow navigation
			if ($mediacarouselarrowpagination === true) {
				mediaswiperOptions.navigation = {
					prevEl: '.ndxstudio-swiper-arrow-prev-' + $mediamoduleId,
					nextEl: '.ndxstudio-swiper-arrow-next-' + $mediamoduleId,
				};
			}

			// Optional: Thumbnail swiper
			if ($mediacarouselpaginationtype === 'thumbnail') {
				mediaswiperOptions.thumbs = {
					swiper: swiperThumbGallery,
				};
			}

			// Initialize main Swiper
			new Swiper('.ndxstudio-media-carousel-module-id-' + $mediamoduleId, mediaswiperOptions);
		});
	},

	ndxstudioPortfolioContentScroll : function() {

		if(jQuery('.ndxstudio-content-scroll').length) {

			var head = document.getElementsByTagName('head')[0];
			var script = document.createElement('script');
			script.src = ndxstudiofrontendobject.pluginPath+'assets/js/jquery.nicescroll.js';
			script.type = 'text/javascript';
			head.appendChild(script);

			jQuery('.ndxstudio-content-scroll').niceScroll({ cursorcolor:ndxstudiofrontendobject.primaryColor, cursorwidth: '5px', background:ndxstudiofrontendobject.tertiaryColor, cursorborder:'none' });

		}

	},

	ndxstudioPortfolioResponsiveMortageCalculator : function() {

		if(jQuery('.lidd_mc_form').length) {

			jQuery('.lidd_mc_input input[type="text"]').each(function() {
				jQuery( this ).wrap( '<div class="ndxstudio-rmc-field-wrap"></div>' );
				jQuery( '<span></span>' ).insertAfter( jQuery(this) );
			});

		}

	}

};

function ndxstudioInitListingSlide(context = document) {

	 if (window.innerWidth <= 767) {
        return;
    }

    const $ = jQuery;
    const $container = $(context).find('.ndxstudio-listings-container:has(.type1)');
    const $innerWrap = $container.find('.ndxstudio-listings-item-container');
    const $items = $innerWrap.find('.ndxstudio-column.type1').not('.grid-sizer');
    if (!$items.length) {
        console.log("No cards found in container.");
        return;
    }
    const total = $items.length;
    const lastCardOffset = 0;
    $innerWrap.css({
        'display': 'flex',
        'flex-direction': 'column',
        'align-items': 'center',
        'position': 'relative'
    });
    $items.each(function(i) {
        const $card = $(this);
        $card.css({
            'position': 'sticky',
            'top': '90px',
            'transform-origin': 'center top',
            'transition': 'transform 0.5s cubic-bezier(0.22, 1, 0.36, 1)',
            'z-index': i + 1,
            'will-change': 'transform'
        });
        // if (i === total - 1) {
        //     $card.css('margin-bottom', lastCardOffset + 'px');
        // } else {
        //     $card.css('margin-bottom', '220px');
        // }
    });
    const calcHeight = () => {
        let totalHeight = 0;
        $items.each(function() {
            totalHeight += $(this).outerHeight(true);
        });
        $innerWrap.css('height', totalHeight + 'px');
    };
    calcHeight();
    $(window).on('resize', calcHeight);
    let ticking = false;
    $(window).on('scroll', function() {
        if (!ticking) {
            window.requestAnimationFrame(() => {
                const trigger = 150;
                $items.each(function(i) {
                    const $card = $(this);
                    const rect = this.getBoundingClientRect();
                    if (rect.top <= trigger) {
                        let progress = (trigger - rect.top) / 200;
                        progress = Math.max(0, Math.min(progress, 1));
                        const scale = 1 - (progress * 0.02);
                        const y = -progress * 10;
                        $card.css('transform', `scale(${scale}) translateY(${y}px)`);
                        for (let j = 0; j < i; j++) {
                            const $prev = $items.eq(j);
                            const level = i - j;
                            const prevScale = 1 - (level * 0.06); 
                            const prevY = -(level * 35);
                            $prev.css('transform', `scale(${prevScale}) translateY(${prevY}px)`);
                        }
                    } else {
                        $card.css('transform', 'scale(1) translateY(0)');
                    }
                });
                ticking = false;
            });
            ticking = true;
        }
    });
}
var ndxstudioPortfolioFrontend = {

	dtInit : function() {

		var isMobile = (navigator.userAgent.match(/iPhone/i)) || (navigator.userAgent.match(/iPod/i)) || (navigator.userAgent.match(/iPad/i)) || (navigator.userAgent.match(/Android/i)) || (navigator.userAgent.match(/Blackberry/i)) || (navigator.userAgent.match(/Windows Phone/i)) ? true : false;
		var currentWidth = window.innerWidth || document.documentElement.clientWidth;

		ndxstudioPortfolioFrontend.ndxstudioPortfolio(isMobile, currentWidth);
		ndxstudioPortfolioFrontend.dtLoadData();
		ndxstudioPortfolioFrontendUtils.ndxstudioResponsiveIsotopeFilter();

	},

	ndxstudioPortfolio : function(isMobile, currentWidth) {

		jQuery(window).on('resize', function() {
			ndxstudioPortfolioFrontendUtils.ndxstudioPortfolioListingsListingIsotope(false);
			ndxstudioPortfolioFrontendUtils.ndxstudioPortfolioContentScroll();
			ndxstudioPortfolioFrontendUtils.ndxstudioResponsiveIsotopeFilter();
		});

		let resizeTimer;
		jQuery(window).on('resize', function() {
			clearTimeout(resizeTimer);
			resizeTimer = setTimeout(function () {
				ndxstudioPortfolioFrontendUtils.ndxstudioResponsiveIsotopeFilter();
			}, 200);
		});



		ndxstudioPortfolioFrontendUtils.ndxstudioPortfolioListingsListingIsotope(false);

		ndxstudioPortfolioFrontendUtils.ndxstudioPortfolioAjaxPagination();

		// Image Swiper Gallery for Listings & Single Page
			ndxstudioPortfolioFrontendUtils.ndxstudioPortfolioListingImageSwiperGallery();

		ndxstudioPortfolioFrontendUtils.ndxstudioPortfolioContentScroll();

		ndxstudioPortfolioFrontendUtils.ndxstudioPortfolioResponsiveMortageCalculator();

	},

	dtLoadData : function() {

		jQuery('.ndxstudio-direct-list-items').each(function() {
			ndxstudioPortfolioFrontendUtils.ndxstudioPortfolioLoadDataOutput(jQuery(this));
		});

	},

};

jQuery(document).ready(function() {

	if(!ndxstudiofrontendobject.elementorPreviewMode) {
		ndxstudioPortfolioFrontend.dtInit();
	}

});

( function( $ ) {

	var ndxstudioPortfolioFrontendJs = function($scope, $){
		ndxstudioPortfolioFrontend.dtInit();
	};

    $(window).on('elementor/frontend/init', function(){
		if(ndxstudiofrontendobject.elementorPreviewMode) {
			elementorFrontend.hooks.addAction('frontend/element_ready/ndxstudio-widget-df-listings-listing.default', ndxstudioPortfolioFrontendJs);
		}
	});

} )( jQuery );