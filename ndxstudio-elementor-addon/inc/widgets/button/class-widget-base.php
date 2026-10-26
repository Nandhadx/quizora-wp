<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

class Ndxstudio_Widget_Base_Button {

	private static $_instance = null;

	private $cc_style;

	public static function instance() {
		if ( is_null( self::$_instance ) ) {
			self::$_instance = new self();
		}

		return self::$_instance;
	}

	function __construct() {

		// Initialize depandant class
			$this->cc_style = new Ndxstudio_Common_Controls_Style();

	}

	public function name() {
		return 'ndxstudio-button';
	}

	public function title() {
		return esc_html__( 'Button', 'ndxstudio-elementor-addon' );
	}

	public function icon() {
		return 'ndxstudio-widget-icon';
	}

	public function init_styles() {
		return array (
				$this->name() =>  NDXSTUDIO_ELEMENTOR_ADDON_DIR_URL.'inc/widgets/button/assets/css/style.css'
			);
	}

	public function init_inline_styles() {
		return array ();
	}

	public function init_scripts() {
		return array (
			$this->name() =>  NDXSTUDIO_ELEMENTOR_ADDON_DIR_URL.'inc/widgets/button/assets/js/script.js'
		);
	}

	public function create_elementor_controls($elementor_object) {

		$elementor_object->start_controls_section( 'ndxstudio_section_content', array(
			'label' => esc_html__( 'Content', 'ndxstudio-elementor-addon'),
		));

			$elementor_object->add_control( 'text', array(
				'label'       => esc_html__( 'Text', 'ndxstudio-elementor-addon' ),
				'type'        => \Elementor\Controls_Manager::TEXT,
				'default'     => esc_html__( 'Click Here', 'ndxstudio-elementor-addon' ),
				'placeholder' => esc_html__( 'Your button title goes here', 'ndxstudio-elementor-addon' ),
			) );

			$elementor_object->add_control( 'subtext', array(
				'label'       => esc_html__( 'Sub Text', 'ndxstudio-elementor-addon' ),
				'type'        => \Elementor\Controls_Manager::TEXT,
				'default'     => esc_html__( 'See More Here', 'ndxstudio-elementor-addon' ),
				'placeholder' => esc_html__( 'Your button sub title goes here', 'ndxstudio-elementor-addon' ),
			) );

			$elementor_object->add_control('icon',array (
				'label' => esc_html__( 'Icon', 'ndxstudio-elementor-addon' ),
				'type' => \Elementor\Controls_Manager::ICONS,
				'default' => array(
					'value' => 'far fa-paper-plane',
					'library' => 'fa-regular'
				)
			) );

			$elementor_object->add_control( 'icon_position', array(
				'label'     => esc_html__( 'Icon Position', 'ndxstudio-elementor-addon' ),
				'type'      => \Elementor\Controls_Manager::SELECT,
				'default'   => 'after',
				'options'   => array(
					'before'  => esc_html__( 'Before', 'ndxstudio-elementor-addon' ),
					'after' => esc_html__( 'After', 'ndxstudio-elementor-addon' ),
					'before-after' => esc_html__( 'Before & After', 'ndxstudio-elementor-addon' ),
				),
				'condition' => array(
					'icon[value]!' => ''
				),
			) );

			$elementor_object->add_control( 'icon_spacing', array(
				'label'     => esc_html__( 'Icon Spacing', 'ndxstudio-elementor-addon' ),
				'type'      => \Elementor\Controls_Manager::SLIDER,
				'range'     => array( 'px' => array( 'max' => 50, ), ),
				'selectors' => array(
					'{{WRAPPER}} .ndxstudio-button-holder.ndxstudio-button-icon-after .ndxstudio-button-icon' => 'margin-left: {{SIZE}}{{UNIT}};',
					'{{WRAPPER}} .ndxstudio-button-holder.ndxstudio-button-icon-before .ndxstudio-button-icon' => 'margin-right: {{SIZE}}{{UNIT}};',
					'{{WRAPPER}} .ndxstudio-button-holder.ndxstudio-button-icon-before-after .ndxstudio-button-icon' => 'margin-right: {{SIZE}}{{UNIT}};',
				),
				'condition' => array(
					'icon[value]!' => ''
				),
			) );

			$elementor_object->add_control( 'link',array(
				'label'       => esc_html__( 'Link', 'ndxstudio-elementor-addon' ),
				'type'        => \Elementor\Controls_Manager::URL,
				'placeholder' => esc_html__( 'https://your-link.com', 'ndxstudio-elementor-addon' ),
				'default'     => array( 'url' => '#' ),
			) );

		$elementor_object->end_controls_section();

		$elementor_object->start_controls_section( 'ndxstudio_section_settings', array(
			'label' => esc_html__( 'Settings', 'ndxstudio-elementor-addon'),
		));

			$elementor_object->add_control( 'template', array(
				'label'   => esc_html__( 'Template', 'ndxstudio-elementor-addon' ),
				'type'    => \Elementor\Controls_Manager::SELECT2,
				'default' => 'filled',
				'options' => array(
					'filled' => esc_html__( 'Filled', 'ndxstudio-elementor-addon' ),
					'bordered' => esc_html__( 'Bordered', 'ndxstudio-elementor-addon' ),
					'textual' => esc_html__( 'Textual', 'ndxstudio-elementor-addon' )
				)
			) );

			$elementor_object->add_control( 'style', array(
				'label'          => esc_html__( 'Style', 'ndxstudio-elementor-addon' ),
				'type'           => \Elementor\Controls_Manager::SELECT,
				'default'        => 'underline',
				'options'        => array(
					'default'          => esc_html__( 'Default', 'ndxstudio-elementor-addon' ),
					'underline'        => esc_html__( 'Underline (Textual)', 'ndxstudio-elementor-addon' ),
					'wave'             => esc_html__( 'Wave', 'ndxstudio-elementor-addon' ),
					'icon-animation'   => esc_html__( 'Icon Animation', 'ndxstudio-elementor-addon' ),
					'creative-default' => esc_html__( 'Creative Default', 'ndxstudio-elementor-addon' ),
					'rounded-animation' => esc_html__( 'Rounded with Animation', 'ndxstudio-elementor-addon' ),
				)
			) );

			$elementor_object->add_control( 'size', array(
				'label'          => esc_html__( 'Size', 'ndxstudio-elementor-addon' ),
				'type'           => \Elementor\Controls_Manager::SELECT,
				'default'        => 'sm',
				'options'        => array(
					'sm' => esc_html__( 'Small', 'ndxstudio-elementor-addon' ),
					'nm' => esc_html__( 'Normal', 'ndxstudio-elementor-addon' ),
					'lg' => esc_html__( 'Large', 'ndxstudio-elementor-addon' ),
				)
			) );

		$elementor_object->end_controls_section();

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
							'{{WRAPPER}} .elementor-widget-container' => 'text-align: {{VALUE}}; justify-content: {{VALUE}};'
						),
						'condition' => array ()
					),
					'typography' => array (
						'field_type' => 'typography',
						'selector' => '{{WRAPPER}} .ndxstudio-button-holder .ndxstudio-button',
						'condition' => array ()
					),
					'margin' => array (
						'field_type' => 'margin',
						'selector' => array (
							'{{WRAPPER}} .ndxstudio-button-holder .ndxstudio-button' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
						),
						'condition' => array ()
					),
					'padding' => array (
						'field_type' => 'padding',
						'selector' => array (
							'{{WRAPPER}} .ndxstudio-button-holder .ndxstudio-button' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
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
											'{{WRAPPER}} .ndxstudio-button-holder .ndxstudio-button' => 'color: {{VALUE}} !important;'
										),
										'condition' => array ()
									),
									'border' => array (
										'field_type' => 'border',
										'selector' => '{{WRAPPER}} .ndxstudio-button-holder .ndxstudio-button',
										'color_selector' => array (
											'{{WRAPPER}} .ndxstudio-button-holder .ndxstudio-button' => 'border-color: {{VALUE}};',
											'{{WRAPPER}} .ndxstudio-button-holder.ndxstudio-button-style-underline:before' => 'color: {{VALUE}};'
										),
										'condition' => array ()
									),
									'background' => array (
										'field_type' => 'background',
										'selector' => '{{WRAPPER}} .ndxstudio-button-holder .ndxstudio-button',
										'color_selector' => array (
											'{{WRAPPER}} .ndxstudio-button-holder .ndxstudio-button' => 'background-color: {{VALUE}};',
											'{{WRAPPER}} .ndxstudio-button-holder.ndxstudio-button-style-underline:before' => 'color: {{VALUE}};'
										),
										'condition' => array ()
									),
									'border_radius' => array (
										'field_type' => 'border_radius',
										'selector' => array (
											'{{WRAPPER}} .ndxstudio-button-holder .ndxstudio-button' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
										),
										'condition' => array ()
									),
									'box_shadow' => array (
										'field_type' => 'box_shadow',
										'selector' => '{{WRAPPER}} .ndxstudio-button-holder .ndxstudio-button',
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
											'{{WRAPPER}} .ndxstudio-button-holder .ndxstudio-button:focus, 
											 {{WRAPPER}} .ndxstudio-button-holder .ndxstudio-button:hover' => 'color: {{VALUE}} !important;'
										),
										'condition' => array ()
									),
									'border' => array (
										'field_type' => 'border',
										'selector' => '{{WRAPPER}} .ndxstudio-button-holder .ndxstudio-button:focus, 
													   {{WRAPPER}} .ndxstudio-button-holder .ndxstudio-button:hover',
										'color_selector' => array (
											'{{WRAPPER}} .ndxstudio-button-holder .ndxstudio-button:focus, 
											 {{WRAPPER}} .ndxstudio-button-holder .ndxstudio-button:hover' => 'border-color: {{VALUE}};',

											'{{WRAPPER}} .ndxstudio-button-holder.ndxstudio-button-style-underline:focus:before,
											 {{WRAPPER}} .ndxstudio-button-holder.ndxstudio-button-style-underline:hover:before' => 'color: {{VALUE}};',

										),
										'condition' => array ()
									),
									'background' => array (
										'field_type' => 'background',
										'selector' => '{{WRAPPER}} .ndxstudio-button-holder .ndxstudio-button:focus, 
													   {{WRAPPER}} .ndxstudio-button-holder .ndxstudio-button:hover, 
													   {{WRAPPER}} .ndxstudio-button-holder.ndxstudio-template-bordered .ndxstudio-button:focus:before, 
													   {{WRAPPER}} .ndxstudio-button-holder.ndxstudio-template-bordered .ndxstudio-button:hover:before',
										'color_selector' => array (
											'{{WRAPPER}} .ndxstudio-button-holder .ndxstudio-button:focus, 
											 {{WRAPPER}} .ndxstudio-button-holder .ndxstudio-button:hover,
											 {{WRAPPER}} .ndxstudio-button-holder.ndxstudio-template-bordered .ndxstudio-button:focus:before,
											 {{WRAPPER}} .ndxstudio-button-holder.ndxstudio-template-bordered .ndxstudio-button:hover:before' => 'background-color: {{VALUE}};',

											'{{WRAPPER}} .ndxstudio-button-holder.ndxstudio-button-style-underline:focus:before,
											 {{WRAPPER}} .ndxstudio-button-holder.ndxstudio-button-style-underline:hover:before' => 'color: {{VALUE}};'
										),
										'condition' => array ()
									),
									'border_radius' => array (
										'field_type' => 'border_radius',
										'selector' => array (
											'{{WRAPPER}} .ndxstudio-button-holder .ndxstudio-button:focus, 
											 {{WRAPPER}} .ndxstudio-button-holder .ndxstudio-button:hover' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
										),
										'condition' => array ()
									),
									'box_shadow' => array (
										'field_type' => 'box_shadow',
										'selector' => '{{WRAPPER}} .ndxstudio-button-holder .ndxstudio-button:focus, 
										 			   {{WRAPPER}} .ndxstudio-button-holder .ndxstudio-button:hover',
										'condition' => array ()
									)
								)
							)
						)
					),
				)
			));

		// Button Label
			$this->cc_style->get_style_controls($elementor_object, array (
				'slug' => 'button_label',
				'title' => esc_html__( 'Button label', 'ndxstudio-elementor-addon' ),
				'condition' => array ('style' => 'icon-animation'),
				'styles' => array (
					'padding_label' => array (
						'field_type' => 'padding',
						'unique_key' => 'label',
						'separator' => 'before',
						'label' => esc_html__( 'Label Padding', 'ndxstudio-elementor-addon' ),
						'selector' => array (
							'{{WRAPPER}} .ndxstudio-button-holder .ndxstudio-button .ndxstudio-button-text' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
						),
						'condition' => array ()
					),
					'typography' => array (
						'field_type' => 'typography',
						'selector' => '{{WRAPPER}} .ndxstudio-button-holder .ndxstudio-button .ndxstudio-button-text',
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
											'{{WRAPPER}} .ndxstudio-button-holder .ndxstudio-button .ndxstudio-button-text' => 'color: {{VALUE}} !important;'
										),
										'condition' => array ()
									),
									'background' => array (
										'field_type' => 'background',
										'selector' => '{{WRAPPER}} .ndxstudio-button-holder .ndxstudio-button',
										'color_selector' => array (
											'{{WRAPPER}} .ndxstudio-button-holder .ndxstudio-button .ndxstudio-button-text' => 'background-color: {{VALUE}};'
										),
										'condition' => array ()
									),
									'border' => array (
										'field_type' => 'border',
										'selector' => '{{WRAPPER}} .ndxstudio-button-holder .ndxstudio-button',
										'color_selector' => array (
											'{{WRAPPER}} .ndxstudio-button-holder .ndxstudio-button .ndxstudio-button-text' => 'border-color: {{VALUE}};'
										),
										'condition' => array ()
									),
									'border_radius' => array (
										'field_type' => 'border_radius',
										'selector' => array (
											'{{WRAPPER}} .ndxstudio-button-holder .ndxstudio-button .ndxstudio-button-text' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
										),
										'condition' => array ()
									),
									'box_shadow' => array (
										'field_type' => 'box_shadow',
										'selector' => '{{WRAPPER}} .ndxstudio-button-holder .ndxstudio-button .ndxstudio-button-text',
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
											'{{WRAPPER}} .ndxstudio-button-holder .ndxstudio-button:focus .ndxstudio-button-text, 
											 {{WRAPPER}} .ndxstudio-button-holder .ndxstudio-button:hover .ndxstudio-button-text' => 'color: {{VALUE}} !important;'
										),
										'condition' => array ()
									),
									'background' => array (
										'field_type' => 'background',
										'selector' => '{{WRAPPER}} .ndxstudio-button-holder .ndxstudio-button:focus .ndxstudio-button-text, 
													   {{WRAPPER}} .ndxstudio-button-holder .ndxstudio-button:hover .ndxstudio-button-text, 
													   {{WRAPPER}} .ndxstudio-button-holder.ndxstudio-template-bordered .ndxstudio-button:focus:before .ndxstudio-button-text, 
													   {{WRAPPER}} .ndxstudio-button-holder.ndxstudio-template-bordered .ndxstudio-button:hover:before .ndxstudio-button-text',
										'color_selector' => array (
											'{{WRAPPER}} .ndxstudio-button-holder .ndxstudio-button:focus .ndxstudio-button-text, 
											 {{WRAPPER}} .ndxstudio-button-holder .ndxstudio-button:hover .ndxstudio-button-text,
											 {{WRAPPER}} .ndxstudio-button-holder.ndxstudio-template-bordered .ndxstudio-button:focus:before .ndxstudio-button-text,
											 {{WRAPPER}} .ndxstudio-button-holder.ndxstudio-template-bordered .ndxstudio-button:hover:before .ndxstudio-button-text' => 'background-color: {{VALUE}};',

											'{{WRAPPER}} .ndxstudio-button-holder.ndxstudio-button-style-underline:focus:before .ndxstudio-button-text,
											 {{WRAPPER}} .ndxstudio-button-holder.ndxstudio-button-style-underline:hover:before .ndxstudio-button-text' => 'color: {{VALUE}};'
										),
										'condition' => array ()
									),
									'border' => array (
										'field_type' => 'border',
										'selector' => '{{WRAPPER}} .ndxstudio-button-holder .ndxstudio-button:focus .ndxstudio-button-text, 
													   {{WRAPPER}} .ndxstudio-button-holder .ndxstudio-button:hover .ndxstudio-button-text',
										'color_selector' => array (
											'{{WRAPPER}} .ndxstudio-button-holder .ndxstudio-button:focus .ndxstudio-button-text, 
											 {{WRAPPER}} .ndxstudio-button-holder .ndxstudio-button:hover .ndxstudio-button-text' => 'border-color: {{VALUE}};',
										),
										'condition' => array ()
									),
									'border_radius' => array (
										'field_type' => 'border_radius',
										'selector' => array (
											'{{WRAPPER}} .ndxstudio-button-holder .ndxstudio-button:focus .ndxstudio-button-text, 
											 {{WRAPPER}} .ndxstudio-button-holder .ndxstudio-button:hover .ndxstudio-button-text' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
										),
										'condition' => array ()
									),
									'box_shadow' => array (
										'field_type' => 'box_shadow',
										'selector' => '{{WRAPPER}} .ndxstudio-button-holder .ndxstudio-button:focus .ndxstudio-button-text, 
										 			   {{WRAPPER}} .ndxstudio-button-holder .ndxstudio-button:hover .ndxstudio-button-text',
										'condition' => array ()
									)

								)
							)
						)
					),
				)
			));

		// Icon
			$this->cc_style->get_style_controls($elementor_object, array (
				'slug' => 'icon',
				'title' => esc_html__( 'Icon', 'ndxstudio-elementor-addon' ),
				'styles' => array (
					'margin' => array (
						'field_type' => 'margin',
						'selector' => array (
							'{{WRAPPER}} .ndxstudio-button-holder .ndxstudio-button .ndxstudio-button-icon' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
						),
						'condition' => array ()
					),
					'padding' => array (
						'field_type' => 'padding',
						'selector' => array (
							'{{WRAPPER}} .ndxstudio-button-holder .ndxstudio-button .ndxstudio-button-icon span' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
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
											'{{WRAPPER}} .ndxstudio-button-holder .ndxstudio-button .ndxstudio-button-icon span' => 'color: {{VALUE}};'
										),
										'condition' => array ()
									),
									'background' => array (
										'field_type' => 'background',
										'selector' => '{{WRAPPER}} .ndxstudio-button-holder .ndxstudio-button .ndxstudio-button-icon span',
										'condition' => array ()
									),
									'border' => array (
										'field_type' => 'border',
										'selector' => '{{WRAPPER}} .ndxstudio-button-holder .ndxstudio-button .ndxstudio-button-icon span',
										'condition' => array ()
									),
									'border_radius' => array (
										'field_type' => 'border_radius',
										'selector' => array (
											'{{WRAPPER}} .ndxstudio-button-holder .ndxstudio-button .ndxstudio-button-icon span' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
										),
										'condition' => array ()
									),
									'box_shadow' => array (
										'field_type' => 'box_shadow',
										'selector' => '{{WRAPPER}} .ndxstudio-button-holder .ndxstudio-button .ndxstudio-button-icon span',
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
											'{{WRAPPER}} .ndxstudio-button-holder .ndxstudio-button:focus .ndxstudio-button-icon span, 
											 {{WRAPPER}} .ndxstudio-button-holder .ndxstudio-button:hover .ndxstudio-button-icon span' => 'color: {{VALUE}};'
										),
										'condition' => array ()
									),
									'background' => array (
										'field_type' => 'background',
										'selector' => '{{WRAPPER}} .ndxstudio-button-holder .ndxstudio-button:focus .ndxstudio-button-icon span, 
										 			   {{WRAPPER}} .ndxstudio-button-holder .ndxstudio-button:hover .ndxstudio-button-icon span',
										'condition' => array ()
									),
									'border' => array (
										'field_type' => 'border',
										'selector' => '{{WRAPPER}} .ndxstudio-button-holder .ndxstudio-button:focus .ndxstudio-button-icon span, 
													   {{WRAPPER}} .ndxstudio-button-holder .ndxstudio-button:hover .ndxstudio-button-icon span',
										'condition' => array ()
									),
									'border_radius' => array (
										'field_type' => 'border_radius',
										'selector' => array (
											'{{WRAPPER}} .ndxstudio-button-holder .ndxstudio-button:focus .ndxstudio-button-icon span, 
											 {{WRAPPER}} .ndxstudio-button-holder .ndxstudio-button:hover .ndxstudio-button-icon span' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
										),
										'condition' => array ()
									),
									'box_shadow' => array (
										'field_type' => 'box_shadow',
										'selector' => '{{WRAPPER}} .ndxstudio-button-holder .ndxstudio-button:focus .ndxstudio-button-icon span, 
													   {{WRAPPER}} .ndxstudio-button-holder .ndxstudio-button:hover .ndxstudio-button-icon span',
										'condition' => array ()
									)
								)
							)
						)
					)
				)
			));
			
		// Creative Rounded normal/hover color controls
			$this->cc_style->get_style_controls($elementor_object,  array (
				'slug' => 'rounded-animation',
				'title' => esc_html__( 'Rounded with Animation', 'ndxstudio-elementor-addon' ),
				'condition' => array (
					'style' => 'rounded-animation'
				),
				'styles' => array (
					'tabs' => array (
						'field_type' => 'tabs',
						'tab_items' => array (
							'normal' => array (
								'title' => esc_html__( 'Normal', 'ndxstudio-elementor-addon' ),
								'styles' => array (
									'background' => array (
										'field_type' => 'background',
										'selector' => '{{WRAPPER}} .ndxstudio-button-holder.ndxstudio-button-style-rounded-animation .ndxstudio_button_animation',
										'condition' => array ()
									)
								)
							),
							'hover' => array (
								'title' => esc_html__( 'Hover', 'ndxstudio-elementor-addon' ),
								'styles' => array (
									'background' => array (
										'field_type' => 'background',
										'selector' => '{{WRAPPER}} .ndxstudio-button-holder.ndxstudio-button-style-rounded-animation .ndxstudio_button_animation',
										'condition' => array ()
									)
								)
							)
						)
					)
				)
			));

	}

	public function render_html($widget_object, $settings) {

		if($widget_object->widget_type != 'elementor') {
			return;
		}

		$output = '';

		$classes = array ();
		array_push($classes, 'ndxstudio-template-'.$settings['template']);

		$button_class = $icon_class = '';

		if(!empty($settings['link']['url'])) {
			$widget_object->add_link_attributes( 'button', $settings['link'] );
			array_push($classes, 'ndxstudio-button-link');
		}

		if(!empty($settings['style'])) {
			array_push($classes, 'ndxstudio-button-style-' . esc_attr($settings['style']));
		}

		if(!empty($settings['size'])) {
			array_push($classes, 'ndxstudio-button-size-' . esc_attr($settings['size']));
		}

		if ( ! empty($settings['icon']) ) {
			if ( $settings['icon_position'] == 'before' ) {
				array_push($classes, 'ndxstudio-button-icon-before');
			} else if ( $settings['icon_position'] == 'before-after' ) {
				array_push($classes, 'ndxstudio-button-icon-before-after');
			} else {
				array_push($classes, 'ndxstudio-button-icon-after');
			}
		}

		$module_id = $widget_object->get_id();

		$output .= '<div class="ndxstudio-button-holder '.esc_attr(implode(' ', $classes)).'" id="ndxstudio-button-'.esc_attr($module_id).'">';
			$output .= '<a class="ndxstudio-button" '.$widget_object->get_render_attribute_string('button').'>';
				if(($settings['icon_position'] == 'before') || ($settings['icon_position'] == 'before-after')){
					$output .= '<span class="ndxstudio-button-icon">'.$this->render_icon($settings['icon']).'</span>';
				}
				
				if ($settings['style'] == 'creative-default' ){
					$output .= '<div class="ndxstudio-button-text-wrapper">';
						$output .= '<span class="ndxstudio-button-text">'.esc_html($settings['text']).'</span>';
						$output .= '<span class="ndxstudio-button-text">'.esc_html($settings['text']).'</span>';
					$output .= '</div>';
				} else if ($settings['style'] == 'rounded-animation' ){
					$output .= '<div class="ndxstudio-button-text-wrapper">';
						$output .= '<span class="ndxstudio-button-text">'.esc_html($settings['text']).'</span>';
						$output .= '<span class="ndxstudio_button_animation"></span>';
					$output .= '</div>';
				} else{
					$output .= '<span class="ndxstudio-button-text">'.esc_html($settings['text']);
						if($settings['subtext'] != '') {
							$output .= '<small class="ndxstudio-button-subtext">'.esc_html($settings['subtext']).'</small>';
						}
					$output .= '</span>';
				}

				if(($settings['icon_position'] == 'after') || ($settings['icon_position'] == 'before-after')){
					$output .= '<span class="ndxstudio-button-icon">'.$this->render_icon($settings['icon']).'</span>';
				}
			$output .= '</a>';
		$output .= '</div>';

		return $output;

	}

	public function render_icon($icon) {
		$output = '';
			if(!empty($icon['value'])):

				$output .= '<span class="ndxstudio-button-icon-inner">';
					ob_start();
					\Elementor\Icons_Manager::render_icon( $icon, [ 'aria-hidden' => 'true' ] );
					$output .= ob_get_clean();
				$output .= '</span>';

			endif;
		return $output;
	}

}

if( !function_exists( 'ndxstudio_widget_base_button' ) ) {
    function ndxstudio_widget_base_button() {
        return Ndxstudio_Widget_Base_Button::instance();
    }
}