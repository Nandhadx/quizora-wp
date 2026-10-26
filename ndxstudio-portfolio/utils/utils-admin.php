<?php

if( !function_exists( 'ndxstudio_adminpanel_image_preview' ) ){
	function ndxstudio_adminpanel_image_preview($src) {

		$default = NDXSTUDIO_PLUGIN_URL.'assets/images/backend/no-image.jpg';
		$src = !empty($src) ? $src : $default;

		$output = '';

		$output .= '<div class="ndxstudio-image-preview-holder">';
			$output .= '<a href="#" class="ndxstudio-image-preview" onclick="return false;">';
				$output .= '<img src="'.NDXSTUDIO_PLUGIN_URL.'assets/images/backend/image-preview.png" alt="'.esc_attr__('Image Preview','ndxstudio-portfolio').'" title="'.esc_attr__('Image Preview','ndxstudio-portfolio').'" />';
				$output .= '<div class="ndxstudio-image-preview-tooltip">';
					$output .= '<img src="'.esc_url( $src ).'" data-default="'.esc_url( $default ).'"  alt="'.esc_attr__('Image Preview Tooltip','ndxstudio-portfolio').'" title="'.esc_attr__('Image Preview Tooltip','ndxstudio-portfolio').'" />';
				$output .= '</div>';
			$output .= '</a>';
		$output .= '</div>';

		return $output;

	}
}

if( !function_exists( 'ndxstudio_adminpanel_image_holder' ) ){
	function ndxstudio_adminpanel_image_holder($src) {

		$default = NDXSTUDIO_PLUGIN_URL.'assets/images/backend/no-image.jpg';
		$src = !empty($src) ? $src : $default;

		$output = '';

		$output .= '<div class="ndxstudio-image-holder">
			<img src="'.esc_url( $src ).'" data-default="'.esc_url( $default ).'"  alt="'.esc_attr__('Image Preview','ndxstudio-portfolio').'" title="'.esc_attr__('Image Preview','ndxstudio-portfolio').'" />
		</div>';

		return $output;

	}
}
?>