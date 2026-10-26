<?php

if (! class_exists ( 'NdxstudioElementorRegister' )) {

	class NdxstudioElementorRegister {

		private static $_instance = null;

		public static function instance() {

			if ( is_null( self::$_instance ) ) {
				self::$_instance = new self();
			}

			return self::$_instance;
		}

		function __construct() {

			require_once NDXSTUDIO_ELEMENTOR_ADDON_DIR_PATH . 'inc/helper.php';
			require_once NDXSTUDIO_ELEMENTOR_ADDON_DIR_PATH . 'inc/core/columns/register.php';
			require_once NDXSTUDIO_ELEMENTOR_ADDON_DIR_PATH . 'inc/core/widgets/register.php';
			require_once NDXSTUDIO_ELEMENTOR_ADDON_DIR_PATH . 'inc/settings.php';

			add_action( 'elementor/editor/after_enqueue_scripts', array( $this, 'register_elementor_editor_scripts' ) );
			add_filter( 'elementor/editor/localize_settings', array( $this, 'register_localize_settings' )  );
			add_action( 'elementor/elements/categories_registered', array( $this, 'register_category' ) );
			add_action( 'elementor/widgets/register', array( $this, 'register_widgets' ), 10 );
			add_action( 'init', array( $this, 'register_shortcodes' ), 0 );
			add_action( 'elementor/frontend/after_enqueue_scripts',  array( $this, 'enqueue_scripts' ), 10 );

		}

		public function register_elementor_editor_scripts(){
			wp_enqueue_script( 'ndxstudio-elementor-editor', NDXSTUDIO_ELEMENTOR_ADDON_DIR_URL . 'assets/js/elementor-editor.js', array ('jquery'), NDXSTUDIO_ELEMENTOR_ADDON_VERSION, true );
		}

		public function register_localize_settings ($settings) {
			$settings = apply_filters( 'ndxstudio_elementor_localize_settings', $settings );
			return $settings;
		}

		public function register_category( $elements_manager ) {

			$elements_manager->add_category(
				'ndxstudio-widgets',
                array (
					'title' => NDXSTUDIO_ELEMENTOR_ADDON_NAME,
					'icon'  => 'font'
				)
			);

		}

		public function register_widgets( $widgets_manager ) {

			require_once NDXSTUDIO_ELEMENTOR_ADDON_DIR_PATH . 'inc/register-widget-base.php';

			foreach( glob( NDXSTUDIO_ELEMENTOR_ADDON_DIR_PATH. 'inc/widgets/*/class-widget-elementor.php'  ) as $elementor_item ) {
				include_once $elementor_item;
			}

		}

		public function register_shortcodes() {

			foreach( glob( NDXSTUDIO_ELEMENTOR_ADDON_DIR_PATH. 'inc/common-controls/*/register.php'  ) as $base_item ) {
				include_once $base_item;
			}

			foreach( glob( NDXSTUDIO_ELEMENTOR_ADDON_DIR_PATH. 'inc/widgets/*/class-widget-base.php'  ) as $base_item ) {
				include_once $base_item;
			}

			do_action('ndxstudio_elementor_register_shortcodes');

		}

		public function enqueue_scripts() {

            wp_dequeue_style( 'e-animations' );
			wp_enqueue_style( 'ndxstudio-e-animations', NDXSTUDIO_ELEMENTOR_ADDON_DIR_URL . 'assets/css/animations.min.css', false, NDXSTUDIO_ELEMENTOR_ADDON_VERSION, 'all');

		}

	}

}


if( !function_exists('ndxstudio_elementor_register') ) {
	function ndxstudio_elementor_register() {
		return NdxstudioElementorRegister::instance();
	}
}

ndxstudio_elementor_register();
?>