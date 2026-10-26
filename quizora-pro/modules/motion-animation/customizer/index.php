<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

if( !class_exists( 'QuizoraProCustomizerMotionAnimation' ) ) {
    class QuizoraProCustomizerMotionAnimation {

        private static $_instance = null;

        public static function instance() {
            if ( is_null( self::$_instance ) ) {
                self::$_instance = new self();
            }

            return self::$_instance;
        }

        function __construct() {
            add_filter( 'quizora_pro_customizer_default', array( $this, 'default' ) );
            add_action( 'quizora_general_cutomizer_options', array( $this, 'register_general' ), 30 );
        }

        function default( $option ) {

            $option['disable_motion_animation_effect'] = '0';

            return $option;
        }

        function register_general( $wp_customize ) {

            $wp_customize->add_section(
                new Quizora_Customize_Section(
                    $wp_customize,
                    'motion-animation-section',
                    array(
                        'title'    => esc_html__('Motion Animation', 'quizora-pro'),
                        'panel'    => 'site-general-main-panel',
                        'priority' => 30,
                    )
                )
            );

            /**
             * Option : Disable MotionAnimation
             */
            $wp_customize->add_setting(
                QUIZORA_CUSTOMISER_VAL . '[disable_motion_animation_effect]', array(
                    'type' => 'option',
                )
            );

            $wp_customize->add_control(
                new Quizora_Customize_Control_Switch(
                    $wp_customize, QUIZORA_CUSTOMISER_VAL . '[disable_motion_animation_effect]', array(
                        'type'    => 'ndxstudio-switch',
                        'section' => 'motion-animation-section',
                        'label'   => esc_html__( 'Disable Motion Animation Effect', 'quizora-pro' ),
                        'choices' => array(
                            'on'  => esc_attr__( 'Yes', 'quizora-pro' ),
                            'off' => esc_attr__( 'No', 'quizora-pro' )
                        )
                    )
                )
            );

        }

    }
}

QuizoraProCustomizerMotionAnimation::instance();