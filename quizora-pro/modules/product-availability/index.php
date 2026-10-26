<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

if( !class_exists( 'QuizoraProProductAvailability' ) ) {
    class QuizoraProProductAvailability {

        private static $_instance = null;

        public static function instance() {
            if ( is_null( self::$_instance ) ) {
                self::$_instance = new self();
            }

            return self::$_instance;
        }

        function __construct() {
            $this->load_widgets();
            add_action( 'quizora_after_main_css', array( $this, 'enqueue_css_assets' ), 20 );
            add_action( 'admin_enqueue_scripts', array( $this, 'enqueue_js_assets' ) );
        }

        function load_widgets() {
            add_action( 'widgets_init', array( $this, 'register_widgets_init' ) );
        }

        function register_widgets_init() {
            include_once QUIZORA_PRO_DIR_PATH.'modules/product-availability/widget/widget-product-availability.php';
            register_widget('Quizora_Widget_Product_Availability');
        }

        function enqueue_css_assets() {
            wp_enqueue_style( 'quizora-pro-product_availability', QUIZORA_PRO_DIR_URL . 'modules/product-availability/assets/css/style.css', false, QUIZORA_PRO_VERSION, 'all');

        }

        function enqueue_js_assets() {
           
        }

    }
}

QuizoraProProductAvailability::instance();