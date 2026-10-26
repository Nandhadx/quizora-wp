<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

class Ndxstudio_Widget_Base_Services {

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
		return 'ndxstudio-services';
	}

    public function title() {
		return esc_html__( 'Services', 'ndxstudio-elementor-addon' );
	}

    public function icon() {
		return 'ndxstudio-widget-icon';
	}

    public function init_styles() {
		return array_merge(
            $this->cc_layout->init_styles(),
            array(
                $this->name() => NDXSTUDIO_ELEMENTOR_ADDON_DIR_URL.'inc/widgets/services/assets/css/style.css'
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
            array(
				$this->name() => NDXSTUDIO_ELEMENTOR_ADDON_DIR_URL.'inc/widgets/services/assets/js/script.js'
			)
        );
    }

    public function create_elementor_controls($elementor_object) {

        $elementor_object->start_controls_section( 'ndxstudio_section_settings', array(
			'label' => esc_html__( 'Services Settings', 'ndxstudio-elementor-addon'),
		));

            $elementor_object->add_control('services_type', array(
                'type'    => \Elementor\Controls_Manager::SELECT,
                'label'   => esc_html__('Services Type', 'ndxstudio-elementor-addon'),
                'default' => 'type-1',
                'options' => array(
                    'type-1'    => esc_html__('Type-1', 'ndxstudio-elementor-addon'),
                    'type-2'    => esc_html__('Type-2', 'ndxstudio-elementor-addon'),
                    'type-3'    => esc_html__('Type-3', 'ndxstudio-elementor-addon')
                )
            ));
			$elementor_object->add_control( 'services_title_tag', array(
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
					'div' => 'div',
					'span' => 'span',
				)
			) );
			$elementor_object->add_control( 'show_price', array(
				'label'   => esc_html__( 'Show Price', 'ndxstudio-elementor-addon' ),
				'type'    => \Elementor\Controls_Manager::SWITCHER,
				'label_on'     => esc_html__( 'Yes', 'ndxstudio-elementor-addon' ),
                'label_off'    => esc_html__( 'No', 'ndxstudio-elementor-addon' ),
				'return_value' => 'true',
                'default'      => ''
			) );

			$elementor_object->add_control('show_active_class', array(
				'label'   => esc_html__('Show Active Class', 'ndxstudio-elementor-addon'),
				'type'    => \Elementor\Controls_Manager::SWITCHER,
				'label_on'     => esc_html__('Yes', 'ndxstudio-elementor-addon'),
				'label_off'    => esc_html__('No', 'ndxstudio-elementor-addon'),
				'return_value' => 'true',
				'default'      => ''
			));
			$elementor_object->add_control('active_class_trigger', array(
				'label'     => esc_html__( 'Trigger Type', 'ndxstudio-elementor-addon' ),
				'type'      => \Elementor\Controls_Manager::SELECT,
				'default'   => 'hover',
				'options'   => array(
					'hover' => esc_html__( 'On Hover', 'ndxstudio-elementor-addon' ),
					'click' => esc_html__( 'On Click', 'ndxstudio-elementor-addon' ),
				),
				'condition' => array(
					'show_active_class' => 'true',
				),
			) );
			$elementor_object->add_control(
				'default_active_value',
				array(
					'label'   => esc_html__('Default Active Value', 'ndxstudio-elementor-addon'),
					'type'    => \Elementor\Controls_Manager::NUMBER,
					'default' => 1,
					'condition' => [
						'show_active_class' => 'true',
					],
				)
			);
            $elementor_object->add_control('button_text', array(
                'label'       => esc_html__('Button Text', 'ndxstudio-elementor-addon'),
                'type'        => \Elementor\Controls_Manager::TEXT,
                'default'     => esc_html__('Explore the service', 'ndxstudio-elementor-addon'),
                'description' => esc_html__('This text will be used as the button label if the individual service does not have a custom button text set.', 'ndxstudio-elementor-addon'),
            ));

        $elementor_object->end_controls_section();

		$elementor_object->start_controls_section( 'ndxstudio_section_query', array(
			'label' => esc_html__( 'Service Listing Settings', 'ndxstudio-elementor-addon'),
		));

            // Query posts by
            $elementor_object->add_control( 'query_posts_by', array(
                'type'    => \Elementor\Controls_Manager::SELECT,
                'label'   => esc_html__('Query Services by', 'ndxstudio-elementor-addon'),
                'default' => 'category',
                'options' => array(
                    'category'  => esc_html__('From Category', 'ndxstudio-elementor-addon'),
                    'ids'       => esc_html__('By Specific IDs', 'ndxstudio-elementor-addon'),
                    'all'       => esc_html__('All Services', 'ndxstudio-elementor-addon'),
                )
            ));

            // Service categories
            $elementor_object->add_control( '_service_categories', array(
                'label'       => esc_html__( 'Categories', 'ndxstudio-elementor-addon' ),
                'type'        => \Elementor\Controls_Manager::SELECT2,
                'label_block' => true,
                'multiple'    => true,
                'options'     => $this->get_service_categories(),
                'condition'   => array( 'query_posts_by' => 'category' )
            ));

            // Service IDs
            $elementor_object->add_control( '_service_ids', array(
                'label'       => esc_html__( 'Select Specific Services', 'ndxstudio-elementor-addon' ),
                'type'        => \Elementor\Controls_Manager::SELECT2,
                'label_block' => true,
                'multiple'    => true,
                'options'     => $this->get_service_post_ids(),
                'condition'   => array( 'query_posts_by' => 'ids' )
            ));

            // Post count
            $elementor_object->add_control( '_service_count', array(
                'type'        => \Elementor\Controls_Manager::NUMBER,
                'label'       => esc_html__('Service Count', 'ndxstudio-elementor-addon'),
                'default'     => '6',
                'min'         => 1,
                'max'         => 50,
                'placeholder' => esc_html__( 'Enter service count', 'ndxstudio-elementor-addon' ),
                'condition'   => array( 'query_posts_by!' => 'ids' )
            ));
			// Post pagination
			$elementor_object->add_control( '_service_pagination', array(
				'type'        => \Elementor\Controls_Manager::SWITCHER,
				'label'       => esc_html__('Pagination', 'ndxstudio-elementor-addon'),
				'default'     => 'yes'
			));
			$elementor_object->add_control('_service_excerpt_length', array(
				'type'        => \Elementor\Controls_Manager::NUMBER,
				'label'       => esc_html__('Excerpt Length', 'ndxstudio-elementor-addon'),
				'default'     => '20'
			));

        $elementor_object->end_controls_section();

		$this->cc_layout->get_controls($elementor_object);

        // Items
        $this->cc_style->get_style_controls($elementor_object, array (
			'slug' => 'item',
			'title' => esc_html__( 'Item', 'ndxstudio-elementor-addon' ),
			'styles' => array (
				'alignment' => array (
					'field_type' => 'alignment',
                    'control_type' => 'responsive',
                    'default' => 'center',
					'selector' => array (
						'{{WRAPPER}} .ndxstudio-service-item' => 'text-align: {{VALUE}}; justify-content: {{VALUE}};'
					),
					'condition' => array ()
				),
				'margin' => array (
					'field_type' => 'margin',
					'selector' => array (
                        '{{WRAPPER}} .ndxstudio-service-item' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                    ),
					'condition' => array ()
				),
				'padding' => array (
					'field_type' => 'padding',
					'selector' => array (
						'{{WRAPPER}} .ndxstudio-service-item' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
					),
					'condition' => array ()
				),
				'tabs' => array (
					'field_type' => 'tabs',
					'tab_items' => array (
						'normal' => array (
							'title' => esc_html__( 'Normal', 'ndxstudio-elementor-addon' ),
							'styles' => array (
								'background' => array (
									'field_type' => 'background',
									'selector' => '{{WRAPPER}} .ndxstudio-service-item',
									'condition' => array ()
								),
								'border' => array (
									'field_type' => 'border',
									'selector' => '{{WRAPPER}} .ndxstudio-service-item',
									'condition' => array ()
								),
								'border_radius' => array (
									'field_type' => 'border_radius',
									'selector' => array (
										'{{WRAPPER}} .ndxstudio-service-item' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
									),
									'condition' => array ()
								),
								'box_shadow' => array (
									'field_type' => 'box_shadow',
									'selector' => '{{WRAPPER}} .ndxstudio-service-item',
									'condition' => array ()
								)
							)
						),
						'hover' => array (
							'title' => esc_html__( 'Hover', 'ndxstudio-elementor-addon' ),
							'styles' => array (
								'background' => array (
									'field_type' => 'background',
									'selector' => '{{WRAPPER}} .ndxstudio-service-item:hover',
									'condition' => array ()
								),
								'border' => array (
									'field_type' => 'border',
									'selector' => '{{WRAPPER}} .ndxstudio-service-item:hover',
									'condition' => array ()
								),
								'border_radius' => array (
									'field_type' => 'border_radius',
									'selector' => array (
										'{{WRAPPER}} .ndxstudio-service-item:hover' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
									),
									'condition' => array ()
								),
								'box_shadow' => array (
									'field_type' => 'box_shadow',
									'selector' => '{{WRAPPER}} .ndxstudio-service-item:hover',
									'condition' => array ()
								)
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
						'{{WRAPPER}} .ndxstudio-service-item .ndxstudio-service-image' => 'text-align: {{VALUE}}; justify-content: {{VALUE}};'
					),
					'condition' => array ()
				),
				'width' => array (
					'field_type' => 'width',
					'selector' => array (
                        '{{WRAPPER}} .ndxstudio-service-item .ndxstudio-service-image > a' => 'width: {{SIZE}}{{UNIT}};'
                    ),
					'condition' => array ()
				),
				'height' => array (
					'field_type' => 'height',
					'selector' => array (
                        '{{WRAPPER}} .ndxstudio-service-item .ndxstudio-service-image > a' => 'height: {{SIZE}}{{UNIT}};'
                    ),
					'condition' => array ()
				),
				'margin' => array (
					'field_type' => 'margin',
					'selector' => array (
                        '{{WRAPPER}} .ndxstudio-service-item .ndxstudio-service-image' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                    ),
					'condition' => array ()
				),
				'padding' => array (
					'field_type' => 'padding',
					'selector' => array (
						'{{WRAPPER}} .ndxstudio-service-item .ndxstudio-service-image > a' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
					),
					'condition' => array ()
				),
				'border' => array (
					'field_type' => 'border',
					'selector' => '{{WRAPPER}} .ndxstudio-service-item .ndxstudio-service-image > a',
					'condition' => array ()
				),
				'border_radius' => array (
					'field_type' => 'border_radius',
					'selector' => array (
						'{{WRAPPER}} .ndxstudio-service-item .ndxstudio-service-image > a' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
					),
					'condition' => array ()
				),
				'box_shadow' => array (
					'field_type' => 'box_shadow',
					'selector' => '{{WRAPPER}} .ndxstudio-service-item .ndxstudio-service-image > a',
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
                        '{{WRAPPER}} .ndxstudio-service-item .ndxstudio-service-type-icon' => 'font-size: {{SIZE}}{{UNIT}};'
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
						'{{WRAPPER}} .ndxstudio-service-item .ndxstudio-service-type-icon' => 'width: {{SIZE}}{{UNIT}};'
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
						'{{WRAPPER}} .ndxstudio-service-item .ndxstudio-service-type-icon' => 'height: {{SIZE}}{{UNIT}};'
					)
				),
				'margin' => array (
					'field_type' => 'margin',
					'selector' => array (
                        '{{WRAPPER}} .ndxstudio-service-item .ndxstudio-service-type-icon' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                    ),
					'condition' => array ()
				),
				'padding' => array (
					'field_type' => 'padding',
					'selector' => array (
						'{{WRAPPER}} .ndxstudio-service-item .ndxstudio-service-type-icon' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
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
										'{{WRAPPER}} .ndxstudio-service-item .ndxstudio-service-type-icon' => 'color: {{VALUE}};'
									),
									'condition' => array ()
								),
								'background' => array (
									'field_type' => 'background',
									'selector' => '{{WRAPPER}} .ndxstudio-service-item .ndxstudio-service-type-icon',
									'condition' => array ()
								),
								'border' => array (
									'field_type' => 'border',
									'selector' => '{{WRAPPER}} .ndxstudio-service-item .ndxstudio-service-type-icon',
									'condition' => array ()
								),
								'border_radius' => array (
									'field_type' => 'border_radius',
									'selector' => array (
										'{{WRAPPER}}  .ndxstudio-service-item .ndxstudio-service-type-icon' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
									),
									'condition' => array ()
								),
								'box_shadow' => array (
									'field_type' => 'box_shadow',
									'selector' => '{{WRAPPER}} .ndxstudio-service-item .ndxstudio-service-type-icon',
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
										'{{WRAPPER}} .ndxstudio-service-item:hover .ndxstudio-service-type-icon' => 'color: {{VALUE}};'
									),
									'condition' => array ()
								),
								'background' => array (
									'field_type' => 'background',
									'selector' => '{{WRAPPER}} .ndxstudio-service-item:hover .ndxstudio-service-type-icon',
									'condition' => array ()
								),
								'border' => array (
									'field_type' => 'border',
									'selector' => '{{WRAPPER}} .ndxstudio-service-item:hover .ndxstudio-service-type-icon',
									'condition' => array ()
								),
								'border_radius' => array (
									'field_type' => 'border_radius',
									'selector' => array (
										'{{WRAPPER}} .ndxstudio-service-item:hover .ndxstudio-service-type-icon' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
									),
									'condition' => array ()
								),
								'box_shadow' => array (
									'field_type' => 'box_shadow',
									'selector' => '{{WRAPPER}} .ndxstudio-service-item:hover .ndxstudio-service-type-icon',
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
					'selector' => '{{WRAPPER}} .ndxstudio-service-item .ndxstudio-service-title .ndxstudio-content-text',
					'condition' => array ()
				),
				'margin' => array (
					'field_type' => 'margin',
					'selector' => array (
                        '{{WRAPPER}} .ndxstudio-service-item .ndxstudio-service-title' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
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
										'{{WRAPPER}} .ndxstudio-service-item .ndxstudio-service-title .ndxstudio-content-text, 
										 {{WRAPPER}} .ndxstudio-service-item .ndxstudio-service-title .ndxstudio-content-text > a' => 'color: {{VALUE}};'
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
										'{{WRAPPER}} .ndxstudio-service-item:hover .ndxstudio-service-title .ndxstudio-content-text > a:hover' => 'color: {{VALUE}};'
									),
									'condition' => array ()
								),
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
					'selector' => '{{WRAPPER}} .ndxstudio-service-item .ndxstudio-service-description',
					'condition' => array ()
				),
				'margin' => array (
					'field_type' => 'margin',
					'selector' => array (
                        '{{WRAPPER}} .ndxstudio-service-item .ndxstudio-service-description' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                    ),
					'condition' => array ()
				),
				'padding' => array (
					'field_type' => 'padding',
					'selector' => array (
						'{{WRAPPER}} .ndxstudio-service-item .ndxstudio-service-description' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
					),
					'condition' => array ()
				),
				'color' => array (
					'field_type' => 'color',
					'selector' => array (
						'{{WRAPPER}} .ndxstudio-service-item .ndxstudio-service-description' => 'color: {{VALUE}};'
					),
					'condition' => array ()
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
					'selector' => '{{WRAPPER}} .ndxstudio-service-item .ndxstudio-service-button > a',
					'condition' => array ()
				),
				'margin' => array (
					'field_type' => 'margin',
					'selector' => array (
                        '{{WRAPPER}} .ndxstudio-service-item .ndxstudio-service-button > a' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                    ),
					'condition' => array ()
				),
				'padding' => array (
					'field_type' => 'padding',
					'selector' => array (
						'{{WRAPPER}} .ndxstudio-service-item .ndxstudio-service-button > a' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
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
										'{{WRAPPER}} .ndxstudio-service-item .ndxstudio-service-button > a' => 'color: {{VALUE}};'
									),
									'condition' => array ()
								),
								'background' => array (
									'field_type' => 'background',
									'selector' => '{{WRAPPER}} .ndxstudio-service-item .ndxstudio-service-button > a',
									'condition' => array ()
								),
								'border' => array (
									'field_type' => 'border',
									'selector' => '{{WRAPPER}} .ndxstudio-service-item .ndxstudio-service-button > a',
									'condition' => array ()
								),
								'border_radius' => array (
									'field_type' => 'border_radius',
									'selector' => array (
										'{{WRAPPER}} .ndxstudio-service-item .ndxstudio-service-button > a' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
									),
									'condition' => array ()
								),
								'box_shadow' => array (
									'field_type' => 'box_shadow',
									'selector' => '{{WRAPPER}} .ndxstudio-service-item .ndxstudio-service-button > a',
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
										'{{WRAPPER}} .ndxstudio-service-item:hover .ndxstudio-service-button > a:focus, 
										 {{WRAPPER}} .ndxstudio-service-item:hover .ndxstudio-service-button > a:hover' => 'color: {{VALUE}};'
									),
									'condition' => array ()
								),
								'background' => array (
									'field_type' => 'background',
									'selector' => '{{WRAPPER}} .ndxstudio-service-item:hover .ndxstudio-service-button > a:focus, 
									 			   {{WRAPPER}} .ndxstudio-service-item:hover .ndxstudio-service-button > a:hover',
									'condition' => array ()
								),
								'border' => array (
									'field_type' => 'border',
									'selector' => '{{WRAPPER}} .ndxstudio-service-item:hover .ndxstudio-service-button > a:focus, 
												   {{WRAPPER}} .ndxstudio-service-item:hover .ndxstudio-service-button > a:hover',
									'condition' => array ()
								),
								'border_radius' => array (
									'field_type' => 'border_radius',
									'selector' => array (
										'{{WRAPPER}} .ndxstudio-service-item:hover .ndxstudio-service-button > a:focus, 
										 {{WRAPPER}} .ndxstudio-service-item:hover .ndxstudio-service-button > a:hover' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
									),
									'condition' => array ()
								),
								'box_shadow' => array (
									'field_type' => 'box_shadow',
									'selector' => '{{WRAPPER}} .ndxstudio-service-item:hover .ndxstudio-service-button > a:focus, 
												   {{WRAPPER}} .ndxstudio-service-item:hover .ndxstudio-service-button > a:hover',
									'condition' => array ()
								)
							)
						)
					)
				)
			)
		));

		// Pagination Styles
        $this->cc_style->get_style_controls($elementor_object, array (
            'slug' => 'pagination',
            'title' => esc_html__( 'Pagination', 'ndxstudio-elementor-addon' ),
            'condition' => array( '_service_pagination' => 'yes' ),
            'styles' => array (
                'alignment' => array (
                    'field_type' => 'alignment',
                    'selector' => array (
                        '{{WRAPPER}} .ndxstudio-services-pagination' => 'text-align: {{VALUE}};'
                    ),
                    'condition' => array ()
                ),
                'margin' => array (
                    'field_type' => 'margin',
                    'selector' => array (
                        '{{WRAPPER}} .ndxstudio-services-pagination' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                    ),
                    'condition' => array ()
                ),
                'padding' => array (
                    'field_type' => 'padding',
                    'selector' => array (
                        '{{WRAPPER}} .ndxstudio-services-pagination' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                    ),
                    'condition' => array ()
                ),
                'typography' => array (
                    'field_type' => 'typography',
                    'selector' => '{{WRAPPER}} .ndxstudio-services-pagination .page-numbers',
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
                                        '{{WRAPPER}} .ndxstudio-services-pagination .page-numbers' => 'color: {{VALUE}};'
                                    ),
                                    'condition' => array ()
                                ),
                                'background' => array (
                                    'field_type' => 'background',
                                    'selector' => '{{WRAPPER}} .ndxstudio-services-pagination .page-numbers',
                                    'condition' => array ()
                                ),
                                'border' => array (
                                    'field_type' => 'border',
                                    'selector' => '{{WRAPPER}} .ndxstudio-services-pagination .page-numbers',
                                    'condition' => array ()
                                ),
                                'border_radius' => array (
                                    'field_type' => 'border_radius',
                                    'selector' => array (
                                        '{{WRAPPER}} .ndxstudio-services-pagination .page-numbers' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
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
                                        '{{WRAPPER}} .ndxstudio-services-pagination .page-numbers:hover' => 'color: {{VALUE}};'
                                    ),
                                    'condition' => array ()
                                ),
                                'background' => array (
                                    'field_type' => 'background',
                                    'selector' => '{{WRAPPER}} .ndxstudio-services-pagination .page-numbers:hover',
                                    'condition' => array ()
                                ),
                                'border' => array (
                                    'field_type' => 'border',
                                    'selector' => '{{WRAPPER}} .ndxstudio-services-pagination .page-numbers:hover',
                                    'condition' => array ()
                                ),
                                'border_radius' => array (
                                    'field_type' => 'border_radius',
                                    'selector' => array (
                                        '{{WRAPPER}} .ndxstudio-services-pagination .page-numbers:hover' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                                    ),
                                    'condition' => array ()
                                ),
                            )
                        ),
                        'active' => array (
                            'title' => esc_html__( 'Active', 'ndxstudio-elementor-addon' ),
                            'styles' => array (
                                'color' => array (
                                    'field_type' => 'color',
                                    'selector' => array (
                                        '{{WRAPPER}} .ndxstudio-services-pagination .page-numbers.current' => 'color: {{VALUE}};'
                                    ),
                                    'condition' => array ()
                                ),
                                'background' => array (
                                    'field_type' => 'background',
                                    'selector' => '{{WRAPPER}} .ndxstudio-services-pagination .page-numbers.current',
                                    'condition' => array ()
                                ),
                                'border' => array (
                                    'field_type' => 'border',
                                    'selector' => '{{WRAPPER}} .ndxstudio-services-pagination .page-numbers.current',
                                    'condition' => array ()
                                ),
                                'border_radius' => array (
                                    'field_type' => 'border_radius',
                                    'selector' => array (
                                        '{{WRAPPER}} .ndxstudio-services-pagination .page-numbers.current' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                                    ),
                                    'condition' => array ()
                                ),
                            )
                        )
                    )
                )
            )
        ));

        // Carousel
        $this->cc_layout->get_carousel_style_controls($elementor_object, array ('layout' => 'carousel'));

    }
	public function render_html($widget_object, $settings)
	{
		if ($widget_object->widget_type !== 'elementor') {
			return;
		}
		$show_active = '';
		$settings['module_id']    = $widget_object->get_id();
		$settings['module_class'] = 'services';
		$classes = array();
		$settings['custom_attributes'] = array(
			'show_active_class' => $settings['show_active_class'],
			'active_class_trigger' => $settings['active_class_trigger'],
			'default_active_value' => $settings['default_active_value']
		);
		if ($settings['show_active_class'] == true) {
			// array_push($classes, 'ndxstudio-service-active-hover');
		}
		$this->cc_layout->set_settings($settings);
		$module_layout_class = $this->cc_layout->get_item_class();
		$query_posts_by      = $settings['query_posts_by'] ?? 'all';
		$_service_categories = $settings['_service_categories'] ?? [];
		$_service_ids        = $settings['_service_ids'] ?? [];
		$count               = intval($settings['_service_count'] ?? 6);
		$pagination_enabled  = ($settings['_service_pagination'] ?? '') === 'yes';
		$paged = max(1, get_query_var('paged') ?: get_query_var('page') ?: 1);
		$args = [
			'post_type'           => 'ndxstudio_services',
			'post_status'         => 'publish',
			'posts_per_page'      => $count,
			'ignore_sticky_posts' => true,
			'paged'               => $paged,
		];
		if ($query_posts_by === 'ids') {
			$args['post__in'] = $_service_ids;
			$args['posts_per_page'] = -1;
			$pagination_enabled = false;
		} elseif ($query_posts_by === 'category' && !empty($_service_categories)) {
			$args['tax_query'] = [[
				'taxonomy' => 'ndxstudio_service_category',
				'field'    => 'term_id',
				'terms'    => $_service_categories,
			]];
		}
		$query = new WP_Query($args);
		if (!$query->have_posts()) {
			return esc_html__('No Services Found', 'ndxstudio-elementor-addon');
		}
		$output  = $this->cc_layout->get_wrapper_start();
		while ($query->have_posts()) {
			$query->the_post();
			$service_id      = get_the_ID();
			$service_settings = get_post_meta($service_id, '_quizora_service_settings', true);
			$enable_video = get_post_meta($service_id, 'enable_service_video', true);
			$excerpt_length = '';
			if ( isset( $settings['_service_excerpt_length'] ) && is_numeric( $settings['_service_excerpt_length'] ) && $settings['_service_excerpt_length'] > 0 ) {$excerpt_length = (int) $settings['_service_excerpt_length'];}
			$video_url = get_post_meta($service_id, 'service_video_url', true);
			$icon        = $service_settings['service_icon'] ?? '';
			$secondary_service_image  = $service_settings['secondary_service_image'] ?? '';
			$poster_url = get_the_post_thumbnail_url( $service_id, 'full' );
			$price       = $service_settings['service_price'] ?? '';
			$title_tag = $settings['services_title_tag'];
			$offerprice  = $service_settings['service_offer_price'] ?? '';
			$duration    = $service_settings['service_price_duration'] ?? '';
			$service_type = $settings['services_type'] ?? 'type-1';
			$button_text  = $settings['button_text'] ?? '';
			$global_settings = get_option('_quizora_service_settings', []);
			$symbol = esc_html($global_settings['currency_symbol'] ?? '');
			$duration_label = match ($duration) {
				'day'   => esc_html__(' / day', 'ndxstudio-elementor-addon'),
				'month' => esc_html__(' / month', 'ndxstudio-elementor-addon'),
				'year'  => esc_html__(' / year', 'ndxstudio-elementor-addon'),
				default => '',
			};

			$output .= '<div class="' . esc_attr($module_layout_class) . ' ">';
			$data_img = '';
			if($service_type === 'type-1' && !empty($poster_url)) {
				$data_img = ' data-img="'.esc_url($poster_url).'"';
			}
			$output .= '<div class="ndxstudio-service-item ndxstudio-' . esc_attr($service_type) . ' ' . esc_attr($show_active) . '"' . $data_img . '>';
			$permalink = esc_url( get_permalink( $service_id ) );
			$title     = esc_html( get_the_title( $service_id ) );
			$link_open  = '<a href="' . $permalink . '">';
			$link_close = '</a>';
			if ( $service_type === 'type-1' ) {
			// Service - Type 1 - (Media - Image,) (Content - Icon,Title, decription, button)
				// Media wrapper
				$output .= '<div class="ndxstudio-service-media-group">';
					// Image
					$output .= '<div class="ndxstudio-service-image">';
						$output .= $this->render_service_image( $service_id );
					$output .= '</div>';
				$output .= '</div>';
				// Content wrapper
				$output .= '<div class="ndxstudio-service-content-group">';
					//Icon
					$output .= '<div class="ndxstudio-service-icon">';
						$output .= $this->render_service_icon($icon);
					$output .= '</div>';
					// Title
					$output .= '<div class="ndxstudio-service-title">';
						 $output .= '<' . esc_attr($title_tag) . '>' . $link_open . esc_html($title) . $link_close . '</' . esc_attr($title_tag) . '>';
					$output .= '</div>';
					// Description
					$excerpt = wp_trim_words( get_the_excerpt( $service_id ), $excerpt_length );
					if ($excerpt) {
						$output .= '<div class="ndxstudio-service-description">';
						$output .= '<span>' . esc_html($excerpt) . '</span>';
						$output .= '</div>';
					}
					// Button
					$output .= '<div class="ndxstudio-service-button">';
						$output .= $link_open . esc_html( $button_text ) .'<span class="ndxstudio-service-button-icon"></span>'. $link_close;
					$output .= '</div>';
				$output .= '</div>';

			}elseif($service_type === 'type-2'){
			// Service - Type 2 - (Media - Image, Description) (Content - Title)
				$output .= '<div class="ndxstudio-service-media-group">';
					// Image
					$output .= '<div class="ndxstudio-service-image">';
						$output .= $this->render_service_image( $service_id );
					$output .= '</div>';
					$output .= '<div class="ndxstudio-service-content-group">';
					$output .= '<div class="ndxstudio-service-title">';
					$output .= '<' . esc_attr($title_tag) . '>' . $link_open . esc_html($title) . $link_close . '</' . esc_attr($title_tag) . '>';
					$output .= '</div>';
					// Description
					$excerpt = wp_trim_words( get_the_excerpt( $service_id ), $excerpt_length );
					if ($excerpt) {
						$output .= '<div class="ndxstudio-service-description">';
						$output .= '<span>' . esc_html($excerpt) . '</span>';
						$output .= '</div>';
					}
				$output .= '</div>';
				// Content wrapper
					// Title
				
				$output .= '</div>';
			}
			$output .= '</div>';
			$output .= '</div>';
		}
		wp_reset_postdata();
		if ($pagination_enabled) {
			$output .= $this->render_pagination($query);
		}
		$output .= $this->cc_layout->get_column_edit_mode_css();
		$output .= $this->cc_layout->get_wrapper_end();
		return $output;
	}
	private function render_pagination($query)
	{
		$big = 999999999;

		$links = paginate_links([
			'base'      => str_replace($big, '%#%', esc_url(get_pagenum_link($big))),
			'format'    => '?paged=%#%',
			'current'   => max(1, get_query_var('paged')),
			'total'     => $query->max_num_pages,
			'type'      => 'list',
			'prev_text' => '&laquo;',
			'next_text' => '&raquo;',
		]);

		if ($links) {
			return '<div class="ndxstudio-pagination">' . $links . '</div>';
		}

		return '';
	}



	public function render_service_icon($icon) {
        
        $output = '';

        if (!empty($icon)) {
            if (strpos($icon, '.svg') !== false) {
                $svg_path = ABSPATH . str_replace(site_url('/'), '', $icon);
                if (file_exists($svg_path)) {
                    $svg_content = file_get_contents($svg_path);
                    if ($svg_content !== false) {
                        $output .= '<div class="ndxstudio-service-type-icon svg-icon">' . $svg_content . '</div>';
                    }
                }
            } else {
                $output .= '<div class="ndxstudio-service-type-icon"><img src="' . esc_url($icon) . '" alt="Service Icon" title="Service Icon"/></div>';
            }
        }

        return $output;
    }

    public function render_service_image($service_id) {

		if (has_post_thumbnail($service_id)) {

			$image = get_the_post_thumbnail($service_id, 'full');
			$permalink = get_permalink($service_id);

			return '<a href="' . esc_url($permalink) . '">' . $image . '</a>';

		} else {

			$title = get_the_title($service_id);
			$permalink = get_permalink($service_id);
			$img_tag = '<img src="https://dummyimage.com/1200x800/cccccc/999999.jpg?text=' . esc_attr($title) . '" alt="' . esc_attr($title) . '" />';

			return '<a href="' . esc_url($permalink) . '">' . $img_tag . '</a>';
		}

    }

	private function get_service_categories() {
        $categories = array();
        
        $terms = get_terms(array(
            'taxonomy' => 'ndxstudio_service_category', // Adjust this to your actual service category taxonomy
            'hide_empty' => false,
        ));
        
        if (!is_wp_error($terms) && !empty($terms)) {
            foreach ($terms as $term) {
                $categories[$term->term_id] = $term->name;
            }
        }
        
        return $categories;
    }

	private function get_service_post_ids() {
        $services = array();
        
        $posts = get_posts(array(
            'post_type' => 'ndxstudio_services',
            'post_status' => 'publish',
            'posts_per_page' => -1,
        ));
        
        if (!empty($posts)) {
            foreach ($posts as $post) {
                $services[$post->ID] = $post->post_title;
            }
        }
        
        return $services;
    }

}


if( !function_exists( 'ndxstudio_widget_base_services' ) ) {
    function ndxstudio_widget_base_services() {
        return Ndxstudio_Widget_Base_Services::instance();
    }
}