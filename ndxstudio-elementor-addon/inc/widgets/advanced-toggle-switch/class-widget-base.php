<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

class Ndxstudio_Widget_Base_Advanced_Toggle_Switch {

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
		return 'ndxstudio-advanced-toggle-switch';
	}

    public function title() {
		return esc_html__( 'Advanced Toggle Switch', 'ndxstudio-elementor-addon' );
	}

    public function icon() {
		return 'ndxstudio-widget-icon';
	}

    public function init_styles() {
		return array (
			$this->name() =>  NDXSTUDIO_ELEMENTOR_ADDON_DIR_URL.'inc/widgets/advanced-toggle-switch/assets/css/style.css'
		);
	}

	public function init_inline_styles() {
		return array ();
	}

	public function init_scripts() {
		return array (
			$this->name() =>  NDXSTUDIO_ELEMENTOR_ADDON_DIR_URL.'inc/widgets/advanced-toggle-switch/assets/js/script.js'
		);
	}

    public function create_elementor_controls($elementor_object) {

		$elementor_object->start_controls_section( 'ndxstudio_section_content', array(
			'label' => esc_html__( 'Content', 'ndxstudio-elementor-addon'),
		));
		// Add the connection ID control at the top
		$elementor_object->add_control( 'toggle_connection_id', array(
			'label'   => esc_html__( 'Toggle Connection ID', 'ndxstudio-elementor-addon' ),
			'type'    => \Elementor\Controls_Manager::TEXT,
			'default' => '',
			'description' => esc_html__( 'Enter the same ID in both toggle switch and content widgets to connect them. Leave empty to auto-generate.', 'ndxstudio-elementor-addon' ),
			'placeholder' => esc_html__( 'e.g., my-toggle-1', 'ndxstudio-elementor-addon' ),
		));
        $elementor_object->add_control('left_side_title',array(
            'label' => esc_html__( 'Left Side Title', 'ndxstudio-elementor-addon' ),
			'type' => \Elementor\Controls_Manager::TEXT,
			'label_block' => true,
			'default' => esc_html__( 'Left Title 1', 'ndxstudio-elementor-addon' ),
			'placeholder' => esc_html__( 'Enter Your Left Side Title Here', 'ndxstudio-elementor-addon' ),
			'condition' => array()
		) );

		$elementor_object->add_control('right_side_title',array(
            'label' => esc_html__( 'Right Side Title', 'ndxstudio-elementor-addon' ),
			'type' => \Elementor\Controls_Manager::TEXT,
			'label_block' => true,
			'default' => esc_html__( 'Right Title 1', 'ndxstudio-elementor-addon' ),
			'placeholder' => esc_html__( 'Enter Your Right Side Title Here', 'ndxstudio-elementor-addon' ),
			'condition' => array()
		) );

		$elementor_object->add_control(
			'toggle_title_tag',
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
        $elementor_object->end_controls_section();

		$this->cc_style->get_style_controls($elementor_object, array (
			'slug' => 'switcher_section',
			'title' => esc_html__( 'Switcher Style', 'ndxstudio-elementor-addon' ),
			'styles' => array (
				'typography' => array (
					'field_type' => 'typography',
					'selector' => '{{WRAPPER}} .ndxstudio-advanced-toggle-switch-container .ndxstudio-advanced-toggle-switch-title',
					'condition' => array ()
				),
				'alignment' => array (
					'field_type' => 'alignment',
                    'control_type' => 'responsive',
                    'default' => 'center',
					'selector' => array (
						'{{WRAPPER}} .ndxstudio-advanced-toggle-switch-container .ndxstudio-advanced-toggle-switch-switcher-container' => 'text-align: {{VALUE}}; justify-content: {{VALUE}}; justify-items: {{VALUE}};'
					),
					'condition' => array ()
				),
				'color' => array (
					'field_type' => 'color',
					'selector' => array (
						'{{WRAPPER}} .ndxstudio-advanced-toggle-switch-container .ndxstudio-advanced-toggle-switch-title' => 'color: {{VALUE}};'
					),
					'condition' => array ()
				),
				'background' => array (
					'field_type' => 'background',
					'selector' => '{{WRAPPER}} .ndxstudio-advanced-toggle-switch-container .ndxstudio-advanced-toggle-switch-switcher-container input.ndxstudio-advanced-checkbox-toggle',
					'condition' => array ()
				),
				'border' => array (
					'field_type' => 'border',
					'selector' => '{{WRAPPER}} .ndxstudio-advanced-toggle-switch-container .ndxstudio-advanced-toggle-switch-switcher-container input.ndxstudio-advanced-checkbox-toggle',
					'condition' => array ()
				),
				'border_radius' => array (
					'field_type' => 'border_radius',
					'selector' => array (
						'{{WRAPPER}} .ndxstudio-advanced-toggle-switch-container .ndxstudio-advanced-toggle-switch-switcher-container input.ndxstudio-advanced-checkbox-toggle' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
						'{{WRAPPER}} .ndxstudio-advanced-toggle-switch-container .ndxstudio-advanced-toggle-switch-switcher-container input.ndxstudio-advanced-checkbox-toggle:after' => 'border-radius: calc({{TOP}}{{UNIT}} - 5px) calc({{RIGHT}}{{UNIT}} - 5px) calc({{BOTTOM}}{{UNIT}} - 5px) calc({{LEFT}}{{UNIT}} - 5px);',
					),
					'condition' => array ()
				),
				'box_shadow' => array (
					'field_type' => 'box_shadow',
					'selector' => '{{WRAPPER}} .ndxstudio-advanced-toggle-switch-container .ndxstudio-advanced-toggle-switch-switcher-container input.ndxstudio-advanced-checkbox-toggle',
					'condition' => array ()
				)
			)
		));
    }

	public function render_html($widget_object, $settings){

		if($widget_object->widget_type != 'elementor') {
			return;
		}
		
		$toggle_id = isset($settings['toggle_connection_id']) && !empty($settings['toggle_connection_id']) 
			? $settings['toggle_connection_id'] 
			: 'toggle_' . $widget_object->get_id();
		$tag = !empty($settings['toggle_title_tag']) ? $settings['toggle_title_tag'] : 'h5';
		
		$output = '';
		$output .= '<div class="ndxstudio-advanced-toggle-switch-container" data-toggle-id="' . $toggle_id . '">';
			$output .= '<div class="ndxstudio-advanced-toggle-switch-switcher-container">';
	
				$output .= '<div class="ndxstudio-advanced-toggle-switch-left-section-title">';
				if( isset($settings['left_side_title']) && !empty($settings['left_side_title'])) {
					$output .= '<' . esc_attr($tag) . ' class="ndxstudio-advanced-toggle-switch-title">';
						$output .= $settings['left_side_title'];
					$output .= '</' . esc_attr($tag) . '>';
				}
				$output .= '</div>';
				
				$output .= '<input type="checkbox" class="ndxstudio-advanced-checkbox-toggle" value="1" data-toggle-id="' . $toggle_id . '">';
	
				$output .= '<div class="ndxstudio-advanced-toggle-switch-right-section-title">';
				if( isset($settings['right_side_title']) && !empty($settings['right_side_title'])) {
					$output .= '<' . esc_attr($tag) . ' class="ndxstudio-advanced-toggle-switch-title">';
						$output .= $settings['right_side_title'];
					$output .= '</' . esc_attr($tag) . '>';
				}
				$output .= '</div>';
			$output .= '</div>';
		$output .= ' </div>';
	
		return $output;
	}

}

if( !function_exists( 'ndxstudio_widget_base_advanced_toggle_switch' ) ) {
    function ndxstudio_widget_base_advanced_toggle_switch() {
        return Ndxstudio_Widget_Base_Advanced_Toggle_Switch::instance();
    }
}