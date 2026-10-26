<?php

function ndxstudio_settings_archives_content() {

 	$listing_singular_label = apply_filters( 'listing_label', 'singular' );

	$output = '';

	$output .= '<form name="formOptionSettings" class="formOptionSettings" method="post">';

		$output .= '<div class="ndxstudio-settings-options-holder">';
			$output .= '<div class="ndxstudio-column ndxstudio-one-fifth first">';
				$output .= '<label>'.esc_html__('Types','ndxstudio-portfolio').'</label>';
			$output .= '</div>';
			$output .= '<div class="ndxstudio-column ndxstudio-four-fifth">';

				$archive_page_type = ndxstudio_option('archives','archive-page-type');

				$archive_types = array (
					'type1' => esc_html__('Type 1','ndxstudio-portfolio'),
					'type2' => esc_html__('Type 2','ndxstudio-portfolio'),
					'type3' => esc_html__('Type 3','ndxstudio-portfolio')
				);

				$output .= '<select name="ndxstudio[archives][archive-page-type]" class="ndxstudio-chosen-select">';

					if(is_array($archive_types) && !empty($archive_types)) {
						foreach($archive_types as $key => $archive_type) {
							$output .= '<option value="'.esc_attr( $key ).'" '.selected($key, $archive_page_type, false ).'>';
								$output .= esc_html( $archive_type );
							$output .= '</option>';
						}
					}

				$output .= '</select>';

				$output .= '<div class="ndxstudio-note">'.sprintf( esc_html__('Choose type for your %1$s archive pages.','ndxstudio-portfolio'), strtolower($listing_singular_label) ).'</div>';

			$output .= '</div>';
		$output .= '</div>';

		$output .= '<div class="ndxstudio-settings-options-holder">';
			$output .= '<div class="ndxstudio-column ndxstudio-one-fifth first">';
				$output .= '<label>'.esc_html__('Gallery','ndxstudio-portfolio').'</label>';
			$output .= '</div>';
			$output .= '<div class="ndxstudio-column ndxstudio-four-fifth">';
					$archive_page_gallery = ndxstudio_option('archives','archive-page-gallery');
					$archive_galleries = array (
						'featured_image' => esc_html__('Featured Image','ndxstudio-portfolio'),
					);

				$output .= '<select name="ndxstudio[archives][archive-page-gallery]" class="ndxstudio-chosen-select">';

					if(is_array($archive_galleries) && !empty($archive_galleries)) {
						foreach($archive_galleries as $key => $archive_gallery) {
							$output .= '<option value="'.esc_attr( $key ).'" '.selected($key, $archive_page_gallery, false ).'>';
								$output .= esc_html( $archive_gallery );
							$output .= '</option>';
						}
					}

				$output .= '</select>';

				$output .= '<div class="ndxstudio-note">'.sprintf( esc_html__('Choose gallery type for your %1$s archive pages.','ndxstudio-portfolio'), strtolower($listing_singular_label) ).'</div>';

			$output .= '</div>';
		$output .= '</div>';

		$output .= '<div class="ndxstudio-settings-options-holder">';
			$output .= '<div class="ndxstudio-column ndxstudio-one-fifth first">';
				$output .= '<label>'.esc_html__('Columns','ndxstudio-portfolio').'</label>';
			$output .= '</div>';
			$output .= '<div class="ndxstudio-column ndxstudio-four-fifth">';

				$archive_page_column = ndxstudio_option('archives','archive-page-column');
				$archive_columns     = array (
					1 => esc_html__('I Column','ndxstudio-portfolio'),
					2 => esc_html__('II Columns','ndxstudio-portfolio'),
					3 => esc_html__('III Columns','ndxstudio-portfolio')
				);

				$output .= '<select name="ndxstudio[archives][archive-page-column]" class="ndxstudio-chosen-select">';

					if(is_array($archive_columns) && !empty($archive_columns)) {
						foreach($archive_columns as $key => $archive_column) {
							$output .= '<option value="'.esc_attr( $key ).'" '.selected($key, $archive_page_column, false ).'>';
								$output .= esc_html( $archive_column );
							$output .= '</option>';
						}
					}

				$output .= '</select>';

				$output .= '<div class="ndxstudio-note">'.sprintf( esc_html__('Choose column for your %1$s archive pages.','ndxstudio-portfolio'), strtolower($listing_singular_label) ).'</div>';

			$output .= '</div>';
		$output .= '</div>';

		$output .= '<div class="ndxstudio-settings-options-holder">';
			$output .= '<div class="ndxstudio-column ndxstudio-one-fifth first">';
				$output .= '<label>'.esc_html__( 'Apply Isotope','ndxstudio-portfolio').'</label>';
			$output .= '</div>';
			$output .= '<div class="ndxstudio-column ndxstudio-four-fifth">';
				$checked = ( 'true' ==  ndxstudio_option('archives', 'archive-page-apply-isotope') ) ? ' checked="checked"' : '';
				$switchclass = ( 'true' ==  ndxstudio_option('archives', 'archive-page-apply-isotope') ) ? 'checkbox-switch-on' :'checkbox-switch-off';
				$output .= '<div data-for="archive-page-apply-isotope" class="ndxstudio-checkbox-switch '.esc_attr( $switchclass ).'"></div>';
				$output .= '<input id="archive-page-apply-isotope" class="hidden" type="checkbox" name="ndxstudio[archives][archive-page-apply-isotope]" value="true" '.esc_attr( $checked ).' />';
				$output .= '<div class="ndxstudio-note">'.sprintf( esc_html__('If you like to apply isotope for your %1$s archive pages, check this options.','ndxstudio-portfolio'), strtolower($listing_singular_label) ).'</div>';
			$output .= '</div>';
		$output .= '</div>';

		$output .= '<div class="ndxstudio-settings-options-holder">';
			$output .= '<div class="ndxstudio-column ndxstudio-one-fifth first">';
				$output .= '<label>'.esc_html__( 'Excerpt Length','ndxstudio-portfolio').'</label>';
			$output .= '</div>';
			$output .= '<div class="ndxstudio-column ndxstudio-four-fifth">';
				$archive_page_excerpt_length = ndxstudio_option('archives','archive-page-excerpt-length');
				$output .= '<input id="archive-page-excerpt-length" name="ndxstudio[archives][archive-page-excerpt-length]" type="number" value="'.esc_attr( $archive_page_excerpt_length ).'" min="1" max="2000" step="1"  />';
				$output .= '<div class="ndxstudio-note">'.sprintf( esc_html__('Provide excerpt length for your %1$s archive pages.','ndxstudio-portfolio'), strtolower($listing_singular_label) ).'</div>';
			$output .= '</div>';
		$output .= '</div>';

		$output .= '<div class="ndxstudio-settings-options-holder">';
			$output .= '<div class="ndxstudio-column ndxstudio-one-fifth first">';
				$output .= '<label>'.esc_html__('Features Image or Icon','ndxstudio-portfolio').'</label>';
			$output .= '</div>';
			$output .= '<div class="ndxstudio-column ndxstudio-four-fifth">';
				$archive_page_features_image_or_icon = ndxstudio_option('archives','archive-page-features-image-or-icon');
				$archive_features_image_or_icons = array (
					''      => esc_html__('None','ndxstudio-portfolio'),
					'image' => esc_html__('Image','ndxstudio-portfolio'),
					'icon'  => esc_html__('Icon','ndxstudio-portfolio')
				);

				$output .= '<select name="ndxstudio[archives][archive-page-features-image-or-icon]" class="ndxstudio-chosen-select">';

					if(is_array($archive_features_image_or_icons) && !empty($archive_features_image_or_icons)) {
						foreach($archive_features_image_or_icons as $key => $archive_features_image_or_icon) {
							$output .= '<option value="'.esc_attr( $key ).'" '.selected($key, $archive_page_features_image_or_icon, false ).'>';
								$output .= esc_html( $archive_features_image_or_icon );
							$output .= '</option>';
						}
					}

				$output .= '</select>';

				$output .= '<div class="ndxstudio-note">'.sprintf( esc_html__('Choose features image or icon to use for your %1$s archive pages.','ndxstudio-portfolio'), strtolower($listing_singular_label) ).'</div>';

			$output .= '</div>';
		$output .= '</div>';

		$output .= '<div class="ndxstudio-settings-options-holder">';
			$output .= '<div class="ndxstudio-column ndxstudio-one-fifth first">';
				$output .= '<label>'.esc_html__( 'Features Include','ndxstudio-portfolio').'</label>';
			$output .= '</div>';
			$output .= '<div class="ndxstudio-column ndxstudio-four-fifth">';
				$archive_page_features_include = ndxstudio_option('archives','archive-page-features-include');
				$output .= '<input id="archive-page-features-include" name="ndxstudio[archives][archive-page-features-include]" type="text" value="'.esc_attr( $archive_page_features_include ).'" />';
				$output .= '<div class="ndxstudio-note">'.esc_html__('Give features id separated by comma. Only 4 maximum number of features allowed.','ndxstudio-portfolio').'</div>';
			$output .= '</div>';
		$output .= '</div>';

		$output .= '<div class="ndxstudio-settings-options-holder">';
			$output .= '<div class="ndxstudio-column ndxstudio-one-fifth first">';
				$output .= '<label>'.esc_html__('No. Of Categories to Display','ndxstudio-portfolio').'</label>';
			$output .= '</div>';
			$output .= '<div class="ndxstudio-column ndxstudio-four-fifth">';

				$archive_page_noofcat = ndxstudio_option('archives','archive-page-noofcat-to-display');
				$archive_noofcats = array (
					1  => 1,
					2  => 2,
					3  => 3,
					4  => 4
				);

				$output .= '<select name="ndxstudio[archives][archive-page-noofcat-to-display]" class="ndxstudio-chosen-select">';

					if(is_array($archive_noofcats) && !empty($archive_noofcats)) {
						foreach($archive_noofcats as $key => $archive_noofcat) {
							$output .= '<option value="'.esc_attr( $key ).'" '.selected($key, $archive_page_noofcat, false ).'>';
								$output .= esc_html( $archive_noofcat );
							$output .= '</option>';
						}
					}

				$output .= '</select>';

				$output .= '<div class="ndxstudio-note">'.esc_html__( 'Number of categories you like to display on your items.','ndxstudio-portfolio').'</div>';

			$output .= '</div>';
		$output .= '</div>';



		$output .= '<div class="ndxstudio-note">'.esc_html__('This setting is applicable for all archive pages.','ndxstudio-portfolio').'</div>';

		$output .= '<div class="ndxstudio-option-settings-response-holder"></div>';

		$output .= '<a href="#" class="custom-button-style ndxstudio-save-options-settings" data-settings="archives">'.esc_html__('Save Settings','ndxstudio-portfolio').'</a>';

	$output .= '</form>';

	return $output;

}

echo ndxstudio_settings_archives_content();

?>