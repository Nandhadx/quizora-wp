<?php

namespace DTElementor\Widgets;
use Elementor\Widget_Base;
use Elementor\Controls_Manager;

class NDXSTUDIOPortfolioDfListingsListing extends Widget_Base {

	public function get_categories() {
		return [ 'ndxstudio-default-widgets' ];
	}

	public function get_name() {
		return 'ndxstudio-widget-df-listings-listing';
	}

	public function get_title() {
		$listing_plural_label = apply_filters( 'listing_label', 'plural' );
		return sprintf( esc_html__('%1$s Listing','ndxstudio-portfolio'), $listing_plural_label );
	}

	public function get_style_depends() {
		return array ( 'portfolio-swiper', 'ndxstudio-modules-listing', 'ndxstudio-modules-default', 'magnific-popup', 'ndxstudio-listing' );
	}

	public function get_script_depends() {
		return array ( 'portfolio-jquery-swiper', 'ndxstudio-frontend', 'jquery-cookies', 'jquery-magnific-popup' );
	}

	public function ndxstudio_dynamic_register_controls() {
	}

	protected function register_controls() {

		$listing_singular_label      = apply_filters( 'listing_label', 'singular' );
		$amenity_singular_label      = apply_filters( 'amenity_label', 'singular' );
		$amenity_plural_label        = apply_filters( 'amenity_label', 'plural' );

		$this->start_controls_section( 'listings_listing_default_section', array(
			'label' => esc_html__( 'General','ndxstudio-portfolio'),
		) );

			$this->add_control( 'type', array(
				'label'       => esc_html__( 'Type','ndxstudio-portfolio'),
				'type'        => Controls_Manager::SELECT,
				'options'     => array(
					'type1'  => esc_html__('Type 1','ndxstudio-portfolio'),
					'type2'  => esc_html__('Type 2','ndxstudio-portfolio'),
					'type3'  => esc_html__('Type 3','ndxstudio-portfolio')
				),
				'description' => esc_html__('Choose type of layout you like to display.','ndxstudio-portfolio'),
				'default'      => 'type1',
			) );

			$this->add_control( 'show_image_popup', array(
				'label'   => esc_html__('Show Gallery in Image Popup','ndxstudio-portfolio'),
				'type'    => Controls_Manager::SELECT,
				'options'   => array(
					'no' 	=> esc_html__('No','ndxstudio-portfolio'),
					'yes'  	=> esc_html__('Yes','ndxstudio-portfolio'),
				),
				'condition' => array( 'type' => array( 'type1', 'type2' ) ),
				'default'   => 'no'
			) );

			$this->add_control( 'enable_view_details_btn', array(
					'label'        => esc_html__( 'Enable View Details Icon', 'ndxstudio-portfolio' ),
					'type'         => Controls_Manager::SWITCHER,
					'label_on'     => esc_html__( 'On', 'ndxstudio-portfolio' ),
					'label_off'    => esc_html__( 'Off', 'ndxstudio-portfolio' ),
					'return_value' => 'yes',
					'condition'    => array( 'type' => array( 'type1' ) )
			) );

			$this->add_control( 'post_per_page', array(
				'label'   => esc_html__( 'Post Per Page','ndxstudio-portfolio'),
				'type'    => Controls_Manager::TEXT,
				'description' => esc_html__( 'Number of posts to show per page. Rest of the posts will be displayed in pagination.','ndxstudio-portfolio'),
				'default' => 4
			) );

			$this->add_control( 'columns', array(
				'label'       => esc_html__( 'Columns','ndxstudio-portfolio'),
				'type'        => Controls_Manager::SELECT,
				'options'     => array(
					1  => esc_html__('I Column','ndxstudio-portfolio'),
					2  => esc_html__('II Columns','ndxstudio-portfolio'),
					3  => esc_html__('III Columns','ndxstudio-portfolio'),
					4  => esc_html__('IV Columns','ndxstudio-portfolio')
				),
				'description' => esc_html__( 'Number of columns you like to display your items.','ndxstudio-portfolio'),
				'condition'   => array( 'type' => array( 'type1', 'type2', 'type3') ),
				'default'      => 1,
			) );

			$this->add_control( 'apply_isotope', array(
				'label'       => esc_html__( 'Apply Isotope','ndxstudio-portfolio'),
				'type'        => Controls_Manager::SELECT,
				'options'     => array(
					'false' => esc_html__('False','ndxstudio-portfolio'),
					'true'  => esc_html__('True','ndxstudio-portfolio'),
				),
				'description' => esc_html__('Choose true if you like to apply isotope for your items.  Isotope won\'t work along with Carousel.','ndxstudio-portfolio'),
				'default'      => 'true'
			) );

			$this->add_control( 'isotope_filter', array(
				'label'       => esc_html__( 'Isotope Filter','ndxstudio-portfolio'),
				'type'        => Controls_Manager::SELECT,
				'options'     => array(
					''             => esc_html__( 'None','ndxstudio-portfolio'),
					'category'     => esc_html__( 'Category','ndxstudio-portfolio')
				),
				'condition'   => array( 'apply_isotope' => 'true' ),
				'description' => esc_html__('Choose isotope filter you like to use.','ndxstudio-portfolio'),
				'default'      => ''
			) );

            $this->add_control( 'show_isotope_filter_count', array(
				'label'       => esc_html__( 'Show Isotope Filter Count','ndxstudio-portfolio'),
				'type'        => Controls_Manager::SELECT,
				'options'     => array(
					'false' => esc_html__('False','ndxstudio-portfolio'),
					'true'  => esc_html__('True','ndxstudio-portfolio'),
				),
				'condition'   => array(
                    'apply_isotope' => 'true',
                    'isotope_filter' => 'category'
                ),
				'description' => esc_html__('Choose "True", if you like to show total items count for all categories along with filters.','ndxstudio-portfolio'),
				'default'      => 'false'
			) );

			$this->add_control( 'apply_child_of', array(
				'label'       => esc_html__( 'Apply Child Of','ndxstudio-portfolio'),
				'type'        => Controls_Manager::SELECT,
				'options'     => array(
					'false' => esc_html__('False','ndxstudio-portfolio'),
					'true'  => esc_html__('True','ndxstudio-portfolio'),
				),
				'condition'   => array( 'apply_isotope' => 'true' ),
				'description' => esc_html__('If you wish to apply child of specified categories in filters, choose "True". If no categories specified in "Filter Options" this option won\'t work.','ndxstudio-portfolio'),
				'default'      => 'false'
			) );

			$this->add_control( 'featured_items', array(
				'label'       => esc_html__( 'Featured Items','ndxstudio-portfolio'),
				'type'        => Controls_Manager::SELECT,
				'options'     => array(
					'false' => esc_html__('False','ndxstudio-portfolio'),
					'true'  => esc_html__('True','ndxstudio-portfolio'),
				),
				'description' => esc_html__('Choose true if you like to display featured items.','ndxstudio-portfolio'),
				'default'      => 'false'
			) );

			$this->add_control( 'excerpt_length', array(
				'label'   => esc_html__( 'Excerpt Length','ndxstudio-portfolio'),
				'type'    => Controls_Manager::TEXT,
				'description' => esc_html__( 'Provide excerpt length here.','ndxstudio-portfolio'),
				'condition'   => array( 'type' => array ( 'type2' ) ),
				'default' => 20
			) );

			$this->add_control( 'features_image_or_icon', array(
				'label'       => esc_html__( 'Features Image or Icon','ndxstudio-portfolio'),
				'type'        => Controls_Manager::SELECT,
				'options'     => array(
					''      => esc_html__('None','ndxstudio-portfolio'),
					'image' => esc_html__('Image','ndxstudio-portfolio'),
					'icon'  => esc_html__('Icon','ndxstudio-portfolio')
				),
				'description' => esc_html__('Choose any of the option available to display features.','ndxstudio-portfolio'),
				'condition'   => array( 'type' => array ( 'type1', 'type2', 'type3') ),
				'default'      => '',
			) );

			$this->add_control( 'features_include', array(
				'label'       => esc_html__( 'Features Include','ndxstudio-portfolio'),
				'type'        => Controls_Manager::TEXT,
				'description' => esc_html__('Give features id separated by comma. Only 4 maximum number of features allowed.','ndxstudio-portfolio'),
				'condition'   => array( 'type' => array ( 'type1', 'type2', 'type3') ),
				'default'      => '',
			) );

			$this->add_control( 'no_of_cat_to_display', array(
				'label'       => esc_html__( 'No. Of Categories to Display','ndxstudio-portfolio'),
				'type'        => Controls_Manager::SELECT,
				'options'     => array(
					0  => 0,
					1  => 1,
					2  => 2,
					3  => 3,
					4  => 4
				),
				'description' => esc_html__( 'Number of categories you like to display on your items.','ndxstudio-portfolio'),
				'default'      => 2,
			) );

			$this->add_control( 'apply_equal_height', array(
				'label'       => esc_html__( 'Apply Equal Height','ndxstudio-portfolio'),
				'type'        => Controls_Manager::SELECT,
				'options'     => array(
					'false' => esc_html__('False','ndxstudio-portfolio'),
					'true'  => esc_html__('True','ndxstudio-portfolio'),
				),
				'condition'   => array( 'apply_isotope' => 'false' ),
				'description' => esc_html__('Apply equal height for you items.','ndxstudio-portfolio'),
				'default'      => 'false'
			) );

			$this->add_control( 'apply_custom_height', array(
				'label'       => esc_html__( 'Apply Custom Height','ndxstudio-portfolio'),
				'type'        => Controls_Manager::SELECT,
				'options'     => array(
					'false' => esc_html__('False','ndxstudio-portfolio'),
					'true'  => esc_html__('True','ndxstudio-portfolio'),
				),
				'description' => esc_html__('Apply custom height for your entire section.','ndxstudio-portfolio'),
				'default'      => 'false'
			) );

			$this->add_responsive_control( 'height', array(
                'label' => esc_html__( 'Height','ndxstudio-portfolio'),
                'type' => Controls_Manager::TEXT,
				'description' => esc_html__( 'Provide height for your section in "px" here.','ndxstudio-portfolio'),
				'condition'   => array( 'apply_custom_height' => 'true' ),
                'devices' => array( 'desktop', 'tablet', 'mobile' ),
                'selectors' => array(
					'{{WRAPPER}} .ndxstudio-listing-output-data-container' => 'height: {{SIZE}}px;',
				),
			) );

            $this->add_control( 'pagination_type', array(
				'label'       => esc_html__( 'Pagination Type','ndxstudio-portfolio'),
				'type'        => Controls_Manager::SELECT,
				'options'     => array(
					''        => esc_html__('None','ndxstudio-portfolio'),
					'numbered' => esc_html__('Numbered','ndxstudio-portfolio'),
					'loadmore' => esc_html__('Load More','ndxstudio-portfolio'),
					'infinity' => esc_html__('Infinity','ndxstudio-portfolio')
				),
				'default'      => '',
			) );

			$this->add_control( 'class', array(
				'label'   => esc_html__( 'Class','ndxstudio-portfolio'),
				'type'    => Controls_Manager::TEXT,
				'description' => esc_html__( 'If you wish you can add additional class name here.','ndxstudio-portfolio'),
				'default' => ''
			) );

		$this->end_controls_section();

		$this->ndxstudio_dynamic_register_controls();

		$this->start_controls_section( 'listings_listing_filter_section', array(
			'label' => esc_html__( 'Filter Options','ndxstudio-portfolio'),
		) );

			$this->add_control( 'list_item_ids', array(
				'label'   => sprintf( esc_html__('%1$s Item Ids','ndxstudio-portfolio'), $listing_singular_label ),
				'type'    => Controls_Manager::TEXT,
				'description' => sprintf( esc_html__( 'Enter %1$s item ids separated by commas.','ndxstudio-portfolio'), $listing_singular_label ),
				'default' => ''
			) );

			$this->add_control( 'category_ids', array(
				'label'   => sprintf( esc_html__('%1$s Category Ids','ndxstudio-portfolio'), $listing_singular_label ),
				'type'    => Controls_Manager::TEXT,
				'description' => sprintf( esc_html__( 'Enter %1$s category ids separated by commas.','ndxstudio-portfolio'), $listing_singular_label ),
				'default' => ''
			) );

			$this->add_control( 'tag_ids', array(
				'label'   => sprintf( esc_html__('%1$s %2$s','ndxstudio-portfolio'), $listing_singular_label, $amenity_plural_label ),
				'type'    => Controls_Manager::TEXT,
				'description' => sprintf( esc_html__('Enter %1$s ids separated by commas','ndxstudio-portfolio'), $amenity_plural_label ),
				'default' => ''
			) );

		$this->end_controls_section();

		$this->start_controls_section( 'listings_listing_masonary_section', array(
			'label' => esc_html__( 'Masonary Options','ndxstudio-portfolio'),
		) );

			$this->add_control( 'masonary_one_items', array(
				'label'   => esc_html__('One Column Items','ndxstudio-portfolio'),
				'type'    => Controls_Manager::TEXT,
				'description' => sprintf( esc_html__( 'Enter %1$s item positions separated by commas.','ndxstudio-portfolio'), $listing_singular_label ),
				'default' => ''
			) );

			$this->add_control( 'masonary_one_half_items', array(
				'label'   => esc_html__('One Half Column Items','ndxstudio-portfolio'),
				'type'    => Controls_Manager::TEXT,
				'description' => sprintf( esc_html__( 'Enter %1$s item positions separated by commas.','ndxstudio-portfolio'), $listing_singular_label ),
				'default' => ''
			) );

			$this->add_control( 'masonary_one_third_items', array(
				'label'   => esc_html__('One Third Column Items','ndxstudio-portfolio'),
				'type'    => Controls_Manager::TEXT,
				'description' => sprintf( esc_html__( 'Enter %1$s item positions separated by commas.','ndxstudio-portfolio'), $listing_singular_label ),
				'default' => ''
			) );

			$this->add_control( 'masonary_two_third_items', array(
				'label'   => esc_html__('Two Third Column Items','ndxstudio-portfolio'),
				'type'    => Controls_Manager::TEXT,
				'description' => sprintf( esc_html__( 'Enter %1$s item positions separated by commas.','ndxstudio-portfolio'), $listing_singular_label ),
				'default' => ''
			) );

			$this->add_control( 'masonary_one_fourth_items', array(
				'label'   => esc_html__('One Fourth Column Items','ndxstudio-portfolio'),
				'type'    => Controls_Manager::TEXT,
				'description' => sprintf( esc_html__( 'Enter %1$s item positions separated by commas.','ndxstudio-portfolio'), $listing_singular_label ),
				'default' => ''
			) );

			$this->add_control( 'masonary_three_fourth_items', array(
				'label'   => esc_html__('Three Fourth Column Items','ndxstudio-portfolio'),
				'type'    => Controls_Manager::TEXT,
				'description' => sprintf( esc_html__( 'Enter %1$s item positions separated by commas.','ndxstudio-portfolio'), $listing_singular_label ),
				'default' => ''
			) );

		$this->end_controls_section();


		$this->start_controls_section( 'listings_listing_carousel_section', array(
			'label' => esc_html__( 'Carousel Options','ndxstudio-portfolio'),
		) );

			$this->add_control( 'enable_carousel', array(
				'label'       => esc_html__( 'Enable Carousel','ndxstudio-portfolio'),
				'type'        => Controls_Manager::SELECT,
				'options'     => array(
					'false' => esc_html__('False','ndxstudio-portfolio'),
					'true'  => esc_html__('True','ndxstudio-portfolio'),
				),
				'description' => esc_html__( 'If you wish you can enable carousel for your item listings. Carousel won\'t work along with "Isotope" & "Equal Height" option.','ndxstudio-portfolio'),
				'condition'   => array( 'apply_isotope' => 'false' ),
				'default'      => 'false'
			) );

			$this->add_control( 'carousel_effect', array(
				'label'       => esc_html__( 'Effect','ndxstudio-portfolio'),
				'type'        => Controls_Manager::SELECT,
				'options'     => array(
					'' => esc_html__('Default','ndxstudio-portfolio'),
					'fade'  => esc_html__('Fade','ndxstudio-portfolio'),
				),
				'description' => esc_html__( 'Choose effect for your carousel. Slides Per View has to be 1 for Fade effect.','ndxstudio-portfolio'),
				'condition'   => array( 'enable_carousel' => 'true' ),
				'default'      => ''
			) );

			$this->add_control( 'carousel_autoplay', array(
				'label'   => esc_html__( 'Auto Play','ndxstudio-portfolio'),
				'type'    => Controls_Manager::TEXT,
				'description' => esc_html__( 'Delay between transitions ( in ms ). Leave empty if you don\'t want to auto play.','ndxstudio-portfolio'),
				'condition'   => array( 'enable_carousel' => 'true' ),
				'default' => ''
			) );

			$this->add_responsive_control( 'carousel_slidesperview', array(
				'label'       => esc_html__( 'Slides Per View','ndxstudio-portfolio'),
				'type'        => Controls_Manager::SELECT,
				'options'     => array(
					1 => 1,
					2 => 2,
					3 => 3,
					4 => 4,
				),
				'desktop_default'      => 4,
				'laptop_default'       => 4,
				'tablet_default'       => 2,
				'tablet_extra_default' => 2,
				'mobile_default'       => 1,
				'mobile_extra_default' => 1,
				'frontend_available'   => true,
				'condition'   => array( 'enable_carousel' => 'true' ),
				'default'      => 2
			) );

			$this->add_control( 'carousel_loopmode', array(
				'label'       => esc_html__( 'Enable Loop Mode','ndxstudio-portfolio'),
				'type'        => Controls_Manager::SELECT,
				'options'     => array(
					'false' => esc_html__('False','ndxstudio-portfolio'),
					'true'  => esc_html__('True','ndxstudio-portfolio'),
				),
				'description' => esc_html__( 'If you wish you can enable continous loop mode for your carousel.','ndxstudio-portfolio'),
				'condition'   => array( 'enable_carousel' => 'true' ),
				'default'      => 'false'
			) );

			$this->add_control( 'carousel_mousewheelcontrol', array(
				'label'       => esc_html__( 'Enable Mousewheel Control','ndxstudio-portfolio'),
				'type'        => Controls_Manager::SELECT,
				'options'     => array(
					'false' => esc_html__('False','ndxstudio-portfolio'),
					'true'  => esc_html__('True','ndxstudio-portfolio'),
				),
				'description' => esc_html__( 'If you wish you can enable mouse wheel control for your carousel.','ndxstudio-portfolio'),
				'condition'   => array( 'enable_carousel' => 'true' ),
				'default'      => 'false'
			) );

			$this->add_control( 'carousel_bulletpagination', array(
				'label'       => esc_html__('Enable Bullet Pagination','ndxstudio-portfolio'),
				'type'        => Controls_Manager::SELECT,
				'options'     => array(
					'false' => esc_html__('False','ndxstudio-portfolio'),
					'true'  => esc_html__('True','ndxstudio-portfolio'),
				),
				'description' => esc_html__( 'To enable bullet pagination.','ndxstudio-portfolio'),
				'condition'   => array( 'enable_carousel' => 'true' ),
				'default'      => 'false'
			) );

			$this->add_control( 'carousel_arrowpagination', array(
				'label'       => esc_html__( 'Enable Arrow Pagination','ndxstudio-portfolio'),
				'type'        => Controls_Manager::SELECT,
				'options'     => array(
					'false' => esc_html__('False','ndxstudio-portfolio'),
					'true'  => esc_html__('True','ndxstudio-portfolio'),
				),
				'description' => esc_html__( 'To enable arrow pagination.','ndxstudio-portfolio'),
				'condition'   => array( 'enable_carousel' => 'true' ),
				'default'      => 'false'
			) );

			$this->add_control( 'carousel_spacebetween', array(
				'label'   => esc_html__( 'Space Between Sliders','ndxstudio-portfolio'),
				'type'    => Controls_Manager::TEXT,
				'description' => esc_html__( 'Space between sliders can be given here.','ndxstudio-portfolio'),
				'condition'   => array( 'enable_carousel' => 'true' ),
				'default' => 30
			) );

		$this->end_controls_section();

	}

	public function get_listing_carousel_attributes($settings) {

		extract($settings);

		$slides_to_show = $settings['carousel_slidesperview'];
		$slides_to_scroll = 1;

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
						$breakpoint_toshow = 1;
					} else if($breakpoint == 'mobile_extra') {
						$breakpoint_toshow = 1;
					} else if($breakpoint == 'tablet') {
						$breakpoint_toshow = 2;
					} else if($breakpoint == 'tablet_extra') {
						$breakpoint_toshow = 2;
					} else if($breakpoint == 'laptop') {
						$breakpoint_toshow = 4;
					} else if($breakpoint == 'widescreen') {
						$breakpoint_toshow = 4;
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

			// $carousel_settings_value = wp_json_encode($carousel_settings);
			return wp_json_encode($carousel_settings);

	}

	protected function render() {

		$settings = $this->get_settings();
		$settings['module_id'] = $this->get_id();
		$settings_attr = $this->get_listing_carousel_attributes($settings);
		$attributes = ndxstudioportfolio_elementor_instance()->ndxstudio_parse_shortcode_attrs( $settings,$settings_attr );
		echo do_shortcode('[ndxstudio_listings_listing '.$attributes.' /]');
	}

}