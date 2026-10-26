<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

class Ndxstudio_Widget_Base_Careers {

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
		return 'ndxstudio-careers';
	}

    public function title() {
		return esc_html__( 'Careers', 'ndxstudio-elementor-addon' );
	}

    public function icon() {
		return 'ndxstudio-widget-icon';
	}

    public function init_styles() {
		return array_merge(
            $this->cc_layout->init_styles(),
            array(
                $this->name() => NDXSTUDIO_ELEMENTOR_ADDON_DIR_URL.'inc/widgets/careers/assets/css/style.css'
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
				$this->name() => NDXSTUDIO_ELEMENTOR_ADDON_DIR_URL.'inc/widgets/careers/assets/js/script.js'
			)
        );
    }

    public function create_elementor_controls($elementor_object) {

        $elementor_object->start_controls_section( 'ndxstudio_section_settings', array(
			'label' => esc_html__( 'Careers Settings', 'ndxstudio-elementor-addon'),
		));

			$elementor_object->add_control('careers_type', array(
                'type'    => \Elementor\Controls_Manager::SELECT,
                'label'   => esc_html__('Careers Type', 'ndxstudio-elementor-addon'),
                'default' => 'type-1',
                'options' => array(
                    'type-1'    => esc_html__('Type-1', 'ndxstudio-elementor-addon'),
                    'type-2'    => esc_html__('Type-2', 'ndxstudio-elementor-addon'),
                    'type-3'    => esc_html__('Type-3', 'ndxstudio-elementor-addon'),
				),
				'description' => esc_html__('Type 3 is only for career detail page,', 'ndxstudio-elementor-addon'),
            ));

			$elementor_object->add_control('show_popup', array(
				'label'   => esc_html__('Show Popup', 'ndxstudio-elementor-addon'),
				'type'    => \Elementor\Controls_Manager::SWITCHER,
				'description' => esc_html__('Enable to show popup on career item click', 'ndxstudio-elementor-addon'),
				'label_on'     => esc_html__('Yes', 'ndxstudio-elementor-addon'),
				'label_off'    => esc_html__('No', 'ndxstudio-elementor-addon'),
				'return_value' => 'yes',
				'default'      => ''
			));

			$elementor_object->add_control('expert_length', array(
				'label'       => esc_html__('Excerpt Length', 'ndxstudio-elementor-addon'),
				'type'        => \Elementor\Controls_Manager::NUMBER,
				'default'     => 20,
				'min'         => 1,
				'max'         => 100,
				'step'        => 1,
				'description' => esc_html__('Set the number of words for the career excerpt.', 'ndxstudio-elementor-addon'),
			));

            $elementor_object->add_control('button_text', array(
                'label'       => esc_html__('Button Text', 'ndxstudio-elementor-addon'),
                'type'        => \Elementor\Controls_Manager::TEXT,
                'default'     => esc_html__('Read More', 'ndxstudio-elementor-addon'),
                'description' => esc_html__('This text will be used as the button label if the individual career does not have a custom button text set.', 'ndxstudio-elementor-addon'),
            ));

        $elementor_object->end_controls_section();

		 $elementor_object->start_controls_section( 'ndxstudio_section_query', array(
			'label' => esc_html__( 'Career Listing Settings', 'ndxstudio-elementor-addon'),
		));

            // Query posts by
            $elementor_object->add_control( 'query_posts_by', array(
                'type'    => \Elementor\Controls_Manager::SELECT,
                'label'   => esc_html__('Query Careers by', 'ndxstudio-elementor-addon'),
                'default' => 'category',
                'options' => array(
                    'category'  => esc_html__('From Category', 'ndxstudio-elementor-addon'),
                    'ids'       => esc_html__('By Specific IDs', 'ndxstudio-elementor-addon'),
                    'all'       => esc_html__('All Careers', 'ndxstudio-elementor-addon'),
                )
            ));

            // Career categories
            $elementor_object->add_control( '_career_categories', array(
                'label'       => esc_html__( 'Categories', 'ndxstudio-elementor-addon' ),
                'type'        => \Elementor\Controls_Manager::SELECT2,
                'label_block' => true,
                'multiple'    => true,
                'options'     => $this->get_career_categories(),
                'condition'   => array( 'query_posts_by' => 'category' )
            ));

            // Career IDs
            $elementor_object->add_control( '_career_ids', array(
                'label'       => esc_html__( 'Select Specific Careers', 'ndxstudio-elementor-addon' ),
                'type'        => \Elementor\Controls_Manager::SELECT2,
                'label_block' => true,
                'multiple'    => true,
                'options'     => $this->get_career_post_ids(),
                'condition'   => array( 'query_posts_by' => 'ids' )
            ));

            // Post count
            $elementor_object->add_control( '_career_count', array(
                'type'        => \Elementor\Controls_Manager::NUMBER,
                'label'       => esc_html__('Career Count', 'ndxstudio-elementor-addon'),
                'default'     => '6',
                'min'         => 1,
                'max'         => 50,
                'placeholder' => esc_html__( 'Enter career count', 'ndxstudio-elementor-addon' ),
                'condition'   => array( 'query_posts_by!' => 'ids' )
            ));
			// Post pagination
			$elementor_object->add_control( '_career_pagination', array(
				'type'        => \Elementor\Controls_Manager::SWITCHER,
				'label'       => esc_html__('Pagination', 'ndxstudio-elementor-addon'),
				'default'     => 'yes'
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
						'{{WRAPPER}} .ndxstudio-career-item' => 'text-align: {{VALUE}}; justify-content: {{VALUE}};'
					),
					'condition' => array ()
				),
				'margin' => array (
					'field_type' => 'margin',
					'selector' => array (
                        '{{WRAPPER}} .ndxstudio-career-item' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                    ),
					'condition' => array ()
				),
				'padding' => array (
					'field_type' => 'padding',
					'selector' => array (
						'{{WRAPPER}} .ndxstudio-career-item' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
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
									'selector' => '{{WRAPPER}} .ndxstudio-career-item',
									'condition' => array ()
								),
								'border' => array (
									'field_type' => 'border',
									'selector' => '{{WRAPPER}} .ndxstudio-career-item',
									'condition' => array ()
								),
								'border_radius' => array (
									'field_type' => 'border_radius',
									'selector' => array (
										'{{WRAPPER}} .ndxstudio-career-item' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
									),
									'condition' => array ()
								),
								'box_shadow' => array (
									'field_type' => 'box_shadow',
									'selector' => '{{WRAPPER}} .ndxstudio-career-item',
									'condition' => array ()
								)
							)
						),
						'hover' => array (
							'title' => esc_html__( 'Hover', 'ndxstudio-elementor-addon' ),
							'styles' => array (
								'background' => array (
									'field_type' => 'background',
									'selector' => '{{WRAPPER}} .ndxstudio-career-item:hover',
									'condition' => array ()
								),
								'border' => array (
									'field_type' => 'border',
									'selector' => '{{WRAPPER}} .ndxstudio-career-item:hover',
									'condition' => array ()
								),
								'border_radius' => array (
									'field_type' => 'border_radius',
									'selector' => array (
										'{{WRAPPER}} .ndxstudio-career-item:hover' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
									),
									'condition' => array ()
								),
								'box_shadow' => array (
									'field_type' => 'box_shadow',
									'selector' => '{{WRAPPER}} .ndxstudio-career-item:hover',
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
					'selector' => '{{WRAPPER}} .ndxstudio-career-item .ndxstudio-career-title h5',
					'condition' => array ()
				),
				'margin' => array (
					'field_type' => 'margin',
					'selector' => array (
                        '{{WRAPPER}} .ndxstudio-career-item .ndxstudio-career-title' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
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
										'{{WRAPPER}} .ndxstudio-career-item .ndxstudio-career-title h5, 
										 {{WRAPPER}} .ndxstudio-career-item .ndxstudio-career-title h5 > a' => 'color: {{VALUE}};'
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
										'{{WRAPPER}} .ndxstudio-career-item:hover .ndxstudio-career-title h5 > a:hover' => 'color: {{VALUE}};'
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
					'selector' => '{{WRAPPER}} .ndxstudio-career-item .ndxstudio-career-button > a',
					'condition' => array ()
				),
				'margin' => array (
					'field_type' => 'margin',
					'selector' => array (
                        '{{WRAPPER}} .ndxstudio-career-item .ndxstudio-career-button > a' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                    ),
					'condition' => array ()
				),
				'padding' => array (
					'field_type' => 'padding',
					'selector' => array (
						'{{WRAPPER}} .ndxstudio-career-item .ndxstudio-career-button > a' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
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
										'{{WRAPPER}} .ndxstudio-career-item .ndxstudio-career-button > a' => 'color: {{VALUE}};'
									),
									'condition' => array ()
								),
								'background' => array (
									'field_type' => 'background',
									'selector' => '{{WRAPPER}} .ndxstudio-career-item .ndxstudio-career-button > a',
									'condition' => array ()
								),
								'border' => array (
									'field_type' => 'border',
									'selector' => '{{WRAPPER}} .ndxstudio-career-item .ndxstudio-career-button > a',
									'condition' => array ()
								),
								'border_radius' => array (
									'field_type' => 'border_radius',
									'selector' => array (
										'{{WRAPPER}} .ndxstudio-career-item .ndxstudio-career-button > a' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
									),
									'condition' => array ()
								),
								'box_shadow' => array (
									'field_type' => 'box_shadow',
									'selector' => '{{WRAPPER}} .ndxstudio-career-item .ndxstudio-career-button > a',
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
										'{{WRAPPER}} .ndxstudio-career-item:hover .ndxstudio-career-button > a:focus, 
										 {{WRAPPER}} .ndxstudio-career-item:hover .ndxstudio-career-button > a:hover' => 'color: {{VALUE}};'
									),
									'condition' => array ()
								),
								'background' => array (
									'field_type' => 'background',
									'selector' => '{{WRAPPER}} .ndxstudio-career-item:hover .ndxstudio-career-button > a:focus, 
									 			   {{WRAPPER}} .ndxstudio-career-item:hover .ndxstudio-career-button > a:hover',
									'condition' => array ()
								),
								'border' => array (
									'field_type' => 'border',
									'selector' => '{{WRAPPER}} .ndxstudio-career-item:hover .ndxstudio-career-button > a:focus, 
												   {{WRAPPER}} .ndxstudio-career-item:hover .ndxstudio-career-button > a:hover',
									'condition' => array ()
								),
								'border_radius' => array (
									'field_type' => 'border_radius',
									'selector' => array (
										'{{WRAPPER}} .ndxstudio-career-item:hover .ndxstudio-career-button > a:focus, 
										 {{WRAPPER}} .ndxstudio-career-item:hover .ndxstudio-career-button > a:hover' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
									),
									'condition' => array ()
								),
								'box_shadow' => array (
									'field_type' => 'box_shadow',
									'selector' => '{{WRAPPER}} .ndxstudio-career-item:hover .ndxstudio-career-button > a:focus, 
												   {{WRAPPER}} .ndxstudio-career-item:hover .ndxstudio-career-button > a:hover',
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
            'condition' => array( '_career_pagination' => 'yes' ),
            'styles' => array (
                'alignment' => array (
                    'field_type' => 'alignment',
                    'selector' => array (
                        '{{WRAPPER}} .ndxstudio-careers-pagination' => 'text-align: {{VALUE}};'
                    ),
                    'condition' => array ()
                ),
                'margin' => array (
                    'field_type' => 'margin',
                    'selector' => array (
                        '{{WRAPPER}} .ndxstudio-careers-pagination' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                    ),
                    'condition' => array ()
                ),
                'padding' => array (
                    'field_type' => 'padding',
                    'selector' => array (
                        '{{WRAPPER}} .ndxstudio-careers-pagination' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                    ),
                    'condition' => array ()
                ),
                'typography' => array (
                    'field_type' => 'typography',
                    'selector' => '{{WRAPPER}} .ndxstudio-careers-pagination .page-numbers',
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
                                        '{{WRAPPER}} .ndxstudio-careers-pagination .page-numbers' => 'color: {{VALUE}};'
                                    ),
                                    'condition' => array ()
                                ),
                                'background' => array (
                                    'field_type' => 'background',
                                    'selector' => '{{WRAPPER}} .ndxstudio-careers-pagination .page-numbers',
                                    'condition' => array ()
                                ),
                                'border' => array (
                                    'field_type' => 'border',
                                    'selector' => '{{WRAPPER}} .ndxstudio-careers-pagination .page-numbers',
                                    'condition' => array ()
                                ),
                                'border_radius' => array (
                                    'field_type' => 'border_radius',
                                    'selector' => array (
                                        '{{WRAPPER}} .ndxstudio-careers-pagination .page-numbers' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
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
                                        '{{WRAPPER}} .ndxstudio-careers-pagination .page-numbers:hover' => 'color: {{VALUE}};'
                                    ),
                                    'condition' => array ()
                                ),
                                'background' => array (
                                    'field_type' => 'background',
                                    'selector' => '{{WRAPPER}} .ndxstudio-careers-pagination .page-numbers:hover',
                                    'condition' => array ()
                                ),
                                'border' => array (
                                    'field_type' => 'border',
                                    'selector' => '{{WRAPPER}} .ndxstudio-careers-pagination .page-numbers:hover',
                                    'condition' => array ()
                                ),
                                'border_radius' => array (
                                    'field_type' => 'border_radius',
                                    'selector' => array (
                                        '{{WRAPPER}} .ndxstudio-careers-pagination .page-numbers:hover' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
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
                                        '{{WRAPPER}} .ndxstudio-careers-pagination .page-numbers.current' => 'color: {{VALUE}};'
                                    ),
                                    'condition' => array ()
                                ),
                                'background' => array (
                                    'field_type' => 'background',
                                    'selector' => '{{WRAPPER}} .ndxstudio-careers-pagination .page-numbers.current',
                                    'condition' => array ()
                                ),
                                'border' => array (
                                    'field_type' => 'border',
                                    'selector' => '{{WRAPPER}} .ndxstudio-careers-pagination .page-numbers.current',
                                    'condition' => array ()
                                ),
                                'border_radius' => array (
                                    'field_type' => 'border_radius',
                                    'selector' => array (
                                        '{{WRAPPER}} .ndxstudio-careers-pagination .page-numbers.current' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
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

    public function render_html($widget_object, $settings) {

        if($widget_object->widget_type != 'elementor') {
            return;
        }

        $output = '';
        $classes = array ();

        $settings['module_id']    = $widget_object->get_id();
        $settings['module_class'] = 'careers';
        $settings['classes'] = $classes;
        $this->cc_layout->set_settings($settings);
        $module_layout_class = $this->cc_layout->get_item_class();

		$query_posts_by = isset($settings['query_posts_by']) ? $settings['query_posts_by'] : 'all';
        $_career_categories = isset($settings['_career_categories']) ? $settings['_career_categories'] : array();
        $_career_ids = isset($settings['_career_ids']) ? $settings['_career_ids'] : array();
        $count = isset($settings['_career_count']) ? intval($settings['_career_count']) : 6;
        $pagination_enabled = isset($settings['_career_pagination']) && $settings['_career_pagination'] === 'yes';

		// Get current page for pagination
        $paged = (get_query_var('paged')) ? get_query_var('paged') : 1;

        $form_args = array(
            'post_type'      => 'ndxstudio_careers',
            'post_status'    => 'publish',
            'posts_per_page' => $count,
            'ignore_sticky_posts' => true,
            'paged'          => $paged,
        );

        // Don't use pagination for specific IDs query
        if( $query_posts_by == 'ids' ) {
            $pagination_enabled = false;
        }

        if( !empty( $_career_categories ) && $query_posts_by == 'category' ) {
            $form_args['tax_query'] = array(
                array(
                    'taxonomy' => 'ndxstudio_career_category', 
                    'field'    => 'term_id',
                    'terms'    => $_career_categories,
                )
            );
            $warning = esc_html__('No Careers Found in Selected Categories','ndxstudio-elementor-addon');
        } elseif( $query_posts_by == 'ids' && !empty( $_career_ids ) ) {
            $form_args['post__in'] = $_career_ids;
            $form_args['posts_per_page'] = -1; 
            $warning = esc_html__('No Careers Found in Selected IDs','ndxstudio-elementor-addon');
        } else {
            $warning = esc_html__('No Careers Found','ndxstudio-elementor-addon');
        }

        $form_query = new WP_Query($form_args);

        if ($form_query->have_posts()) {


            $output .= $this->cc_layout->get_wrapper_start();

            while ($form_query->have_posts()) {

                $form_query->the_post();
                $career_id = get_the_ID();

				$career_settings = get_post_meta(get_the_ID(), '_quizora_career_settings', true);
				$career_mode_options = array(
					'full_time'  => 'Full-time',
					'part_time'  => 'Part-time',
					'internship' => 'Internship',
				);

				$career_type_options = array(
					'on_site' => 'On-site',
					'remote'  => 'Remote',
					'hybrid'  => 'Hybrid',
				);

				$career_mode_key = isset($career_settings['career_mode']) ? $career_settings['career_mode'] : 'full_time';
				$career_type_key = isset($career_settings['career_type']) ? $career_settings['career_type'] : 'on_site';
				$career_location = isset($career_settings['career_location']) ? $career_settings['career_location'] : '';

				$career_location = isset($career_settings['career_location']) ? $career_settings['career_location'] : '';
				$career_mode = isset($career_mode_options[$career_mode_key]) ? $career_mode_options[$career_mode_key] : '';
				$career_type = isset($career_type_options[$career_type_key]) ? $career_type_options[$career_type_key] : '';

				$career_style_type = !empty($settings['careers_type']) ? $settings['careers_type'] : 'type-1';
				$active_class = '';
				if ( is_singular('ndxstudio_careers') && get_queried_object_id() == $career_id ) {
					$active_class = ' dt-career-active';
				}

				if ($career_style_type === 'type-3') {
					if ( is_singular('ndxstudio_careers') && get_queried_object_id() == $career_id ) {
						$output .= '<div class="'.esc_attr($module_layout_class).'">';
						$output .= '<div class="ndxstudio-career-item ndxstudio-career-' . esc_attr($career_style_type) . '">';
							$output .= '<div class="ndxstudio-career-features-wrapper">';
								if ( !empty($career_settings['career_features']) && is_array($career_settings['career_features']) ) {
									foreach ( $career_settings['career_features'] as $feature ) {
										$feature_title = isset($feature['feature_title']) ? $feature['feature_title'] : '';
										$feature_description = isset($feature['feature_description']) ? $feature['feature_description'] : '';

										if ( $feature_title || $feature_description ) {
											$output .= '<div class="ndxstudio-career-feature-item">';

												if ($feature_title) {
													$output .= '<h6 class="ndxstudio-career-feature-title">' . esc_html($feature_title) . '</h6>';
												}

												if ($feature_description) {
													$output .= '<p class="ndxstudio-career-feature-description">' . esc_html($feature_description) . '</p>';
												}

											$output .= '</div>';
										}
									}
								} else {
									$output .= '<p>' . esc_html__('No career features found.', 'ndxstudio-elementor-addon') . '</p>';
								}
							$output .= '</div>';
						$output .= '</div>';
						$output .= '</div>';
					}
				} else {

					$output .= '<div class="'.esc_attr($module_layout_class).'">';
						$output .= '<div class="ndxstudio-career-item ndxstudio-career-' . esc_attr($career_style_type) . ' '. esc_attr( $active_class ) .'">';
							if ($career_style_type === 'type-1') {

								$output .= '<div class="ndxstudio-career-content-group">';
									$output .= '<div class="ndxstudio-career-title"><h5>';
									$title = get_the_title();
										if ($title && $settings['show_popup'] === 'yes') {
											$output .= '<a class="ndxstudio-career-popup" data-id="' . esc_attr($career_id) . '">'
												. $title . '</a>';
										}
										else{
											$output .= '<a href="' . esc_url(get_permalink()) . '">'
												. $title . '</a>';
										}
									$output .= '</h5></div>';
									$output .= '<div class="ndxstudio-career-content-wrapper">';
										if ($career_type) {
											$output .= '<span class="ndxstudio-career-type">' . esc_html($career_type) . '</span>';
										}
										if ($career_location) {
											$output .= '<span class="ndxstudio-career-location">' . esc_html($career_location) . '</span>';
										}
										if ($career_mode) {
											$output .= '<span class="ndxstudio-career-mode">' . esc_html($career_mode) . '</span>';
										}
									$output .= '</div>'; 

								$output .= '</div>';
								if ( !empty($settings['button_text']) ) {
									$output .= '<div class="ndxstudio-career-button-wrapper">';
										$output .= '<div class="ndxstudio-career-button">';
											if (isset($settings['show_popup']) && $settings['show_popup'] === 'yes') {
												$output .= '<a href="#" class="ndxstudio-career-popup" data-id="' . esc_attr($career_id) . '">'
													. esc_html($settings['button_text']) . '</a>';
											} else {
												$output .= '<a href="' . esc_url(get_permalink()) . '">'
													. esc_html($settings['button_text']) . '</a>';
											}
										$output .= '</div>';
									$output .= '</div>';
								}

								if (isset($settings['show_popup']) && $settings['show_popup'] === 'yes') {
									$output .= '<div id="career-popup-' . esc_attr($career_id) . '" class="career-popup-container" style="display:none;">';
										$output .= '<div class="career-popup-inner">';
											$output .= '<button class="career-popup-close">×</button>';
											$output .= '<div class="career-popup-content">';
												if ($career_id) {
													$post = get_post($career_id);
													if ($post) {
														setup_postdata($post);
														$output .= '<div class="career-entry-content">';
														if (\Elementor\Plugin::instance()->editor->is_edit_mode()) {
															$output .= apply_filters('the_content', $post->post_content);
														} else {
															$output .= \Elementor\Plugin::instance()->frontend->get_builder_content($post->ID);
														}

														$output .= '</div>';
														wp_reset_postdata();
													}
												}
											$output .= '</div>';
										$output .= '</div>';
									$output .= '</div>';
								}

							} elseif ($career_style_type === 'type-2') {
								$output.='<div class="ndxstudio-careers-wrapper">';
									$output .= '<div class="ndxstudio-career-title"><h5>';
										$output .= '<a href="' . esc_url(get_permalink()) . '">' . get_the_title() . '</a>';
									$output .= '</h5></div>';
								$output.='</div>';
							}


						$output .= '</div>';
					$output .= '</div>';
				}
            }


            wp_reset_postdata();
            $output .= $this->cc_layout->get_column_edit_mode_css();
            $output .= $this->cc_layout->get_wrapper_end();
        } else {
			$output .= '<p class="ndxstudio-career-warning">' . esc_html($warning) . '</p>';
		}

        return $output;
    }

	private function get_career_categories() {
        $categories = array();
        
        $terms = get_terms(array(
            'taxonomy' => 'ndxstudio_career_category', 
            'hide_empty' => false,
        ));
        
        if (!is_wp_error($terms) && !empty($terms)) {
            foreach ($terms as $term) {
                $categories[$term->term_id] = $term->name;
            }
        }
        
        return $categories;
    }

	private function get_career_post_ids() {
        $careers = array();
        
        $posts = get_posts(array(
            'post_type' => 'ndxstudio_careers',
            'post_status' => 'publish',
            'posts_per_page' => -1,
        ));
        
        if (!empty($posts)) {
            foreach ($posts as $post) {
                $careers[$post->ID] = $post->post_title;
            }
        }
        
        return $careers;
    }

}


if( !function_exists( 'ndxstudio_widget_base_careers' ) ) {
    function ndxstudio_widget_base_careers() {
        return Ndxstudio_Widget_Base_Careers::instance();
    }
}