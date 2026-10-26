<?php

/**
 * Listing Customizer - Shop Settings
 */


if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

if( !class_exists( 'Quizora_Pro_Listing_Customizer_Shop' ) ) {

    class Quizora_Pro_Listing_Customizer_Shop {

        private static $_instance = null;

        public static function instance() {

            if ( is_null( self::$_instance ) ) {
                self::$_instance = new self();
            }

            return self::$_instance;

        }

        function __construct() {

            add_filter( 'quizora_shop_pro_customizer_default', array( $this, 'default' ) );
            add_filter( 'quizora_woo_shop_page_default_settings', array( $this, 'shop_page_default_settings' ), 10, 1 );
            add_action( 'customize_register', array( $this, 'register' ), 15);

        }

        function default( $option ) {

            $settings = quizora_woo_listing_shop()->woo_default_settings();
            extract($settings);

            if( $product_style_template == 'predefined' ) {
                $option['ndxstudio-woo-shop-page-product-style-template'] = 'predefined-template-'.$product_style_custom_template;
            } else {
                $option['ndxstudio-woo-shop-page-product-style-template'] = $product_style_custom_template;
            }

            $option['ndxstudio-woo-shop-page-product-per-page']  = $product_per_page;
            $option['ndxstudio-woo-shop-page-product-layout']    = $product_layout;

            // Default Values from Shop Plugin
            $option['ndxstudio-woo-shop-page-show-sorter-on-header']  = $show_sorter_on_header;
            $option['ndxstudio-woo-shop-page-sorter-header-elements'] = $sorter_header_elements;
            $option['ndxstudio-woo-shop-page-show-sorter-on-footer']  = $show_sorter_on_footer;
            $option['ndxstudio-woo-shop-page-sorter-footer-elements'] = $sorter_footer_elements;

            return $option;

        }

        function shop_page_default_settings( $settings ) {

            $product_style_custom_template = quizora_customizer_settings('ndxstudio-woo-shop-page-product-style-template' );
            if( isset($product_style_custom_template) && !empty($product_style_custom_template) ) {
                $settings['product_style_template']        = 'custom';
                $settings['product_style_custom_template'] = $product_style_custom_template;
            }

            $product_per_page              = quizora_customizer_settings('ndxstudio-woo-shop-page-product-per-page' );
            $settings['product_per_page']  = $product_per_page;

            $product_layout                = quizora_customizer_settings('ndxstudio-woo-shop-page-product-layout' );
            $settings['product_layout']    = $product_layout;

            return $settings;

        }

        function register( $wp_customize ) {

            $wp_customize->add_section(
                new Quizora_Customize_Section(
                    $wp_customize,
                    'woocommerce-shop-page-section',
                    array(
                        'title'    => esc_html__('Shop Page', 'quizora-pro'),
                        'panel'    => 'woocommerce-main-section',
                        'priority' => 10,
                    )
                )
            );

                /**
                 * Option : Product Style Template
                 */
                    $wp_customize->add_setting(
                        QUIZORA_CUSTOMISER_VAL . '[ndxstudio-woo-shop-page-product-style-template]', array(
                            'type'              => 'option',
                        )
                    );

                    $wp_customize->add_control(
                        new Quizora_Customize_Control(
                            $wp_customize, QUIZORA_CUSTOMISER_VAL . '[ndxstudio-woo-shop-page-product-style-template]', array(
                                'type'     => 'select',
                                'label'    => esc_html__( 'Product Style Template', 'quizora-pro'),
                                'section'  => 'woocommerce-shop-page-section',
                                'choices'  => quizora_woo_listing_customizer_settings()->product_templates_list()
                            )
                        )
                    );

                /**
                 * Option : Products Per Page
                 */
                    $wp_customize->add_setting(
                        QUIZORA_CUSTOMISER_VAL . '[ndxstudio-woo-shop-page-product-per-page]', array(
                            'type' => 'option',
                        )
                    );

                    $wp_customize->add_control(
                        new Quizora_Customize_Control(
                            $wp_customize, QUIZORA_CUSTOMISER_VAL . '[ndxstudio-woo-shop-page-product-per-page]', array(
                                'type'        => 'number',
                                'label'       => esc_html__( 'Products Per Page', 'quizora-pro' ),
                                'section'     => 'woocommerce-shop-page-section'
                            )
                        )
                    );

                /**
                 * Option : Product Layout
                 */
                    $wp_customize->add_setting(
                        QUIZORA_CUSTOMISER_VAL . '[ndxstudio-woo-shop-page-product-layout]', array(
                            'type' => 'option',
                        )
                    );

                    $wp_customize->add_control( new Quizora_Customize_Control_Radio_Image(
                        $wp_customize, QUIZORA_CUSTOMISER_VAL . '[ndxstudio-woo-shop-page-product-layout]', array(
                            'type' => 'ndxstudio-radio-image',
                            'label' => esc_html__( 'Columns', 'quizora-pro'),
                            'section' => 'woocommerce-shop-page-section',
                            'choices' => apply_filters( 'quizora_woo_shop_columns_options', array(
                                1 => array(
                                    'label' => esc_html__( 'One Column', 'quizora-pro' ),
                                    'path' => QUIZORA_PRO_DIR_URL . 'modules/woocommerce/shop/customizer/images/one-column.png'
                                ),
                                2 => array(
                                    'label' => esc_html__( 'One Half Column', 'quizora-pro' ),
                                    'path' => QUIZORA_PRO_DIR_URL . 'modules/woocommerce/shop/customizer/images/one-half-column.png'
                                ),
                                3 => array(
                                    'label' => esc_html__( 'One Third Column', 'quizora-pro' ),
                                    'path' => QUIZORA_PRO_DIR_URL . 'modules/woocommerce/shop/customizer/images/one-third-column.png'
                                ),
                                4 => array(
                                    'label' => esc_html__( 'One Fourth Column', 'quizora-pro' ),
                                    'path' => QUIZORA_PRO_DIR_URL . 'modules/woocommerce/shop/customizer/images/one-fourth-column.png'
                                )
                            ))
                        )
                    ));

        }

    }

}


if( !function_exists('quizora_listing_customizer_shop') ) {
	function quizora_listing_customizer_shop() {
		return Quizora_Pro_Listing_Customizer_Shop::instance();
	}
}

quizora_listing_customizer_shop();