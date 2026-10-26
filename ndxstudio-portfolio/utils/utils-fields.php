<?php

// Dashboard Features Field
function ndxstudio_listing_features_field($item_id) {

	$output = '';

    $output .= '<div class="ndxstudio-features-box-container">';

    	$output .= '<div class="ndxstudio-features-box-item-holder">';

			$ndxstudio_features_title = $ndxstudio_features_image = '';
			if($item_id > 0) {
				$ndxstudio_features_title = get_post_meta($item_id, 'ndxstudio_features_title', true);
				$ndxstudio_features_image = get_post_meta($item_id, 'ndxstudio_features_image', true);
			}

			$j = 0;
			if(is_array($ndxstudio_features_title) && !empty($ndxstudio_features_title)) {
				foreach($ndxstudio_features_title as $ndxstudio_feature_title) {
					$image_url = wp_get_attachment_image_src($ndxstudio_features_image[$j], 'full');
					$image_url = isset($image_url[0]) ? $image_url[0] : '';

					$output .= '<div class="ndxstudio-features-box-item">
									<div class="ndxstudio-column ndxstudio-one-half first">
										<input name="ndxstudio_tab_id" class="ndxstudio_tab_id" type="text" value="'.esc_attr($j).'" readonly />
									</div>
									<div class="ndxstudio-column ndxstudio-one-half">
										<input name="ndxstudio_features_title[]" type="text" value="'.esc_attr($ndxstudio_feature_title).'" placeholder="'.esc_attr__('Title','ndxstudio-portfolio').'" />
									</div>
									<div class="ndxstudio-column ndxstudio-one-column first ndxstudio-upload-media-items-container">
										<input name="ndxstudio_features_image_url" type="text" value="'.esc_url($image_url).'" placeholder="'.esc_attr__('Image','ndxstudio-portfolio').'" class="uploadfieldurl" readonly />
										<input name="ndxstudio_features_image[]" type="hidden" value="'.esc_attr($ndxstudio_features_image[$j]).'" placeholder="'.esc_attr__('Image','ndxstudio-portfolio').'" class="uploadfieldid" readonly />
						                <input type="button" value="'.esc_attr__('Upload','ndxstudio-portfolio').'" class="ndxstudio-upload-media-item-button show-preview" />
						                <input type="button" value="'.esc_attr__('Remove','ndxstudio-portfolio').'" class="ndxstudio-upload-media-item-reset" />
						                '.ndxstudio_adminpanel_image_preview($image_url).'
									</div>
									<div class="ndxstudio-features-box-options">
										<span class="ndxstudio-remove-features"><span class="fas fa-times"></span></span>
					                    <span class="ndxstudio-sort-features"><span class="fas fa-arrows-alt"></span></span>
									</div>
								</div>';
					$j++;
				}
			}

		$output .= '</div>';

		$output .= '<a href="#" class="ndxstudio-add-features-box custom-button-style">'.esc_html__('Add Feature','ndxstudio-portfolio').'</a>';

		$output .= '<div class="ndxstudio-features-box-item-toclone hidden">
						<div class="ndxstudio-column ndxstudio-one-half first">
							<input name="ndxstudio_tab_id" id="ndxstudio_tab_id" type="text" value="" readonly/>
						</div>
						<div class="ndxstudio-column ndxstudio-one-half">
							<input id="ndxstudio_features_title" type="text" placeholder="'.esc_attr__('Title','ndxstudio-portfolio').'" />
						</div>
						<div class="ndxstudio-column ndxstudio-one-column first ndxstudio-upload-media-items-container">
							<input name="ndxstudio_features_image_url" type="text" placeholder="'.esc_attr__('Image','ndxstudio-portfolio').'" class="uploadfieldurl" readonly />
							<input id="ndxstudio_features_image" type="hidden" placeholder="'.esc_attr__('Image','ndxstudio-portfolio').'" class="uploadfieldid" readonly />
			                <input type="button" value="'.esc_attr__('Upload','ndxstudio-portfolio').'" class="ndxstudio-upload-media-item-button show-preview" />
			                <input type="button" value="'.esc_attr__('Remove','ndxstudio-portfolio').'" class="ndxstudio-upload-media-item-reset" />
			                '.ndxstudio_adminpanel_image_preview('').'
						</div>
						<div class="ndxstudio-features-box-options">
							<span class="ndxstudio-remove-features"><span class="fas fa-times"></span></span>
		                    <span class="ndxstudio-sort-features"><span class="fas fa-arrows-alt"></span></span>
						</div>
					</div>';

    $output .= '</div>';

    return $output;

}

// Dashboard Social Details Field
function ndxstudio_social_details_field($item_id, $item_type) {

	$output = '';

	$sociables = array('fa-dribbble' => 'Dribble', 'fa-flickr' => 'Flickr', 'fa-github' => 'GitHub', 'fa-pinterest' => 'Pinterest', 'fa-stack-overflow' => 'Stack Overflow', 'ndxstudio-icon-ext-x-icon' => 'Twitter', 'fa-youtube' => 'YouTube', 'fa-android' => 'Android', 'fa-dropbox' => 'Dropbox', 'ndxstudioicon-instagram' => 'Instagram', 'ndxstudioicon-facebook' => 'Facebook', 'fa-google-plus' => 'Google Plus', 'ndxstudioicon-linkedin' => 'LinkedIn', 'fa-tumblr' => 'Tumblr', 'fa-vimeo-square' => 'Vimeo');

	$output .= '<div class="ndxstudio-social-item-details-container">';

			if($item_type == 'user') {
				$ndxstudio_social_items = get_the_author_meta('ndxstudio_user_social_items', $item_id);
				$ndxstudio_social_items = (isset($ndxstudio_social_items) && is_array($ndxstudio_social_items)) ? $ndxstudio_social_items : array ();
			} else {
				$ndxstudio_social_items = get_post_meta($item_id, 'ndxstudio_social_items', true);
				$ndxstudio_social_items = (isset($ndxstudio_social_items) && is_array($ndxstudio_social_items)) ? $ndxstudio_social_items : array ();
			}

			if($item_type == 'user') {
				$ndxstudio_social_items_value = get_the_author_meta('ndxstudio_user_social_items_value', $item_id);
				$ndxstudio_social_items_value = (isset($ndxstudio_social_items_value) && is_array($ndxstudio_social_items_value)) ? $ndxstudio_social_items_value : array ();
			} else {
				$ndxstudio_social_items_value = get_post_meta($item_id, 'ndxstudio_social_items_value', true);
				$ndxstudio_social_items_value = (isset($ndxstudio_social_items_value) && is_array($ndxstudio_social_items_value)) ? $ndxstudio_social_items_value : array ();
			}

			$i = 0;
			foreach($ndxstudio_social_items as $ndxstudio_social_item) {

			    $output .=  '<div class="ndxstudio-social-item-section">';

					$output .=  '<select class="ndxstudio-social-item-list ndxstudio-social-chosen-select" name="ndxstudio_social_items[]">';
						foreach ( $sociables as $sociable_key => $sociable_value ) :
							$s = ($sociable_key == $ndxstudio_social_item) ? 'selected="selected"' : '';
							$v = ucwords ( $sociable_value );
							$output .=  '<option value="'.esc_attr( $sociable_key ).'" '.esc_attr( $s ).'>'.esc_html( $v ).'</option>';
						endforeach;
					$output .=  '</select>';

			        $output .=  '<input class="large" type="text" placeholder="'.esc_attr__('Social Link','ndxstudio-portfolio').'" name="ndxstudio_social_items_value[]" value="'.$ndxstudio_social_items_value[$i].'" />';

					$output .=  '<div class="ndxstudio-social-item-section-options">
						<span class="ndxstudio-remove-social-item"><span class="fas fa-times"></span></span>
						<span class="ndxstudio-sort-features"><span class="fas fa-arrows-alt"></span></span>
					</div>';

			    $output .=  '</div>';

			    $i++;

			}

	$output .=  '</div>';

    $output .=  '<a href="#" class="ndxstudio-add-social-details custom-button-style">'.esc_html__('Add Social Item','ndxstudio-portfolio').'</a>';

    $output .=  '<div id="ndxstudio-social-details-section-to-clone" class="hidden">';

		$output .=  '<select class="ndxstudio-social-item-list">';
			foreach ( $sociables as $key => $value ) :
				$v = ucwords ( $value );
				$output .=  '<option value="'.esc_attr__( $key ).'">'.esc_html( $v ).'</option>';
			endforeach;
		$output .=  '</select>';

        $output .=  '<input class="large" type="text" placeholder="'.esc_attr__('Social Link','ndxstudio-portfolio').'" />';

		$output .=  '<div class="ndxstudio-social-item-section-options">
						<span class="ndxstudio-remove-social-item"><span class="fas fa-times"></span></span>
	                    <span class="ndxstudio-sort-features"><span class="fas fa-arrows-alt"></span></span>
					</div>';

    $output .=  '</div>';

    return $output;

}

// Page Template Field
function ndxstudio_listing_page_template_field($item_id, $admin = false) {

	$listing_singular_label = apply_filters( 'listing_label', 'singular' );

	$output = '';

	$output .= '<div class="ndxstudio-page-template-module-container">';

		$ndxstudio_page_template = get_post_meta($item_id, 'ndxstudio_page_template', true);
		$ndxstudio_page_template = ($ndxstudio_page_template != '') ? $ndxstudio_page_template : 'admin-option';

		$tpl_args = array (
			'post_type'        => 'page',
			'meta_key'         => '_wp_page_template',
			'meta_value'       => 'tpl-single-listing.php',
			'suppress_filters' => 0
		);
		$single_tpl_posts = get_posts($tpl_args);

		$output .= '<select name="ndxstudio_page_template" class="ndxstudio-chosen-select">';

			$output .= '<option value="admin-option" '.selected('admin-option', $ndxstudio_page_template, false ).'>'.esc_html__('Admin Option','ndxstudio-portfolio').'</option>';
			$output .= '<option value="custom-template" '.selected('custom-template', $ndxstudio_page_template, false ).'>'.esc_html__('Custom Template','ndxstudio-portfolio').'</option>';
			$output .= '<option value="default-template" '.selected('default-template', $ndxstudio_page_template, false ).'>'.esc_html__('Default Template','ndxstudio-portfolio').'</option>';

			if(is_array($single_tpl_posts) && !empty($single_tpl_posts)) {
				foreach($single_tpl_posts as $single_tpl_post) {
					$output .= '<option value="'.esc_attr( $single_tpl_post->ID ).'" '.selected($single_tpl_post->ID, $ndxstudio_page_template, false ).'>';
						$output .= esc_html( $single_tpl_post->post_title );
					$output .= '</option>';
				}
			}

		$output .= '</select>';

		if($admin) {
			$output .= '<div class="ndxstudio-note">'.sprintf( esc_html__('If you like to build your %1$s single page by your own choose "Custom Template" else choose one of the predefined templates created using "Portfolio Single Page Template".','ndxstudio-portfolio'), $listing_singular_label ).'</div>';
		} else {
			$output .= '<div class="ndxstudio-note">'.sprintf( esc_html__('If you like to build your %1$s single page by your own choose "Custom Template" else choose one of the predefined templates created using "Portfolio Single Page Template". Get Admin support to build your "Custom Template"','ndxstudio-portfolio'), $listing_singular_label ).'</div>';
		}

	$output .= '</div>';


	return $output;

}
?>