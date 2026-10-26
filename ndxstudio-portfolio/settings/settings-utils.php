<?php

// Save General Options
add_action( 'wp_ajax_ndxstudio_save_options_settings', 'ndxstudio_save_options_settings' );
add_action( 'wp_ajax_nopriv_ndxstudio_save_options_settings', 'ndxstudio_save_options_settings' );
function ndxstudio_save_options_settings() {

	$settings = ndxstudio_sanitize_fields($_REQUEST['settings']);
	$ndxstudio_settings = get_option('ndxstudio-settings');

	$ndxstudio_settings[$settings] = ndxstudio_sanitize_fields($_REQUEST['ndxstudio'][$settings]);
	$ndxstudio_settings['plugin-status'] = 'activated';

	if (get_option('ndxstudio-settings') != $ndxstudio_settings) {
		if (update_option('ndxstudio-settings', $ndxstudio_settings)) {
			echo esc_html__('Options have been updated successfully!','ndxstudio-portfolio');
		}
	} else {
		echo esc_html__('No changes done!','ndxstudio-portfolio');
	}

	die();
}

// Listing Label
if(!function_exists('ndxstudio_get_listing_label')) {
	function ndxstudio_get_listing_label($label_type) {

	    if($label_type == 'singular') {
	    	$label = ndxstudio_option('label', 'listing-singular-label');
	    }

	    if($label_type == 'plural') {
	    	$label = ndxstudio_option('label', 'listing-plural-label');
	    }


	    return $label;

	}
	add_filter( 'listing_label', 'ndxstudio_get_listing_label', 10, 1 );
}

// Amenity Label
if(!function_exists('ndxstudio_get_amenity_label')) {
	function ndxstudio_get_amenity_label($label_type) {

	    if($label_type == 'singular') {
	    	$label = ndxstudio_option('label','amenity-singular-label');
	    }

	    if($label_type == 'plural') {
	    	$label = ndxstudio_option('label','amenity-plural-label');
	    }

	    return $label;

	}
	add_filter( 'amenity_label', 'ndxstudio_get_amenity_label', 10, 1 );
}


?>