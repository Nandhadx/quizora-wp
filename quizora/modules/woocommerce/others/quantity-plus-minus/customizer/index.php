<?php

/**
 * WooCommerce - Others - Quantity Plus Minus - Customizer Settings
 */


if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

if( !class_exists( 'Quizora_Shop_Customizer_Others_Quantity_Plus_Minus' ) ) {

    class Quizora_Shop_Customizer_Others_Quantity_Plus_Minus {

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

            $enable_quantity_plusminus             = quizora_customizer_settings('ndxstudio-woo-others-enable-quantity-plusminus' );
            $settings['enable_quantity_plusminus'] = $enable_quantity_plusminus;
            $enable_quantity_modern             = quizora_customizer_settings('ndxstudio-woo-others-enable-quantity-modern' );
            $settings['enable_quantity_modern'] = $enable_quantity_modern;

            return $settings;

        }

        function register( $wp_customize ) {

            /**
             * Option : Enable Quantity Plus Minus
             */

               $wp_customize->add_setting(
                    QUIZORA_CUSTOMISER_VAL . '[ndxstudio-woo-others-enable-quantity-modern]', array(
                        'type' => 'option',
                        'sanitize_callback' => 'wp_filter_nohtml_kses'
                    )
                );
                   $wp_customize->add_control(
                    new Quizora_Customize_Control_Switch(
                        $wp_customize, QUIZORA_CUSTOMISER_VAL . '[ndxstudio-woo-others-enable-quantity-modern]', array(
                            'type'    => 'ndxstudio-switch',
                            'label'   => esc_html__( 'Enable Quantity Modern', 'quizora'),
                            'section' => 'woocommerce-others-section',
                            'choices' => array(
                                'on'  => esc_attr__( 'Yes', 'quizora' ),
                                'off' => esc_attr__( 'No', 'quizora' )
                            )
                        )
                    )
                );


                $wp_customize->add_setting(
                    QUIZORA_CUSTOMISER_VAL . '[ndxstudio-woo-others-enable-quantity-plusminus]', array(
                        'type' => 'option',
                        'sanitize_callback' => 'wp_filter_nohtml_kses'
                    )
                );
                

                $wp_customize->add_control(
                    new Quizora_Customize_Control_Switch(
                        $wp_customize, QUIZORA_CUSTOMISER_VAL . '[ndxstudio-woo-others-enable-quantity-plusminus]', array(
                            'type'    => 'ndxstudio-switch',
                            'label'   => esc_html__( 'Enable Quantity Plus Minus', 'quizora'),
                            'section' => 'woocommerce-others-section',
                            'choices' => array(
                                'on'  => esc_attr__( 'Yes', 'quizora' ),
                                'off' => esc_attr__( 'No', 'quizora' )
                            )
                        )
                    )
                );

        }

    }

}


if( !function_exists('quizora_shop_customizer_others_quantity_plus_minus') ) {
	function quizora_shop_customizer_others_quantity_plus_minus() {
		return Quizora_Shop_Customizer_Others_Quantity_Plus_Minus::instance();
	}
}

quizora_shop_customizer_others_quantity_plus_minus();