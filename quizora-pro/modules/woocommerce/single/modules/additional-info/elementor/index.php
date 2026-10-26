<?php

/**
 * WooCommerce - Elementor Single Widgets Core Class
 */

namespace QuizoraElementor\widgets;

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

class Quizora_Shop_Elementor_Single_Additional_Info_Widgets {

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

		$this->quizora_shop_load_ai_modules();

		add_action( 'quizora_shop_register_widget_styles', array( $this, 'quizora_shop_register_widget_styles' ), 10, 1 );
		add_action( 'quizora_shop_register_widget_scripts', array( $this, 'quizora_shop_register_widget_scripts' ), 10, 1 );

		add_action( 'quizora_shop_preview_styles', array( $this, 'quizora_shop_preview_styles') );

	}

	/**
	 * Init
	 */
	function quizora_shop_load_ai_modules() {

		require quizora_shop_single_module_additional_info()->module_dir_path() . 'elementor/utils.php';

	}

	/**
	 * Register widgets styles
	 */
	function quizora_shop_register_widget_styles( $suffix ) {

		wp_register_style( 'ndxstudio-shop-additional-info',
			quizora_shop_single_module_additional_info()->module_dir_url() . 'assets/css/style'.$suffix.'.css',
			array()
		);

	}

	/**
	 * Register widgets scripts
	 */
	function quizora_shop_register_widget_scripts( $suffix ) {

		wp_register_script( 'ndxstudio-shop-additional-info',
			quizora_shop_single_module_additional_info()->module_dir_url() . 'assets/js/scripts'.$suffix.'.js',
			array( 'jquery' ),
			false,
			true
		);

	}

	/**
	 * Editor Preview Style
	 */
	function quizora_shop_preview_styles() {

		wp_enqueue_style( 'ndxstudio-shop-additional-info' );

	}

}

Quizora_Shop_Elementor_Single_Additional_Info_Widgets::instance();