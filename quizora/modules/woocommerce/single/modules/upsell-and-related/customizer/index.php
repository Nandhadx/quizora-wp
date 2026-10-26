<?php

/**
 * WooCommerce - Single - Module - Upsell & Related - Customizer Settings
 */


if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

if( !class_exists( 'Quizora_Shop_Customizer_Single_Upsell_Related' ) ) {

    class Quizora_Shop_Customizer_Single_Upsell_Related {

        private static $_instance = null;

        public static function instance() {

            if ( is_null( self::$_instance ) ) {
                self::$_instance = new self();
            }

            return self::$_instance;

        }

        function __construct() {

            add_action( 'customize_register', array( $this, 'register' ), 15);

        }

        function register( $wp_customize ) {

            /**************
             *  Upsell
             **************/

                /**
                * Option : Show Upsell Products
                */
                    $wp_customize->add_setting(
                        QUIZORA_CUSTOMISER_VAL . '[ndxstudio-single-product-upsell-display]', array(
                            'type' => 'option',
                            'sanitize_callback' => 'wp_filter_nohtml_kses'
                        )
                    );

                    $wp_customize->add_control(
                        new Quizora_Customize_Control_Switch(
                            $wp_customize, QUIZORA_CUSTOMISER_VAL . '[ndxstudio-single-product-upsell-display]', array(
                                'type'    => 'ndxstudio-switch',
                                'label'   => esc_html__( 'Show Upsell Products', 'quizora'),
                                'section' => 'woocommerce-single-page-upsell-section',
                                'choices' => array(
                                    'on'  => esc_attr__( 'Yes', 'quizora' ),
                                    'off' => esc_attr__( 'No', 'quizora' )
                                )
                            )
                        )
                    );

                /**
                 * Option : Upsell Title
                 */
                    $wp_customize->add_setting(
                        QUIZORA_CUSTOMISER_VAL . '[ndxstudio-single-product-upsell-title]', array(
                            'type' => 'option',
                            'sanitize_callback' => 'wp_filter_nohtml_kses'
                        )
                    );

                    $wp_customize->add_control(
                        QUIZORA_CUSTOMISER_VAL . '[ndxstudio-single-product-upsell-title]', array(
                            'type'       => 'text',
                            'section'    => 'woocommerce-single-page-upsell-section',
                            'label'      => esc_html__( 'Upsell Title', 'quizora' )
                        )
                    );

                /**
                 * Option : Upsell Column
                 */
                    $wp_customize->add_setting(
                        QUIZORA_CUSTOMISER_VAL . '[ndxstudio-single-product-upsell-column]', array(
                            'type' => 'option',
                            'sanitize_callback' => 'wp_filter_nohtml_kses'
                        )
                    );

                    $wp_customize->add_control( new Quizora_Customize_Control_Radio_Image(
                        $wp_customize, QUIZORA_CUSTOMISER_VAL . '[ndxstudio-single-product-upsell-column]', array(
                            'type' => 'ndxstudio-radio-image',
                            'label' => esc_html__( 'Upsell Column', 'quizora'),
                            'section' => 'woocommerce-single-page-upsell-section',
                            'choices' => apply_filters( 'quizora_woo_upsell_columns_options', array(
                                1 => array(
                                    'label' => esc_html__( 'One Column', 'quizora' ),
                                    'path' => quizora_shop_single_module_upsell_related()->module_dir_url() . 'customizer/images/one-column.png'
                                ),
                                2 => array(
                                    'label' => esc_html__( 'One Half Column', 'quizora' ),
                                    'path' => quizora_shop_single_module_upsell_related()->module_dir_url() . 'customizer/images/one-half-column.png'
                                ),
                                3 => array(
                                    'label' => esc_html__( 'One Third Column', 'quizora' ),
                                    'path' => quizora_shop_single_module_upsell_related()->module_dir_url() . 'customizer/images/one-third-column.png'
                                ),
                                4 => array(
                                    'label' => esc_html__( 'One Fourth Column', 'quizora' ),
                                    'path' => quizora_shop_single_module_upsell_related()->module_dir_url() . 'customizer/images/one-fourth-column.png'
                                )
                            ))
                        )
                    ));


                /**
                * Option : Upsell Limit
                */
                    $wp_customize->add_setting(
                        QUIZORA_CUSTOMISER_VAL . '[ndxstudio-single-product-upsell-limit]', array(
                            'type' => 'option',
                            'sanitize_callback' => 'wp_filter_nohtml_kses'
                        )
                    );

                    $wp_customize->add_control(
                        new Quizora_Customize_Control(
                            $wp_customize, QUIZORA_CUSTOMISER_VAL . '[ndxstudio-single-product-upsell-limit]', array(
                                'type'     => 'select',
                                'label'    => esc_html__( 'Upsell Limit', 'quizora'),
                                'section'  => 'woocommerce-single-page-upsell-section',
                                'choices'  => array (
                                    1 => esc_html__( '1', 'quizora' ),
                                    2 => esc_html__( '2', 'quizora' ),
                                    3 => esc_html__( '3', 'quizora' ),
                                    4 => esc_html__( '4', 'quizora' ),
                                    5 => esc_html__( '5', 'quizora' ),
                                    6 => esc_html__( '6', 'quizora' ),
                                    7 => esc_html__( '7', 'quizora' ),
                                    8 => esc_html__( '8', 'quizora' ),
                                    9 => esc_html__( '9', 'quizora' ),
                                    10 => esc_html__( '10', 'quizora' ),
                                )
                            )
                        )
                    );

                /**
                 * Option : Product Style Template
                 */
                    $wp_customize->add_setting(
                        QUIZORA_CUSTOMISER_VAL . '[ndxstudio-single-product-upsell-style-template]', array(
                            'type' => 'option',
                            'sanitize_callback' => 'wp_filter_nohtml_kses'
                        )
                    );

                    $wp_customize->add_control(
                        new Quizora_Customize_Control(
                            $wp_customize, QUIZORA_CUSTOMISER_VAL . '[ndxstudio-single-product-upsell-style-template]', array(
                                'type'     => 'select',
                                'label'    => esc_html__( 'Product Style Template', 'quizora'),
                                'section'  => 'woocommerce-single-page-upsell-section',
                                'choices'  => quizora_woo_listing_customizer_settings()->product_templates_list()
                            )
                        )
                    );


            /**************
             *  Related
             **************/

                /**
                * Option : Show Related Products
                */
                    $wp_customize->add_setting(
                        QUIZORA_CUSTOMISER_VAL . '[ndxstudio-single-product-related-display]', array(
                            'type' => 'option',
                            'sanitize_callback' => 'wp_filter_nohtml_kses'
                        )
                    );

                    $wp_customize->add_control(
                        new Quizora_Customize_Control_Switch(
                            $wp_customize, QUIZORA_CUSTOMISER_VAL . '[ndxstudio-single-product-related-display]', array(
                                'type'    => 'ndxstudio-switch',
                                'label'   => esc_html__( 'Show Related Products', 'quizora'),
                                'section' => 'woocommerce-single-page-related-section',
                                'choices' => array(
                                    'on'  => esc_attr__( 'Yes', 'quizora' ),
                                    'off' => esc_attr__( 'No', 'quizora' )
                                )
                            )
                        )
                    );

                /**
                 * Option : Related Title
                 */
                    $wp_customize->add_setting(
                        QUIZORA_CUSTOMISER_VAL . '[ndxstudio-single-product-related-title]', array(
                            'type' => 'option',
                            'sanitize_callback' => 'wp_filter_nohtml_kses'
                        )
                    );

                    $wp_customize->add_control(
                        QUIZORA_CUSTOMISER_VAL . '[ndxstudio-single-product-related-title]', array(
                            'type'       => 'text',
                            'section'    => 'woocommerce-single-page-related-section',
                            'label'      => esc_html__( 'Related Title', 'quizora' )
                        )
                    );

                /**
                 * Option : Related Column
                 */
                    $wp_customize->add_setting(
                        QUIZORA_CUSTOMISER_VAL . '[ndxstudio-single-product-related-column]', array(
                            'type' => 'option',
                            'sanitize_callback' => 'wp_filter_nohtml_kses'
                        )
                    );

                    $wp_customize->add_control( new Quizora_Customize_Control_Radio_Image(
                        $wp_customize, QUIZORA_CUSTOMISER_VAL . '[ndxstudio-single-product-related-column]', array(
                            'type' => 'ndxstudio-radio-image',
                            'label' => esc_html__( 'Related Column', 'quizora'),
                            'section' => 'woocommerce-single-page-related-section',
                            'choices' => apply_filters( 'quizora_woo_related_columns_options', array(
                                1 => array(
                                    'label' => esc_html__( 'One Column', 'quizora' ),
                                    'path' => quizora_shop_single_module_upsell_related()->module_dir_url() . 'customizer/images/one-column.png'
                                ),
                                2 => array(
                                    'label' => esc_html__( 'One Half Column', 'quizora' ),
                                    'path' => quizora_shop_single_module_upsell_related()->module_dir_url() . 'customizer/images/one-half-column.png'
                                ),
                                3 => array(
                                    'label' => esc_html__( 'One Third Column', 'quizora' ),
                                    'path' => quizora_shop_single_module_upsell_related()->module_dir_url() . 'customizer/images/one-third-column.png'
                                ),
                                4 => array(
                                    'label' => esc_html__( 'One Fourth Column', 'quizora' ),
                                    'path' => quizora_shop_single_module_upsell_related()->module_dir_url() . 'customizer/images/one-fourth-column.png'
                                )
                            ))
                        )
                    ));


                /**
                * Option : Related Limit
                */
                    $wp_customize->add_setting(
                        QUIZORA_CUSTOMISER_VAL . '[ndxstudio-single-product-related-limit]', array(
                            'type' => 'option',
                            'sanitize_callback' => 'wp_filter_nohtml_kses'
                        )
                    );

                    $wp_customize->add_control(
                        new Quizora_Customize_Control(
                            $wp_customize, QUIZORA_CUSTOMISER_VAL . '[ndxstudio-single-product-related-limit]', array(
                                'type'     => 'select',
                                'label'    => esc_html__( 'Related Limit', 'quizora'),
                                'section'  => 'woocommerce-single-page-related-section',
                                'choices'  => array (
                                    1 => esc_html__( '1', 'quizora' ),
                                    2 => esc_html__( '2', 'quizora' ),
                                    3 => esc_html__( '3', 'quizora' ),
                                    4 => esc_html__( '4', 'quizora' ),
                                    5 => esc_html__( '5', 'quizora' ),
                                    6 => esc_html__( '6', 'quizora' ),
                                    7 => esc_html__( '7', 'quizora' ),
                                    8 => esc_html__( '8', 'quizora' ),
                                    9 => esc_html__( '9', 'quizora' ),
                                    10 => esc_html__( '10', 'quizora' ),
                                )
                            )
                        )
                    );

                /**
                 * Option : Product Style Template
                 */
                    $wp_customize->add_setting(
                        QUIZORA_CUSTOMISER_VAL . '[ndxstudio-single-product-related-style-template]', array(
                            'type' => 'option',
                            'sanitize_callback' => 'wp_filter_nohtml_kses'
                        )
                    );

                    $wp_customize->add_control(
                        new Quizora_Customize_Control(
                            $wp_customize, QUIZORA_CUSTOMISER_VAL . '[ndxstudio-single-product-related-style-template]', array(
                                'type'     => 'select',
                                'label'    => esc_html__( 'Product Style Template', 'quizora'),
                                'section'  => 'woocommerce-single-page-related-section',
                                'choices'  => quizora_woo_listing_customizer_settings()->product_templates_list()
                            )
                        )
                    );


        }

    }

}


if( !function_exists('quizora_shop_customizer_single_upsell_related') ) {
	function quizora_shop_customizer_single_upsell_related() {
		return Quizora_Shop_Customizer_Single_Upsell_Related::instance();
	}
}

quizora_shop_customizer_single_upsell_related();