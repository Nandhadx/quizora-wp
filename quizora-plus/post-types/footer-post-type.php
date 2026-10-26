<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

if (! class_exists ( 'QuizoraPlusFooterPostType' ) ) {

	class QuizoraPlusFooterPostType {

        private static $_instance = null;

        public static function instance() {
            if ( is_null( self::$_instance ) ) {
                self::$_instance = new self();
            }

            return self::$_instance;
        }

		function __construct() {

			add_action ( 'init', array( $this, 'quizora_register_cpt' ) );
			add_filter ( 'template_include', array ( $this, 'quizora_template_include' ) );
		}

		function quizora_register_cpt() {

			$labels = array (
				'name'				 => __( 'Footers', 'quizora-plus' ),
				'singular_name'		 => __( 'Footer', 'quizora-plus' ),
				'menu_name'			 => __( 'Footers', 'quizora-plus' ),
				'add_new'			 => __( 'Add Footer', 'quizora-plus' ),
				'add_new_item'		 => __( 'Add New Footer', 'quizora-plus' ),
				'edit'				 => __( 'Edit Footer', 'quizora-plus' ),
				'edit_item'			 => __( 'Edit Footer', 'quizora-plus' ),
				'new_item'			 => __( 'New Footer', 'quizora-plus' ),
				'view'				 => __( 'View Footer', 'quizora-plus' ),
				'view_item' 		 => __( 'View Footer', 'quizora-plus' ),
				'search_items' 		 => __( 'Search Footers', 'quizora-plus' ),
				'not_found' 		 => __( 'No Footers found', 'quizora-plus' ),
				'not_found_in_trash' => __( 'No Footers found in Trash', 'quizora-plus' ),
			);

			$args = array (
				'labels' 				=> $labels,
				'public' 				=> true,
				'exclude_from_search'	=> true,
				'show_in_nav_menus' 	=> false,
				'show_in_rest' 			=> true,
				'menu_position'			=> 26,
				'menu_icon' 			=> 'dashicons-editor-insertmore',
				'hierarchical' 			=> false,
				'supports' 				=> array ( 'title', 'editor', 'revisions' ),
			);

			register_post_type ( 'ndxstudio_footers', $args );
		}

		function quizora_template_include($template) {
			if ( is_singular( 'ndxstudio_footers' ) ) {
				if ( ! file_exists ( get_stylesheet_directory () . '/single-ndxstudio_footers.php' ) ) {
					$template = QUIZORA_PLUS_DIR_PATH . 'post-types/templates/single-ndxstudio_footers.php';
				}
			}

			return $template;
		}
	}
}

QuizoraPlusFooterPostType::instance();