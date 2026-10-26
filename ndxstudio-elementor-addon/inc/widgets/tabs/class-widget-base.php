<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

class Ndxstudio_Widget_Base_Tabs {

	private static $_instance = null;

	private $cc_repeater_contents;
	private $cc_style;

	public static function instance() {
		if ( is_null( self::$_instance ) ) {
			self::$_instance = new self();
		}

		return self::$_instance;
	}

	function __construct() {

		// Options
			$options_group = array( 'default', 'template' );
			$options['default'] = array(
				'icon'           => esc_html__( 'Icon', 'ndxstudio-elementor-addon'),
				'image'           => esc_html__( 'Image', 'ndxstudio-elementor-addon'),
				'title'          => esc_html__( 'Title', 'ndxstudio-elementor-addon'),
				'description'    => esc_html__( 'Description', 'ndxstudio-elementor-addon')
			);
			$options['template'] = array(
				'icon'           => esc_html__( 'Icon', 'ndxstudio-elementor-addon'),
				'image'           => esc_html__( 'Image', 'ndxstudio-elementor-addon'),
				'title'          => esc_html__( 'Title', 'ndxstudio-elementor-addon')
			);

		// Module defaults
			$option_defaults = array(
				array(
					'item_type' => 'default',
					'media_icon' => array (
						'value' => 'fas fa-star',
						'library' => 'fa-solid'
					),
					'media_icon_style' => 'default',
					'media_icon_shape' => 'circle',
					'item_title' => esc_html__( 'Ut accumsan mass', 'ndxstudio-elementor-addon' ),
					'item_description' => esc_html__( 'Donec sed lectus mi. Vestibulum et augue ultricies, tempus augue non, consectetur est. In arcu justo, pulvinar sit amet turpis id, tincidunt fermentum eros. Nam porttitor massa ac leo porta congue nec at leo. Maecenas rutrum, neque bibendum vestibulum imperdiet, ex tellus molestie ante, at semper justo neque vel nisi. In tellus felis, suscipit pellentesque imperdiet sit amet, posuere nec sem. Sed at fringilla justo. Fusce dictum condimentum turpis vitae interdum.', 'ndxstudio-elementor-addon' )
				),
				array(
					'item_type' => 'default',
					'media_icon' => array (
						'value' => 'fas fa-star',
						'library' => 'fa-solid'
					),
					'media_icon_style' => 'default',
					'media_icon_shape' => 'circle',
					'item_title' => esc_html__( 'Pellentesque ornare', 'ndxstudio-elementor-addon' ),
					'item_sub_title' => esc_html__( 'Tesque ornare', 'ndxstudio-elementor-addon' ),
					'item_description' => esc_html__( 'Vestibulum et augue ultricies, tempus augue non, consectetur est. In arcu justo, pulvinar sit amet turpis id, tincidunt fermentum eros. Nam porttitor massa ac leo porta congue nec at leo. Maecenas rutrum, neque bibendum vestibulum imperdiet, ex tellus molestie ante, at semper justo neque vel nisi. In tellus felis, suscipit pellentesque imperdiet sit amet, posuere nec sem. Sed at fringilla justo. Fusce dictum condimentum turpis vitae interdum.', 'ndxstudio-elementor-addon' )
				)
			);

		// Module Details
			$module_details = array (
				'content_positions' => array ( 'group1', 'group1_element_group', 'group2', 'group2_element_group'),
				'group1_title'    => esc_html__( 'Image Group', 'ndxstudio-elementor-addon'),
				'group2_title'    => esc_html__( 'Content Group', 'ndxstudio-elementor-addon'),
				'group_cp_label'    => esc_html__( 'Content Positions', 'ndxstudio-elementor-addon'),
				'group_eg_cp_label' => esc_html__( 'Element Group - Content Positions', 'ndxstudio-elementor-addon'),
				'jsSlug'          => 'ndxstudioRepeaterTabsContent',
				'title'           => esc_html__( 'Tab Items', 'ndxstudio-elementor-addon' ),
				'description'     => ''
			);

		// Initialize depandant class
			$this->cc_repeater_contents = new Ndxstudio_Common_Controls_Repeater_Contents($options_group, $options, $option_defaults, $module_details);
			// $this->cc_repeater_contents = new Ndxstudio_Common_Controls_Repeater_Contents_Tabs($options_group,$options,$option_defaults,$module_details);
			$this->cc_style = new Ndxstudio_Common_Controls_Style();

	}

	public function name() {
		return 'ndxstudio-tabs';
	}

	public function title() {
		return esc_html__( 'Tabs', 'ndxstudio-elementor-addon' );
	}

	public function icon() {
		return 'ndxstudio-widget-icon';
	}

	public function init_styles() {
		return array_merge(
			$this->cc_repeater_contents->init_styles(),
			array (
				//'scrolltabs' =>  NDXSTUDIO_ELEMENTOR_ADDON_DIR_URL.'inc/widgets/tabs/assets/css/scrolltabs.css',
				$this->name() =>  NDXSTUDIO_ELEMENTOR_ADDON_DIR_URL.'inc/widgets/tabs/assets/css/style.css'
			)
		);
	}

	public function init_inline_styles() {
		return array ();
	}

	public function init_scripts() {
		return array (
			'jquery-ui-tabs' => '',
			'jquery.scrolltabs' =>  NDXSTUDIO_ELEMENTOR_ADDON_DIR_URL.'inc/widgets/tabs/assets/js/jquery.scrolltabs.min.js',
			$this->name() =>  NDXSTUDIO_ELEMENTOR_ADDON_DIR_URL.'inc/widgets/tabs/assets/js/script.js'
		);
	}

	public function create_elementor_controls($elementor_object) {

		$this->cc_repeater_contents->get_controls($elementor_object);

			$elementor_object->start_controls_section( 'ndxstudio_section_settings', array(
				'label' => esc_html__( 'Settings', 'ndxstudio-elementor-addon'),
			) );

			$elementor_object->add_control( 'layout', array(
				'label'   => esc_html__( 'Layout', 'ndxstudio-elementor-addon' ),
				'type'    => \Elementor\Controls_Manager::SELECT,
				'default' => 'horizontal',
				'options' => array(
					'horizontal' => esc_html__( 'Horizontal', 'ndxstudio-elementor-addon' ),
					'vertical' => esc_html__( 'Vertical', 'ndxstudio-elementor-addon' ),
				)
			) );

			$elementor_object->add_control( 'template', array(
				'label'   => esc_html__( 'Template', 'ndxstudio-elementor-addon' ),
				'type'    => \Elementor\Controls_Manager::SELECT,
				'default' => 'default',
				'options' => array(
					'default'  => esc_html__( 'Default', 'ndxstudio-elementor-addon' ),
					'classic' => esc_html__( 'Classic', 'ndxstudio-elementor-addon' ),
					'bordered' => esc_html__( 'Bordered', 'ndxstudio-elementor-addon' )
					// 'modern' => esc_html__( 'Modern', 'ndxstudio-elementor-addon' ),
					// 'minimal' => esc_html__( 'Minimal', 'ndxstudio-elementor-addon' )
				)
			) );

			$elementor_object->add_control(
				'icon_show',
				array(
					'label'              => esc_html__( 'Show Icon', 'ndxstudio-elementor-addon' ),
					'type'               => \Elementor\Controls_Manager::SWITCHER,
					'frontend_available' => true,
					'default'            => 'true',
					'return_value'       => 'true',
				)
			);

			$elementor_object->add_control( 'icon_style', array(
				'label'   => esc_html__( 'Icon Style', 'ndxstudio-elementor-addon' ),
				'type'    => \Elementor\Controls_Manager::SELECT,
				'default' => 'block',
				'options' => array(
					'block'  => esc_html__( 'Block', 'ndxstudio-elementor-addon' ),
					'inline' => esc_html__( 'Inline', 'ndxstudio-elementor-addon' ),
				),
				'condition' => array (
					'icon_show' => 'true'
				)
			) );

			$elementor_object->add_control(
				'enable_post_type_tab',
				[
					'label'        => esc_html__( 'Enable Post Type Tab', 'ndxstudio-elementor-addon' ),
					'type'         => \Elementor\Controls_Manager::SWITCHER,
					'label_on'     => esc_html__( 'Yes', 'ndxstudio-elementor-addon' ),
					'label_off'    => esc_html__( 'No', 'ndxstudio-elementor-addon' ),
					'return_value' => 'yes',
					'default'      => 'no',
				]
			);
			$elementor_object->add_control(
				'post_type',
				[
					'label'       => esc_html__( 'Post Type', 'ndxstudio-elementor-addon' ),
					'type'        => \Elementor\Controls_Manager::SELECT,
					'options'     => [
						'ndxstudio_services' => esc_html__( 'Services', 'ndxstudio-elementor-addon' ),
						'ndxstudio_careers'  => esc_html__( 'Careers', 'ndxstudio-elementor-addon' ),
						'ndxstudio_listings' => esc_html__( 'Listings', 'ndxstudio-elementor-addon' ),
					],
					'default'     => 'ndxstudio_services',
					'render_type' => 'template',
					'condition'   => [
						'enable_post_type_tab' => 'yes',
					],
				]
			);
			$elementor_object->add_control(
				'service_category_id',
				[
					'label'     => esc_html__( 'Select Service Category', 'ndxstudio-elementor-addon' ),
					'type'      => \Elementor\Controls_Manager::SELECT2,
					'options'   => $this->get_categories_by_post_type([ 'post_type' => 'ndxstudio_services' ]),
					'multiple'  => false,
					'condition' => [
						'post_type' => 'ndxstudio_services',
						'enable_post_type_tab' => 'yes',
					],
				]
			);
			$elementor_object->add_control(
				'career_category_id',
				[
					'label'     => esc_html__( 'Select Career Category', 'ndxstudio-elementor-addon' ),
					'type'      => \Elementor\Controls_Manager::SELECT2,
					'options'   => $this->get_categories_by_post_type([ 'post_type' => 'ndxstudio_careers' ]),
					'multiple'  => false,
					'condition' => [
						'post_type' => 'ndxstudio_careers',
						'enable_post_type_tab' => 'yes',
					],
				]
			);
			$elementor_object->add_control(
				'listing_category_id',
				[
					'label'     => esc_html__( 'Select Listing Category', 'ndxstudio-elementor-addon' ),
					'type'      => \Elementor\Controls_Manager::SELECT2,
					'options'   => $this->get_categories_by_post_type([ 'post_type' => 'ndxstudio_listings' ]),
					'multiple'  => false,
					'condition' => [
						'post_type' => 'ndxstudio_listings',
						'enable_post_type_tab' => 'yes',
					],
				]
			);
			$elementor_object->add_control(
				'excerpt_length',
				[
					'label'     => esc_html__( 'Excerpt Length', 'ndxstudio-elementor-addon' ),
					'type'      => \Elementor\Controls_Manager::NUMBER,
					'default'   => 15,
					'condition' => [
						'enable_post_type_tab' => 'yes',
					],
				]
			);
			$elementor_object->add_control(
				'right_elements',
				[
					'label'     => esc_html__( 'Right Side Elements', 'ndxstudio-elementor-addon' ),
					'type'      => \Elementor\Controls_Manager::SELECT2,
					'multiple'  => true,
					'options'   => [
						'image'    => esc_html__( 'Image',    'ndxstudio-elementor-addon' ),
						'title'    => esc_html__( 'Title',    'ndxstudio-elementor-addon' ),
						'content'  => esc_html__( 'Content',  'ndxstudio-elementor-addon' ),
						'features' => esc_html__( 'Features', 'ndxstudio-elementor-addon' ),
						'button'   => esc_html__( 'Button',   'ndxstudio-elementor-addon' ),
					],
					'default'   => [ 'title', 'content', 'features', 'button' ],
					'condition' => [
						'enable_post_type_tab' => 'yes',
					],
				]
			);
			$elementor_object->add_control(
				'left_elements',
				[
					'label'     => esc_html__( 'Left Side Elements', 'ndxstudio-elementor-addon' ),
					'type'      => \Elementor\Controls_Manager::SELECT2,
					'multiple'  => true,
					'options'   => [
						'image'    => esc_html__( 'Image',    'ndxstudio-elementor-addon' ),
						'title'    => esc_html__( 'Title',    'ndxstudio-elementor-addon' ),
						'content'  => esc_html__( 'Content',  'ndxstudio-elementor-addon' ),
						'features' => esc_html__( 'Features', 'ndxstudio-elementor-addon' ),
						'button'   => esc_html__( 'Button',   'ndxstudio-elementor-addon' ),
					],
					'default'   => [ 'image' ],
					'condition' => [
						'enable_post_type_tab' => 'yes',
					],
				]
			);
			$elementor_object->add_control(
				'button_text',
				[
					'label'     => esc_html__( 'Button Text', 'ndxstudio-elementor-addon' ),
					'type'      => \Elementor\Controls_Manager::TEXT,
					'default'   => esc_html__( 'Read More', 'ndxstudio-elementor-addon' ),
					'condition' => [
						'enable_post_type_tab' => 'yes',
					],
				]
			);
		$elementor_object->end_controls_section();

		// Tab Title / Icon
			$this->cc_style->get_style_controls($elementor_object, array (
				'slug' => 'tab_title_icon',
				'title' => esc_html__( 'Tab Title / Icon', 'ndxstudio-elementor-addon' ),
				'styles' => array (
					'alignment' => array (
						'field_type' => 'alignment',
						'selector' => array (
							'{{WRAPPER}} .ndxstudio-tabs-container .ndxstudio-tabs-list' => 'text-align: {{VALUE}}; justify-content: {{VALUE}};justify-self: {{VALUE}};',
						),
						'condition' => array ()
					),
					'margin' => array (
						'field_type' => 'margin',
						'selector' => array (
							'{{WRAPPER}} .ndxstudio-tabs-container .ndxstudio-tabs-list li .ui-tabs-anchor' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
						),
						'condition' => array ()
					),
					'padding' => array (
						'field_type' => 'padding',
						'selector' => array (
							'{{WRAPPER}} .ndxstudio-tabs-container .ndxstudio-tabs-list li .ui-tabs-anchor' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
						),
						'condition' => array ()
					),
					'typography' => array (
						'field_type' => 'typography',
						'selector' => '{{WRAPPER}} .ndxstudio-tabs-container .ndxstudio-tabs-list li .ui-tabs-anchor',
						'condition' => array ()
					),
					'tabs' => array (
						'field_type' => 'tabs',
						'tab_items' => array (
							'normal' => array (
								'title' => esc_html__( 'Normal', 'ndxstudio-elementor-addon' ),
								'styles' => array (
									'color' => array (
										'field_type' => 'color',
										'selector' => array (
											'{{WRAPPER}} .ndxstudio-tabs-container .ndxstudio-tabs-list li .ui-tabs-anchor, 
											 {{WRAPPER}} .ndxstudio-tabs-container .ndxstudio-tabs-list-wrapper .ndxstudio-tabs-list li' => 'color: {{VALUE}};'
										),
										'condition' => array ()
									),
									'background' => array (
										'field_type' => 'background',
										'selector' => '{{WRAPPER}} .ndxstudio-tabs-container .ndxstudio-tabs-list li .ui-tabs-anchor,
													   {{WRAPPER}} .ndxstudio-tabs-container .ndxstudio-tabs-list-wrapper .ndxstudio-tabs-list li',
										'color_selector' => array (
											'{{WRAPPER}} .ndxstudio-tabs-container .ndxstudio-tabs-list li .ui-tabs-anchor,
											 {{WRAPPER}} .ndxstudio-tabs-container .ndxstudio-tabs-list-wrapper .ndxstudio-tabs-list li' => 'background-color: {{VALUE}};'
										),
										'condition' => array ()
									),
									'border' => array (
										'field_type' => 'border',
										'selector' => '{{WRAPPER}} .ndxstudio-tabs-container .ndxstudio-tabs-list li .ui-tabs-anchor, 
													   {{WRAPPER}} .ndxstudio-tabs-container .ndxstudio-tabs-list-wrapper .ndxstudio-tabs-list li',
										'condition' => array ()
									),
									'border_radius' => array (
										'field_type' => 'border_radius',
										'selector' => array (
											'{{WRAPPER}} .ndxstudio-tabs-container .ndxstudio-tabs-list li .ui-tabs-anchor, 
											 {{WRAPPER}} .ndxstudio-tabs-container .ndxstudio-tabs-list-wrapper .ndxstudio-tabs-list li' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
										),
										'condition' => array ()
									),
									'box_shadow' => array (
										'field_type' => 'box_shadow',
										'selector' => '{{WRAPPER}} .ndxstudio-tabs-container .ndxstudio-tabs-list li .ui-tabs-anchor, 
													   {{WRAPPER}} .ndxstudio-tabs-container .ndxstudio-tabs-list-wrapper .ndxstudio-tabs-list li',
										'condition' => array ()
									)
								)
							),
							'hover' => array (
								'title' => esc_html__( 'Hover / Active', 'ndxstudio-elementor-addon' ),
								'styles' => array (
									'color' => array (
										'field_type' => 'color',
										'selector' => array (
											'{{WRAPPER}} .ndxstudio-tabs-container .ndxstudio-tabs-list li.ui-state-active .ui-tabs-anchor,
											 {{WRAPPER}} .ndxstudio-tabs-container .ndxstudio-tabs-list li.ui-state-hover .ui-tabs-anchor, 
											 {{WRAPPER}} .ndxstudio-tabs-container .ndxstudio-tabs-list-wrapper .ndxstudio-tabs-list li.ndxstudio-active, 
											 {{WRAPPER}} .ndxstudio-tabs-container .ndxstudio-tabs-list-wrapper .ndxstudio-tabs-list li:hover' => 'color: {{VALUE}};',

											'{{WRAPPER}} .ndxstudio-tabs-container[class*="-template-bordered"] .ndxstudio-tabs-list li .ui-tabs-anchor::before, 
											 {{WRAPPER}} .ndxstudio-tabs-container[class*="-template-bordered"] .ndxstudio-tabs-list li .ui-tabs-anchor::after' => 'background-color: {{VALUE}};',
											'{{WRAPPER}} .ndxstudio-tabs-container[class*="-template-bordered"] .ndxstudio-tabs-list li.ui-state-active .ui-tabs-anchor:after, 
											 {{WRAPPER}} .ndxstudio-tabs-container[class*="-template-bordered"] .ndxstudio-tabs-list li.ui-state-hover .ui-tabs-anchor::after' => 'background: transparent;'
										),
										'condition' => array ()
									),
									'background' => array(
										'field_type' => 'background',

										// MUST be string, not array
										'selector' =>
											'{{WRAPPER}} .ndxstudio-tabs-container .ndxstudio-tabs-list li.ui-state-active .ui-tabs-anchor,
											{{WRAPPER}} .ndxstudio-tabs-container .ndxstudio-tabs-list li.ui-state-hover .ui-tabs-anchor,
											{{WRAPPER}} .ndxstudio-tabs-container .ndxstudio-tabs-list-wrapper .ndxstudio-tabs-list li.ndxstudio-active,
											{{WRAPPER}} .ndxstudio-tabs-container .ndxstudio-tabs-list-wrapper .ndxstudio-tabs-list li:hover',

										// optional but recommended for accuracy
										'color_selector' => array(

											// normal tabs
											'{{WRAPPER}} .ndxstudio-tabs-container .ndxstudio-tabs-list li.ui-state-active .ui-tabs-anchor,
											{{WRAPPER}} .ndxstudio-tabs-container .ndxstudio-tabs-list li.ui-state-hover .ui-tabs-anchor'
												=> 'background-color: {{VALUE}};',

											// toggle mode
											'{{WRAPPER}} .ndxstudio-tabs-container .ndxstudio-tabs-list-wrapper .ndxstudio-tabs-list li.ndxstudio-active,
											{{WRAPPER}} .ndxstudio-tabs-container .ndxstudio-tabs-list-wrapper .ndxstudio-tabs-list li:hover'
												=> 'background-color: {{VALUE}};',
										),
									),
									'border' => array (
										'field_type' => 'border',
										'selector' => '{{WRAPPER}} .ndxstudio-tabs-container .ndxstudio-tabs-list li.ui-state-active .ui-tabs-anchor, 
													   {{WRAPPER}} .ndxstudio-tabs-container .ndxstudio-tabs-list li.ui-state-hover .ui-tabs-anchor,  
													   {{WRAPPER}} .ndxstudio-tabs-container .ndxstudio-tabs-list-wrapper .ndxstudio-tabs-list li.ndxstudio-active, 
													   {{WRAPPER}} .ndxstudio-tabs-container .ndxstudio-tabs-list-wrapper .ndxstudio-tabs-list li:hover, 
													   {{WRAPPER}} .ndxstudio-tabs-container .ndxstudio-tabs-list-wrapper .ndxstudio-tabs-list li.ndxstudio-active, 
													   {{WRAPPER}} .ndxstudio-tabs-container .ndxstudio-tabs-list-wrapper .ndxstudio-tabs-list li:hover',
										'condition' => array ()
									),
									'border_radius' => array (
										'field_type' => 'border_radius',
										'selector' => array (
											'{{WRAPPER}} .ndxstudio-tabs-container .ndxstudio-tabs-list li.ui-state-active .ui-tabs-anchor, 
											 {{WRAPPER}} .ndxstudio-tabs-container .ndxstudio-tabs-list li.ui-state-hover .ui-tabs-anchor, 
											 {{WRAPPER}} .ndxstudio-tabs-container .ndxstudio-tabs-list-wrapper .ndxstudio-tabs-list li.ndxstudio-active, 
											 {{WRAPPER}} .ndxstudio-tabs-container .ndxstudio-tabs-list-wrapper .ndxstudio-tabs-list li:hover' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
										),
										'condition' => array ()
									),
									'box_shadow' => array (
										'field_type' => 'box_shadow',
										'selector' => '{{WRAPPER}} .ndxstudio-tabs-container .ndxstudio-tabs-list li.ui-state-active .ui-tabs-anchor, 
													   {{WRAPPER}} .ndxstudio-tabs-container .ndxstudio-tabs-list li.ui-state-hover .ui-tabs-anchor, 
													   {{WRAPPER}} .ndxstudio-tabs-container .ndxstudio-tabs-list-wrapper .ndxstudio-tabs-list li.ndxstudio-active, 
													   {{WRAPPER}} .ndxstudio-tabs-container .ndxstudio-tabs-list-wrapper .ndxstudio-tabs-list li:hover',
										'condition' => array ()
									)
								)
							)
						)
					)
				)
			));

		// Toggle Tab Title / Icon
			$this->cc_style->get_style_controls($elementor_object, array (
				'slug'  => 'toggle_tab_title_icon',
				'title' => esc_html__('Mobile Toggle Tab Title / Icon', 'ndxstudio-elementor-addon'),
				'styles' => array(

					'typography' => array(
						'field_type' => 'typography',
						'selector' => '
							{{WRAPPER}} .ndxstudio-tabs-container[class*="-tabs-toggle-mode"]
							.ndxstudio-tabs-list-wrapper .ndxstudio-tabs-list li a
						',
					),

					//need to add hover/active control for toggle (color, bacjground)

					'tabs' => array(
						'field_type' => 'tabs',
						'tab_items' => array(
							'normal' => array(
								'title' => esc_html__('Normal', 'ndxstudio-elementor-addon'),
								'styles' => array(

									'color' => array(
										'field_type' => 'color',
										'selector' => array(
											'{{WRAPPER}} .ndxstudio-tabs-container[class*="-tabs-toggle-mode"]
											.ndxstudio-tabs-list-wrapper .ndxstudio-tabs-list li a' => 'color: {{VALUE}};',
										),
									),

									'background' => array(
										'field_type' => 'background',
										'selector' => '
											{{WRAPPER}} .ndxstudio-tabs-container[class*="-tabs-toggle-mode"]
											.ndxstudio-tabs-list-wrapper .ndxstudio-tabs-list li
										',
										'color_selector' => array(
											'{{WRAPPER}} .ndxstudio-tabs-container[class*="-tabs-toggle-mode"]
											.ndxstudio-tabs-list-wrapper .ndxstudio-tabs-list li' => 'background-color: {{VALUE}};',
										),
									),
								),
							),
							'hover' => array(
								'title' => esc_html__('Hover / Active', 'ndxstudio-elementor-addon'),
								'styles' => array(

									'color' => array(
										'field_type' => 'color',
										'selector' => array(
											'{{WRAPPER}} .ndxstudio-tabs-container[class*="-tabs-toggle-mode"]
											.ndxstudio-tabs-list-wrapper .ndxstudio-tabs-list li a:hover,
											{{WRAPPER}} .ndxstudio-tabs-container[class*="-tabs-toggle-mode"]
											.ndxstudio-tabs-list-wrapper .ndxstudio-tabs-list li.ndxstudio-active a' => 'color: {{VALUE}};',
										),
									),

									'background' => array(
										'field_type' => 'background',
										'selector' => '
											{{WRAPPER}} .ndxstudio-tabs-container[class*="-tabs-toggle-mode"]
											.ndxstudio-tabs-list-wrapper .ndxstudio-tabs-list li:hover,
											{{WRAPPER}} .ndxstudio-tabs-container[class*="-tabs-toggle-mode"]
											.ndxstudio-tabs-list-wrapper .ndxstudio-tabs-list li.ndxstudio-active
										',
										'color_selector' => array(
											'{{WRAPPER}} .ndxstudio-tabs-container[class*="-tabs-toggle-mode"]
											.ndxstudio-tabs-list-wrapper .ndxstudio-tabs-list li:hover,
											{{WRAPPER}} .ndxstudio-tabs-container[class*="-tabs-toggle-mode"]
											.ndxstudio-tabs-list-wrapper .ndxstudio-tabs-list li.ndxstudio-active' => 'background-color: {{VALUE}};',
										),
									),
								),
							)
						)
					)
							

				)
			));

		// Tab Title Image
		

		// Tab Content
		$this->cc_style->get_style_controls($elementor_object, array (
			'slug' => 'tab_content',
			'title' => esc_html__( 'Tab Content', 'ndxstudio-elementor-addon' ),
			'styles' => array (
				'alignment' => array (
					'field_type' => 'alignment',
					'selector' => array (
						'{{WRAPPER}} .ndxstudio-tabs-container .ndxstudio-tabs-content-wrapper' => 'text-align: {{VALUE}}; justify-content: {{VALUE}}; justify-items: {{VALUE}};'
					),
					'condition' => array ()
				),
				'vertical_align' => array (
					'field_type' => 'vertical_align',
					'label' => esc_html__( 'Vertical Position', 'ndxstudio-elementor-addon' ),
					'options' => array (
						'start' => array (
							'title' => esc_html__( 'Start', 'ndxstudio-elementor-addon' ),
							'icon' => 'eicon-v-align-top',
						),
						'center' => array (
							'title' => esc_html__( 'Center', 'ndxstudio-elementor-addon' ),
							'icon' => 'eicon-v-align-middle',
						),
						'end' => array (
							'title' => esc_html__( 'End', 'ndxstudio-elementor-addon' ),
							'icon' => 'eicon-v-align-bottom',
						)
					),
					'default' => 'center',
					'selector' => array (
						'{{WRAPPER}} .ndxstudio-tabs-container .ndxstudio-tabs-content-wrapper' => 'align-items: {{VALUE}};'
					),
					'condition' => array (
						'layout' => 'vertical'
					)
				),
				'margin' => array (
					'field_type' => 'margin',
					'selector' => array (
						'{{WRAPPER}} .ndxstudio-tabs-container .ndxstudio-tabs-content-wrapper' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
					),
					'condition' => array ()
				),
				'padding' => array (
					'field_type' => 'padding',
					'selector' => array (
						'{{WRAPPER}} .ndxstudio-tabs-container .ndxstudio-tabs-content-wrapper' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
					),
					'condition' => array ()
				),
				'typography' => array (
					'field_type' => 'typography',
					'selector' => '{{WRAPPER}} .ndxstudio-tabs-container .ndxstudio-tabs-content-wrapper',
					'condition' => array ()
				),
				'color' => array (
					'field_type' => 'color',
					'selector' => array (
						'{{WRAPPER}} .ndxstudio-tabs-container .ndxstudio-tabs-content-wrapper' => 'color: {{VALUE}};'
					),
					'condition' => array ()
				),
				'background' => array (
					'field_type' => 'background',
					'selector' => '{{WRAPPER}} .ndxstudio-tabs-container .ndxstudio-tabs-content-wrapper',
					'condition' => array ()
				),
				'border' => array (
					'field_type' => 'border',
					'selector' => '{{WRAPPER}} .ndxstudio-tabs-container .ndxstudio-tabs-content-wrapper',
					'condition' => array ()
				),
				'border_radius' => array (
					'field_type' => 'border_radius',
					'selector' => array (
						'{{WRAPPER}} .ndxstudio-tabs-container .ndxstudio-tabs-content-wrapper' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
					),
					'condition' => array ()
				),
				'box_shadow' => array (
					'field_type' => 'box_shadow',
					'selector' => '{{WRAPPER}} .ndxstudio-tabs-container .ndxstudio-tabs-content-wrapper',
					'condition' => array ()
				)
			)
		));

	}
	public function render_html($widget_object, $settings) {
		if ( $widget_object->widget_type !== 'elementor' ) {
			return;
		}
		$output = '';
		if ( empty( $settings['item_contents'] ) ) {
			return '<div class="ndxstudio-tabs-container no-records">' . esc_html__('No records found!', 'ndxstudio-elementor-addon') . '</div>';
		}
		$settings['module_id']   = $widget_object->get_id();
		$settings['module_class'] = 'tabs';
		$classes = [
			'ndxstudio-layout-' . $settings['layout'],
			'ndxstudio-template-' . $settings['template'],
		];
		if ( ! empty( $settings['icon_show'] ) && $settings['icon_show'] === 'true' ) {
			$classes[] = 'ndxstudio-icon-style-' . ( $settings['icon_style'] ?? 'block' );
			if ( ! empty( $settings['icon_position'] ) ) {
				$classes[] = 'ndxstudio-icon-position-' . $settings['icon_position'];
			}
		}
		$output .= '<div class="ndxstudio-tabs-container ' . esc_attr( implode(' ', $classes) ) . '" data-class-items="' . esc_attr( implode(' ', $classes) ) . '">';
			$output .= '<div class="ndxstudio-tabs-list-wrapper">';
				
				if ( ! empty( $settings['enable_post_type_tab'] ) && $settings['enable_post_type_tab'] === 'yes' ) {
						switch ( $settings['post_type'] ) {
							case 'ndxstudio_services':
								$cat_id = $settings['service_category_id'] ?? '';
								break;
							case 'ndxstudio_careers':
								$cat_id = $settings['career_category_id'] ?? '';
								break;
							case 'ndxstudio_listings':
								$cat_id = $settings['listing_category_id'] ?? '';
								break;
							default:
								$cat_id = '';
						}
						$query_args = [
							'post_type'      => $settings['post_type'],
							'posts_per_page' => -1,
							'orderby'        => 'date',
							'order'          => 'DESC',
						];
						if ( ! empty( $cat_id ) ) {
							$taxonomy_map = [
								'ndxstudio_services' => 'ndxstudio_service_category',
								'ndxstudio_careers'  => 'ndxstudio_career_category',
								'ndxstudio_listings' => 'ndxstudio_listings_category',
							];
							$taxonomy = $taxonomy_map[ $settings['post_type'] ] ?? '';
							if ( $taxonomy ) {
								$query_args['tax_query'] = [
									[
										'taxonomy' => $taxonomy,
										'field'    => 'term_id',
										'terms'    => intval( $cat_id ),
									]
								];
							}
						}
						$posts = get_posts( $query_args );
						if ( $posts ) {
							$output .= '<ul class="ndxstudio-tabs-list">';
							foreach ( $posts as $key => $post ) {
								$output .= '<li><a href="#ndxstudio-tabs-' . esc_attr( $key ) . '">';
								if ( has_post_thumbnail( $post->ID ) ) {
									$output .= '<span class="ndxstudio-tab-media">' . get_the_post_thumbnail( $post->ID, 'thumbnail' ) . '</span>';
								}
								$output .= '<div class="ndxstudio-content-title">' . esc_html( get_the_title( $post->ID ) ) . '</div>';
								$output .= '</a></li>';
							}
							$output .= '</ul>';
						}
					} else {
						$output .= '<ul class="ndxstudio-tabs-list">';
						foreach ( $settings['item_contents'] as $key => $item ) {
							$output .= '<li><a href="#ndxstudio-tabs-' . esc_attr($key) . '">';
								$media_output = '';
								if ( empty( $media_output ) && ! empty( $settings['icon_show'] ) && $settings['icon_show'] === 'true' ) {
									if ( $item['item_type'] === 'template' ) {
										$media_output .= $this->cc_repeater_contents->render_template_icon( $key, $item, $widget_object );
									} else {
										$media_output .= $this->cc_repeater_contents->render_icon( $key, $item, $widget_object );
									}
								}
								if ( $media_output ) {
									$output .= '<span class="ndxstudio-tab-media">' . $media_output . '</span>';
								}
								$output .= '<div class="ndxstudio-content-title">' . esc_html( $item['item_title'] ?? '' ) . '</div>';
							$output .= '</a></li>';
						}
						$output .= '</ul>';
				}
			$output .= '</div>';
			$output .= '<div class="ndxstudio-tabs-content-wrapper">';
			if ( ! empty( $settings['enable_post_type_tab'] ) && $settings['enable_post_type_tab'] === 'yes' ) {
  				if ( $posts ) {
					foreach ( $posts as $key => $post ) {
						$output .= '<div id="ndxstudio-tabs-' . esc_attr( $key ) . '" class="ndxstudio-tabs-content">';
						$output .= '<div class="ndxstudio-left-content">';
							if ( ! empty( $settings['left_elements'] ) && is_array( $settings['left_elements'] ) ) {
								foreach ( $settings['left_elements'] as $element ) {
									switch ( $element ) {
										case 'image':
											if ( has_post_thumbnail( $post->ID ) ) {
												$output .= '<div class="ndxstudio-left-image">' . get_the_post_thumbnail( $post->ID, 'full' ) . '</div>';
											}
											break;
										case 'title':
											$output .= '<h3 class="ndxstudio-left-title">' . esc_html( get_the_title( $post->ID ) ) . '</h3>';
											break;
										case 'content':
											$excerpt_length = ! empty( $settings['excerpt_length'] ) ? intval( $settings['excerpt_length'] ) : 15;
											$output .= '<p>' . wp_trim_words( get_the_content( null, false, $post ), $excerpt_length ) . '</p>';
											break;
										case 'features':
											$features = [];
											switch ( $settings['post_type'] ) {
												case 'ndxstudio_services':
													$service_date = get_post_meta( $post->ID, '_quizora_service_settings', true );
													if ( ! is_array( $service_date ) ) {
														$service_date = [];
													}
													$features = $service_date['service_features'];
												break;
												case 'ndxstudio_careers':
												case 'ndxstudio_listings':
													$features = [];
													break;
											}
											if ( ! empty( $features ) ) {
												$output .= '<div class="ndxstudio-features-content">';
												foreach ( $features as $feature ) {
													$icon  = esc_url( $feature['feature_icon'] ?? '' );
													$image = esc_url( $feature['feature_image'] ?? '' );
													$desc  = esc_html( $feature['feature_description'] ?? '' );
													$output .= '<div class="tab-feature-item">';
													if ( $icon ) {
														$svg = file_get_contents( $icon );
														if ( $svg ) {
															$output .= '<span class="feature-icon 1">' . $svg . '</span>';
														}
													} elseif ( $image ) {
														$output .= '<img src="' . $image . '" alt="Feature Image" class="feature-image" />';
													}
													if ( $desc ) {
														$output .= '<p class="tab-description">' . $desc . '</p>';
													}
													$output .= '</div>';
												}
												$output .= '</div>';
											}
										break;
										case 'button':
											$button_text = ! empty( $settings['button_text'] ) ? $settings['button_text'] : 'Read More';
											$output .= '<a class="ndxstudio-btn" href="' . esc_url( get_permalink( $post->ID ) ) . '">' . esc_html( $button_text ) . '</a>';
											break;
									}
								}
							}
						$output .= '</div>';
						$output .= '<div class="ndxstudio-right-content">';
							if ( ! empty( $settings['right_elements'] ) && is_array( $settings['right_elements'] ) ) {
								foreach ( $settings['right_elements'] as $element ) {
									switch ( $element ) {
										case 'image':
											if ( has_post_thumbnail( $post->ID ) ) {
												$output .= '<div class="ndxstudio-right-image">' . get_the_post_thumbnail( $post->ID, 'full' ) . '</div>';
											}
											break;
										case 'title':
											$output .= '<h3 class="ndxstudio-right-title">' . esc_html( get_the_title( $post->ID ) ) . '</h3>';
											break;
										case 'content':
											$excerpt_length = ! empty( $settings['excerpt_length'] ) ? intval( $settings['excerpt_length'] ) : 15;
											$output .= '<p>' . wp_trim_words( get_the_content( null, false, $post ), $excerpt_length ) . '</p>';
											break;
										case 'features':
											$features = [];
											switch ( $settings['post_type'] ) {
												case 'ndxstudio_services':
													$service_date = get_post_meta( $post->ID, '_quizora_service_settings', true );
													if ( ! is_array( $service_date ) ) {
														$service_date = [];
													}
													$features = $service_date['service_features'];
												break;
												case 'ndxstudio_careers':
												case 'ndxstudio_listings':
													$features = [];
													break;
											}
											if ( ! empty( $features ) ) {
												$output .= '<div class="ndxstudio-features-content">';
												foreach ( $features as $feature ) {
													$icon  = esc_url( $feature['feature_icon'] ?? '' );
													$image = esc_url( $feature['feature_image'] ?? '' );
													$desc  = esc_html( $feature['feature_description'] ?? '' );
													$output .= '<div class="tab-feature-item">';
													if ( $icon ) {
														$svg = file_get_contents( $icon );
														if ( $svg ) {
															$output .= '<span class="feature-icon 1">' . $svg . '</span>';
														}
													} elseif ( $image ) {
														$output .= '<img src="' . $image . '" alt="Feature Image" class="feature-image" />';
													}
													if ( $desc ) {
														$output .= '<p class="tab-description">' . $desc . '</p>';
													}
													$output .= '</div>';
												}
												$output .= '</div>';
											}
										break;
										case 'button':
											$button_text = ! empty( $settings['button_text'] ) ? $settings['button_text'] : 'Read More';
											$output .= '<a class="ndxstudio-btn" href="' . esc_url( get_permalink( $post->ID ) ) . '">' . esc_html( $button_text ) . '</a>';
										break;
									}
								}
							}
						$output .= '</div>'; 
						$output .= '</div>';
					}
				}
			}else{
				foreach ( $settings['item_contents'] as $key => $item ) {
					$output .= '<div id="ndxstudio-tabs-' . esc_attr($key) . '" class="ndxstudio-tabs-content">';
						if ( $item['item_type'] === 'template' ) {
							$frontend = \Elementor\Frontend::instance();
							$output .= $frontend->get_builder_content( $item['item_template'] ?? 0, true );
						} else {
							$output .= ! empty( $item['item_description'] ) ? $item['item_description'] : '';
						}
					$output .= '</div>';
				}
			}
			$output .= '</div>';
		$output .= '</div>';
		return $output;
	}
	public function get_categories_by_post_type( $settings = [] ) {
		$options = [];
		$post_type = $settings['post_type'] ?? 'ndxstudio_services';
		switch ( $post_type ) {
			case 'ndxstudio_services':
				$taxonomy = 'ndxstudio_service_category';
				break;
			case 'ndxstudio_careers':
				$taxonomy = 'ndxstudio_career_category';
				break;
			case 'ndxstudio_listings':
				$taxonomy = 'ndxstudio_listings_category';
				break;
			default:
				$taxonomy = 'category';
		}
		$terms = get_terms([
			'taxonomy'   => $taxonomy,
			'hide_empty' => false,
		]);
		if ( ! empty( $terms ) && ! is_wp_error( $terms ) ) {
			foreach ( $terms as $term ) {
				$options[ $term->term_id ] = $term->name;
			}
		}
		return $options;
	}
}

if( !function_exists( 'ndxstudio_widget_base_tabs' ) ) {
    function ndxstudio_widget_base_tabs() {
        return Ndxstudio_Widget_Base_Tabs::instance();
    }
}