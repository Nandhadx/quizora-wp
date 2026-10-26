<?php
/**
 * Listing Options - Image Effect
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

if( !class_exists( 'Quizora_Woo_Listing_Option_Hover_Image_Effect' ) ) {

    class Quizora_Woo_Listing_Option_Hover_Image_Effect extends Quizora_Woo_Listing_Option_Core {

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

            $this->option_slug          = 'product-hover-image-effect';
            $this->option_name          = esc_html__('Image Effect', 'quizora');
            $this->option_type          = array ( 'class', 'value-css' );
            $this->option_default_value = '';
            $this->option_value_prefix  = 'product-hover-image-';

            $this->render_backend();
        }

        /**
         * Backend Render
         */
        function render_backend() {
            add_filter( 'quizora_woo_custom_product_template_hover_options', array( $this, 'woo_custom_product_template_hover_options'), 10, 1 );
        }

        /**
         * Custom Product Templates - Options
         */
        function woo_custom_product_template_hover_options( $template_options ) {

            array_push( $template_options, $this->setting_args() );

            return $template_options;
        }

        /**
         * Settings Group
         */
        function setting_group() {
            return 'hover';
        }

        /**
         * Setting Args
         */
        function setting_args() {
            $settings            =  array ();
            $settings['id']      =  $this->option_slug;
            $settings['type']    =  'select';
            $settings['title']   =  $this->option_name;
            $settings['options'] =  array (
                ''                                => esc_html__('None', 'quizora'),
                'product-hover-image-blur'        => esc_html__('Blur', 'quizora'),
                'product-hover-image-blackwhite'  => esc_html__('Black & White', 'quizora'),
                'product-hover-image-fadeinleft'  => esc_html__('Fade In Left', 'quizora'),
                'product-hover-image-fadeinright' => esc_html__('Fade In Right', 'quizora'),
                'product-hover-image-rotate'      => esc_html__('Rotate', 'quizora'),
                'product-hover-image-rotatealt'   => esc_html__('Rotate - Alt', 'quizora'),
                'product-hover-image-scalein'     => esc_html__('Scale In', 'quizora'),
                'product-hover-image-scaleout'    => esc_html__('Scale Out', 'quizora'),
                'product-hover-image-floatout'    => esc_html__('Float Up', 'quizora')

            );
            $settings['default'] =  $this->option_default_value;

            return $settings;
        }
    }

}

if( !function_exists('quizora_woo_listing_option_hover_image_effect') ) {
	function quizora_woo_listing_option_hover_image_effect() {
		return Quizora_Woo_Listing_Option_Hover_Image_Effect::instance();
	}
}

quizora_woo_listing_option_hover_image_effect();