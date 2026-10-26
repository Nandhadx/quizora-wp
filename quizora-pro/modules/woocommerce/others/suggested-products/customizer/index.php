<?php

/**
 * WooCommerce - Single - Module - Suggested Products - Customizer Settings
 */


if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

if( !class_exists( 'Quizora_Shop_Customizer_Others_Suggested_Products' ) ) {

    class Quizora_Shop_Customizer_Others_Suggested_Products {

        private static $_instance = null;

        public static function instance() {

            if ( is_null( self::$_instance ) ) {
                self::$_instance = new self();
            }

            return self::$_instance;

        }

        function __construct() {

            add_filter( 'quizora_woo_others_settings', array( $this, 'others_settings' ), 10, 1 );
            add_action( 'customize_register', array( $this, 'register' ), 15);

        }

        function others_settings( $settings ) {

            $enable_suggested_products                 = quizora_customizer_settings('ndxstudio-woo-others-enable-suggested-products' );
            $settings['enable_suggested_products']     = $enable_suggested_products;

            return $settings;

        }

        function register( $wp_customize ) {

            /**
            * Option : Enable Suggested Products
            */
                $wp_customize->add_setting(
                    QUIZORA_CUSTOMISER_VAL . '[ndxstudio-woo-others-enable-suggested-products]', array(
                        'type' => 'option'
                    )
                );

                $wp_customize->add_control(
                    new Quizora_Customize_Control_Switch(
                        $wp_customize, QUIZORA_CUSTOMISER_VAL . '[ndxstudio-woo-others-enable-suggested-products]', array(
                            'type'    => 'ndxstudio-switch',
                            'label'   => esc_html__( 'Enable Suggested Products', 'quizora-pro'),
                            'section' => 'woocommerce-others-section',
                            'choices' => array(
                                'on'  => esc_attr__( 'Yes', 'quizora-pro' ),
                                'off' => esc_attr__( 'No', 'quizora-pro' )
                            ),
                            'description'   => esc_html__('Enable suggested products sticky section.', 'quizora-pro'),
                        )
                    )
                );

        }

    }

}


if( !function_exists('quizora_shop_customizer_others_suggested_products') ) {
	function quizora_shop_customizer_others_suggested_products() {
		return Quizora_Shop_Customizer_Others_Suggested_Products::instance();
	}
}

quizora_shop_customizer_others_suggested_products();