<?php

/**
 * Listing Customizer - Product Single - Default Settings
 */


if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

if( !class_exists( 'Quizora_Shop_Customizer_Single_Default' ) ) {

    class Quizora_Shop_Customizer_Single_Default {

        private static $_instance = null;

        public static function instance() {

            if ( is_null( self::$_instance ) ) {
                self::$_instance = new self();
            }

            return self::$_instance;

        }

        function __construct() {

            add_filter( 'quizora_woo_single_page_settings', array( $this, 'single_page_settings' ), 10, 1 );
            add_action( 'customize_register', array( $this, 'register' ), 40);
            add_action( 'quizora_hook_content_before', array( $this, 'woo_handle_product_breadcrumb' ), 10);

        }

        function single_page_settings( $settings ) {

            $product_disable_breadcrumb                 = quizora_customizer_settings('ndxstudio-single-product-disable-breadcrumb' );
            $settings['product_disable_breadcrumb']     = $product_disable_breadcrumb;

            $product_title_breadcrumb                 = quizora_customizer_settings('ndxstudio-single-product-title-breadcrumb' );
            $settings['product_title_breadcrumb']     = $product_title_breadcrumb;

            return $settings;

        }

        function register( $wp_customize ) {

            /**
            * Option : Disable Breadcrumb
            */
                $wp_customize->add_setting(
                    QUIZORA_CUSTOMISER_VAL . '[ndxstudio-single-product-disable-breadcrumb]', array(
                        'type' => 'option',
                    )
                );

                $wp_customize->add_control(
                    new Quizora_Customize_Control_Switch(
                        $wp_customize, QUIZORA_CUSTOMISER_VAL . '[ndxstudio-single-product-disable-breadcrumb]', array(
                            'type'    => 'ndxstudio-switch',
                            'label'   => esc_html__( 'Disable Breadcrumb', 'quizora-shop'),
                            'section' => 'woocommerce-single-page-default-section',
                            'choices' => array(
                                'on'  => esc_attr__( 'Yes', 'quizora-shop' ),
                                'off' => esc_attr__( 'No', 'quizora-shop' )
                            )
                        )
                    )
                );

            /**
            * Option : Show Title in Breadcrumb
            */
                $wp_customize->add_setting(
                    QUIZORA_CUSTOMISER_VAL . '[ndxstudio-single-product-title-breadcrumb]', array(
                        'type' => 'option',
                    )
                );

                $wp_customize->add_control(
                    new Quizora_Customize_Control_Switch(
                        $wp_customize, QUIZORA_CUSTOMISER_VAL . '[ndxstudio-single-product-title-breadcrumb]', array(
                            'type'    => 'ndxstudio-switch',
                            'label'   => esc_html__( 'Product Title in Breadcrumb', 'quizora-shop'),
                            'section' => 'woocommerce-single-page-default-section',
                            'choices' => array(
                                'on'  => esc_attr__( 'Yes', 'quizora-shop' ),
                                'off' => esc_attr__( 'No', 'quizora-shop' )
                            ),
                            'description'   => esc_html__('If you like to show title in breadcrumb section.', 'quizora-shop')
                        )
                    )
                );

        }

        function woo_handle_product_breadcrumb() {

            if(is_product() && quizora_customizer_settings('ndxstudio-single-product-disable-breadcrumb' )) {
                remove_action('quizora_breadcrumb', 'quizora_breadcrumb_template');
            }

        }

    }

}


if( !function_exists('quizora_shop_customizer_single_default') ) {
	function quizora_shop_customizer_single_default() {
		return Quizora_Shop_Customizer_Single_Default::instance();
	}
}

quizora_shop_customizer_single_default();