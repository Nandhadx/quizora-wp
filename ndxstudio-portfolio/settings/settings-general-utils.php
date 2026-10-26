<?php

function ndxstudio_settings_general_content() {

	$output = '';

	$listing_singular_label  = apply_filters( 'listing_label', 'singular' );

	$output .= '<form name="formOptionSettings" class="formOptionSettings" method="post">';

		$output .= '<div class="ndxstudio-settings-options-holder">';
			$output .= '<div class="ndxstudio-column ndxstudio-one-fifth first">';
				$output .= '<label>'.sprintf(esc_html__('%1$s Single Page Template','ndxstudio-portfolio'), $listing_singular_label).'</label>';
			$output .= '</div>';
			$output .= '<div class="ndxstudio-column ndxstudio-four-fifth">';

				$single_page_template = ndxstudio_option('general','single-page-template');
				$tpl_args = array (
					'post_type'        => 'page',
					'meta_key'         => '_wp_page_template',
					'meta_value'       => 'tpl-single-listing.php',
					'suppress_filters' => 0
				);
				$single_tpl_posts = get_posts($tpl_args);

				$output .= '<select name="ndxstudio[general][single-page-template]" class="ndxstudio-chosen-select">';

					$output .= '<option value="custom-template" '.selected('custom-template', $single_page_template, false ).'>'.esc_html__('Custom Template','ndxstudio-portfolio').'</option>';
					$output .= '<option value="default-template" '.selected('default-template', $single_page_template, false ).'>'.esc_html__('Default Template','ndxstudio-portfolio').'</option>';

					if(is_array($single_tpl_posts) && !empty($single_tpl_posts)) {
						foreach($single_tpl_posts as $single_tpl_post) {
							$output .= '<option value="'.esc_attr( $single_tpl_post->ID ).'" '.selected($single_tpl_post->ID, $single_page_template, false ).'>';
								$output .= esc_html( $single_tpl_post->post_title );
							$output .= '</option>';
						}
					}
				$output .= '</select>';

				$output .= '<div class="ndxstudio-note">'.sprintf( esc_html__('If you like to build your %1$s single page by your own choose "Custom Template" else choose one of the predefined templates created using "Portfolio Single Page Template".','ndxstudio-portfolio'), $listing_singular_label ).'</div>';

			$output .= '</div>';
		$output .= '</div>';

		$output .= '<div class="ndxstudio-settings-options-holder">';
			$output .= '<div class="ndxstudio-column ndxstudio-one-fifth first">';
				$output .= '<label>'.esc_html__( 'Restrict Page View Counter Over User IP','ndxstudio-portfolio').'</label>';
			$output .= '</div>';
			$output .= '<div class="ndxstudio-column ndxstudio-four-fifth">';
                $checked = ( 'true' ==  ndxstudio_option('general', 'restrict-counter-overuserip') ) ? ' checked="checked"' : '';
                $switchclass = ( 'true' ==  ndxstudio_option('general', 'restrict-counter-overuserip') ) ? 'checkbox-switch-on' :'checkbox-switch-off';
	            $output .= '<div data-for="restrict-counter-overuserip" class="ndxstudio-checkbox-switch '.esc_attr( $switchclass ).'"></div>';
	            $output .= '<input id="restrict-counter-overuserip" class="hidden" type="checkbox" name="ndxstudio[general][restrict-counter-overuserip]" value="true" '.$checked.' />';
	            $output .= '<div class="ndxstudio-note">'.esc_html__( 'YES! to restrict page view counter over user ip address. Second entry from same ip address will be restricted.','ndxstudio-portfolio').'</div>';
			$output .= '</div>';
		$output .= '</div>';

		$output .= '<div class="ndxstudio-option-settings-response-holder"></div>';

		$output .= '<a href="#" class="custom-button-style ndxstudio-save-options-settings" data-settings="general">'.esc_html__('Save Settings','ndxstudio-portfolio').'</a>';

	$output .= '</form>';

	return $output;

}

echo ndxstudio_settings_general_content();

?>