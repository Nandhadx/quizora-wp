<?php
/**
 * Listing Options - Image Effect
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

if( !class_exists( 'Quizora_Woo_Listing_Option_Empty_Rating' ) ) {

    class Quizora_Woo_Listing_Option_Empty_Rating extends Quizora_Woo_Listing_Option_Core {

        private static $_instance = null;

        public $option_slug;

        public $option_name;

        public $option_type;

        public $option_default_value;

        public $option_value_prefix;

        public static function instance() {

            if ( is_null( self::$_instance ) ) {
                self::$_instance = new self();
            }

            return self::$_instance;
        }

        function __construct() {

            $this->option_slug          = 'product-empty-rating';
            $this->option_name          = esc_html__('Show Empty Rating', 'quizora');
            $this->option_type          = array ( 'html' );
            $this->option_default_value = '';
            $this->option_value_prefix  = 'product-';

            $this->render_backend();
        }

        /**
         * Backend Render
         */
        function render_backend() {
            add_filter( 'quizora_woo_custom_product_template_common_options', array( $this, 'woo_custom_product_template_common_options'), 90, 1 );
        }

        /**
         * Custom Product Templates - Options
         */
        function woo_custom_product_template_common_options( $template_options ) {

            array_push( $template_options, $this->setting_args() );

            return $template_options;
        }

        /**
         * Settings Group
         */
        function setting_group() {
            return 'common';
        }

        /**
         * Setting Args
         */
        function setting_args() {
            $settings            =  array ();
            $settings['id']      =  $this->option_slug;
            $settings['type']    =  'switcher';
            $settings['title']   =  $this->option_name;
            $settings['default'] =  $this->option_default_value;

            return $settings;
        }
    }

}

if( !function_exists('quizora_woo_listing_option_empty_rating') ) {
	function quizora_woo_listing_option_empty_rating() {
		return Quizora_Woo_Listing_Option_Empty_Rating::instance();
	}
}

quizora_woo_listing_option_empty_rating();