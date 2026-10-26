<?php
/**
 * Plugin Name: Ndxstudio Portfolio
 * Description: A simple wordpress plugin designed to implements <strong>Portfolio addon features of Ndxstudio</strong>
 * Version: 1.0.0
 * Author: the Ndxstudio team
 * Author URI: https://ndxstudio.com/
 * Text Domain: ndxstudio-portfolio
 */

if (! class_exists ( 'NDXSTUDIOPortfolioAddon' )) {

	class NDXSTUDIOPortfolioAddon {

		/**
		 * Instance variable
		 */
		private static $_instance = null;

		/**
		 * Active Modules
		 */
		public $active_modules = array ();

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

		/**
		 * Constructor
		 */
		function __construct() {

			// Set up non-translatable constants first
			$this->ndxstudio_setup_non_translatable_constants();
			$this->ndxstudio_action_hooks();
			$this->ndxstudio_includes();
			add_action('init', array($this, 'ndxstudio_setup_translatable_constants'), 11);
			add_action('init', array($this, 'ndxstudio_load_modules'), 12);

		}

		/**
		 * Define constant if not already set.
		 */
		public function ndxstudio_define_constants( $name, $value ) {
			if ( ! defined( $name ) ) {
				define( $name, $value );
			}
		}

		/**
		 * Configure Non-Translatable Constants
		 */
		public function ndxstudio_setup_non_translatable_constants()
		{
			$this->ndxstudio_define_constants('NDXSTUDIO_PLUGIN_PATH', trailingslashit(plugin_dir_path(__FILE__)));
			$this->ndxstudio_define_constants('NDXSTUDIO_PLUGIN_URL', trailingslashit(plugin_dir_url(__FILE__)));
			$this->ndxstudio_define_constants('NDXSTUDIO_PLUGIN_MODULE_PATH', trailingslashit(plugin_dir_path(__FILE__)) . 'modules');
		}

		/**
		 * Configure Translatable Constants
		 */
		public function ndxstudio_setup_translatable_constants()
		{
			$this->ndxstudio_define_constants('NDXSTUDIO_PLUGIN_NAME', esc_html__('Ndxstudio Portfolio Addon', 'ndxstudio-portfolio'));
			$this->ndxstudio_define_constants('NDXSTUDIO_PB_MODULE_DEFAULT_TITLE', sprintf(esc_html__('%1$s', 'ndxstudio-portfolio'), NDXSTUDIO_PLUGIN_NAME));
		}
		/**
		 * Action Hooks
		 */
		public function ndxstudio_action_hooks() {

			add_action ( 'init', array ( $this, 'ndxstudio_init' ) );
			add_action ( 'plugins_loaded', array( $this, 'ndxstudio_plugins_loaded' ) );
			add_filter ( 'theme_page_templates', array ( $this, 'ndxstudio_add_new_page_template' ) );
			add_filter ( 'template_include', array ( $this, 'ndxstudio_view_project_template' ) );

			add_action ( 'admin_menu', array ( $this, 'ndxstudio_configure_admin_menu_first_set' ), 10 );
			add_action ( 'admin_menu', array ( $this, 'ndxstudio_configure_admin_menu_second_set' ), 30 );
			add_action ( 'parent_file', array ( $this, 'ndxstudio_change_active_menu' ) );
		}

		/**
		 * On Init
		 */
		function ndxstudio_init() {

			load_plugin_textdomain ( 'ndxstudio-portfolio', false, dirname ( plugin_basename ( __FILE__ ) ) . '/languages/' );

			// Register Dependent Styles & Scripts
				require_once NDXSTUDIO_PLUGIN_PATH . 'script-and-styles.php';

		}

		/**
		 * Plugins Load
		 */
		function ndxstudio_plugins_loaded() {

			// Page Builders
				if( did_action( 'elementor/loaded' ) ) {

					// Scan and Include all available page builders
					if(is_dir(NDXSTUDIO_PLUGIN_PATH . 'page-builders')) {

						$ndxstudio_page_builders = scandir(NDXSTUDIO_PLUGIN_PATH . 'page-builders');
						$ndxstudio_page_builders = array_diff($ndxstudio_page_builders, array('..', '.'));

						if ( did_action( 'elementor/loaded' ) && in_array( 'elementor', $ndxstudio_page_builders ) ) {
							require_once NDXSTUDIO_PLUGIN_PATH . 'page-builders/elementor/register-elementor.php';
						}

					}

				} else {
					add_action ('admin_notices', array( $this, 'ndxstudio_pb_plugin_notice' ) );
					return;
				}

		}

		function ndxstudio_pb_plugin_notice() {

			echo '<div class="updated notice is-dismissible">';
				echo '<p>';
					echo sprintf(esc_html__('%1$s requires %2$s or %3$s plugin to be installed and activated on your site','ndxstudio-portfolio'), '<strong>'.esc_html( NDXSTUDIO_PLUGIN_NAME ).'</strong>', '<strong><a href="https://wordpress.org/plugins/elementor/" target="_blank">'.esc_html__('Elementor Page Builder','ndxstudio-portfolio').'</a></strong>' );
				echo '</p>';
				echo '<button type="button" class="notice-dismiss">';
					echo '<span class="screen-reader-text">'.esc_html__('Dismiss this notice.','ndxstudio-portfolio').'</span>';
				echo '</button>';
			echo '</div>';

		}


		/**
		 * Add Custom Templates to page template array
		 */
		function ndxstudio_add_new_page_template( $templates ) {

			$templates = array_merge (
				$templates,
				array (
					'tpl-single-listing.php'  => esc_html__('Portfolio Listings Single Page Template','ndxstudio-portfolio'),
				)
			);

			return $templates;

		}

		/**
		 * Include Custom Templates page from plugin
		 */
		function ndxstudio_view_project_template( $template ) {

			if( is_singular('page') ) {

				global $post;
				$id = $post->ID;
				$file = get_post_meta( $post->ID, '_wp_page_template', true );

				if( 'tpl-single-listing.php' == $file ) {
					if( ! file_exists( get_stylesheet_directory() . '/tpl-single-listing.php' ) ) {
						$template = NDXSTUDIO_PLUGIN_PATH . 'templates/tpl-single-listing.php';
					}
				}

			}

			return $template;

		}

		/**
		 * Configure admin menu - First Set
		 */
		function ndxstudio_configure_admin_menu_first_set() {

			$listing_singular_label = apply_filters( 'listing_label', 'singular' );
			$listing_plural_label   = apply_filters( 'listing_label', 'plural' );
			$category_title         = sprintf( esc_html__('%1$s Category','ndxstudio-portfolio'), $listing_singular_label );

			add_menu_page( sprintf( esc_html__('Portfolio %1$s','ndxstudio-portfolio'), $listing_plural_label ), esc_html__('Portfolio','ndxstudio-portfolio'), 'edit_posts', 'edit.php?post_type=ndxstudio_listings', '', 'dashicons-index-card', 6 );
			add_submenu_page( 'edit.php?post_type=ndxstudio_listings', $category_title, $category_title, 'edit_posts', 'edit-tags.php?taxonomy=ndxstudio_listings_category&post_type=ndxstudio_listings' );
		}

		/**
		 * Configure admin menu - Second Set
		 */
		function ndxstudio_configure_admin_menu_second_set() {

			$listing_singular_label = apply_filters( 'listing_label', 'singular' );
			$amenity_singular_label = apply_filters( 'amenity_label', 'singular' );

			$category_title = sprintf( esc_html__('%1$s Category','ndxstudio-portfolio'), $listing_singular_label );
			$amenity_title = sprintf( esc_html__('%1$s %2$s','ndxstudio-portfolio'), $listing_singular_label, $amenity_singular_label );

			add_submenu_page( 'edit.php?post_type=ndxstudio_listings', $amenity_title, $amenity_title, 'edit_posts', 'edit-tags.php?taxonomy=ndxstudio_listings_amenity&post_type=ndxstudio_listings' );
			add_submenu_page( 'edit.php?post_type=ndxstudio_listings', 'Settings', 'Settings', 'edit_posts', 'ndxstudio-settings-options', 'ndxstudio_settings_options' );
		}

		/**
		 * Update admin menu
		 */
		function ndxstudio_change_active_menu($parent_file) {

			global $submenu_file, $current_screen;
			$taxonomy = $current_screen->taxonomy;
			if ($taxonomy == 'ndxstudio_listings_category') {
				$submenu_file = 'edit-tags.php?taxonomy=ndxstudio_listings_category&post_type=ndxstudio_listings';
				$parent_file = 'edit.php?post_type=ndxstudio_listings';
			} else if ($taxonomy == 'ndxstudio_listings_amenity') {
				$submenu_file = 'edit-tags.php?taxonomy=ndxstudio_listings_amenity&post_type=ndxstudio_listings';
				$parent_file = 'edit.php?post_type=ndxstudio_listings';
			}
			return $parent_file;

		}

		/**
		 * Action Hooks
		 */
		public function ndxstudio_includes() {

			// Register Custom Post Types
			require_once NDXSTUDIO_PLUGIN_PATH . 'custom-post-types/register-post-types.php';

			// Register Shortcodes
			require_once NDXSTUDIO_PLUGIN_PATH . 'shortcodes/shortcodes-default.php';
			require_once NDXSTUDIO_PLUGIN_PATH . 'shortcodes/shortcodes-singlepage.php';

			// Util files
			require_once NDXSTUDIO_PLUGIN_PATH . 'utils/utils-admin.php';
			require_once NDXSTUDIO_PLUGIN_PATH . 'utils/utils.php';
			require_once NDXSTUDIO_PLUGIN_PATH . 'utils/utils-listings.php';
			require_once NDXSTUDIO_PLUGIN_PATH . 'utils/utils-fields.php';

			// Settings
			require_once NDXSTUDIO_PLUGIN_PATH . 'settings/settings.php';

		}

		/**
		 * Scan & Include Active Modules
		 */
		function ndxstudio_load_modules() {

			if(is_dir(NDXSTUDIO_PLUGIN_MODULE_PATH)) {
				$ndxstudio_modules = scandir(NDXSTUDIO_PLUGIN_MODULE_PATH);
				$ndxstudio_modules = array_diff($ndxstudio_modules, array('..', '.', 'pricing'));
				if(is_array($ndxstudio_modules) && !empty($ndxstudio_modules)) {
					rsort($ndxstudio_modules); // To extend search module class in elementor
					$this->active_modules = $ndxstudio_modules;
					foreach($ndxstudio_modules as $ndxstudio_module) {
						$module_path = NDXSTUDIO_PLUGIN_MODULE_PATH . '/'.$ndxstudio_module.'/register-module.php';
						if(file_exists($module_path)) {
							require_once $module_path;
						}
					}
				}
			}

		}

	}

}


if( !function_exists('ndxstudioportfolio_instance') ) {
	function ndxstudioportfolio_instance() {
		return NDXSTUDIOPortfolioAddon::instance();
	}
}

ndxstudioportfolio_instance();