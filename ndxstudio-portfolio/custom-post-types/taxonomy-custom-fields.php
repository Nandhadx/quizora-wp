<?php

if( !class_exists('NDXSTUDIOPortfolioTaxonomyCustomFields') ) {

	class NDXSTUDIOPortfolioTaxonomyCustomFields {

		/**
		 * Instance variable
		 */
		private static $_instance = null;

		/**
		 * Instance
		 *
		 * Ensures only one instance of the class is loaded or can be loaded.
		 */
		public static function instance() {

			if ( is_null( self::$_instance ) ) {
				self::$_instance = new self();
			}

			return self::$_instance;
		}

		function __construct() {

			add_filter ( 'ndxstudio_taxonomies', array ( $this, 'ndxstudio_update_taxonomies' ), 10, 1 );

			$taxonomies = apply_filters( 'ndxstudio_taxonomies', array () );

			foreach($taxonomies as $taxonomy => $taxonomy_label) {
				add_action ( $taxonomy.'_add_form_fields', array ( $this, 'ndxstudio_add_taxonomy_form_fields' ), 10, 2 );
				add_action ( 'created_'.$taxonomy, array ( $this, 'ndxstudio_save_taxonomy_form_fields' ), 10, 2 );
				add_action ( $taxonomy.'_edit_form_fields', array ( $this, 'ndxstudio_update_taxonomy_form_fields' ), 10, 2 );
				add_action ( 'edited_'.$taxonomy, array ( $this, 'ndxstudio_updated_taxonomy_form_fields' ), 10, 2 );
			}

		}

		function ndxstudio_update_taxonomies($taxonomies) {

			$amenity_singular_label      = apply_filters( 'amenity_label', 'singular' );

			$taxonomies['ndxstudio_listings_category'] = esc_html__('Category','ndxstudio-portfolio');
			$taxonomies['ndxstudio_listings_amenity']  = sprintf( esc_html__('%1$s','ndxstudio-portfolio'), $amenity_singular_label );

			return $taxonomies;

		}

		function ndxstudio_add_taxonomy_form_fields ( $taxonomy ) {

			$listing_singular_label = apply_filters( 'listing_label', 'singular' );

			echo '<div class="form-field term-group">
					<label for="taxonomy-image">'.esc_html__('Image','ndxstudio-portfolio').'</label>
					<div class="ndxstudio-upload-media-items-container">
						<input name="ndxstudio-taxonomy-image-url" type="hidden" class="uploadfieldurl" readonly value=""/>
						<input name="ndxstudio-taxonomy-image-id" type="hidden" class="uploadfieldid" readonly value=""/>
						<input type="button" value="'.esc_html__( 'Add Image','ndxstudio-portfolio').'" class="ndxstudio-upload-media-item-button show-preview with-image-holder" />
						'.ndxstudio_adminpanel_image_preview('').'
					</div>
					<p>'.esc_html__('This image will be used for "Taxonomy" listing or single page shortcodes.','ndxstudio-portfolio').'</p>
				</div>';

			echo '<div class="form-field term-group">
					<label for="taxonomy-icon-image">'.esc_html__('Icon Image','ndxstudio-portfolio').'</label>
					<div class="ndxstudio-upload-media-items-container">
						<input name="ndxstudio-taxonomy-icon-image-url" type="hidden" class="uploadfieldurl" readonly value=""/>
						<input name="ndxstudio-taxonomy-icon-image-id" type="hidden" class="uploadfieldid" readonly value=""/>
						<input type="button" value="'.esc_html__( 'Add Image','ndxstudio-portfolio').'" class="ndxstudio-upload-media-item-button show-preview with-image-holder" />
						'.ndxstudio_adminpanel_image_preview('').'
					</div>
                    <p>'.esc_html__('This icon image will be used for "Taxonomy" listing or single page shortcodes.','ndxstudio-portfolio').'</p>
				</div>';

			echo '<div class="form-field term-group">
					<label for="taxonomy-icon">'.esc_html__('Icon','ndxstudio-portfolio').'</label>
					<input type="text" name="ndxstudio-taxonomy-icon" value="">
                    <p>'.esc_html__('This icon will be used for "Taxonomy" listing or single page shortcodes.','ndxstudio-portfolio').'</p>
				</div>';

			echo '<div class="form-field term-group">
					<label for="taxonomy-icon-color">'.esc_html__( 'Icon Color','ndxstudio-portfolio').'</label>
					<input name="ndxstudio-taxonomy-icon-color" class="ndxstudio-color-field color-picker" data-alpha="true" type="text" value="" />
                    <p>'.esc_html__('This icon color will be used for "Taxonomy" listing or single page shortcodes.','ndxstudio-portfolio').'</p>
				</div>';

			echo '<div class="form-field term-group">
					<label for="taxonomy-background-color">'.esc_html__( 'Background Color','ndxstudio-portfolio').'</label>
					<input name="ndxstudio-taxonomy-background-color" class="ndxstudio-color-field color-picker" data-alpha="true" type="text" value="" />
                    <p>'.esc_html__('This background color will be used for "Taxonomy" listing or single page shortcodes.','ndxstudio-portfolio').'</p>
				</div>';

		}

		function ndxstudio_save_taxonomy_form_fields ( $term_id, $tt_id ) {

			if( isset( $_POST['ndxstudio-taxonomy-image-url'] ) ){
				$image_url = ndxstudio_sanitize_fields( $_POST['ndxstudio-taxonomy-image-url'] );
				add_term_meta( $term_id, 'ndxstudio-taxonomy-image-url', $image_url, true );
			}

			if( isset( $_POST['ndxstudio-taxonomy-image-id'] ) ){
				$image_id = ndxstudio_sanitize_fields( $_POST['ndxstudio-taxonomy-image-id'] );
				add_term_meta( $term_id, 'ndxstudio-taxonomy-image-id', $image_id, true );
			}

			if( isset( $_POST['ndxstudio-taxonomy-icon-image-url'] ) ){
				$image_url = ndxstudio_sanitize_fields( $_POST['ndxstudio-taxonomy-icon-image-url'] );
				add_term_meta( $term_id, 'ndxstudio-taxonomy-icon-image-url', $image_url, true );
			}

			if( isset( $_POST['ndxstudio-taxonomy-icon-image-id'] ) ){
				$image_id = ndxstudio_sanitize_fields( $_POST['ndxstudio-taxonomy-icon-image-id'] );
				add_term_meta( $term_id, 'ndxstudio-taxonomy-icon-image-id', $image_id, true );
			}

			if( isset( $_POST['ndxstudio-taxonomy-icon'] ) ){
				$icon = ndxstudio_sanitize_fields( $_POST['ndxstudio-taxonomy-icon'] );
				add_term_meta( $term_id, 'ndxstudio-taxonomy-icon', $icon, true );
			}

			if( isset( $_POST['ndxstudio-taxonomy-icon-color'] ) ){
				$icon_color = ndxstudio_sanitize_fields( $_POST['ndxstudio-taxonomy-icon-color'] );
				add_term_meta( $term_id, 'ndxstudio-taxonomy-icon-color', $icon_color, true );
			}

			if( isset( $_POST['ndxstudio-taxonomy-background-color'] ) ){
				$background_color = ndxstudio_sanitize_fields( $_POST['ndxstudio-taxonomy-background-color'] );
				add_term_meta( $term_id, 'ndxstudio-taxonomy-background-color', $background_color, true );
			}

		}

		function ndxstudio_update_taxonomy_form_fields ( $term, $taxonomy ) {

			$listing_singular_label = apply_filters( 'listing_label', 'singular' );

			echo '<tr class="form-field term-group-wrap">
					<th scope="row">
						<label for="taxonomy-image">'.esc_html__('Image','ndxstudio-portfolio').'</label>
					</th>
					<td>';
						$image_url = get_term_meta( $term->term_id, 'ndxstudio-taxonomy-image-url', true );
						$image_id = get_term_meta( $term->term_id, 'ndxstudio-taxonomy-image-id', true );
					echo '<div class="ndxstudio-upload-media-items-container">
							<input name="ndxstudio-taxonomy-image-url" type="hidden" class="uploadfieldurl" readonly value="'.esc_attr( $image_url ).'"/>
							<input name="ndxstudio-taxonomy-image-id" type="hidden" class="uploadfieldid" readonly value="'.esc_attr( $image_id ).'"/>
							<input type="button" value="'.esc_html__( 'Add Image','ndxstudio-portfolio').'" class="ndxstudio-upload-media-item-button show-preview with-image-holder" />
							<input type="button" value="'.esc_html__('Remove Image','ndxstudio-portfolio').'" class="ndxstudio-upload-media-item-reset" />
							'.ndxstudio_adminpanel_image_preview($image_url).'
						</div>
						<p>'.esc_html__('This image will be used for "Taxonomy" shortcodes.','ndxstudio-portfolio').'</p>
					</td>
				</tr>';

			echo '<tr class="form-field term-group-wrap">
					<th scope="row">
						<label for="taxonomy-icon-image">'.esc_html__('Icon Image','ndxstudio-portfolio').'</label>
					</th>
					<td>';
						$image_url = get_term_meta( $term->term_id, 'ndxstudio-taxonomy-icon-image-url', true );
						$image_id = get_term_meta( $term->term_id, 'ndxstudio-taxonomy-icon-image-id', true );
					echo '<div class="ndxstudio-upload-media-items-container">
							<input name="ndxstudio-taxonomy-icon-image-url" type="hidden" class="uploadfieldurl" readonly value="'.esc_attr( $image_url ).'"/>
							<input name="ndxstudio-taxonomy-icon-image-id" type="hidden" class="uploadfieldid" readonly value="'.esc_attr( $image_id ).'"/>
							<input type="button" value="'.esc_html__( 'Add Image','ndxstudio-portfolio').'" class="ndxstudio-upload-media-item-button show-preview with-image-holder" />
							<input type="button" value="'.esc_html__('Remove Image','ndxstudio-portfolio').'" class="ndxstudio-upload-media-item-reset" />
							'.ndxstudio_adminpanel_image_preview($image_url).'
						</div>
						<p>'.sprintf( esc_html__('This icon image will be used in "Taxonomy" shortcodes, %1$s listing & Maps.','ndxstudio-portfolio'), $listing_singular_label ).'</p>
					</td>
				</tr>';

			echo '<tr class="form-field term-group-wrap">
					<th scope="row">
						<label for="taxonomy-icon">'.esc_html__('Icon','ndxstudio-portfolio').'</label>
					</th>
					<td>';
						$icon = get_term_meta ( $term->term_id, 'ndxstudio-taxonomy-icon', true );
						echo '<input type="text" name="ndxstudio-taxonomy-icon" value="'.esc_attr( $icon ).'">
						<p>'.esc_html__('This icon will be used for both "Taxonomy" shortcodes & Maps.','ndxstudio-portfolio').'</p>
					</td>
				</tr>';

			echo '<tr class="form-field term-group-wrap">
					<th scope="row">
						<label for="taxonomy-icon-color">'.esc_html__('Icon Color','ndxstudio-portfolio').'</label>
					</th>
					<td>';
						$icon_color = get_term_meta ( $term->term_id, 'ndxstudio-taxonomy-icon-color', true );
						echo '<input name="ndxstudio-taxonomy-icon-color" class="ndxstudio-color-field color-picker" data-alpha="true" type="text" value="'.esc_attr( $icon_color ).'" />
						<p>'.esc_html__('This icon color will be used for both "Taxonomy" shortcodes & Maps.','ndxstudio-portfolio').'</p>
					</td>
				</tr>';

			echo '<tr class="form-field term-group-wrap">
					<th scope="row">
						<label for="background-color">'.esc_html__('Background Color','ndxstudio-portfolio').'</label>
					</th>
					<td>';
						$background_color = get_term_meta ( $term->term_id, 'ndxstudio-taxonomy-background-color', true );
						echo '<input name="ndxstudio-taxonomy-background-color" class="ndxstudio-color-field color-picker" data-alpha="true" type="text" value="'.esc_attr( $background_color ).'" />
						<p>'.sprintf( esc_html__('This background color will be used in "Taxonomy" shortcodes, %1$s listing & Maps.','ndxstudio-portfolio'), $listing_singular_label ).'</p>
					</td>
				</tr>';

		}

		function ndxstudio_updated_taxonomy_form_fields ( $term_id, $tt_id ) {

			//Don't update on Quick Edit
			if (defined('DOING_AJAX') ) {
				return $post_id;
			}

			if( isset( $_POST['ndxstudio-taxonomy-image-url'] ) && '' !== $_POST['ndxstudio-taxonomy-image-url'] ){
				$image_url = ndxstudio_sanitize_fields( $_POST['ndxstudio-taxonomy-image-url'] );
				update_term_meta ( $term_id, 'ndxstudio-taxonomy-image-url', $image_url );
			} else {
				update_term_meta ( $term_id, 'ndxstudio-taxonomy-image-url', '' );
			}

			if( isset( $_POST['ndxstudio-taxonomy-image-id'] ) && '' !== $_POST['ndxstudio-taxonomy-image-id'] ){
				$image_id = ndxstudio_sanitize_fields( $_POST['ndxstudio-taxonomy-image-id'] );
				update_term_meta ( $term_id, 'ndxstudio-taxonomy-image-id', $image_id );
			} else {
				update_term_meta ( $term_id, 'ndxstudio-taxonomy-image-id', '' );
			}

			if( isset( $_POST['ndxstudio-taxonomy-icon-image-url'] ) && '' !== $_POST['ndxstudio-taxonomy-icon-image-url'] ){
				$image_url = ndxstudio_sanitize_fields( $_POST['ndxstudio-taxonomy-icon-image-url'] );
				update_term_meta ( $term_id, 'ndxstudio-taxonomy-icon-image-url', $image_url );
			} else {
				update_term_meta ( $term_id, 'ndxstudio-taxonomy-icon-image-url', '' );
			}

			if( isset( $_POST['ndxstudio-taxonomy-icon-image-id'] ) && '' !== $_POST['ndxstudio-taxonomy-icon-image-id'] ){
				$image_id = ndxstudio_sanitize_fields( $_POST['ndxstudio-taxonomy-icon-image-id'] );
				update_term_meta ( $term_id, 'ndxstudio-taxonomy-icon-image-id', $image_id );
			} else {
				update_term_meta ( $term_id, 'ndxstudio-taxonomy-icon-image-id', '' );
			}

			if( isset( $_POST['ndxstudio-taxonomy-icon'] ) && '' !== $_POST['ndxstudio-taxonomy-icon'] ){
				$icon = ndxstudio_sanitize_fields( $_POST['ndxstudio-taxonomy-icon'] );
				update_term_meta ( $term_id, 'ndxstudio-taxonomy-icon',  $icon );
			} else {
				update_term_meta ( $term_id, 'ndxstudio-taxonomy-icon', '' );
			}

			if( isset( $_POST['ndxstudio-taxonomy-icon-color'] ) && '' !== $_POST['ndxstudio-taxonomy-icon-color'] ){
				$icon_color = ndxstudio_sanitize_fields( $_POST['ndxstudio-taxonomy-icon-color'] );
				update_term_meta ( $term_id, 'ndxstudio-taxonomy-icon-color',  $icon_color );
			} else {
				update_term_meta ( $term_id, 'ndxstudio-taxonomy-icon-color', '' );
			}

			if( isset( $_POST['ndxstudio-taxonomy-background-color'] ) && '' !== $_POST['ndxstudio-taxonomy-background-color'] ){
				$background_color = ndxstudio_sanitize_fields( $_POST['ndxstudio-taxonomy-background-color'] );
				update_term_meta ( $term_id, 'ndxstudio-taxonomy-background-color',  $background_color );
			} else {
				update_term_meta ( $term_id, 'ndxstudio-taxonomy-background-color', '' );
			}

		}


	}

	NDXSTUDIOPortfolioTaxonomyCustomFields::instance();

}?>