<?php

if( !class_exists('NDXSTUDIOPortfolioSinglePageShortcodes') ) {

	class NDXSTUDIOPortfolioSinglePageShortcodes {

		/**
		 * Instance variable
		 */
		private static $_instance = null;

		/**
		 * Instance
		 *
		 * Ensures only one instance of the class is loaded or can be loaded.
		 */
		public static function instance() {

			if ( is_null( self::$_instance ) ) {
				self::$_instance = new self();
			}

			return self::$_instance;
		}

		function __construct() {

			add_shortcode ( 'ndxstudio_sp_featured_image', array ( $this, 'ndxstudio_sp_featured_image' ) );
			add_shortcode ( 'ndxstudio_portfolio_details', array ( $this, 'ndxstudio_portfolio_details_shortcode' ) );
			add_shortcode ( 'ndxstudio_sp_features', array ( $this, 'ndxstudio_sp_features' ) );
			add_shortcode ( 'ndxstudio_sp_contact_details', array ( $this, 'ndxstudio_sp_contact_details' ) );
			add_shortcode ( 'ndxstudio_sp_social_links', array ( $this, 'ndxstudio_sp_social_links' ) );
			add_shortcode ( 'ndxstudio_sp_utils', array ( $this, 'ndxstudio_sp_utils' ) );
			add_shortcode ( 'ndxstudio_sp_taxonomy', array ( $this, 'ndxstudio_sp_taxonomy' ) );
			add_shortcode ( 'ndxstudio_sp_post_date', array ( $this, 'ndxstudio_sp_post_date' ) );

		}


		function ndxstudio_shortcodeHelper($content = null) {
			$content = do_shortcode ( shortcode_unautop ( $content ) );
			$content = preg_replace ( '#^<\/p>|^<br \/>|<p>$#', '', $content );
			$content = preg_replace ( '#<br \/>#', '', $content );
			return trim ( $content );
		}

		function ndxstudio_sp_featured_image( $attrs, $content = null ) {

			$attrs = shortcode_atts ( array (
				'listing_id' => '',
				'image_size' => 'full',
				'with_link'  => '',
				'class'      => '',
			), $attrs, 'ndxstudio_sp_featured_image' );


			$output = '';

			if($attrs['listing_id'] == '' && is_singular('ndxstudio_listings')) {
				global $post;
				$attrs['listing_id'] = $post->ID;
			}

			if($attrs['listing_id'] != '') {

				$featured_image_id = get_post_thumbnail_id($attrs['listing_id']);
				$image_details = wp_get_attachment_image_src($featured_image_id, $attrs['image_size']);

                $image_sizes = wp_get_attachment_metadata($featured_image_id);
                $width = (isset($image_sizes['width']) && !empty($image_sizes['width'])) ? 'width="'.$image_sizes['width'].'"' : '';
                $height = (isset($image_sizes['height']) && !empty($image_sizes['height'])) ? 'height="'.$image_sizes['height'].'"' : '';

				$output .= '<div class="ndxstudio-listings-feature-image-holder '.esc_attr( $attrs['class'] ).'">';

					if($attrs['with_link'] == 'true') {
						$output .= '<a href="'.esc_url( get_permalink($attrs['listing_id']) ).'">';
					}
						$output .= '<img src="'.esc_url($image_details[0]).'" title="'.esc_attr__('Featured Image','ndxstudio-portfolio').'" alt="'.esc_attr__('Featured Image','ndxstudio-portfolio').'" '.$width.' '.$height.' />';
					if($attrs['with_link'] == 'true') {
						$output .= '</a>';
					}

				$output .= '</div>';

			} else {

				$listing_singular_label = apply_filters( 'listing_label', 'singular' );

				$output .= sprintf( esc_html__('Please provide %1$s id to display corresponding data!','ndxstudio-portfolio'), strtolower($listing_singular_label) );

			}

			return $output;

		}

		function ndxstudio_portfolio_details_shortcode($atts) {
			$attrs = shortcode_atts( array(
				'listing_id'     => '',
				'show_client'    => 'true',
				'show_services'  => 'true',
				'show_category'  => 'true',
				'show_team'      => 'true',
				'show_social'    => 'true',
				'class'          => '',
			), $atts, 'ndxstudio_portfolio_details' );
			if (empty($attrs['listing_id'])) {
				if (is_singular('ndxstudio_listings')) {
					global $post;
					if (!empty($post) && isset($post->ID)) {
						$attrs['listing_id'] = $post->ID;
					}
				}
				if (empty($attrs['listing_id'])) {
					$attrs['listing_id'] = get_queried_object_id();
				}
			}
			if (empty($attrs['listing_id'])) {
				$listing_singular_label = apply_filters( 'listing_label', 'singular' );
				return '<div class="ndxstudio-portfolio-no-id">' . 
					sprintf(
						esc_html__('Please provide %1$s id to display corresponding data!', 'ndxstudio-portfolio'),
						strtolower($listing_singular_label)
					) . 
				'</div>';
			}
			$listing_id = intval($attrs['listing_id']);
			$client   = get_post_meta($listing_id, 'ndxstudio_client', true);
			$services = get_post_meta($listing_id, 'ndxstudio_services', true);
			$team     = get_post_meta($listing_id, 'ndxstudio_team', true);
			$terms = get_the_terms($listing_id, 'ndxstudio_listings_category');
			$categories = '';
			if (!empty($terms) && !is_wp_error($terms)) {
				$names = wp_list_pluck($terms, 'name');
				$categories = implode(', ', $names);
			}
			$class = !empty($attrs['class']) ? esc_attr($attrs['class']) : '';
			$output  = '<div class="ndxstudio-portfolio-details-list '.$class.'">';
			if ($attrs['show_client'] === 'true' && !empty($client)) {
				$output .= '<div class="ndxstudio-custom-item ndxstudio-client">';
				$output .= '<label>'.esc_html__('Client: ','ndxstudio-portfolio').'</label>';
				$output .= '<span>'.esc_html($client).'</span>';
				$output .= '</div>';
			}
			if ($attrs['show_services'] === 'true' && !empty($services)) {
				$output .= '<div class="ndxstudio-custom-item ndxstudio-services">';
				$output .= '<label>'.esc_html__('Services: ','ndxstudio-portfolio').'</label>';
				$output .= '<span>'.esc_html($services).'</span>';
				$output .= '</div>';
			}
			if ($attrs['show_category'] === 'true' && !empty($categories)) {
				$output .= '<div class="ndxstudio-custom-item ndxstudio-category">';
				$output .= '<label>'.esc_html__('Category: ','ndxstudio-portfolio').'</label>';
				$output .= '<span>'.esc_html($categories).'</span>';
				$output .= '</div>';
			}
			if ($attrs['show_team'] === 'true' && !empty($team)) {
				$output .= '<div class="ndxstudio-custom-item ndxstudio-team">';
				$output .= '<label>'.esc_html__('Team: ','ndxstudio-portfolio').'</label>';
				$output .= '<span>'.esc_html($team).'</span>';
				$output .= '</div>';
			}
			if ($attrs['show_social'] === 'true') {
				$output .= do_shortcode('[ndxstudio_sp_social_links listing_id="'.$listing_id.'"]');
			}
			$output .= '</div>';
			return $output;
		}

		function ndxstudio_sp_features( $attrs, $content = null ) {

			$attrs = shortcode_atts ( array (
				'listing_id'             => '',
				'include'                => '',
				'columns'                => 4,
				'features_image_or_icon' => '',
				'class'                  => '',
			), $attrs, 'ndxstudio_sp_features' );

			$output = '';

			if($attrs['listing_id'] == '' && is_singular('ndxstudio_listings')) {
				global $post;
				$attrs['listing_id'] = $post->ID;
			}

			if($attrs['listing_id'] != '') {

				if($attrs['columns'] == 1) {
					$column_class = 'ndxstudio-column ndxstudio-one-column';
				} else if($attrs['columns'] == 2) {
					$column_class = 'ndxstudio-column ndxstudio-one-half';
				} else if($attrs['columns'] == 3) {
					$column_class = 'ndxstudio-column ndxstudio-one-third';
				} else if($attrs['columns'] == 4) {
					$column_class = 'ndxstudio-column ndxstudio-one-fourth';
				} else if($attrs['columns'] == -1) {
					$column_class = '';
					$attrs['class'] .= ' ndxstudio-no-column';
				}

                $ndxstudio_features_title = $ndxstudio_features_image = array ();
                if($attrs['listing_id'] > 0) {
                    $ndxstudio_features_title = get_post_meta($attrs['listing_id'], 'ndxstudio_features_title', true);
                    $ndxstudio_features_image = get_post_meta($attrs['listing_id'], 'ndxstudio_features_image', true);
                }

                $j = 0; $i = 1;
                if(is_array($ndxstudio_features_title) && !empty($ndxstudio_features_title)) {

                    if($attrs['include'] != '') {
                        $include_keys = explode(',', $attrs['include']);
                    } else {
                        $include_keys = array_keys($ndxstudio_features_title);

                    }

                    $output .= '<div class="ndxstudio-listings-features-box-container '.esc_attr( $attrs['class'] ).'">';
                        foreach($ndxstudio_features_title as $ndxstudio_feature_title) {

                            if(in_array($j, $include_keys)) {

                                if($i == 1 && $attrs['columns'] != -1) { $first_class = 'first';  } else { $first_class = ''; }
                                if($i == $attrs['columns']) { $i = 1; } else { $i = $i + 1; }

                                $ndxstudio_features_image_html = $style_attr = '';
                                $image_url = wp_get_attachment_image_src($ndxstudio_features_image[$j], 'full');
                                if($image_url != '') {
                                    $ndxstudio_features_image_html .= ' <div class="ndxstudio-listings-features-box-item-img"  style="background-image:url('.esc_url($image_url[0]).');"></div>';
                                    if($attrs['features_image_or_icon'] == 'image') {
                                        $style_attr .= 'style="background-image:url('.esc_url($image_url[0]).');"';
                                    }
                                }

                                $ndxstudio_features_title_html = '';
                                if(isset($ndxstudio_feature_title) && !empty($ndxstudio_feature_title)) {
                                    $ndxstudio_features_title_html .= '<div class="ndxstudio-listings-features-box-item-title">'.esc_attr($ndxstudio_feature_title).'</div>';
                                }

                                $output .= '<div class="ndxstudio-listings-features-box-item '.esc_attr($column_class).' '.esc_attr($first_class).'" '.$style_attr.'>';

									$output .= $ndxstudio_features_image_html;
									$output .= $ndxstudio_features_title_html;
                                    
                                $output .= '</div>';

                            }

                            $j++;

                        }
                    $output .= '</div>';
                }

			} else {

				$listing_singular_label = apply_filters( 'listing_label', 'singular' );
				$output .= sprintf( esc_html__('Please provide %1$s id to display corresponding data!','ndxstudio-portfolio'), strtolower($listing_singular_label) );

			}

			return $output;

		}

		function ndxstudio_sp_contact_details( $attrs, $content = null ) {

			$attrs = shortcode_atts ( array (
				'listing_id'              => '',
				'contact_details'         => 'list',
				'include_email'           => '',
				'include_phone'           => '',
				'include_mobile'          => '',
				'include_website'         => '',
				'class'                   => '',
			), $attrs, 'ndxstudio_sp_contact_details' );

			$output = '';

			if($attrs['listing_id'] == '' && is_singular('ndxstudio_listings')) {
				global $post;
				$attrs['listing_id'] = $post->ID;
			}

			if($attrs['listing_id'] != '') {

				if($attrs['type'] == 'listing') {
					$attrs['type'] = '';
				}

                $output .= '<div class="ndxstudio-listings-contactdetails-container '.esc_attr( $attrs['class'] ).'">';

                    $output .= '<ul class="ndxstudio-listings-contactdetails-list">';

						if($attrs['include_email'] == 'true') {
							$ndxstudio_email = get_post_meta($attrs['listing_id'], 'ndxstudio_email', true);
							if($ndxstudio_email != '') {
								$output .= '<li><span class="fa fa-envelope"></span><a href="mailto:'.esc_attr($ndxstudio_email).'">'.esc_attr($ndxstudio_email).'</a></li>';
							}
						}

						if($attrs['include_phone'] == 'true') {
							$ndxstudio_phone = get_post_meta($attrs['listing_id'], 'ndxstudio_phone', true);
							if($ndxstudio_phone != '') {
								$output .= '<li><span class="fa fa-phone"></span><a href="tel:'.sanitize_email($ndxstudio_phone).'" class="phone" data-listingid="'.esc_attr($attrs['listing_id']).'" target="_blank">'.esc_html($ndxstudio_phone).'</a></li>';
							}
						}

						if($attrs['include_mobile'] == 'true') {
							$ndxstudio_mobile = get_post_meta($attrs['listing_id'], 'ndxstudio_mobile', true);
							if($ndxstudio_mobile != '') {
								$output .= '<li><span class="fa fa-mobile"></span><a href="tel:'.esc_attr($ndxstudio_mobile).'" class="mobile" data-listingid="'.esc_attr($attrs['listing_id']).'" target="_blank">'.esc_html($ndxstudio_mobile).'</a></li>';
							}
						}

						if($attrs['include_website'] == 'true') {
							$ndxstudio_website = get_post_meta($attrs['listing_id'], 'ndxstudio_website', true);
							if($ndxstudio_website != '') {
								$output .= '<li><span class="fa fa-globe"></span><a href="'.esc_url($ndxstudio_website).'" class="web" data-listingid="'.esc_attr($attrs['listing_id']).'" target="_blank">'.esc_html($ndxstudio_website).'</a></li>';
							}
						}

                    $output .= '</ul>';

                $output .= '</div>';

			} else {

				$listing_singular_label = apply_filters( 'listing_label', 'singular' );

				$output .= sprintf( esc_html__('Please provide %1$s id to display corresponding data!','ndxstudio-portfolio'), strtolower($listing_singular_label) );

			}

			return $output;

		}

		function ndxstudio_sp_social_links( $attrs, $content = null ) {

			$attrs = shortcode_atts ( array (
				'listing_id'   => '',
				'class'        => '',
			), $attrs, 'ndxstudio_sp_social_links' );

			$output = '';

			if($attrs['listing_id'] == '' && is_singular('ndxstudio_listings')) {
				global $post;
				$attrs['listing_id'] = $post->ID;
			}

			if($attrs['listing_id'] != '') {

				$output .= '<div class="ndxstudio-listings-sociallinks-container '.esc_attr( $attrs['class'] ).'">';

                    $output .= '<label>'.esc_html__('Share:', 'ndxstudio-portfolio').'</label>';

					$output .= '<ul class="ndxstudio-listings-sociallinks-list">';

                        $ndxstudio_social_items = get_post_meta($attrs['listing_id'], 'ndxstudio_social_items', true);
                        $ndxstudio_social_items = (isset($ndxstudio_social_items) && is_array($ndxstudio_social_items)) ? $ndxstudio_social_items : array ();

                        $ndxstudio_social_items_value = get_post_meta($attrs['listing_id'], 'ndxstudio_social_items_value', true);
                        $ndxstudio_social_items_value = (isset($ndxstudio_social_items_value) && is_array($ndxstudio_social_items_value)) ? $ndxstudio_social_items_value : array ();

						$i = 0;
						if(is_array($ndxstudio_social_items) && !empty($ndxstudio_social_items)) {
							foreach($ndxstudio_social_items as $ndxstudio_social_item) {
								$output .= '<li><a href="'.esc_url($ndxstudio_social_items_value[$i]).'" target="_blank" ><span class="fab '.esc_attr($ndxstudio_social_item).'"></span></a></li>';
								$i++;
							}
						}

					$output .= '</ul>';

				$output .= '</div>';

			} else {

				$listing_singular_label = apply_filters( 'listing_label', 'singular' );

				$output .= sprintf( esc_html__('Please provide %1$s id to display corresponding data!','ndxstudio-portfolio'), strtolower($listing_singular_label) );

			}

			return $output;

		}

		function ndxstudio_sp_utils( $attrs, $content = null ) {

			$attrs = shortcode_atts ( array (
				'listing_id'                    => '',
				'show_title'                    => '',
				'show_favourite'                => '',
				'show_socialshare'              => '',
				'show_categories'               => '',
				'show_contracttype'             => '',
				'show_amenity'                  => '',
				'show_excerpt'                  => '',
				'class'                         => '',
			), $attrs, 'ndxstudio_sp_utils' );

			$output = '';

			if($attrs['listing_id'] == '' && is_singular('ndxstudio_listings')) {
				global $post;
				$attrs['listing_id'] = $post->ID;
			}

			if($attrs['listing_id'] != '') {

				$output .= '<div class="ndxstudio-listings-utils-container '.esc_attr( $attrs['class'] ).'">';

					if($attrs['show_title'] == 'true') {

						$output .= '<div class="ndxstudio-listings-utils-item ndxstudio-listings-utils-title">';
							$output .= '<h3 class="ndxstudio-listings-utils-title-item"><a href="'.esc_url( get_permalink($attrs['listing_id']) ).'">'.get_the_title($attrs['listing_id']).'</a></h3>';
						$output .= '</div>';

					}

					if($attrs['show_favourite'] == 'true') {

						$current_user = wp_get_current_user();
						$user_id = $current_user->ID;

						$favourite_items = get_user_meta($user_id, 'favourite_items', true);
						$favourite_items = (is_array($favourite_items) && !empty($favourite_items)) ? $favourite_items : array();

						$favourite_attr = 'data-listingid="'.$attrs['listing_id'].'"';
						if($user_id > 0) {
							if(in_array($attrs['listing_id'], $favourite_items)) {
								$favourite_class = 'removefavourite';
								$favourite_icon_class = 'fa fa-heart';
							} else {
								$favourite_class = 'addtofavourite';
								$favourite_icon_class = 'far fa-heart';
							}
							$favourite_attr .= ' data-userid="'.$user_id.'"';
						} else {
							$favourite_class = 'ndxstudio-login-link';
							$favourite_attr = '';
							$favourite_icon_class = 'far fa-heart';
						}

						$output .= '<div class="ndxstudio-listings-utils-item ndxstudio-listings-utils-favourite">';
							$output .= '<a class="ndxstudio-listings-utils-favourite-item '.esc_attr( $favourite_class ).'" '.$favourite_attr.'><span class="'.$favourite_icon_class.'"></span></a>';
						$output .= '</div>';

					}

					if($attrs['show_excerpt'] == 'true') {

						$output .= '<div class="ndxstudio-listings-utils-item ndxstudio-listings-utils-excerpt">';
							$output .= '<div class="ndxstudio-listings-utils-excerpt-item">'.get_the_excerpt($attrs['listing_id']).'</div>';
						$output .= '</div>';

					}

					if($attrs['show_categories'] == 'true') {

						$output .= '<div class="ndxstudio-listings-utils-item ndxstudio-listings-utils-categories">';
							$output .= do_shortcode('[ndxstudio_sp_taxonomy listing_id="'.esc_attr($attrs['listing_id']).'" taxonomy="ndxstudio_listings_category" type="utils" show_label="true" /]');
						$output .= '</div>';

					}

					if($attrs['show_amenity'] == 'true') {

						$output .= '<div class="ndxstudio-listings-utils-item ndxstudio-listings-utils-tags">';
							$output .= do_shortcode('[ndxstudio_sp_taxonomy listing_id="'.esc_attr($attrs['listing_id']).'" taxonomy="ndxstudio_listings_amenity" type="utils" show_label="true" /]');
						$output .= '</div>';

					}

					if($attrs['show_socialshare'] == 'true') {

						$output .= '<div class="ndxstudio-listings-utils-item ndxstudio-listings-utils-socialshare">';
							$output .= do_shortcode('[ndxstudio_sp_social_links listing_id="'.esc_attr($attrs['listing_id']).'" class="" /]');
						$output .= '</div>';

					}

				$output .= '</div>';

			} else {

				$listing_singular_label = apply_filters( 'listing_label', 'singular' );

				$output .= sprintf( esc_html__('Please provide %1$s id to display corresponding data!','ndxstudio-portfolio'), strtolower($listing_singular_label) );

			}

			return $output;

		}

		function ndxstudio_sp_taxonomy( $attrs, $content = null ) {

			$attrs = shortcode_atts ( array (
				'listing_id' => '',
				'taxonomy'   => 'ndxstudio_listings_category',
				'show_label' => 'false',
				'splice'     => '',
				'class'      => '',
			), $attrs, 'ndxstudio_sp_taxonomy' );

			$output = '';

			if($attrs['listing_id'] == '' && is_singular('ndxstudio_listings')) {
				global $post;
				$attrs['listing_id'] = $post->ID;
			}

			if($attrs['listing_id'] != '') {

				$listing_singular_label = apply_filters( 'listing_label', 'singular' );

				$listing_taxonomies = wp_get_post_terms($attrs['listing_id'], $attrs['taxonomy'], array ('orderby' => 'parent'));
				if(isset($attrs['splice']) && $attrs['splice'] != '') {
					array_splice($listing_taxonomies, $attrs['splice']);
				}

				if(!empty($listing_taxonomies)) {

					$output .= '<div class="ndxstudio-listings-taxonomy-container ' .esc_attr( $attrs['class'] ).'">';

                        if($attrs['show_label'] == 'true') {
                            if($attrs['taxonomy'] == 'ndxstudio_listings_category') {
                                $output .= '<label>'.esc_html__('Category:', 'ndxstudio-portfolio').'</label>';
                            } else if($attrs['taxonomy'] == 'ndxstudio_listings_amenity') {
                                $output .= '<label>'.apply_filters( 'amenity_label', 'singular' ).':</label>';
                            }
                        }

						$output .= '<ul class="ndxstudio-listings-taxonomy-list">';

							foreach($listing_taxonomies as $listing_taxonomy) {

								if(isset($listing_taxonomy->term_id)) {

									$icon_image_url   = get_term_meta($listing_taxonomy->term_id, 'ndxstudio-taxonomy-icon-image-url', true);
									$icon             = get_term_meta($listing_taxonomy->term_id, 'ndxstudio-taxonomy-icon', true);
									$background_color = get_term_meta($listing_taxonomy->term_id, 'ndxstudio-taxonomy-background-color', true);

									$tax_bg_color     = (isset($background_color) && !empty($background_color)) ? 'style="background-color:'.$background_color.';"': '';


									$output .= '<li>';
										$output .= '<a href="'.esc_url( get_term_link($listing_taxonomy->term_id) ).'">';
											if($icon != '') {
												$output .= '<span class="'.esc_attr( $icon ).'"></span>';
											}
											if($icon_image_url != '') {
												$output .= '<span class="ndxstudio-listings-taxonomy-image" '.$tax_bg_color.'><img src="'.esc_url( $icon_image_url ).'" alt="'.sprintf( esc_html__('%1$s Taxonomy Image','ndxstudio-portfolio'), $listing_singular_label ).'" title="'.sprintf( esc_attr__('%1$s Taxonomy Image','ndxstudio-portfolio'), $listing_singular_label ).'" /></span>';
											}
											$output .= '<span>'.esc_html($listing_taxonomy->name).'</span>';
										$output .= '</a>';
									$output .= '</li>';


								}

							}

						$output .= '</ul>';

					$output .= '</div>';

				}

			} else {

				$listing_singular_label = apply_filters( 'listing_label', 'singular' );

				$output .= sprintf( esc_html__('Please provide %1$s id to display corresponding data!','ndxstudio-portfolio'), strtolower($listing_singular_label) );

			}

			return $output;

		}

		function ndxstudio_sp_post_date( $attrs, $content = null ) {

			$attrs = shortcode_atts ( array (
				'listing_id'       => '',
				'include_posttime' => '',
				'with_label'       => '',
				'with_icon'        => '',
				'class'            => ''
			), $attrs, 'ndxstudio_sp_post_date' );

			$output = '';

			if($attrs['listing_id'] == '' && is_singular('ndxstudio_listings')) {
				global $post;
				$attrs['listing_id'] = $post->ID;
			}

			if($attrs['listing_id'] != '') {

				$output .= '<div class="ndxstudio-listings-post-dates-container '.esc_attr( $attrs['class'] ).'">';

					$ndxstudio_post_date = get_the_date( get_option('date_format'), $attrs['listing_id'] );

					if($ndxstudio_post_date != '') {

						$output .= '<div class="ndxstudio-listings-post-date-container">';

							if($attrs['with_icon'] == 'true') {
								$output .= '<span class="ndxstudio-listings-post-date-icon"></span>';
							}

							if($attrs['with_label'] == 'true') {
								$output .= '<label class="ndxstudio-listings-post-date-label">'.esc_html__('Posted On: ','ndxstudio-portfolio').'</label>';
							}

							$output .= '<div class="ndxstudio-listings-post-datetime-holder">';

								$output .= '<div class="ndxstudio-listings-post-date-holder">';
									$output .= $ndxstudio_post_date;
								$output .= '</div>';

								if($attrs['include_posttime'] == 'true') {

									$output .= '<div class="ndxstudio-listings-post-time-holder">';

										$ndxstudio_24_hour_format = get_post_meta($attrs['listing_id'], 'ndxstudio_24_hour_format', true);

										if($ndxstudio_24_hour_format == 'true') {
											$output .= get_the_time( 'G:i', $attrs['listing_id'] );
										} else {
											$output .= get_the_time( 'g:i A', $attrs['listing_id'] );
										}

									$output .= '</div>';

								}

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

	}

	NDXSTUDIOPortfolioSinglePageShortcodes::instance();
}
?>