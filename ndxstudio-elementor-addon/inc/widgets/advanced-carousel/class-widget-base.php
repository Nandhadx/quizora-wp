<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

class Ndxstudio_Widget_Base_Advanced_Carousel {

	private static $_instance = null;

	private $cc_repeater_contents;
	private $cc_content_position;
	private $cc_layout;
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
				'image'         => esc_html__( 'Image', 'ndxstudio-elementor-addon'),
				'icon'          => esc_html__( 'Icon', 'ndxstudio-elementor-addon'),
				'title'         => esc_html__( 'Title', 'ndxstudio-elementor-addon'),
				'sub_title'     => esc_html__( 'Sub Title', 'ndxstudio-elementor-addon'),
				'description'   => esc_html__( 'Description', 'ndxstudio-elementor-addon'),
				'link'          => esc_html__( 'Link', 'ndxstudio-elementor-addon'),
				'button'        => esc_html__( 'Button', 'ndxstudio-elementor-addon')
			);

		// Group 1 content positions
			$group1_content_position_elements = array(
				'image'           => esc_html__( 'Image', 'ndxstudio-elementor-addon'),
				'icon'            => esc_html__( 'Icon', 'ndxstudio-elementor-addon'),
				'elements_group'  => esc_html__( 'Elements Group', 'ndxstudio-elementor-addon')
			);
			$group1_content_positions = ndxstudio_elementor_format_repeater_values($group1_content_position_elements);


		// Group 1 - Element Group content positions
			$group1_element_group_content_position_elements = array(
				'title'           => esc_html__( 'Name', 'ndxstudio-elementor-addon'),
				'separator_1'     => esc_html__( 'Separator 1', 'ndxstudio-elementor-addon'),
				'sub_title'       => esc_html__( 'Role', 'ndxstudio-elementor-addon')
			);
			$group1_element_group_content_positions = ndxstudio_elementor_format_repeater_values($group1_element_group_content_position_elements);

		// Group 2 content positions
			$group2_content_position_elements = array(
				'description' => esc_html__( 'Description', 'ndxstudio-elementor-addon'),
				'elements_group'  => esc_html__( 'Elements Group', 'ndxstudio-elementor-addon')
			);
			$group2_content_positions = ndxstudio_elementor_format_repeater_values($group2_content_position_elements);

		// Group 2 - Element Group content positions
			$group2_element_group_content_position_elements = array(
				'separator_2'     => esc_html__( 'Separator 2', 'ndxstudio-elementor-addon'),
				'button'          => esc_html__( 'Button', 'ndxstudio-elementor-addon')
			);
			$group2_element_group_content_positions = ndxstudio_elementor_format_repeater_values($group2_element_group_content_position_elements);

		// Content position elements
			$content_position_elements = array_merge($group1_content_position_elements, $group1_element_group_content_position_elements, $group2_content_position_elements, $group2_element_group_content_position_elements);

		// Module defaults
			$option_defaults = array(
				array(
					'item_type' => 'default',
					'media_image' => array (
						'url' => \Elementor\Utils::get_placeholder_image_src(),
					),
					'media_image_size' => 'full',
					'media_icon' => array (
						'value' => 'far fa-paper-plane',
						'library' => 'fa-regular'
					),
					'item_title' => esc_html__( 'Ut accumsan mass', 'ndxstudio-elementor-addon' ),
					'item_sub_title' => esc_html__( 'Accumsan mass', 'ndxstudio-elementor-addon' ),
					'item_description' => esc_html__( 'Donec sit amet turpis tincidunt eros, nam porttitor massa leo porta maecenas reque.', 'ndxstudio-elementor-addon' ),
					'item_link'    => array (
						'url' => '#',
						'is_external' => true,
						'nofollow' => true,
						'custom_attributes' => ''
					),
					'item_button_text' => esc_html__( 'Click Here', 'ndxstudio-elementor-addon' )
				),
				array(
					'item_type' => 'default',
					'media_image' => array (
						'url' => \Elementor\Utils::get_placeholder_image_src(),
					),
					'media_image_size' => 'full',
					'media_icon' => array (
						'value' => 'far fa-paper-plane',
						'library' => 'fa-regular'
					),
					'item_title' => esc_html__( 'Pellentesque ornare', 'ndxstudio-elementor-addon' ),
					'item_sub_title' => esc_html__( 'Tesque ornare', 'ndxstudio-elementor-addon' ),
					'item_description' => esc_html__( 'Donec sit amet turpis tincidunt eros, nam porttitor massa leo porta maecenas reque.', 'ndxstudio-elementor-addon' ),
					'item_link'    => array (
						'url' => '#',
						'is_external' => true,
						'nofollow' => true,
						'custom_attributes' => ''
					),
					'item_button_text' => esc_html__( 'Click Here', 'ndxstudio-elementor-addon' )
				)
			);

		// Module Details
			$module_details = array(
				'content_positions' => array ( 'group1', 'group1_element_group', 'group2', 'group2_element_group', 'title_subtitle_position'),
				'group1_title'    => esc_html__( 'Image Group', 'ndxstudio-elementor-addon'),
				'group2_title'    => esc_html__( 'Content Group', 'ndxstudio-elementor-addon'),
				'group_cp_label'    => esc_html__( 'Content Positions', 'ndxstudio-elementor-addon'),
				'group_eg_cp_label' => esc_html__( 'Element Group - Content Positions', 'ndxstudio-elementor-addon'),
				'jsSlug'          => 'ndxstudioRepeaterAdvancedCarouselContent',
				'title'           => esc_html__( 'Carousel Items', 'ndxstudio-elementor-addon' ),
				'icon_default_library' => array (
					'value'               => 'far fa-paper-plane',
					'library'             => 'fa-regular'
				),
				'description'     => ''
			);

		// Initialize depandant class
			$this->cc_repeater_contents = new Ndxstudio_Common_Controls_Repeater_Contents($options_group, $options, $option_defaults, $module_details);
			$this->cc_content_position = new Ndxstudio_Common_Controls_Content_Position($content_position_elements, $group1_content_positions, $group1_element_group_content_positions, $group2_content_positions, $group2_element_group_content_positions, $module_details);
			$this->cc_layout = new Ndxstudio_Common_Controls_Layout('carousel');
			$this->cc_style = new Ndxstudio_Common_Controls_Style();

	}

	public function name() {
		return 'ndxstudio-advanced-carousel';
	}

	public function title() {
		return esc_html__( 'Advanced Carousel', 'ndxstudio-elementor-addon' );
	}

	public function icon() {
		return 'ndxstudio-widget-icon';
	}

	public function init_styles() {
		return array_merge(
			$this->cc_layout->init_styles(),
			$this->cc_repeater_contents->init_styles(),
			array (
				$this->name() =>  NDXSTUDIO_ELEMENTOR_ADDON_DIR_URL.'inc/widgets/advanced-carousel/assets/css/style.css'
			)
		);
	}

	public function init_inline_styles() {
		return array ();
	}

	public function init_scripts() {
		return array_merge(
			$this->cc_layout->init_scripts(),
			array ()
		);
	}


	public function create_elementor_controls($elementor_object) {

		$this->cc_repeater_contents->get_controls($elementor_object);
		$this->cc_layout->get_carousel_controls($elementor_object, array ());

		$elementor_object->start_controls_section( 'ndxstudio_section_settings', array(
			'label' => esc_html__( 'Settings', 'ndxstudio-elementor-addon'),
		) );

			$elementor_object->add_control( 'template', array(
				'label'   => esc_html__( 'Template', 'ndxstudio-elementor-addon' ),
				'type'    => \Elementor\Controls_Manager::SELECT2,
				'default' => 'default',
				'options' => array(
					'default'  => esc_html__( 'Default', 'ndxstudio-elementor-addon' ),
					'standard' => esc_html__( 'Standard', 'ndxstudio-elementor-addon' ),
					'custom-template' => esc_html__( 'Custom Template', 'ndxstudio-elementor-addon' )
				)
			) );

		$elementor_object->end_controls_section();

		$this->cc_content_position->get_controls($elementor_object, array ( 'template' => 'custom-template' ));


		// Item
			$this->cc_style->get_style_controls($elementor_object, array (
				'slug' => 'item',
				'title' => esc_html__( 'Item', 'ndxstudio-elementor-addon' ),
				'styles' => array (
					'alignment' => array (
						'field_type' => 'alignment',
						'control_type' => 'responsive',
						'default' => 'center',
						'selector' => array (
							'{{WRAPPER}} .ndxstudio-content-item' => 'text-align: {{VALUE}}; justify-content: {{VALUE}};'
						),
						'condition' => array ()
					),
					'margin' => array (
						'field_type' => 'margin',
						'selector' => array (
							'{{WRAPPER}} .ndxstudio-content-item' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
						),
						'condition' => array ()
					),
					'padding' => array (
						'field_type' => 'padding',
						'selector' => array (
							'{{WRAPPER}} .ndxstudio-content-item' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
						),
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
											'{{WRAPPER}} .ndxstudio-content-item, {{WRAPPER}} .ndxstudio-content-item .ndxstudio-content-title .ndxstudio-content-text, {{WRAPPER}} .ndxstudio-content-item .ndxstudio-content-title .ndxstudio-content-text > a, {{WRAPPER}} .ndxstudio-content-item .ndxstudio-content-subtitle, {{WRAPPER}} .ndxstudio-content-item .ndxstudio-social-icons-list li a, {{WRAPPER}} .ndxstudio-content-item .ndxstudio-rating li span, {{WRAPPER}} .ndxstudio-content-item ul li, {{WRAPPER}} .ndxstudio-content-item span' => 'color: {{VALUE}};'
										),
										'condition' => array ()
									),
									'background' => array (
										'field_type' => 'background',
										'selector' => '{{WRAPPER}} .ndxstudio-content-item',
										'condition' => array ()
									),
									'background_overlay' => array (
										'field_type' => 'background_overlay',
										'selector' => '{{WRAPPER}} .ndxstudio-content-item',
									),
									'border' => array (
										'field_type' => 'border',
										'selector' => '{{WRAPPER}} .ndxstudio-content-item',
										'condition' => array ()
									),
									'border_radius' => array (
										'field_type' => 'border_radius',
										'selector' => array (
											'{{WRAPPER}} .ndxstudio-content-item' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
										),
										'condition' => array ()
									),
									'box_shadow' => array (
										'field_type' => 'box_shadow',
										'selector' => '{{WRAPPER}} .ndxstudio-content-item',
										'condition' => array ()
									)
								)
							),
							'hover' => array (
								'title' => esc_html__( 'Hover', 'ndxstudio-elementor-addon' ),
								'styles' => array (
									'color' => array (
										'field_type' => 'color',
										'selector' => array (
											'{{WRAPPER}} .ndxstudio-content-item:hover, {{WRAPPER}} .ndxstudio-content-item:hover .ndxstudio-content-title .ndxstudio-content-text, {{WRAPPER}} .ndxstudio-content-item:hover .ndxstudio-content-title .ndxstudio-content-text > a, {{WRAPPER}} .ndxstudio-content-item:hover .ndxstudio-content-subtitle, {{WRAPPER}} .ndxstudio-content-item:hover .ndxstudio-social-icons-list li a, {{WRAPPER}} .ndxstudio-content-item:hover .ndxstudio-rating li span, {{WRAPPER}} .ndxstudio-content-item:hover ul li, {{WRAPPER}} .ndxstudio-content-item:hover span' => 'color: {{VALUE}};'
										),
										'condition' => array ()
									),
									'background' => array (
										'field_type' => 'background',
										'selector' => '{{WRAPPER}} .ndxstudio-content-item:hover',
										'condition' => array ()
									),
									'background_overlay' => array (
										'field_type' => 'background_overlay',
										'selector' => '{{WRAPPER}} .ndxstudio-content-item:hover',
									),
									'border' => array (
										'field_type' => 'border',
										'selector' => '{{WRAPPER}} .ndxstudio-content-item:hover',
										'condition' => array ()
									),
									'border_radius' => array (
										'field_type' => 'border_radius',
										'selector' => array (
											'{{WRAPPER}} .ndxstudio-content-item:hover' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
										),
										'condition' => array ()
									),
									'box_shadow' => array (
										'field_type' => 'box_shadow',
										'selector' => '{{WRAPPER}} .ndxstudio-content-item:hover',
										'condition' => array ()
									)
								)
							)
						)
					)
				)
			));

		// Title
			$this->cc_style->get_style_controls($elementor_object, array (
				'slug' => 'title',
				'title' => esc_html__( 'Title', 'ndxstudio-elementor-addon' ),
				'styles' => array (
					'typography' => array (
						'field_type' => 'typography',
						'selector' => '{{WRAPPER}} .ndxstudio-content-item .ndxstudio-content-title .ndxstudio-content-text',
						'condition' => array ()
					),
					'margin' => array (
						'field_type' => 'margin',
						'selector' => array (
							'{{WRAPPER}} .ndxstudio-content-item .ndxstudio-content-title-group, {{WRAPPER}} .ndxstudio-content-item div:not(.ndxstudio-content-title-group) .ndxstudio-content-title' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
						),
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
											'{{WRAPPER}} .ndxstudio-content-item .ndxstudio-content-title .ndxstudio-content-text, {{WRAPPER}} .ndxstudio-content-item .ndxstudio-content-title .ndxstudio-content-text > a' => 'color: {{VALUE}};'
										),
										'condition' => array ()
									),
								)
							),
							'hover' => array (
								'title' => esc_html__( 'Hover', 'ndxstudio-elementor-addon' ),
								'styles' => array (
									'color' => array (
										'field_type' => 'color',
										'selector' => array (
											'{{WRAPPER}} .ndxstudio-content-item:hover .ndxstudio-content-title .ndxstudio-content-text, {{WRAPPER}} .ndxstudio-content-item:hover .ndxstudio-content-title .ndxstudio-content-text > a:hover, {{WRAPPER}} .ndxstudio-content-item:hover .ndxstudio-content-elements-group:hover .ndxstudio-content-title .ndxstudio-content-text > a:hover, .ndxstudio-content-item:hover .ndxstudio-content-elements-group.ndxstudio-media-image-cover > .ndxstudio-media-image-cover-container > div .ndxstudio-content-text > a:hover, .ndxstudio-content-item:hover .ndxstudio-content-elements-group.ndxstudio-media-image-overlay > .ndxstudio-media-image-overlay-container > div .ndxstudio-content-text > a:hover' => 'color: {{VALUE}};'
										),
										'condition' => array ()
									),
								)
							)
						)
					)
				)
			));

		// Sub Title
			$this->cc_style->get_style_controls($elementor_object, array (
				'slug' => 'subtitle',
				'title' => esc_html__( 'Sub Title', 'ndxstudio-elementor-addon' ),
				'styles' => array (
					'typography' => array (
						'field_type' => 'typography',
						'selector' => '{{WRAPPER}} .ndxstudio-content-item .ndxstudio-content-subtitle',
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
											'{{WRAPPER}} .ndxstudio-content-item .ndxstudio-content-subtitle' => 'color: {{VALUE}};'
										),
										'condition' => array ()
									),
								)
							),
							'hover' => array (
								'title' => esc_html__( 'Hover', 'ndxstudio-elementor-addon' ),
								'styles' => array (
									'color' => array (
										'field_type' => 'color',
										'selector' => array (
											'{{WRAPPER}} .ndxstudio-content-item:hover .ndxstudio-content-subtitle' => 'color: {{VALUE}};'
										),
										'condition' => array ()
									),
								)
							)
						)
					)
				)
			));

		// Image
			$this->cc_style->get_style_controls($elementor_object, array (
				'slug' => 'image',
				'title' => esc_html__( 'Image', 'ndxstudio-elementor-addon' ),
				'styles' => array (
					'alignment' => array (
						'field_type' => 'alignment',
						'selector' => array (
							'{{WRAPPER}} .ndxstudio-content-item .ndxstudio-content-image-wrapper, {{WRAPPER}} .ndxstudio-content-item .ndxstudio-content-image-wrapper .ndxstudio-content-image' => 'text-align: {{VALUE}}; justify-content: {{VALUE}}; justify-items: {{VALUE}};'
						),
						'condition' => array ()
					),
					'width' => array (
						'field_type' => 'width',
						'selector' => array (
							'{{WRAPPER}} .ndxstudio-content-item-holder .ndxstudio-content-item .ndxstudio-content-image-wrapper .ndxstudio-content-image > span, {{WRAPPER}} .ndxstudio-content-item-holder .ndxstudio-content-item .ndxstudio-content-image-wrapper .ndxstudio-content-image > a' => 'width: {{SIZE}}{{UNIT}};',

							'{{WRAPPER}} .ndxstudio-content-item-holder.ndxstudio-rc-template-side-image .ndxstudio-content-item .ndxstudio-content-media-group .ndxstudio-content-image-wrapper, {{WRAPPER}} .ndxstudio-content-item-holder.ndxstudio-rc-template-side-image .ndxstudio-content-item .ndxstudio-content-media-group .ndxstudio-content-image-wrapper .ndxstudio-content-image, {{WRAPPER}} .ndxstudio-content-item-holder.ndxstudio-rc-template-side-image .ndxstudio-content-item .ndxstudio-content-media-group .ndxstudio-content-image-wrapper .ndxstudio-content-image > a, {{WRAPPER}} .ndxstudio-content-item-holder.ndxstudio-rc-template-side-image .ndxstudio-content-item .ndxstudio-content-media-group .ndxstudio-content-image-wrapper .ndxstudio-content-image > span,

							{{WRAPPER}} .ndxstudio-content-item-holder.ndxstudio-rc-template-aside-content .ndxstudio-content-item .ndxstudio-content-group .ndxstudio-content-image-wrapper, {{WRAPPER}} .ndxstudio-content-item-holder.ndxstudio-rc-template-aside-content .ndxstudio-content-item .ndxstudio-content-group .ndxstudio-content-image-wrapper .ndxstudio-content-image, {{WRAPPER}} .ndxstudio-content-item-holder.ndxstudio-rc-template-aside-content .ndxstudio-content-item .ndxstudio-content-group .ndxstudio-content-image-wrapper .ndxstudio-content-image > a, {{WRAPPER}} .ndxstudio-content-item-holder.ndxstudio-rc-template-aside-content .ndxstudio-content-item .ndxstudio-content-group .ndxstudio-content-image-wrapper .ndxstudio-content-image > span,

							{{WRAPPER}} .ndxstudio-content-item-holder.ndxstudio-rc-template-aside-title .ndxstudio-content-item .ndxstudio-content-group .ndxstudio-content-image-wrapper, {{WRAPPER}} .ndxstudio-content-item-holder.ndxstudio-rc-template-aside-title .ndxstudio-content-item .ndxstudio-content-group .ndxstudio-content-image-wrapper .ndxstudio-content-image, {{WRAPPER}} .ndxstudio-content-item-holder.ndxstudio-rc-template-aside-title .ndxstudio-content-item .ndxstudio-content-group .ndxstudio-content-image-wrapper .ndxstudio-content-image > a, {{WRAPPER}} .ndxstudio-content-item-holder.ndxstudio-rc-template-aside-title .ndxstudio-content-item .ndxstudio-content-group .ndxstudio-content-image-wrapper .ndxstudio-content-image > span,

							{{WRAPPER}} .ndxstudio-content-item-holder.ndxstudio-rc-template-aside-icon .ndxstudio-content-item .ndxstudio-content-media-group .ndxstudio-content-elements-group.ndxstudio-media-group .ndxstudio-content-image-wrapper, {{WRAPPER}} .ndxstudio-content-item-holder.ndxstudio-rc-template-aside-icon .ndxstudio-content-item .ndxstudio-content-media-group .ndxstudio-content-elements-group.ndxstudio-media-group .ndxstudio-content-image-wrapper .ndxstudio-content-image, {{WRAPPER}} .ndxstudio-content-item-holder.ndxstudio-rc-template-aside-icon .ndxstudio-content-item .ndxstudio-content-media-group .ndxstudio-content-elements-group.ndxstudio-media-group .ndxstudio-content-image-wrapper .ndxstudio-content-image > a, {{WRAPPER}} .ndxstudio-content-item-holder.ndxstudio-rc-template-aside-icon .ndxstudio-content-item .ndxstudio-content-media-group .ndxstudio-content-elements-group.ndxstudio-media-group .ndxstudio-content-image-wrapper .ndxstudio-content-image > span,

							{{WRAPPER}} .ndxstudio-content-item-holder.ndxstudio-rc-template-duotone .ndxstudio-content-item .ndxstudio-content-media-group .ndxstudio-content-elements-group.ndxstudio-media-group .ndxstudio-content-image-wrapper, {{WRAPPER}} .ndxstudio-content-item-holder.ndxstudio-rc-template-duotone .ndxstudio-content-item .ndxstudio-content-media-group .ndxstudio-content-elements-group.ndxstudio-media-group .ndxstudio-content-image-wrapper .ndxstudio-content-image, {{WRAPPER}} .ndxstudio-content-item-holder.ndxstudio-rc-template-duotone .ndxstudio-content-item .ndxstudio-content-media-group .ndxstudio-content-elements-group.ndxstudio-media-group .ndxstudio-content-image-wrapper .ndxstudio-content-image > a, {{WRAPPER}} .ndxstudio-content-item-holder.ndxstudio-rc-template-duotone .ndxstudio-content-item .ndxstudio-content-media-group .ndxstudio-content-elements-group.ndxstudio-media-group .ndxstudio-content-image-wrapper .ndxstudio-content-image > span' => 'min-width: {{SIZE}}{{UNIT}};'
						),
						'condition' => array ()
					),
					'height' => array (
						'field_type' => 'height',
						'selector' => array (
							'{{WRAPPER}} .ndxstudio-content-item-holder .ndxstudio-content-item .ndxstudio-content-image-wrapper .ndxstudio-content-image > span, {{WRAPPER}} .ndxstudio-content-item-holder .ndxstudio-content-item .ndxstudio-content-image-wrapper .ndxstudio-content-image > a' => 'height: {{SIZE}}{{UNIT}};',

							'{{WRAPPER}} .ndxstudio-content-item-holder .ndxstudio-content-item .ndxstudio-content-elements-group.ndxstudio-media-image-cover .ndxstudio-content-image-wrapper .ndxstudio-content-image > span, {{WRAPPER}} .ndxstudio-content-item-holder .ndxstudio-content-item .ndxstudio-content-elements-group.ndxstudio-media-image-cover .ndxstudio-content-image-wrapper .ndxstudio-content-image > a,
							{{WRAPPER}} .ndxstudio-content-item-holder .ndxstudio-content-item .ndxstudio-content-elements-group.ndxstudio-media-image-overlay .ndxstudio-content-image-wrapper .ndxstudio-content-image > span, {{WRAPPER}} .ndxstudio-content-item-holder .ndxstudio-content-item .ndxstudio-content-elements-group.ndxstudio-media-image-overlay .ndxstudio-content-image-wrapper .ndxstudio-content-image > a' => 'height: {{SIZE}}{{UNIT}}; margin-top: auto; margin-bottom: auto;',

							'{{WRAPPER}} .ndxstudio-rc-template-stage-over .ndxstudio-content-item .ndxstudio-content-media-group .ndxstudio-content-image-wrapper' => 'font-size: {{SIZE}}{{UNIT}};'
						),
						'condition' => array ()
					),
					'margin' => array (
						'field_type' => 'margin',
						'selector' => array (
							'{{WRAPPER}} .ndxstudio-content-item .ndxstudio-content-image-wrapper' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
						),
						'condition' => array ()
					),
					'padding' => array (
						'field_type' => 'padding',
						'selector' => array (
							'{{WRAPPER}} .ndxstudio-content-item-holder .ndxstudio-content-item .ndxstudio-content-image-wrapper .ndxstudio-content-image > span, {{WRAPPER}} .ndxstudio-content-item-holder .ndxstudio-content-item .ndxstudio-content-image-wrapper .ndxstudio-content-image > a' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
						),
						'condition' => array ()
					),
					'border' => array (
						'field_type' => 'border',
						'selector' => '{{WRAPPER}} .ndxstudio-content-item-holder .ndxstudio-content-item .ndxstudio-content-image-wrapper .ndxstudio-content-image > span, {{WRAPPER}} .ndxstudio-content-item-holder .ndxstudio-content-item .ndxstudio-content-image-wrapper .ndxstudio-content-image > a',
						'condition' => array ()
					),
					'border_radius' => array (
						'field_type' => 'border_radius',
						'selector' => array (
							'{{WRAPPER}} .ndxstudio-content-item-holder .ndxstudio-content-item .ndxstudio-content-image-wrapper .ndxstudio-content-image > span, {{WRAPPER}} .ndxstudio-content-item-holder .ndxstudio-content-item .ndxstudio-content-image-wrapper .ndxstudio-content-image > a' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
						),
						'condition' => array ()
					),
					'box_shadow' => array (
						'field_type' => 'box_shadow',
						'selector' => '{{WRAPPER}} .ndxstudio-content-item-holder .ndxstudio-content-item .ndxstudio-content-image-wrapper .ndxstudio-content-image > span, {{WRAPPER}} .ndxstudio-content-item-holder .ndxstudio-content-item .ndxstudio-content-image-wrapper .ndxstudio-content-image > a',
						'condition' => array ()
					)
				)
			));

		// Icon
			$this->cc_style->get_style_controls($elementor_object, array (
				'slug' => 'icon',
				'title' => esc_html__( 'Icon', 'ndxstudio-elementor-addon' ),
				'styles' => array (
					'font_size' => array (
						'field_type' => 'font_size',
						'selector' => array (
							'{{WRAPPER}} .ndxstudio-content-item .ndxstudio-content-icon-wrapper .ndxstudio-content-icon span' => 'font-size: {{SIZE}}{{UNIT}};'
						),
						'condition' => array ()
					),
					'width' => array (
						'field_type' => 'width',
						'default' => array (
							'unit' => 'px'
						),
						'size_units' => array ( 'px' ),
						'range' => array (
							'px' => array (
								'min' => 10,
								'max' => 500,
							)
						),
						'selector' => array (
							'{{WRAPPER}} .ndxstudio-content-item .ndxstudio-content-icon-wrapper .ndxstudio-content-icon span' => 'width: {{SIZE}}{{UNIT}};'
						)
					),
					'height' => array (
						'field_type' => 'height',
						'default' => array (
							'unit' => 'px'
						),
						'size_units' => array ( 'px' ),
						'range' => array (
							'px' => array (
								'min' => 10,
								'max' => 500,
							)
						),
						'selector' => array (
							'{{WRAPPER}} .ndxstudio-content-item .ndxstudio-content-icon-wrapper .ndxstudio-content-icon span' => 'height: {{SIZE}}{{UNIT}};',

							'{{WRAPPER}} .ndxstudio-rc-template-default .ndxstudio-content-item .ndxstudio-content-media-group .ndxstudio-content-image-wrapper + .ndxstudio-content-icon-wrapper,
							{{WRAPPER}} .ndxstudio-rc-template-ico-boxed-overlap .ndxstudio-content-item .ndxstudio-content-detail-group .ndxstudio-content-group .ndxstudio-content-icon-wrapper,
							{{WRAPPER}} .ndxstudio-rc-template-ico-stage-over .ndxstudio-content-item .ndxstudio-content-media-group .ndxstudio-media-group .ndxstudio-content-icon-wrapper,
							{{WRAPPER}} .ndxstudio-rc-template-ico-side-overlap .ndxstudio-content-item .ndxstudio-content-media-group .ndxstudio-content-icon-wrapper' => 'font-size: {{SIZE}}{{UNIT}};',

							'{{WRAPPER}} .ndxstudio-rc-template-ico-boxed-overlap .ndxstudio-content-item' => 'margin-top: calc({{SIZE}}{{UNIT}} / 2);',

							'{{WRAPPER}} .ndxstudio-rc-template-ico-side-overlap .ndxstudio-content-item' => 'margin-left: calc({{SIZE}}{{UNIT}} / 2);',

							'{{WRAPPER}} .ndxstudio-rc-template-ico-side-overlap .ndxstudio-content-item .ndxstudio-content-media-group .ndxstudio-content-icon-wrapper' => 'margin-left: calc({{SIZE}}{{UNIT}} / -2);'
						)
					),
					'margin' => array (
						'field_type' => 'margin',
						'selector' => array (
							'{{WRAPPER}} .ndxstudio-content-item .ndxstudio-content-icon-wrapper' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
						),
						'condition' => array ()
					),
					'padding' => array (
						'field_type' => 'padding',
						'selector' => array (
							'{{WRAPPER}} .ndxstudio-content-item .ndxstudio-content-icon-wrapper' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
						),
						'condition' => array ()
					),
					'tabs_default' => array (
						'field_type' => 'tabs',
						'unique_key' => 'default',
						'tab_items' => array (
							'normal' => array (
								'title' => esc_html__( 'Normal', 'ndxstudio-elementor-addon' ),
								'styles' => array (
									'color' => array (
										'field_type' => 'color',
										'selector' => array (
											'{{WRAPPER}} .ndxstudio-content-item .ndxstudio-content-icon-wrapper .ndxstudio-content-icon span' => 'color: {{VALUE}};'
										),
										'condition' => array ()
									),
									'background' => array (
										'field_type' => 'background',
										'selector' => '{{WRAPPER}} .ndxstudio-content-item .ndxstudio-content-icon-wrapper .ndxstudio-content-icon span',
										'condition' => array ()
									),
									'border' => array (
										'field_type' => 'border',
										'selector' => '{{WRAPPER}} .ndxstudio-content-item .ndxstudio-content-icon-wrapper .ndxstudio-content-icon span',
										'condition' => array ()
									),
									'border_radius' => array (
										'field_type' => 'border_radius',
										'selector' => array (
											'{{WRAPPER}}  .ndxstudio-content-item .ndxstudio-content-icon-wrapper .ndxstudio-content-icon span' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
										),
										'condition' => array ()
									),
									'box_shadow' => array (
										'field_type' => 'box_shadow',
										'selector' => '{{WRAPPER}} .ndxstudio-content-item .ndxstudio-content-icon-wrapper .ndxstudio-content-icon span',
										'condition' => array ()
									)
								)
							),
							'hover' => array (
								'title' => esc_html__( 'Hover', 'ndxstudio-elementor-addon' ),
								'styles' => array (
									'color' => array (
										'field_type' => 'color',
										'selector' => array (
											'{{WRAPPER}} .ndxstudio-content-item:hover .ndxstudio-content-icon-wrapper .ndxstudio-content-icon span' => 'color: {{VALUE}};'
										),
										'condition' => array ()
									),
									'background' => array (
										'field_type' => 'background',
										'selector' => '{{WRAPPER}} .ndxstudio-content-item:hover .ndxstudio-content-icon-wrapper .ndxstudio-content-icon span',
										'condition' => array ()
									),
									'border' => array (
										'field_type' => 'border',
										'selector' => '{{WRAPPER}} .ndxstudio-content-item:hover .ndxstudio-content-icon-wrapper .ndxstudio-content-icon span',
										'condition' => array ()
									),
									'border_radius' => array (
										'field_type' => 'border_radius',
										'selector' => array (
											'{{WRAPPER}} .ndxstudio-content-item:hover .ndxstudio-content-icon-wrapper .ndxstudio-content-icon span' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
										),
										'condition' => array ()
									),
									'box_shadow' => array (
										'field_type' => 'box_shadow',
										'selector' => '{{WRAPPER}} .ndxstudio-content-item:hover .ndxstudio-content-icon-wrapper .ndxstudio-content-icon span',
										'condition' => array ()
									)
								)
							)
						)
					)
				)
			));

		// Description
			$this->cc_style->get_style_controls($elementor_object, array (
				'slug' => 'description',
				'title' => esc_html__( 'Description', 'ndxstudio-elementor-addon' ),
				'styles' => array (
					'typography' => array (
						'field_type' => 'typography',
						'selector' => '{{WRAPPER}} .ndxstudio-content-item .ndxstudio-content-description',
						'condition' => array ()
					),
					'alignment' => array (
						'field_type' => 'alignment',
						'selector' => array (
							'{{WRAPPER}} .ndxstudio-content-item .ndxstudio-content-description' => 'text-align: {{VALUE}}; justify-content: {{VALUE}}; justify-items: {{VALUE}};'
						),
						'condition' => array ()
					),
					'margin' => array (
						'field_type' => 'margin',
						'selector' => array (
							'{{WRAPPER}} .ndxstudio-content-item .ndxstudio-content-description' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
						),
						'condition' => array ()
					),
					'padding' => array (
						'field_type' => 'padding',
						'selector' => array (
							'{{WRAPPER}} .ndxstudio-content-item .ndxstudio-content-description' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
						),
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
											'{{WRAPPER}} .ndxstudio-content-item .ndxstudio-content-description' => 'color: {{VALUE}};'
										),
										'condition' => array ()
									),
									'background' => array (
										'field_type' => 'background',
										'selector' => '{{WRAPPER}} .ndxstudio-content-item .ndxstudio-content-description',
										'condition' => array ()
									),
									'border' => array (
										'field_type' => 'border',
										'selector' => '{{WRAPPER}} .ndxstudio-content-item .ndxstudio-content-description',
										'condition' => array ()
									),
									'border_radius' => array (
										'field_type' => 'border_radius',
										'selector' => array (
											'{{WRAPPER}} .ndxstudio-content-item .ndxstudio-content-description' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
										),
										'condition' => array ()
									),
									'box_shadow' => array (
										'field_type' => 'box_shadow',
										'selector' => '{{WRAPPER}} .ndxstudio-content-item .ndxstudio-content-description',
										'condition' => array ()
									)
								)
							),
							'hover' => array (
								'title' => esc_html__( 'Hover', 'ndxstudio-elementor-addon' ),
								'styles' => array (
									'color' => array (
										'field_type' => 'color',
										'selector' => array (
											'{{WRAPPER}} .ndxstudio-content-item:hover .ndxstudio-content-description' => 'color: {{VALUE}};'
										),
										'condition' => array ()
									),
									'background' => array (
										'field_type' => 'background',
										'selector' => '{{WRAPPER}} .ndxstudio-content-item:hover .ndxstudio-content-description',
										'condition' => array ()
									),
									'border' => array (
										'field_type' => 'border',
										'selector' => '{{WRAPPER}} .ndxstudio-content-item:hover .ndxstudio-content-description',
										'condition' => array ()
									),
									'border_radius' => array (
										'field_type' => 'border_radius',
										'selector' => array (
											'{{WRAPPER}} .ndxstudio-content-item:hover .ndxstudio-content-description' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
										),
										'condition' => array ()
									),
									'box_shadow' => array (
										'field_type' => 'box_shadow',
										'selector' => '{{WRAPPER}} .ndxstudio-content-item:hover .ndxstudio-content-description',
										'condition' => array ()
									)
								)
							)
						)
					)
				)
			));

		// Button
			$this->cc_style->get_style_controls($elementor_object, array (
				'slug' => 'button',
				'title' => esc_html__( 'Button', 'ndxstudio-elementor-addon' ),
				'styles' => array (
					'typography' => array (
						'field_type' => 'typography',
						'selector' => '{{WRAPPER}} .ndxstudio-content-item .ndxstudio-content-button > a',
						'condition' => array ()
					),
					'alignment' => array (
						'field_type' => 'alignment',
						'selector' => array (
							'{{WRAPPER}} .ndxstudio-content-item .ndxstudio-content-button' => 'text-align: {{VALUE}}; justify-content: {{VALUE}}; justify-items: {{VALUE}};'
						),
						'condition' => array ()
					),
					'margin' => array (
						'field_type' => 'margin',
						'selector' => array (
							'{{WRAPPER}} .ndxstudio-content-item .ndxstudio-content-button > a' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
						),
						'condition' => array ()
					),
					'padding' => array (
						'field_type' => 'padding',
						'selector' => array (
							'{{WRAPPER}} .ndxstudio-content-item .ndxstudio-content-button > a' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
						),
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
											'{{WRAPPER}} .ndxstudio-content-item .ndxstudio-content-button > a' => 'color: {{VALUE}};'
										),
										'condition' => array ()
									),
									'background' => array (
										'field_type' => 'background',
										'selector' => '{{WRAPPER}} .ndxstudio-content-item .ndxstudio-content-button > a',
										'condition' => array ()
									),
									'border' => array (
										'field_type' => 'border',
										'selector' => '{{WRAPPER}} .ndxstudio-content-item .ndxstudio-content-button > a',
										'condition' => array ()
									),
									'border_radius' => array (
										'field_type' => 'border_radius',
										'selector' => array (
											'{{WRAPPER}} .ndxstudio-content-item .ndxstudio-content-button > a' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
										),
										'condition' => array ()
									),
									'box_shadow' => array (
										'field_type' => 'box_shadow',
										'selector' => '{{WRAPPER}} .ndxstudio-content-item .ndxstudio-content-button > a',
										'condition' => array ()
									)
								)
							),
							'hover' => array (
								'title' => esc_html__( 'Hover', 'ndxstudio-elementor-addon' ),
								'styles' => array (
									'color' => array (
										'field_type' => 'color',
										'selector' => array (
											'{{WRAPPER}} .ndxstudio-content-item:hover .ndxstudio-content-button > a:focus, {{WRAPPER}} .ndxstudio-content-item:hover .ndxstudio-content-button > a:hover' => 'color: {{VALUE}};'
										),
										'condition' => array ()
									),
									'background' => array (
										'field_type' => 'background',
										'selector' => '{{WRAPPER}} .ndxstudio-content-item:hover .ndxstudio-content-button > a:focus, {{WRAPPER}} .ndxstudio-content-item:hover .ndxstudio-content-button > a:hover',
										'condition' => array ()
									),
									'border' => array (
										'field_type' => 'border',
										'selector' => '{{WRAPPER}} .ndxstudio-content-item:hover .ndxstudio-content-button > a:focus, {{WRAPPER}} .ndxstudio-content-item:hover .ndxstudio-content-button > a:hover',
										'condition' => array ()
									),
									'border_radius' => array (
										'field_type' => 'border_radius',
										'selector' => array (
											'{{WRAPPER}} .ndxstudio-content-item:hover .ndxstudio-content-button > a:focus, {{WRAPPER}} .ndxstudio-content-item:hover .ndxstudio-content-button > a:hover' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
										),
										'condition' => array ()
									),
									'box_shadow' => array (
										'field_type' => 'box_shadow',
										'selector' => '{{WRAPPER}} .ndxstudio-content-item:hover .ndxstudio-content-button > a:focus, {{WRAPPER}} .ndxstudio-content-item:hover .ndxstudio-content-button > a:hover',
										'condition' => array ()
									)
								)
							)
						)
					)
				)
			));

        // Separator
			$this->cc_style->get_style_controls($elementor_object, array (
				'slug' => 'separator',
				'title' => esc_html__( 'Separator', 'ndxstudio-elementor-addon' ),
				'styles' => array (
					'margin' => array (
						'field_type' => 'margin',
						'selector' => array (
							'{{WRAPPER}} .ndxstudio-content-item .ndxstudio-content-separator.separator-1 span' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
						),
						'condition' => array ()
					),
					'width' => array (
						'field_type' => 'width',
						'default' => array (
							'unit' => '%'
						),
						'size_units' => array ( '%', 'px' ),
						'range' => array (
							'%' => array (
								'min' => 0,
								'max' => 100,
							),
							'px' => array (
								'min' => 10,
								'max' => 500,
							)
						),
						'selector' => array (
							'{{WRAPPER}} .ndxstudio-content-item .ndxstudio-content-separator.separator-1 span' => 'width: {{SIZE}}{{UNIT}};'
						)
					),
					'height' => array (
						'field_type' => 'height',
						'default' => array (
							'unit' => 'px'
						),
						'size_units' => array ( '%', 'px' ),
						'range' => array (
							'%' => array (
								'min' => 0,
								'max' => 100,
							),
							'px' => array (
								'min' => 10,
								'max' => 500,
							)
						),
						'selector' => array (
							'{{WRAPPER}} .ndxstudio-content-item .ndxstudio-content-separator.separator-1 span' => 'height: {{SIZE}}{{UNIT}};'
						)
					),
					'tabs' => array (
						'field_type' => 'tabs',
						'tab_items' => array (
							'normal' => array (
								'title' => esc_html__( 'Normal', 'ndxstudio-elementor-addon' ),
								'styles' => array (
									'background' => array (
										'field_type' => 'background',
										'selector' => '{{WRAPPER}} .ndxstudio-content-item .ndxstudio-content-separator.separator-1 span',
										'condition' => array ()
									)
								)
							),
							'hover' => array (
								'title' => esc_html__( 'Hover', 'ndxstudio-elementor-addon' ),
								'styles' => array (
									'background' => array (
										'field_type' => 'background',
										'selector' => '{{WRAPPER}} .ndxstudio-content-item:hover .ndxstudio-content-separator.separator-1 span',
										'condition' => array ()
									)
								)
							)
						)
					)
				)
			));

		// Elements Group - Image
			$this->cc_style->get_style_controls($elementor_object, array (
				'slug' => 'group1_elementsgroup',
				'title' => esc_html__( 'Elements Group - Image', 'ndxstudio-elementor-addon' ),
				'styles' => array (
					'media_image_type' => array (
						'field_type' => 'media_image_type',
						'options' => array(
							'default' => esc_html__( 'Default', 'ndxstudio-elementor-addon' ),
							'cover' => esc_html__( 'Cover', 'ndxstudio-elementor-addon' ),
							'overlay' => esc_html__( 'Overlay', 'ndxstudio-elementor-addon' ),
						),
						'condition' => array (
							'template' => array ('default', 'custom-template')
						)
					),
					'alignment' => array (
						'field_type' => 'alignment',
						'selector' => array (
							'{{WRAPPER}} .ndxstudio-content-item .ndxstudio-content-elements-group.ndxstudio-media-group, {{WRAPPER}} .ndxstudio-content-item .ndxstudio-content-elements-group.ndxstudio-media-image-cover > .ndxstudio-media-image-cover-container, {{WRAPPER}} .ndxstudio-content-item .ndxstudio-content-elements-group.ndxstudio-media-image-overlay > .ndxstudio-media-image-overlay-container' => 'text-align: {{VALUE}}; justify-content: {{VALUE}}; justify-items: {{VALUE}};'
						),
						'condition' => array ()
					),
					'vertical_align_image_eg' => array (
						'field_type' => 'vertical_align',
						'unique_key' => 'image_eg',
						'label' => esc_html__( 'Vertical Position', 'ndxstudio-elementor-addon' ),
						'options' => array (
							'flex-start' => array (
								'title' => esc_html__( 'Top', 'ndxstudio-elementor-addon' ),
								'icon' => 'eicon-v-align-top',
							),
							'flex-end' => array (
								'title' => esc_html__( 'Bottom', 'ndxstudio-elementor-addon' ),
								'icon' => 'eicon-v-align-bottom',
							)
						),
						'default' => 'middle',
						'selector' => array (
							'{{WRAPPER}} .ndxstudio-content-item .ndxstudio-media-image-overlay > .ndxstudio-content-image-wrapper, {{WRAPPER}} .ndxstudio-content-item .ndxstudio-media-image-overlay > .ndxstudio-media-image-overlay-container, {{WRAPPER}} .ndxstudio-content-item .ndxstudio-media-image-cover > .ndxstudio-content-image-wrapper, {{WRAPPER}} .ndxstudio-content-item .ndxstudio-media-image-cover > .ndxstudio-media-image-cover-container' => 'align-content: {{VALUE}};',
						),
						'condition' => array (
							'media_image_type' => array ('cover', 'overlay')
						)
					),
					'margin' => array (
						'field_type' => 'margin',
						'selector' => array (
							'{{WRAPPER}} .ndxstudio-content-item .ndxstudio-content-elements-group.ndxstudio-media-group' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
						),
						'condition' => array ()
					),
					'padding' => array (
						'field_type' => 'padding',
						'selector' => array (
							'{{WRAPPER}} .ndxstudio-content-item .ndxstudio-content-elements-group.ndxstudio-media-group' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
						),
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
											'{{WRAPPER}} .ndxstudio-content-item .ndxstudio-content-elements-group.ndxstudio-media-group, {{WRAPPER}} .ndxstudio-content-item .ndxstudio-content-elements-group.ndxstudio-media-group .ndxstudio-content-title .ndxstudio-content-text, {{WRAPPER}} .ndxstudio-content-item .ndxstudio-content-elements-group.ndxstudio-media-group .ndxstudio-content-title .ndxstudio-content-text > a, {{WRAPPER}} .ndxstudio-content-item .ndxstudio-content-elements-group.ndxstudio-media-group .ndxstudio-content-subtitle, {{WRAPPER}} .ndxstudio-content-item:hover .ndxstudio-content-elements-group.ndxstudio-media-group .ndxstudio-social-icons-list li a, {{WRAPPER}} .ndxstudio-content-item .ndxstudio-content-elements-group.ndxstudio-media-group .ndxstudio-rating li span, {{WRAPPER}} .ndxstudio-content-item .ndxstudio-content-elements-group.ndxstudio-media-group ul li, {{WRAPPER}} .ndxstudio-content-item .ndxstudio-content-elements-group.ndxstudio-media-group span' => 'color: {{VALUE}};'
										),
										'condition' => array ()
									),
									'background' => array (
										'field_type' => 'background',
										'selector' => '{{WRAPPER}} .ndxstudio-content-item .ndxstudio-content-elements-group.ndxstudio-media-group:not(.ndxstudio-media-image-cover):not(.ndxstudio-media-image-overlay), {{WRAPPER}} .ndxstudio-content-item .ndxstudio-content-elements-group.ndxstudio-media-image-cover .ndxstudio-content-image-wrapper:before, {{WRAPPER}} .ndxstudio-content-item .ndxstudio-content-elements-group.ndxstudio-media-image-overlay .ndxstudio-content-image-wrapper:before, {{WRAPPER}} .ndxstudio-content-item .ndxstudio-content-elements-group.ndxstudio-media-image-cover .ndxstudio-content-image-wrapper:after, .ndxstudio-rc-template-minimal .ndxstudio-content-item .ndxstudio-content-media-group .ndxstudio-content-elements-group.ndxstudio-media-group:before, .ndxstudio-rc-template-ico-minimal .ndxstudio-content-item .ndxstudio-content-media-group .ndxstudio-content-elements-group.ndxstudio-media-group:before',
										'condition' => array ()
									),
									'border' => array (
										'field_type' => 'border',
										'selector' => '{{WRAPPER}} .ndxstudio-content-item .ndxstudio-content-elements-group.ndxstudio-media-group, .ndxstudio-rc-template-minimal .ndxstudio-content-item .ndxstudio-content-media-group .ndxstudio-content-elements-group.ndxstudio-media-group:before, .ndxstudio-rc-template-ico-minimal .ndxstudio-content-item .ndxstudio-content-media-group .ndxstudio-content-elements-group.ndxstudio-media-group:before',
										'condition' => array ()
									),
									'border_radius' => array (
										'field_type' => 'border_radius',
										'selector' => array (
											'{{WRAPPER}} .ndxstudio-content-item .ndxstudio-content-elements-group.ndxstudio-media-group' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
										),
										'condition' => array ()
									),
									'box_shadow' => array (
										'field_type' => 'box_shadow',
										'selector' => '{{WRAPPER}} .ndxstudio-content-item .ndxstudio-content-elements-group.ndxstudio-media-group, .ndxstudio-rc-template-minimal .ndxstudio-content-item .ndxstudio-content-media-group .ndxstudio-content-elements-group.ndxstudio-media-group:before, .ndxstudio-rc-template-ico-minimal .ndxstudio-content-item .ndxstudio-content-media-group .ndxstudio-content-elements-group.ndxstudio-media-group:before',
										'condition' => array ()
									)
								)
							),
							'hover' => array (
								'title' => esc_html__( 'Hover', 'ndxstudio-elementor-addon' ),
								'styles' => array (
									'color' => array (
										'field_type' => 'color',
										'selector' => array (
											'{{WRAPPER}} .ndxstudio-content-item:hover .ndxstudio-content-elements-group.ndxstudio-media-group, {{WRAPPER}} .ndxstudio-content-item:hover .ndxstudio-content-elements-group.ndxstudio-media-group .ndxstudio-content-title .ndxstudio-content-text, {{WRAPPER}} .ndxstudio-content-item:hover .ndxstudio-content-elements-group.ndxstudio-media-group .ndxstudio-content-title .ndxstudio-content-text > a, {{WRAPPER}} .ndxstudio-content-item:hover .ndxstudio-content-elements-group.ndxstudio-media-group .ndxstudio-content-subtitle, {{WRAPPER}} .ndxstudio-content-item:hover .ndxstudio-content-elements-group.ndxstudio-media-group .ndxstudio-social-icons-list li a:hover, {{WRAPPER}} .ndxstudio-content-item:hover .ndxstudio-content-elements-group.ndxstudio-media-group .ndxstudio-rating li span, {{WRAPPER}} .ndxstudio-content-item:hover .ndxstudio-content-elements-group.ndxstudio-media-group ul li, {{WRAPPER}} .ndxstudio-content-item:hover .ndxstudio-content-elements-group.ndxstudio-media-group span' => 'color: {{VALUE}};'
										),
										'condition' => array ()
									),
									'background' => array (
										'field_type' => 'background',
										'selector' => '{{WRAPPER}} .ndxstudio-content-item:hover .ndxstudio-content-elements-group.ndxstudio-media-group:not(.ndxstudio-media-image-cover):not(.ndxstudio-media-image-overlay), {{WRAPPER}} .ndxstudio-content-item:hover .ndxstudio-content-elements-group.ndxstudio-media-image-cover .ndxstudio-content-image-wrapper:before, {{WRAPPER}} .ndxstudio-content-item:hover .ndxstudio-content-elements-group.ndxstudio-media-image-overlay .ndxstudio-content-image-wrapper:before, {{WRAPPER}} .ndxstudio-content-item:hover .ndxstudio-content-elements-group.ndxstudio-media-image-cover .ndxstudio-content-image-wrapper:after, .ndxstudio-rc-template-minimal .ndxstudio-content-item .ndxstudio-content-media-group .ndxstudio-content-elements-group.ndxstudio-media-group:after, .ndxstudio-rc-template-ico-minimal .ndxstudio-content-item .ndxstudio-content-media-group .ndxstudio-content-elements-group.ndxstudio-media-group:after',
										'condition' => array ()
									),
									'border' => array (
										'field_type' => 'border',
										'selector' => '{{WRAPPER}} .ndxstudio-content-item:hover .ndxstudio-content-elements-group.ndxstudio-media-group, .ndxstudio-rc-template-minimal .ndxstudio-content-item .ndxstudio-content-media-group .ndxstudio-content-elements-group.ndxstudio-media-group:after, .ndxstudio-rc-template-ico-minimal .ndxstudio-content-item .ndxstudio-content-media-group .ndxstudio-content-elements-group.ndxstudio-media-group:after',
										'condition' => array ()
									),
									'border_radius' => array (
										'field_type' => 'border_radius',
										'selector' => array (
											'{{WRAPPER}} .ndxstudio-content-item:hover .ndxstudio-content-elements-group.ndxstudio-media-group' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
										),
										'condition' => array ()
									),
									'box_shadow' => array (
										'field_type' => 'box_shadow',
										'selector' => '{{WRAPPER}} .ndxstudio-content-item:hover .ndxstudio-content-elements-group.ndxstudio-media-group, .ndxstudio-rc-template-minimal .ndxstudio-content-item .ndxstudio-content-media-group .ndxstudio-content-elements-group.ndxstudio-media-group:after, .ndxstudio-rc-template-ico-minimal .ndxstudio-content-item .ndxstudio-content-media-group .ndxstudio-content-elements-group.ndxstudio-media-group:after',
										'condition' => array ()
									)
								)
							)
						)
					)
				)
			));

		// Elements Group - Content
			$this->cc_style->get_style_controls($elementor_object, array (
				'slug' => 'group2_elementsgroup',
				'title' => esc_html__( 'Elements Group - Content', 'ndxstudio-elementor-addon' ),
				'styles' => array (
					'alignment' => array (
						'field_type' => 'alignment',
						'selector' => array (
							'{{WRAPPER}} .ndxstudio-content-item .ndxstudio-content-elements-group.ndxstudio-content-group' => 'text-align: {{VALUE}}; justify-content: {{VALUE}}; justify-items: {{VALUE}};'
						),
						'condition' => array ()
					),
					'margin' => array (
						'field_type' => 'margin',
						'selector' => array (
							'{{WRAPPER}} .ndxstudio-content-item .ndxstudio-content-elements-group.ndxstudio-content-group' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
						),
						'condition' => array ()
					),
					'padding' => array (
						'field_type' => 'padding',
						'selector' => array (
							'{{WRAPPER}} .ndxstudio-content-item .ndxstudio-content-elements-group.ndxstudio-content-group' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
						),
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
											'{{WRAPPER}} .ndxstudio-content-item .ndxstudio-content-elements-group.ndxstudio-content-group, {{WRAPPER}} .ndxstudio-content-item .ndxstudio-content-elements-group.ndxstudio-content-group .ndxstudio-content-title .ndxstudio-content-text, {{WRAPPER}} .ndxstudio-content-item .ndxstudio-content-elements-group.ndxstudio-content-group .ndxstudio-content-title .ndxstudio-content-text > a, {{WRAPPER}} .ndxstudio-content-item .ndxstudio-content-elements-group.ndxstudio-content-group .ndxstudio-content-subtitle, {{WRAPPER}} .ndxstudio-content-item .ndxstudio-content-elements-group.ndxstudio-content-group .ndxstudio-social-icons-list li a, {{WRAPPER}} .ndxstudio-content-item .ndxstudio-content-elements-group.ndxstudio-content-group .ndxstudio-rating li span, {{WRAPPER}} .ndxstudio-content-item .ndxstudio-content-elements-group.ndxstudio-content-group ul li, {{WRAPPER}} .ndxstudio-content-item .ndxstudio-content-elements-group.ndxstudio-content-group span' => 'color: {{VALUE}};'
										),
										'condition' => array ()
									),
									'background' => array (
										'field_type' => 'background',
										'selector' => '{{WRAPPER}} .ndxstudio-content-item .ndxstudio-content-elements-group.ndxstudio-content-group',
										'condition' => array ()
									),
									'border' => array (
										'field_type' => 'border',
										'selector' => '{{WRAPPER}} .ndxstudio-content-item .ndxstudio-content-elements-group.ndxstudio-content-group',
										'condition' => array ()
									),
									'border_radius' => array (
										'field_type' => 'border_radius',
										'selector' => array (
											'{{WRAPPER}} .ndxstudio-content-item .ndxstudio-content-elements-group.ndxstudio-content-group' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
										),
										'condition' => array ()
									),
									'box_shadow' => array (
										'field_type' => 'box_shadow',
										'selector' => '{{WRAPPER}} .ndxstudio-content-item .ndxstudio-content-elements-group.ndxstudio-content-group',
										'condition' => array ()
									)
								)
							),
							'hover' => array (
								'title' => esc_html__( 'Hover', 'ndxstudio-elementor-addon' ),
								'styles' => array (
									'color' => array (
										'field_type' => 'color',
										'selector' => array (
											'{{WRAPPER}} .ndxstudio-content-item:hover .ndxstudio-content-elements-group.ndxstudio-content-group, {{WRAPPER}} .ndxstudio-content-item:hover .ndxstudio-content-elements-group.ndxstudio-content-group .ndxstudio-content-title .ndxstudio-content-text, {{WRAPPER}} .ndxstudio-content-item:hover .ndxstudio-content-elements-group.ndxstudio-content-group .ndxstudio-content-title .ndxstudio-content-text > a, {{WRAPPER}} .ndxstudio-content-item:hover .ndxstudio-content-elements-group.ndxstudio-content-group .ndxstudio-content-subtitle, {{WRAPPER}} .ndxstudio-content-item:hover .ndxstudio-content-elements-group.ndxstudio-content-group .ndxstudio-social-icons-list li a, {{WRAPPER}} .ndxstudio-content-item:hover .ndxstudio-content-elements-group.ndxstudio-content-group .ndxstudio-rating li span, {{WRAPPER}} .ndxstudio-content-item:hover .ndxstudio-content-elements-group.ndxstudio-content-group ul li, {{WRAPPER}} .ndxstudio-content-item:hover .ndxstudio-content-elements-group.ndxstudio-content-group span' => 'color: {{VALUE}};'
										),
										'condition' => array ()
									),
									'background' => array (
										'field_type' => 'background',
										'selector' => '{{WRAPPER}} .ndxstudio-content-item:hover .ndxstudio-content-elements-group.ndxstudio-content-group',
										'condition' => array ()
									),
									'border' => array (
										'field_type' => 'border',
										'selector' => '{{WRAPPER}} .ndxstudio-content-item:hover .ndxstudio-content-elements-group.ndxstudio-content-group',
										'condition' => array ()
									),
									'border_radius' => array (
										'field_type' => 'border_radius',
										'selector' => array (
											'{{WRAPPER}} .ndxstudio-content-item:hover .ndxstudio-content-elements-group.ndxstudio-content-group' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
										),
										'condition' => array ()
									),
									'box_shadow' => array (
										'field_type' => 'box_shadow',
										'selector' => '{{WRAPPER}} .ndxstudio-content-item:hover .ndxstudio-content-elements-group.ndxstudio-content-group',
										'condition' => array ()
									)
								)
							)
						)
					)
				)
			));

		// Carousel
		$this->cc_layout->get_carousel_style_controls($elementor_object, array ());

	}

	public function render_html($widget_object, $settings) {

		if($widget_object->widget_type != 'elementor') {
			return;
		}

		$output = '';

		if( count( $settings['item_contents'] ) > 0 ):

			$classes = array ();
			array_push($classes, 'ndxstudio-rc-template-'.$settings['template']);

			$settings['module_id'] = $widget_object->get_id();
			$settings['module_class'] = 'advanced-carousel';
			$settings['classes'] = $classes;
			$this->cc_layout->set_settings($settings);
			$settings['module_layout_class'] = $this->cc_layout->get_item_class();

			$output .= $this->cc_layout->get_wrapper_start();
				if($settings['template'] == 'custom-template') {

					$output .= $this->cc_repeater_contents->render_html($widget_object, $settings);

				} else if($settings['template'] == 'default') {

					$group1_content_position_elements = array(
						'image' => esc_html__( 'Image', 'ndxstudio-elementor-addon'),
						'icon'  => esc_html__( 'Icon', 'ndxstudio-elementor-addon')
					);
					$group1_element_group_content_position_elements = array();
					$group2_content_position_elements = array(
						'title_sub_title' => esc_html__( 'Title & Sub Title', 'ndxstudio-elementor-addon'),
						'description'     => esc_html__( 'Description', 'ndxstudio-elementor-addon'),
						'button'          => esc_html__( 'Button', 'ndxstudio-elementor-addon')
					);
					$group2_element_group_content_position_elements = array();

					$settings['group1_content_positions'] = ndxstudio_elementor_format_repeater_values($group1_content_position_elements);
					$settings['group1_element_group_content_positions'] = ndxstudio_elementor_format_repeater_values($group1_element_group_content_position_elements);
					$settings['group2_content_positions'] = ndxstudio_elementor_format_repeater_values($group2_content_position_elements);
					$settings['group2_element_group_content_positions'] = ndxstudio_elementor_format_repeater_values($group2_element_group_content_position_elements);

					if(!isset($settings['title_subtitle_position'])) {
						$settings['title_subtitle_position'] = 'below';
					}

					$output .= $this->cc_repeater_contents->render_html($widget_object, $settings);

				} else if($settings['template'] == 'standard') {

					$group1_content_position_elements = array(
						'elements_group'  => esc_html__( 'Elements Group', 'ndxstudio-elementor-addon')
					);
					$group1_element_group_content_position_elements = array(
						'image'           => esc_html__( 'Image', 'ndxstudio-elementor-addon'),
						'title' 		  => esc_html__( 'Title', 'ndxstudio-elementor-addon'),
					);
					$group2_content_position_elements = array(
						'elements_group'  => esc_html__( 'Elements Group', 'ndxstudio-elementor-addon')
					);
					$group2_element_group_content_position_elements = array(
						'sub_title' 	  => esc_html__( 'Sub Title', 'ndxstudio-elementor-addon'),
						'description'     => esc_html__( 'Description', 'ndxstudio-elementor-addon'),
						'button'          => esc_html__( 'Button', 'ndxstudio-elementor-addon')
					);

					$settings['group1_content_positions'] = ndxstudio_elementor_format_repeater_values($group1_content_position_elements);
					$settings['group1_element_group_content_positions'] = ndxstudio_elementor_format_repeater_values($group1_element_group_content_position_elements);
					$settings['group2_content_positions'] = ndxstudio_elementor_format_repeater_values($group2_content_position_elements);
					$settings['group2_element_group_content_positions'] = ndxstudio_elementor_format_repeater_values($group2_element_group_content_position_elements);

					if(!isset($settings['title_subtitle_position'])) {
						$settings['title_subtitle_position'] = 'below';
					}

					$output .= $this->cc_repeater_contents->render_html($widget_object, $settings);

				}
			$output .= $this->cc_layout->get_wrapper_end();

		else:
			$output .= '<div class="ndxstudio-advanced-carousel-container no-records">';
				$output .= esc_html__('No records found!', 'ndxstudio-elementor-addon');
			$output .= '</div>';
		endif;

		return $output;

	}

}

if( !function_exists( 'ndxstudio_widget_base_advanced_carousel' ) ) {
    function ndxstudio_widget_base_advanced_carousel() {
        return Ndxstudio_Widget_Base_Advanced_Carousel::instance();
    }
}