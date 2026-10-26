<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

if( !class_exists( 'QuizoraPlusSiteCustomLoader' ) ) {
    class QuizoraPlusSiteCustomLoader {

        private static $_instance = null;

        public static function instance() {
            if ( is_null( self::$_instance ) ) {
                self::$_instance = new self();
            }

            return self::$_instance;
        }

        function __construct() {
            add_filter( 'quizora_loader_layouts', array( $this, 'add_option' ) );

            $site_loader = quizora_customizer_settings( 'site_loader' );

            if( $site_loader == 'custom-loader' ) {

                add_action( 'quizora_after_main_css', array( $this, 'enqueue_assets' ) );

                /**
                 * filter: quizora_primary_color_style - to use primary color
                 * filter: quizora_secondary_color_style - to use secondary color
                 * filter: quizora_tertiary_color_style - to use tertiary color
                 */
                add_filter( 'quizora_primary_color_style', array( $this, 'primary_color_css' ) );
                add_filter( 'quizora_tertiary_color_style', array( $this, 'tertiary_color_style' ) );
            }

        }

        function add_option( $options ) {
            $options['custom-loader'] = esc_html__('Custom Loader', 'quizora-plus');
            return $options;
        }

        function enqueue_assets() {
            wp_enqueue_style( 'site-loader', QUIZORA_PLUS_DIR_URL . 'modules/site-loader/layouts/custom-loader/assets/css/custom-loader.css', false, QUIZORA_PLUS_VERSION, 'all' );
        }

        function primary_color_css( $style ) {
            $style .= ".custom_loader { background-color:var( --ndxstudioBodyBGColor );}";
            return $style;
        }

        function tertiary_color_style( $style ) {
            $style .= ".custom_loader:before { background-color:var( --ndxstudioTertiaryColor );}";
            return $style;
        }
    }
}

QuizoraPlusSiteCustomLoader::instance();