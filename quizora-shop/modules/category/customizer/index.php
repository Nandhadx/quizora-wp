<?php

/**
 * Listing Customizer - Category Settings
 */


if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

if( !class_exists( 'Quizora_Shop_Listing_Customizer_Category' ) ) {

    class Quizora_Shop_Listing_Customizer_Category {

        private static $_instance = null;

        public static function instance() {

            if ( is_null( self::$_instance ) ) {
                self::$_instance = new self();
            }

            return self::$_instance;

        }

        function __construct() {

            add_filter( 'quizora_woo_category_page_default_settings', array( $this, 'category_page_default_settings' ), 10, 1 );
            add_action( 'customize_register', array( $this, 'register' ), 40);
            add_action( 'quizora_hook_content_before', array( $this, 'woo_handle_product_breadcrumb' ), 10);

        }

        function category_page_default_settings( $settings ) {

            $disable_breadcrumb             = quizora_customizer_settings('ndxstudio-woo-category-page-disable-breadcrumb' );
            $settings['disable_breadcrumb'] = $disable_breadcrumb;

            $show_sorter_on_header              = quizora_customizer_settings('ndxstudio-woo-category-page-show-sorter-on-header' );
            $settings['show_sorter_on_header']  = $show_sorter_on_header;

            $sorter_header_elements             = quizora_customizer_settings('ndxstudio-woo-category-page-sorter-header-elements' );
            $settings['sorter_header_elements'] = (is_array($sorter_header_elements) && !empty($sorter_header_elements) ) ? $sorter_header_elements : array ();

            $show_sorter_on_footer              = quizora_customizer_settings('ndxstudio-woo-category-page-show-sorter-on-footer' );
            $settings['show_sorter_on_footer']  = $show_sorter_on_footer;

            $sorter_footer_elements             = quizora_customizer_settings('ndxstudio-woo-category-page-sorter-footer-elements' );
            $settings['sorter_footer_elements'] = (is_array($sorter_footer_elements) && !empty($sorter_footer_elements) ) ? $sorter_footer_elements : array ();

            return $settings;

        }

        function register( $wp_customize ) {

                /**
                * Option : Disable Breadcrumb
                */
                    $wp_customize->add_setting(
                        QUIZORA_CUSTOMISER_VAL . '[ndxstudio-woo-category-page-disable-breadcrumb]', array(
                            'type' => 'option',
                        )
                    );

                    $wp_customize->add_control(
                        new Quizora_Customize_Control_Switch(
                            $wp_customize, QUIZORA_CUSTOMISER_VAL . '[ndxstudio-woo-category-page-disable-breadcrumb]', array(
                                'type'    => 'ndxstudio-switch',
                                'label'   => esc_html__( 'Disable Breadcrumb', 'quizora-shop'),
                                'section' => 'woocommerce-category-page-section',
                                'choices' => array(
                                    'on'  => esc_attr__( 'Yes', 'quizora-shop' ),
                                    'off' => esc_attr__( 'No', 'quizora-shop' )
                                )
                            )
                        )
                    );


                /**
                 * Option : Show Sorter On Header
                 */
                    $wp_customize->add_setting(
                        QUIZORA_CUSTOMISER_VAL . '[ndxstudio-woo-category-page-show-sorter-on-header]', array(
                            'type' => 'option',
                        )
                    );

                    $wp_customize->add_control(
                        new Quizora_Customize_Control_Switch(
                            $wp_customize, QUIZORA_CUSTOMISER_VAL . '[ndxstudio-woo-category-page-show-sorter-on-header]', array(
                                'type'    => 'ndxstudio-switch',
                                'label'   => esc_html__( 'Show Sorter On Header', 'quizora-shop'),
                                'section' => 'woocommerce-category-page-section',
                                'choices' => array(
                                    'on'  => esc_attr__( 'Yes', 'quizora-shop' ),
                                    'off' => esc_attr__( 'No', 'quizora-shop' )
                                )
                            )
                        )
                    );

                /**
                 * Option : Sorter Header Elements
                 */
                    $wp_customize->add_setting(
                        QUIZORA_CUSTOMISER_VAL . '[ndxstudio-woo-category-page-sorter-header-elements]', array(
                            'type' => 'option',
                        )
                    );

                    $wp_customize->add_control( new Quizora_Customize_Control_Sortable(
                        $wp_customize, QUIZORA_CUSTOMISER_VAL . '[ndxstudio-woo-category-page-sorter-header-elements]', array(
                            'type' => 'ndxstudio-sortable',
                            'label' => esc_html__( 'Sorter Header Elements', 'quizora-shop'),
                            'section' => 'woocommerce-category-page-section',
                            'choices' => apply_filters( 'quizora_category_header_sorter_elements', array(
                                'filter'               => esc_html__( 'Filter - OrderBy', 'quizora-shop' ),
                                'filters_widget_area'  => esc_html__( 'Filters - Widget Area', 'quizora-shop' ),
                                'result_count'         => esc_html__( 'Result Count', 'quizora-shop' ),
                                'pagination'           => esc_html__( 'Pagination', 'quizora-shop' ),
                                'display_mode'         => esc_html__( 'Display Mode', 'quizora-shop' ),
                                'display_mode_options' => esc_html__( 'Display Mode Options', 'quizora-shop' )
                            )),
                        )
                    ));

                /**
                 * Option : Show Sorter On Footer
                 */
                    $wp_customize->add_setting(
                        QUIZORA_CUSTOMISER_VAL . '[ndxstudio-woo-category-page-show-sorter-on-footer]', array(
                            'type' => 'option',
                        )
                    );

                    $wp_customize->add_control(
                        new Quizora_Customize_Control_Switch(
                            $wp_customize, QUIZORA_CUSTOMISER_VAL . '[ndxstudio-woo-category-page-show-sorter-on-footer]', array(
                                'type'    => 'ndxstudio-switch',
                                'label'   => esc_html__( 'Show Sorter On Footer', 'quizora-shop'),
                                'section' => 'woocommerce-category-page-section',
                                'choices' => array(
                                    'on'  => esc_attr__( 'Yes', 'quizora-shop' ),
                                    'off' => esc_attr__( 'No', 'quizora-shop' )
                                )
                            )
                        )
                    );

                /**
                 * Option : Sorter Footer Elements
                 */
                    $wp_customize->add_setting(
                        QUIZORA_CUSTOMISER_VAL . '[ndxstudio-woo-category-page-sorter-footer-elements]', array(
                            'type' => 'option',
                        )
                    );

                    $wp_customize->add_control( new Quizora_Customize_Control_Sortable(
                        $wp_customize, QUIZORA_CUSTOMISER_VAL . '[ndxstudio-woo-category-page-sorter-footer-elements]', array(
                            'type' => 'ndxstudio-sortable',
                            'label' => esc_html__( 'Sorter Footer Elements', 'quizora-shop'),
                            'section' => 'woocommerce-category-page-section',
                            'choices' => apply_filters( 'quizora_category_footer_sorter_elements', array(
                                'filter'               => esc_html__( 'Filter', 'quizora-shop' ),
                                'result_count'         => esc_html__( 'Result Count', 'quizora-shop' ),
                                'pagination'           => esc_html__( 'Pagination', 'quizora-shop' ),
                                'display_mode'         => esc_html__( 'Display Mode', 'quizora-shop' ),
                                'display_mode_options' => esc_html__( 'Display Mode Options', 'quizora-shop' )
                            )),
                        )
                    ));

        }

        function woo_handle_product_breadcrumb() {

            if(is_product_category() && quizora_customizer_settings('ndxstudio-woo-category-page-disable-breadcrumb' )) {
                remove_action('quizora_breadcrumb', 'quizora_breadcrumb_template');
            }

        }

    }

}


if( !function_exists('quizora_shop_listing_customizer_category') ) {
	function quizora_shop_listing_customizer_category() {
		return Quizora_Shop_Listing_Customizer_Category::instance();
	}
}

quizora_shop_listing_customizer_category();