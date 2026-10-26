<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

if( !class_exists( 'QuizoraPro404Loader' ) ) {
    class QuizoraPro404Loader {
        private static $_instance = null;

        public static function instance() {
            if ( is_null( self::$_instance ) ) {
                self::$_instance = new self();
            }

            return self::$_instance;
        }

        function __construct() {

            add_filter( 'quizora_404_page_params', array( $this, 'page_404_customizer_params' ) );

            $page_id = quizora_customizer_settings( 'notfound_pageid' );
            if( !empty( $page_id )  ) {
                add_filter( 'quizora_404_get_template_part', array( $this, 'load_template' ), 11 );
            }
        }

    function page_404_customizer_params() {
            $page_id           = quizora_customizer_settings('notfound_pageid' );
            $enable_404message = quizora_customizer_settings('enable_404message');
            $notfound_style    = quizora_customizer_settings('notfound_style');
            $notfound_darkbg   = quizora_customizer_settings('notfound_darkbg');
            $notfound_bg       = quizora_customizer_settings('notfound_background' );
            $notfound_bg_style = quizora_customizer_settings('notfound_bg_style' );
            $notfound_image     = quizora_customizer_settings('notfound_image' );
            $notfound_title     = quizora_customizer_settings('notfound_title' );
            $notfound_subtitle  = quizora_customizer_settings('notfound_subtitle' );
            $notfound_content    = quizora_customizer_settings('notfound_content' );

            return array(
                'page_id'           => $page_id,
                'enable_404message' => $enable_404message,
                'notfound_style'    => $notfound_style,
                'notfound_darkbg'   => $notfound_darkbg,
                'notfound_bg'       => $notfound_bg,
                'notfound_bg_style' => $notfound_bg_style,
                'notfound_image'    => $notfound_image,
                'notfound_title'    => $notfound_title,
                'notfound_subtitle' => $notfound_subtitle,
                'notfound_content'  => $notfound_content
            );
        }

        function load_template() {

            $param = $this->page_404_customizer_params();
            return quizora_get_template_part( '404', 'layouts/custom-page', '', $param );

        }
    }
}

QuizoraPro404Loader::instance();