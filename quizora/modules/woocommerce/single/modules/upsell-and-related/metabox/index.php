<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

if( !class_exists( 'Quizora_Shop_Metabox_Single_Upsell_Related' ) ) {
    class Quizora_Shop_Metabox_Single_Upsell_Related {

        private static $_instance = null;

        public static function instance() {
            if ( is_null( self::$_instance ) ) {
                self::$_instance = new self();
            }

            return self::$_instance;
        }

        function __construct() {

			add_filter( 'quizora_shop_product_custom_settings', array( $this, 'quizora_shop_product_custom_settings' ), 10 );

		}

        function quizora_shop_product_custom_settings( $options ) {

			$ct_dependency      = array ();
			$upsell_dependency  = array ( 'show-upsell', '==', 'true');
			$related_dependency = array ( 'show-related', '==', 'true');
			if( function_exists('quizora_shop_single_module_custom_template') ) {
				$ct_dependency['dependency'] 	= array ( 'product-template', '!=', 'custom-template');
				$upsell_dependency 				= array ( 'product-template|show-upsell', '!=|==', 'custom-template|true');
				$related_dependency 			= array ( 'product-template|show-related', '!=|==', 'custom-template|true');
			}

			$product_options = array (

				array_merge (
					array(
						'id'         => 'show-upsell',
						'type'       => 'select',
						'title'      => esc_html__('Show Upsell Products', 'quizora'),
						'class'      => 'chosen',
						'default'    => 'admin-option',
						'attributes' => array( 'data-depend-id' => 'show-upsell' ),
						'options'    => array(
							'admin-option' => esc_html__( 'Admin Option', 'quizora' ),
							'true'         => esc_html__( 'Show', 'quizora'),
							null           => esc_html__( 'Hide', 'quizora'),
						)
					),
					$ct_dependency
				),

				array(
					'id'         => 'upsell-column',
					'type'       => 'select',
					'title'      => esc_html__('Choose Upsell Column', 'quizora'),
					'class'      => 'chosen',
					'default'    => 4,
					'options'    => array(
						'admin-option' => esc_html__( 'Admin Option', 'quizora' ),
						1              => esc_html__( 'One Column', 'quizora' ),
						2              => esc_html__( 'Two Columns', 'quizora' ),
						3              => esc_html__( 'Three Columns', 'quizora' ),
						4              => esc_html__( 'Four Columns', 'quizora' ),
					),
					'dependency' => $upsell_dependency
				),

				array(
					'id'         => 'upsell-limit',
					'type'       => 'select',
					'title'      => esc_html__('Choose Upsell Limit', 'quizora'),
					'class'      => 'chosen',
					'default'    => 4,
					'options'    => array(
						'admin-option' => esc_html__( 'Admin Option', 'quizora' ),
						1              => esc_html__( 'One', 'quizora' ),
						2              => esc_html__( 'Two', 'quizora' ),
						3              => esc_html__( 'Three', 'quizora' ),
						4              => esc_html__( 'Four', 'quizora' ),
						5              => esc_html__( 'Five', 'quizora' ),
						6              => esc_html__( 'Six', 'quizora' ),
						7              => esc_html__( 'Seven', 'quizora' ),
						8              => esc_html__( 'Eight', 'quizora' ),
						9              => esc_html__( 'Nine', 'quizora' ),
						10              => esc_html__( 'Ten', 'quizora' ),
					),
					'dependency' => $upsell_dependency
				),

				array_merge (
					array(
						'id'         => 'show-related',
						'type'       => 'select',
						'title'      => esc_html__('Show Related Products', 'quizora'),
						'class'      => 'chosen',
						'default'    => 'admin-option',
						'attributes' => array( 'data-depend-id' => 'show-related' ),
						'options'    => array(
							'admin-option' => esc_html__( 'Admin Option', 'quizora' ),
							'true'         => esc_html__( 'Show', 'quizora'),
							null           => esc_html__( 'Hide', 'quizora'),
						)
					),
					$ct_dependency
				),

				array(
					'id'         => 'related-column',
					'type'       => 'select',
					'title'      => esc_html__('Choose Related Column', 'quizora'),
					'class'      => 'chosen',
					'default'    => 4,
					'options'    => array(
						'admin-option' => esc_html__( 'Admin Option', 'quizora' ),
						2              => esc_html__( 'Two Columns', 'quizora' ),
						3              => esc_html__( 'Three Columns', 'quizora' ),
						4              => esc_html__( 'Four Columns', 'quizora' ),
					),
					'dependency' => $related_dependency
				),

				array(
					'id'         => 'related-limit',
					'type'       => 'select',
					'title'      => esc_html__('Choose Related Limit', 'quizora'),
					'class'      => 'chosen',
					'default'    => 4,
					'options'    => array(
						'admin-option' => esc_html__( 'Admin Option', 'quizora' ),
						1              => esc_html__( 'One', 'quizora' ),
						2              => esc_html__( 'Two', 'quizora' ),
						3              => esc_html__( 'Three', 'quizora' ),
						4              => esc_html__( 'Four', 'quizora' ),
						5              => esc_html__( 'Five', 'quizora' ),
						6              => esc_html__( 'Six', 'quizora' ),
						7              => esc_html__( 'Seven', 'quizora' ),
						8              => esc_html__( 'Eight', 'quizora' ),
						9              => esc_html__( 'Nine', 'quizora' ),
						10              => esc_html__( 'Ten', 'quizora' ),
					),
					'dependency' => $related_dependency
				)

			);

			$options = array_merge( $options, $product_options );

			return $options;

		}

    }
}

Quizora_Shop_Metabox_Single_Upsell_Related::instance();