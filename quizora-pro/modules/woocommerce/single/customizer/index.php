<?php

/**
 * Customizer - Product Single Settings
 */


if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

if( !class_exists( 'Quizora_Pro_Customizer_Single' ) ) {

    class Quizora_Pro_Customizer_Single {

        private static $_instance = null;

        public static function instance() {

            if ( is_null( self::$_instance ) ) {
                self::$_instance = new self();
            }

            return self::$_instance;

        }

        function __construct() {

            add_filter( 'quizora_shop_pro_customizer_default', array( $this, 'default' ) );
            add_action( 'customize_register', array( $this, 'register' ), 15);

        }

        function default( $option ) {

            $settings = quizora_woo_single_core()->woo_default_settings();
            extract($settings);

            $option['ndxstudio-single-product-default-template']           = $product_default_template;
            $option['ndxstudio-single-product-sale-countdown-timer']       = $product_sale_countdown_timer;
            $option['ndxstudio-single-product-enable-size-guide']          = $product_enable_size_guide;
            $option['ndxstudio-single-product-disable-breadcrumb']         = $product_disable_breadcrumb;
            $option['ndxstudio-single-product-addtocart-sticky']           = $product_addtocart_sticky;
            $option['ndxstudio-single-product-show-360-viewer']            = $product_show_360_viewer;
            $option['ndxstudio-single-product-enable-ajax-addtocart']      = $product_enable_ajax_addtocart;

            $option['ndxstudio-single-product-upsell-display']             = $product_upsell_display;
            $option['ndxstudio-single-product-upsell-title']               = $product_upsell_title;
            $option['ndxstudio-single-product-upsell-column']              = $product_upsell_column;
            $option['ndxstudio-single-product-upsell-limit']               = $product_upsell_limit;
            if( $product_upsell_style_template == 'predefined' ) {
                $option['ndxstudio-single-product-upsell-style-template']  = 'predefined-template-'.$product_upsell_style_custom_template;
            } else {
                $option['ndxstudio-single-product-upsell-style-template']  = $product_upsell_style_custom_template;
            }

            $option['ndxstudio-single-product-related-display']            = $product_related_display;
            $option['ndxstudio-single-product-related-title']              = $product_related_title;
            $option['ndxstudio-single-product-related-column']             = $product_related_column;
            $option['ndxstudio-single-product-related-limit']              = $product_related_limit;
            if( $product_related_style_template == 'predefined' ) {
                $option['ndxstudio-single-product-related-style-template'] = 'predefined-template-'.$product_related_style_custom_template;
            } else {
                $option['ndxstudio-single-product-related-style-template'] = $product_related_style_custom_template;
            }

            $option['ndxstudio-single-product-show-sharer-facebook']       = $product_show_sharer_facebook;
            $option['ndxstudio-single-product-show-sharer-delicious']      = $product_show_sharer_delicious;
            $option['ndxstudio-single-product-show-sharer-digg']           = $product_show_sharer_digg;
            $option['ndxstudio-single-product-show-sharer-stumbleupon']    = $product_show_sharer_stumbleupon;
            $option['ndxstudio-single-product-show-sharer-twitter']        = $product_show_sharer_twitter;
            $option['ndxstudio-single-product-show-sharer-googleplus']     = $product_show_sharer_googleplus;
            $option['ndxstudio-single-product-show-sharer-linkedin']       = $product_show_sharer_linkedin;
            $option['ndxstudio-single-product-show-sharer-pinterest']      = $product_show_sharer_pinterest;

            return $option;

        }

        function register( $wp_customize ) {

            $wp_customize->add_panel(
                new Quizora_Customize_Panel(
                    $wp_customize,
                    'woocommerce-single-page-section',
                    array(
                        'title'    => esc_html__('Product Single Page', 'quizora-pro'),
                        'panel'    => 'woocommerce-main-section',
                        'priority' => 40
                    )
                )
            );

                $wp_customize->add_section(
                    new Quizora_Customize_Section(
                        $wp_customize,
                        'woocommerce-single-page-default-section',
                        array(
                            'title'    => esc_html__('Default Settings', 'quizora-pro'),
                            'panel'    => 'woocommerce-single-page-section',
                            'priority' => 10,
                        )
                    )
                );

                $wp_customize->add_section(
                    new Quizora_Customize_Section(
                        $wp_customize,
                        'woocommerce-single-page-upsell-section',
                        array(
                            'title'    => esc_html__('Upsell Settings', 'quizora-pro'),
                            'panel'    => 'woocommerce-single-page-section',
                            'priority' => 20,
                        )
                    )
                );

                $wp_customize->add_section(
                    new Quizora_Customize_Section(
                        $wp_customize,
                        'woocommerce-single-page-related-section',
                        array(
                            'title'    => esc_html__('Related Settings', 'quizora-pro'),
                            'panel'    => 'woocommerce-single-page-section',
                            'priority' => 30,
                        )
                    )
                );

                $wp_customize->add_section(
                    new Quizora_Customize_Section(
                        $wp_customize,
                        'woocommerce-single-page-sociable-share-section',
                        array(
                            'title'    => esc_html__('Sociable Share Settings', 'quizora-pro'),
                            'panel'    => 'woocommerce-single-page-section',
                            'priority' => 40,
                        )
                    )
                );

                $wp_customize->add_section(
                    new Quizora_Customize_Section(
                        $wp_customize,
                        'woocommerce-single-page-sociable-follow-section',
                        array(
                            'title'    => esc_html__('Sociable Follow Settings', 'quizora-pro'),
                            'panel'    => 'woocommerce-single-page-section',
                            'priority' => 50,
                        )
                    )
                );

        }

    }

}


if( !function_exists('quizora_customizer_single') ) {
	function quizora_customizer_single() {
		return Quizora_Pro_Customizer_Single::instance();
	}
}

quizora_customizer_single();