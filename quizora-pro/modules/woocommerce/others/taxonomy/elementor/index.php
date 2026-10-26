<?php

/**
 * WooCommerce - Elementor Taxonomy Widgets Core Class
 */

namespace QuizoraElementor\widgets;

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

class Quizora_Shop_Elementor_Taxonomy_Widgets {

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

		add_action( 'quizora_shop_register_widgets', array( $this, 'quizora_shop_register_widgets' ), 10, 1 );

		add_action( 'quizora_shop_register_widget_styles', array( $this, 'quizora_shop_register_widget_styles' ), 10, 1 );
		add_action( 'quizora_shop_register_widget_scripts', array( $this, 'quizora_shop_register_widget_scripts' ), 10, 1 );

		add_action( 'quizora_shop_preview_styles', array( $this, 'quizora_shop_preview_styles') );

	}

	/**
	 * Register widgets
	 */
	function quizora_shop_register_widgets( $widgets_manager ) {

		require quizora_shop_others_taxonomy()->module_dir_path() . 'elementor/widgets/product-cat/class-product-cat.php';
		$widgets_manager->register( new Quizora_Shop_Widget_Product_Cat() );

		require quizora_shop_others_taxonomy()->module_dir_path() . 'elementor/widgets/product-cat-single/class-product-cat-single.php';
		$widgets_manager->register( new Quizora_Shop_Widget_Product_Cat_Single() );

	}

	/**
	 * Register widgets styles
	 */
	function quizora_shop_register_widget_styles( $suffix ) {

		# Product Cat
			wp_register_style( 'ndxstudio-shop-product-cat',
				quizora_shop_others_taxonomy()->module_dir_url() . 'assets/css/style'.$suffix.'.css',
				array()
			);

		# Product Cat Single
			wp_register_style( 'ndxstudio-shop-product-cat-single',
				quizora_shop_others_taxonomy()->module_dir_url() . 'assets/css/style'.$suffix.'.css',
				array()
			);

	}

	/**
	 * Register widgets scripts
	 */
	function quizora_shop_register_widget_scripts( $suffix ) {

		# Product Cat
			wp_register_script( 'ndxstudio-shop-product-cat-js',
				quizora_shop_others_taxonomy()->module_dir_url() . 'assets/js/carousel.js',
				array()
			);
			# Product Cat
			wp_register_script( 'ndxstudio-shop-product-cat-js-swiper',
			quizora_shop_others_taxonomy()->module_dir_url() . 'assets/js/swiper.min.js',
				array()
			);
	}

	/**
	 * Editor Preview Style
	 */
	function quizora_shop_preview_styles() {

		# Product Cat
			wp_enqueue_style( 'ndxstudio-shop-product-cat' );

		# Product Cat Single
			wp_enqueue_style( 'ndxstudio-shop-product-cat-single' );

	}

}

Quizora_Shop_Elementor_Taxonomy_Widgets::instance();