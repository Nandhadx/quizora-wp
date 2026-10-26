<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

if( !class_exists( 'QuizoraProSearch' ) ) {
    class QuizoraProSearch {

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
        }

        function load_widgets() {
            add_action( 'widgets_init', array( $this, 'register_widgets_init' ) );
        }

        function register_widgets_init() {
            include_once QUIZORA_PRO_DIR_PATH.'modules/search/widget/widget-search.php';
            register_widget('Quizora_Widget_Search');
        }
        function enqueue_css_assets() {
            wp_enqueue_style( 'quizora-pro-search', QUIZORA_PRO_DIR_URL . 'modules/search/assets/css/style.css', false, QUIZORA_PRO_VERSION, 'all');

        }


    }
}

QuizoraProSearch::instance();