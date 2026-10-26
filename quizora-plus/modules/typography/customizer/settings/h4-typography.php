<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

if( !class_exists( 'QuizoraPlusH4Settings' ) ) {
    class QuizoraPlusH4Settings {

        private static $_instance = null;
        private $settings         = null;
        private $selector         = null;

        public static function instance() {
            if ( is_null( self::$_instance ) ) {
                self::$_instance = new self();
            }

            return self::$_instance;
        }

        function __construct() {
            $this->selector = apply_filters( 'quizora_h4_selector', array( 'h4' ) );
            $this->settings = quizora_customizer_settings('h4_typo');

            add_filter( 'quizora_plus_customizer_default', array( $this, 'default' ) );
            add_action( 'customize_register', array( $this, 'register' ), 20);

            add_filter( 'quizora_h4_typo_customizer_update', array( $this, 'h4_typo_customizer_update' ) );

            add_filter( 'quizora_google_fonts_list', array( $this, 'fonts_list' ) );
            add_filter( 'quizora_add_inline_style', array( $this, 'base_style' ) );
            add_filter( 'quizora_add_tablet_landscape_inline_style', array( $this, 'tablet_landscape_style' ) );
            add_filter( 'quizora_add_tablet_portrait_inline_style', array( $this, 'tablet_portrait' ) );
            add_filter( 'quizora_add_mobile_res_inline_style', array( $this, 'mobile_style' ) );
        }

        function default( $option ) {
            $theme_defaults = function_exists('quizora_theme_defaults') ? quizora_theme_defaults() : array ();
            $option['h4_typo'] = $theme_defaults['h4_typo'];
            return $option;
        }

        function register( $wp_customize ) {

            $wp_customize->add_section(
                new Quizora_Customize_Section(
                    $wp_customize,
                    'site-h4-section',
                    array(
                        'title'    => esc_html__('H4 Typography', 'quizora-plus'),
                        'panel'    => 'site-typography-main-panel',
                        'priority' => 20,
                    )
                )
            );

            /**
             * Option :H4 Typo
             */
                $wp_customize->add_setting(
                    QUIZORA_CUSTOMISER_VAL . '[h4_typo]', array(
                        'type'    => 'option',
                    )
                );

                $wp_customize->add_control(
                    new Quizora_Customize_Control_Typography(
                        $wp_customize, QUIZORA_CUSTOMISER_VAL . '[h4_typo]', array(
                            'type'    => 'ndxstudio-typography',
                            'section' => 'site-h4-section',
                            'label'   => esc_html__( 'H4 Tag', 'quizora-plus'),
                        )
                    )
                );

            /**
             * Option : H4 Color
             */
                $wp_customize->add_setting(
                    QUIZORA_CUSTOMISER_VAL . '[h4_color]', array(
                        'default' => '',
                        'type'    => 'option',
                    )
                );

                $wp_customize->add_control(
                    new WP_Customize_Color_Control(
                        $wp_customize, QUIZORA_CUSTOMISER_VAL . '[h4_color]', array(
                            'label'   => esc_html__( 'Color', 'quizora-plus' ),
                            'section' => 'site-h4-section',
                        )
                    )
                );

        }

        function h4_typo_customizer_update( $defaults ) {
            $h4_typo = quizora_customizer_settings( 'h4_typo' );
            if( !empty( $h4_typo ) ) {
                return  $h4_typo;
            }
            return $defaults;
        }

        function fonts_list( $fonts ) {
            return quizora_customizer_frontend_font( $this->settings, $fonts );
        }

        function base_style( $style ) {
            $css   = '';
            $color = quizora_customizer_settings('h4_color');

            $css .= quizora_customizer_typography_settings( $this->settings );
            $css .= quizora_customizer_color_settings( $color );

            $css = quizora_customizer_dynamic_style( $this->selector, $css );

            return $style.$css;
        }

        function tablet_landscape_style( $style ) {
            $css = quizora_customizer_responsive_typography_settings( $this->settings, 'tablet-ls' );
            $css = quizora_customizer_dynamic_style( $this->selector, $css );

            return $style.$css;
        }

        function tablet_portrait( $style ) {
            $css = quizora_customizer_responsive_typography_settings( $this->settings, 'tablet' );
            $css = quizora_customizer_dynamic_style( $this->selector, $css );

            return $style.$css;
        }

        function mobile_style( $style ) {
            $css = quizora_customizer_responsive_typography_settings( $this->settings, 'mobile' );
            $css = quizora_customizer_dynamic_style( $this->selector, $css );

            return $style.$css;
        }
    }
}

QuizoraPlusH4Settings::instance();