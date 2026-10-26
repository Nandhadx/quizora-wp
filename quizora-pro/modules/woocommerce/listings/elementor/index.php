<?php

/**
 * WooCommerce - Elementor Listings Widgets Core Class
 */

namespace QuizoraElementor\widgets;

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

class Quizora_Pro_Elementor_Listings_Widgets {

	/**
	 * A Reference to an instance of this class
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

		$this->quizora_shop_load_modules();

		add_action( 'quizora_shop_register_widgets', array( $this, 'quizora_shop_register_widgets' ), 10, 1 );

		add_action( 'quizora_shop_register_widget_styles', array( $this, 'quizora_shop_register_widget_styles' ), 10, 1 );
		add_action( 'quizora_shop_register_widget_scripts', array( $this, 'quizora_shop_register_widget_scripts' ), 10, 1 );

		add_action( 'quizora_shop_preview_styles', array( $this, 'quizora_shop_preview_styles') );
		add_action( 'quizora_shop_preview_scripts', array( $this, 'quizora_shop_preview_scripts') );

	}

	/**
	 * Init
	 */
	function quizora_shop_load_modules() {

		require QUIZORA_PRO_DIR_PATH . 'modules/woocommerce/listings/elementor/widgets/products/shortcodes.php';

	}

	/**
	 * Register widgets
	 */
	function quizora_shop_register_widgets( $widgets_manager ) {

		require QUIZORA_PRO_DIR_PATH . 'modules/woocommerce/listings/elementor/widgets/products/class-widget-products.php';
		$widgets_manager->register( new Quizora_Shop_Widget_Products() );

	}

	/**
	 * Register widgets styles
	 */
	function quizora_shop_register_widget_styles( $suffix ) {

		# Swiper
			wp_register_style( 'css-swiper',
				QUIZORA_PRO_DIR_URL . 'modules/woocommerce/listings/elementor/widgets/products/assets/css/swiper.min'.$suffix.'.css',
				array()
			);

		# Carousel
			wp_register_style( 'ndxstudio-shop-products-carousel',
				QUIZORA_MODULE_URI . '/woocommerce/assets/css/carousel.css',
				array()
			);

		# Products
			wp_register_style( 'ndxstudio-shop-products',
				QUIZORA_PRO_DIR_URL . 'modules/woocommerce/listings/elementor/widgets/products/assets/css/style'.$suffix.'.css',
				array()
			);

	}

	/**
	 * Register widgets scripts
	 */
	function quizora_shop_register_widget_scripts( $suffix ) {

		# Swiper
			wp_register_script( 'product-jquery-swiper',
				QUIZORA_PRO_DIR_URL . 'modules/woocommerce/listings/elementor/widgets/products/assets/js/swiper.min'.$suffix.'.js',
				array( 'jquery' ),
				false,
				true
			);

		# Products
			wp_register_script( 'ndxstudio-shop-products',
				QUIZORA_PRO_DIR_URL . 'modules/woocommerce/listings/elementor/widgets/products/assets/js/script'.$suffix.'.js',
				array( 'jquery' ),
				false,
				true
			);

			wp_localize_script('ndxstudio-shop-products', 'ndxstudioShopScObjects',  array (
				'ajaxurl' => esc_url( admin_url('admin-ajax.php') )
			));


		# Products Admin
			wp_register_script( 'ndxstudio-shop-admin',
				QUIZORA_PRO_DIR_URL . 'modules/woocommerce/listings/elementor/widgets/products/assets/js/admin'.$suffix.'.js',
				array( 'jquery' ),
				false,
				true
			);

	}

	/**
	 * Editor Preview Style
	 */
	function quizora_shop_preview_styles() {

		# Products
			wp_enqueue_style( 'swiper' );
			wp_enqueue_style( 'ndxstudio-shop-products' );

	}

	/**
	 * Editor Preview Script
	 */
	function quizora_shop_preview_scripts() {

		# Products Admin
			wp_enqueue_script( 'ndxstudio-shop-admin' );

	}

}

Quizora_Pro_Elementor_Listings_Widgets::instance();