<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

if( !class_exists( 'MetaboxPagecolor' ) ) {
    class MetaboxPagecolor {

        private static $_instance = null;

        public static function instance() {
            if ( is_null( self::$_instance ) ) {
                self::$_instance = new self();
            }

            return self::$_instance;
        }

        function __construct() {
            add_filter( 'cs_metabox_options', array( $this, 'pagecolor' ) );
        }

        function pagecolor( $options ) {

            $post_types = apply_filters( 'quizora_pagecolor_posts', array( 'post', 'page' ) );

            $options[] = array(
                'id'        => '_quizora_pagecolor_settings',
                'title'     => esc_html('Pagecolor', 'quizora-pro'),
                'post_type' => $post_types,
                'context'   => 'advanced',
                'priority'  => 'high',
                'sections'  => array(
                    array(
                        'name'   => 'layout_section',
                        'fields' => array(
                            array(
                                'id'      => 'layout',
                                'type'    => 'image_select',
                                'title'   => esc_html__('Pagecolor Settings?', 'quizora-pro'),
                                'options' => array(
                                    'global-option'     => QUIZORA_PRO_DIR_URL . 'modules/pagecolor/assets/images/admin-option.png',
                                    'individual-option' => QUIZORA_PRO_DIR_URL . 'modules/pagecolor/assets/images/individual-option.png',
                                ),
                                'default'    => 'global-option',
                                'attributes' => array( 'data-depend-id' => 'pagecolor-layout' )
                            ),
                            array(
                                'id'         => 'page_background_color',
                                'type'       => 'color_picker',
                                'title'      => esc_html__(' Main Background Color ', 'quizora-pro' ),
                                'dependency' => array( 'pagecolor-layout', 'any', 'individual-option' ),
                            ),
                            array(
                                'id'         => 'page_primary_color',
                                'type'       => 'color_picker',
                                'title'      => esc_html__('Primary Color ', 'quizora-pro'),
                                'dependency' => array('pagecolor-layout', 'any', 'individual-option'),
                            ),
                            array(
                                'id'         => 'page_secondary_color',
                                'type'       => 'color_picker',
                                'title'      => esc_html__('Secondary Color ', 'quizora-pro'),
                                'dependency' => array('pagecolor-layout', 'any', 'individual-option'),
                            ),
                            array(
                                'id'         => 'page_tertiary_color',
                                'type'       => 'color_picker',
                                'title'      => esc_html__('Tertiary Color ', 'quizora-pro'),
                                'dependency' => array('pagecolor-layout', 'any', 'individual-option'),
                            ),
                            array(
                                'id'         => 'page_body_text_color',
                                'type'       => 'color_picker',
                                'title'      => esc_html__('Body Text Color ', 'quizora-pro'),
                                'dependency' => array('pagecolor-layout', 'any', 'individual-option'),
                            ),
                            array(
                                'id'         => 'page_headalt_color',
                                'type'       => 'color_picker',
                                'title'      => esc_html__('Heading Color ', 'quizora-pro'),
                                'dependency' => array('pagecolor-layout', 'any', 'individual-option'),
                            ),
                            array(
                                'id'         => 'page_link_color',
                                'type'       => 'color_picker',
                                'title'      => esc_html__('Link Color ', 'quizora-pro'),
                                'dependency' => array('pagecolor-layout', 'any', 'individual-option'),
                            ),
                            array(
                                'id'         => 'page_link_hover_color',
                                'type'       => 'color_picker',
                                'title'      => esc_html__('Link Hover Color ', 'quizora-pro'),
                                'dependency' => array('pagecolor-layout', 'any', 'individual-option'),
                            ),
                            array(
                                'id'         => 'page_border_color',
                                'type'       => 'color_picker',
                                'title'      => esc_html__('Border Color ', 'quizora-pro'),
                                'dependency' => array('pagecolor-layout', 'any', 'individual-option'),
                            ),
                            array(
                                'id'         => 'page_accent_text_color',
                                'type'       => 'color_picker',
                                'title'      => esc_html__('Accent Text Color ', 'quizora-pro'),
                                'dependency' => array('pagecolor-layout', 'any', 'individual-option'),
                            )
                        )
                    )
                )
            );
            

            return $options;
        }
    }
}

MetaboxPagecolor::instance();