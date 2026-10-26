<?php

if (!class_exists ( 'NDXSTUDIOPortfolioRegisterMediaImagesModule' )) {

	class NDXSTUDIOPortfolioRegisterMediaImagesModule extends NDXSTUDIOPortfolioAddon {

		private $module_name;
		private $module_url;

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

			$this->ndxstudio_define_constants( 'NDXSTUDIO_MIMAGES_PLUGIN_PATH', NDXSTUDIO_PLUGIN_PATH . 'modules/media-images/' );
			$this->ndxstudio_define_constants( 'NDXSTUDIO_MIMAGES_PLUGIN_URL', NDXSTUDIO_PLUGIN_URL . 'modules/media-images/' );

			add_filter ( 'ndxstudio_metabox_tabs', array ( $this, 'ndxstudio_metabox_tabs_tab' ) );

			add_action ( 'admin_enqueue_scripts', array ( $this, 'ndxstudio_admin_enqueue_scripts' ), 120 );
			add_action ( 'wp_enqueue_scripts', array ( $this, 'ndxstudio_enqueue_scripts' ), 20 );

			add_action ( 'ndxstudio_addorupdate_listing_module', array ( $this, 'ndxstudio_addorupdate_listing_mediaimages_module' ), 10, 2 );

			require_once NDXSTUDIO_MIMAGES_PLUGIN_PATH . 'utils.php';
			require_once NDXSTUDIO_MIMAGES_PLUGIN_PATH . 'shortcodes.php';

		}

		function ndxstudio_metabox_tabs_tab($tabs) {

			$tabs['media-images'] = array (
				'label' => esc_html__('Media - Images','ndxstudio-portfolio'),
				'icon' => 'fas fa-camera-retro',
				'path' => NDXSTUDIO_MIMAGES_PLUGIN_PATH . 'metabox-tab-listing.php'
			);

			return $tabs;

		}

		function ndxstudio_admin_enqueue_scripts() {

			$this->ndxstudio_register_dependent_files();

			$current_screen = get_current_screen();
			if($current_screen->id == 'ndxstudio_listings') {
				wp_enqueue_style ( 'ndxstudio-media-images-fields' );
				wp_enqueue_script ( 'ndxstudio-media-images-fields' );
			}

		}

		function ndxstudio_enqueue_scripts() {

			$this->ndxstudio_register_dependent_files();
			$this->ndxstudio_enqueue_registered_files();

		}

		function ndxstudio_register_dependent_files() {

			wp_register_style ( 'ndxstudio-media-images-frontend', NDXSTUDIO_MIMAGES_PLUGIN_URL . 'assets/media-images-frontend.css', array ( 'fontawesome', 'ndxstudio-base', 'ndxstudio-common', 'portfolio-swiper' ) );

			wp_register_script ( 'ndxstudio-media-images-fields', NDXSTUDIO_MIMAGES_PLUGIN_URL . 'assets/fields.js', array ('jquery', 'ndxstudio-fields'), false, true );
			wp_register_script ( 'ndxstudio-media-images-frontend', NDXSTUDIO_MIMAGES_PLUGIN_URL . 'assets/frontend.js', array ('jquery', 'ndxstudio-frontend', 'portfolio-jquery-swiper'), false, true );

		}

		function ndxstudio_enqueue_registered_files() {

			wp_enqueue_style ( 'ndxstudio-media-images-frontend' );

			wp_enqueue_script ( 'ndxstudio-media-images-frontend' );

		}

		function ndxstudio_addorupdate_listing_mediaimages_module($data, $listing_id) {

			extract($data);

			update_post_meta($listing_id, 'ndxstudio_media_images_ids', $ndxstudio_media_attachment_ids);
			update_post_meta($listing_id, 'ndxstudio_media_images_titles', $ndxstudio_media_attachment_titles);

			if(isset($ndxstudio_featured_image_id) && $ndxstudio_featured_image_id != '') {
				set_post_thumbnail($listing_id, $ndxstudio_featured_image_id);
			}

		}

	}

}

if( !function_exists('ndxstudioMediaImagesModule') ) {
	function ndxstudioMediaImagesModule() {
		return NDXSTUDIOPortfolioRegisterMediaImagesModule::instance();
	}
}

ndxstudioMediaImagesModule();

?>