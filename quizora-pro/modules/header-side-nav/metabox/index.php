<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

if( !class_exists( 'MetaboxHeaderNavOptions' ) ) {
    class MetaboxHeaderNavOptions {

        private static $_instance = null;

        public static function instance() {
            if ( is_null( self::$_instance ) ) {
                self::$_instance = new self();
            }

            return self::$_instance;
        }

        function __construct() {
            add_filter( 'cs_metabox_options', array( $this, 'navheader_options' ) );
        }

        function navheader_options( $options ) {
           
            $post_types = apply_filters( 'quizora_headernav_posts', array( 'post', 'page' ) );

            $menus = wp_get_nav_menus();
            $menu_options = array();

            if ( ! empty( $menus ) ) {
                foreach ( $menus as $menu ) {
                    $menu_options[ $menu->term_id ] = $menu->name;
                }
            }

            $options[] = array(
                'id'        => '_quizora_headernav_settings',
                'title'     => esc_html__( 'Header Side Nav', 'quizora-pro' ),
                'post_type' =>  $post_types,
                'priority'  => 'high',
                'context'   => 'side',
                'sections'  => array(
                    array(
                        'name'   => 'headersidenav_section',
                        'title'  => esc_html__( 'Navigation Settings', 'quizora-pro' ),
                        'icon'   => 'fa fa-bars',
                        'fields' => array(
                            array(
                                'id'      => 'headersidenav-tpl-notice',
                                'type'    => 'notice',
                                'class'   => 'success',
                                'content' => esc_html__('⚠️ Note: This menu option will only be used when the "Header Side Navigation" page template is selected.','quizora-pro'),
                                'class'   => 'margin-30 cs-success'
                            ),
                            array(
                                'id'      => 'sidenav_menu',
                                'type'    => 'select',
                                'title'   => esc_html__( 'Choose Menu', 'quizora-pro' ),
                                'options' => $menu_options,
                                'default_option' => esc_html__( 'Select a Menu', 'quizora-pro' ),
                            ),
                        ),
                    ),
                ),
            );

            return $options;
        }

    }
}

MetaboxHeaderNavOptions::instance();