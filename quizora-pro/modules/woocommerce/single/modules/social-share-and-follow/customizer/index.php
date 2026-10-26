<?php

/**
 * WooCommerce - Single - Module - Social Share & Follow - Customizer Settings
 */


if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

if( !class_exists( 'Quizora_Shop_Customizer_Single_Social_Share_And_Follow' ) ) {

    class Quizora_Shop_Customizer_Single_Social_Share_And_Follow {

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

            $product_show_sharer_facebook                = quizora_customizer_settings('ndxstudio-single-product-show-sharer-facebook' );
            $settings['product_show_sharer_facebook']    = $product_show_sharer_facebook;

            $product_show_sharer_instagram                = quizora_customizer_settings('ndxstudio-single-product-show-sharer-instagram' );
            $settings['product_show_sharer_instagram']    = $product_show_sharer_instagram;

            $product_show_sharer_delicious               = quizora_customizer_settings('ndxstudio-single-product-show-sharer-delicious' );
            $settings['product_show_sharer_delicious']   = $product_show_sharer_delicious;

            $product_show_sharer_digg                    = quizora_customizer_settings('ndxstudio-single-product-show-sharer-digg' );
            $settings['product_show_sharer_digg']        = $product_show_sharer_digg;

            $product_show_sharer_twitter                 = quizora_customizer_settings('ndxstudio-single-product-show-sharer-twitter' );
            $settings['product_show_sharer_twitter']     = $product_show_sharer_twitter;

            $product_show_sharer_linkedin                = quizora_customizer_settings('ndxstudio-single-product-show-sharer-linkedin' );
            $settings['product_show_sharer_linkedin']    = $product_show_sharer_linkedin;

            $product_show_sharer_pinterest               = quizora_customizer_settings('ndxstudio-single-product-show-sharer-pinterest' );
            $settings['product_show_sharer_pinterest']   = $product_show_sharer_pinterest;

            return $settings;

        }

        function register( $wp_customize ) {

            /**
            * Share
            */

                /**
                * Option : Sharer Description
                */
                    $wp_customize->add_setting(
                        QUIZORA_CUSTOMISER_VAL . '[ndxstudio-single-product-show-sharer-description]', array(
                            'type' => 'option'
                        )
                    );

                    $wp_customize->add_control(
                        new Quizora_Customize_Control_Switch(
                            $wp_customize, QUIZORA_CUSTOMISER_VAL . '[ndxstudio-single-product-show-sharer-description]', array(
                                'type'        => 'ndxstudio-description',
                                'label'       => esc_html__( 'Note: ', 'quizora-pro'),
                                'section'     => 'woocommerce-single-page-sociable-share-section',
                                'description' => esc_html__( 'This option is applicable only for WooCommerce "Custom Template".', 'quizora-pro')
                            )
                        )
                    );

                /**
                * Option : Show Facebook Sharer
                */
                    $wp_customize->add_setting(
                        QUIZORA_CUSTOMISER_VAL . '[ndxstudio-single-product-show-sharer-facebook]', array(
                            'type' => 'option'
                        )
                    );

                    $wp_customize->add_control(
                        new Quizora_Customize_Control_Switch(
                            $wp_customize, QUIZORA_CUSTOMISER_VAL . '[ndxstudio-single-product-show-sharer-facebook]', array(
                                'type'    => 'ndxstudio-switch',
                                'label'   => esc_html__( 'Show Facebook Sharer', 'quizora-pro'),
                                'section' => 'woocommerce-single-page-sociable-share-section',
                                'choices' => array(
                                    'on'  => esc_attr__( 'Yes', 'quizora-pro' ),
                                    'off' => esc_attr__( 'No', 'quizora-pro' )
                                )
                            )
                        )
                    );
        
                /**
                 * Option : Show Instagram Sharer
                 */
                $wp_customize->add_setting(
                    QUIZORA_CUSTOMISER_VAL . '[ndxstudio-single-product-show-sharer-instagram]', array(
                        'type' => 'option'
                    )
                );

                $wp_customize->add_control(
                    new Quizora_Customize_Control_Switch(
                        $wp_customize, QUIZORA_CUSTOMISER_VAL . '[ndxstudio-single-product-show-sharer-instagram]', array(
                            'type'    => 'ndxstudio-switch',
                            'label'   => esc_html__( 'Show Instagram Sharer', 'quizora-pro'),
                            'section' => 'woocommerce-single-page-sociable-share-section',
                            'choices' => array(
                                'on'  => esc_attr__( 'Yes', 'quizora-pro' ),
                                'off' => esc_attr__( 'No', 'quizora-pro' )
                            )
                        )
                    )
                );


                /**
                * Option : Show Delicious Sharer
                */
                    $wp_customize->add_setting(
                        QUIZORA_CUSTOMISER_VAL . '[ndxstudio-single-product-show-sharer-delicious]', array(
                            'type' => 'option'
                        )
                    );

                    $wp_customize->add_control(
                        new Quizora_Customize_Control_Switch(
                            $wp_customize, QUIZORA_CUSTOMISER_VAL . '[ndxstudio-single-product-show-sharer-delicious]', array(
                                'type'    => 'ndxstudio-switch',
                                'label'   => esc_html__( 'Show Delicious Sharer', 'quizora-pro'),
                                'section' => 'woocommerce-single-page-sociable-share-section',
                                'choices' => array(
                                    'on'  => esc_attr__( 'Yes', 'quizora-pro' ),
                                    'off' => esc_attr__( 'No', 'quizora-pro' )
                                )
                            )
                        )
                    );

                /**
                * Option : Show Digg Sharer
                */
                    $wp_customize->add_setting(
                        QUIZORA_CUSTOMISER_VAL . '[ndxstudio-single-product-show-sharer-digg]', array(
                            'type' => 'option'
                        )
                    );

                    $wp_customize->add_control(
                        new Quizora_Customize_Control_Switch(
                            $wp_customize, QUIZORA_CUSTOMISER_VAL . '[ndxstudio-single-product-show-sharer-digg]', array(
                                'type'    => 'ndxstudio-switch',
                                'label'   => esc_html__( 'Show Digg Sharer', 'quizora-pro'),
                                'section' => 'woocommerce-single-page-sociable-share-section',
                                'choices' => array(
                                    'on'  => esc_attr__( 'Yes', 'quizora-pro' ),
                                    'off' => esc_attr__( 'No', 'quizora-pro' )
                                )
                            )
                        )
                    );

                /**
                * Option : Show Twitter Sharer
                */
                    $wp_customize->add_setting(
                        QUIZORA_CUSTOMISER_VAL . '[ndxstudio-single-product-show-sharer-twitter]', array(
                            'type' => 'option'
                        )
                    );

                    $wp_customize->add_control(
                        new Quizora_Customize_Control_Switch(
                            $wp_customize, QUIZORA_CUSTOMISER_VAL . '[ndxstudio-single-product-show-sharer-twitter]', array(
                                'type'    => 'ndxstudio-switch',
                                'label'   => esc_html__( 'Show Twitter Sharer', 'quizora-pro'),
                                'section' => 'woocommerce-single-page-sociable-share-section',
                                'choices' => array(
                                    'on'  => esc_attr__( 'Yes', 'quizora-pro' ),
                                    'off' => esc_attr__( 'No', 'quizora-pro' )
                                )
                            )
                        )
                    );

                /**
                * Option : Show LinkedIn Sharer
                */
                    $wp_customize->add_setting(
                        QUIZORA_CUSTOMISER_VAL . '[ndxstudio-single-product-show-sharer-linkedin]', array(
                            'type' => 'option'
                        )
                    );

                    $wp_customize->add_control(
                        new Quizora_Customize_Control_Switch(
                            $wp_customize, QUIZORA_CUSTOMISER_VAL . '[ndxstudio-single-product-show-sharer-linkedin]', array(
                                'type'    => 'ndxstudio-switch',
                                'label'   => esc_html__( 'Show LinkedIn Sharer', 'quizora-pro'),
                                'section' => 'woocommerce-single-page-sociable-share-section',
                                'choices' => array(
                                    'on'  => esc_attr__( 'Yes', 'quizora-pro' ),
                                    'off' => esc_attr__( 'No', 'quizora-pro' )
                                )
                            )
                        )
                    );

                /**
                * Option : Show Pinterest Sharer
                */
                    $wp_customize->add_setting(
                        QUIZORA_CUSTOMISER_VAL . '[ndxstudio-single-product-show-sharer-pinterest]', array(
                            'type' => 'option'
                        )
                    );

                    $wp_customize->add_control(
                        new Quizora_Customize_Control_Switch(
                            $wp_customize, QUIZORA_CUSTOMISER_VAL . '[ndxstudio-single-product-show-sharer-pinterest]', array(
                                'type'    => 'ndxstudio-switch',
                                'label'   => esc_html__( 'Show Pinterest Sharer', 'quizora-pro'),
                                'section' => 'woocommerce-single-page-sociable-share-section',
                                'choices' => array(
                                    'on'  => esc_attr__( 'Yes', 'quizora-pro' ),
                                    'off' => esc_attr__( 'No', 'quizora-pro' )
                                )
                            )
                        )
                    );

            /**
            * Follow
            */

                /**
                * Option : Follow Description
                */
                    $wp_customize->add_setting(
                        QUIZORA_CUSTOMISER_VAL . '[ndxstudio-single-product-show-follow-description]', array(
                            'type' => 'option'
                        )
                    );

                    $wp_customize->add_control(
                        new Quizora_Customize_Control_Switch(
                            $wp_customize, QUIZORA_CUSTOMISER_VAL . '[ndxstudio-single-product-show-follow-description]', array(
                                'type'    => 'ndxstudio-description',
                                'label'   => esc_html__( 'Note :', 'quizora-pro'),
                                'section' => 'woocommerce-single-page-sociable-follow-section',
                                'description'   => esc_html__( 'This option is applicable only for WooCommerce "Custom Template".', 'quizora-pro'),
                            )
                        )
                    );

                    $social_follow = array (
                        'delicious'   => esc_html__('Delicious', 'quizora-pro'),
                        'deviantart'  => esc_html__('Deviantart', 'quizora-pro'),
                        'digg'        => esc_html__('Digg', 'quizora-pro'),
                        'dribbble'    => esc_html__('Dribbble', 'quizora-pro'),
                        'envelope'    => esc_html__('Envelope', 'quizora-pro'),
                        'facebook'    => esc_html__('Facebook', 'quizora-pro'),
                        'flickr'      => esc_html__('Flickr', 'quizora-pro'),
                        'google-plus' => esc_html__('Google Plus', 'quizora-pro'),
                        'instagram'   => esc_html__('Instagram', 'quizora-pro'),
                        'lastfm'      => esc_html__('Lastfm', 'quizora-pro'),
                        'linkedin'    => esc_html__('Linkedin', 'quizora-pro'),
                        'myspace'     => esc_html__('Myspace', 'quizora-pro'),
                        'pinterest'   => esc_html__('Pinterest', 'quizora-pro'),
                        'reddit'      => esc_html__('Reddit', 'quizora-pro'),
                        'rss'         => esc_html__('RSS', 'quizora-pro'),
                        'skype'       => esc_html__('Skype', 'quizora-pro'),
                        'stumbleupon' => esc_html__('Stumbleupon', 'quizora-pro'),
                        'tumblr'      => esc_html__('Tumblr', 'quizora-pro'),
                        'twitter'     => esc_html__('Twitter', 'quizora-pro'),
                        'viadeo'      => esc_html__('Viadeo', 'quizora-pro'),
                        'vimeo'       => esc_html__('Vimeo', 'quizora-pro'),
                        'yahoo'       => esc_html__('Yahoo', 'quizora-pro'),
                        'youtube'     => esc_html__('Youtube', 'quizora-pro')
                    );

                    foreach($social_follow as $socialfollow_key => $socialfollow) {

                        $wp_customize->add_setting(
                            QUIZORA_CUSTOMISER_VAL . '[ndxstudio-single-product-show-follow-'.$socialfollow_key.']', array(
                                'type' => 'option'
                            )
                        );

                        $wp_customize->add_control(
                            new Quizora_Customize_Control_Switch(
                                $wp_customize, QUIZORA_CUSTOMISER_VAL . '[ndxstudio-single-product-show-follow-'.$socialfollow_key.']', array(
                                    'type'    => 'ndxstudio-switch',
                                    'label'   => sprintf(esc_html__('Show %1$s Follow', 'quizora-pro'), $socialfollow),
                                    'section' => 'woocommerce-single-page-sociable-follow-section',
                                    'choices' => array(
                                        'on'  => esc_attr__( 'Yes', 'quizora-pro' ),
                                        'off' => esc_attr__( 'No', 'quizora-pro' )
                                    )
                                )
                            )
                        );

                        $wp_customize->add_setting(
                            QUIZORA_CUSTOMISER_VAL . '[ndxstudio-single-product-follow-'.$socialfollow_key.'-link]', array(
                                'type' => 'option'
                            )
                        );

                        $wp_customize->add_control(
                            new Quizora_Customize_Control(
                                $wp_customize, QUIZORA_CUSTOMISER_VAL . '[ndxstudio-single-product-follow-'.$socialfollow_key.'-link]', array(
                                    'type'       => 'text',
                                    'section'    => 'woocommerce-single-page-sociable-follow-section',
                                    'input_attrs' => array(
                                        'placeholder' => sprintf(esc_html__('%1$s Link', 'quizora-pro'), $socialfollow)
                                    ),
                                    'dependency' => array ( 'ndxstudio-single-product-show-follow-'.$socialfollow_key, '==', '1' )
                                )
                            )
                        );

                    }

        }

    }

}


if( !function_exists('quizora_shop_customizer_single_social_share_and_follow') ) {
	function quizora_shop_customizer_single_social_share_and_follow() {
		return Quizora_Shop_Customizer_Single_Social_Share_And_Follow::instance();
	}
}

quizora_shop_customizer_single_social_share_and_follow();