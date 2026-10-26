<?php

class Ndxstudio_Common_Controls_Rating {

    function __construct() {
    }

    public function init_styles() {
		return array ();
	}

	public function init_scripts() {
		return array ();
	}

	public function get_controls($elementor_object, $condition) {

		$elementor_object->add_control( 'rating', array(
			'label'          => esc_html__( 'Rating', 'ndxstudio-elementor-addon' ),
			'type'           => \Elementor\Controls_Manager::SELECT,
			'default'        => '',
			'options'        => array(
				'' => esc_html__( 'None', 'ndxstudio-elementor-addon' ),
				1 => esc_html__( '1', 'ndxstudio-elementor-addon' ),
				2 => esc_html__( '2', 'ndxstudio-elementor-addon' ),
				3 => esc_html__( '3', 'ndxstudio-elementor-addon' ),
				4 => esc_html__( '4', 'ndxstudio-elementor-addon' ),
				5 => esc_html__( '5', 'ndxstudio-elementor-addon' )
			),
			'condition' => $condition
		) );

	}

    public function render_html($rating) {

		$output = '';

		if (isset($rating) && !empty($rating)) {
			$output .= '<div class="ndxstudio-rating-container">';
				$output .= '<div class="ndxstudio-rating" data-rating="' . esc_attr($rating) . '">';
					$output .= '<span class="ndxstudioicon-stars"></span>';
				$output .= '</div>';
			$output .= '</div>';
		}

		return $output;

    }

}