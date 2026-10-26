<?php

// Single Page - Media Images
if(!function_exists('ndxstudio_sp_media_images')) {
	function ndxstudio_sp_media_images( $attrs, $content = null ) {
		$attrs = shortcode_atts ( array (
			'listing_id'                    => '',
			'show_image_description'        => 'false',
			'include_featured_image'        => 'false',
			'class'                         => '',
			'module_id'						=> '',

			'carousel_effect'               => '',
			'carousel_autoplay'             => '',
			'carousel_slidesperview'        => 1,
			'carousel_loopmode'             => '',
			'carousel_mousewheelcontrol'    => '',
			'carousel_verticaldirection'    => '',
			'carousel_paginationtype'       => '',
			'carousel_numberofthumbnails'   => 3,
			'carousel_arrowpagination'      => '',
			'carousel_arrowpagination_type' => 'type1',
			'carousel_spacebetween' 				=> '',
			'carousel_slidesperview_widescreen'		=> '',
            'carousel_slidesperview_laptop'			=> '',
            'carousel_slidesperview_tablet_extra'	=>'',
            'carousel_slidesperview_tablet'			=>'',
            'carousel_slidesperview_mobile_extra'	=>'',
            'carousel_slidesperview_mobile'			=>''
		), $attrs, 'ndxstudio_sp_media_images' );

		$output = '';
		if($attrs['listing_id'] == '' && is_singular('ndxstudio_listings')) {
			global $post;
			$attrs['listing_id'] = $post->ID;
		}

		$slides_to_show = $attrs['carousel_slidesperview'];
				$slides_to_scroll = 1;
		
				extract($attrs);
					// Responsive control carousel
					$carousel_settings = array (
						'carousel_slidesperview' => $slides_to_show,
					);
			
					$active_breakpoints = \Elementor\Plugin::$instance->breakpoints->get_active_breakpoints();
					$breakpoint_keys = array_keys($active_breakpoints);
		
					$swiper_breakpoints = array ();
					$swiper_breakpoints[] = array (
						'breakpoint' => 312
					);
					$swiper_breakpoints_slides = array ();
					 
					foreach($breakpoint_keys as $breakpoint) {
						$breakpoint_show_str = 'carousel_slidesperview_'.$breakpoint;
						$breakpoint_toshow = $$breakpoint_show_str;
						if($breakpoint_toshow == '') {
							if($breakpoint == 'mobile') {
								$breakpoint_toshow = $attrs['carousel_slidesperview_mobile'];
							} else if($breakpoint == 'mobile_extra') {
								$breakpoint_toshow = $attrs['carousel_slidesperview_mobile_extra'];
							} else if($breakpoint == 'tablet') {
								$breakpoint_toshow = $attrs['carousel_slidesperview_tablet'];
							} else if($breakpoint == 'tablet_extra') {
								$breakpoint_toshow = $attrs['carousel_slidesperview_tablet_extra'];
							} else if($breakpoint == 'laptop') {
								$breakpoint_toshow = $attrs['carousel_slidesperview_laptop'];
							} else if($breakpoint == 'widescreen') {
								$breakpoint_toshow = $attrs['carousel_slidesperview_widescreen'];
							} else {
								$breakpoint_toshow = 4;
							}
						}
		
						$breakpoint_toscroll = 1;
			
						array_push($swiper_breakpoints, array (
								'breakpoint' => $active_breakpoints[$breakpoint]->get_value() + 1
							)
						);
						array_push($swiper_breakpoints_slides, array (
								'toshow' => (int)$breakpoint_toshow,
								'toscroll' => (int)$breakpoint_toscroll
							)
						);
			
					}
		
					array_push($swiper_breakpoints_slides, array (
							'toshow' => (int)$slides_to_show,
							'toscroll' => (int)$slides_to_scroll
						)
					);
		
					$responsive_breakpoints = array ();
		
					if(is_array($swiper_breakpoints) && !empty($swiper_breakpoints)) {
						foreach($swiper_breakpoints as $key => $swiper_breakpoint) {
							$responsive_breakpoints[] = array_merge($swiper_breakpoint, $swiper_breakpoints_slides[$key]);
						}
					}
		
					$carousel_settings['responsive'] = $responsive_breakpoints;
		
					$carousel_settings_value = wp_json_encode($carousel_settings);


		if($attrs['listing_id'] != '') {
			$ndxstudio_media_images_ids    = get_post_meta($attrs['listing_id'], 'ndxstudio_media_images_ids', true);
			$ndxstudio_media_images_ids 	  = (is_array($ndxstudio_media_images_ids) && !empty($ndxstudio_media_images_ids)) ? $ndxstudio_media_images_ids : array ();
			$ndxstudio_media_images_titles = get_post_meta($attrs['listing_id'], 'ndxstudio_media_images_titles', true);
			$ndxstudio_media_images_titles = (is_array($ndxstudio_media_images_titles) && !empty($ndxstudio_media_images_titles)) ? $ndxstudio_media_images_titles : array ();
			$ndxstudio_featured_image_id   = get_post_thumbnail_id($attrs['listing_id']);
			$ndxstudio_featured_image_id   = ($ndxstudio_featured_image_id != '') ? $ndxstudio_featured_image_id : -1;
			$uniqid = uniqid();

			$add_class = '';
			if($attrs['carousel_verticaldirection'] == 'true') {
				$add_class = 'ndxstudio-listings-vertical-thumb';
			}

			$media_carousel_attributes = array ();
			array_push($media_carousel_attributes, 'data-enablecarousel="true"');
			array_push($media_carousel_attributes, 'data-carouseleffect="'.esc_attr( $attrs['carousel_effect'] ).'"');
			array_push($media_carousel_attributes, 'data-carouselautoplay="'.esc_attr( $attrs['carousel_autoplay'] ).'"');
			array_push($media_carousel_attributes, 'data-carouselslidesperview="'.esc_attr( $attrs['carousel_slidesperview'] ).'"');
			array_push($media_carousel_attributes, 'data-carouselloopmode="'.esc_attr( $attrs['carousel_loopmode'] ).'"');
			array_push($media_carousel_attributes, 'data-carouselmousewheelcontrol="'.esc_attr( $attrs['carousel_mousewheelcontrol'] ).'"');
			array_push($media_carousel_attributes, 'data-carouselverticaldirection="'.esc_attr( $attrs['carousel_verticaldirection'] ).'"');
			array_push($media_carousel_attributes, 'data-carouselpaginationtype="'.esc_attr( $attrs['carousel_paginationtype'] ).'"');
			array_push($media_carousel_attributes, 'data-carouselnumberofthumbnails="'.esc_attr( $attrs['carousel_numberofthumbnails'] ).'"');
			array_push($media_carousel_attributes, 'data-carouselarrowpagination="'.esc_attr( $attrs['carousel_arrowpagination'] ).'"');
			array_push($media_carousel_attributes, 'data-carouselspacebetween="'.esc_attr( $attrs['carousel_spacebetween'] ).'"');
			array_push($media_carousel_attributes, 'data-carouselnoofimages="'.esc_attr( count($ndxstudio_media_images_ids) ).'"');
			array_push($media_carousel_attributes, 'data-carouselresponsive="'.esc_js($carousel_settings_value).'"');
			array_push($media_carousel_attributes, 'data-moduleid="'.esc_attr($attrs['module_id']).'"');

			if(!empty($media_carousel_attributes)) {
				$media_carousel_attributes_string = implode(' ', $media_carousel_attributes);
			}

			$output .= '<div class="ndxstudio-listings-image-gallery-holder '.esc_attr( $attrs['class'] ).' '.esc_attr( $add_class ).'">';

				// Gallery Images
				$output .= '<div class="ndxstudio-listings-image-gallery-container swiper ndxstudio-media-carousel-module-id-'.esc_attr($attrs['module_id']).'" '.$media_carousel_attributes_string.'>';
					$output .= '<div class="ndxstudio-listings-image-gallery swiper-wrapper">';

									if($attrs['include_featured_image'] == 'true') {
										$featured_image_id = get_post_thumbnail_id($attrs['listing_id']);
										if($featured_image_id > 0) {
											$image_details = wp_get_attachment_image_src($featured_image_id, 'full');
											$output .= '<div class="swiper-slide" data-hash="slide-'.esc_attr( $uniqid.$uniqid ).'"><img src="'.esc_url($image_details[0]).'" title="'.esc_attr__('Featured Image','ndxstudio-portfolio').'" alt="'.esc_attr__('Featured Image','ndxstudio-portfolio').'" /></div>';
										}
									}

									if(is_array($ndxstudio_media_images_ids) && !empty($ndxstudio_media_images_ids)) {
										$i = 0;
										foreach($ndxstudio_media_images_ids as $ndxstudio_media_images_id) {
											if($ndxstudio_media_images_id != $ndxstudio_featured_image_id) {
												$ndxstudio_media_title = '';
												if(isset($ndxstudio_media_images_titles[$i])) {
													$ndxstudio_media_title = $ndxstudio_media_images_titles[$i];
												}
												$image_details = wp_get_attachment_image_src($ndxstudio_media_images_id, 'full');
												$output .= '<div class="swiper-slide" data-hash="slide-'.esc_attr( $uniqid.$i ).'"><img src="'.esc_url($image_details[0]).'" alt="'.esc_attr__('Gallery Image','ndxstudio-portfolio').'" />';
													if($attrs['show_image_description'] == 'true') {
														$output .= '<div class="ndxstudio-listings-image-gallery-title">'.esc_html( $ndxstudio_media_title ).'</div>';
													}
												$output .= '</div>';
												$i++;
											}
										}
									}

					$output .= '</div>';

					if($attrs['carousel_paginationtype'] != '' || $attrs['carousel_arrowpagination'] == 'true') {

						$output .= '<div class="ndxstudio-listings-swiper-pagination-holder">';

							if($attrs['carousel_paginationtype'] == 'bullets') {
								$output .= '<div class="ndxstudio-swiper-bullet-pagination"></div>';
							}

							if($attrs['carousel_paginationtype'] == 'progressbar') {
								$output .= '<div class="ndxstudio-swiper-progress-pagination"></div>';
							}

							if($attrs['carousel_paginationtype'] == 'scrollbar') {
								$output .= '<div class="ndxstudio-swiper-scrollbar"></div>';
							}

							if($attrs['carousel_paginationtype'] == 'fraction') {
								$output .= '<div class="ndxstudio-swiper-fraction-pagination"></div>';
							}

							if($attrs['carousel_arrowpagination'] == 'true') {
								$output .= '<div class="ndxstudio-swiper-arrow-pagination '.esc_attr( $attrs['carousel_arrowpagination_type'] ).'">';
									$output .= '<a href="#" class="ndxstudio-swiper-arrow-prev ndxstudio-swiper-arrow-prev-'.$attrs['module_id'].'">'.esc_html__('Prev','ndxstudio-portfolio').'</a>';
									$output .= '<a href="#" class="ndxstudio-swiper-arrow-next ndxstudio-swiper-arrow-next-'.$attrs['module_id'].'">'.esc_html__('Next','ndxstudio-portfolio').'</a>';
								$output .= '</div>';
							}

						$output .= '</div>';

					}

				$output .= '</div>';

				if($attrs['carousel_paginationtype'] == 'thumbnail') {

					// Gallery Thumb
					$output .= '<div class="ndxstudio-listings-image-gallery-thumb-container swiper">';
						$output .= '<div class="ndxstudio-listings-image-gallery-thumb ndxstudio-media-thumb-carousel-module-id">';

						 $output .= '<div class="swiper-wrapper">';
										if($attrs['include_featured_image'] == 'true') {
											$featured_image_id = get_post_thumbnail_id($attrs['listing_id']);
											$image_details = wp_get_attachment_image_src($featured_image_id, 'full');
											$output .= '<div class="swiper-slide"><img src="'.esc_url($image_details[0]).'" title="'.esc_attr__('Gallery Thumb','ndxstudio-portfolio').'" alt="'.esc_attr__('Gallery Thumb','ndxstudio-portfolio').'" /></div>';
										}

										if(is_array($ndxstudio_media_images_ids) && !empty($ndxstudio_media_images_ids)) {

											foreach($ndxstudio_media_images_ids as $ndxstudio_media_attachments_id) {

												if($ndxstudio_media_attachments_id != $ndxstudio_featured_image_id) {

													$image_details = wp_get_attachment_image_src($ndxstudio_media_attachments_id, 'full');

													$output .= '<div class="swiper-slide">
														<img src="'.esc_url($image_details[0]).'" alt="Thumb" />
													</div>';

												}
											}

										}
						 $output .= '</div>';

						$output .= '</div>';
					$output .= '</div>';

				}

			$output .= '</div>';

		} else {

			$listing_singular_label = apply_filters( 'listing_label', 'singular' );

			$output .= sprintf( esc_html__('Please provide %1$s id to display corresponding data!','ndxstudio-portfolio'), strtolower($listing_singular_label) );

		}

		return $output;

	}
	add_shortcode ( 'ndxstudio_sp_media_images', 'ndxstudio_sp_media_images' );
}

// Single Page - Media Images List
if(!function_exists('ndxstudio_sp_media_images_list')) {
	function ndxstudio_sp_media_images_list( $attrs, $content = null ) {
		$attrs = shortcode_atts ( array (
			'listing_id'             => '',
			'columns'                => 4,
			'show_image_description' => 'false',
			'with_space'             => 'false',
			'include_featured_image' => 'false',
			'image_ids'              => '',
			'class'                  => ''
		), $attrs, 'ndxstudio_sp_media_images_list' );

		$output = '';
		if($attrs['listing_id'] == '' && is_singular('ndxstudio_listings')) {
			global $post;
			$attrs['listing_id'] = $post->ID;
		}

		if($attrs['listing_id'] != '') {

            if($attrs['columns'] == 5) {
                $column_class = array ( 'ndxstudio-column-5' );
            } else if($attrs['columns'] == 4) {
                $column_class = array ( 'ndxstudio-column-4' );
            } else if($attrs['columns'] == 3) {
                $column_class = array ( 'ndxstudio-column-3' );
            } else if($attrs['columns'] == 2) {
                $column_class = array ( 'ndxstudio-column-2' );
            } else {
                $column_class = array ( 'ndxstudio-column-1' );
            }


			$ndxstudio_media_images_ids    = get_post_meta($attrs['listing_id'], 'ndxstudio_media_images_ids', true);
			$ndxstudio_media_images_ids 	 = (is_array($ndxstudio_media_images_ids) && !empty($ndxstudio_media_images_ids)) ? $ndxstudio_media_images_ids : array ();
			$ndxstudio_media_images_titles = get_post_meta($attrs['listing_id'], 'ndxstudio_media_images_titles', true);
			$ndxstudio_media_images_titles = (is_array($ndxstudio_media_images_titles) && !empty($ndxstudio_media_images_titles)) ? $ndxstudio_media_images_titles : array ();
			$ndxstudio_featured_image_id   = get_post_thumbnail_id($attrs['listing_id']);
			$ndxstudio_featured_image_id   = ($ndxstudio_featured_image_id != '') ? $ndxstudio_featured_image_id : -1;
			$uniqid = uniqid();

            $add_class = '';
            if($attrs['with_space'] == 'true') {
                $add_class = 'with-space';
            }

            $image_ids = false;
            if(isset($attrs['image_ids']) && !empty($attrs['image_ids'])) {
                $image_ids = explode(',', $attrs['image_ids']);
            }

			$output .= '<div class="ndxstudio-listings-image-gallery-list-holder '.esc_attr( $attrs['class'] ).' '.$add_class.'">';
			$column_class_str = implode(' ', $column_class);
				// Gallery Images
				$output .= '<div class="ndxstudio-listings-image-gallery-list-container">';
					$output .= '<div class="ndxstudio-listings-image-gallery-list ' . $column_class_str .'">';


                        $i = 0;
                        if($attrs['include_featured_image'] == 'true') {
                            $featured_image_id = get_post_thumbnail_id($attrs['listing_id']);
                            if($featured_image_id > 0) {
                                $image_details = wp_get_attachment_image_src($featured_image_id, 'full');
                                $output .= '<div class="ndxstudio-listings-image-gallery-item"><img src="'.esc_url($image_details[0]).'" title="'.esc_attr__('Featured Image','ndxstudio-portfolio').'" alt="'.esc_attr__('Featured Image','ndxstudio-portfolio').'" /></div>';
                                $i++;
                            }
                        }

                        if(is_array($image_ids) && !empty($image_ids)) {
                            foreach($image_ids as $image_id) {
                                $ndxstudio_media_images_id = isset($ndxstudio_media_images_ids[$image_id]) ? $ndxstudio_media_images_ids[$image_id] : -1;
                                if($ndxstudio_media_images_id > 0 && $ndxstudio_media_images_id != $ndxstudio_featured_image_id) {
                                    
                                    $ndxstudio_media_title = '';
                                    if(isset($ndxstudio_media_images_titles[$i])) {
                                        $ndxstudio_media_title = $ndxstudio_media_images_titles[$i];
                                    }
                                    $image_details = wp_get_attachment_image_src($ndxstudio_media_images_id, 'full');
                                    $output .= '<div class="ndxstudio-listings-image-gallery-item"><img src="'.esc_url($image_details[0]).'" alt="'.esc_attr__('Gallery Image','ndxstudio-portfolio').'" />';
                                        if($attrs['show_image_description'] == 'true') {
                                            $output .= '<div class="ndxstudio-listings-image-gallery-title">'.esc_html( $ndxstudio_media_title ).'</div>';
                                        }
                                    $output .= '</div>';
                                    $i++;
                                }
                            }
                        } else if(is_array($ndxstudio_media_images_ids) && !empty($ndxstudio_media_images_ids)) {
                            foreach($ndxstudio_media_images_ids as $ndxstudio_media_images_id) {
                                if($ndxstudio_media_images_id != $ndxstudio_featured_image_id) {
                                
                                    $ndxstudio_media_title = '';
                                    if(isset($ndxstudio_media_images_titles[$i])) {
                                        $ndxstudio_media_title = $ndxstudio_media_images_titles[$i];
                                    }
                                    $image_details = wp_get_attachment_image_src($ndxstudio_media_images_id, 'full');
                                    $output .= '<div class="ndxstudio-listings-image-gallery-item"><img src="'.esc_url($image_details[0]).'" alt="'.esc_attr__('Gallery Image','ndxstudio-portfolio').'" />';
                                        if($attrs['show_image_description'] == 'true') {
                                            $output .= '<div class="ndxstudio-listings-image-gallery-title">'.esc_html( $ndxstudio_media_title ).'</div>';
                                        }
                                    $output .= '</div>';
                                    $i++;
                                }
                            }
                        }

					$output .= '</div>';

				$output .= '</div>';

			$output .= '</div>';

		} else {

			$listing_singular_label = apply_filters( 'listing_label', 'singular' );

			$output .= sprintf( esc_html__('Please provide %1$s id to display corresponding data!','ndxstudio-portfolio'), strtolower($listing_singular_label) );

		}

		return $output;

	}
	add_shortcode ( 'ndxstudio_sp_media_images_list', 'ndxstudio_sp_media_images_list' );
}

?>