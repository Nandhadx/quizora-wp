<?php

if ( ! function_exists( 'ndxstudio_elemento_get_elementor_instance' ) ) {
	function ndxstudio_elemento_get_elementor_instance() {
		return \Elementor\Plugin::instance();
	}
}

if ( ! function_exists( 'ndxstudio_elementor_get_elementor_widgets_manager' ) ) {
	function ndxstudio_elementor_get_elementor_widgets_manager() {
		return ndxstudio_elemento_get_elementor_instance()->widgets_manager;
	}
}

if ( ! function_exists( 'ndxstudio_elementor_format_repeater_values' ) ) {
	function ndxstudio_elementor_format_repeater_values($content_position_elements) {

		$content_positions = array ();

		if(is_array($content_position_elements) && !empty($content_position_elements)) {
			$content_position_keys = array_keys($content_position_elements);
			foreach($content_position_keys as $item_element) {
				array_push($content_positions, array(
					'element_value' => $item_element
				));
			}
		}

		return $content_positions;

	}
}

if ( ! function_exists( 'ndxstudio_elementor_global_colors' ) ) {
	function ndxstudio_elementor_global_colors( $type, $value ) {

		$kit = \Elementor\Plugin::$instance->kits_manager->get_active_kit_for_frontend();
		$kit_settings = $kit->get_settings_for_display( $type );

		if($type == 'system_colors') {
			return $kit_settings[$value]['color'];
        } else if($type == 'custom_colors') {
			return isset($kit_settings[$value]['color']) ? $kit_settings[$value]['color'] : '';
		} else if($type == 'system_typography') {
			return $kit_settings[$value];
		}

	}
}