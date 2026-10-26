<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

if( !class_exists( 'QuizoraProCustomizerSite404' ) ) {
    class QuizoraProCustomizerSite404 {

        private static $_instance = null;

        public static function instance() {
            if ( is_null( self::$_instance ) ) {
                self::$_instance = new self();
            }

            return self::$_instance;
        }

        function __construct() {
            add_filter( 'quizora_pro_customizer_default', array( $this, 'default' ) );
            add_action( 'customize_register', array( $this, 'register' ), 15);
        }

        function default( $option ) {

            $option['enable_404message']   = '1';
            $option['notfound_style']      = 'type1';
            $option['notfound_darkbg']     = '1';
            $option['notfound_pageid']     = '';
            $option['notfound_background'] = array(
                'background-color'      => 'rgb(0,0,0)',
                'background-repeat'     => 'repeat',
                'background-position'   => 'center center',
                'background-size'       => 'cover',
                'background-attachment' => 'inherit'
            );
            $option['notfound_image']      = '';
            $option['notfound_title']      = '';
            $option['notfound_subtitle']   = '';
            $option['notfound_content']    = '';
            $option['notfound_bg_style'] = '';

            return $option;
        }

        function register( $wp_customize ) {

            /**
             * Option : 404 Meaage
             */
                $wp_customize->add_setting(
                    QUIZORA_CUSTOMISER_VAL . '[enable_404message]', array(
                        'type'    => 'option',
                    )
                );

                $wp_customize->add_control(
                    new Quizora_Customize_Control_Switch(
                        $wp_customize, QUIZORA_CUSTOMISER_VAL . '[enable_404message]', array(
                            'type'        => 'ndxstudio-switch',
                            'label'       => esc_html__( 'Enable Message', 'quizora-pro'),
                            'description' => esc_html__('YES! to enable not-found page message.', 'quizora-pro'),
                            'section'     => 'site-404-page-section',
                            'choices'     => array(
                                'on'  => esc_attr__( 'Yes', 'quizora-pro' ),
                                'off' => esc_attr__( 'No', 'quizora-pro' )
                            )
                        )
                    )
                );

            /**
             * Option : Template Style
             */
                $wp_customize->add_setting(
                    QUIZORA_CUSTOMISER_VAL . '[notfound_style]', array(
                        'default' => 'type1',
                        'type'    => 'option',
                    )
                );

                $wp_customize->add_control(
                    new Quizora_Customize_Control(
                        $wp_customize, QUIZORA_CUSTOMISER_VAL . '[notfound_style]', array(
                            'type'    => 'select',
                            'section' => 'site-404-page-section',
                            'label'   => esc_html__( 'Template Style', 'quizora-pro' ),
                            'choices' => array(
                                'type1'  => esc_html__('Classic', 'quizora-pro'),
                            ),
                            'description' => esc_html__('Choose the style of not-found template page.', 'quizora-pro'),
                        )
                    )
                );

            /**
             * Option : Notfound Dark BG
             */
                $wp_customize->add_setting(
                    QUIZORA_CUSTOMISER_VAL . '[notfound_darkbg]', array(
                        'default' => '',
                        'type'    => 'option',
                    )
                );

                $wp_customize->add_control(
                    new Quizora_Customize_Control_Switch(
                        $wp_customize, QUIZORA_CUSTOMISER_VAL . '[notfound_darkbg]', array(
                            'type'        => 'ndxstudio-switch',
                            'label'       => esc_html__( '404 Dark BG', 'quizora-pro'),
                            'description' => esc_html__('YES! to use dark bg notfound page for this site.', 'quizora-pro'),
                            'section'     => 'site-404-page-section',
                            'choices'     => array(
                                'on'  => esc_attr__( 'Yes', 'quizora-pro' ),
                                'off' => esc_attr__( 'No', 'quizora-pro' )
                            )
                        )
                    )
                );

            /**
             * Option : Custom Page
             */
                $wp_customize->add_setting(
                    QUIZORA_CUSTOMISER_VAL . '[notfound_pageid]', array(
                        'default' => '',
                        'type'    => 'option',
                    )
                );

                $wp_customize->add_control(
                    new Quizora_Customize_Control(
                        $wp_customize, QUIZORA_CUSTOMISER_VAL . '[notfound_pageid]', array(
                            'type'        => 'select',
                            'section'     => 'site-404-page-section',
                            'label'       => esc_html__( 'Custom Page', 'quizora-pro' ),
                            'choices'     => $this->pages_list(),
                            'description' => esc_html__('Choose the page for not-found content.', 'quizora-pro'),
                        )
                    )
                );

            /**
             * Option : 404 Background
             */
                $wp_customize->add_setting(
                    QUIZORA_CUSTOMISER_VAL . '[notfound_background]', array(
                        'type'    => 'option',
                    )
                );

                $wp_customize->add_control(
                    new Quizora_Customize_Control_Background(
                        $wp_customize, QUIZORA_CUSTOMISER_VAL . '[notfound_background]', array(
                            'type'    => 'ndxstudio-background',
                            'section' => 'site-404-page-section',
                            'label'   => esc_html__( 'Background', 'quizora-pro' ),
                        )
                    )
                );
                $wp_customize->add_setting(
                        QUIZORA_CUSTOMISER_VAL . '[notfound_image]', array(
                            'type'    => 'option',
                        )
                    );

                $wp_customize->add_control(
                    new Quizora_Customize_Control_Background(
                        $wp_customize, QUIZORA_CUSTOMISER_VAL . '[notfound_image]', array(
                            'type'    => 'ndxstudio-upload',
                            'section' => 'site-404-page-section',
                            'label'   => esc_html__( 'Not found image upload', 'quizora-pro' ),
                        )
                    )
                );
                $wp_customize->add_setting(
                        QUIZORA_CUSTOMISER_VAL . '[notfound_title]', array(
                            'type'    => 'option',
                        )
                    );

                $wp_customize->add_control(
                    new Quizora_Customize_Control_Background(
                        $wp_customize, QUIZORA_CUSTOMISER_VAL . '[notfound_title]', array(
                            'type'    => 'text',
                            'section' => 'site-404-page-section',
                            'label'   => esc_html__( 'Not found title', 'quizora-pro' ),
                        )
                    )
                );
                 $wp_customize->add_setting(
                        QUIZORA_CUSTOMISER_VAL . '[notfound_subtitle]', array(
                            'type'    => 'option',
                        )
                    );

                $wp_customize->add_control(
                    new Quizora_Customize_Control_Background(
                        $wp_customize, QUIZORA_CUSTOMISER_VAL . '[notfound_subtitle]', array(
                            'type'    => 'text',
                            'section' => 'site-404-page-section',
                            'label'   => esc_html__( 'Not found sub title', 'quizora-pro' ),
                        )
                    )
                );
                $wp_customize->add_setting(
                        QUIZORA_CUSTOMISER_VAL . '[notfound_content]', array(
                            'type'    => 'option',
                        )
                    );

                $wp_customize->add_control(
                    new Quizora_Customize_Control_Background(
                        $wp_customize, QUIZORA_CUSTOMISER_VAL . '[notfound_content]', array(
                            'type'    => 'textarea',
                            'section' => 'site-404-page-section',
                            'label'   => esc_html__( 'Not found content', 'quizora-pro' ),
                        )
                    )
                );

                

            /**
             * Option : Custom Styles
             */
            $wp_customize->add_setting(
                QUIZORA_CUSTOMISER_VAL . '[notfound_bg_style]', array(
                    'type'    => 'option',
                )
            );

            $wp_customize->add_control(
                new Quizora_Customize_Control(
                    $wp_customize, QUIZORA_CUSTOMISER_VAL . '[notfound_bg_style]', array(
                        'type'    	  => 'textarea',
                        'section'     => 'site-404-page-section',
                        'label'       => esc_html__( 'Custom Inline Styles', 'quizora-pro' ),
                        'description' => esc_html__('Paste custom CSS styles for not found page.', 'quizora-pro'),
                        'input_attrs' => array(
                            'placeholder' => esc_html__( 'color:#ff00bb; text-align:left;', 'quizora-pro' ),
                        ),
                    )
                )
            );

        }

        function pages_list() {
            $choices     = array();
            $choices[''] = esc_html__('Choose the page', 'quizora-pro');

            $args  = array(
                'post_type'   => 'page',
                'post_status' => 'publish'
            );
            $pages = get_pages($args);

            foreach( $pages as $page ):
                $choices[$page->ID]	= $page->post_title;
            endforeach;

            return $choices;
        }

    }
}

QuizoraProCustomizerSite404::instance();