<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

if( !class_exists( 'QuizoraPro404' ) ) {
    class QuizoraPro404 {

        private static $_instance = null;

        public static function instance() {
            if ( is_null( self::$_instance ) ) {
                self::$_instance = new self();
            }

            return self::$_instance;
        }

        function __construct() {
            $this->load_modules();
        }
        function load_modules() {
            include_once QUIZORA_PRO_DIR_PATH.'modules/404/customizer/index.php';
            include_once QUIZORA_PRO_DIR_PATH.'modules/404/template-loader.php';
        }

    }
}

QuizoraPro404::instance();