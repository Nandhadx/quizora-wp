<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

if( !class_exists( 'Quizora_Shop_Single_Metabox_Options' ) ) {
    class Quizora_Shop_Single_Metabox_Options {

        private static $_instance = null;

        public static function instance() {
            if ( is_null( self::$_instance ) ) {
                self::$_instance = new self();
            }

            return self::$_instance;
        }

        function __construct() {
            add_filter( 'quizora_shop_product_custom_settings', array( $this, 'quizora_shop_product_custom_settings' ), 20 );
        }

        function quizora_shop_product_custom_settings( $options ) {

			$product_options = array(

				# Product New Label
					array(
						'id'         => 'product-new-label',
						'type'       => 'switcher',
						'title'      => esc_html__('Add "New" label', 'quizora-shop'),
					),
					array(
						'id'         => 'product-new-label-text',
						'type'       => 'text',
						'title'      => esc_html__('Change Label Text', 'quizora-shop'),
						'default'    => esc_html__('New', 'quizora-shop'),
						'dependency' => array('product-new-label', '==', 'true'),
					),

					 
			);

			$options = array_merge( $options, $product_options );

			return $options;

        }

    }
}

Quizora_Shop_Single_Metabox_Options::instance();