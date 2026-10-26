<?php

if( !class_exists('NDXSTUDIOPortfolioListingsPostType') ) {

	class NDXSTUDIOPortfolioListingsPostType {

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

			add_action ( 'init', array ( $this, 'ndxstudio_init' ) );
			add_action ( 'admin_notices', array ( $this, 'ndxstudio_save_post_admin_notices') );

			add_action ( 'admin_init', array ( $this, 'ndxstudio_admin_init' ) );
			add_filter ( 'template_include', array ( $this, 'ndxstudio_template_include'  ) );

		}

		function ndxstudio_init() {

			$this->createPostType();
			add_action ( 'save_post', array ( $this, 'ndxstudio_save_post_meta' ) );

			/* Taxomony custom fields */
			require_once NDXSTUDIO_PLUGIN_PATH . 'custom-post-types/taxonomy-custom-fields.php';

		}

		function ndxstudio_save_post_admin_notices() {

			if(get_option('ndxstudio_savepost_adminnotices')) {

				$class = 'notice notice-error';
				$message = get_option('ndxstudio_savepost_adminnotices');

				printf( '<div class="%1$s"><p>%2$s</p></div>', esc_attr( $class ), esc_html( $message ) );

				delete_option('ndxstudio_savepost_adminnotices');

			}

		}

		function createPostType() {

			$listing_slug = trim(ndxstudio_option('permalink', 'listing-slug'));
			$listing_category_slug = trim(ndxstudio_option('permalink','listing-category-slug'));
			$listing_contracttype_slug = trim(ndxstudio_option('permalink','listing-contracttype-slug'));
			$listing_amenity_slug = trim(ndxstudio_option('permalink','listing-amenity-slug'));

			$listing_singular_label = apply_filters( 'listing_label', 'singular' );
			$listing_plural_label = apply_filters( 'listing_label', 'plural' );

			$amenity_singular_label = apply_filters( 'amenity_label', 'singular' );
			$amenity_plural_label = apply_filters( 'amenity_label', 'plural' );

			$labels = array (
				'name'               => sprintf( esc_html__('%1$s','ndxstudio-portfolio'), $listing_plural_label ),
				'all_items'          => sprintf( esc_html__('All %1$s','ndxstudio-portfolio'), $listing_plural_label ),
				'singular_name'      => sprintf( esc_html__('%1$s','ndxstudio-portfolio'), $listing_singular_label ),
				'add_new'            => esc_html__( 'Add New','ndxstudio-portfolio'),
				'add_new_item'       => sprintf( esc_html__('Add New %1$s','ndxstudio-portfolio'), $listing_singular_label ),
				'edit_item'          => sprintf( esc_html__('Edit %1$s','ndxstudio-portfolio'), $listing_singular_label ),
				'new_item'           => sprintf( esc_html__('New %1$s','ndxstudio-portfolio'), $listing_singular_label ),
				'view_item'          => sprintf( esc_html__('View %1$s','ndxstudio-portfolio'), $listing_singular_label ),
				'search_items'       => sprintf( esc_html__('Search %1$s','ndxstudio-portfolio'), $listing_plural_label ),
				'not_found'          => sprintf( esc_html__('No %1$s found','ndxstudio-portfolio'), $listing_plural_label ),
				'not_found_in_trash' => sprintf( esc_html__('No %1$s found in Trash','ndxstudio-portfolio'), $listing_plural_label ),
				'parent_item_colon'  => sprintf( esc_html__('Parent %1$s:','ndxstudio-portfolio'), $listing_singular_label ),
				'menu_name'          => sprintf( esc_html__('%1$s','ndxstudio-portfolio'), $listing_plural_label ),
			);

			$args = array (
				'labels'       => $labels,
				'hierarchical' => false,
				'description'  => sprintf( esc_html__('This is custom post type %1$s','ndxstudio-portfolio'), strtolower($listing_plural_label) ),
				'supports'     => array (
					'title',
					'editor',
					'excerpt',
					'author',
					'comments',
					'page-attributes',
					'thumbnail',
					'revisions'
				),
				'public'              => true,
				'show_ui'             => true,
				'show_in_menu'        => 'edit.php?post_type=ndxstudio_listings',
				'show_in_nav_menus'   => true,
				'publicly_queryable'  => true,
				'exclude_from_search' => false,
				'has_archive'         => true,
				'query_var'           => true,
				'can_export'          => true,
				'rewrite'             => array (
					'slug'         => $listing_slug,
					'hierarchical' => true,
					'with_front'   => false
				),
				'capability_type' => 'post',
				'map_meta_cap'    => true,
				'capabilities'    => array (
					// meta caps (don't assign these to roles)
					'edit_post'   => 'edit_ndxstudio_listing',
					'read_post'   => 'read_ndxstudio_listing',
					'delete_post' => 'delete_ndxstudio_listing',

					// primitive/meta caps
					'create_posts' => 'create_ndxstudio_listings',

					// primitive caps used outside of map_meta_cap()
					'edit_posts'         => 'edit_ndxstudio_listings',
					'edit_others_posts'  => 'edit_others_ndxstudio_listings',
					'publish_post'       => 'publish_ndxstudio_listings',
					'read_private_posts' => 'read_private_ndxstudio_listings',

					// primitive caps used inside of map_meta_cap()
					'read'                   => 'read',
					'delete_posts'           => 'delete_ndxstudio_listings',
					'delete_private_posts'   => 'delete_private_ndxstudio_listings',
					'delete_published_posts' => 'delete_published_ndxstudio_listings',
					'delete_others_posts'    => 'delete_others_ndxstudio_listings',
					'edit_private_posts'     => 'edit_private_ndxstudio_listings',
					'edit_published_posts'   => 'edit_published_ndxstudio_listings'
				)
			);

			register_post_type ( 'ndxstudio_listings', $args );

			register_taxonomy ( 'ndxstudio_listings_category', array ( 'ndxstudio_listings' ), array (
				'hierarchical' => true,
				'labels'       => array(
					'name' 					=> sprintf( esc_html__('%1$s Categories','ndxstudio-portfolio'), $listing_singular_label ),
					'singular_name' 		=> sprintf( esc_html__('%1$s Category','ndxstudio-portfolio'), $listing_singular_label ),
					'search_items'			=> sprintf( esc_html__('Search %1$s Categories','ndxstudio-portfolio'), $listing_singular_label ),
					'popular_items'			=> sprintf( esc_html__('Popular %1$s Categories','ndxstudio-portfolio'), $listing_singular_label ),
					'all_items'				=> sprintf( esc_html__('All %1$s Categories','ndxstudio-portfolio'), $listing_singular_label ),
					'parent_item'			=> sprintf( esc_html__('Parent %1$s Category','ndxstudio-portfolio'), $listing_singular_label ),
					'parent_item_colon'		=> sprintf( esc_html__('Parent %1$s Category','ndxstudio-portfolio'), $listing_singular_label ),
					'edit_item'				=> sprintf( esc_html__('Edit %1$s Category','ndxstudio-portfolio'), $listing_singular_label ),
					'update_item'			=> sprintf( esc_html__('Update %1$s Category','ndxstudio-portfolio'), $listing_singular_label ),
					'add_new_item'			=> sprintf( esc_html__('Add New %1$s Category','ndxstudio-portfolio'), $listing_singular_label ),
					'new_item_name'			=> sprintf( esc_html__('New %1$s Category','ndxstudio-portfolio'), $listing_singular_label ),
					'add_or_remove_items'	=> sprintf( esc_html__('Add or remove','ndxstudio-portfolio'), $listing_singular_label ),
					'choose_from_most_used'	=> sprintf( esc_html__('Choose from most used','ndxstudio-portfolio'), $listing_singular_label ),
					'menu_name'				=> sprintf( esc_html__('%1$s Categories','ndxstudio-portfolio'), $listing_singular_label ),
				),
				'show_admin_column' => true,
				'rewrite'           => array(
					'slug'         => $listing_category_slug,
					'hierarchical' => true,
					'with_front'   => false
				),
				'query_var'         => true
			) );

			register_taxonomy ( 'ndxstudio_listings_amenity', array ( 'ndxstudio_listings' ), array (
				'hierarchical' => false,
				'labels'       => array(
					'name' 					=> sprintf( esc_html__('%1$s %2$s','ndxstudio-portfolio'), $listing_singular_label, $amenity_plural_label ),
					'singular_name' 		=> sprintf( esc_html__('%1$s %2$s','ndxstudio-portfolio'), $listing_singular_label, $amenity_singular_label ),
					'search_items'			=> sprintf( esc_html__('Search %1$s %2$s','ndxstudio-portfolio'), $listing_singular_label, $amenity_plural_label ),
					'popular_items'			=> sprintf( esc_html__('Popular %1$s %2$s','ndxstudio-portfolio'), $listing_singular_label, $amenity_plural_label ),
					'all_items'				=> sprintf( esc_html__('All %1$s %2$s','ndxstudio-portfolio'), $listing_singular_label, $amenity_plural_label ),
					'parent_item'			=> sprintf( esc_html__('Parent %1$s %2$s','ndxstudio-portfolio'), $listing_singular_label, $amenity_singular_label ),
					'parent_item_colon'		=> sprintf( esc_html__('Parent %1$s %2$s','ndxstudio-portfolio'), $listing_singular_label, $amenity_singular_label ),
					'edit_item'				=> sprintf( esc_html__('Edit %1$s %2$s','ndxstudio-portfolio'), $listing_singular_label, $amenity_singular_label ),
					'update_item'			=> sprintf( esc_html__('Update %1$s %2$s','ndxstudio-portfolio'), $listing_singular_label, $amenity_singular_label ),
					'add_new_item'			=> sprintf( esc_html__('Add New %1$s %2$s','ndxstudio-portfolio'), $listing_singular_label, $amenity_singular_label ),
					'new_item_name'			=> sprintf( esc_html__('New %1$s %2$s','ndxstudio-portfolio'), $listing_singular_label, $amenity_singular_label ),
					'add_or_remove_items'	=> sprintf( esc_html__('Add or remove','ndxstudio-portfolio'), $listing_singular_label, $amenity_singular_label ),
					'choose_from_most_used'	=> sprintf( esc_html__('Choose from most used','ndxstudio-portfolio'), $listing_singular_label, $amenity_singular_label ),
					'menu_name'				=> sprintf( esc_html__('%1$s %2$s','ndxstudio-portfolio'), $listing_singular_label, $amenity_plural_label ),
				),
				'show_admin_column' => true,
				'rewrite'           => array(
					'slug'         => $listing_amenity_slug,
					'hierarchical' => true,
					'with_front'   => false
				),
				'query_var'         => true
			) );

		}

		function ndxstudio_save_post_meta($post_id) {

			if( key_exists ( '_inline_edit', $_POST )) :
				if ( wp_verify_nonce($_POST['_inline_edit'], 'inlineeditnonce')) return;
			endif;

			if( key_exists( 'ndxstudio_listings_meta_nonce',$_POST ) ) :
				if ( ! wp_verify_nonce( $_POST['ndxstudio_listings_meta_nonce'], 'ndxstudio_listings_nonce' ) ) return;
			endif;

			if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) return;

			if (!current_user_can('edit_post', $post_id)) :
				return;
			endif;

			if ( (key_exists('post_type', $_POST)) && ('ndxstudio_listings' == $_POST['post_type']) ) :

				$author_id = get_post_field( 'post_author', $post_id );
				$user_id   = get_current_user_id();

				// General
				if( isset( $_POST ['ndxstudio_page_template'] ) && $_POST ['ndxstudio_page_template'] != '') {
					update_post_meta ( $post_id, 'ndxstudio_page_template', ndxstudio_sanitize_fields ( $_POST ['ndxstudio_page_template'] ) );
				} else {
					delete_post_meta ( $post_id, 'ndxstudio_page_template' );
				}

				if((int)$author_id == (int)$user_id) {

					if( isset( $_POST ['ndxstudio_featured_item'] ) && $_POST ['ndxstudio_featured_item'] != '') {
						update_post_meta ( $post_id, 'ndxstudio_featured_item', sanitize_key ( $_POST ['ndxstudio_featured_item'] ) );
					} else {
						delete_post_meta ( $post_id, 'ndxstudio_featured_item' );
					}

				}

				if( isset( $_POST ['ndxstudio_excerpt_title'] ) && $_POST ['ndxstudio_excerpt_title'] != '') {
					update_post_meta ( $post_id, 'ndxstudio_excerpt_title', ndxstudio_sanitize_fields ( $_POST ['ndxstudio_excerpt_title'] ) );
				} else {
					delete_post_meta ( $post_id, 'ndxstudio_excerpt_title' );
				}

				if( isset( $_POST ['ndxstudio_icon_id'] ) && $_POST ['ndxstudio_icon_id'] != '') {
					update_post_meta ( $post_id, 'ndxstudio_icon_id', ndxstudio_sanitize_fields ( $_POST ['ndxstudio_icon_id'] ) );
				} else {
					delete_post_meta ( $post_id, 'ndxstudio_icon_id' );
				}

				// Features

				if( isset( $_POST ['ndxstudio_features_title'] ) && $_POST ['ndxstudio_features_title'] != '') {
					update_post_meta ( $post_id, 'ndxstudio_features_title', ndxstudio_sanitize_fields( $_POST ['ndxstudio_features_title'] ) );
				} else {
					delete_post_meta ( $post_id, 'ndxstudio_features_title' );
				}

				if( isset( $_POST ['ndxstudio_features_image'] ) && $_POST ['ndxstudio_features_image'] != '') {
					update_post_meta ( $post_id, 'ndxstudio_features_image', ndxstudio_sanitize_fields( $_POST ['ndxstudio_features_image'] ) );
				} else {
					delete_post_meta ( $post_id, 'ndxstudio_features_image' );
				}

				// Contact Information
				if (isset($_POST['ndxstudio_client']) && !empty($_POST['ndxstudio_client'])) {
					update_post_meta($post_id, 'ndxstudio_client', ndxstudio_sanitize_fields($_POST['ndxstudio_client']));
				} else {
					delete_post_meta($post_id, 'ndxstudio_client');
				}
				if (isset($_POST['ndxstudio_services']) && !empty($_POST['ndxstudio_services'])) {
					update_post_meta($post_id, 'ndxstudio_services', ndxstudio_sanitize_fields($_POST['ndxstudio_services']));
				} else {
					delete_post_meta($post_id, 'ndxstudio_services');
				}
				if (isset($_POST['ndxstudio_team']) && !empty($_POST['ndxstudio_team'])) {
					update_post_meta($post_id, 'ndxstudio_team', ndxstudio_sanitize_fields($_POST['ndxstudio_team']));
				} else {
					delete_post_meta($post_id, 'ndxstudio_team');
				}
				if( isset( $_POST ['ndxstudio_social_items'] ) && $_POST ['ndxstudio_social_items'] != '') {
					update_post_meta ( $post_id, 'ndxstudio_social_items', ndxstudio_sanitize_fields( $_POST ['ndxstudio_social_items'] ) );
				} else {
					delete_post_meta ( $post_id, 'ndxstudio_social_items' );
				}

				if( isset( $_POST ['ndxstudio_social_items_value'] ) && $_POST ['ndxstudio_social_items_value'] != '') {
					update_post_meta ( $post_id, 'ndxstudio_social_items_value', ndxstudio_sanitize_fields( $_POST ['ndxstudio_social_items_value'] ) );
				} else {
					delete_post_meta ( $post_id, 'ndxstudio_social_items_value' );
				}

				// Add or Update listing from modules
				do_action('ndxstudio_addorupdate_listing_module', $_POST, $post_id);

			endif;

		}

		function ndxstudio_admin_init() {

			add_action ( 'add_meta_boxes', array ( $this, 'ndxstudio_add_listing_default_metabox' ) );
			add_filter ( 'manage_ndxstudio_listings_posts_columns', array ( $this, 'set_custom_edit_ndxstudio_listings_columns' ) );
			add_action ( 'manage_ndxstudio_listings_posts_custom_column', array ( $this, 'custom_ndxstudio_listings_column' ), 10, 2 );

		}

		function ndxstudio_add_listing_default_metabox() {
			$listing_singular_label = apply_filters( 'listing_label', 'singular' );
			add_meta_box ( 'ndxstudio-listing-default-metabox', sprintf( esc_html__( '%1$s Options','ndxstudio-portfolio'), $listing_singular_label ), array ( $this, 'ndxstudio_listing_default_metabox' ), 'ndxstudio_listings', 'normal', 'default' );
		}

		function ndxstudio_listing_default_metabox() {
			include_once NDXSTUDIO_PLUGIN_PATH . 'custom-post-types/metaboxes/listing-default-metabox.php';
		}

		function set_custom_edit_ndxstudio_listings_columns($columns) {

			$newcolumns = array (
				'cb'                  => '<input type="checkbox" />',
				'ndxstudio_listings_thumb' => esc_html__('Image','ndxstudio-portfolio'),
				'title'               => esc_html__('Title','ndxstudio-portfolio'),
				'author'              => esc_html__('Author','ndxstudio-portfolio')
			);

			$columns = array_merge ( $newcolumns, $columns );

			return $columns;

		}

		function custom_ndxstudio_listings_column($columns, $id) {

			global $post;

			switch ($columns) {

				case 'ndxstudio_listings_thumb':
					$image = wp_get_attachment_image(get_post_thumbnail_id($id), array(75,75));
					if(!empty($image)) {
						echo $image;
					} else {
						echo '<img src="'.esc_url( NDXSTUDIO_PLUGIN_URL . 'assets/images/thumb.png' ).'" alt="'.esc_attr( $id ).'"/>';
					}
				break;

			}

		}

		function ndxstudio_template_include($template) {

			if (is_singular( 'ndxstudio_listings' )) {
				$template = NDXSTUDIO_PLUGIN_PATH . 'custom-post-types/templates/single-ndxstudio_listings.php';
			} elseif (is_tax ( 'ndxstudio_listings_category' )) {
				$template = NDXSTUDIO_PLUGIN_PATH . 'custom-post-types/templates/taxonomy-ndxstudio_listings_category.php';
			} elseif (is_tax ( 'ndxstudio_listings_amenity' )) {
				$template = NDXSTUDIO_PLUGIN_PATH . 'custom-post-types/templates/taxonomy-ndxstudio_listings_amenity.php';
			} elseif (is_post_type_archive('ndxstudio_listings')) {
				$template = NDXSTUDIO_PLUGIN_PATH . 'custom-post-types/templates/archive-ndxstudio_listings.php';
			}

			return $template;

		}

	}

	NDXSTUDIOPortfolioListingsPostType::instance();
}