<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

class Ndxstudio_Widget_Base_Advanced_Toggle_Content {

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
		return 'ndxstudio-advanced-toggle-content';
	}

    public function title() {
		return esc_html__( 'Advanced Toggle Content', 'ndxstudio-elementor-addon' );
	}

    public function icon() {
		return 'ndxstudio-widget-icon';
	}

    public function init_styles() {
		return array (
			$this->name() =>  NDXSTUDIO_ELEMENTOR_ADDON_DIR_URL.'inc/widgets/advanced-toggle-content/assets/css/style.css'
		);
	}

	public function init_inline_styles() {
		return array ();
	}

	public function init_scripts() {
		return array (
			$this->name() =>  NDXSTUDIO_ELEMENTOR_ADDON_DIR_URL.'inc/widgets/advanced-toggle-content/assets/js/script.js'
		);
	}

    public function create_elementor_controls($elementor_object) {

		$elementor_object->start_controls_section( 'ndxstudio_section_content', array(
			'label' => esc_html__( 'Content', 'ndxstudio-elementor-addon'),
		));
		$elementor_object->add_control( 'toggle_connection_id', array(
			'label'   => esc_html__( 'Toggle Connection ID', 'ndxstudio-elementor-addon' ),
			'type'    => \Elementor\Controls_Manager::TEXT,
			'default' => '',
			'description' => esc_html__( 'Enter the same ID in both toggle switch and content widgets to connect them. Leave empty to auto-generate.', 'ndxstudio-elementor-addon' ),
			'placeholder' => esc_html__( 'e.g., my-toggle-1', 'ndxstudio-elementor-addon' ),
		));

        $elementor_object->add_control( 'left_side_template', array(
			'label'   => esc_html__( 'Select Left Side Template', 'ndxstudio-elementor-addon' ),
			'type'    => \Elementor\Controls_Manager::SELECT2,
			'default' => '',
			'options'   => $elementor_object->get_elementor_page_list(),
			'condition' => array()
		));

		$elementor_object->add_control( 'right_side_template', array(
			'label'   => esc_html__( 'Select Right Side Template', 'ndxstudio-elementor-addon' ),
			'type'    => \Elementor\Controls_Manager::SELECT2,
			'default' => '',
			'options'   => $elementor_object->get_elementor_page_list(),
			'condition' => array()
		));

        $elementor_object->end_controls_section();

		// Switcher Content Section
		$this->cc_style->get_style_controls($elementor_object, array (
			'slug' => 'switcher_content_section',
			'title' => esc_html__( 'Switcher Content Style', 'ndxstudio-elementor-addon' ),
			'styles' => array (
				'typography' => array (
					'field_type' => 'typography',
					'selector' => '{{WRAPPER}} .ndxstudio-advanced-toggle-content-container .ndxstudio-advanced-toggle-content-section',
					'condition' => array ()
				),
				'alignment' => array (
					'field_type' => 'alignment',
                    'control_type' => 'responsive',
                    'default' => 'center',
					'selector' => array (
						'{{WRAPPER}} .ndxstudio-advanced-toggle-content-container .ndxstudio-advanced-toggle-content-section' => 'text-align: {{VALUE}}; justify-content: {{VALUE}}; justify-items: {{VALUE}};'
					),
					'condition' => array ()
				),
				'margin' => array (
					'field_type' => 'margin',
					'selector' => array (
                        '{{WRAPPER}} .ndxstudio-advanced-toggle-content-container .ndxstudio-advanced-toggle-content-section' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                    ),
					'condition' => array ()
				),
				'padding' => array (
					'field_type' => 'padding',
					'selector' => array (
						'{{WRAPPER}} .ndxstudio-advanced-toggle-content-container .ndxstudio-advanced-toggle-content-section' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
					),
					'condition' => array ()
				),
				'color' => array (
					'field_type' => 'color',
					'selector' => array (
						'{{WRAPPER}} .ndxstudio-advanced-toggle-content-container .ndxstudio-advanced-toggle-content-section' => 'color: {{VALUE}};'
					),
					'condition' => array ()
				),
				'background' => array (
					'field_type' => 'background',
					'selector' => '{{WRAPPER}} .ndxstudio-advanced-toggle-content-container .ndxstudio-advanced-toggle-content-section',
					'condition' => array ()
				),
				'border' => array (
					'field_type' => 'border',
					'selector' => '{{WRAPPER}} .ndxstudio-advanced-toggle-content-container .ndxstudio-advanced-toggle-content-section',
					'condition' => array ()
				),
				'border_radius' => array (
					'field_type' => 'border_radius',
					'selector' => array (
						'{{WRAPPER}} .ndxstudio-advanced-toggle-content-container .ndxstudio-advanced-toggle-content-section' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
					),
					'condition' => array ()
				),
				'box_shadow' => array (
					'field_type' => 'box_shadow',
					'selector' => '{{WRAPPER}} .ndxstudio-advanced-toggle-content-container .ndxstudio-advanced-toggle-content-section',
					'condition' => array ()
				)
			)
		));

    }

    public function render_html($widget_object, $settings){

		if($widget_object->widget_type != 'elementor') {
			return;
		}
	
		// Get the connection ID to match with toggle switch
		$toggle_id = isset($settings['toggle_connection_id']) && !empty($settings['toggle_connection_id']) 
			? $settings['toggle_connection_id'] 
			: 'toggle_' . $widget_object->get_id();
	
		$output = '';
		$output .= '<div class="ndxstudio-advanced-toggle-content-container" data-toggle-id="' . $toggle_id . '">';
			$output .= '<div class="ndxstudio-advanced-toggle-content-section">';
	
				$output .= '<div class="ndxstudio-advanced-toggle-content-left-section">';
					if( isset($settings['left_side_template']) && !empty($settings['left_side_template']) ) {
						$frontend = Elementor\Frontend::instance();
						$output .= $frontend->get_builder_content( $settings['left_side_template'], true );
					}
				$output .= '</div>';
	
				$output .= '<div class="ndxstudio-advanced-toggle-content-right-section">';
					if( isset($settings['right_side_template']) && !empty($settings['right_side_template']) ) {
						$frontend = Elementor\Frontend::instance();
						$output .= $frontend->get_builder_content( $settings['right_side_template'], true );
					}
				$output .= '</div>';
	
			$output .= '</div>';
	
		$output .= ' </div>';
	
		return $output;
	}

}

if( !function_exists( 'ndxstudio_widget_base_advanced_toggle' ) ) {
    function ndxstudio_widget_base_advanced_toggle() {
        return Ndxstudio_Widget_Base_Advanced_Toggle_Content::instance();
    }
}