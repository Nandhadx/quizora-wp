<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

if (! class_exists ( 'QuizoraPlusHeaderPostType' ) ) {

	class QuizoraPlusHeaderPostType {

        private static $_instance = null;

        public static function instance() {
            if ( is_null( self::$_instance ) ) {
                self::$_instance = new self();
            }

            return self::$_instance;
        }

		function __construct() {

			add_action ( 'init', array( $this, 'quizora_register_cpt' ), 5 );
			add_filter ( 'template_include', array ( $this, 'quizora_template_include' ) );
		}

		function quizora_register_cpt() {

			$labels = array (
				'name'				 => __( 'Headers', 'quizora-plus' ),
				'singular_name'		 => __( 'Header', 'quizora-plus' ),
				'menu_name'			 => __( 'Headers', 'quizora-plus' ),
				'add_new'			 => __( 'Add Header', 'quizora-plus' ),
				'add_new_item'		 => __( 'Add New Header', 'quizora-plus' ),
				'edit'				 => __( 'Edit Header', 'quizora-plus' ),
				'edit_item'			 => __( 'Edit Header', 'quizora-plus' ),
				'new_item'			 => __( 'New Header', 'quizora-plus' ),
				'view'				 => __( 'View Header', 'quizora-plus' ),
				'view_item' 		 => __( 'View Header', 'quizora-plus' ),
				'search_items' 		 => __( 'Search Headers', 'quizora-plus' ),
				'not_found' 		 => __( 'No Headers found', 'quizora-plus' ),
				'not_found_in_trash' => __( 'No Headers found in Trash', 'quizora-plus' ),
			);

			$args = array (
				'labels' 				=> $labels,
				'public' 				=> true,
				'exclude_from_search'	=> true,
				'show_in_nav_menus' 	=> false,
				'show_in_rest' 			=> true,
				'menu_position'			=> 25,
				'menu_icon' 			=> 'dashicons-heading',
				'hierarchical' 			=> false,
				'supports' 				=> array ( 'title', 'editor', 'revisions' ),
			);

			register_post_type ( 'ndxstudio_headers', $args );
		}

		function quizora_template_include($template) {
			if ( is_singular( 'ndxstudio_headers' ) ) {
				if ( ! file_exists ( get_stylesheet_directory () . '/single-ndxstudio_headers.php' ) ) {
					$template = QUIZORA_PLUS_DIR_PATH . 'post-types/templates/single-ndxstudio_headers.php';
				}
			}

			return $template;
		}
	}
}

QuizoraPlusHeaderPostType::instance();