<?php

/**
 * Listing Options - Overlay Effect
 */


if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

if( !class_exists( 'Quizora_Woo_Listing_Option_Overlay_Effect' ) ) {

    class Quizora_Woo_Listing_Option_Overlay_Effect extends Quizora_Woo_Listing_Option_Core {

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

            $this->option_slug          = 'product-overlay-effect';
            $this->option_name          = esc_html__('Overlay Effect', 'quizora');
            $this->option_type          = array ( 'class', 'value-css' );
            $this->option_default_value = '';
            $this->option_value_prefix  = 'product-overlay-';

            $this->render_backend();

        }

        /*
        Backend Render
        */

            function render_backend() {

                /* Custom Product Templates - Options */
                    add_filter( 'quizora_woo_custom_product_template_hover_options', array( $this, 'woo_custom_product_template_hover_options'), 20, 1 );

            }

        /*
        Custom Product Templates - Options
        */
            function woo_custom_product_template_hover_options( $template_options ) {

                array_push( $template_options, $this->setting_args() );

                return $template_options;

            }

        /*
        Setting Group
        */
            function setting_group() {

                return 'hover';

            }

        /*
        Setting Arguments
        */
            function setting_args() {

                $settings                                 =  array ();

                $settings['id']                           =  $this->option_slug;
                $settings['type']                         =  'select';
                $settings['title']                        =  $this->option_name;
                $settings['options']                      =  array (
                    ''                                    => esc_html__('None', 'quizora'),
                    'product-overlay-fixed'               => esc_html__('Fixed', 'quizora'),
                    'product-overlay-toptobottom'         => esc_html__('Top to Bottom', 'quizora'),
                    'product-overlay-bottomtotop'         => esc_html__('Bottom to Top', 'quizora'),
                    'product-overlay-righttoleft'         => esc_html__('Right to Left', 'quizora'),
                    'product-overlay-lefttoright'         => esc_html__('Left to Right', 'quizora'),
                    'product-overlay-middle'              => esc_html__('Middle', 'quizora'),
                    'product-overlay-middleradial'        => esc_html__('Middle Radial', 'quizora'),
                    'product-overlay-gradienttoptobottom' => esc_html__('Gradient - Top to Bottom', 'quizora'),
                    'product-overlay-gradientbottomtotop' => esc_html__('Gradient - Bottom to Top', 'quizora'),
                    'product-overlay-gradientrighttoleft' => esc_html__('Gradient - Right to Left', 'quizora'),
                    'product-overlay-gradientlefttoright' => esc_html__('Gradient - Left to Right', 'quizora'),
                    'product-overlay-gradientradial'      => esc_html__('Gradient - Radial', 'quizora'),
                    'product-overlay-flash'               => esc_html__('Flash', 'quizora'),
                    'product-overlay-scale'               => esc_html__('Scale', 'quizora'),
                    'product-overlay-horizontalelastic'   => esc_html__('Horizontal - Elastic', 'quizora'),
                    'product-overlay-verticalelastic'     => esc_html__('Vertical - Elastic', 'quizora')
                );
                $settings['default']                      =  $this->option_default_value;

                return $settings;

            }

    }

}

if( !function_exists('quizora_woo_listing_option_overlay_effect') ) {
	function quizora_woo_listing_option_overlay_effect() {
		return Quizora_Woo_Listing_Option_Overlay_Effect::instance();
	}
}

quizora_woo_listing_option_overlay_effect();