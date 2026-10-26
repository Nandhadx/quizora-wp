<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

if( !class_exists( 'QuizoraProPagecolor' ) ) {
    class QuizoraProPagecolor {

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
            include_once QUIZORA_PRO_DIR_PATH.'modules/pagecolor/metabox/index.php';
        }

        function load_frontend() {
        }
    }
}

QuizoraProPagecolor::instance();