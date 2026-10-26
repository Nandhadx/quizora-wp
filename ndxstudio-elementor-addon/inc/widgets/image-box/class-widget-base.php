<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

class Ndxstudio_Widget_Base_Image_Box {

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
			$options_group = array( 'default' );
			$options['default'] = array(
				'image'         => esc_html__( 'Image', 'ndxstudio-elementor-addon'),
				'additional_image' => esc_html__( 'Additional Image', 'ndxstudio-elementor-addon'),
				'icon'          => esc_html__( 'Icon', 'ndxstudio-elementor-addon'),
				'title'         => esc_html__( 'Title', 'ndxstudio-elementor-addon'),
				'sub_title'     => esc_html__( 'Sub Title', 'ndxstudio-elementor-addon'),
				'description'   => esc_html__( 'Description', 'ndxstudio-elementor-addon'),
				'link'          => esc_html__( 'Link', 'ndxstudio-elementor-addon'),
				'button'        => esc_html__( 'Button', 'ndxstudio-elementor-addon'),
				'video_popup'   => esc_html__( 'Video Popup', 'ndxstudio-elementor-addon')
			);

		// Group 1 content positions
			$group1_content_position_elements = array(
				'image'           => esc_html__( 'Image', 'ndxstudio-elementor-addon'),
				'additional_image' => esc_html__( 'Additional Image', 'ndxstudio-elementor-addon'),
				'icon'            => esc_html__( 'Icon', 'ndxstudio-elementor-addon'),
				'title'           => esc_html__( 'Title', 'ndxstudio-elementor-addon'),
				'sub_title'       => esc_html__( 'Sub Title', 'ndxstudio-elementor-addon')
			);
			$group1_content_positions = ndxstudio_elementor_format_repeater_values($group1_content_position_elements);


		// Group 2 content positions
			$group2_content_position_elements = array(
				'description'     => esc_html__( 'Description', 'ndxstudio-elementor-addon'),
				'button'          => esc_html__( 'Button', 'ndxstudio-elementor-addon')
			);
			$group2_content_positions = ndxstudio_elementor_format_repeater_values($group2_content_position_elements);

		// Content position elements
			$content_position_elements = array_merge($group1_content_position_elements, $group2_content_position_elements);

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
					'video_popup' => array(
						'url' => 'https://www.youtube.com/watch?v=example',
						'icon' => 'fas fa-play',
						'icon_library' => 'fa-solid',
						'icon_shape' => 'circle',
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
					'video_popup' => array(
						'url' => 'https://www.youtube.com/watch?v=example',
						'icon' => 'fas fa-play',
						'icon_library' => 'fa-solid',
						'icon_shape' => 'circle',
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
				'jsSlug'          => 'ndxstudioRepeaterImageBoxContent',
				'title'           => esc_html__( 'Carousel Items', 'ndxstudio-elementor-addon' ),
				'icon_default_library' => array (
					'value'               => 'far fa-paper-plane',
					'library'             => 'fa-regular'
				),
				'description'     => ''
			);

		// Initialize depandant class
			$this->cc_repeater_contents = new Ndxstudio_Common_Controls_Repeater_Contents($options_group, $options, $option_defaults, $module_details);
			$this->cc_layout = new Ndxstudio_Common_Controls_Layout('both');
			$this->cc_style = new Ndxstudio_Common_Controls_Style();

	}

	public function name() {
		return 'ndxstudio-image-box';
	}

	public function title() {
		return esc_html__( 'Image Box', 'ndxstudio-elementor-addon' );
	}

	public function icon() {
		return 'ndxstudio-widget-icon';
	}

	public function init_styles() {
		return array_merge(
			$this->cc_layout->init_styles(),
			$this->cc_repeater_contents->init_styles(),
			array (
				$this->name() =>  NDXSTUDIO_ELEMENTOR_ADDON_DIR_URL.'inc/widgets/image-box/assets/css/style.css',
				'jquery.magnific-image-box-popup' =>  NDXSTUDIO_ELEMENTOR_ADDON_DIR_URL.'inc/widgets/image-box/assets/css/jquery.magnific-popup.css'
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
				'jquery.cookie' =>  NDXSTUDIO_ELEMENTOR_ADDON_DIR_URL.'inc/widgets/image-box/assets/js/jquery.cookie.min.js',
				'jquery.magnific-image-box-popup' =>  NDXSTUDIO_ELEMENTOR_ADDON_DIR_URL.'inc/widgets/image-box/assets/js/jquery.magnific-popup.min.js',
				$this->name() =>  NDXSTUDIO_ELEMENTOR_ADDON_DIR_URL.'inc/widgets/image-box/assets/js/script.js'
			)
		);
	}

	public function create_elementor_controls($elementor_object) {

		$this->cc_repeater_contents->get_controls($elementor_object);
        $this->cc_layout->get_controls($elementor_object);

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
					'modern' => esc_html__( 'Modern ', 'ndxstudio-elementor-addon' ),
					'with-description' => esc_html__( 'With Description', 'ndxstudio-elementor-addon' ),
					'video_box' => esc_html__( 'Video Box', 'ndxstudio-elementor-addon' ),
					'instagram' => esc_html__( 'Instagram', 'ndxstudio-elementor-addon' ),
					'img-aside' => esc_html__( 'Image aside', 'ndxstudio-elementor-addon' ),
					'icon-aside' => esc_html__( 'Icon aside', 'ndxstudio-elementor-addon' ),
					'image' => esc_html__( 'Image', 'ndxstudio-elementor-addon' ),
					'process' => esc_html__( 'Process', 'ndxstudio-elementor-addon' ),
					'contact' => esc_html__( 'Contact', 'ndxstudio-elementor-addon' ),
					'review' => esc_html__( 'Review', 'ndxstudio-elementor-addon' ),
				)
			) );

			$elementor_object->add_control( 'show_image_popup', array(
				'label'   => esc_html__( 'Show image in popup', 'ndxstudio-elementor-addon' ),
				'type'    => \Elementor\Controls_Manager::SWITCHER,
				'label_on'     => esc_html__( 'Yes', 'ndxstudio-elementor-addon' ),
                'label_off'    => esc_html__( 'No', 'ndxstudio-elementor-addon' ),
				'return_value' => 'yes',
                'default'      => ''
			) );

			$elementor_object->add_control( 'enable_hover_class', array(
				'label'   => esc_html__( 'Enable hover class name', 'ndxstudio-elementor-addon' ),
				'type'    => \Elementor\Controls_Manager::SWITCHER,
				'label_on'     => esc_html__( 'Yes', 'ndxstudio-elementor-addon' ),
                'label_off'    => esc_html__( 'No', 'ndxstudio-elementor-addon' ),
				'return_value' => 'yes',
                'default'      => ''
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

		// Media Group
		$this->cc_style->get_style_controls($elementor_object, array (
			'slug' => 'media_item',
			'title' => esc_html__( 'Media Group', 'ndxstudio-elementor-addon' ),
			'styles' => array (
				'alignment' => array (
					'field_type' => 'alignment',
                    'control_type' => 'responsive',
					'selector' => array (
						'{{WRAPPER}} .ndxstudio-content-item .ndxstudio-content-media-group' => 'text-align: {{VALUE}}; justify-content: {{VALUE}};'
					),
					'condition' => array ()
				),
				'margin' => array (
					'field_type' => 'margin',
					'selector' => array (
                        '{{WRAPPER}} .ndxstudio-content-item .ndxstudio-content-media-group' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                    ),
					'condition' => array ()
				),
				'padding' => array (
					'field_type' => 'padding',
					'selector' => array (
						'{{WRAPPER}} .ndxstudio-content-item .ndxstudio-content-media-group' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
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
									'selector' => '{{WRAPPER}} .ndxstudio-content-item .ndxstudio-content-media-group',
									'condition' => array ()
								),
								'border' => array (
									'field_type' => 'border',
									'selector' => '{{WRAPPER}} .ndxstudio-content-item .ndxstudio-content-media-group',
									'condition' => array ()
								),
								'border_radius' => array (
									'field_type' => 'border_radius',
									'selector' => array (
										'{{WRAPPER}} .ndxstudio-content-item .ndxstudio-content-media-group' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
									),
									'condition' => array ()
								),
								'box_shadow' => array (
									'field_type' => 'box_shadow',
									'selector' => '{{WRAPPER}} .ndxstudio-content-item .ndxstudio-content-media-group',
									'condition' => array ()
								)
							)
						),
						'hover' => array (
							'title' => esc_html__( 'Hover', 'ndxstudio-elementor-addon' ),
							'styles' => array (
								'background' => array (
									'field_type' => 'background',
									'selector' => '{{WRAPPER}} .ndxstudio-content-item:hover .ndxstudio-content-media-group',
									'condition' => array ()
								),
								'border' => array (
									'field_type' => 'border',
									'selector' => '{{WRAPPER}} .ndxstudio-content-item:hover .ndxstudio-content-media-group',
									'condition' => array ()
								),
								'border_radius' => array (
									'field_type' => 'border_radius',
									'selector' => array (
										'{{WRAPPER}} .ndxstudio-content-item:hover .ndxstudio-content-media-group' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
									),
									'condition' => array ()
								),
								'box_shadow' => array (
									'field_type' => 'box_shadow',
									'selector' => '{{WRAPPER}} .ndxstudio-content-item:hover .ndxstudio-content-media-group',
									'condition' => array ()
								)
							)
						)
					)
				)
			)
		));

		// Content Group
		$this->cc_style->get_style_controls($elementor_object, array (
			'slug' => 'content_item',
			'title' => esc_html__( 'Content Group', 'ndxstudio-elementor-addon' ),
			'styles' => array (
				'alignment' => array (
					'field_type' => 'alignment',
                    'control_type' => 'responsive',
					'selector' => array (
						'{{WRAPPER}} .ndxstudio-content-item .ndxstudio-content-detail-group' => 'text-align: {{VALUE}}; justify-content: {{VALUE}};'
					),
					'condition' => array ()
				),
				'margin' => array (
					'field_type' => 'margin',
					'selector' => array (
                        '{{WRAPPER}} .ndxstudio-content-item .ndxstudio-content-detail-group' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                    ),
					'condition' => array ()
				),
				'padding' => array (
					'field_type' => 'padding',
					'selector' => array (
						'{{WRAPPER}} .ndxstudio-content-item .ndxstudio-content-detail-group' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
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
									'selector' => '{{WRAPPER}} .ndxstudio-content-item .ndxstudio-content-detail-group',
									'condition' => array ()
								),
								'border' => array (
									'field_type' => 'border',
									'selector' => '{{WRAPPER}} .ndxstudio-content-item .ndxstudio-content-detail-group',
									'condition' => array ()
								),
								'border_radius' => array (
									'field_type' => 'border_radius',
									'selector' => array (
										'{{WRAPPER}} .ndxstudio-content-item .ndxstudio-content-detail-group' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
									),
									'condition' => array ()
								),
								'box_shadow' => array (
									'field_type' => 'box_shadow',
									'selector' => '{{WRAPPER}} .ndxstudio-content-item .ndxstudio-content-detail-group',
									'condition' => array ()
								)
							)
						),
						'hover' => array (
							'title' => esc_html__( 'Hover', 'ndxstudio-elementor-addon' ),
							'styles' => array (
								'background' => array (
									'field_type' => 'background',
									'selector' => '{{WRAPPER}} .ndxstudio-content-item:hover .ndxstudio-content-detail-group',
									'condition' => array ()
								),
								'border' => array (
									'field_type' => 'border',
									'selector' => '{{WRAPPER}} .ndxstudio-content-item:hover .ndxstudio-content-detail-group',
									'condition' => array ()
								),
								'border_radius' => array (
									'field_type' => 'border_radius',
									'selector' => array (
										'{{WRAPPER}} .ndxstudio-content-item:hover .ndxstudio-content-detail-group' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
									),
									'condition' => array ()
								),
								'box_shadow' => array (
									'field_type' => 'box_shadow',
									'selector' => '{{WRAPPER}} .ndxstudio-content-item:hover .ndxstudio-content-detail-group',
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
                        '{{WRAPPER}} .ndxstudio-content-item .ndxstudio-content-title' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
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
										'{{WRAPPER}} .ndxstudio-content-item .ndxstudio-content-title .ndxstudio-content-text, 
										 {{WRAPPER}} .ndxstudio-content-item .ndxstudio-content-title .ndxstudio-content-text > a' => 'color: {{VALUE}};'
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
										'{{WRAPPER}} .ndxstudio-content-item:hover .ndxstudio-content-title .ndxstudio-content-text > a:hover' => 'color: {{VALUE}};'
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
				'margin' => array (
					'field_type' => 'margin',
					'selector' => array (
                        '{{WRAPPER}} .ndxstudio-content-item .ndxstudio-content-subtitle' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                    ),
					'condition' => array ()
				),
				'color' => array (
					'field_type' => 'color',
					'selector' => array (
						'{{WRAPPER}} .ndxstudio-content-item .ndxstudio-content-subtitle' => 'color: {{VALUE}};'
					),
					'condition' => array ()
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
						'{{WRAPPER}} .ndxstudio-content-item .ndxstudio-content-image-wrapper, 
						 {{WRAPPER}} .ndxstudio-content-item .ndxstudio-content-image-wrapper .ndxstudio-content-image' => 'text-align: {{VALUE}}; justify-content: {{VALUE}}; justify-items: {{VALUE}};'
					),
					'condition' => array ()
				),
				'width' => array (
					'field_type' => 'width',
					'selector' => array (
                        '{{WRAPPER}} .ndxstudio-content-item .ndxstudio-content-image-wrapper .ndxstudio-content-image > span, 
						 {{WRAPPER}} .ndxstudio-content-item .ndxstudio-content-image-wrapper .ndxstudio-content-image > a' => 'width: {{SIZE}}{{UNIT}};'
                    ),
					'condition' => array ()
				),
				'height' => array (
					'field_type' => 'height',
					'selector' => array (
                        '{{WRAPPER}} .ndxstudio-content-item .ndxstudio-content-image-wrapper .ndxstudio-content-image > span, 
						 {{WRAPPER}} .ndxstudio-content-item .ndxstudio-content-image-wrapper .ndxstudio-content-image > a' => 'height: {{SIZE}}{{UNIT}};'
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
						'{{WRAPPER}} .ndxstudio-content-item .ndxstudio-content-image-wrapper .ndxstudio-content-image > span, 
						 {{WRAPPER}} .ndxstudio-content-item .ndxstudio-content-image-wrapper .ndxstudio-content-image > a' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
					),
					'condition' => array ()
				),
				'border' => array (
					'field_type' => 'border',
					'selector' => '{{WRAPPER}} .ndxstudio-content-item .ndxstudio-content-image-wrapper .ndxstudio-content-image > span, 
					  			   {{WRAPPER}} .ndxstudio-content-item .ndxstudio-content-image-wrapper .ndxstudio-content-image > a',
					'condition' => array ()
				),
				'border_radius' => array (
					'field_type' => 'border_radius',
					'selector' => array (
						'{{WRAPPER}} .ndxstudio-content-item .ndxstudio-content-image-wrapper .ndxstudio-content-image > span, 
						 {{WRAPPER}} .ndxstudio-content-item .ndxstudio-content-image-wrapper .ndxstudio-content-image > a' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
					),
					'condition' => array ()
				),
				'box_shadow' => array (
					'field_type' => 'box_shadow',
					'selector' => '{{WRAPPER}} .ndxstudio-content-item .ndxstudio-content-image-wrapper .ndxstudio-content-image > span, 
					    		   {{WRAPPER}} .ndxstudio-content-item .ndxstudio-content-image-wrapper .ndxstudio-content-image > a',
					'condition' => array ()
				)
			)
		));

		// Icon
		$this->cc_style->get_style_controls($elementor_object, array (
			'slug' => 'icon',
			'title' => esc_html__( 'Icon', 'ndxstudio-elementor-addon' ),
			'styles' => array (
				'alignment' => array (
					'field_type' => 'alignment',
                    'control_type' => 'responsive',
					'selector' => array (
						'{{WRAPPER}} .ndxstudio-content-item .ndxstudio-content-icon-wrapper' => 'text-align: {{VALUE}}; justify-content: {{VALUE}};'
					),
					'condition' => array ()
				),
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
						'{{WRAPPER}} .ndxstudio-content-item .ndxstudio-content-icon-wrapper .ndxstudio-content-icon span' => 'height: {{SIZE}}{{UNIT}};'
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
						'{{WRAPPER}} .ndxstudio-content-item .ndxstudio-content-icon-wrapper .ndxstudio-content-icon span' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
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
				'color' => array (
					'field_type' => 'color',
					'selector' => array (
						'{{WRAPPER}} .ndxstudio-content-item .ndxstudio-content-description' => 'color: {{VALUE}};'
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
					'selector' => '{{WRAPPER}} .ndxstudio-content-item .ndxstudio-content-button > a',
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
										'{{WRAPPER}} .ndxstudio-content-item:hover .ndxstudio-content-button > a:focus, 
										 {{WRAPPER}} .ndxstudio-content-item:hover .ndxstudio-content-button > a:hover' => 'color: {{VALUE}};'
									),
									'condition' => array ()
								),
								'background' => array (
									'field_type' => 'background',
									'selector' => '{{WRAPPER}} .ndxstudio-content-item:hover .ndxstudio-content-button > a:focus, 
									 			   {{WRAPPER}} .ndxstudio-content-item:hover .ndxstudio-content-button > a:hover',
									'condition' => array ()
								),
								'border' => array (
									'field_type' => 'border',
									'selector' => '{{WRAPPER}} .ndxstudio-content-item:hover .ndxstudio-content-button > a:focus, 
												   {{WRAPPER}} .ndxstudio-content-item:hover .ndxstudio-content-button > a:hover',
									'condition' => array ()
								),
								'border_radius' => array (
									'field_type' => 'border_radius',
									'selector' => array (
										'{{WRAPPER}} .ndxstudio-content-item:hover .ndxstudio-content-button > a:focus, 
										 {{WRAPPER}} .ndxstudio-content-item:hover .ndxstudio-content-button > a:hover' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
									),
									'condition' => array ()
								),
								'box_shadow' => array (
									'field_type' => 'box_shadow',
									'selector' => '{{WRAPPER}} .ndxstudio-content-item:hover .ndxstudio-content-button > a:focus, 
												   {{WRAPPER}} .ndxstudio-content-item:hover .ndxstudio-content-button > a:hover',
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

		if( count( $settings['item_contents'] ) > 0 ):

			$classes = array ();
			array_push($classes, 'ndxstudio-rc-template-'.$settings['template']);

			$settings['module_id'] = $widget_object->get_id();
			$settings['module_class'] = 'image-box';
			$settings['custom_attributes'] = array (
				'enable_popup' => $settings['show_image_popup'],
				'enable_hover_class' => $settings['enable_hover_class']
			);
			if($settings['show_image_popup'] == true) {
				array_push($classes, 'ndxstudio-image-lightbox-popup');
			}
			if($settings['enable_hover_class'] == true) {
				array_push($classes, 'ndxstudio-image-active-class');
			}
			$settings['classes'] = $classes;
			$this->cc_layout->set_settings($settings);
			$settings['module_layout_class'] = $this->cc_layout->get_item_class();

			$output .= $this->cc_layout->get_wrapper_start();
				if($settings['template'] == 'default') {

					$group1_content_position_elements = array(
						'icon' => esc_html__( 'Icon', 'ndxstudio-elementor-addon'),
						'image'           => esc_html__( 'Image', 'ndxstudio-elementor-addon')
					);
					$group2_content_position_elements = array(
						'title' 		  => esc_html__( 'Title', 'ndxstudio-elementor-addon'),
						'sub_title' 	  => esc_html__( 'Sub Title', 'ndxstudio-elementor-addon'),
						'description'	  => esc_html__( 'Description', 'ndxstudio-elementor-addon'),
						'button'          => esc_html__( 'Button', 'ndxstudio-elementor-addon')
					);

					$settings['group1_content_positions'] = ndxstudio_elementor_format_repeater_values($group1_content_position_elements);
					$settings['group2_content_positions'] = ndxstudio_elementor_format_repeater_values($group2_content_position_elements);

					if(!isset($settings['title_subtitle_position'])) {
						$settings['title_subtitle_position'] = 'below';
					}

					$output .= $this->cc_repeater_contents->render_html($widget_object, $settings);

				} else if($settings['template'] == 'standard') {

					$group1_content_position_elements = array(
						'image'           => esc_html__( 'Image', 'ndxstudio-elementor-addon')
					);
					$group2_content_position_elements = array(
						'sub_title' 	  => esc_html__( 'Sub Title', 'ndxstudio-elementor-addon'),
						'title' 		  => esc_html__( 'Title', 'ndxstudio-elementor-addon'),
						'description'     => esc_html__( 'Description', 'ndxstudio-elementor-addon'),
						'button'          => esc_html__( 'Button', 'ndxstudio-elementor-addon')
					);

					$settings['group1_content_positions'] = ndxstudio_elementor_format_repeater_values($group1_content_position_elements);
					$settings['group2_content_positions'] = ndxstudio_elementor_format_repeater_values($group2_content_position_elements);

					if(!isset($settings['title_subtitle_position'])) {
						$settings['title_subtitle_position'] = 'below';
					}

					$output .= $this->cc_repeater_contents->render_html($widget_object, $settings);

				} else if($settings['template'] == 'with-description') {

					$group1_content_position_elements = array(
						'image'           => esc_html__( 'Image', 'ndxstudio-elementor-addon')
					);
					$group2_content_position_elements = array(
						'sub_title' 	  => esc_html__( 'Sub Title', 'ndxstudio-elementor-addon'),
						'title' 		  => esc_html__( 'Title', 'ndxstudio-elementor-addon'),
						'description'     => esc_html__( 'Description', 'ndxstudio-elementor-addon'),
						'button'          => esc_html__( 'Button', 'ndxstudio-elementor-addon')
					);

					$settings['group1_content_positions'] = ndxstudio_elementor_format_repeater_values($group1_content_position_elements);
					$settings['group2_content_positions'] = ndxstudio_elementor_format_repeater_values($group2_content_position_elements);

					if(!isset($settings['title_subtitle_position'])) {
						$settings['title_subtitle_position'] = 'below';
					}

					if(isset($settings['media_image_type'])) {
						$settings['media_image_type'] = 'cover';
					}

					$output .= $this->cc_repeater_contents->render_html($widget_object, $settings);
				} else if($settings['template'] == 'video_box') {
					
					$group1_content_position_elements = array(
						'image'     => esc_html__( 'Image', 'ndxstudio-elementor-addon'),
						'video_popup' => esc_html__('Video Popup', 'ndxstudio-elementor-addon'),
					);
					$group2_content_position_elements = array(
						'title' 		  => esc_html__( 'Title', 'ndxstudio-elementor-addon'),
						'description'	  => esc_html__( 'Description', 'ndxstudio-elementor-addon'),
					);

					$settings['group1_content_positions'] = ndxstudio_elementor_format_repeater_values($group1_content_position_elements);
					$settings['group2_content_positions'] = ndxstudio_elementor_format_repeater_values($group2_content_position_elements);

					$output .= $this->cc_repeater_contents->render_html($widget_object, $settings);
				} else if($settings['template'] == 'instagram') {

					$group1_content_position_elements = array(
						'icon'  		  => esc_html__( 'Icon', 'ndxstudio-elementor-addon'),
						'sub_title' 	  => esc_html__( 'Sub Title', 'ndxstudio-elementor-addon'),
						'title' 		  => esc_html__( 'Title', 'ndxstudio-elementor-addon'),
						'description'     => esc_html__( 'Description', 'ndxstudio-elementor-addon'),
						'button'          => esc_html__( 'Button', 'ndxstudio-elementor-addon'),
						'image'           => esc_html__( 'Image', 'ndxstudio-elementor-addon')
					);
					$group2_content_position_elements = array();

					$settings['group1_content_positions'] = ndxstudio_elementor_format_repeater_values($group1_content_position_elements);
					$settings['group2_content_positions'] = ndxstudio_elementor_format_repeater_values($group2_content_position_elements);

					$output .= $this->cc_repeater_contents->render_html($widget_object, $settings);

				} else if($settings['template'] == 'img-aside') {

					$group1_content_position_elements = array(
						'image'           => esc_html__( 'Image', 'ndxstudio-elementor-addon'),
					);
					$group2_content_position_elements = array(
						'icon'  		  => esc_html__( 'Icon', 'ndxstudio-elementor-addon'),
						'sub_title' 	  => esc_html__( 'Sub Title', 'ndxstudio-elementor-addon'),
						'title' 		  => esc_html__( 'Title', 'ndxstudio-elementor-addon'),
						'description'     => esc_html__( 'Description', 'ndxstudio-elementor-addon'),
						'button'          => esc_html__( 'Button', 'ndxstudio-elementor-addon'),
					);

					$settings['group1_content_positions'] = ndxstudio_elementor_format_repeater_values($group1_content_position_elements);
					$settings['group2_content_positions'] = ndxstudio_elementor_format_repeater_values($group2_content_position_elements);

					$output .= $this->cc_repeater_contents->render_html($widget_object, $settings);

				} else if($settings['template'] == 'icon-aside') {

					$group1_content_position_elements = array(
						'icon'  		  => esc_html__( 'Icon', 'ndxstudio-elementor-addon'),
					);
					$group2_content_position_elements = array(
						'image'           => esc_html__( 'Image', 'ndxstudio-elementor-addon'),
						'sub_title' 	  => esc_html__( 'Sub Title', 'ndxstudio-elementor-addon'),
						'title' 		  => esc_html__( 'Title', 'ndxstudio-elementor-addon'),
						'description'     => esc_html__( 'Description', 'ndxstudio-elementor-addon'),
						'button'          => esc_html__( 'Button', 'ndxstudio-elementor-addon'),
					);

					$settings['group1_content_positions'] = ndxstudio_elementor_format_repeater_values($group1_content_position_elements);
					$settings['group2_content_positions'] = ndxstudio_elementor_format_repeater_values($group2_content_position_elements);

					$output .= $this->cc_repeater_contents->render_html($widget_object, $settings);

				} else if($settings['template'] == 'modern') {

					$group1_content_position_elements = array(
						'image'           => esc_html__( 'Image', 'ndxstudio-elementor-addon'),
						'icon'  		  => esc_html__( 'Icon', 'ndxstudio-elementor-addon'),
					);
					$group2_content_position_elements = array(
						'sub_title' 	  => esc_html__( 'Sub Title', 'ndxstudio-elementor-addon'),
						'title' 		  => esc_html__( 'Title', 'ndxstudio-elementor-addon'),
						'description'     => esc_html__( 'Description', 'ndxstudio-elementor-addon'),
						'button'          => esc_html__( 'Button', 'ndxstudio-elementor-addon'),
					);

					$settings['group1_content_positions'] = ndxstudio_elementor_format_repeater_values($group1_content_position_elements);
					$settings['group2_content_positions'] = ndxstudio_elementor_format_repeater_values($group2_content_position_elements);

					$output .= $this->cc_repeater_contents->render_html($widget_object, $settings);

				} else if($settings['template'] == 'image') {
					// Image Box - Need to add new template Image - (Media - Image)
					$group1_content_position_elements = array(
						'image'           => esc_html__( 'Image', 'ndxstudio-elementor-addon'),
						'additional_image' => esc_html__( 'Additional Image', 'ndxstudio-elementor-addon'),
					);
					$group2_content_position_elements = array(
					);

					$settings['group1_content_positions'] = ndxstudio_elementor_format_repeater_values($group1_content_position_elements);
					$settings['group2_content_positions'] = ndxstudio_elementor_format_repeater_values($group2_content_position_elements);

					$output .= $this->cc_repeater_contents->render_html($widget_object, $settings);

				} else if($settings['template'] == 'process') {
					$group1_content_position_elements = array(
						'image'           => esc_html__( 'Image', 'ndxstudio-elementor-addon'),
						'icon'  		  => esc_html__( 'Icon', 'ndxstudio-elementor-addon'),
					);
					$group2_content_position_elements = array(
						'title' 		  => esc_html__( 'Title', 'ndxstudio-elementor-addon'),
						'description'     => esc_html__( 'Description', 'ndxstudio-elementor-addon'),
					);

					$settings['group1_content_positions'] = ndxstudio_elementor_format_repeater_values($group1_content_position_elements);
					$settings['group2_content_positions'] = ndxstudio_elementor_format_repeater_values($group2_content_position_elements);

					$output .= $this->cc_repeater_contents->render_html($widget_object, $settings);

				} else if($settings['template'] == 'contact') {
					$group1_content_position_elements = array(
						'image'           => esc_html__( 'Image', 'ndxstudio-elementor-addon'),
						'icon'  		  => esc_html__( 'Icon', 'ndxstudio-elementor-addon'),
					);
					$group2_content_position_elements = array(
						'sub_title' 	  => esc_html__( 'Sub Title', 'ndxstudio-elementor-addon'),
						'title' 		  => esc_html__( 'Title', 'ndxstudio-elementor-addon'),
					);
					$settings['group1_content_positions'] = ndxstudio_elementor_format_repeater_values($group1_content_position_elements);
					$settings['group2_content_positions'] = ndxstudio_elementor_format_repeater_values($group2_content_position_elements);
					$output .= $this->cc_repeater_contents->render_html($widget_object, $settings);
				} else if($settings['template'] == 'review') {
					$group1_content_position_elements = array(
						'image'           => esc_html__( 'Image', 'ndxstudio-elementor-addon'),
					);
					$group2_content_position_elements = array(
						'title' 		  => esc_html__( 'Title', 'ndxstudio-elementor-addon'),
					);
					$settings['group1_content_positions'] = ndxstudio_elementor_format_repeater_values($group1_content_position_elements);
					$settings['group2_content_positions'] = ndxstudio_elementor_format_repeater_values($group2_content_position_elements);
					$output .= $this->cc_repeater_contents->render_html($widget_object, $settings);
				}
                $output .= $this->cc_layout->get_column_edit_mode_css();
			$output .= $this->cc_layout->get_wrapper_end();

		else:
			$output .= '<div class="ndxstudio-image-box-container no-records">';
				$output .= esc_html__('No records found!', 'ndxstudio-elementor-addon');
			$output .= '</div>';
		endif;

		return $output;

	}

}

if( !function_exists( 'ndxstudio_widget_base_image_box' ) ) {
    function ndxstudio_widget_base_image_box() {
        return Ndxstudio_Widget_Base_Image_Box::instance();
    }
}