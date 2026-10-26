<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

class Ndxstudio_Widget_Base_Specifications {

	private static $_instance = null;

	private $cc_layout;
	private $cc_style;

	public static function instance() {
		if ( is_null( self::$_instance ) ) {
			self::$_instance = new self();
		}

		return self::$_instance;
	}

	function __construct() {

		// Initialize depandant class
		$this->cc_layout = new Ndxstudio_Common_Controls_Layout('both');
		$this->cc_style = new Ndxstudio_Common_Controls_Style();

	}

	public function name() {
		return 'ndxstudio-specifications';
	}

	public function title() {
		return esc_html__( 'Specifications', 'ndxstudio-elementor-addon' );
	}

	public function icon() {
		return 'ndxstudio-widget-icon';
	}

	public function init_styles() {
		return array_merge(
			$this->cc_layout->init_styles(),
			array (
				$this->name() =>  NDXSTUDIO_ELEMENTOR_ADDON_DIR_URL.'inc/widgets/specifications/assets/css/style.css'
			)
		);
	}

	public function init_inline_styles() {
		if(!\Elementor\Plugin::$instance->preview->is_preview_mode()) {
			return array (
				$this->name() => $this->cc_layout->get_column_css()
			);
		}
		return array ();
	}

	public function init_scripts() {
		return array_merge(
			$this->cc_layout->init_scripts(),
			array (
				$this->name() =>  NDXSTUDIO_ELEMENTOR_ADDON_DIR_URL.'inc/widgets/specifications/assets/js/script.js'
			)
		);
	}

	public function create_elementor_controls($elementor_object) {

		$elementor_object->start_controls_section( 'ndxstudio_section_content', array(
			'label' => esc_html__( 'Content', 'ndxstudio-elementor-addon'),
		) );

		$elementor_object->add_control( 'enable_spec_type',
			array(
				'label'   => esc_html__( 'Template', 'ndxstudio-elementor-addon' ),
				'type'    => Elementor\Controls_Manager::SELECT,
				'default' => 'ndxstudio_type_1',
				'options' => array(
					'ndxstudio_type_1'   => esc_html__( 'Type-1', 'ndxstudio-elementor-addon' ),
					'ndxstudio_type_2'   => esc_html__( 'Type-2', 'ndxstudio-elementor-addon' )
				)
			)
		);

		$repeater = new \Elementor\Repeater();

		$repeater->add_control( 'enable_swap_media', array(
			'label' => esc_html__( 'Icon to Image', 'ndxstudio-elementor-addon' ),
			'type' => \Elementor\Controls_Manager::SWITCHER,
			'frontend_available' => true,
			'default'            => '',
			'return_value'       => 'true'
		) );

		$repeater->add_control( 'icon', array(
			'label' => esc_html__( 'Icon', 'ndxstudio-elementor-addon' ),
			'type' => \Elementor\Controls_Manager::ICONS,
			'default' => array( 'value' => 'fas fa-star', 'library' => 'fa-solid', ),
			'condition' => array (
				'enable_swap_media!' => 'true',
			)
		) );

		$repeater->add_control( 'image', array (
			'label' => esc_html__( 'Image', 'ndxstudio-elementor-addon' ),
			'type' => \Elementor\Controls_Manager::MEDIA,
			'default' => array (
				'url' => \Elementor\Utils::get_placeholder_image_src(),
			),
			'condition' => array (
				'enable_swap_media' => 'true',
			)
		) );

		$repeater->add_control( 'title', array(
			'label'       => esc_html__( 'Title', 'ndxstudio-elementor-addon' ),
			'type'        => \Elementor\Controls_Manager::TEXT,
			'label_block' => true,
			'placeholder' => esc_html__( 'Title goes here', 'ndxstudio-elementor-addon' ),
			'condition'   => array ()
		) );

		$repeater->add_control( 'specification_title_tag', array(
			'label'   => esc_html__( 'Title Tag', 'ndxstudio-elementor-addon' ),
			'type'    => \Elementor\Controls_Manager::SELECT,
			'default' => 'h3',
			'options' => array(
				'h1' => 'H1',
				'h2' => 'H2',
				'h3' => 'H3',
				'h4' => 'H4',
				'h5' => 'H5',
				'h6' => 'H6',
				'div' => 'DIV',
				'span' => 'SPAN',
			)
		) );

		$repeater->add_control( 'sub_title', array(
			'label'       => esc_html__( 'Sub Title', 'ndxstudio-elementor-addon' ),
			'type'        => \Elementor\Controls_Manager::TEXT,
			'label_block' => true,
			'placeholder' => esc_html__( 'Sub title goes here', 'ndxstudio-elementor-addon' ),
			'condition'   => array ()
		) );

		$repeater->add_control( 'description', array(
			'label'       => esc_html__( 'Description', 'ndxstudio-elementor-addon' ),
			'type'        => \Elementor\Controls_Manager::TEXTAREA,
			'label_block' => true,
			'placeholder' => esc_html__( 'Item Description', 'ndxstudio-elementor-addon' ),
			'default'     => esc_html__( 'Sed ut perspiciatis unde omnis iste natus error sit, eaque ipsa quae ab illo inventore veritatis et quasi architecto beatae.', 'ndxstudio-elementor-addon' ),
			'condition'   => array()
		) );

		$repeater->add_control( 'button',array(
			'label'       => esc_html__( 'Button Text', 'ndxstudio-elementor-addon' ),
			'type'        => \Elementor\Controls_Manager::TEXT,
			'default'     => esc_html__('Click Here!', 'ndxstudio-elementor-addon'),
			'placeholder' => esc_html__('Click Here!', 'ndxstudio-elementor-addon')
		) );
		$repeater->add_control( 'button_link',array(
			'label'       => esc_html__( 'Button Link', 'ndxstudio-elementor-addon' ),
			'type'        => \Elementor\Controls_Manager::URL,
			'placeholder' => esc_html__( 'https://your-link.com', 'ndxstudio-elementor-addon' ),
			'default'     => array( 'url' => '#' ),
			'separator' => 'after'
		) );

		$repeater->add_control( 'enable_spec_alignment',
			array(
				'label'   => esc_html__( 'Spec Alignment', 'ndxstudio-elementor-addon' ),
				'type'    => Elementor\Controls_Manager::SELECT,
				'default' => 'item-block',
				'options' => array(
					'item-block'    => esc_html__( 'Item Block', 'ndxstudio-elementor-addon' ),
					'item-inline'   => esc_html__( 'Item Inline', 'ndxstudio-elementor-addon' )
				),
				'frontend_available' => true
			)
		);

		$repeater->start_controls_tabs('item_background_tabs');

			$repeater->start_controls_tab(
				'item_background_normal',
				array(
					'label' => esc_html__('Normal', 'ndxstudio-elementor-addon'),
				)
			);

				$repeater->add_group_control(
					\Elementor\Group_Control_Background::get_type(),
					array(
						'name' => 'item_background',
						'types' => array('classic', 'gradient'),
						'exclude' => array('image'),
						'selector' => '{{WRAPPER}} {{CURRENT_ITEM}}',
					)
				);

			$repeater->end_controls_tab();

			$repeater->start_controls_tab(
				'item_background_hover',
				array(
					'label' => esc_html__('Hover', 'ndxstudio-elementor-addon'),
				)
			);

				$repeater->add_group_control(
					\Elementor\Group_Control_Background::get_type(),
					array(
						'name' => 'item_hover_background',
						'types' => array('classic', 'gradient'),
						'exclude' => array('image'),
						'selector' => '{{WRAPPER}} {{CURRENT_ITEM}}:hover',
					)
				);

			$repeater->end_controls_tab();

		$repeater->end_controls_tabs();


		$repeater->add_control( 'enable_spec_one', array(
			'label' => esc_html__( 'Enable Spec One', 'ndxstudio-elementor-addon' ),
			'type' => \Elementor\Controls_Manager::SWITCHER,
			'frontend_available' => true,
			'default'            => '',
			'return_value'       => 'true'
		) );

		$repeater->add_control( 'specifications_1_item', array(
			'label'       => esc_html__( 'Specifications One', 'ndxstudio-elementor-addon' ),
			'type'        => \Elementor\Controls_Manager::TEXT,
			'label_block' => true,
			'placeholder' => esc_html__( 'Specifications item 1 goes here', 'ndxstudio-elementor-addon' ),
			'default'	  => esc_html__('Specifications Item One.', 'ndxstudio-elementor-addon'),
			'condition'   => array ( 'enable_spec_one' => 'true' )
		) );

		$repeater->add_control( 'specifications_1_link',array(
			'label'       => esc_html__( 'Specifications One Link', 'ndxstudio-elementor-addon' ),
			'type'        => \Elementor\Controls_Manager::URL,
			'placeholder' => esc_html__( 'https://your-link.com', 'ndxstudio-elementor-addon' ),
			'default'     => array( 'url' => '#' ),
			'condition'   => array( 'enable_spec_one' => 'true' ),
			'separator'   => 'after'
		) );

		$repeater->add_control( 'enable_spec_two', array(
			'label' => esc_html__( 'Enable Spec Two', 'ndxstudio-elementor-addon' ),
			'type' => \Elementor\Controls_Manager::SWITCHER,
			'frontend_available' => true,
			'default'            => '',
			'return_value'       => 'true'
		) );

		$repeater->add_control( 'specifications_2_item', array(
			'label'       => esc_html__( 'Specifications Two', 'ndxstudio-elementor-addon' ),
			'type'        => \Elementor\Controls_Manager::TEXT,
			'label_block' => true,
			'placeholder' => esc_html__( 'Specifications item 2 goes here', 'ndxstudio-elementor-addon' ),
			'default'	  => esc_html__('Specifications Item Two.', 'ndxstudio-elementor-addon'),
			'condition'   => array ( 'enable_spec_two' => 'true' )
		) );

		$repeater->add_control( 'specifications_2_link',array(
			'label'       => esc_html__( 'Specifications Two Link', 'ndxstudio-elementor-addon' ),
			'type'        => \Elementor\Controls_Manager::URL,
			'placeholder' => esc_html__( 'https://your-link.com', 'ndxstudio-elementor-addon' ),
			'default'     => array( 'url' => '#' ),
			'condition'   => array( 'enable_spec_two' => 'true' ),
			'separator'   => 'after'
		) );

		$repeater->add_control( 'enable_spec_three', array(
			'label' => esc_html__( 'Enable Spec Three', 'ndxstudio-elementor-addon' ),
			'type' => \Elementor\Controls_Manager::SWITCHER,
			'frontend_available' => true,
			'default'            => '',
			'return_value'       => 'true'
		) );

		$repeater->add_control( 'specifications_3_item', array(
			'label'       => esc_html__( 'Specifications Three', 'ndxstudio-elementor-addon' ),
			'type'        => \Elementor\Controls_Manager::TEXT,
			'label_block' => true,
			'placeholder' => esc_html__( 'Specifications item 1 goes here', 'ndxstudio-elementor-addon' ),
			'default'	  => esc_html__('Specifications Item Three.', 'ndxstudio-elementor-addon'),
			'condition'   => array ( 'enable_spec_three' => 'true' )
		) );

		$repeater->add_control( 'specifications_3_link',array(
			'label'       => esc_html__( 'Specifications Three Link', 'ndxstudio-elementor-addon' ),
			'type'        => \Elementor\Controls_Manager::URL,
			'placeholder' => esc_html__( 'https://your-link.com', 'ndxstudio-elementor-addon' ),
			'default'     => array( 'url' => '#' ),
			'condition'   => array( 'enable_spec_three' => 'true' ),
			'separator'   => 'after'
		) );

		$repeater->add_control( 'enable_spec_four', array(
			'label' => esc_html__( 'Enable Spec Four', 'ndxstudio-elementor-addon' ),
			'type' => \Elementor\Controls_Manager::SWITCHER,
			'frontend_available' => true,
			'default'            => '',
			'return_value'       => 'true'
		) );

		$repeater->add_control( 'specifications_4_item', array(
			'label'       => esc_html__( 'Specifications Four', 'ndxstudio-elementor-addon' ),
			'type'        => \Elementor\Controls_Manager::TEXT,
			'label_block' => true,
			'placeholder' => esc_html__( 'Specifications item 1 goes here', 'ndxstudio-elementor-addon' ),
			'default'	  => esc_html__('Specifications Item Four.', 'ndxstudio-elementor-addon'),
			'condition'   => array ( 'enable_spec_four' => 'true' )
		) );

		$repeater->add_control( 'specifications_4_link',array(
			'label'       => esc_html__( 'Specifications Four Link', 'ndxstudio-elementor-addon' ),
			'type'        => \Elementor\Controls_Manager::URL,
			'placeholder' => esc_html__( 'https://your-link.com', 'ndxstudio-elementor-addon' ),
			'default'     => array( 'url' => '#' ),
			'condition'   => array( 'enable_spec_four' => 'true' ),
			'separator'   => 'after'
		) );

		$elementor_object->add_control( 'contents', array(
			'type'        => \Elementor\Controls_Manager::REPEATER,
			'label'       => esc_html__('Contents', 'ndxstudio-elementor-addon'),
			'description' => esc_html__('Contents', 'ndxstudio-elementor-addon' ),
			'fields'      => $repeater->get_controls(),
			'default' => array (
				array (
					'title' => 'Title 1',
					'sub_title' => 'Sub title 1',
					'icon'   => array( 'value' => 'fas fa-star', 'library' => 'fa-solid' ),
					'description' => 'Lorem ipsum dolor sit amet, consectetur adipisicing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Excepteur sint occaecat cupidatat non proident, sunt in culpa qui officia deserunt mollit anim id est laborum.'
				),
				array (
					'title' => 'Title 2',
					'sub_title' => 'Sub title 2',
					'icon'   => array( 'value' => 'fas fa-star', 'library' => 'fa-solid' ),
					'description' => 'Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat. Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur.'
				),
				array (
					'title' => 'Title 3',
					'sub_title' => 'Sub title 3',
					'icon'   => array( 'value' => 'fas fa-star', 'library' => 'fa-solid' ),
					'description' => 'Excepteur sint occaecat cupidatat non proident, sunt in culpa qui officia deserunt mollit anim id est laborum. Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur.'
				)
			)
		) );

		$elementor_object->end_controls_section();

		$this->cc_layout->get_controls($elementor_object);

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
						'{{WRAPPER}} .ndxstudio-specification-block' => 'text-align: {{VALUE}}; justify-content: {{VALUE}}; justify-items: {{VALUE}};'
					),
					'condition' => array ()
				),
				'padding' => array (
					'field_type' => 'padding',
					'selector' => array (
						'{{WRAPPER}} .ndxstudio-specification-block' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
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
										'{{WRAPPER}} .ndxstudio-specification-block, {{WRAPPER}} .ndxstudio-specification-block .ndxstudio-content-title h5, {{WRAPPER}} .ndxstudio-specification-block .ndxstudio-content-title h5 > a, {{WRAPPER}} .ndxstudio-specification-block .ndxstudio-content-subtitle, {{WRAPPER}} .ndxstudio-specification-block .ndxstudio-social-icons-list li a, {{WRAPPER}} .ndxstudio-specification-block .ndxstudio-rating li span, {{WRAPPER}} .ndxstudio-specification-block ul li, {{WRAPPER}} .ndxstudio-specification-block span' => 'color: {{VALUE}};'
									),
									'condition' => array ()
								),
								'background' => array (
									'field_type' => 'background',
									'selector' => '{{WRAPPER}} .ndxstudio-specification-block, {{WRAPPER}} .ndxstudio-specification-block > div.ndxstudio-content-detail-group:after',
									'condition' => array ()
								),
								'background_overlay' => array (
									'field_type' => 'background_overlay',
									'selector' => '{{WRAPPER}} .ndxstudio-specification-block > div.ndxstudio-content-detail-group',
									'condition' => array ()
								),
								'border' => array (
									'field_type' => 'border',
									'selector' => '{{WRAPPER}} .ndxstudio-specification-block > div.ndxstudio-content-detail-group:after',
									'condition' => array ()
								),
								'border_radius' => array (
									'field_type' => 'border_radius',
									'selector' => array (
										'{{WRAPPER}} .ndxstudio-specification-block' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
									),
									'condition' => array ()
								),
								'box_shadow' => array (
									'field_type' => 'box_shadow',
									'selector' => '{{WRAPPER}} .ndxstudio-specification-block:hover > div.ndxstudio-content-detail-group:after,
												   {{WRAPPER}} .ndxstudio-active .ndxstudio-specification-block > div.ndxstudio-content-detail-group:after',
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
										'{{WRAPPER}} .ndxstudio-specification-block:hover, {{WRAPPER}} .ndxstudio-specification-block:hover .ndxstudio-content-title h5, {{WRAPPER}} .ndxstudio-specification-block:hover .ndxstudio-content-title h5 > a, {{WRAPPER}} .ndxstudio-specification-block:hover .ndxstudio-content-subtitle, {{WRAPPER}} .ndxstudio-specification-block:hover .ndxstudio-social-icons-list li a, {{WRAPPER}} .ndxstudio-specification-block:hover .ndxstudio-rating li span, {{WRAPPER}} .ndxstudio-specification-block:hover ul li, {{WRAPPER}} .ndxstudio-specification-block:hover span' => 'color: {{VALUE}};'
									),
									'condition' => array ()
								),
								'background' => array (
									'field_type' => 'background',
									'selector' => '{{WRAPPER}} .ndxstudio-specification-block:hover',
									'condition' => array ()
								),
								'background_overlay' => array (
									'field_type' => 'background_overlay',
									'selector' => '{{WRAPPER}} .ndxstudio-specification-block:hover > div.ndxstudio-content-detail-group',
									'condition' => array ()
								),
								'border' => array (
									'field_type' => 'border',
									'selector' => '{{WRAPPER}} .ndxstudio-specification-block:hover',
									'condition' => array ()
								),
								'border_radius' => array (
									'field_type' => 'border_radius',
									'selector' => array (
										'{{WRAPPER}} .ndxstudio-specification-block:hover' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
									),
									'condition' => array ()
								),
								'box_shadow' => array (
									'field_type' => 'box_shadow',
									'selector' => '{{WRAPPER}} .ndxstudio-specification-block:hover',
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
					'selector' => '{{WRAPPER}} .ndxstudio-specification-block .ndxstudio-content-title .ndxstudio-title-clone',
					'condition' => array ()
				),
				'margin' => array (
					'field_type' => 'margin',
					'selector' => array (
                        '{{WRAPPER}} .ndxstudio-specification-block .ndxstudio-content-title' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                    ),
					'condition' => array ()
				),
				'color' => array (
					'field_type' => 'color',
					'selector' => array (
						'{{WRAPPER}} .ndxstudio-specification-block .ndxstudio-content-title, 
						 {{WRAPPER}} .ndxstudio-specification-block .ndxstudio-content-title .ndxstudio-title-clone' => 'color: {{VALUE}};'
					),
					'condition' => array ()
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
					'selector' => '{{WRAPPER}} .ndxstudio-specification-block .ndxstudio-content-subtitle',
					'condition' => array ()
				),
				'color' => array (
					'field_type' => 'color',
					'selector' => array (
						'{{WRAPPER}} .ndxstudio-specification-block .ndxstudio-content-subtitle' => 'color: {{VALUE}};'
					),
					'condition' => array ()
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
					'selector' => '{{WRAPPER}} .ndxstudio-specification-block .ndxstudio-content-description',
					'condition' => array ()
				),
				'margin' => array (
					'field_type' => 'margin',
					'selector' => array (
                        '{{WRAPPER}} .ndxstudio-specification-block .ndxstudio-content-description' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                    ),
					'condition' => array ()
				),
				'padding' => array (
					'field_type' => 'padding',
					'selector' => array (
						'{{WRAPPER}} .ndxstudio-specification-block .ndxstudio-content-description' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
					),
					'condition' => array ()
				),
				'color' => array (
					'field_type' => 'color',
					'selector' => array (
						'{{WRAPPER}} .ndxstudio-specification-block .ndxstudio-content-description' => 'color: {{VALUE}};'
					),
					'condition' => array ()
				)
			)
		));

		// Image
		$this->cc_style->get_style_controls($elementor_object, array(
			'slug' => 'image',
			'title' => esc_html__('Image', 'ndxstudio-elementor-addon'),
			'styles' => array(
				'alignment' => array(
					'field_type' => 'alignment',
					'selector' => array(
						'{{WRAPPER}} .ndxstudio-specification-block .ndxstudio-content-image-wrapper, 
						{{WRAPPER}} .ndxstudio-specification-block .ndxstudio-content-image-wrapper .ndxstudio-content-image' => 'text-align: {{VALUE}}; justify-content: {{VALUE}}; justify-items: {{VALUE}};'
					),
					'condition' => array()
				),
				'width' => array(
					'field_type' => 'width',
					'selector' => array(
						'{{WRAPPER}} .ndxstudio-specification-block .ndxstudio-content-image-wrapper .ndxstudio-content-image, 
						{{WRAPPER}} .ndxstudio-specification-block .ndxstudio-content-image-wrapper .ndxstudio-content-image > a' => 'width: {{SIZE}}{{UNIT}};'
					),
					'condition' => array()
				),
				'height' => array(
					'field_type' => 'height',
					'selector' => array(
						'{{WRAPPER}} .ndxstudio-specification-block .ndxstudio-content-image-wrapper .ndxstudio-content-image, 
						{{WRAPPER}} .ndxstudio-specification-block .ndxstudio-content-image-wrapper .ndxstudio-content-image > a' => 'height: {{SIZE}}{{UNIT}};'
					),
					'condition' => array()
				),
				'margin' => array(
					'field_type' => 'margin',
					'selector' => array(
						'{{WRAPPER}} .ndxstudio-specification-block .ndxstudio-content-image-wrapper' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
					),
					'condition' => array()
				),
				'padding' => array(
					'field_type' => 'padding',
					'selector' => array(
						'{{WRAPPER}} .ndxstudio-specification-block .ndxstudio-content-image-wrapper .ndxstudio-content-image, 
						{{WRAPPER}} .ndxstudio-specification-block .ndxstudio-content-image-wrapper .ndxstudio-content-image > a' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
					),
					'condition' => array()
				),
				'border' => array(
					'field_type' => 'border',
					'selector' => '{{WRAPPER}} .ndxstudio-specification-block .ndxstudio-content-image-wrapper .ndxstudio-content-image, 
								{{WRAPPER}} .ndxstudio-specification-block .ndxstudio-content-image-wrapper .ndxstudio-content-image > a',
					'condition' => array()
				),
				'border_radius' => array(
					'field_type' => 'border_radius',
					'selector' => array(
						'{{WRAPPER}} .ndxstudio-specification-block .ndxstudio-content-image-wrapper .ndxstudio-content-image, 
						{{WRAPPER}} .ndxstudio-specification-block .ndxstudio-content-image-wrapper .ndxstudio-content-image > a' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
					),
					'condition' => array()
				),
				'box_shadow' => array(
					'field_type' => 'box_shadow',
					'selector' => '{{WRAPPER}} .ndxstudio-specification-block .ndxstudio-content-image-wrapper .ndxstudio-content-image, 
								{{WRAPPER}} .ndxstudio-specification-block .ndxstudio-content-image-wrapper .ndxstudio-content-image > a',
					'condition' => array()
				)
			)
		));

		// Icon
		$this->cc_style->get_style_controls($elementor_object, array(
			'slug' => 'icon',
			'title' => esc_html__('Icon', 'ndxstudio-elementor-addon'),
			'styles' => array(
				'font_size' => array(
					'field_type' => 'font_size',
					'selector' => array(
						'{{WRAPPER}} .ndxstudio-specification-block .ndxstudio-content-icon-wrapper .ndxstudio-content-icon .ndxstudio-spec-icon' => 'font-size: {{SIZE}}{{UNIT}};'
					),
					'condition' => array()
				),
				'width' => array(
					'field_type' => 'width',
					'default' => array('unit' => 'px'),
					'size_units' => array('px'),
					'range' => array('px' => array('min' => 10, 'max' => 500)),
					'selector' => array(
						'{{WRAPPER}} .ndxstudio-specification-block .ndxstudio-content-icon-wrapper .ndxstudio-content-icon .ndxstudio-spec-icon' => 'width: {{SIZE}}{{UNIT}};'
					)
				),
				'height' => array(
					'field_type' => 'height',
					'default' => array('unit' => 'px'),
					'size_units' => array('px'),
					'range' => array('px' => array('min' => 10, 'max' => 500)),
					'selector' => array(
						'{{WRAPPER}} .ndxstudio-specification-block .ndxstudio-content-icon-wrapper .ndxstudio-content-icon .ndxstudio-spec-icon' => 'height: {{SIZE}}{{UNIT}};'
					)
				),
				'margin' => array(
					'field_type' => 'margin',
					'selector' => array(
						'{{WRAPPER}} .ndxstudio-specification-block .ndxstudio-content-icon-wrapper' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
					),
					'condition' => array()
				),
				'padding' => array(
					'field_type' => 'padding',
					'selector' => array(
						'{{WRAPPER}} .ndxstudio-specification-block .ndxstudio-content-icon-wrapper' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
					),
					'condition' => array()
				),
				'tabs_default' => array(
					'field_type' => 'tabs',
					'unique_key' => 'default',
					'tab_items' => array(
						'normal' => array(
							'title' => esc_html__('Normal', 'ndxstudio-elementor-addon'),
							'styles' => array(
								'color' => array(
									'field_type' => 'color',
									'selector' => array(
										'{{WRAPPER}} .ndxstudio-specification-block .ndxstudio-content-icon-wrapper .ndxstudio-content-icon .ndxstudio-spec-icon' => 'color: {{VALUE}};',
										'{{WRAPPER}} .ndxstudio-specification-block .ndxstudio-content-icon-wrapper .ndxstudio-content-icon svg' => 'fill: {{VALUE}};',
									),
									'condition' => array()
								),
								'background' => array(
									'field_type' => 'background',
									'selector' => '{{WRAPPER}} .ndxstudio-specification-block .ndxstudio-content-icon-wrapper .ndxstudio-content-icon',
									'condition' => array()
								),
								'border' => array(
									'field_type' => 'border',
									'selector' => '{{WRAPPER}} .ndxstudio-specification-block .ndxstudio-content-icon-wrapper .ndxstudio-content-icon',
									'condition' => array()
								),
								'border_radius' => array(
									'field_type' => 'border_radius',
									'selector' => array(
										'{{WRAPPER}} .ndxstudio-specification-block .ndxstudio-content-icon-wrapper .ndxstudio-content-icon' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};'
									),
									'condition' => array()
								),
								'box_shadow' => array(
									'field_type' => 'box_shadow',
									'selector' => '{{WRAPPER}} .ndxstudio-specification-block .ndxstudio-content-icon-wrapper .ndxstudio-content-icon',
									'condition' => array()
								)
							)
						),
						'hover' => array(
							'title' => esc_html__('Hover', 'ndxstudio-elementor-addon'),
							'styles' => array(
								'color' => array(
									'field_type' => 'color',
									'selector' => array(
										'{{WRAPPER}} .ndxstudio-specification-block:hover .ndxstudio-content-icon-wrapper .ndxstudio-content-icon .ndxstudio-spec-icon' => 'color: {{VALUE}};',
										'{{WRAPPER}} .ndxstudio-specification-block:hover .ndxstudio-content-icon-wrapper .ndxstudio-content-icon svg' => 'fill: {{VALUE}};',
									),
									'condition' => array()
								),
								'background' => array(
									'field_type' => 'background',
									'selector' => '{{WRAPPER}} .ndxstudio-specification-block:hover .ndxstudio-content-icon-wrapper .ndxstudio-content-icon',
									'condition' => array()
								),
								'border' => array(
									'field_type' => 'border',
									'selector' => '{{WRAPPER}} .ndxstudio-specification-block:hover .ndxstudio-content-icon-wrapper .ndxstudio-content-icon',
									'condition' => array()
								),
								'border_radius' => array(
									'field_type' => 'border_radius',
									'selector' => array(
										'{{WRAPPER}} .ndxstudio-specification-block:hover .ndxstudio-content-icon-wrapper .ndxstudio-content-icon' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};'
									),
									'condition' => array()
								),
								'box_shadow' => array(
									'field_type' => 'box_shadow',
									'selector' => '{{WRAPPER}} .ndxstudio-specification-block:hover .ndxstudio-content-icon-wrapper .ndxstudio-content-icon',
									'condition' => array()
								)
							)
						)
					)
				)
			)
		));

		// Specifications Items
		$this->cc_style->get_style_controls($elementor_object, array (
			'slug' => 'specifications_item',
			'title' => esc_html__( 'Specifications Item', 'ndxstudio-elementor-addon' ),
			'styles' => array (
				'typography' => array (
					'field_type' => 'typography',
					'selector' => '{{WRAPPER}} .ndxstudio-specification-block .ndxstudio-content-spec-group .ndxstudio-content-spec-items',
					'condition' => array ()
				),
				'margin' => array (
					'field_type' => 'margin',
					'selector' => array (
                        '{{WRAPPER}} .ndxstudio-specification-block .ndxstudio-content-spec-group .ndxstudio-content-spec-items' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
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
										'{{WRAPPER}} .ndxstudio-specification-block .ndxstudio-content-spec-group .ndxstudio-content-spec-items, 
										 {{WRAPPER}} .ndxstudio-specification-block .ndxstudio-content-spec-group .ndxstudio-content-spec-items > a' => 'color: {{VALUE}};'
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
										 '{{WRAPPER}} .ndxstudio-specification-block .ndxstudio-content-spec-group .ndxstudio-content-spec-items > a:hover' => 'color: {{VALUE}};'
									),
									'condition' => array ()
								),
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
					'selector' => '{{WRAPPER}} .ndxstudio-specification-block .ndxstudio-content-button > a',
					'condition' => array ()
				),
				'margin' => array (
					'field_type' => 'margin',
					'selector' => array (
                        '{{WRAPPER}} .ndxstudio-specification-block .ndxstudio-content-button' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                    ),
					'condition' => array ()
				),
				'padding' => array (
					'field_type' => 'padding',
					'selector' => array (
						'{{WRAPPER}} .ndxstudio-specification-block .ndxstudio-content-button > a' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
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
										'{{WRAPPER}} .ndxstudio-specification-block .ndxstudio-content-button > a' => 'color: {{VALUE}};'
									),
									'condition' => array ()
								),
								'background' => array (
									'field_type' => 'background',
									'selector' => '{{WRAPPER}} .ndxstudio-specification-block .ndxstudio-content-button > a',
									'condition' => array ()
								),
								'border' => array (
									'field_type' => 'border',
									'selector' => '{{WRAPPER}} .ndxstudio-specification-block .ndxstudio-content-button > a',
									'condition' => array ()
								),
								'border_radius' => array (
									'field_type' => 'border_radius',
									'selector' => array (
										'{{WRAPPER}} .ndxstudio-specification-block .ndxstudio-content-button > a' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
									),
									'condition' => array ()
								),
								'box_shadow' => array (
									'field_type' => 'box_shadow',
									'selector' => '{{WRAPPER}} .ndxstudio-specification-block .ndxstudio-content-button > a',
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
										'{{WRAPPER}} .ndxstudio-specification-block .ndxstudio-content-button > a:focus, 
										 {{WRAPPER}} .ndxstudio-specification-block .ndxstudio-content-button > a:hover' => 'color: {{VALUE}};'
									),
									'condition' => array ()
								),
								'background' => array (
									'field_type' => 'background',
									'selector' => '{{WRAPPER}} .ndxstudio-specification-block .ndxstudio-content-button > a:focus, 
									 			   {{WRAPPER}} .ndxstudio-specification-block .ndxstudio-content-button > a:hover',
									'condition' => array ()
								),
								'border' => array (
									'field_type' => 'border',
									'selector' => '{{WRAPPER}} .ndxstudio-specification-block .ndxstudio-content-button > a:focus, 
									               {{WRAPPER}} .ndxstudio-specification-block .ndxstudio-content-button > a:hover',
									'condition' => array ()
								),
								'border_radius' => array (
									'field_type' => 'border_radius',
									'selector' => array (
										'{{WRAPPER}} .ndxstudio-specification-block .ndxstudio-content-button > a:focus, 
										 {{WRAPPER}} .ndxstudio-specification-block .ndxstudio-content-button > a:hover' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
									),
									'condition' => array ()
								),
								'box_shadow' => array (
									'field_type' => 'box_shadow',
									'selector' => '{{WRAPPER}} .ndxstudio-specification-block .ndxstudio-content-button > a:focus, 
									 			   {{WRAPPER}} .ndxstudio-specification-block .ndxstudio-content-button > a:hover',
									'condition' => array ()
								)
							)
						)
					)
				)
			)
		));

		// Carousel
        $this->cc_layout->get_carousel_style_controls($elementor_object, array ('layout' => 'carousel'));

	}

	public function render_html($widget_object, $settings) {

		if($widget_object->widget_type != 'elementor') {
			return;
		}
		
		$output = '';
		$classes = array ();

        $settings['module_id'] = $widget_object->get_id();
        $settings['module_class'] = 'specifications';
        $settings['classes'] = $classes;
		$this->cc_layout->set_settings($settings);
        $module_layout_class_value = $this->cc_layout->get_item_class();
		$module_layout_class = !empty($module_layout_class_value) ? $module_layout_class_value : 'ndxstudio-specification-wrapper';

		if( count( $settings['contents'] ) > 0 ):
			$output .= $this->cc_layout->get_wrapper_start();
			foreach( $settings['contents'] as $key => $item ) {

				$output .= '<div class="'.esc_attr($module_layout_class).'">';
					$output .= '<div class="ndxstudio-content-item elementor-repeater-item-'.esc_attr($item['_id']).'">';
						$output .= '<div class="ndxstudio-specification-block '.esc_attr($settings['enable_spec_type']).'">';

							if( (isset($item['image']['url']) && !empty($item['image']['url'])) ) {
								$output .= '<div class="ndxstudio-content-image-wrapper ">';
									$output .= '<div class="ndxstudio-content-image">';
										$image_setting = array ();
										$image_setting['image'] = $item['image'];
										$image_setting['image_size'] = 'full';
										$image_setting['image_custom_dimension'] = isset($item['image_custom_dimension']) ? $item['image_custom_dimension'] : array ();
										$output .= '<a href="'.esc_url( $item['button_link']['url'] ).'" target="_blank" rel="nofollow">';
											$output .= \Elementor\Group_Control_Image_Size::get_attachment_image_html( $image_setting );
										$output .= '</a>';
									$output .= '</div>';
								$output .= '</div>';
							} elseif (isset($item['icon']['value']) && !empty($item['icon']['value'])) {
								$output .= '<div class="ndxstudio-content-icon-wrapper">';
									$output .= '<div class="ndxstudio-content-icon">';
											ob_start();
											\Elementor\Icons_Manager::render_icon( $item['icon'], [ 'aria-hidden' => 'true', 'class' => 'ndxstudio-spec-icon' ] );
											$output .= ob_get_clean();
									$output .= '</div>';
								$output .= '</div>';
							}

							$output .= '<div class="ndxstudio-content-detail-group">';
								if( (isset($item['title']) && !empty($item['title'])) ):
									$tag = !empty($item['specification_title_tag']) ? $item['specification_title_tag'] : 'h4';
									$output .= '<div class="ndxstudio-content-title"><'.$tag.' class="ndxstudio-title-clone">';
										$output .= esc_html($item['title']);
									$output .= '</'.$tag.'></div>';
								endif;
								if( (isset($item['sub_title']) && !empty($item['sub_title'])) ):
									$output .= '<div class="ndxstudio-content-subtitle">'.esc_html($item['sub_title']).'</div>';
								endif;
								if( (isset($item['description']) && !empty($item['description'])) ):
									$output .= '<div class="ndxstudio-content-description">'.esc_html($item['description']).'</div>';
								endif;

								if( !empty($item['specifications_1_item']) || !empty($item['specifications_2_item']) || !empty($item['specifications_3_item']) || !empty($item['specifications_4_item']) ) {
									$output .= '<div class="ndxstudio-content-spec-group '.$item['enable_spec_alignment'].'">';
										if( isset($item['specifications_1_item']) && !empty($item['specifications_1_item']) ) {
											$output .= '<div class="ndxstudio-content-spec-items">';
												if( isset($item['specifications_1_link']['url']) && !empty($item['specifications_1_link']['url']) ) {
													$output .= '<a href="'. esc_url($item['specifications_1_link']['url']) .'" target="_blank" rel="nofollow">'. esc_html($item['specifications_1_item']) .'</a>';
												} else {
													$output .= esc_html($item['specifications_1_item']);
												}
											$output .= '</div>';
										}
										if( isset($item['specifications_2_item']) && !empty($item['specifications_2_item']) ) {
											$output .= '<div class="ndxstudio-content-spec-items">';
												if( isset($item['specifications_2_link']['url']) && !empty($item['specifications_2_link']['url']) ) {
													$output .= '<a href="'. esc_url($item['specifications_2_link']['url']) .'" target="_blank" rel="nofollow">'. esc_html($item['specifications_2_item']) .'</a>';
												} else {
													$output .= esc_html($item['specifications_2_item']);
												}
											$output .= '</div>';
										}
										if( isset($item['specifications_3_item']) && !empty($item['specifications_3_item']) ) {
											$output .= '<div class="ndxstudio-content-spec-items">';
												if( isset($item['specifications_3_link']['url']) && !empty($item['specifications_3_link']['url']) ) {
													$output .= '<a href="'. esc_url($item['specifications_3_link']['url']) .'" target="_blank" rel="nofollow">'. esc_html($item['specifications_3_item']) .'</a>';
												} else {
													$output .= esc_html($item['specifications_3_item']);
												}
											$output .= '</div>';
										}
										if( isset($item['specifications_4_item']) && !empty($item['specifications_4_item']) ) {
											$output .= '<div class="ndxstudio-content-spec-items">';
												if( isset($item['specifications_4_link']['url']) && !empty($item['specifications_4_link']['url']) ) {
													$output .= '<a href="'. esc_url($item['specifications_4_link']['url']) .'" target="_blank" rel="nofollow">'. esc_html($item['specifications_4_item']) .'</a>';
												} else {
													$output .= esc_html($item['specifications_4_item']);
												}
											$output .= '</div>';
										}
									$output .= '</div>';
								}
								
								if( !empty( $item['button_link']['url'] ) && !empty( $item['button'] ) ){
									$output .= '<div class="ndxstudio-content-button ndxstudio-button-clone">';
										$target = ( $item['button_link']['is_external'] == 'on' ) ? ' target="_blank" ' : '';
										$nofollow = ( $item['button_link']['nofollow'] == 'on' ) ? 'rel="nofollow" ' : '';
										$output .= '<a href="'.esc_url( $item['button_link']['url'] ).'"'. $target . $nofollow.'>'. esc_html( $item['button'] ) .'</a>';
									$output .= '</div>';		
								}

							$output .= '</div>';
						$output .= '</div>';
					$output .= '</div>';

				$output .= '</div>';

			}

			$output .= $this->cc_layout->get_column_edit_mode_css();
            $output .= $this->cc_layout->get_wrapper_end();

		else:
			$output .= '<div class="ndxstudio-specifications-container no-records">';
				$output .= esc_html__('No records found!', 'ndxstudio-elementor-addon');
			$output .= '</div>';
		endif;

		return $output;

	}

}

if( !function_exists( 'ndxstudio_widget_base_specifications' ) ) {
    function ndxstudio_widget_base_specifications() {
        return Ndxstudio_Widget_Base_Specifications::instance();
    }
}