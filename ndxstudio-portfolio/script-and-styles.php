<?php

if( !class_exists('NDXSTUDIOPortfolioDependentFiles') ) {

	class NDXSTUDIOPortfolioDependentFiles {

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

			add_action ( 'admin_enqueue_scripts', array ( $this, 'ndxstudio_admin_enqueue_scripts' ), 100 );
			add_action ( 'wp_enqueue_scripts', array ( $this, 'ndxstudio_enqueue_dependent_files' ), 10 );
			add_action ( 'wp_enqueue_scripts', array ( $this, 'ndxstudio_dequeue_files' ), 999 );

		}

		/**
		 * Admin enqueue scripts
		 */
		function ndxstudio_admin_enqueue_scripts() {

			$current_screen = get_current_screen();

			wp_register_style ( 'fontawesome', NDXSTUDIO_PLUGIN_URL . 'assets/css/all.min.css' );
			wp_register_style ( 'chosen', NDXSTUDIO_PLUGIN_URL . 'assets/css/chosen.css' );
			wp_register_style ( 'ndxstudio-fields', NDXSTUDIO_PLUGIN_URL . 'assets/css/fields.css' );
			wp_register_style ( 'ndxstudio-backend', NDXSTUDIO_PLUGIN_URL . 'assets/css/backend.css' );
			wp_register_style ( 'ndxstudio-common', NDXSTUDIO_PLUGIN_URL . 'assets/css/common.css' );

			wp_register_style ( 'ndxstudio-listing', NDXSTUDIO_PLUGIN_URL . 'assets/css/listing.css' );

			wp_register_script ( 'wp-color-picker-alpha', NDXSTUDIO_PLUGIN_URL . 'assets/js/wp-color-picker-alpha.min.js', array (), false, true );
			wp_register_script ( 'chosen', NDXSTUDIO_PLUGIN_URL . 'assets/js/chosen.jquery.min.js', array ('jquery'), false, true );
			wp_register_script ( 'ndxstudio-tabs', NDXSTUDIO_PLUGIN_URL . 'assets/js/jquery.tabs.min.js', array (), false, true );
			wp_register_script ( 'ndxstudio-fields', NDXSTUDIO_PLUGIN_URL . 'assets/js/fields.js', array ('jquery'), false, true );

			wp_register_script ( 'ndxstudio-common', NDXSTUDIO_PLUGIN_URL . 'assets/js/common.js', array (), false, true );
			wp_localize_script ( 'ndxstudio-common', 'ndxstudiocommonobject', array (
					'ajaxurl'  => admin_url('admin-ajax.php'),
					'noResult' => esc_html__('No Results Found!','ndxstudio-portfolio')
				));

			wp_register_script ( 'ndxstudio-backend', NDXSTUDIO_PLUGIN_URL . 'assets/js/backend.js', array (), false, true );
			wp_localize_script ( 'ndxstudio-backend', 'ndxstudiobackendobject', array (
					'ajaxurl'        => admin_url('admin-ajax.php'),
					'locationAlert1' => esc_html__('To get GPS location please fill address.','ndxstudio-portfolio'),
					'locationAlert2' => esc_html__('Please add latitude and longitude','ndxstudio-portfolio'),
					'confirmImport'  => esc_html__('Confirm to import listings','ndxstudio-portfolio')
				));


			// For Taxonomies & Settings

			if(in_array($current_screen->id, array ('edit-ndxstudio_listings_category', 'edit-ndxstudio_listings_amenity', 'portfolio_page_ndxstudio-settings-options'))) {

				// CSS

				wp_enqueue_style ( 'wp-color-picker' );
				wp_enqueue_style ( 'ndxstudio-fields' );

				wp_enqueue_style ( 'ndxstudio-backend' );

				wp_enqueue_style ( 'ndxstudio-common' );
				wp_enqueue_style ( 'ndxstudio-listing' );


				// JS

				wp_enqueue_script ( 'wp-color-picker' );
				wp_enqueue_script ( 'wp-color-picker-alpha' );
				wp_enqueue_script ( 'ndxstudio-fields' );

				wp_enqueue_script ( 'ndxstudio-common' );
				wp_enqueue_script ( 'ndxstudio-backend' );


			}

			// For Listings

			if($current_screen->id == 'ndxstudio_listings') {

				// CSS

				wp_enqueue_style ( 'fontawesome' );
				wp_enqueue_style ( 'chosen' );
				wp_enqueue_style ( 'ndxstudio-fields' );

				wp_enqueue_style ( 'ndxstudio-backend' );
				wp_enqueue_style ( 'ndxstudio-common' );


				// JS

				wp_enqueue_script ( 'chosen' );
				wp_enqueue_script ( 'ndxstudio-tabs' );
				wp_enqueue_script ( 'ndxstudio-fields' );

				wp_enqueue_script ( 'ndxstudio-common' );
				wp_enqueue_script ( 'ndxstudio-backend' );

			}

			//wp_enqueue_media ();

		}

		/**
		 * Frontend - Register CSS Files
		 */
		function ndxstudio_enqueue_dependent_files() {

			$this->ndxstudio_register_css_files();
			$this->ndxstudio_register_js_files();
			$this->ndxstudio_enqueue_registered_files();

		}

		/**
		 * Frontend - Register CSS Files
		 */
		function ndxstudio_register_css_files() {

			wp_register_style ( 'fontawesome', NDXSTUDIO_PLUGIN_URL . 'assets/css/all.min.css' );
			wp_register_style ( 'portfolio-swiper', NDXSTUDIO_PLUGIN_URL . 'assets/css/swiper.min.css' );
			wp_register_style ( 'ndxstudio-common', NDXSTUDIO_PLUGIN_URL . 'assets/css/common.css' );
			wp_register_style ( 'ndxstudio-base', NDXSTUDIO_PLUGIN_URL . 'assets/css/base.css' );

			wp_register_style ( 'ndxstudio-listing', NDXSTUDIO_PLUGIN_URL . 'assets/css/listing.css' );

			wp_register_style ( 'magnific-popup', NDXSTUDIO_PLUGIN_URL . 'assets/css/jquery.magnific-popup.css' );

			wp_register_style ( 'ndxstudio-modules-listing', NDXSTUDIO_PLUGIN_URL . 'assets/css/modules-listing.css', array ( 'fontawesome', 'ndxstudio-base', 'ndxstudio-common' ) );
			wp_register_style ( 'ndxstudio-modules-default', NDXSTUDIO_PLUGIN_URL . 'assets/css/modules-default.css', array ( 'fontawesome', 'ndxstudio-base', 'ndxstudio-common' ) );
			wp_register_style ( 'ndxstudio-modules-singlepage', NDXSTUDIO_PLUGIN_URL . 'assets/css/modules-singlepage.css', array ( 'fontawesome', 'ndxstudio-base', 'ndxstudio-common' )  );
			

		}

		/**
		 * Frontend - Register JS Files
		 */
		function ndxstudio_register_js_files() {

			wp_register_script ( 'chosen', NDXSTUDIO_PLUGIN_URL . 'assets/js/chosen.jquery.min.js', array ('jquery'), false, true );
			wp_register_script ( 'portfolio-jquery-swiper', NDXSTUDIO_PLUGIN_URL . 'assets/js/swiper.min.js', array ('jquery'), false, true );
			wp_register_script ( 'isotope', NDXSTUDIO_PLUGIN_URL . 'assets/js/isotope.pkgd.min.js', array ('jquery'), false, true);
			wp_register_script ( 'matchheight', NDXSTUDIO_PLUGIN_URL . 'assets/js/matchHeight.js', array(), false, true);
            wp_register_script ( 'ndxstudio-sticky-sidebar', NDXSTUDIO_PLUGIN_URL . 'assets/js/sticky-sidebar.min.js', array ('jquery'), false, true );

			wp_register_script ( 'jquery-cookies', NDXSTUDIO_PLUGIN_URL . 'assets/js/jquery.cookie.min.js', array ('jquery'), false, true );
			wp_register_script ( 'jquery-magnific-popup', NDXSTUDIO_PLUGIN_URL . 'assets/js/jquery.magnific-popup.min.js', array ('jquery'), false, true );

			wp_register_script ( 'ndxstudio-fields', NDXSTUDIO_PLUGIN_URL . 'assets/js/fields.js', array ('jquery', 'jquery-ui-sortable'), false, true );

			wp_register_script ( 'ndxstudio-common', NDXSTUDIO_PLUGIN_URL . 'assets/js/common.js', array ('jquery'), false, true );
			wp_localize_script ( 'ndxstudio-common', 'ndxstudiocommonobject', array (
				'ajaxurl' => admin_url('admin-ajax.php'),
				'noResult' => esc_html__('No Results Found!','ndxstudio-portfolio'),
			));

			$listing_singular_label = apply_filters( 'listing_label', 'singular' );

			$elementor_preview_mode = false;

			include_once( ABSPATH . 'wp-admin/includes/plugin.php' );
			if (is_plugin_active('elementor/elementor.php') || is_plugin_active_for_network('elementor/elementor.php')) {  // Elementor Plugin

				if ( \Elementor\Plugin::$instance->preview->is_preview_mode() ) {
					$elementor_preview_mode = true;
				}

			}

			wp_register_script ( 'ndxstudio-frontend', NDXSTUDIO_PLUGIN_URL . 'assets/js/frontend.js', array ('jquery', 'ndxstudio-common'), false, true );
			wp_localize_script ( 'ndxstudio-frontend', 'ndxstudiofrontendobject', array (
				'pluginFolderPath'                 => plugins_url().'/',
				'pluginPath'                       => NDXSTUDIO_PLUGIN_URL,
				'ajaxurl'                          => admin_url('admin-ajax.php'),
				'purchased'                        => '<p>'.esc_html__('Purchased','ndxstudio-portfolio').'</p>',
				'somethingWentWrong'               => '<p>'.esc_html__('Something Went Wrong','ndxstudio-portfolio').'</p>',
				'outputDivAlert'                   => esc_html__('Please make sure you have added output shortcode.','ndxstudio-portfolio'),
				'printerTitle'                     => sprintf( esc_html__('%1$s Printer','ndxstudio-portfolio'), $listing_singular_label ),
				'pleaseLogin'                      => esc_html__('Please login','ndxstudio-portfolio'),
				'noMorePosts'                      => esc_html__('No more posts to load!','ndxstudio-portfolio'),
				'elementorPreviewMode'             => esc_js($elementor_preview_mode),
			));

			wp_register_script ( 'ndxstudio-modules-singlepage', NDXSTUDIO_PLUGIN_URL . 'assets/js/single-page.js', array ('jquery', 'ndxstudio-frontend'), false, true );

		}

		/**
		 * Frontend - Enqueue Registered Files
		 */
		function ndxstudio_enqueue_registered_files() {

			// CSS

				wp_enqueue_style ( 'portfolio-swiper' );
				wp_enqueue_style ( 'ndxstudio-modules-listing' );
				wp_enqueue_style ( 'ndxstudio-modules-default' );

				if ( is_post_type_archive( 'ndxstudio_listings' ) || is_tax( 'ndxstudio_listings_category' ) || is_tax( 'ndxstudio_listings_amenity' ) ) {
					wp_enqueue_style( 'ndxstudio-listing' );
				}

			// JS

				wp_enqueue_script ( 'portfolio-jquery-swiper' );
				wp_enqueue_script ( 'isotope' );
				wp_enqueue_script ( 'matchheight' );
				wp_enqueue_script ( 'ndxstudio-frontend' );

			// Modulewise

				if (is_singular( 'ndxstudio_listings' )|| is_page_template( 'tpl-single-listing.php' )) {

					wp_enqueue_style ( 'ndxstudio-modules-singlepage' );

					wp_enqueue_script ( 'ndxstudio-sticky-sidebar' );
					wp_enqueue_script ( 'ndxstudio-modules-singlepage' );

				}

		}

		/**
		 * Dequeue Files
		 */
		function ndxstudio_dequeue_files() {
			if(is_singular( 'post' )) {
				global $wp_styles;
				unset($wp_styles->registered['ndxstudio-fields']);
			}
		}

	}

}

if( !function_exists('ndxstudio_dependent_files_instance') ) {
	function ndxstudio_dependent_files_instance() {
		return NDXSTUDIOPortfolioDependentFiles::instance();
	}
}

ndxstudio_dependent_files_instance();

?>