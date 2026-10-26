<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

if( !class_exists( 'QuizoraHeaderProSideNav' ) ) {
    class QuizoraHeaderProSideNav {

        private static $_instance = null;
        private $global_layout    = '';
        private $global_sidebar   = '';

        public static function instance() {
            if ( is_null( self::$_instance ) ) {
                self::$_instance = new self();
            }

            return self::$_instance;
        }

        function __construct() {
            $this->load_module();
            $this->frontend();
            add_filter( 'theme_page_templates', array( $this, 'add_sidenav_template' ) );
            
        }

        function load_module() {
            include_once QUIZORA_PRO_DIR_PATH.'modules/header-side-nav/metabox/index.php';
        }

        function module_dir_path() {

            if( quizora_is_file_in_theme( __FILE__ ) ) {
                return QUIZORA_MODULE_DIR . '/header-side-nav';
            } else {
                return trailingslashit( plugin_dir_path( __FILE__ ) );
            }

        }

        function add_sidenav_template( $templates ) {
            $templates = array_merge( $templates, array( 'tpl-header-side-nav.php' => esc_html__('Header Side Navigation', 'quizora-pro' ) ) );
            return $templates;
        }

        function frontend() {
            add_action( 'quizora_after_main_css', array( $this, 'enqueue_assets' ) );

            // Add wrappers only for sidenav template
            add_action( 'quizora_before_smooth_wrapper', array( $this, 'open_sidenav_wrapper' ) );
            add_action( 'quizora_after_smooth_wrapper', array( $this, 'close_sidenav_wrapper' ) );
        }

        function open_sidenav_wrapper() {
            if ( is_page_template( 'tpl-header-side-nav.php' ) ) {
                echo '<div class="quizora-sidenav-container">';

                // Include partial content
                $template_file = $this->module_dir_path() . 'template/tpl-header-side-nav.php';
                if ( file_exists( $template_file ) ) {
                    include $template_file;
                }
            }
        }

        function close_sidenav_wrapper() {
            if ( is_page_template( 'tpl-header-side-nav.php' ) ) {
                echo '</div><!-- /.quizora-sidenav-container -->';
            }
        }

        function enqueue_assets() {
            $page_template = $this->get_page_template();
            if( $page_template == 'tpl-header-side-nav.php' ) {
                wp_enqueue_style( 'headersidenav', QUIZORA_PRO_DIR_URL . 'modules/header-side-nav/assets/css/header-side-nav.css', false, QUIZORA_PRO_VERSION, 'all' );
                wp_enqueue_script( 'headersidenav-js', QUIZORA_PRO_DIR_URL . 'modules/header-side-nav/assets/js/hamburger-menu.js', false, QUIZORA_PRO_VERSION, 'all' );
            }
        }

        function get_page_template() {
            if( is_singular('page') ) {
                return get_post_meta( get_the_ID(), '_wp_page_template', true );
            }
        }
    }
}

QuizoraHeaderProSideNav::instance();