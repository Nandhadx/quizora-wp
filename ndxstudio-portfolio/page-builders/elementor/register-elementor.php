<?php

namespace DTElementor\widgets;

if (! class_exists ( 'NDXSTUDIOPortfolioElementor' )) {

	class NDXSTUDIOPortfolioElementor {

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

		/**
		 * Constructor
		 */
		function __construct() {

			add_action( 'elementor/elements/categories_registered', array( $this, 'ndxstudio_register_category' ) );

			add_action( 'elementor/widgets/register', array( $this, 'ndxstudio_register_widgets' ) );

			add_action( 'elementor/frontend/after_register_styles', array( $this, 'ndxstudio_register_widget_styles' ) );
			add_action( 'elementor/frontend/after_register_scripts', array( $this, 'ndxstudio_register_widget_scripts' ) );

			add_action( 'elementor/preview/enqueue_styles', array( $this, 'ndxstudio_preview_styles') );

		}

		/**
		 * Register category
		 * Add plugin category in elementor
		 */
		public function ndxstudio_register_category( $elements_manager ) {

			$elements_manager->add_category(
				'ndxstudio-default-widgets',array(
					'title' => NDXSTUDIO_PB_MODULE_DEFAULT_TITLE,
					'icon'  => 'font'
				)
			);

			// $ndxstudio_modules = ndxstudioportfolio_instance()->active_modules;
			// if(is_array($ndxstudio_modules) && !empty($ndxstudio_modules)) {
			// 	if(in_array('search', $ndxstudio_modules)) {
			// 		$elements_manager->add_category(
			// 			'ndxstudio-searchform-widgets',array(
			// 				'title' => NDXSTUDIO_PB_MODULE_SEARCHFORM_TITLE,
			// 				'icon'  => 'font'
			// 			)
			// 		);
			// 	}
			// }

		}

		/**
		 * Parse Attributes
		 * Parse shortcode attributes
		 */
		public function ndxstudio_parse_shortcode_attrs( $attrs ) {

			$keys_to_filter = array ( 'animation_duration', 'hide_desktop', 'hide_tablet', 'hide_mobile' );

			$attrs_str = '';
			if(is_array($attrs) && !empty($attrs)) {
				foreach($attrs as $attr_key => $attr) {
                    if(!is_array($attr)) {
                        $first_character = substr($attr_key, 0, 1);
                        if($first_character != '_' && !in_array($attr_key, $keys_to_filter)) {
                            $attrs_str .= $attr_key.'="'.$attr.'" ';
                        }
                    }
				}
			}

			return $attrs_str;

		}

		/**
		 * Register widgets
		 */
		public function ndxstudio_register_widgets( $widgets_manager ) {

			$elementor_modules_path = NDXSTUDIO_PLUGIN_PATH . 'page-builders/elementor/widgets/';

			# Default Modules

				require $elementor_modules_path . 'default/class-listings-listing.php';
				$widgets_manager->register( new NDXSTUDIOPortfolioDfListingsListing() );

			# Listing Single Page Modules

				require $elementor_modules_path . 'single-page/featured-image.php';
				$widgets_manager->register( new NDXSTUDIOPortfolioSpFeaturedImage() );

				require $elementor_modules_path . 'single-page/features.php';
				$widgets_manager->register( new NDXSTUDIOPortfolioSpFeatures() );

				require $elementor_modules_path . 'single-page/contact-details.php';
				$widgets_manager->register( new NDXSTUDIOPortfolioSpContactDetails() );

				require $elementor_modules_path . 'single-page/feature-details-list.php';
				$widgets_manager->register( new NDXSTUDIOPortfolioSpFeaturedList() );

				require $elementor_modules_path . 'single-page/social-links.php';
				$widgets_manager->register( new NDXSTUDIOPortfolioSpSocialLinks() );

				require $elementor_modules_path . 'single-page/utils.php';
				$widgets_manager->register( new NDXSTUDIOPortfolioSpUtils() );

				require $elementor_modules_path . 'single-page/taxonomy.php';
				$widgets_manager->register( new NDXSTUDIOPortfolioSpTaxonomy() );

				require $elementor_modules_path . 'single-page/post-date.php';
				$widgets_manager->register( new NDXSTUDIOPortfolioSpPostDate() );


			# Load Modules Elementor widgets

				$ndxstudio_modules = ndxstudioportfolio_instance()->active_modules;
				if(is_array($ndxstudio_modules) && !empty($ndxstudio_modules)) {
					$search_module_exists = false;
					if(in_array('search', $ndxstudio_modules)) {
						$search_module_exists = true;
					}
					foreach($ndxstudio_modules as $ndxstudio_module) {

						$module_epb_path = NDXSTUDIO_PLUGIN_MODULE_PATH . '/'.$ndxstudio_module.'/page-builders/elementor/';
						$pb_files = glob($module_epb_path.'*.php');

						if(is_array($pb_files) && !empty($pb_files)) {
							foreach($pb_files as $pb_file) {

								$file_base_name = basename($pb_file, '.php');
								$file_base_name = explode('-', $file_base_name);

								if(($file_base_name[0] == 'sf' && $search_module_exists) || ($file_base_name[0] != 'sf')) {

									require $pb_file;

									$class_name = implode('', array_map("ucfirst", $file_base_name));
									$class_name =  'DTElementor\Widgets\NDXSTUDIOPortfolio'.$class_name;

									$widgets_manager->register( new $class_name() );

								}

							}
						}

					}
				}


		}

		/**
		 * Register widgets styles
		 */
		public function ndxstudio_register_widget_styles() {

			ndxstudio_dependent_files_instance()->ndxstudio_register_css_files();

		}


		/**
		 * Register widgets scripts
		 */
		public function ndxstudio_register_widget_scripts() {

			ndxstudio_dependent_files_instance()->ndxstudio_register_js_files();

			# Load Modules Dependent Scripts

				$ndxstudio_modules = ndxstudioportfolio_instance()->active_modules;
				if(is_array($ndxstudio_modules) && !empty($ndxstudio_modules)) {
					foreach($ndxstudio_modules as $ndxstudio_module) {
						$ndxstudio_module = explode('-', $ndxstudio_module);
						$ndxstudio_module = implode('', array_map("ucfirst", $ndxstudio_module));
						$moduleInstance = 'ndxstudio'.$ndxstudio_module.'Module';
						if (class_exists($moduleInstance) && method_exists($moduleInstance, 'ndxstudio_register_dependent_files')) {
							$moduleInstance::ndxstudio_register_dependent_files();
						}
					}
				}

		}


		/**
		 * Editor Preview Style
		 */
		public function ndxstudio_preview_styles() {
		}


	}

}


if( !function_exists('ndxstudioportfolio_elementor_instance') ) {
	function ndxstudioportfolio_elementor_instance() {
		return NDXSTUDIOPortfolioElementor::instance();
	}
}

ndxstudioportfolio_elementor_instance();
?>