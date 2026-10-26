<?php

function ndxstudio_settings_label_content() {

	$output = '';

	$listing_singular_label = apply_filters( 'listing_label', 'singular' );
	$listing_plural_label = apply_filters( 'listing_label', 'plural' );

	$amenity_singular_label = apply_filters( 'amenity_label', 'singular' );
	$amenity_plural_label = apply_filters( 'amenity_label', 'plural' );

	$output .= '<form name="formOptionSettings" class="formOptionSettings" method="post">';

		$output .= '<div class="ndxstudio-settings-options-holder">';
			$output .= '<div class="ndxstudio-column ndxstudio-one-fifth first">';
				$output .= '<label>'.sprintf( esc_html__( '%1$s Singular Label','ndxstudio-portfolio'), $listing_singular_label ).'</label>';
			$output .= '</div>';
			$output .= '<div class="ndxstudio-column ndxstudio-four-fifth">';
	            $output .= '<input id="listing-singular-label" name="ndxstudio[label][listing-singular-label]" type="text" value="'.esc_attr( $listing_singular_label ).'" />';
	            $output .= '<div class="ndxstudio-note">'.esc_html__('You can replace the "Listing" label as per your requirement.','ndxstudio-portfolio').'</div>';
			$output .= '</div>';
		$output .= '</div>';

		$output .= '<div class="ndxstudio-settings-options-holder">';
			$output .= '<div class="ndxstudio-column ndxstudio-one-fifth first">';
				$output .= '<label>'.sprintf( esc_html__( '%1$s Plural Label','ndxstudio-portfolio'), $listing_plural_label ).'</label>';
			$output .= '</div>';
			$output .= '<div class="ndxstudio-column ndxstudio-four-fifth">';
	            $output .= '<input id="listing-plural-label" name="ndxstudio[label][listing-plural-label]" type="text" value="'.esc_attr( $listing_plural_label ).'" />';
	            $output .= '<div class="ndxstudio-note">'.esc_html__('You can replace the "Listings" label as per your requirement.','ndxstudio-portfolio').'</div>';
			$output .= '</div>';
		$output .= '</div>';

		$output .= '<div class="ndxstudio-settings-options-holder">';
			$output .= '<div class="ndxstudio-column ndxstudio-one-fifth first">';
				$output .= '<label>'.sprintf( esc_html__( '%1$s Singular Label','ndxstudio-portfolio'), $amenity_singular_label ).'</label>';
			$output .= '</div>';
			$output .= '<div class="ndxstudio-column ndxstudio-four-fifth">';
	            $output .= '<input id="amenity-singular-label" name="ndxstudio[label][amenity-singular-label]" type="text" value="'.esc_attr( $amenity_singular_label ).'" />';
	            $output .= '<div class="ndxstudio-note">'.esc_html__('You can replace the "Amenity" label as per your requirement.','ndxstudio-portfolio').'</div>';
			$output .= '</div>';
		$output .= '</div>';

		$output .= '<div class="ndxstudio-settings-options-holder">';
			$output .= '<div class="ndxstudio-column ndxstudio-one-fifth first">';
				$output .= '<label>'.sprintf( esc_html__( '%1$s Plural Label','ndxstudio-portfolio'), $amenity_plural_label ).'</label>';
			$output .= '</div>';
			$output .= '<div class="ndxstudio-column ndxstudio-four-fifth">';
	            $output .= '<input id="amenity-plural-label" name="ndxstudio[label][amenity-plural-label]" type="text" value="'.esc_attr( $amenity_plural_label ).'" />';
	            $output .= '<div class="ndxstudio-note">'.esc_html__('You can replace the "Amenities" label as per your requirement.','ndxstudio-portfolio').'</div>';
			$output .= '</div>';
		$output .= '</div>';

		$output .= '<div class="ndxstudio-option-settings-response-holder"></div>';

		$output .= '<a href="#" class="custom-button-style ndxstudio-save-options-settings" data-settings="label">'.esc_html__('Save Settings','ndxstudio-portfolio').'</a>';

	$output .= '</form>';

	return $output;

}

echo ndxstudio_settings_label_content();

?>