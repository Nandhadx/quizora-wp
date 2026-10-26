<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

if( !class_exists( 'Quizora_Shop_Metabox_Single_360_Viewer' ) ) {
    class Quizora_Shop_Metabox_Single_360_Viewer {

        private static $_instance = null;

        public static function instance() {
            if ( is_null( self::$_instance ) ) {
                self::$_instance = new self();
            }

            return self::$_instance;
        }

        function __construct() {
            add_filter( 'cs_metabox_options', array( $this, 'product_options' ) );
        }

        function product_options( $options ) {

			$options[] = array(
				'id'        => '_360viewer_gallery',
				'title'     => esc_html__('Product 360 View Gallery','quizora-pro'),
				'post_type' => 'product',
				'context'   => 'side',
				'priority'  => 'low',
				'sections'  => array(
							array(
							'name'   => '360view_section',
							'fields' =>  array(
											array (
												'id'          => 'product-360view-gallery',
												'type'        => 'gallery',
												'title'       => esc_html__('Gallery Images', 'quizora-pro'),
												'desc'        => esc_html__('Simply add images to gallery items.', 'quizora-pro'),
												'add_title'   => esc_html__('Add Images', 'quizora-pro'),
												'edit_title'  => esc_html__('Edit Images', 'quizora-pro'),
												'clear_title' => esc_html__('Remove Images', 'quizora-pro'),
											)
										)
							)
							)
			);
			$options[] = array(
				'id'        => '_featured_video',
				'title'     => esc_html__('Featured Video', 'quizora-pro'),
				'post_type' => 'product',
				'context'   => 'side',
				'priority'  => 'low',
				'sections'  => array(
					array(
					'name'   => 'video_section',
					'fields' => array( 
						array(
						'id'      => 'video_input_type',
						'type'    => 'select',
						'title'   => esc_html__('Video Type', 'quizora-pro'),
						'options' => array(
							'upload' => esc_html__('Upload Video', 'quizora-pro'),
							'url'    => esc_html__('Video URL', 'quizora-pro'),
						),
						'default' => 'upload',
						), 
						array(
						'id'       => 'product_featured_video_upload',
						'type'     => 'upload',
						'title'    => esc_html__('Upload Video', 'quizora-pro'),
						'desc'     => esc_html__('Upload a video file (MP4, WebM, etc.).', 'quizora-pro'),
						'settings' => array(
							'library' => 'video',
						),
						'dependency' => array('video_input_type', '==', 'upload'),  
						), 

						array(
						'id'       => 'product_featured_video_fallbackimage',
						'type'     => 'upload',
						'title'    => esc_html__('Upload Fallback image', 'quizora-pro'),
						'desc'     => esc_html__('Upload a Image file.', 'quizora-pro'),
						'settings' => array(
							'library' => 'image',
						),
						'dependency' => array('video_input_type', '==', 'upload'),  
						), 
						array(
						'id'         => 'product_featured_video_url',
						'type'       => 'text',
						'title'      => esc_html__('Video URL', 'quizora-pro'),
						'desc'       => esc_html__('Enter a YouTube, Vimeo, or video URL.', 'quizora-pro'),
						'attributes' => array(
							'placeholder' => 'https://www.youtube.com/watch?v=...',
						),
						'dependency' => array('video_input_type', '==', 'url'),  
						),

					array(
						'id'      => 'default_playfeatured_video',
						'type'    => 'switcher',
						'title'   => esc_html__('Default Play video', 'quizora-pro'),
						'label'   => esc_html__('Yes, Play video', 'quizora-pro'),
						'default' => false,
					),
					) )
				)
			);


			return $options;

		}

    }
}

Quizora_Shop_Metabox_Single_360_Viewer::instance();