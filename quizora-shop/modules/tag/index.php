<?php

/**
 * Listings - Tag
 */


if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

if( !class_exists( 'Quizora_Shop_Listing_Tag' ) ) {

    class Quizora_Shop_Listing_Tag {

        private static $_instance = null;

        private $settings;

        public static function instance() {

            if ( is_null( self::$_instance ) ) {
                self::$_instance = new self();
            }

            return self::$_instance;

        }

        function __construct() {

            /* Load Modules */
                $this->load_modules();

        }

        /*
        Load Modules
        */
            function load_modules() {

                /* Customizer */
                    include_once QUIZORA_SHOP_PATH . 'modules/tag/customizer/index.php';

            }

    }

}


if( !function_exists('quizora_shop_listing_tag') ) {
	function quizora_shop_listing_tag() {
		return Quizora_Shop_Listing_Tag::instance();
	}
}

quizora_shop_listing_tag();