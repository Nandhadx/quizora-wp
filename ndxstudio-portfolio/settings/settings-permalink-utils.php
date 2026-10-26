<?php

function ndxstudio_settings_permalink_content() {

	$listing_singular_label = apply_filters( 'listing_label', 'singular' );

	$output = '';

	$output .= '<form name="formOptionSettings" class="formOptionSettings" method="post">';

		$output .= '<div class="ndxstudio-settings-options-holder">';
			$output .= '<div class="ndxstudio-column ndxstudio-one-fifth first">';
				$output .= '<label>'.sprintf( esc_html__( '%1$s Slug','ndxstudio-portfolio'), $listing_singular_label ).'</label>';
			$output .= '</div>';
			$output .= '<div class="ndxstudio-column ndxstudio-four-fifth">';
	            $listing_slug = ndxstudio_option('permalink','listing-slug');
	            $output .= '<input id="listing-slug" name="ndxstudio[permalink][listing-slug]" type="text" value="'.esc_attr( $listing_slug ).'" />';
	            $output .= '<div class="ndxstudio-note">'.esc_html__('Do not use characters not allowed in links. Use, eg. listing After change go to Settings > Permalinks and click Save changes.','ndxstudio-portfolio').'</div>';
			$output .= '</div>';
		$output .= '</div>';

		$output .= '<div class="ndxstudio-settings-options-holder">';
			$output .= '<div class="ndxstudio-column ndxstudio-one-fifth first">';
				$output .= '<label>'.sprintf( esc_html__( '%1$s Category Slug','ndxstudio-portfolio'), $listing_singular_label ).'</label>';
			$output .= '</div>';
			$output .= '<div class="ndxstudio-column ndxstudio-four-fifth">';
	            $ndxstudio_listings_category_slug = ndxstudio_option('permalink','listing-category-slug');
	            $output .= '<input id="listing-category-slug" name="ndxstudio[permalink][listing-category-slug]" type="text" value="'.esc_attr( $ndxstudio_listings_category_slug ).'" />';
	            $output .= '<div class="ndxstudio-note">'.esc_html__('Do not use characters not allowed in links. Use, eg. listing-category After change go to Settings > Permalinks and click Save changes.','ndxstudio-portfolio').'</div>';
			$output .= '</div>';
		$output .= '</div>';

		$output .= '<div class="ndxstudio-settings-options-holder">';
			$output .= '<div class="ndxstudio-column ndxstudio-one-fifth first">';
				$output .= '<label>'.sprintf( esc_html__( '%1$s Amenity Slug','ndxstudio-portfolio'), $listing_singular_label ).'</label>';
			$output .= '</div>';
			$output .= '<div class="ndxstudio-column ndxstudio-four-fifth">';
	            $ndxstudio_listings_amenity_slug = ndxstudio_option('permalink','listing-amenity-slug');
	            $output .= '<input id="listing-amenity-slug" name="ndxstudio[permalink][listing-amenity-slug]" type="text" value="'.esc_attr( $ndxstudio_listings_amenity_slug ).'" />';
	            $output .= '<div class="ndxstudio-note">'.esc_html__('Do not use characters not allowed in links. Use, eg. listing-amenity After change go to Settings > Permalinks and click Save changes.','ndxstudio-portfolio').'</div>';
			$output .= '</div>';
		$output .= '</div>';


		$output .= '<div class="ndxstudio-note">'.esc_html__('Do not use characters not allowed in links. Use, eg. courses After change go to Settings > Permalinks and click Save changes.','ndxstudio-portfolio').'</div>';

		$output .= '<div class="ndxstudio-option-settings-response-holder"></div>';

		$output .= '<a href="#" class="custom-button-style ndxstudio-save-options-settings" data-settings="permalink">'.esc_html__('Save Settings','ndxstudio-portfolio').'</a>';

	$output .= '</form>';

	return $output;

}

echo ndxstudio_settings_permalink_content();

?>