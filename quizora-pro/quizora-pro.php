<?php
/**
 * Plugin Name:	Quizora Pro
 * Description: Adds advanced features for Quizora Theme.
 * Version: 1.0.0
 * Author: the Ndxstudio team
 * Author URI: https://ndxstudio.com/
 * Text Domain: quizora-pro
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

if( !class_exists( 'QuizoraPro' ) ) {
    class QuizoraPro {

        private static $_instance = null;

        public static function instance() {
            if ( is_null( self::$_instance ) ) {
                self::$_instance = new self();
            }

            return self::$_instance;
        }

        function __construct() {

            $this->define_constants();

            /**
             * Before Hook
             */
            do_action( 'quizora_pro_before_plugin_load' );

                $this->load_helper();
                $this->load_modules();
                $this->frontend();
                $this->load_post_types();
                $this->load_widget_area_generator();

                add_filter( 'cs_framework_settings', array ( $this, 'quizora_cs_framework_settings' ) );

                add_action( 'plugins_loaded', array( $this, 'check_if_user_logged_in' ) );

            /**
             * After Hook
             */
            do_action( 'quizora_pro_after_plugin_load' );
        }

        function check_if_user_logged_in() {

            $this->load_codestar();

        }

        function define_constants() {

            define( 'QUIZORA_PRO_VERSION', '1.0.0' );
            define( 'QUIZORA_PRO_DIR_PATH', trailingslashit( plugin_dir_path( __FILE__ ) ) );
            define( 'QUIZORA_PRO_DIR_URL', trailingslashit( plugin_dir_url( __FILE__ ) ) );
            if( !defined('QUIZORA_CUSTOMISER_VAL') ) {
                define( 'QUIZORA_CUSTOMISER_VAL', 'quizora-customiser-option');
            }

        }

        function i18n() {
            add_action( 'plugins_loaded', array( $this, 'i18n' ) );
            load_plugin_textdomain( 'quizora-pro', false, dirname( plugin_basename( __FILE__ ) ) . '/languages' );
        }

        function load_codestar() {
            if( !defined( 'CS_OPTION' ) ) {
                define( 'CS_OPTION', '_quizora_cs_options' );
            }
            define( 'NDXSTUDIO_CS_FOLDER_PATH', 'quizora-pro' );
            require_once QUIZORA_PRO_DIR_PATH . 'cs-framework/cs-framework.php';
        }

        function load_helper() {
            require_once QUIZORA_PRO_DIR_PATH . 'functions.php';
        }

        function load_modules() {

            /**
             * Before Hook
             */
            do_action( 'quizora_pro_before_load_modules' );

                foreach( glob( QUIZORA_PRO_DIR_PATH. 'modules/*/index.php'  ) as $module ) {
                    include_once $module;
                }

            /**
             * After Hook
             */
            do_action( 'quizora_pro_after_load_modules' );

        }

        function load_post_types() {
            require_once QUIZORA_PRO_DIR_PATH . 'post-types/post-types.php';
        }

        function load_widget_area_generator() {
            require_once QUIZORA_PRO_DIR_PATH . 'widget-area/widget-area.php';
        }

        function frontend() {
            add_filter( 'body_class', array( $this, 'add_body_classes' ) );
            add_action( 'wp_enqueue_scripts', array( $this, 'enqueue_assets' ) );
            add_action( 'wp_enqueue_scripts', array( $this, 'archive_enqueue_assets'));
            add_action( 'admin_enqueue_scripts', array( $this,'quizorapro_enqueue_scripts'));
        }

        function add_body_classes( $classes ) {
            $classes[] = 'quizora-pro-'.QUIZORA_PRO_VERSION;
            return $classes;
        }

        function enqueue_assets() {

            /**
             * Add Common css & javascript
             */

            wp_enqueue_style( 'quizora-pro-widget', QUIZORA_PRO_DIR_URL . 'assets/css/widget.css', false, QUIZORA_PRO_VERSION, 'all');
            wp_enqueue_style( 'quizora-pro-service', QUIZORA_PRO_DIR_URL . 'assets/css/service.css', false, QUIZORA_PRO_VERSION, 'all');
            wp_enqueue_style( 'quizora-pro-career', QUIZORA_PRO_DIR_URL . 'assets/css/careers.css', false, QUIZORA_PRO_VERSION, 'all');
            do_action( 'quizora_pro_after_asset_enqueue' );
        }

        function quizorapro_enqueue_scripts() {
            if ( !is_admin() ) {
                return;
            }
            wp_enqueue_script( 'quizora-pro-admin-script', QUIZORA_PRO_DIR_URL . 'assets/js/script.js', array( 'jquery' ), QUIZORA_PRO_VERSION, true );
            wp_localize_script('quizora-pro-admin-script', 'quizora_urls', array(
                    'ajaxurl' => admin_url('admin-ajax.php'),
                    'wpnonce' => wp_create_nonce('quizora_ajax_settings_nonce')
            ));
            wp_enqueue_script('quizora-pro-admin-career',  QUIZORA_PRO_DIR_URL . 'assets/js/career.js', array('jquery'), QUIZORA_PRO_VERSION,   true);
            wp_localize_script('quizora-pro-admin-career', 'quizora_career_urls', array(
                'ajaxurl' => admin_url('admin-ajax.php'),
                'nonce' => wp_create_nonce('quizora_ajax_settings_nonce')
            ));
        }

        function archive_enqueue_assets() {
            wp_enqueue_script( 'quizora-pro-archive-script', QUIZORA_PRO_DIR_URL . 'assets/js/archive_script.js', array( 'jquery' ), QUIZORA_PRO_VERSION, true );
        }

        function quizora_cs_framework_settings($settings){

	        $settings           = array(
	          'menu_title'      => esc_html__('Quizora Settings', 'quizora-pro'),
	          'menu_type'       => 'menu',
	          'menu_slug'       => 'quizora-pro-settings',
	          'ajax_save'       => true,
	          'show_reset_all'  => false,
	          'framework_title' => esc_html__('Quizora', 'quizora-pro'),
	        );

            return apply_filters( 'quizora_pro_cs_framework_settings', $settings );
        }

    }
}

if( !function_exists( 'quizora_pro' ) ) {
    function quizora_pro() {
        return QuizoraPro::instance();
    }
}

register_activation_hook( __FILE__, 'quizora_pro_activation_hook' );
function quizora_pro_activation_hook() {
    if (!class_exists ( 'QuizoraPlus' )) {
        deactivate_plugins( plugin_basename( __FILE__ ) );
        $message = sprintf(
            esc_html__( '"%1$s" requires "%2$s" to be installed and activated.', 'quizora-pro' ),
            '<strong>' . esc_html__( 'Quizora Pro Plugin', 'quizora-pro' ) . '</strong>',
            '<strong>' . esc_html__( 'Quizora Plus Plugin', 'quizora-pro' ) . '</strong>'
        );
        wp_die( sprintf( '<div class="notice notice-warning is-dismissible"><p>%1$s</p></div>', $message ), 'Plugin dependency check', array( 'back_link' => true ) );
    } else {
        quizora_pro();

        // Updating customizer default values
        $saved_settings = get_option( QUIZORA_CUSTOMISER_VAL );
        $saved_settings = (is_array($saved_settings) && !empty($saved_settings)) ? $saved_settings : array ();

        if(!array_key_exists('pro-settings-updated',  $saved_settings)) {
            $pro_defaults = apply_filters( 'quizora_pro_customizer_default', array( 'pro-settings-updated' => true ) );
            $saved_settings = array_merge($saved_settings, $pro_defaults);
        }

        if(class_exists('WooCommerce')) {
            if(!array_key_exists('shop-pro-settings-updated',  $saved_settings)) {
                $shop_pro_defaults = apply_filters( 'quizora_shop_pro_customizer_default', array( 'shop-pro-settings-updated' => true ) );
                $saved_settings = array_merge($saved_settings, $shop_pro_defaults);
            }
        }

        if(!empty($saved_settings)) {
            update_option( constant( 'QUIZORA_CUSTOMISER_VAL' ), $saved_settings );
        }

    }
}

if (class_exists ( 'QuizoraPlus' ) && class_exists ( 'QuizoraPro' )) {
    quizora_pro();
} else {
    add_action( 'admin_init', 'quizora_init' );
    function quizora_init() {
        deactivate_plugins( __FILE__ );
    }
}