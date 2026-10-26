<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

if (! class_exists ( 'QuizoraProPostTypes' )) {
	/**
	 *
	 * @author ndxstudio11
	 *
	 */
	class QuizoraProPostTypes {

        private static $_instance = null;

        public static function instance() {
            if ( is_null( self::$_instance ) ) {
                self::$_instance = new self();
            }

            return self::$_instance;
        }

		function __construct() {

			// Mega Menu Post Type
			require_once QUIZORA_PRO_DIR_PATH . 'post-types/mega-menu-post-type.php';
			// Services Post Type
			require_once QUIZORA_PRO_DIR_PATH . 'post-types/services-post-type.php';
			// Careers Post Type
			require_once QUIZORA_PRO_DIR_PATH . 'post-types/careers-post-type.php';
			// Careers Global Settings
			require_once QUIZORA_PRO_DIR_PATH . 'post-types/career-global-settings.php';
			// Services Global Settings
			require_once QUIZORA_PRO_DIR_PATH . 'post-types/services-global-settings.php';

		}
	}
}

QuizoraProPostTypes::instance();