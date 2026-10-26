<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

class Ndxstudio_Widget_Base_IconList {

	private static $_instance = null;

	public static function instance() {
		if ( is_null( self::$_instance ) ) {
			self::$_instance = new self();
		}

		return self::$_instance;
	}

    function __construct() {
		// Initialize depandant class
	}

    public function name() {
		return 'ndxstudio-iconlist';
	}

	public function title() {
		return esc_html__( 'Icon List', 'ndxstudio-elementor-addon' );
	}

	public function icon() {
		return 'ndxstudio-widget-icon';
	}

    public function init_styles() {
		return array (
				$this->name() =>  NDXSTUDIO_ELEMENTOR_ADDON_DIR_URL.'inc/widgets/icon-list/assets/css/style.css'
			);
	}

	public function init_inline_styles() {
		return array ();
	}

	public function init_scripts() {
		return array (
			$this->name() => NDXSTUDIO_ELEMENTOR_ADDON_DIR_URL.'inc/widgets/icon-list/assets/js/script.js'
		);
	}

	public function create_elementor_controls( $elementor_object ) {

		
		// =============================
		// LAYOUT CONTROLS
		// =============================
			$elementor_object->start_controls_section(
				'ndxstudio_section_layout',
				array(
					'label' => esc_html__( 'List Layout', 'ndxstudio-elementor-addon' ),
					'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
				)
			);
				$elementor_object->add_control( 
					'icon_template_type',
					array(
						'label'   => esc_html__( 'Template', 'ndxstudio-elementor-addon' ),
						'type'    => Elementor\Controls_Manager::SELECT,
						'default' => 'ndxstudio-type-1',
						'options' => array(
							'ndxstudio-type-1'   => esc_html__( 'Type-1', 'ndxstudio-elementor-addon' ),
							'ndxstudio-type-2'   => esc_html__( 'Type-2', 'ndxstudio-elementor-addon' ),
							'ndxstudio-type-3'   => esc_html__( 'Type-3', 'ndxstudio-elementor-addon' ),
							'ndxstudio-type-4'   => esc_html__( 'Type-4', 'ndxstudio-elementor-addon' ),
						)
					)
				);

				$elementor_object->add_control(
					'layout_type',
					array(
						'label' => esc_html__( 'Layout Type', 'ndxstudio-elementor-addon' ),
						'type'  => \Elementor\Controls_Manager::CHOOSE,
						'options' => array(
							'vertical' => array(
								'title' => esc_html__( 'Vertical', 'ndxstudio-elementor-addon' ),
								'icon'  => 'eicon-editor-list-ul',
							),
							'horizontal' => array(
								'title' => esc_html__( 'Inline', 'ndxstudio-elementor-addon' ),
								'icon'  => 'eicon-ellipsis-h',
							),
						),
						'default' => 'vertical',
						'toggle'  => false,
					)
				);

				$elementor_object->add_control(
					'icon_alignment',
					array(
						'label' => esc_html__( 'Icon Position', 'ndxstudio-elementor-addon' ),
						'type'  => \Elementor\Controls_Manager::CHOOSE,
						'options' => array(
							'left' => array(
								'title' => esc_html__( 'Left', 'ndxstudio-elementor-addon' ),
								'icon'  => 'eicon-h-align-left',
							),
							'right' => array(
								'title' => esc_html__( 'Right', 'ndxstudio-elementor-addon' ),
								'icon'  => 'eicon-h-align-right',
							),
						),
						'default' => 'left',
					)
				);

				$elementor_object->add_responsive_control(
					'item_spacing',
					array(
						'label' => esc_html__( 'Item Spacing', 'ndxstudio-elementor-addon' ),
						'type'  => \Elementor\Controls_Manager::SLIDER,
						'size_units' => [ 'px', '%', 'em', 'rem' ],
						'range' => array(
							'px' => array( 'min' => 0, 'max' => 100 ),
							'%'  => array( 'min' => 0, 'max' => 100 ),
							'em' => array( 'min' => 0, 'max' => 10 ),
							'rem'=> array( 'min' => 0, 'max' => 10 ),
						),
						'default' => array(
							'size' => 10,
							'unit' => 'px',
						),
						'selectors' => array(
							'{{WRAPPER}} .ndxstudio-icon-list li:not(:last-child)' => 'margin-bottom: calc({{SIZE}}{{UNIT}} / 2); padding-bottom: calc({{SIZE}}{{UNIT}} / 2);',
						),
						'condition' => array(
							'layout_type' => 'vertical',
						),
					)
				);

				$elementor_object->add_responsive_control(
					'inline_spacing',
					array(
						'label' => esc_html__( 'Inline Spacing', 'ndxstudio-elementor-addon' ),
						'type'  => \Elementor\Controls_Manager::SLIDER,
						'size_units' => [ 'px', '%', 'em', 'rem' ],
						'range' => array(
							'px' => array( 'min' => 0, 'max' => 100 ),
							'%'  => array( 'min' => 0, 'max' => 100 ),
							'em' => array( 'min' => 0, 'max' => 10 ),
							'rem'=> array( 'min' => 0, 'max' => 10 ),
						),
						'default' => array(
							'size' => 15,
							'unit' => 'px',
						),
						'selectors' => array(
							'{{WRAPPER}} .ndxstudio-icon-list li:not(:last-child)' => 'margin-right: calc({{SIZE}}{{UNIT}} / 2); padding-right: calc({{SIZE}}{{UNIT}} / 2);',
						),
						'condition' => array(
							'layout_type' => 'horizontal',
						),
					)
				);


			$elementor_object->end_controls_section();

		// =============================
		// CONTENT CONTROLS
		// =============================
			$elementor_object->start_controls_section( 
				'ndxstudio_section_features', 
				array(
					'label' => esc_html__( 'Icon List', 'ndxstudio-elementor-addon' ),
					'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
				) 
			);

				$repeater = new \Elementor\Repeater();

				$repeater->add_control(
					'list_icon',
					array(
						'label' => esc_html__( 'Icon', 'ndxstudio-elementor-addon' ),
						'type'  => \Elementor\Controls_Manager::ICONS,
						'default' => array(
							'value' => 'fas fa-check',
							'library' => 'fa-solid',
						),
					)
				);

				$repeater->add_control(
					'list_text',
					array(
						'label' => esc_html__( 'Text', 'ndxstudio-elementor-addon' ),
						'type'  => \Elementor\Controls_Manager::TEXT,
						'default' => esc_html__( 'List Item', 'ndxstudio-elementor-addon' ),
					)
				);

				$repeater->add_control(
					'list_link',
					array(
						'label' => esc_html__( 'Link', 'ndxstudio-elementor-addon' ),
						'type'  => \Elementor\Controls_Manager::URL,
						'placeholder' => esc_html__( 'https://your-link.com', 'ndxstudio-elementor-addon' ),
					)
				);

				$elementor_object->add_control(
					'list_items',
					array(
						'label' => esc_html__( 'List Items', 'ndxstudio-elementor-addon' ),
						'type'  => \Elementor\Controls_Manager::REPEATER,
						'fields' => $repeater->get_controls(),
						'default' => array(
							array( 'list_text' => esc_html__( 'First item', 'ndxstudio-elementor-addon' ) ),
							array( 'list_text' => esc_html__( 'Second item', 'ndxstudio-elementor-addon' ) ),
							array( 'list_text' => esc_html__( 'Third item', 'ndxstudio-elementor-addon' ) ),
						),
						'title_field' => '{{{ list_text }}}',
					)
				);

			$elementor_object->end_controls_section();


		// =============================
		// STYLE TAB CONTROLS
		// =============================

		// --- Alignment ---
			$elementor_object->start_controls_section(
				'ndxstudio_section_alignment_style',
				array(
					'label' => esc_html__( 'Alignment', 'ndxstudio-elementor-addon' ),
					'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
				)
			);

				$elementor_object->add_responsive_control(
					'item_alignment',
					array(
						'label' => esc_html__( 'Item Alignment', 'ndxstudio-elementor-addon' ),
						'type'  => \Elementor\Controls_Manager::CHOOSE,
						'options' => array(
							'start' => array(
								'title' => esc_html__( 'Left', 'ndxstudio-elementor-addon' ),
								'icon'  => 'eicon-text-align-left',
							),
							'center' => array(
								'title' => esc_html__( 'Center', 'ndxstudio-elementor-addon' ),
								'icon'  => 'eicon-text-align-center',
							),
							'end' => array(
								'title' => esc_html__( 'Right', 'ndxstudio-elementor-addon' ),
								'icon'  => 'eicon-text-align-right',
							),
						),
						'default' => 'left',
						'selectors' => array(
							'{{WRAPPER}} .ndxstudio-icon-list' => 'justify-content: {{VALUE}};',
							'{{WRAPPER}} .ndxstudio-icon-list.layout-vertical > .ndxstudio-icon-item' => 'justify-content: {{VALUE}};',
						),
					)
				);

			$elementor_object->end_controls_section();

		// --- Divider Section ---
			$elementor_object->start_controls_section(
				'ndxstudio_section_divider_style',
				array(
					'label' => esc_html__( 'Divider', 'ndxstudio-elementor-addon' ),
					'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
				)
			);

				$elementor_object->add_control(
					'show_divider',
					array(
						'label' => esc_html__( 'Show Divider', 'ndxstudio-elementor-addon' ),
						'type'  => \Elementor\Controls_Manager::SWITCHER,
						'default' => '',
					)
				);

				$elementor_object->add_responsive_control(
					'divider_width',
					array(
						'label' => esc_html__( 'Divider Width', 'ndxstudio-elementor-addon' ),
						'type'  => \Elementor\Controls_Manager::SLIDER,
						'size_units' => [ 'px', '%', 'em', 'rem' ],
						'range' => array(
							'px' => array( 'min' => 0, 'max' => 100 ),
							'%'  => array( 'min' => 0, 'max' => 100 ),
							'em' => array( 'min' => 0, 'max' => 10 ),
							'rem'=> array( 'min' => 0, 'max' => 10 ),
						),
						'selectors' => array(
							'{{WRAPPER}} .ndxstudio-icon-list.layout-vertical li:not(:last-child):after' => 'width: min({{SIZE}}{{UNIT}}, 100%);',
						),
						'condition' => array(
							'show_divider' => 'yes',
							'layout_type'  => 'vertical',
						),
					)
				);

				$elementor_object->add_responsive_control(
					'divider_height',
					array(
						'label' => esc_html__( 'Divider Height', 'ndxstudio-elementor-addon' ),
						'type'  => \Elementor\Controls_Manager::SLIDER,
						'size_units' => [ 'px', '%', 'em', 'rem' ],
						'range' => array(
							'px' => array( 'min' => 0, 'max' => 100 ),
							'%'  => array( 'min' => 0, 'max' => 100 ),
							'em' => array( 'min' => 0, 'max' => 10 ),
							'rem'=> array( 'min' => 0, 'max' => 10 ),
						),
						'selectors' => array(
							'{{WRAPPER}} .ndxstudio-icon-list.layout-horizontal li:not(:last-child):after' => 'height: min({{SIZE}}{{UNIT}}, 98%);',
						),
						'condition' => array(
							'show_divider' => 'yes',
							'layout_type'  => 'horizontal',
						),
					)
				);

				$elementor_object->add_responsive_control(
					'divider_thickness',
					array(
						'label' => esc_html__( 'Divider Thickness', 'ndxstudio-elementor-addon' ),
						'type'  => \Elementor\Controls_Manager::SLIDER,
						'size_units' => [ 'px', 'em', 'rem' ],
						'range' => array(
							'px' => array( 'min' => 0, 'max' => 10 ),
							'em' => array( 'min' => 0, 'max' => 2 ),
							'rem'=> array( 'min' => 0, 'max' => 2 ),
						),
						'selectors' => array(
							// Vertical = horizontal line → border-bottom
							'{{WRAPPER}} .ndxstudio-icon-list.layout-vertical li:not(:last-child):after' => 'border-bottom-width: {{SIZE}}{{UNIT}};',
							// Horizontal = vertical line → border-right
							'{{WRAPPER}} .ndxstudio-icon-list.layout-horizontal li:not(:last-child):after' => 'border-right-width: {{SIZE}}{{UNIT}};',
						),
						'condition' => array( 'show_divider' => 'yes' ),
					)
				);

				$elementor_object->add_control(
					'divider_style',
					array(
						'label' => esc_html__( 'Divider Style', 'ndxstudio-elementor-addon' ),
						'type'  => \Elementor\Controls_Manager::SELECT,
						'default' => 'solid',
						'options' => array(
							'solid'  => esc_html__( 'Solid', 'ndxstudio-elementor-addon' ),
							'dotted' => esc_html__( 'Dotted', 'ndxstudio-elementor-addon' ),
							'dashed' => esc_html__( 'Dashed', 'ndxstudio-elementor-addon' ),
							'double' => esc_html__( 'Double', 'ndxstudio-elementor-addon' ),
							'groove' => esc_html__( 'Groove', 'ndxstudio-elementor-addon' ),
							'ridge'  => esc_html__( 'Ridge', 'ndxstudio-elementor-addon' ),
						),
						'selectors' => array(
							'{{WRAPPER}} .ndxstudio-icon-list.layout-vertical li:not(:last-child):after'   => 'border-bottom-style: {{VALUE}};',
							'{{WRAPPER}} .ndxstudio-icon-list.layout-horizontal li:not(:last-child):after' => 'border-right-style: {{VALUE}};',
						),
						'condition' => array( 'show_divider' => 'yes' ),
					)
				);

				$elementor_object->add_control(
					'divider_color',
					array(
						'label' => esc_html__( 'Divider Color', 'ndxstudio-elementor-addon' ),
						'type'  => \Elementor\Controls_Manager::COLOR,
						'selectors' => array(
							'{{WRAPPER}} .ndxstudio-icon-list.layout-vertical li:not(:last-child):after'   => 'border-bottom-color: {{VALUE}};',
							'{{WRAPPER}} .ndxstudio-icon-list.layout-horizontal li:not(:last-child):after' => 'border-right-color: {{VALUE}};',
						),
						'condition' => array( 'show_divider' => 'yes' ),
					)
				);

			$elementor_object->end_controls_section();


		// --- Icon Style ---
			$elementor_object->start_controls_section(
				'ndxstudio_section_icon_style',
				array(
					'label' => esc_html__( 'Icon', 'ndxstudio-elementor-addon' ),
					'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
				)
			);

				$elementor_object->start_controls_tabs( 'icon_tabs_style' );

					// Normal
					$elementor_object->start_controls_tab(
						'icon_tab_normal',
						array( 'label' => esc_html__( 'Normal', 'ndxstudio-elementor-addon' ) )
					);

						$elementor_object->add_responsive_control(
							'icon_wrapper_width',
							array(
								'label' => esc_html__( 'Wrapper Width', 'ndxstudio-elementor-addon' ),
								'type'  => \Elementor\Controls_Manager::SLIDER,
								'size_units' => [ 'px', '%', 'em', 'rem' ],
								'range' => array(
									'px' => array( 'min' => 0, 'max' => 100 ),
									'%'  => array( 'min' => 0, 'max' => 100 ),
									'em' => array( 'min' => 0, 'max' => 10 ),
									'rem'=> array( 'min' => 0, 'max' => 10 ),
								),
								'selectors' => array(
									'{{WRAPPER}} .ndxstudio-listicon-wrapper' => 'width: {{SIZE}}{{UNIT}}; flex-basis: {{SIZE}}{{UNIT}};',
								),
							)
						);

						$elementor_object->add_responsive_control(
							'icon_wrapper_height',
							array(
								'label' => esc_html__( 'Wrapper Height', 'ndxstudio-elementor-addon' ),
								'type'  => \Elementor\Controls_Manager::SLIDER,
								'size_units' => [ 'px', '%', 'em', 'rem' ],
								'range' => array(
									'px' => array( 'min' => 0, 'max' => 100 ),
									'%'  => array( 'min' => 0, 'max' => 100 ),
									'em' => array( 'min' => 0, 'max' => 10 ),
									'rem'=> array( 'min' => 0, 'max' => 10 ),
								),
								'selectors' => array(
									'{{WRAPPER}} .ndxstudio-listicon-wrapper' => 'height: {{SIZE}}{{UNIT}}; line-height: {{SIZE}}{{UNIT}};',
								),
							)
						);

						$elementor_object->add_responsive_control(
							'icon_size',
							array(
								'label' => esc_html__( 'Icon Size', 'ndxstudio-elementor-addon' ),
								'type'  => \Elementor\Controls_Manager::SLIDER,
								'size_units' => [ 'px', '%', 'em', 'rem' ],
								'range' => array(
									'px' => array( 'min' => 0, 'max' => 100 ),
									'%'  => array( 'min' => 0, 'max' => 100 ),
									'em' => array( 'min' => 0, 'max' => 10 ),
									'rem'=> array( 'min' => 0, 'max' => 10 ),
								),
								'selectors' => array(
									'{{WRAPPER}} .ndxstudio-listicon-wrapper .ndxstudio-listicon' => 'font-size: {{SIZE}}{{UNIT}};',
									'{{WRAPPER}} .ndxstudio-listicon-wrapper svg' => 'width: {{SIZE}}{{UNIT}}; height: {{SIZE}}{{UNIT}};',
								),
							)
						);

						$elementor_object->add_control(
							'icon_color_normal',
							array(
								'label' => esc_html__( 'Color', 'ndxstudio-elementor-addon' ),
								'type'  => \Elementor\Controls_Manager::COLOR,
								'selectors' => array(
									'{{WRAPPER}} .ndxstudio-listicon-wrapper .ndxstudio-listicon' => 'color: {{VALUE}};',
									'{{WRAPPER}} .ndxstudio-listicon-wrapper svg' => 'fill: {{VALUE}};',
								),
							)
						);

						$elementor_object->add_control(
							'icon_bg_color',
							array(
								'label' => esc_html__( 'Background Color', 'ndxstudio-elementor-addon' ),
								'type'  => \Elementor\Controls_Manager::COLOR,
								'selectors' => array(
									'{{WRAPPER}} .ndxstudio-listicon-wrapper' => 'background-color: {{VALUE}};',
								),
							)
						);

						$elementor_object->add_group_control(
							\Elementor\Group_Control_Border::get_type(),
							array(
								'name' => 'icon_border',
								'selector' => '{{WRAPPER}} .ndxstudio-listicon-wrapper',
							)
						);

						$elementor_object->add_group_control(
							\Elementor\Group_Control_Box_Shadow::get_type(),
							array(
								'name' => 'icon_box_shadow',
								'selector' => '{{WRAPPER}} .ndxstudio-listicon-wrapper',
							)
						);

					$elementor_object->end_controls_tab();

					// Hover tab
					$elementor_object->start_controls_tab(
						'icon_tab_hover',
						array( 'label' => esc_html__( 'Hover', 'ndxstudio-elementor-addon' ) )
					);

						$elementor_object->add_control(
							'icon_color_hover',
							array(
								'label' => esc_html__( 'Color', 'ndxstudio-elementor-addon' ),
								'type'  => \Elementor\Controls_Manager::COLOR,
								'selectors' => array(
									'{{WRAPPER}} .ndxstudio-icon-item:hover .ndxstudio-listicon-wrapper .ndxstudio-listicon' => 'color: {{VALUE}};',
									'{{WRAPPER}} .ndxstudio-icon-item:hover .ndxstudio-listicon-wrapper svg' => 'fill: {{VALUE}};',
								),
							)
						);

						$elementor_object->add_control(
							'icon_bg_color_hover',
							array(
								'label' => esc_html__( 'Background Color', 'ndxstudio-elementor-addon' ),
								'type'  => \Elementor\Controls_Manager::COLOR,
								'selectors' => array(
									'{{WRAPPER}} .ndxstudio-icon-item:hover .ndxstudio-listicon-wrapper' => 'background-color: {{VALUE}};',
								),
							)
						);

						$elementor_object->add_group_control(
							\Elementor\Group_Control_Border::get_type(),
							array(
								'name' => 'icon_border_hover',
								'selector' => '{{WRAPPER}} .ndxstudio-icon-item:hover .ndxstudio-listicon-wrapper',
							)
						);

						$elementor_object->add_group_control(
							\Elementor\Group_Control_Box_Shadow::get_type(),
							array(
								'name' => 'icon_box_shadow_hover',
								'selector' => '{{WRAPPER}} .ndxstudio-icon-item:hover .ndxstudio-listicon-wrapper',
							)
						);

					$elementor_object->end_controls_tab();

				$elementor_object->end_controls_tabs();

				$elementor_object->add_responsive_control(
					'icon_gap',
					array(
						'label' => esc_html__( 'Icon Gap', 'ndxstudio-elementor-addon' ),
						'type'  => \Elementor\Controls_Manager::SLIDER,
						'default' => array( 'size' => 8, 'unit' => 'px' ),
						'selectors' => array(
							'{{WRAPPER}} .ndxstudio-icon-list.icon-left .ndxstudio-listicon-wrapper:not(:only-child)' => 'margin-right: {{SIZE}}{{UNIT}};',
							'{{WRAPPER}} .ndxstudio-icon-list.icon-right .ndxstudio-listicon-wrapper:not(:only-child)' => 'margin-left: {{SIZE}}{{UNIT}};',
						),
					)
				);

				$elementor_object->add_responsive_control(
					'icon_border_radius',
					array(
						'label' => esc_html__( 'Border Radius', 'ndxstudio-elementor-addon' ),
						'type'  => \Elementor\Controls_Manager::DIMENSIONS,
						'selectors' => array(
							'{{WRAPPER}} .ndxstudio-listicon-wrapper' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
						),
					)
				);

				$elementor_object->add_responsive_control(
					'icon_padding',
					array(
						'label' => esc_html__( 'Padding', 'ndxstudio-elementor-addon' ),
						'type'  => \Elementor\Controls_Manager::DIMENSIONS,
						'selectors' => array(
							'{{WRAPPER}} .ndxstudio-listicon-wrapper' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
						),
					)
				);

			$elementor_object->end_controls_section();


		// --- Text Style ---
			$elementor_object->start_controls_section(
				'ndxstudio_section_text_style',
				array(
					'label' => esc_html__( 'Text', 'ndxstudio-elementor-addon' ),
					'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
				)
			);

				$elementor_object->add_control(
					'text_alignment',
					array(
						'label' => esc_html__( 'Text Alignment', 'ndxstudio-elementor-addon' ),
						'type'  => \Elementor\Controls_Manager::CHOOSE,
						'options' => array(
							'left' => array(
								'title' => esc_html__( 'Left', 'ndxstudio-elementor-addon' ),
								'icon'  => 'eicon-text-align-left',
							),
							'center' => array(
								'title' => esc_html__( 'Center', 'ndxstudio-elementor-addon' ),
								'icon'  => 'eicon-text-align-center',
							),
							'right' => array(
								'title' => esc_html__( 'Right', 'ndxstudio-elementor-addon' ),
								'icon'  => 'eicon-text-align-right',
							),
						),
						'default' => 'left',
						'selectors' => array(
							'{{WRAPPER}} .ndxstudio-icon-text' => 'text-align: {{VALUE}};',
						),
					)
				);

				$elementor_object->add_group_control(
					\Elementor\Group_Control_Typography::get_type(),
					array(
						'name' => 'text_typography',
						'selector' => '{{WRAPPER}} .ndxstudio-icon-text',
					)
				);

				$elementor_object->start_controls_tabs( 'text_tabs_style' );

					// Normal
					$elementor_object->start_controls_tab(
						'text_tab_normal',
						array( 'label' => esc_html__( 'Normal', 'ndxstudio-elementor-addon' ) )
					);

						$elementor_object->add_control(
							'text_color',
							array(
								'label' => esc_html__( 'Color', 'ndxstudio-elementor-addon' ),
								'type'  => \Elementor\Controls_Manager::COLOR,
								'selectors' => array(
									'{{WRAPPER}} .ndxstudio-icon-text' => 'color: {{VALUE}};',
								),
							)
						);

					$elementor_object->end_controls_tab();

					// Hover
					$elementor_object->start_controls_tab(
						'text_tab_hover',
						array( 'label' => esc_html__( 'Hover', 'ndxstudio-elementor-addon' ) )
					);

						$elementor_object->add_control(
							'text_color_hover',
							array(
								'label' => esc_html__( 'Color', 'ndxstudio-elementor-addon' ),
								'type'  => \Elementor\Controls_Manager::COLOR,
								'selectors' => array(
									'{{WRAPPER}} .ndxstudio-icon-item:hover .ndxstudio-icon-text' => 'color: {{VALUE}};',
								),
							)
						);

					$elementor_object->end_controls_tab();
					
				$elementor_object->end_controls_tabs();

			$elementor_object->end_controls_section();

	}

	public function render_html( $widget_object, $settings ) {

		if ( $widget_object->widget_type != 'elementor' ) {
			return;
		}

		$output = '';

		if ( empty( $settings['list_items'] ) || ! is_array( $settings['list_items'] ) ) {
			return $output;
		}

		$icon_template_type     = ! empty( $settings['icon_template_type'] ) ? $settings['icon_template_type'] : 'ndxstudio-type-1';
		$layout_type            = ! empty( $settings['layout_type'] ) ? $settings['layout_type'] : 'vertical';
		$icon_alignment         = ! empty( $settings['icon_alignment'] ) ? $settings['icon_alignment'] : 'left';

		$list_classes = array(
			'ndxstudio-icon-list',
			'layout-' . esc_attr( $layout_type ),
			'icon-' . esc_attr( $icon_alignment ),
		);

		$output .= '<div class="ndxstudio-icon-list-wrapper '.$icon_template_type.'">';
			$output .= '<ul class="' . implode( ' ', $list_classes ) . '">';

			foreach ( $settings['list_items'] as $item ) {

				$text = ! empty( $item['list_text'] ) ? $item['list_text'] : '';
				$icon = ! empty( $item['list_icon'] ) ? $item['list_icon'] : array();
				$link = ! empty( $item['list_link']['url'] ) ? $item['list_link']['url'] : '';

				$output .= '<li class="ndxstudio-icon-item">';

						if ( ! empty( $link ) ) {
						 $url = $item['list_link']['url'];
						$target   = ! empty( $item['list_link']['is_external'] ) ? ' target="_blank"' : '';
        				$nofollow = ! empty( $item['list_link']['nofollow'] ) ? ' rel="nofollow"' : '';
						$output .= '<a href="' . esc_url( $url ) . '"' . $target . $nofollow . '>';
					}

						if ( $icon_alignment === 'left' && ! empty( $icon['value'] ) ) {
							$output .= '<span class="ndxstudio-listicon-wrapper">';
								ob_start();
								\Elementor\Icons_Manager::render_icon( $icon, array('aria-hidden' => 'true', 'class' => 'ndxstudio-listicon ndxstudio-icon-left') );
								$output .= ob_get_clean();
							$output .= '</span>';
						}

						if ( ! empty( $text ) ) {
							$output .= '<span class="ndxstudio-icon-text">' . esc_html( $text ) . '</span>';
						}

						if ( $icon_alignment === 'right' && ! empty( $icon['value'] ) ) {
							$output .= '<span class="ndxstudio-listicon-wrapper">';
								ob_start();
								\Elementor\Icons_Manager::render_icon( $icon, array('aria-hidden' => 'true', 'class' => 'ndxstudio-listicon ndxstudio-icon-right') );
								$output .= ob_get_clean();
							$output .= '</span>';
							
						}

					if ( ! empty( $link ) ) {
						$output .= '</a>';
					}

				$output .= '</li>';
			}

			$output .= '</ul>';
		$output .= '</div>';

		return $output;
	}


}

if( !function_exists( 'ndxstudio_widget_base_iconlist' ) ) {
    function ndxstudio_widget_base_iconlist() {
        return Ndxstudio_Widget_Base_IconList::instance();
    }
}