<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

class Ndxstudio_Widget_Base_Animation {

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
		return 'ndxstudio-animation';
	}

	public function title() {
		return esc_html__( 'Animation', 'ndxstudio-elementor-addon' );
	}

	public function icon() {
		return 'ndxstudio-widget-icon';
	}

	public function init_styles() {
		return array (
				$this->name() => NDXSTUDIO_ELEMENTOR_ADDON_DIR_URL.'inc/widgets/animation/assets/css/style.css'
			);
	}

	public function init_inline_styles() {
		return array ();
	}

    public function init_scripts() {
		return array (
			$this->name() => NDXSTUDIO_ELEMENTOR_ADDON_DIR_URL.'inc/widgets/animation/assets/js/script.js'
		);
	}

	public function create_elementor_controls($elementor_object) {

		$elementor_object->start_controls_section( 'ndxstudio_section_content', array(
			'label' => esc_html__( 'Content', 'ndxstudio-elementor-addon'),
		) );

		$repeater = new \Elementor\Repeater();

		$repeater->add_control( 'content_type', array(
			'label'   => esc_html__( 'Content Type', 'ndxstudio-elementor-addon' ),
			'type'    => \Elementor\Controls_Manager::SELECT,
			'default' => 'image',
			'options' => array(
				'logo_ticker' => esc_html__( 'Logo Ticker', 'ndxstudio-elementor-addon' ),
				'image' => esc_html__( 'Image', 'ndxstudio-elementor-addon' ),
				'text' => esc_html__( 'Text', 'ndxstudio-elementor-addon' ),
				'icon' => esc_html__( 'Icon', 'ndxstudio-elementor-addon' ),
				'gallery' => esc_html__( 'Gallery', 'ndxstudio-elementor-addon' ),
				'icon_text' => esc_html__( 'Icon & Text', 'ndxstudio-elementor-addon' ),
				'image_text' => esc_html__( 'Image & Text', 'ndxstudio-elementor-addon' ),
			)
		) );

		$repeater->add_control( 'image', array (
			'label' => esc_html__( 'Image', 'ndxstudio-elementor-addon' ),
			'type' => \Elementor\Controls_Manager::MEDIA,
			'default' => array (
				'url' => \Elementor\Utils::get_placeholder_image_src(),
			),
			'condition'   => array (
				'content_type' => array('logo_ticker', 'gallery', 'image', 'image_text')
			)
		) );

		$repeater->add_control( 'image_02', array (
			'label' => esc_html__( 'Image', 'ndxstudio-elementor-addon' ),
			'type' => \Elementor\Controls_Manager::MEDIA,
			'default' => array (
				'url' => \Elementor\Utils::get_placeholder_image_src(),
			),
			'condition'   => array (
				'content_type' => array('logo_ticker', 'gallery'),
			)
		) );

		$repeater->add_control( 'image_03', array (
			'label' => esc_html__( 'Image', 'ndxstudio-elementor-addon' ),
			'type' => \Elementor\Controls_Manager::MEDIA,
			'default' => array (
				'url' => \Elementor\Utils::get_placeholder_image_src(),
			),
			'condition'   => array (
				'content_type' => array('logo_ticker', 'gallery'),
			)
		) );

		$repeater->add_control( 'icon', array (
			'label' => esc_html__( 'Icon', 'ndxstudio-elementor-addon' ),
			'type'    => \Elementor\Controls_Manager::ICONS,
			'default' => array(
				'value' => 'far fa-paper-plane',
				'library' => 'fa-solid',
			),
			'condition'   => array (
				'content_type' => array('icon', 'icon_text')
			)
		) );

		$repeater->add_control( 'text', array(
			'label'       => esc_html__( 'Text', 'ndxstudio-elementor-addon' ),
			'type'        => \Elementor\Controls_Manager::TEXT,
			'label_block' => true,
			'placeholder' => esc_html__( 'Title goes here', 'ndxstudio-elementor-addon' ),
			'condition'   => array (
				'content_type' => array('text', 'icon_text', 'image_text')
			)
		) );

		$repeater->add_control( 'link',array(
			'label'       => esc_html__( 'Link', 'ndxstudio-elementor-addon' ),
			'type'        => \Elementor\Controls_Manager::URL,
			'placeholder' => esc_html__( 'https://your-link.com', 'ndxstudio-elementor-addon' ),
			'default'     => array( 'url' => '#' ),
			'condition'   => array (
				'content_type' => array('text', 'logo_ticker', 'gallery')
			)
		) );

		$elementor_object->add_control( 'contents', array(
			'type'        => \Elementor\Controls_Manager::REPEATER,
			'label'       => esc_html__('Contents', 'ndxstudio-elementor-addon'),
			'description' => esc_html__('Contents', 'ndxstudio-elementor-addon' ),
			'fields'      => $repeater->get_controls(),
			'default' => array (
				array (
					'content_type' => 'text',
					'text' => 'Ut accumsan mass'
				),
				array (
					'content_type' => 'text',
					'text' => 'Pellentesque ornare'
				),
				array (
					'content_type' => 'text',
					'text' => 'Progressively plagiarize'
				)
			)
		) );

		$elementor_object->end_controls_section();

		$elementor_object->start_controls_section( 'ndxstudio_section_settings', array(
			'label' => esc_html__( 'Settings', 'ndxstudio-elementor-addon'),
		) );

			$elementor_object->add_control( 'ndxstudio_mqa_direction', array(
                'label'   => esc_html__( 'Direction', 'ndxstudio-elementor-addon' ),
                'type'    => Elementor\Controls_Manager::SELECT,
                'default' => 'horizontal',
                'options' => array(
                    'horizontal' => esc_html__( 'Horizontal', 'ndxstudio-elementor-addon' ),
                    'vertical' => esc_html__( 'Vertical', 'ndxstudio-elementor-addon' )
                ),
                'frontend_available' => true
            ) );
			$elementor_object->add_control( 'ndxstudio_horizontal_direction', array(
                'label'   => esc_html__( 'Direction to move', 'ndxstudio-elementor-addon' ),
                'type'    => Elementor\Controls_Manager::SELECT,
                'default' => 'left-to-right',
                'options' => array(
                    'left-to-right' => esc_html__( 'Left to Right', 'ndxstudio-elementor-addon' ),
                    'right-to-left' => esc_html__( 'Right to Left', 'ndxstudio-elementor-addon' )
                ),
				'condition'   => array (
                    'ndxstudio_mqa_direction' =>'horizontal'
                ),
                'frontend_available' => true
            ) );
			$elementor_object->add_control( 'ndxstudio_vertical_direction', array(
                'label'   => esc_html__( 'Direction to move', 'ndxstudio-elementor-addon' ),
                'type'    => Elementor\Controls_Manager::SELECT,
                'default' => 'top-to-bottom',
                'options' => array(
                    'top-to-bottom' => esc_html__( 'Top to Bottom', 'ndxstudio-elementor-addon' ),
                    'bottom-to-top' => esc_html__( 'Bottom to Top', 'ndxstudio-elementor-addon' )
                ),
				'condition'   => array (
                    'ndxstudio_mqa_direction' =>'vertical'
                ),
                'frontend_available' => true
            ) );

			$elementor_object->add_control( 'logo_ticker_autoplay', array(
				'label' => esc_html__( 'Logo Ticker Autoslide', 'ndxstudio-elementor-addon' ),
				'type' => \Elementor\Controls_Manager::SWITCHER,
				'label_on' => esc_html__( 'Yes', 'ndxstudio-elementor-addon' ),
				'label_off' => esc_html__( 'No', 'ndxstudio-elementor-addon' ),
				'return_value' => 'yes',
				'default' => 'yes',
				'frontend_available' => true,
			) );

			$elementor_object->add_control( 'logo_ticker_autoplay_speed', array(
				'label' => esc_html__( 'Logo Ticker Autoslide Delay (ms)', 'ndxstudio-elementor-addon' ),
				'type' => \Elementor\Controls_Manager::NUMBER,
				'min' => 500,
				'max' => 20000,
				'step' => 100,
				'default' => 2500,
				'condition' => array(
					'logo_ticker_autoplay' => 'yes',
				),
				'frontend_available' => true,
			) );

			$elementor_object->add_control( 'logo_ticker_transition_speed', array(
				'label' => esc_html__( 'Logo Ticker Transition Time (ms)', 'ndxstudio-elementor-addon' ),
				'type' => \Elementor\Controls_Manager::NUMBER,
				'min' => 100,
				'max' => 10000,
				'step' => 100,
				'default' => 800,
				'frontend_available' => true,
			) );

			$elementor_object->add_control( 'logo_ticker_pause_on_hover', array(
				'label' => esc_html__( 'Pause Logo Ticker On Hover', 'ndxstudio-elementor-addon' ),
				'type' => \Elementor\Controls_Manager::SWITCHER,
				'label_on' => esc_html__( 'Yes', 'ndxstudio-elementor-addon' ),
				'label_off' => esc_html__( 'No', 'ndxstudio-elementor-addon' ),
				'return_value' => 'yes',
				'default' => 'yes',
				'frontend_available' => true,
			) );

		$elementor_object->end_controls_section();

		// items

		$elementor_object->start_controls_section( 'ndxstudio_item_style_section', array (
			'label' => esc_html__( 'Item', 'ndxstudio-elementor-addon' ),
			'tab' => \Elementor\Controls_Manager::TAB_STYLE,
		) );
		
		$elementor_object->add_responsive_control( 'item_margin', array (
			'label' => esc_html__( 'Margin', 'ndxstudio-elementor-addon' ),
			'type' => \Elementor\Controls_Manager::DIMENSIONS,
			'size_units' => array ( 'px', 'em', '%' ),
			'selectors' => array (
				'{{WRAPPER}} .ndxstudio-animation-wrapper .ndxstudio-animation-item' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
			),
		) );

		$elementor_object->add_responsive_control( 'item_padding', array (
			'label' => esc_html__( 'Padding', 'ndxstudio-elementor-addon' ),
			'type' => \Elementor\Controls_Manager::DIMENSIONS,
			'size_units' => array ( 'px', 'em', '%' ),
			'selectors' => array (
				'{{WRAPPER}} .ndxstudio-animation-wrapper .ndxstudio-animation-item' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
			),
		) );

		$elementor_object->add_control( 'item_speed', array(
			'label' => esc_html__( 'Speed', 'ndxstudio-elementor-addon' ),
			'type' => \Elementor\Controls_Manager::SLIDER,
			'size_units' => array ( 's' ),
			'default' => array (
				'unit' => 's',
				'size' => 20,
			),
			'range' => array (
				's' => array (
					'min' => 0.5,
					'max' => 40,
					'step' => 0.5
				)
			),
			'selectors' => array (
				'{{WRAPPER}} .ndxstudio-animation-wrapper div[class*="-marqee"].left-to-right, 
				 {{WRAPPER}} .ndxstudio-animation-wrapper div[class*="-marqee"].left-to-right ~ div.ndxstudio-animation-cloned-marqee,
				 {{WRAPPER}} .ndxstudio-animation-wrapper div[class*="-marqee"].right-to-left, 
				 {{WRAPPER}} .ndxstudio-animation-wrapper div[class*="-marqee"].right-to-left ~ div.ndxstudio-animation-cloned-marqee,
				 {{WRAPPER}} .ndxstudio-animation-wrapper div[class*="-marqee"].top-to-bottom, 
				 {{WRAPPER}} .ndxstudio-animation-wrapper div[class*="-marqee"].top-to-bottom ~ div.ndxstudio-animation-cloned-marqee,
				 {{WRAPPER}} .ndxstudio-animation-wrapper div[class*="-marqee"].bottom-to-top, 
				 {{WRAPPER}} .ndxstudio-animation-wrapper div[class*="-marqee"].bottom-to-top ~ div.ndxstudio-animation-cloned-marqee' => 'animation-duration: {{SIZE}}{{UNIT}};',
			),
		) );

		$elementor_object->end_controls_section();

		// Icon
		
        $elementor_object->start_controls_section( 'ndxstudio_icon_style_section', array (
			'label' => esc_html__( 'Icon', 'ndxstudio-elementor-addon' ),
			'tab' => \Elementor\Controls_Manager::TAB_STYLE,
		) );

		$elementor_object->add_responsive_control( 'icon-font-size', array(
			'label' => esc_html__( 'Icon Size', 'ndxstudio-elementor-addon' ),
			'type' => \Elementor\Controls_Manager::SLIDER,
			'size_units' => array('px', '%', 'em', 'rem', 'custom'),
			'range' => array(
				'px' => array(
					'min' => 0,
					'max' => 1000,
					'step' => 5,
				),
				'%' => array(
					'min' => 0,
					'max' => 100,
				),
			),
			'selectors' => array(
				'{{WRAPPER}} .icon-item, {{WRAPPER}} .ndxstudio-animation-item .icon-text-item' => 'font-size: {{SIZE}}{{UNIT}};',
			),
		) );

		$elementor_object->add_responsive_control( 'item_icon_margin', array (
			'label' => esc_html__( 'Margin', 'ndxstudio-elementor-addon' ),
			'type' => \Elementor\Controls_Manager::DIMENSIONS,
			'size_units' => array ( 'px', 'em', '%' ),
			'selectors' => array (
				'{{WRAPPER}} .icon-item, {{WRAPPER}} .ndxstudio-animation-item .icon-text-item' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
			),
		) );

		$elementor_object->add_responsive_control( 'item_icon_padding', array (
			'label' => esc_html__( 'Padding', 'ndxstudio-elementor-addon' ),
			'type' => \Elementor\Controls_Manager::DIMENSIONS,
			'size_units' => array ( 'px', 'em', '%' ),
			'selectors' => array (
				'{{WRAPPER}} .icon-item, {{WRAPPER}} .ndxstudio-animation-item .icon-text-item' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
			),
		) );	

		$elementor_object->add_control( 'icon_color', array(
			'label' => esc_html__( 'Color', 'ndxstudio-elementor-addon' ),
			'type' => \Elementor\Controls_Manager::COLOR,
			'selectors' => array(
				'{{WRAPPER}} .icon-item, {{WRAPPER}} .ndxstudio-animation-item .icon-text-item' => 'color: {{VALUE}}',
			),
		) );

		$elementor_object->add_group_control(
			\Elementor\Group_Control_Background::get_type(),
			array(
				'name' => 'icon_normal_background',
				'types' =>  array('classic', 'gradient', 'video' ),
				'selector' => '{{WRAPPER}} .icon-item, {{WRAPPER}} .ndxstudio-animation-item .icon-text-item',
			)
		);

		$elementor_object->add_group_control(
			\Elementor\Group_Control_Border::get_type(),
			array(
				'name' => 'icon_normal_border',
				'selector' => '{{WRAPPER}} .icon-item, {{WRAPPER}} .ndxstudio-animation-item .icon-text-item',
			)	
		);

		$elementor_object->add_responsive_control( 'item-icon-border-radius', array (
			'label' => esc_html__( 'Border Radius', 'ndxstudio-elementor-addon' ),
			'type' => \Elementor\Controls_Manager::DIMENSIONS,
			'size_units' => array ( 'px', 'em', '%' ),
			'selectors' => array (
				'{{WRAPPER}} .icon-item, {{WRAPPER}} .ndxstudio-animation-item .icon-text-item' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
			),
		) );

		$elementor_object->add_group_control(
			\Elementor\Group_Control_Box_Shadow::get_type(),
			array(
				'name' => 'item-icon_normal_box_shadow',
				'selector' => '{{WRAPPER}} .icon-item, {{WRAPPER}} .ndxstudio-animation-item .icon-text-item',
			)	
		);

		$elementor_object->end_controls_tabs();
		$elementor_object->end_controls_section();

        //Title

		$elementor_object->start_controls_section( 'ndxstudio_title_style_section', array (
			'label' => esc_html__( 'Title', 'ndxstudio-elementor-addon' ),
			'tab' => \Elementor\Controls_Manager::TAB_STYLE,
		) );

        $elementor_object->add_group_control(
            \Elementor\Group_Control_Typography::get_type(),
            array(
                'name' => 'title_typography',
                'selector' => '{{WRAPPER}} .text-item',
		) );

        $elementor_object->add_responsive_control( 'item_title_margin', array (
			'label' => esc_html__( 'Margin', 'ndxstudio-elementor-addon' ),
			'type' => \Elementor\Controls_Manager::DIMENSIONS,
			'size_units' => array ( 'px', 'em', '%' ),
			'selectors' => array (
				'{{WRAPPER}} .text-item' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
			),
		) );
		$elementor_object->add_control( 'enable_text_stroke', array(
			'label' => esc_html__( 'Enable Text Stroke', 'ndxstudio-elementor-addon' ),
			'type' => \Elementor\Controls_Manager::SWITCHER,
			'label_on' => esc_html__( 'Yes', 'ndxstudio-elementor-addon' ),
			'label_off' => esc_html__( 'No', 'ndxstudio-elementor-addon' ),
			'return_value' => 'yes',
			'default' => '',
		) );

		$elementor_object->start_controls_tabs( 'text_stroke_tabs' );
			$elementor_object->start_controls_tab( 'text_stroke_normal_tab', array(
				'label' => esc_html__( 'Normal', 'ndxstudio-elementor-addon' ),
				'condition' => array(
					'enable_text_stroke' => 'yes',
				),
			) );

				$elementor_object->add_control( 'text_stroke_color', array(
					'label' => esc_html__( 'Stroke Color', 'ndxstudio-elementor-addon' ),
					'type' => \Elementor\Controls_Manager::COLOR,
					'condition' => array(
						'enable_text_stroke' => 'yes',
					),
					'selectors' => array(
						'{{WRAPPER}} .text-item' => '-webkit-text-stroke-color: {{VALUE}};',
					),
				) );

				$elementor_object->add_control( 'text_fill_color', array(
					'label' => esc_html__( 'Fill Color', 'ndxstudio-elementor-addon' ),
					'type' => \Elementor\Controls_Manager::COLOR,
					'condition' => array(
						'enable_text_stroke' => 'yes',
					),
					'selectors' => array(
						'{{WRAPPER}} .text-item' => '-webkit-text-fill-color: {{VALUE}};',
					),
				) );

				$elementor_object->add_responsive_control( 'text_stroke_width', array(
					'label' => esc_html__( 'Stroke Width', 'ndxstudio-elementor-addon' ),
					'type' => \Elementor\Controls_Manager::SLIDER,
					'size_units' => array( 'px' ),
					'range' => array(
						'px' => array(
							'min' => 0,
							'max' => 10,
							'step' => 0.1,
						),
					),
					'condition' => array(
						'enable_text_stroke' => 'yes',
					),
					'selectors' => array(
						'{{WRAPPER}} .text-item' => '-webkit-text-stroke-width: {{SIZE}}{{UNIT}};',
					),
				) );
			
			$elementor_object->end_controls_tab();
			$elementor_object->start_controls_tab( 'text_stroke_hover_tab', array(
				'label' => esc_html__( 'Hover', 'ndxstudio-elementor-addon' ),
				'condition' => array(
					'enable_text_stroke' => 'yes',
				),
			) );

				$elementor_object->add_control( 'text_stroke_hover_color', array(
					'label' => esc_html__( 'Stroke Color', 'ndxstudio-elementor-addon' ),
					'type' => \Elementor\Controls_Manager::COLOR,
					'condition' => array(
						'enable_text_stroke' => 'yes',
					),
					'selectors' => array(
						'{{WRAPPER}} .text-item a:hover' => '-webkit-text-stroke-color: {{VALUE}};',
					),
				) );

				$elementor_object->add_control( 'text_fill_hover_color', array(
					'label' => esc_html__( 'Fill Color', 'ndxstudio-elementor-addon' ),
					'type' => \Elementor\Controls_Manager::COLOR,
					'condition' => array(
						'enable_text_stroke' => 'yes',
					),
					'selectors' => array(
						'{{WRAPPER}} .text-item a:hover' => '-webkit-text-fill-color: {{VALUE}};',
					),
				) );

				$elementor_object->add_responsive_control( 'text_stroke_hover_width', array(
					'label' => esc_html__( 'Stroke Width', 'ndxstudio-elementor-addon' ),
					'type' => \Elementor\Controls_Manager::SLIDER,
					'size_units' => array( 'px' ),
					'range' => array(
						'px' => array(
							'min' => 0,
							'max' => 10,
							'step' => 0.1,
						),
					),
					'condition' => array(
						'enable_text_stroke' => 'yes',
					),
					'selectors' => array(
						'{{WRAPPER}} .text-item a:hover' => '-webkit-text-stroke-width: {{SIZE}}{{UNIT}};',
					),
				) );
			$elementor_object->end_controls_tab();

		$elementor_object->end_controls_tabs();
        
        $elementor_object->start_controls_tabs( 'title_style_tabs' );

        $elementor_object->start_controls_tab( 'title_normal_tab', array(
			'label' => esc_html__( 'Normal', 'ndxstudio-elementor-addon' ),
		) );

			$elementor_object->add_control( 'title_color', array(
				'label' => esc_html__( 'Color', 'ndxstudio-elementor-addon' ),
				'type' => \Elementor\Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .text-item, {{WRAPPER}} .text-item a' => 'color: {{VALUE}}',
				),
			) );

        $elementor_object->end_controls_tab();

        $elementor_object->start_controls_tab( 'title_hover_tab', array(
			'label' => esc_html__( 'Hover', 'ndxstudio-elementor-addon' ),
		) );

			$elementor_object->add_control( 'title_hover_color', array(
				'label' => esc_html__( 'Color', 'ndxstudio-elementor-addon' ),
				'type' => \Elementor\Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .text-item a:hover' => 'color: {{VALUE}}',
				), 
			) );

        $elementor_object->end_controls_tab();
        $elementor_object->end_controls_tabs();
        $elementor_object->end_controls_section();

        //  Image

        $elementor_object->start_controls_section( 'ndxstudio_image_style_section', array (
			'label' => esc_html__( 'Image', 'ndxstudio-elementor-addon' ),
			'tab' => \Elementor\Controls_Manager::TAB_STYLE,
		) );

		$elementor_object->add_responsive_control(
			'ndxstudio_image_width_section',
			array(
				'label' => esc_html__( 'Width', 'ndxstudio-elementor-addon' ),
				'type' => \Elementor\Controls_Manager::SLIDER,
				'size_units' => array('px', '%', 'em', 'rem', 'custom'),
				'range' => array(
					'px' => array(
						'min' => 0,
						'max' => 1000,
						'step' => 5,
					),
					'%' => array(
						'min' => 0,
						'max' => 100,
					),
				),
				'default' => array(
					'unit' => 'px',
					'size' => 50,
				),
				'selectors' => array(
					'{{WRAPPER}} .image-item img, {{WRAPPER}} .image-text-item-image img' => 'width: {{SIZE}}{{UNIT}};',
					'{{WRAPPER}} .ndxstudio-logo-ticker-holder' => '--ndxstudio-logo-ticker-width: {{SIZE}}{{UNIT}};',
			),
		) );

		$elementor_object->add_responsive_control(
			'ndxstudio_image_height_section',
			array(
				'label' => esc_html__( 'Height', 'ndxstudio-elementor-addon' ),
				'type' => \Elementor\Controls_Manager::SLIDER,
				'size_units' => array('px', '%', 'em', 'rem', 'custom'),
				'range' => array(
					'px' => array(
						'min' => 0,
						'max' => 1000,
						'step' => 5,
					),
					'%' => array(
						'min' => 0,
						'max' => 100,
					),
				),
				'default' => array(
					'unit' => 'px',
					'size' => 50,
				),
				'selectors' => array(
					'{{WRAPPER}} .image-item img, {{WRAPPER}} .image-text-item-image img' => 'height: {{SIZE}}{{UNIT}};',
					'{{WRAPPER}} .ndxstudio-logo-ticker-holder' => '--ndxstudio-logo-ticker-height: {{SIZE}}{{UNIT}};',
			),
		) );

		$elementor_object->add_responsive_control( 'item-image-border-radius', array (
			'label' => esc_html__( 'Border Radius', 'ndxstudio-elementor-addon' ),
			'type' => \Elementor\Controls_Manager::DIMENSIONS,
			'size_units' => array ( 'px', 'em', '%' ),
			'selectors' => array (
				'{{WRAPPER}} .image-item img, {{WRAPPER}} .image-text-item-image img' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
			),
		) );
            
        $elementor_object->end_controls_section();

		//  Gallery

		$elementor_object->start_controls_section( 'ndxstudio_gallery_style_section',
			array (
				'label' => esc_html__( 'Gallery', 'ndxstudio-elementor-addon' ),
				'tab' => \Elementor\Controls_Manager::TAB_STYLE,
			)
		);

			$elementor_object->add_responsive_control(
				'gallery_image_width',
				array(
					'label' => esc_html__( 'Image Width', 'ndxstudio-elementor-addon' ),
					'type' => \Elementor\Controls_Manager::SLIDER,
					'size_units' => array('px', '%', 'em', 'rem', 'custom'),
					'range' => array(
						'px' => array(
							'min' => 0,
							'max' => 1000,
							'step' => 5,
						),
						'%' => array(
							'min' => 0,
							'max' => 100,
						),
					),
					'selectors' => array(
						'{{WRAPPER}} .gallery-items' => 'width: {{SIZE}}{{UNIT}};',
					),
				)
			);

			$elementor_object->add_responsive_control(
				'gallery_image_height',
				array(
					'label' => esc_html__( 'Image Height', 'ndxstudio-elementor-addon' ),
					'type' => \Elementor\Controls_Manager::SLIDER,
					'size_units' => array('px', '%', 'em', 'rem', 'custom'),
					'range' => array(
						'px' => array(
							'min' => 0,
							'max' => 1000,
							'step' => 5,
						),
						'%' => array(
							'min' => 0,
							'max' => 100,
						),
					),
					'selectors' => array(
						'{{WRAPPER}} .gallery-items' => 'height: {{SIZE}}{{UNIT}};',
					),
				)
			);

			$elementor_object->add_responsive_control(
				'gallery_image_margin',
				array (
					'label' => esc_html__( 'Margin', 'ndxstudio-elementor-addon' ),
					'type' => \Elementor\Controls_Manager::DIMENSIONS,
					'size_units' => array ( 'px', 'em', '%' ),
					'selectors' => array (
						'{{WRAPPER}} .gallery-items .gallery-img' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
					),
				)
			);

			$elementor_object->add_responsive_control(
				'gallery_image_gap',
				array (
					'label' => esc_html__( 'Padding', 'ndxstudio-elementor-addon' ),
					'type' => \Elementor\Controls_Manager::DIMENSIONS,
					'size_units' => array ( 'px', 'em', '%' ),
					'selectors' => array (
						'{{WRAPPER}} .ndxstudio-animation-wrapper .ndxstudio-animation-item.gallery-items' => 'padding: 0px calc({{RIGHT}}{{UNIT}} / 2) 0px calc({{LEFT}}{{UNIT}} / 2);',
						'{{WRAPPER}} .ndxstudio-animation-item.gallery-items .gallery-img:nth-child(1):not(:only-child)' => 'margin-bottom: {{BOTTOM}}{{UNIT}};',
						'{{WRAPPER}} .ndxstudio-animation-item.gallery-items .gallery-img:nth-child(2):has( ~ .gallery-img)' => 'padding-right: calc({{RIGHT}}{{UNIT}} / 2);',
						'{{WRAPPER}} .ndxstudio-animation-item.gallery-items .gallery-img:nth-child(3)' => 'padding-left: calc({{LEFT}}{{UNIT}} / 2);',
					),
				)
			);

			$elementor_object->add_responsive_control(
				'gallery_image_border-radius',
				array (
					'label' => esc_html__( 'Border Radius', 'ndxstudio-elementor-addon' ),
					'type' => \Elementor\Controls_Manager::DIMENSIONS,
					'size_units' => array ( 'px', 'em', '%' ),
					'selectors' => array (
						'{{WRAPPER}} .gallery-items .gallery-img .ndxstudio-gallery-img' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
					),
				)
			);

		$elementor_object->end_controls_section();
	}

	private function get_logo_ticker_images( $item ) {

		$images = array();

		if ( isset( $item['image']['url'] ) && ! empty( $item['image']['url'] ) ) {
			$images[] = $item['image'];
		}

		if ( isset( $item['image_02']['url'] ) && ! empty( $item['image_02']['url'] ) ) {
			$images[] = $item['image_02'];
		}

		if ( isset( $item['image_03']['url'] ) && ! empty( $item['image_03']['url'] ) ) {
			$images[] = $item['image_03'];
		}

		return $images;
	}

	private function render_logo_ticker_slide( $image, $item, $is_active = false ) {

		$has_link = ! empty( $item['link']['url'] );
		$target = ( $has_link && isset( $item['link']['is_external'] ) && $item['link']['is_external'] === 'on' ) ? ' target="_blank"' : '';
		$nofollow = ( $has_link && isset( $item['link']['nofollow'] ) && $item['link']['nofollow'] === 'on' ) ? ' rel="nofollow"' : '';

		$output = '';

		$output .= '<div class="ndxstudio-logo-ticker-entry' . ( $is_active ? ' active' : '' ) . '">';
			$output .= '<div class="ndxstudio-animation-item image-item logo-ticker-item">';

			$image_setting = array();
			$image_setting['image'] = $image;
			$image_setting['image_size'] = 'full';
			$image_setting['image_custom_dimension'] = isset( $item['image_custom_dimension'] ) ? $item['image_custom_dimension'] : array();

			if ( $has_link ) {
				$output .= '<a class="ndxstudio-animation-logo-ticker-link" href="' . esc_url( $item['link']['url'] ) . '"' . $target . $nofollow . '>';
			}

			$output .= '<div class="ndxstudio-animation-logo-ticker-media">';
				$output .= \Elementor\Group_Control_Image_Size::get_attachment_image_html( $image_setting );
			$output .= '</div>';

			if ( $has_link ) {
				$output .= '</a>';
			}

			$output .= '</div>';
		$output .= '</div>';

		return $output;
	}

	private function render_logo_ticker_item( $item, $as_section = false ) {

		$images = $this->get_logo_ticker_images( $item );

		if ( empty( $images ) ) {
			return '';
		}

		$output = '';

		if ( $as_section ) {
			$output .= '<div class="ndxstudio-logo-ticker-section">';
				$output .= '<div class="ndxstudio-logo-ticker-items">';

					foreach ( $images as $index => $image ) {
						$output .= $this->render_logo_ticker_slide( $image, $item, $index === 0 );
					}

				$output .= '</div>';
			$output .= '</div>';

			return $output;
		}

		foreach ( $images as $image ) {
			$output .= '<div class="ndxstudio-logo-ticker-inline-item">';
				$output .= $this->render_logo_ticker_slide( $image, $item, true );
			$output .= '</div>';
		}

		return $output;
	}

	public function render_html($widget_object, $settings) {

		if($widget_object->widget_type != 'elementor') {
			return;
		}

		$output = '';

		if( count( $settings['contents'] ) > 0 ):

			$classes = array ();
			$logo_ticker_count = 0;

			foreach ( $settings['contents'] as $item ) {
				if ( isset( $item['content_type'] ) && $item['content_type'] === 'logo_ticker' ) {
					$logo_ticker_count++;
				}
			}

			$has_logo_ticker_items = ( $logo_ticker_count > 0 );
			$is_logo_ticker_mode = $has_logo_ticker_items;
			$directioncheck = $settings['ndxstudio_mqa_direction'];
			$directionis = ( $directioncheck == 'vertical' ) ? $settings['ndxstudio_vertical_direction'] : $settings['ndxstudio_horizontal_direction'];

            $animation_settings = array (
				'direction' => $settings['ndxstudio_mqa_direction'],
				'logoTicker' => array(
					'enabled' => $is_logo_ticker_mode,
					'autoplay' => ( isset( $settings['logo_ticker_autoplay'] ) && $settings['logo_ticker_autoplay'] === 'yes' ),
					'autoplaySpeed' => isset( $settings['logo_ticker_autoplay_speed'] ) ? absint( $settings['logo_ticker_autoplay_speed'] ) : 2500,
					'speed' => isset( $settings['logo_ticker_transition_speed'] ) ? absint( $settings['logo_ticker_transition_speed'] ) : 800,
					'pauseOnHover' => ( isset( $settings['logo_ticker_pause_on_hover'] ) && $settings['logo_ticker_pause_on_hover'] === 'yes' )
				)
            );

			if ( $is_logo_ticker_mode ) {
				$output .= '<div class="ndxstudio-animation-holder ' . $settings['ndxstudio_mqa_direction'] . ' ndxstudio-logo-ticker-holder' . esc_attr( implode( ' ', $classes ) ) . '" id="ndxstudio-animation-' . esc_attr( $widget_object->get_id() ) . '" data-settings="' . esc_attr( wp_json_encode( $animation_settings ) ) . '">';
					$output .= '<div class="ndxstudio-animation-wrapper">';
							foreach ( $settings['contents'] as $item ) {
								if ( isset( $item['content_type'] ) && $item['content_type'] === 'logo_ticker' ) {
									$output .= $this->render_logo_ticker_item( $item, true );
								}
							}
					$output .= '</div>';
				$output .= '</div>';

				return $output;
			}

			$output .= '<div class="ndxstudio-animation-holder '. $settings['ndxstudio_mqa_direction'].''.esc_attr(implode(' ', $classes)).'" id="ndxstudio-animation-'.esc_attr($widget_object->get_id()).'" data-settings="'.esc_js(wp_json_encode($animation_settings)).'">';
                $output .= '<div class="ndxstudio-animation-wrapper">';
					$output .= '<div class="ndxstudio-animation-main-marqee '.$directionis.'">';

						foreach( $settings['contents'] as $key => $item ) {
							if( $item['content_type'] == 'logo_ticker' ) {
								$output .= $this->render_logo_ticker_item( $item );
							}
							else if( $item['content_type'] == 'image' ) {
								if(isset($item['image']['url']) && !empty($item['image']['url'])) {
									$output .= '<div class="ndxstudio-animation-item image-item">';

										$image_setting = array ();
										$image_setting['image'] = $item['image'];
										$image_setting['image_size'] = 'full';
										$image_setting['image_custom_dimension'] = isset($item['image_custom_dimension']) ? $item['image_custom_dimension'] : array ();
	
										$output .= \Elementor\Group_Control_Image_Size::get_attachment_image_html( $image_setting );

									$output .= '</div>';
								}
							} 
							else if( $item['content_type'] == 'text' ) {
								if( !empty( $item['link']['url'] ) && $item['text'] != '' ){
									$target = ( $item['link']['is_external'] == 'on' ) ? ' target="_blank" ' : '';
									$nofollow = ( $item['link']['nofollow'] == 'on' ) ? 'rel="nofollow" ' : '';
									$output .= '<div class="ndxstudio-animation-item text-item">';
										$output .= '<a href="'.esc_url( $item['link']['url'] ).'"'. $target . $nofollow.'>';
											$output .= $item['text'];
										$output .= '</a>';
									$output .= '</div>';
								} elseif($item['text'] != '') {
									$output .= '<div class="ndxstudio-animation-item text-item">';
										$output .= $item['text'];
									$output .= '</div>';
								}
							}
							else if( $item['content_type'] == 'gallery' ) {

								$images = [
									isset($item['image']['url']) ? $item['image'] : null,
									isset($item['image_02']['url']) ? $item['image_02'] : null,
									isset($item['image_03']['url']) ? $item['image_03'] : null
								];
							
								$images = array_filter($images);
							
								if ( ! empty($images) ) {
									$output .= '<div class="ndxstudio-animation-item gallery-items">';
							
									foreach ($images as $image) {
										$image_setting = array();
										$image_setting['image'] = $image;
										$image_setting['image_size'] = 'full';
										$image_setting['image_custom_dimension'] = isset($item['image_custom_dimension']) ? $item['image_custom_dimension'] : array();
									
										if ( isset($image['url']) && !empty($image['url']) ) {
											$output .= '<a class="gallery-img" href="' . esc_url($image['url']) . '"  data-elementor-open-lightbox="no" >';
												$output .= '<div class="ndxstudio-gallery-img">';
													$output .= \Elementor\Group_Control_Image_Size::get_attachment_image_html($image_setting);
												$output .= '</div>';
											$output .= '</a>';
										}
									}
							
									$output .= '</div>';
								}
							}
							else if( $item['content_type'] == 'icon_text' ) {
								$output .= '<div class="ndxstudio-animation-item icon-text-item">';
									$output .= '<div class="ndxstudio-animation-item icon-item">';
										ob_start();
										\Elementor\Icons_Manager::render_icon( $item['icon'], [ 'aria-hidden' => 'true' ] );
										$output .= ob_get_clean();
									$output .= '</div>';
									if( !empty( $item['link']['url'] ) && $item['text'] != '' ){
										$target = ( $item['link']['is_external'] == 'on' ) ? ' target="_blank" ' : '';
										$nofollow = ( $item['link']['nofollow'] == 'on' ) ? 'rel="nofollow" ' : '';
										$output .= '<div class="ndxstudio-animation-item text-item">';
										$output .= '<a href="'.esc_url( $item['link']['url'] ).'"'. $target . $nofollow.'>';
											$output .= $item['text'];
										$output .= '</a>';
										$output .= '</div>';
									} elseif($item['text'] != '') {
										$output .= '<div class="ndxstudio-animation-item text-item">';
											$output .= $item['text'];
										$output .= '</div>';
									}
								$output .= '</div>';
							}
							else if($item['content_type'] == 'image_text')
							{
								$output .= '<div class="ndxstudio-animation-item image-text-item">';
									$output .= '<div class="image-text-item-image">';
										$image_setting = array ();
										$image_setting['image'] = $item['image'];
										$image_setting['image_size'] = 'full';
										$image_setting['image_custom_dimension'] = isset($item['image_custom_dimension']) ? $item['image_custom_dimension'] : array ();
										$output .= \Elementor\Group_Control_Image_Size::get_attachment_image_html( $image_setting );
									$output .= '</div>';
									$output .= '<div class="image-text-item-text">';
										if( !empty( $item['link']['url'] ) && $item['text'] != '' ){
											$target = ( $item['link']['is_external'] == 'on' ) ? ' target="_blank" ' : '';
											$nofollow = ( $item['link']['nofollow'] == 'on' ) ? 'rel="nofollow" ' : '';
											$output .= '<div class="ndxstudio-animation-item text-item">';
											$output .= '<a href="'.esc_url( $item['link']['url'] ).'"'. $target . $nofollow.'>';
												$output .= $item['text'];
											$output .= '</a>';
											$output .= '</div>';
										} elseif($item['text'] != '') {
											$output .= '<div class="ndxstudio-animation-item text-item">';
											$output .= $item['text'];
											$output .= '</div>';
										}
									$output .= '</div>';
								$output .= '</div>';
							}
							else
							{
								$output .= '<div class="ndxstudio-animation-item icon-item">';
									ob_start();
									\Elementor\Icons_Manager::render_icon( $item['icon'], [ 'aria-hidden' => 'true' ] );
									$output .= ob_get_clean();
								$output.='</div>';
							}
						}
					$output .= '</div>';

					$output .= '<div class="ndxstudio-animation-cloned-marqee">';
						foreach( $settings['contents'] as $key => $item ) {
							if( $item['content_type'] == 'logo_ticker' ) {
								$output .= $this->render_logo_ticker_item( $item );
							}
							else if( $item['content_type'] == 'image' ) {
								if(isset($item['image']['url']) && !empty($item['image']['url'])) {
									$output .= '<div class="ndxstudio-animation-item image-item">';

										$image_setting = array ();
										$image_setting['image'] = $item['image'];
										$image_setting['image_size'] = 'full';
										$image_setting['image_custom_dimension'] = isset($item['image_custom_dimension']) ? $item['image_custom_dimension'] : array ();
	
										$output .= \Elementor\Group_Control_Image_Size::get_attachment_image_html( $image_setting );

									$output .= '</div>';
								}
							} 
							else if( $item['content_type'] == 'text' ) {
								if( !empty( $item['link']['url'] ) && $item['text'] != '' ){
									$target = ( $item['link']['is_external'] == 'on' ) ? ' target="_blank" ' : '';
									$nofollow = ( $item['link']['nofollow'] == 'on' ) ? 'rel="nofollow" ' : '';
									$output .= '<div class="ndxstudio-animation-item text-item">';
										$output .= '<a href="'.esc_url( $item['link']['url'] ).'"'. $target . $nofollow.'>';
											$output .= $item['text'];
										$output .= '</a>';
									$output .= '</div>';
								} elseif($item['text'] != '') {
									$output .= '<div class="ndxstudio-animation-item text-item">';	
										$output .= $item['text'];
									$output .= '</div>';
								}
							}
							else if( $item['content_type'] == 'gallery' ) {

								$images = [
									isset($item['image']['url']) ? $item['image'] : null,
									isset($item['image_02']['url']) ? $item['image_02'] : null,
									isset($item['image_03']['url']) ? $item['image_03'] : null
								];
							
								$images = array_filter($images);
							
								if ( ! empty($images) ) {
									$output .= '<div class="ndxstudio-animation-item gallery-items">';
							
									foreach ($images as $image) {
										$image_setting = array();
										$image_setting['image'] = $image;
										$image_setting['image_size'] = 'full';
										$image_setting['image_custom_dimension'] = isset($item['image_custom_dimension']) ? $item['image_custom_dimension'] : array();
									
										if ( isset($image['url']) && !empty($image['url']) ) {
											$output .= '<a class="gallery-img" href="' . esc_url($image['url']) . '"  data-elementor-open-lightbox="no" >';
												$output .= '<div class="ndxstudio-gallery-img">';
													$output .= \Elementor\Group_Control_Image_Size::get_attachment_image_html($image_setting);
												$output .= '</div>';
											$output .= '</a>';
										}
									}
							
									$output .= '</div>';
								}
							}
							else if( $item['content_type'] == 'image_text')
							{
								$output .= '<div class="ndxstudio-animation-item image-text-item">';
									$output .= '<div class="image-text-item-image">';
										$image_setting = array ();
										$image_setting['image'] = $item['image'];
										$image_setting['image_size'] = 'full';
										$image_setting['image_custom_dimension'] = isset($item['image_custom_dimension']) ? $item['image_custom_dimension'] : array ();
										$output .= \Elementor\Group_Control_Image_Size::get_attachment_image_html( $image_setting );
									$output .= '</div>';
									if( !empty( $item['link']['url'] ) && $item['text'] != '' ){
										$target = ( $item['link']['is_external'] == 'on' ) ? ' target="_blank" ' : '';
										$nofollow = ( $item['link']['nofollow'] == 'on' ) ? 'rel="nofollow" ' : '';
										$output .= '<div class="ndxstudio-animation-item text-item">';
										$output .= '<a href="'.esc_url( $item['link']['url'] ).'"'. $target . $nofollow.'>';
											$output .= $item['text'];
										$output .= '</a>';
										$output .= '</div>';
									} elseif($item['text'] != '') {
										$output .= '<div class="ndxstudio-animation-item text-item">';
										$output .= $item['text'];
										$output .= '</div>';
									}
								$output .= '</div>';
							}
							else if( $item['content_type'] == 'icon_text' ) {
								$output .= '<div class="ndxstudio-animation-item icon-text-item">';
									$output .= '<div class="ndxstudio-animation-item icon-item">';
										ob_start();
										\Elementor\Icons_Manager::render_icon( $item['icon'], [ 'aria-hidden' => 'true' ] );
										$output .= ob_get_clean();
									$output .= '</div>';
									if( !empty( $item['link']['url'] ) && $item['text'] != '' ){
										$target = ( $item['link']['is_external'] == 'on' ) ? ' target="_blank" ' : '';
										$nofollow = ( $item['link']['nofollow'] == 'on' ) ? 'rel="nofollow" ' : '';
										$output .= '<div class="ndxstudio-animation-item text-item">';
										$output .= '<a href="'.esc_url( $item['link']['url'] ).'"'. $target . $nofollow.'>';
											$output .= $item['text'];	
										$output .= '</a>';
										$output .= '</div>';
									} elseif($item['text'] != '') {
										$output .= '<div class="ndxstudio-animation-item text-item">';
											$output .= $item['text'];
										$output .= '</div>';
									}
								$output .= '</div>';
							}
							else
							{
								$output .= '<div class="ndxstudio-animation-item icon-item">';
									ob_start();
									\Elementor\Icons_Manager::render_icon( $item['icon'], [ 'aria-hidden' => 'true' ] );
									$output .= ob_get_clean();
								$output.='</div>';
							}
						}
					$output .= '</div>';

                $output .= '</div>';
			$output .= '</div>';

		else:
			$output .= '<div class="ndxstudio-animation-container no-records">';
				$output .= esc_html__('No records found!', 'ndxstudio-elementor-addon');
			$output .= '</div>';
		endif;

		return $output;

	}

}

if( !function_exists( 'ndxstudio_widget_base_animation' ) ) {
    function ndxstudio_widget_base_animation() {
        return Ndxstudio_Widget_Base_Animation::instance();
    }
}