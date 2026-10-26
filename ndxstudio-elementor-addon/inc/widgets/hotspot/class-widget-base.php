<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

class Ndxstudio_Widget_Base_Hotspot {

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

		$options_group = array ();
		$options = array ();
		$option_defaults = array ();
		$module_details = array ();

		// Initialize depandant class
			$this->cc_repeater_contents = new Ndxstudio_Common_Controls_Repeater_Contents($options_group, $options, $option_defaults, $module_details);
			$this->cc_style = new Ndxstudio_Common_Controls_Style();

	}

	public function name() {
		return 'ndxstudio-hotspot';
	}

	public function title() {
		return esc_html__( 'Hotspot', 'ndxstudio-elementor-addon' );
	}

	public function icon() {
		return 'ndxstudio-widget-icon';
	}

	public function init_styles() {
		return array (
				$this->name() =>  NDXSTUDIO_ELEMENTOR_ADDON_DIR_URL.'inc/widgets/hotspot/assets/css/style.css'
			);
	}

	public function init_inline_styles() {
		return array ();
	}

	public function init_scripts() {
		return array (
			'jquery-popper' => NDXSTUDIO_ELEMENTOR_ADDON_DIR_URL . 'inc/widgets/hotspot/assets/js/popper.min.js',
			'jquery-tippy-bundle' => NDXSTUDIO_ELEMENTOR_ADDON_DIR_URL . 'inc/widgets/hotspot/assets/js/tippy-bundle.min.js',
			$this->name() =>  NDXSTUDIO_ELEMENTOR_ADDON_DIR_URL.'inc/widgets/hotspot/assets/js/script.js'
		);
	}

	public function create_elementor_controls($elementor_object) {

		$elementor_object->start_controls_section( 'ndxstudio_section_image', array(
			'label' => esc_html__( 'Image', 'ndxstudio-elementor-addon'),
		) );

			$elementor_object->add_control(
				'media_image',
				array (
					'label' => esc_html__( 'Choose Image', 'ndxstudio-elementor-addon' ),
					'type' => \Elementor\Controls_Manager::MEDIA,
					'default' => array (
						'url' => \Elementor\Utils::get_placeholder_image_src(),
					)
				)
			);

			$elementor_object->add_group_control(
				\Elementor\Group_Control_Image_Size::get_type(),
				array (
					'name' => 'media_image',
					'default' => 'large',
					'separator' => 'none'
				)
			);

			$elementor_object->add_control(
                'media_image_align',
                array (
                    'label' => esc_html__( 'Alignment', 'ndxstudio-elementor-addon' ),
                    'type' =>\Elementor\Controls_Manager::CHOOSE,
                    'options' => array (
                        'left' => array (
                            'title' => esc_html__( 'Left', 'ndxstudio-elementor-addon' ),
                            'icon' => 'eicon-text-align-left',
                        ),
                        'center' => array (
                            'title' => esc_html__( 'Center', 'elementor' ),
                            'icon' => 'eicon-text-align-center',
                        ),
                        'right' => array (
                            'title' => esc_html__( 'Right', 'elementor' ),
                            'icon' => 'eicon-text-align-right',
                        )
                    ),
                    'selectors' => array (
						'{{WRAPPER}}' => 'text-align: {{VALUE}};',
                    ),
                )
            );

		$elementor_object->end_controls_section();


		$elementor_object->start_controls_section( 'ndxstudio_section_hotspots', array(
			'label' => esc_html__( 'Hotspots', 'ndxstudio-elementor-addon'),
		) );

			$elementor_object->add_control(
				'hotspot_type',
				array (
					'label' => esc_html__( 'Hotspot Type', 'ndxstudio-elementor-addon' ),
					'type' => \Elementor\Controls_Manager::SELECT,
					'options' => array (
						'default'  => esc_html__( 'Default', 'ndxstudio-elementor-addon' ),
						'number'   => esc_html__( 'Number', 'ndxstudio-elementor-addon' ),
						'alphabet' => esc_html__( 'Alphabet', 'ndxstudio-elementor-addon' ),
						'icon'     => esc_html__( 'Icon', 'ndxstudio-elementor-addon' ),
						'image'    => esc_html__( 'Image', 'ndxstudio-elementor-addon' )
					),
					'default' => 'default'
				)
			);

			$elementor_object->add_control(
				'hotspot_animation',
				array (
					'label' => esc_html__( 'Animation', 'ndxstudio-elementor-addon' ),
					'type' => \Elementor\Controls_Manager::SELECT,
					'options' => array (
						'' => esc_html__( 'None', 'ndxstudio-elementor-addon' ),
						'ndxstudio-hotspot-soft-beat' => esc_html__( 'Soft Beat', 'ndxstudio-elementor-addon' ),
						'ndxstudio-hotspot-expand' => esc_html__( 'Expand', 'ndxstudio-elementor-addon' ),
						'ndxstudio-hotspot-overlay' => esc_html__( 'Overlay', 'ndxstudio-elementor-addon' ),
						'ndxstudio-hotspot-ripple' => esc_html__( 'Ripple', 'ndxstudio-elementor-addon' )
					),
					'default' => '',
					'separator' => 'after'
				)
			);

			$repeater = new \Elementor\Repeater();

			$repeater->start_controls_tabs( 'hotspot_items' );

				$repeater->start_controls_tab(
					'hotspot_item_content',
					array (
						'label' => esc_html__( 'Content', 'ndxstudio-elementor-addon' ),
					)
				);

					$repeater->add_control( 
						'content_type', 
						array(
						'type'    => \Elementor\Controls_Manager::SELECT2,
						'label'   => esc_html__( 'Content Type', 'ndxstudio-elementor-addon' ),
						'default' => 'default',
						'options' => array(
							'default'  => esc_html__( 'Default', 'ndxstudio-elementor-addon' ),
							'template' => esc_html__( 'Template', 'ndxstudio-elementor-addon' ),
						)
					));

					$repeater->add_control(
						'content_template', 
						array(
						'label'     => esc_html__( 'Select Template', 'ndxstudio-elementor-addon' ),
						'type'      => \Elementor\Controls_Manager::SELECT,
						'options'   => $elementor_object->get_elementor_page_list(),
						'condition' => array (
							'content_type' => 'template'
						)
					));

					$repeater->add_control( 'show_label', array(
						'label' => esc_html__( 'Show Label', 'ndxstudio-elementor-addon' ),
						'type' => \Elementor\Controls_Manager::SWITCHER,
						'default' => 'yes',
						'frontend_available' => true,
						'condition' => array (
							'content_type' => 'default'
						)
					) );

					$repeater->add_control(
						'hotspot_title_tag',
						array(
							'label' => esc_html__('Title Tag', 'ndxstudio-elementor-addon'),
							'type' => \Elementor\Controls_Manager::SELECT,
							'default' => 'h5',
							'options' => array(
								'h1' => 'H1',
								'h2' => 'H2',
								'h3' => 'H3',
								'h4' => 'H4',
								'h5' => 'H5',
								'h6' => 'H6',
								'div' => 'DIV',
								'span' => 'SPAN',
							),
						)
					);

					$repeater->add_control( 'label', array(
						'label'       => esc_html__( 'Label', 'ndxstudio-elementor-addon' ),
						'type'        => \Elementor\Controls_Manager::TEXT,
						'label_block' => true,
						'default' => '',
						'condition' => array ( 'show_label' => 'yes', 'content_type' => 'default' )
					) );

					$repeater->add_control( 'link', array(
						'label'       => esc_html__( 'Link', 'ndxstudio-elementor-addon' ),
						'type'        => \Elementor\Controls_Manager::URL,
						'label_block' => true,
						'placeholder' => esc_html__( 'https://your-link.com', 'ndxstudio-elementor-addon' ),
						'condition' => array (
							'content_type' => 'default'
						)
					) );

					$repeater->add_control( 'show_tooltip_content', array(
						'label' => esc_html__( 'Show Tooltip Content', 'ndxstudio-elementor-addon' ),
						'type' => \Elementor\Controls_Manager::SWITCHER,
						'default' => 'yes',
						'frontend_available' => true,
						'condition' => array (
							'content_type' => 'default'
						)
					) );

					$repeater->add_control( 'tooltip_label', array(
						'label'       => esc_html__( 'Tooltip Label', 'ndxstudio-elementor-addon' ),
						'type'        => \Elementor\Controls_Manager::TEXT,
						'label_block' => true,
						'default' => '',
						'condition' => array ( 'show_tooltip_content' => 'yes', 'content_type' => 'default' )
					) );

					$repeater->add_control( 'tooltip_content', array(
						'label'       => esc_html__( 'Tooltip Content', 'ndxstudio-elementor-addon' ),
						'type'        => \Elementor\Controls_Manager::TEXTAREA,
						'label_block' => true,
						'default' => '',
						'dynamic' => array (
							'active' => true,
						),
						'condition' => array ( 'show_tooltip_content' => 'yes', 'content_type' => 'default' )
					) );

					$repeater->add_control( 'tooltip_image', array(
						'label'       => esc_html__( 'Tooltip Image', 'ndxstudio-elementor-addon' ),
						'type'        => \Elementor\Controls_Manager::MEDIA,
						'default' => array (
							'url' => '',
						),
						'condition' => array ( 'show_tooltip_content' => 'yes', 'content_type' => 'default' )
					) );

					$repeater->add_control(
						'media_icon',
						array (
							'label' => esc_html__( 'Icon', 'ndxstudio-elementor-addon' ),
							'type' => \Elementor\Controls_Manager::ICONS,
							'label_block' => false,
							'skin' => 'inline',
							'condition' => array (
								'content_type' => 'default'
							)
						)
					);

					$repeater->add_control(
						'media_icon_description',
						array(
							'type' => \Elementor\Controls_Manager::RAW_HTML,
							'raw'  => esc_html__( 'Icon option will be used only when "Hotspot Type" is "Icon".', 'ndxstudio-elementor-addon' ),
							'content_classes' => 'elementor-descriptor',
							'condition' => array (
								'content_type' => 'default'
							)
						)
					);
					$repeater->add_control(
						'tooltip_icon_1',
						[
							'label' => esc_html__( 'Icon 1', 'ndxstudio-elementor-addon' ),
							'type' => \Elementor\Controls_Manager::ICONS,
							'label_block' => false,
							'skin' => 'inline',
							'condition' => [
								'content_type' => 'default'
							]
						]
					);
					$repeater->add_control(
						'tooltip_icon_text_1',
						[
							'label' => esc_html__( 'Text 1', 'ndxstudio-elementor-addon' ),
							'type' => \Elementor\Controls_Manager::WYSIWYG, // changed from TEXT to WYSIWYG
							'label_block' => true,
							'condition' => [
								'content_type' => 'default'
							]
						]
					);
					$repeater->add_control(
						'tooltip_icon_2',
						[
							'label' => esc_html__( 'Icon 2', 'ndxstudio-elementor-addon' ),
							'type' => \Elementor\Controls_Manager::ICONS,
							'label_block' => false,
							'skin' => 'inline',
							'condition' => [
								'content_type' => 'default'
							]
						]
					);
					$repeater->add_control(
						'tooltip_icon_text_2',
						[
							'label' => esc_html__( 'Text 2', 'ndxstudio-elementor-addon' ),
							'type' => \Elementor\Controls_Manager::WYSIWYG, // changed from TEXT to WYSIWYG
							'label_block' => true,
							'condition' => [
								'content_type' => 'default'
							]
						]
					);

						$repeater->add_control( 'link_2', array(
						'label'       => esc_html__( 'Link 2', 'ndxstudio-elementor-addon' ),
						'type'        => \Elementor\Controls_Manager::URL,
						'label_block' => true,
						'placeholder' => esc_html__( 'https://your-link.com', 'ndxstudio-elementor-addon' ),
						'condition' => array (
							'content_type' => 'default'
						)
					) );

						$repeater->add_control( 'link_2_text', array(
						'label'       => esc_html__( 'Link 2 Label', 'ndxstudio-elementor-addon' ),
						'type'        => \Elementor\Controls_Manager::TEXT,
						'default'     => esc_html__( 'Learn More', 'ndxstudio-elementor-addon' ),
						'placeholder' => esc_html__( 'Enter link text', 'ndxstudio-elementor-addon' ),
						'condition' => array(
							'content_type' => 'default'
						)
					));
					$repeater->add_control(
						'tooltip_icon_note',
						[
							'type' => \Elementor\Controls_Manager::RAW_HTML,
							'raw'  => esc_html__( 'These icons will be displayed inside tooltip below image.', 'ndxstudio-elementor-addon' ),
							'content_classes' => 'elementor-descriptor',
							'condition' => [
								'content_type' => 'default'
							]
						]
					);
					$repeater->add_control(
							'hotspot_media_image',
							array (
								'label' => esc_html__( 'Choose Image', 'ndxstudio-elementor-addon' ),
								'type' => \Elementor\Controls_Manager::MEDIA,
								'default' => array (
									'url' => \Elementor\Utils::get_placeholder_image_src(),
								)
							)
						);
					$repeater->add_control(
						'hotspot_media_image_description',
						array(
							'type' => \Elementor\Controls_Manager::RAW_HTML,
							'raw'  => esc_html__( 'Image option will be used only when "Hotspot Type" is "Image".', 'ndxstudio-elementor-addon' ),
							'content_classes' => 'elementor-descriptor'
						)
					);
				$repeater->end_controls_tab();
				$repeater->start_controls_tab(
					'hotspot_item_position',
					array (
						'label' => esc_html__( 'Position', 'ndxstudio-elementor-addon' ),
					)
				);
					$repeater->add_responsive_control(
						'horizontal_position',
						array (
							'label' => esc_html__( 'Horizontal Position', 'ndxstudio-elementor-addon' ),
							'type' => \Elementor\Controls_Manager::SLIDER,
							'size_units' => array ( '%', 'px' ),
							'default' => array (
								'unit' => 'px',
								'size' => '100',
							),
							'range' => array (
								'px' => array (
									'min' => 0,
									'max' => 1000,
								),
								'%' => array (
									'min' => 0,
									'max' => 100,
								),
							),
							'selectors' => array (
								'{{WRAPPER}} {{CURRENT_ITEM}}' => 'left: {{SIZE}}{{UNIT}}; right: auto;'
							),
						)
					);

					$repeater->add_responsive_control(
						'vertical_position',
						array (
							'label' => esc_html__( 'Vertical Position', 'ndxstudio-elementor-addon' ),
							'type' => \Elementor\Controls_Manager::SLIDER,
							'size_units' => array ( '%', 'px' ),
							'default' => array (
								'unit' => 'px',
								'size' => '100',
							),
							'range' => array (
								'px' => array (
									'min' => 0,
									'max' => 1000,
								),
								'%' => array (
									'min' => 0,
									'max' => 100,
								),
							),
							'selectors' => array (
								'{{WRAPPER}} {{CURRENT_ITEM}}' => 'top: {{SIZE}}{{UNIT}}; bottom: auto;'
							),
						)
					);

					$repeater->add_control(
						'tooltip_position_heading',
						array (
							'label' => esc_html__( 'Tooltip', 'ndxstudio-elementor-addon' ),
							'type' => \Elementor\Controls_Manager::HEADING,
							'separator' => 'before',
						)
					);

					$repeater->add_control( 'custom_tooltip_properties', array(
						'label' => esc_html__( 'Custom Tooltip Properties', 'ndxstudio-elementor-addon' ),
						'type' => \Elementor\Controls_Manager::SWITCHER,
						'default' => 'yes',
						'frontend_available' => true
					) );

					$repeater->add_responsive_control(
						'custom_tooltip_position',
						array(
							'label'   => esc_html__( 'Position', 'ndxstudio-elementor-addon' ),
							'type'    => \Elementor\Controls_Manager::SELECT,
							'default' => 'global',
							'options' => array(
								'global'       => esc_html__( 'Global', 'ndxstudio-elementor-addon' ),
								'top-start'    => esc_html__( 'Top Start', 'ndxstudio-elementor-addon' ),
								'top'          => esc_html__( 'Top', 'ndxstudio-elementor-addon' ),
								'top-end'      => esc_html__( 'Top End', 'ndxstudio-elementor-addon' ),
								'right-start'  => esc_html__( 'Right Start', 'ndxstudio-elementor-addon' ),
								'right'        => esc_html__( 'Right', 'ndxstudio-elementor-addon' ),
								'right-end'    => esc_html__( 'Right End', 'ndxstudio-elementor-addon' ),
								'bottom-start' => esc_html__( 'Bottom Start', 'ndxstudio-elementor-addon' ),
								'bottom'       => esc_html__( 'Bottom', 'ndxstudio-elementor-addon' ),
								'bottom-end'   => esc_html__( 'Bottom End', 'ndxstudio-elementor-addon' ),
								'left-start'   => esc_html__( 'Left Start', 'ndxstudio-elementor-addon' ),
								'left'         => esc_html__( 'Left', 'ndxstudio-elementor-addon' ),
								'left-end'     => esc_html__( 'Left End', 'ndxstudio-elementor-addon' ),
							),
							'condition' => array (
								'custom_tooltip_properties' => 'yes',
							)
						)
					);

				$repeater->end_controls_tab();

			$repeater->end_controls_tabs();

			$elementor_object->add_control( 'hotspots', array(
				'type'        => \Elementor\Controls_Manager::REPEATER,
				'label'       => esc_html__( 'Hotspots', 'ndxstudio-elementor-addon' ),
				'fields'      => $repeater->get_controls(),
				'title_field' => '{{{label}}}',
				'default' => array(
					array(
						'show_tooltip_content' => 'yes',
						'tooltip_content' =>  esc_html__( 'Ut accumsan mass', 'ndxstudio-elementor-addon' ),
						'horizontal_position' => array (
							'unit' => 'px',
							'size' => '100',
						),
						'vertical_position' => array (
							'unit' => 'px',
							'size' => '100',
						)
					),
					array(
						'show_tooltip_content' => 'yes',
						'tooltip_content' =>  esc_html__( 'Pellentesque ornare', 'ndxstudio-elementor-addon' ),
						'horizontal_position' => array (
							'unit' => 'px',
							'size' => '150',
						),
						'vertical_position' => array (
							'unit' => 'px',
							'size' => '150',
						)
					)
				),
			) );

		$elementor_object->end_controls_section();


		$elementor_object->start_controls_section( 'ndxstudio_section_tooltip', array(
			'label' => esc_html__( 'Tooltip', 'ndxstudio-elementor-addon'),
		) );

			$elementor_object->add_control(
				'tooltip_position',
				array(
					'label'   => esc_html__( 'Position', 'ndxstudio-elementor-addon' ),
					'type'    => \Elementor\Controls_Manager::SELECT,
					'default' => 'top',
					'options' => array(
						'top-start'    => esc_html__( 'Top Start', 'ndxstudio-elementor-addon' ),
						'top'          => esc_html__( 'Top', 'ndxstudio-elementor-addon' ),
						'top-end'      => esc_html__( 'Top End', 'ndxstudio-elementor-addon' ),
						'right-start'  => esc_html__( 'Right Start', 'ndxstudio-elementor-addon' ),
						'right'        => esc_html__( 'Right', 'ndxstudio-elementor-addon' ),
						'right-end'    => esc_html__( 'Right End', 'ndxstudio-elementor-addon' ),
						'bottom-start' => esc_html__( 'Bottom Start', 'ndxstudio-elementor-addon' ),
						'bottom'       => esc_html__( 'Bottom', 'ndxstudio-elementor-addon' ),
						'bottom-end'   => esc_html__( 'Bottom End', 'ndxstudio-elementor-addon' ),
						'left-start'   => esc_html__( 'Left Start', 'ndxstudio-elementor-addon' ),
						'left'         => esc_html__( 'Left', 'ndxstudio-elementor-addon' ),
						'left-end'     => esc_html__( 'Left End', 'ndxstudio-elementor-addon' ),
					),
				)
			);

			$elementor_object->add_control( 'tooltip_show_arrow', array(
				'label' => esc_html__( 'Show Arrow', 'ndxstudio-elementor-addon' ),
				'type' => \Elementor\Controls_Manager::SWITCHER,
				'default' => 'yes',
				'default' => 'yes',
				'frontend_available' => true
			) );

			$elementor_object->add_responsive_control(
				'tooltip_trigger',
				array (
					'label' => esc_html__( 'Trigger', 'ndxstudio-elementor-addon' ),
					'type' => \Elementor\Controls_Manager::SELECT,
					'options' => array (
						'manual' => esc_html__( 'Manual', 'ndxstudio-elementor-addon' ),
						'mouseenter' => esc_html__( 'Hover', 'ndxstudio-elementor-addon' ),
						'click' => esc_html__( 'Click', 'ndxstudio-elementor-addon' ),
					),
					'default' => 'click',
					'frontend_available' => true,
				)
			);

			$elementor_object->add_control(
				'tooltip_trigger_manual_description',
				array(
					'type' => \Elementor\Controls_Manager::RAW_HTML,
					'raw'  => esc_html__( 'Always shows tooltip.', 'ndxstudio-elementor-addon' ),
					'content_classes' => 'elementor-descriptor',
					'condition' => array(
						'tooltip_trigger' => 'manual',
					),
				)
			);

			$elementor_object->add_control(
				'tooltip_animation',
				array (
					'label' => esc_html__( 'Animation', 'ndxstudio-elementor-addon' ),
					'type' => \Elementor\Controls_Manager::SELECT,
					'options' => array (
						'fade'         => esc_html__( 'Fade', 'ndxstudio-elementor-addon' ),
						'shift-away'   => esc_html__( 'Shift-Away', 'ndxstudio-elementor-addon' ),
						'shift-toward' => esc_html__( 'Shift-Toward', 'ndxstudio-elementor-addon' ),
						'scale'        => esc_html__( 'Scale', 'ndxstudio-elementor-addon' ),
						'perspective'  => esc_html__( 'Perspective', 'ndxstudio-elementor-addon' )
					),
					'default' => 'fade',
					'separator' => 'before',
					'condition' => array(
						'tooltip_trigger!' => 'manual',
					),
				)
			);

			$elementor_object->add_control(
				'tooltip_delay',
				array(
					'label'      => esc_html__( 'Animation Delay', 'ndxstudio-elementor-addon' ),
					'type'       => \Elementor\Controls_Manager::SLIDER,
					'size_units' => array(
						'ms',
					),
					'range'      => array(
						'ms' => array(
							'min'  => 0,
							'max'  => 1000,
							'step' => 100,
						),
					),
					'default' => array(
						'size' => 0,
						'unit' => 'ms',
					),
					'condition' => array(
						'tooltip_trigger!' => 'manual',
					),
				)
			);

		$elementor_object->end_controls_section();


		// Hotspot Icon
		$this->cc_style->get_style_controls($elementor_object, array (
			'slug' => 'hotspot_icon',
			'title' => esc_html__( 'Hotspot Icon', 'ndxstudio-elementor-addon' ),
			'styles' => array (
				'font_size' => array (
					'field_type' => 'font_size',
					'selector' => array (
						'{{WRAPPER}} .ndxstudio-hotspot-item-trigger .ndxstudio-hotspot-item-default, 
						 {{WRAPPER}} .ndxstudio-hotspot-item-trigger .ndxstudio-hotspot-item-number, 
						 {{WRAPPER}} .ndxstudio-hotspot-item-trigger .ndxstudio-hotspot-item-alphabet, 
						 {{WRAPPER}} .ndxstudio-hotspot-item-trigger .ndxstudio-hotspot-item-icon .ndxstudio-content-icon-wrapper .ndxstudio-content-icon span' => 'font-size: {{SIZE}}{{UNIT}};'
					),
					'condition' => array ()
				),
				'padding' => array (
					'field_type' => 'padding',
					'selector' => array (
						'{{WRAPPER}} .ndxstudio-hotspot-item-trigger .ndxstudio-hotspot-item-default, 
						 {{WRAPPER}} .ndxstudio-hotspot-item-trigger .ndxstudio-hotspot-item-number, 
						 {{WRAPPER}} .ndxstudio-hotspot-item-trigger .ndxstudio-hotspot-item-alphabet, 
						 {{WRAPPER}} .ndxstudio-hotspot-item-trigger .ndxstudio-hotspot-item-icon .ndxstudio-content-icon-wrapper:not(.ndxstudio-content-icon-style-default) .ndxstudio-content-icon span' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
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
										'{{WRAPPER}} .ndxstudio-hotspot-item-trigger .ndxstudio-hotspot-item-default, 
										 {{WRAPPER}} .ndxstudio-hotspot-item-trigger .ndxstudio-hotspot-item-number, 
										 {{WRAPPER}} .ndxstudio-hotspot-item-trigger .ndxstudio-hotspot-item-alphabet, 
										 {{WRAPPER}} .ndxstudio-hotspot-item-trigger .ndxstudio-hotspot-item-icon .ndxstudio-content-icon-wrapper .ndxstudio-content-icon span' => 'color: {{VALUE}};'
									),
									'condition' => array ()
								),
								'color_label' => array (
									'field_type' => 'color',
									'unique_key' => 'label',
									'label' => esc_html__( 'Label Color', 'ndxstudio-elementor-addon' ),
									'selector' => array (
										'{{WRAPPER}} .ndxstudio-hotspot-item-trigger .ndxstudio-hotspot-item-label' => 'color: {{VALUE}};'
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
										'{{WRAPPER}} .ndxstudio-hotspot-item-trigger:hover .ndxstudio-hotspot-item-default, 
										 {{WRAPPER}} .ndxstudio-hotspot-item-trigger:hover .ndxstudio-hotspot-item-number, 
										 {{WRAPPER}} .ndxstudio-hotspot-item-trigger:hover .ndxstudio-hotspot-item-alphabet, 
										 {{WRAPPER}} .ndxstudio-hotspot-item-trigger:hover .ndxstudio-hotspot-item-icon .ndxstudio-content-icon-wrapper .ndxstudio-content-icon span' => 'color: {{VALUE}};'
									),
									'condition' => array ()
								),
								'color_label_hover' => array (
									'field_type' => 'color',
									'unique_key' => 'label_hover',
									'label' => esc_html__( 'Label Hover Color', 'ndxstudio-elementor-addon' ),
									'selector' => array (
										'{{WRAPPER}} .ndxstudio-hotspot-item-trigger:hover .ndxstudio-hotspot-item-label' => 'color: {{VALUE}};'
									),
									'condition' => array ()
								),
							)
						)
					)
				)
			)
		));


		// Hotspot Element
		$this->cc_style->get_style_controls($elementor_object, array (
			'slug' => 'hotspot_element',
			'title' => esc_html__( 'Hotspot Element', 'ndxstudio-elementor-addon' ),
			'styles' => array (
				'typography' => array (
					'field_type' => 'typography',
					'selector' => '{{WRAPPER}} .ndxstudio-hotspot-item-trigger .ndxstudio-hotspot-item-label',
					'condition' => array ()
				),
				'padding' => array (
					'field_type' => 'padding',
					'selector' => array (
						'{{WRAPPER}} .ndxstudio-hotspot-item-trigger' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
					),
					'condition' => array ()
				),
				'width' => array (
					'field_type' => 'width',
					'selector' => array (
						'{{WRAPPER}} .ndxstudio-hotspot-item-trigger' => 'width: {{SIZE}}{{UNIT}};',
					),
					'condition' => array ()
				),
				'height' => array (
					'field_type' => 'height',
					'selector' => array (
						'{{WRAPPER}} .ndxstudio-hotspot-item-trigger' => 'height: {{SIZE}}{{UNIT}};',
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
									'selector' => '{{WRAPPER}} .ndxstudio-hotspot-item-trigger',
									'condition' => array ()
								),
								'border' => array (
									'field_type' => 'border',
									'selector' => '{{WRAPPER}} .ndxstudio-hotspot-item-trigger',
									'condition' => array ()
								),
								'border_radius' => array (
									'field_type' => 'border_radius',
									'selector' => array (
										'{{WRAPPER}} .ndxstudio-hotspot-item-trigger' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
									),
									'condition' => array ()
								),
								'box_shadow' => array (
									'field_type' => 'box_shadow',
									'selector' => '{{WRAPPER}} .ndxstudio-hotspot-item-trigger',
									'condition' => array ()
								)
							)
						),
						'hover' => array (
							'title' => esc_html__( 'Hover', 'ndxstudio-elementor-addon' ),
							'styles' => array (
								'background' => array (
									'field_type' => 'background',
									'selector' => '{{WRAPPER}} .ndxstudio-hotspot-item-trigger:hover',
									'condition' => array ()
								),
								'border' => array (
									'field_type' => 'border',
									'selector' => '{{WRAPPER}} .ndxstudio-hotspot-item-trigger:hover',
									'condition' => array ()
								),
								'border_radius' => array (
									'field_type' => 'border_radius',
									'selector' => array (
										'{{WRAPPER}} .ndxstudio-hotspot-item-trigger:hover' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
									),
									'condition' => array ()
								),
								'box_shadow' => array (
									'field_type' => 'box_shadow',
									'selector' => '{{WRAPPER}} .ndxstudio-hotspot-item-trigger:hover',
									'condition' => array ()
								)
							)
						)
					)
				)
			)
		));

		// Tooltip
		$this->cc_style->get_style_controls($elementor_object, array (
			'slug' => 'tooltip',
			'title' => esc_html__( 'Tooltip', 'ndxstudio-elementor-addon' ),
			'styles' => array (
				'typography_tooltip_label' => array (
					'field_type' => 'typography',
					'unique_key' => 'tooltip_label',
					'label' => esc_html__( 'Label Typography', 'ndxstudio-elementor-addon' ),
					'selector' => '{{WRAPPER}} .tippy-box .tippy-content h5',
					'condition' => array ()
				),
				'typography_tooltip_content' => array (
					'field_type' => 'typography',
					'unique_key' => 'tooltip_content',
					'label' => esc_html__( 'Content Typography', 'ndxstudio-elementor-addon' ),
					'selector' => '{{WRAPPER}} .tippy-box .tippy-content p',
					'condition' => array ()
				),
				'alignment' => array (
					'field_type' => 'alignment',
					'selector' => array (
						'{{WRAPPER}} .tippy-box .tippy-content' => 'text-align: {{VALUE}}; justify-content: {{VALUE}};'
					),
					'condition' => array ()
				),
				'padding' => array (
					'field_type' => 'padding',
					'selector' => array (
						'{{WRAPPER}} .tippy-box .tippy-content' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
					),
					'condition' => array ()
				),
				'color_label' => array (
					'field_type' => 'color',
					'unique_key' => 'label',
					'label' => esc_html__( 'Label Color', 'ndxstudio-elementor-addon' ),
					'selector' => array (
						'{{WRAPPER}} .tippy-box .tippy-content h5' => 'color: {{VALUE}};'
					),
					'condition' => array ()
				),
				'color_content' => array (
					'field_type' => 'color',
					'unique_key' => 'content',
					'label' => esc_html__( 'Content Color', 'ndxstudio-elementor-addon' ),
					'selector' => array (
						'{{WRAPPER}} .tippy-box .tippy-content p' => 'color: {{VALUE}};'
					),
					'condition' => array ()
				),
				'background' => array (
					'field_type' => 'background',
					'selector' => '{{WRAPPER}} .tippy-box .tippy-content',
					'condition' => array ()
				),
				'border' => array (
					'field_type' => 'border',
					'selector' => '{{WRAPPER}} .tippy-box .tippy-content',
					'condition' => array ()
				),
				'border_radius' => array (
					'field_type' => 'border_radius',
					'selector' => array (
						'{{WRAPPER}} .tippy-box .tippy-content' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
					),
					'condition' => array ()
				),
				'box_shadow' => array (
					'field_type' => 'box_shadow',
					'selector' => '{{WRAPPER}} .tippy-box .tippy-content',
					'condition' => array ()
				),
				'color_arrow' => array (
					'field_type' => 'color',
					'unique_key' => 'arrow',
					'label' => esc_html__( 'Arrow Color', 'ndxstudio-elementor-addon' ),
					'selector' => array (
						'{{WRAPPER}} .tippy-arrow' => 'color: {{VALUE}};'
					),
					'separator' => 'before',
					'condition' => array ()
				)
			)
		));

	}

	public function render_html($widget_object, $settings) {

		if($widget_object->widget_type != 'elementor') {
			return;
		}

		$output = '';

		$media_image_setting = array ();
		$media_image_setting['image'] = $settings['media_image'];
		$media_image_setting['image_size'] = $settings['media_image_size'];
		$media_image_setting['image_custom_dimension'] = isset($settings['media_image_custom_dimension']) ? $settings['media_image_custom_dimension'] : array ();

        // Resposnive Settings

            $responsive_datas = array ();
            $active_breakpoints = \Elementor\Plugin::$instance->breakpoints->get_active_breakpoints();
            $breakpoint_keys = array_keys($active_breakpoints);

            foreach($breakpoint_keys as $breakpoint) {

                $tooltip_trigger_str = 'tooltip_trigger_'.$breakpoint;
                $responsive_datas['tooltip_trigger'][$breakpoint] = (isset($settings[$tooltip_trigger_str]) && !empty($settings[$tooltip_trigger_str])) ? $settings[$tooltip_trigger_str] : $settings['tooltip_trigger'];
            }
            $responsive_datas['tooltip_trigger']['desktop'] = $settings['tooltip_trigger'];
		$json_settings = wp_json_encode(array (
			'tooltipPlacement' => $settings['tooltip_position'],
			'tooltipTrigger'   => $settings['tooltip_trigger'],
			'tooltipAnimation' => $settings['tooltip_animation'],
			'tooltipDelay'     => $settings['tooltip_delay'],
			'tooltipArrow'     => filter_var( $settings['tooltip_show_arrow'], FILTER_VALIDATE_BOOLEAN ),
            'tooltipResponsive' => $responsive_datas
		));
		$output .= '<div class="ndxstudio-hotspot-holder" data-settings="'.esc_js($json_settings).'">';
			$output .= \Elementor\Group_Control_Image_Size::get_attachment_image_html( $media_image_setting );
			if( is_array($settings['hotspots']) && !empty($settings['hotspots']) ) {
				$output .= '<div class="ndxstudio-hotspot-items-holder">';
					foreach ( $settings['hotspots'] as $key => $hotspot ) {
						// Item attributes
						$is_hotspot_link = ! empty( $hotspot['link']['url'] );
						$hotspot_element_tag = $is_hotspot_link ? 'a' : 'div';
						$tooltip_content = $hostspot_image = '';
						
						if( $hotspot['content_type'] == 'template' ) {
							$frontend = Elementor\Frontend::instance();
                            $tooltip_content .= $frontend->get_builder_content( $hotspot['content_template'], true );
						} else {
							
							if($hotspot['show_tooltip_content'] || $hotspot['tooltip_content']) {
								if(isset($hotspot['tooltip_image']['url']) && !empty($hotspot['tooltip_image']['url'])) {
									$media_image_setting = array ();
									$media_image_setting['image'] = $hotspot['tooltip_image'];
									$media_image_setting['image_size'] = 'full';
									$hostspot_image .= '<span class="ndxstudio-hotspot-image">';
										$hostspot_image .= $this->render_tooltip_image($hotspot, '', '');
									$hostspot_image .= '</span>';
								}
								if( !empty($hotspot['tooltip_content']) && !empty($hotspot['tooltip_label']) ) {
									$tooltip_content .= '<div class="ndxstudio-hotspot-content">';
								}
								if(!empty($hotspot['tooltip_label'])) {
									$tooltip_content .= '<h5>'.$hotspot['tooltip_label'].'</h5>';
								}
								$tooltip_content .= '<p>'.$hotspot['tooltip_content'].'</p>';
								if( !empty($hotspot['tooltip_content']) && !empty($hotspot['tooltip_label']) ) {
									$tooltip_content .= '</div>';
								}
							$tooltip_icons = '';
							for ( $i = 1; $i <= 3; $i++ ) {
								$icon = ! empty( $hotspot['tooltip_icon_' . $i] ) ? $hotspot['tooltip_icon_' . $i] : [];
								$text = ! empty( $hotspot['tooltip_icon_text_' . $i] ) ? $hotspot['tooltip_icon_text_' . $i] : '';
								if ( ! empty( $icon['value'] ) || ! empty( $text ) ) {
									$tooltip_icons .= '<div class="ndxstudio-tooltip-icon-item">';
									if ( ! empty( $icon['value'] ) ) {
										$tooltip_icons .= '<span class="ndxstudio-icon">';
										ob_start();
										\Elementor\Icons_Manager::render_icon( $icon, [ 'aria-hidden' => 'true' ] );
										$tooltip_icons .= ob_get_clean();
										$tooltip_icons .= '</span>';
									}
									if ( ! empty( $text ) ) {
										$tooltip_icons .= '<span class="ndxstudio-icon-text">' . wp_kses_post( $text ) . '</span>';
									}
									$tooltip_icons .= '</div>';
								}
							}
							if ( ! empty( $tooltip_icons ) ) {
								$tooltip_content .= '<div class="ndxstudio-tooltip-icons">';
								$tooltip_content .= $tooltip_icons;
								$tooltip_content .= '</div>';
							}

							
								if ( ! empty( $hotspot['link_2']['url'] ) ) {
									$link_key = 'link_2_' . $hotspot['_id'];

									$widget_object->add_render_attribute( $link_key, 'class', 'ndxstudio-hotspot-link-2' );
									$widget_object->add_render_attribute( $link_key, 'href', esc_url( $hotspot['link_2']['url'] ) );

									// target
									if ( ! empty( $hotspot['link_2']['is_external'] ) && $hotspot['link_2']['is_external'] === 'on' ) {
										$widget_object->add_render_attribute( $link_key, 'target', '_blank' );
									}

									// rel
									$rel = array();

									if ( ! empty( $hotspot['link_2']['nofollow'] ) && $hotspot['link_2']['nofollow'] === 'on' ) {
										$rel[] = 'nofollow';
									}

									if ( ! empty( $hotspot['link_2']['is_external'] ) && $hotspot['link_2']['is_external'] === 'on' ) {
										$rel[] = 'noopener';
										$rel[] = 'noreferrer';
									}

									if ( ! empty( $rel ) ) {
										$widget_object->add_render_attribute(
											$link_key,
											'rel',
											implode( ' ', array_unique( $rel ) )
										);
									}

									// text
									$link_text = ! empty( $hotspot['link_2_text'] ) ? $hotspot['link_2_text'] : 'Learn More';

									$tooltip_content .= '<a ' . $widget_object->get_render_attribute_string( $link_key ) . '>' . esc_html( $link_text ) . '</a>';
								}
							}
						}
						$hotspot_repeater_setting_key = 'ndxstudio-hotspot-repeater-item-'.$key;
						$widget_object->add_render_attribute(
							$hotspot_repeater_setting_key, array (
								'class' => array (
									'ndxstudio-hotspot-repeater-item',
									'elementor-repeater-item-' . $hotspot['_id'],
									$is_hotspot_link ? 'ndxstudio-hotspot-link' : ''
								),
								'data-tooltip-position' => $hotspot['custom_tooltip_position'] ? $hotspot['custom_tooltip_position'] : 'global',
								'data-tooltip-content' => $tooltip_content,
								'data-tooltip-image' => $hostspot_image
							)
						);
						if ( $is_hotspot_link ) {
							$widget_object->add_link_attributes( $hotspot_repeater_setting_key, $hotspot['link'] );
						}
						//Item trigger attributes
						$hotspot_repeater_trigger_setting_key = 'ndxstudio-hotspot-repeater-trigger-item-'.$key;
						$widget_object->add_render_attribute(
							$hotspot_repeater_trigger_setting_key, array (
								'class' => array (
									'ndxstudio-hotspot-item-trigger',
									$settings['hotspot_animation'],
								),
							)
						);
						$output .= '<'.esc_attr($hotspot_element_tag).' '.$widget_object->get_render_attribute_string( $hotspot_repeater_setting_key ).'>';
							$output .= '<div '.$widget_object->get_render_attribute_string( $hotspot_repeater_trigger_setting_key ).'>';
								if($settings['hotspot_type'] == 'icon') {
									if($hotspot['media_icon']['value']) {
										$icon_item = array ();
										$icon_item['media_icon'] = $hotspot['media_icon'];
										$icon_item['media_icon_style'] = '';
										$icon_item['media_icon_shape'] = '';
										$output .= '<div class="ndxstudio-hotspot-item-icon">';
											$output .= $this->cc_repeater_contents->render_icon($key, $icon_item, $widget_object);
										$output .= '</div>';
									} else {
										$output .= '<div class="ndxstudio-hotspot-item-default">';
											$output .= '<i class="ndxstudioicon-plus"></i>';
										$output .= '</div>';
									}
								} elseif($settings['hotspot_type'] == 'alphabet') {
									$alphabets = range('A', 'Z');
									$output .= '<div class="ndxstudio-hotspot-item-alphabet">';
										$output .= $alphabets[$key];
									$output .= '</div>';
								} else if($settings['hotspot_type'] == 'number') {
									$output .= '<div class="ndxstudio-hotspot-item-number">';
										$output .= $key+1;
									$output .= '</div>';
								} else if($settings['hotspot_type'] == 'image') {
									if($hotspot['hotspot_media_image']['url']) {										
										$image_item = array ();
										$image_item['hotspot_media_image'] = $hotspot['hotspot_media_image'];
										$image_item['hotspot_media_image_style'] = '';
										$image_item['hotspot_media_image_shape'] = '';
										$output .= '<div class="ndxstudio-hotspot-item-image">';
											$output .= $this->render_image($hotspot, '', '');
										$output .= '</div>';
									}
								} else {
									$output .= '<div class="ndxstudio-hotspot-item-default">';
										$output .= '<i class="ndxstudioicon-plus"></i>';
									$output .= '</div>';
								}
								if($hotspot['show_label'] && !empty($hotspot['label'])) {
									$tag = !empty($hotspot['hotspot_title_tag']) ? $hotspot['hotspot_title_tag'] : 'div';
									$output .= '<'.$tag.' class="ndxstudio-hotspot-item-label">'.esc_html($hotspot['label']).'</'.$tag.'>';
								}
							$output .= '</div>';
							/* if($hotspot['show_tooltip_content']) {
								$output .= '<div class="ndxstudio-hotspot-item-tooltip">'.esc_html($hotspot['tooltip_content']).'</div>';
							} */
						$output .= '</'.esc_attr($hotspot_element_tag).'>';
					}
				$output .= '</div>';
			}
		$output .= '</div>';
		return $output;
	}
	public function render_tooltip_image($item, $link_start, $link_end) {
		$output = '';
		if ( ! empty( $item['tooltip_image']['url'] ) ) :
			$class = '';
			$output .= '<div class="ndxstudio-content-image-wrapper '.esc_attr($class).'">';
				$output .= '<div class="ndxstudio-content-image">';
					$media_image_setting = array ();
					$media_image_setting['image'] = $item['tooltip_image'];
					$media_image_setting['image_size'] = 'full';
					$media_image_setting['image_custom_dimension'] = isset($item['tooltip_image_custom_dimension']) ? $item['media_image_custom_dimension'] : array ();
					$output .=  ($link_start != '') ? $link_start : '<span>';
						$output .= \Elementor\Group_Control_Image_Size::get_attachment_image_html( $media_image_setting );
					$output .=  ($link_end != '') ? $link_end : '</span>';
				$output .= '</div>';
			$output .= '</div>';
		endif;
		return $output;
	}

	public function render_image($item, $link_start, $link_end) {
		$output = '';
		if ( ! empty( $item['hotspot_media_image']['url'] ) ) :
			$class = '';
			$output .= '<div class="ndxstudio-content-image-wrapper '.esc_attr($class).'">';
				$output .= '<div class="ndxstudio-content-image">';

					$media_image_setting = array ();
					$media_image_setting['image'] = $item['hotspot_media_image'];
					$media_image_setting['image_size'] = 'full';
					$media_image_setting['image_custom_dimension'] = isset($item['hotspot_media_image_custom_dimension']) ? $item['hotspot_media_image_custom_dimension'] : array ();

					$output .=  ($link_start != '') ? $link_start : '<span>';
						$output .= \Elementor\Group_Control_Image_Size::get_attachment_image_html( $media_image_setting );
					$output .=  ($link_end != '') ? $link_end : '</span>';

				$output .= '</div>';
			$output .= '</div>';

		endif;
		return $output;
	}

}

if( !function_exists( 'ndxstudio_widget_base_hotspot' ) ) {
    function ndxstudio_widget_base_hotspot() {
        return Ndxstudio_Widget_Base_Hotspot::instance();
    }
}