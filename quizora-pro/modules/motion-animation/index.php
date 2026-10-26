<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

if( !class_exists( 'QuizoraProMotionAnimation' ) ) {
    class QuizoraProMotionAnimation {

        private static $_instance = null;

        private $disable_motion_animation_effect = false;

        public static function instance() {
            if ( is_null( self::$_instance ) ) {
                self::$_instance = new self();
            }

            return self::$_instance;
        }

        function __construct() {
            $this->disable_motion_animation_effect = quizora_customizer_settings( 'disable_motion_animation_effect' );
            $this->load_modules();
            $this->frontend();
        }

        function load_modules() {
            include_once QUIZORA_PRO_DIR_PATH.'modules/motion-animation/customizer/index.php';
        }

        function frontend() {
            if($this->disable_motion_animation_effect) {
                add_action( 'quizora_after_main_css', array( $this, 'enqueue_assets' ) );
                add_action( 'body_class', array( $this, 'add_body_class' ) );
            }
        }

        function enqueue_assets() {
            if($this->disable_motion_animation_effect) {
                wp_enqueue_style( 'quizora-motion-animation', QUIZORA_PRO_DIR_URL . 'modules/motion-animation/assets/css/motion-animation.css', false, QUIZORA_PRO_VERSION, 'all');
            }
        }

        function add_body_class( $classes ) {

            if ( $this->disable_motion_animation_effect ) {
                $classes[] = 'quizora-motion-animation-disabled';
            }

            return $classes;
        }


    }
}

QuizoraProMotionAnimation::instance();