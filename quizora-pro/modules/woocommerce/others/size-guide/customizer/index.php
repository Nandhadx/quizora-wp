<?php

/**
 * WooCommerce - Single - Module - 360 Viewer - Customizer Settings
 */


if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

if( !class_exists( 'Quizora_Shop_Customizer_Others_Size_Guide' ) ) {

    class Quizora_Shop_Customizer_Others_Size_Guide {

        private static $_instance = null;

        public static function instance() {

            if ( is_null( self::$_instance ) ) {
                self::$_instance = new self();
            }

            return self::$_instance;

        }

        function __construct() {

            add_filter( 'quizora_woo_single_page_settings', array( $this, 'single_page_settings' ), 10, 1 );
            add_action( 'customize_register', array( $this, 'register' ), 15);

        }

        function single_page_settings( $settings ) {

            $product_enable_size_guide                 = quizora_customizer_settings('ndxstudio-single-product-enable-size-guide' );
            $settings['product_enable_size_guide']     = $product_enable_size_guide;

            return $settings;

        }

        function register( $wp_customize ) {

            /**
            * Option : Enable Size Guide Button
            */
                $wp_customize->add_setting(
                    QUIZORA_CUSTOMISER_VAL . '[ndxstudio-single-product-enable-size-guide]', array(
                        'type' => 'option'
                    )
                );

                $wp_customize->add_control(
                    new Quizora_Customize_Control_Switch(
                        $wp_customize, QUIZORA_CUSTOMISER_VAL . '[ndxstudio-single-product-enable-size-guide]', array(
                            'type'    => 'ndxstudio-switch',
                            'label'   => esc_html__( 'Enable Size Guide Button', 'quizora-pro'),
                            'section' => 'woocommerce-single-page-default-section',
                            'choices' => array(
                                'on'  => esc_attr__( 'Yes', 'quizora-pro' ),
                                'off' => esc_attr__( 'No', 'quizora-pro' )
                            ),
                            'description'   => esc_html__('This option is applicable only for "WooCommerce Default" single page.', 'quizora-pro'),
                        )
                    )
                );

        }

    }

}


if( !function_exists('quizora_shop_customizer_others_size_guide') ) {
	function quizora_shop_customizer_others_size_guide() {
		return Quizora_Shop_Customizer_Others_Size_Guide::instance();
	}
}

quizora_shop_customizer_others_size_guide();