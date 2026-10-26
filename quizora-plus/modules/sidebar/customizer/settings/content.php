<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

if( !class_exists( 'QuizoraPlusWidgetContentSettings' ) ) {
    class QuizoraPlusWidgetContentSettings {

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

        function register( $wp_customize ){

            /**
             * Content Section
             */
            $wp_customize->add_section(
                new Quizora_Customize_Section(
                    $wp_customize,
                    'site-widgets-content-style-section',
                    array(
                        'title'    => esc_html__('Widget Content', 'quizora-plus'),
                        'panel'    => 'site-widget-settings-panel',
                        'priority' => 10,
                    )
                )
            );

            if ( ! defined( 'QUIZORA_PRO_VERSION' ) ) {
                $wp_customize->add_control(
                    new Quizora_Customize_Control_Separator(
                        $wp_customize, QUIZORA_CUSTOMISER_VAL . '[quizora-plus-site-widgets-content-style-separator]',
                        array(
                            'type'        => 'ndxstudio-separator',
                            'section'     => 'site-widgets-content-style-section',
                            'settings'    => array(),
                            'caption'     => QUIZORA_PLUS_REQ_CAPTION,
                            'description' => QUIZORA_PLUS_REQ_DESC,
                        )
                    )
                );
            }

        }

    }
}

QuizoraPlusWidgetContentSettings::instance();