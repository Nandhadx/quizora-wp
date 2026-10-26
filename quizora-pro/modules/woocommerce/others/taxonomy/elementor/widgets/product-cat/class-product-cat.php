<?php

namespace QuizoraElementor\Widgets;
use Elementor\Widget_Base;
use Elementor\Controls_Manager;

class Quizora_Shop_Widget_Product_Cat extends Widget_Base {

	public function get_categories() {
		return [ 'ndxstudio-shop-widgets' ];
	}

	public function get_name() {
		return 'ndxstudio-shop-product-cat';
	}

	public function get_title() {
		return esc_html__( 'Product Categories', 'quizora-pro' );
	}

	public function get_style_depends() {
		// return array ( 'ndxstudio-shop-product-cat' );
		return array('ndxstudio-shop-product-cat-css-swiper', 'ndxstudio-shop-product-cat');
	}

	public function get_script_depends() {
		// return array ();
		return array('ndxstudio-shop-product-cat-js-swiper', 'ndxstudio-shop-product-cat-js');
	}

	protected function register_controls() {

		$this->start_controls_section( 'product_cat_section', array(
			'label' => esc_html__( 'General', 'quizora-pro' ),
		) );

			$this->add_control( 'type', array(
				'label'       => esc_html__( 'Type', 'quizora-pro' ),
				'type'        => Controls_Manager::SELECT,
				'description' => esc_html__( 'Choose type that you like yo use.', 'quizora-pro' ),
				'options'     => array(
					'type1' => esc_html__('Type 1', 'quizora-pro'),
					'type2' => esc_html__('Type 2', 'quizora-pro'), 
				),
				'default'     => 'type1',
			) );
			$this->add_control('layout', array(
			'label'       => esc_html__('Layout Type', 'quizora-pro'),
			'type'        => Controls_Manager::SELECT,
			'description' => esc_html__('Choose type that you like yo use.', 'quizora-pro'),
			'options'     => array(
				'column' => esc_html__('Column', 'quizora-pro'),
				'carousel' => esc_html__('Carousel', 'quizora-pro')
			),
			'default'     => 'column',
		));

		$this->add_control('layout', array(
			'label'       => esc_html__('Layout Type', 'quizora-pro'),
			'type'        => Controls_Manager::SELECT,
			'description' => esc_html__('Choose type that you like yo use.', 'quizora-pro'),
			'options'     => array(
				'column' => esc_html__('Column', 'quizora-pro'),
				'carousel' => esc_html__('Carousel', 'quizora-pro')
			),
			'default'     => 'column',
		));

		$this->add_control('columns', array(
			'label'       => esc_html__('Columns', 'quizora-pro'),
			'type'        => Controls_Manager::SELECT,
			'options'     => array(
				1  => esc_html__('I Column', 'quizora-pro'),
				2  => esc_html__('II Columns', 'quizora-pro'),
				3  => esc_html__('III Columns', 'quizora-pro')
			),
			'description' => esc_html__('Number of columns you like to display your taxonomies.', 'quizora-pro'),
			'default'      => 3,
			'condition' => array('layout' => 'column'),
		));
		$this->add_control('carousel_arrowpagination', array(
			'label'        => esc_html__('Enable Arrow Pagination', 'quizora-pro'),
			'type'         => Controls_Manager::SWITCHER,
			'description'  => esc_html__('To enable arrow pagination.', 'quizora-pro'),
			'label_on'     => esc_html__('yes', 'quizora-pro'),
			'label_off'    => esc_html__('no', 'quizora-pro'),
			'default'      => '',
			'return_value' => 'true',
			'condition' => array('layout' => 'carousel'),
		));
		$this->add_control('progress_bar', array(
			'label'        => esc_html__('Enable Progress Bar', 'quizora-pro'),
			'type'         => Controls_Manager::SWITCHER,
			'description'  => esc_html__('To enable Progress Bar.', 'quizora-pro'),
			'label_on'     => esc_html__('yes', 'quizora-pro'),
			'label_off'    => esc_html__('no', 'quizora-pro'),
			'default'      => '',
			'return_value' => 'true',
			'condition' => array('carousel_arrowpagination' => 'yes'),
		));
		$slides_per_view = range(1, 6);
		$slides_per_view = array_combine($slides_per_view, $slides_per_view);

		$this->add_responsive_control('slides_to_show_opts', array(
			'type' => \Elementor\Controls_Manager::SELECT,
			'label' => esc_html__('Slides to Show', 'ndxstudio-elementor-addon'),
			'options' => $slides_per_view,
			'desktop_default'      => 4,
			'laptop_default'       => 4,
			'tablet_default'       => 2,
			'tablet_extra_default' => 2,
			'mobile_default'       => 1,
			'mobile_extra_default' => 1,
			'frontend_available'   => true,
			'condition' => array('layout' => 'carousel')
		));
		$this->add_responsive_control(
			'gap',
			array(
				'label' => esc_html__('Gap', 'ndxstudio-elementor-addon'),
				'type' => \Elementor\Controls_Manager::SLIDER,
				'default' => array(
					'size' => 20,
					'unit' => 'dpt',
				),
				'size_units' => array('dpt'),
				'range' => array(
					'dpt' => array(
						'min' => 0,
						'step' => 1,
						'max' => 100
					)
				),
				'frontend_available' => true,
				'condition' => array('layout' => 'carousel')
			)
		);
		$this->add_control('carousel_loopmode', array(
			'label'        => esc_html__('Enable Loop Mode', 'quizora-pro'),
			'type'         => Controls_Manager::SWITCHER,
			'description'  => esc_html__('If you wish, you can enable continuous loop mode for your carousel.', 'quizora-pro'),
			'label_on'     => esc_html__('yes', 'quizora-pro'),
			'label_off'    => esc_html__('no', 'quizora-pro'),
			'default'      => '',
			'return_value' => 'true',
			'condition' => array('layout' => 'carousel'),
		));
		$this->add_control('carousel_bulletpagination', array(
			'label'        => esc_html__('Enable Bullet Pagination', 'quizora-pro'),
			'type'         => Controls_Manager::SWITCHER,
			'description'  => esc_html__('To enable bullet pagination.', 'quizora-pro'),
			'label_on'     => esc_html__('yes', 'quizora-pro'),
			'label_off'    => esc_html__('no', 'quizora-pro'),
			'default'      => '',
			'return_value' => 'true',
			'condition' => array('layout' => 'carousel'),
		));



			$this->add_control( 'image_type', array(
				'label'       => esc_html__( 'Image Type', 'quizora-pro' ),
				'type'        => Controls_Manager::SELECT,
				'description' => esc_html__( 'Choose image type that you like yo use.', 'quizora-pro' ),
				'options'     => array(
					'type1' => esc_html__('Default', 'quizora-pro'),
					'type2' => esc_html__('Image', 'quizora-pro'),
					'type3' => esc_html__('Icon', 'quizora-pro'),
				),
				'default'     => 'type1',
			) );
 

			$this->add_control( 'include', array(
				'label'   => esc_html__( 'Include', 'quizora-pro' ),
				'type'    => Controls_Manager::TEXT,
				'description' => esc_html__( 'Category ids separated by comma.', 'quizora-pro' ),
				'default' => ''
			) );

		 

			$this->add_control( 'show_starting_price', array(
				'label'       => esc_html__( 'Show Starting Price', 'quizora-pro' ),
				'type'        => Controls_Manager::SELECT,
				'description' => esc_html__( 'Choose true if you like to show starting price.', 'quizora-pro' ),
				'options'     => array(
					'false' => esc_html__('False', 'quizora-pro'),
					'true'  => esc_html__('True', 'quizora-pro'),
				),
				'condition'   => array( 'type' => 'type1' ),
				'default'     => 'false',
	        ) );

			$this->add_control( 'show_button', array(
				'label'       => esc_html__( 'Show Button', 'quizora-pro' ),
				'type'        => Controls_Manager::SELECT,
				'description' => esc_html__( 'Choose true if you like to show button.', 'quizora-pro' ),
				'options'     => array(
					'false' => esc_html__('False', 'quizora-pro'),
					'true'  => esc_html__('True', 'quizora-pro'),
				),
				'default'     => 'false',
	        ) );

			$this->add_control( 'class', array(
				'label'   => esc_html__( 'Class', 'quizora-pro' ),
				'type'    => Controls_Manager::TEXT,
				'description' => esc_html__( 'If you wish you can add additional class name here.', 'quizora-pro' ),
				'default' => ''
			) );

		$this->end_controls_section();
	}
	public function get_thumb_carousel_attributes($settings)
	{

		extract($settings);

		$slides_to_show = $slides_to_show_opts;
		$slides_to_scroll = $slides_to_show;
		$carousel_settings = array(
			'slides_to_scroll'      	=> $slides_to_scroll,
			'slides_to_show' 			=> $slides_to_show,
			'loop'						=> $carousel_loopmode,
			'arrows'					=> $carousel_arrowpagination,
			'bulletpagination'			=> $carousel_bulletpagination,
			'gap' 						=> isset($gap['size']) ? $gap['size'] : 20
		);

		$active_breakpoints = \Elementor\Plugin::$instance->breakpoints->get_active_breakpoints();
		$breakpoint_keys = array_keys($active_breakpoints);

		$space_between_gaps = array('desktop' => isset($gap['size']) ? $gap['size'] : 20);

		$swiper_breakpoints = array();
		$swiper_breakpoints[] = array(
			'breakpoint' => 319
		);
		$swiper_breakpoints_slides = array();

		foreach ($breakpoint_keys as $breakpoint) {

			$breakpoint_show_str = 'slides_to_show_opts_' . $breakpoint;
			$breakpoint_toshow = $$breakpoint_show_str;
			if ($breakpoint_toshow == '') {
				if ($breakpoint == 'mobile') {
					$breakpoint_toshow = 1;
				} else if ($breakpoint == 'mobile_extra') {
					$breakpoint_toshow = 1;
				} else if ($breakpoint == 'tablet') {
					$breakpoint_toshow = 2;
				} else if ($breakpoint == 'tablet_extra') {
					$breakpoint_toshow = 2;
				} else if ($breakpoint == 'laptop') {
					$breakpoint_toshow = 4;
				} else if ($breakpoint == 'widescreen') {
					$breakpoint_toshow = 4;
				} else {
					$breakpoint_toshow = 4;
				}
			}
			$breakpoint_toscroll = $breakpoint_toshow;

			$breakpoint_gap_str = 'gap_' . $breakpoint;
			$breakpoint_gap = $$breakpoint_gap_str;
			$breakpoint_gap = ($breakpoint_gap['size'] != '') ? $breakpoint_gap['size'] : $gap['size'];

			$space_between_gaps[$breakpoint] = $breakpoint_gap;


			array_push(
				$swiper_breakpoints,
				array(
					'breakpoint' => $active_breakpoints[$breakpoint]->get_value() + 1
				)
			);
			array_push(
				$swiper_breakpoints_slides,
				array(
					'toshow' => (int)$breakpoint_toshow,
					'toscroll' => (int)$breakpoint_toscroll
				)
			);
		}

		array_push(
			$swiper_breakpoints_slides,
			array(
				'toshow' => (int)$slides_to_show,
				'toscroll' => (int)$slides_to_scroll
			)
		);

		$responsive_breakpoints = array();
		if (is_array($swiper_breakpoints) && !empty($swiper_breakpoints)) {
			foreach ($swiper_breakpoints as $key => $swiper_breakpoint) {
				$responsive_breakpoints[] = array_merge($swiper_breakpoint, $swiper_breakpoints_slides[$key]);
			}
		}

		$carousel_settings['responsive'] = $responsive_breakpoints;
		$carousel_settings['space_between_gaps'] = $space_between_gaps;
		return wp_json_encode($carousel_settings);
	}
	

	protected function render() {

		$settings = $this->get_settings();
		$output = '';
		$settings_attr = $this->get_thumb_carousel_attributes($settings);

			if ($settings['layout'] == 'column') {
				if ($settings['columns'] == 1) {
						$column_class = 'column ndxstudio-one-column';
					} else if ($settings['columns'] == 2) {
						$column_class = 'column ndxstudio-one-half';
					} else {
						$column_class = 'column ndxstudio-one-third';
				 } 
			} else {
				$column_class = 'swiper-slide';
			}

			$cat_args = array (
				'taxonomy'   => 'product_cat',
				'hide_empty' => 1
			);
			if($settings['include'] != '') {
				$cat_args['include'] = $settings['include'];
			}
			$categories = get_categories($cat_args);

			if( is_array($categories) && !empty($categories) ) {
				if ($settings['layout'] == 'carousel') {
				// Swiper container
				$widget_id = 'ndxstudio-taxonomy-swiper-' . $this->get_id();
				$output .= '<div class="ndxstudio-taxonomy-swiper ' . $widget_id .' swiper-container" data-widget_id="' . esc_attr( $widget_id ) . '" ';
				$output .= 'data-settings="' . esc_attr($settings_attr) . '"';
				$output .= '>';
				$output .= '<div class="swiper-wrapper">';
			}

				$i = 1;
				foreach( $categories as $category ) {

					if($i == 1) { $first_class = 'first';  } else { $first_class = ''; }
					if($i == $settings['columns']) { $i = 1; } else { $i = $i + 1; }

					$term_id = $category->term_id;
					$thumbnail_id = get_term_meta($term_id, 'thumbnail_id', true);
					$image_url = wp_get_attachment_image_src($thumbnail_id, 'full');
					$cat_image = $image_url ? $image_url[0] : false;

					$color_html = '';
					$quizora_shop_cat_color = get_term_meta($term_id, 'quizora_shop_cat_color', true);
					if($quizora_shop_cat_color != '') {
						$color_html .= '<div class="ndxstudio-shop-category-listing-color" style="background-color:'.$quizora_shop_cat_color.';"></div>';
					}
  
						$output .= '<div class="ndxstudio-shop-category-listing-item '.$column_class.' '.$first_class.' '.$settings['type'].' '.$settings['class'].'">';
							$output .= '<div class="ndxstudio-shop-category-listing-inner">';
								if($cat_image){
									 if($settings['image_type'] == 'type2') {
										$second_image_url = '';
										$output .= '<div class="ndxstudio-shop-category-listing-image">';
										$second_image_id = get_term_meta($category->term_id, 'category_second_image_id', true);
										if ($second_image_id) {
											$second_image_url = wp_get_attachment_url($second_image_id);
										}
											$output .= '<a href="'.get_term_link($category->term_id).'"><img src="'.esc_url($second_image_url).'" alt="'.esc_html__('Category Image', 'quizora-pro').'" title="'.esc_html__('Category Image', 'quizora-pro').'" /></a>';
											$output .= $color_html;
											if($settings['show_button'] == 'true') {
												$output .= '<a href="'.get_term_link($category->term_id).'" class="ndxstudio-shop-cat-button button">'.esc_html__('View Details', 'quizora-pro').'</a>';
											}
										$output .= '</div>';
										
								    } else if($settings['image_type'] == 'type3') {
										$icon_url = '';
										$output .= '<div class="ndxstudio-shop-category-listing-image">';
										$icon_id = get_term_meta($category->term_id, 'category_icon_id', true);
										if ($icon_id) {
											$icon_url = wp_get_attachment_url($icon_id);

											$file_ext = pathinfo($icon_url, PATHINFO_EXTENSION);

											if ($file_ext === 'svg') { 
												$svg_content = file_get_contents(get_attached_file($icon_id));
												if ($svg_content) {
													$output .= '<a href="' . get_term_link($category->term_id) . '">' . $svg_content . '</a>';
												}
											} else { 
												$output .= '<a href="' . get_term_link($category->term_id) . '"><img src="' . esc_url($icon_url) . '" alt="' . esc_html__('Category Image', 'quizora-pro') . '" title="' . esc_html__('Category Image', 'quizora-pro') . '" /></a>';
											}
											 
										}
										
											$output .= $color_html;
										$output .= '</div>';
								    } else {
										$output .= '<div class="ndxstudio-shop-category-listing-image">';
										$output .= '<a href="'.get_term_link($category->term_id).'"><img src="'.esc_url($cat_image).'" alt="'.esc_html__('Category Image', 'quizora-pro').'" title="'.esc_html__('Category Image', 'quizora-pro').'" /></a>';
										$output .= $color_html;
										if($settings['show_button'] == 'true') {
										$output .= '<a href="'.get_term_link($category->term_id).'" class="ndxstudio-shop-cat-button button">'.esc_html__('View Details', 'quizora-pro').'</a>';
										}
										$output .= '</div>';
										
									}
									


								}
								$output .= '<div class="ndxstudio-shop-category-meta-data">';
									$output .= '<h3><a href="'.get_term_link($category->term_id).'">'.esc_html($category->cat_name).'</a></h3>';
									if($settings['show_starting_price'] == 'true') {

										$product_args = array (
											'posts_per_page' => -1,
											'post_type'      => 'product',
											'meta_query'     => array (),
											'tax_query'      => array (),
											'post_status'    => 'publish'
										);

										$product_args['tax_query'][] = array (
											'taxonomy' => 'product_cat',
											'field' => 'id',
											'terms' => $category,
											'operator' => 'IN'
										);

										$product_args['orderby']  = 'meta_value_num';
										$product_args['order']    = 'ASC';
										$product_args['meta_key'] = '_sale_price';
										$product_args['fields']   = 'ids';

										$product_ids = get_posts($product_args);
										$cat_product_id = $product_ids[0];

										$wc_product_object = wc_get_product( $cat_product_id );
										if($wc_product_object) {
											$woo_price_html = $wc_product_object->get_price_html();

											if($woo_price_html != '') {
												$output .= '<div class="ndxstudio-shop-category-starting-price-html">'.sprintf(esc_html__('Starts from %1$s', 'quizora-pro'), $woo_price_html).'</div>';
											}
										}

									}
									
								$output .= '</div>';
							$output .= '</div>';
						$output .= '</div>';

					 
					$i = ($i == $settings['columns']) ? 1 : $i + 1;

				}
				if ($settings['layout'] == 'carousel') {
				$output .= '</div>'; 

				// Add pagination if enabled
				$output .= '<div class="ndxstudio-taxonomy-pagination-wrapper">';
					if ($settings['carousel_arrowpagination'] == 'true') {
						$output .= '<div class="ndxstudio-taxonomy-swiper-button-next"></div>';
						$output .= '<div class="ndxstudio-taxonomy-swiper-button-prev"></div>';
					}
					if ($settings['carousel_bulletpagination'] == 'true') {
						$output .= '<div class="swiper-pagination"></div>';
					}

					if ($settings['progress_bar'] == 'true') {
						$output .= '<div class="swiper-pagination swiper-pagination-progressbar"></div>';
						
					}
				$output .= '</div>';

				$output .= '</div>';  
			}

			}

		echo quizora_html_output($output);

	}

}