<?php

/**
 * Plugin Name:	Ndxstudio Elementor Addon
 * Description: Adds additional modules for Elementor plugin.
 * Version: 1.0.0
 * Author: the Ndxstudio team
 * Author URI: https://ndxstudio.com/
 * Text Domain: ndxstudio-elementor-addon
 * Elementor tested up to: 3.28.3
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

if( !class_exists( 'NdxstudioElementorAddon' ) ) {
    class NdxstudioElementorAddon {

        private static $_instance = null;

        public static function instance() {
            if ( is_null( self::$_instance ) ) {
                self::$_instance = new self();
            }

            return self::$_instance;
        }

        function __construct() {

			 /**
             * Before Init
             */
				$this->before_init();

                /**
                 * Load language text domian
                 */
                add_action('init', array($this, 'load_textdomain'));
                // Add this line to define translatable constants after init
                add_action('init', array($this, 'define_translatable_constants'), 11);


                $this->register_modules();
                $this->load_assets();


        }
		function before_init() {
            $this->define_non_translatable_constants();
			require_once NDXSTUDIO_ELEMENTOR_ADDON_DIR_PATH . 'helpers/helper.php';
		}
        function define_non_translatable_constants()
        {
            define('NDXSTUDIO_ELEMENTOR_ADDON_VERSION', '1.0.0');
            define('NDXSTUDIO_ELEMENTOR_ADDON_ABS_PATH', dirname(__FILE__));
            define('NDXSTUDIO_ELEMENTOR_ADDON_BASE_NAME', dirname(plugin_basename(__FILE__)));
            define('NDXSTUDIO_ELEMENTOR_ADDON_DIR_PATH', trailingslashit(plugin_dir_path(__FILE__)));
            define('NDXSTUDIO_ELEMENTOR_ADDON_DIR_URL', trailingslashit(plugin_dir_url(__FILE__)));
        }

        // Create this new method for translatable constants
        function define_translatable_constants()
        {
            define('NDXSTUDIO_ELEMENTOR_ADDON_NAME', esc_html__('Ndxstudio Elementor Addon', 'ndxstudio-elementor-addon'));
        }
        function load_textdomain() {
            load_plugin_textdomain( 'ndxstudio-elementor-addon', false, NDXSTUDIO_ELEMENTOR_ADDON_BASE_NAME . '/languages' );
        }

        function register_modules() {
            require_once NDXSTUDIO_ELEMENTOR_ADDON_DIR_PATH . 'inc/register.php';
        }

        function load_assets() {
            add_action( 'elementor/editor/before_enqueue_scripts', array( $this, 'enqueue_ele_scripts' ), 10 ); // Elementor Assets file

            add_action( 'wp_enqueue_scripts', array( $this, 'enqueue_styles' ), 10 );
            add_action( 'wp_enqueue_scripts', array( $this, 'add_inline_styles' ), 10 );
            add_action( 'wp_enqueue_scripts', array( $this, 'enqueue_scripts' ), 10 );
        }

        function enqueue_styles() {

            wp_enqueue_style( 'ndxstudio-elementor-addon-core', NDXSTUDIO_ELEMENTOR_ADDON_DIR_URL . 'assets/css/core.css', false, NDXSTUDIO_ELEMENTOR_ADDON_VERSION, 'all');

            $css = $this->generate_core_css();
            if( !empty( $css ) ) {
                wp_add_inline_style( 'ndxstudio-elementor-addon-core', ':root {'.$css.'}' );
            }

            // add css files from elementor widgets
            do_action('ndxstudio_elementor_enqueue_styles');

        }

        function generate_core_css() {

            $css = "\n";

            $css .=  '--ndxstudio-elementor-color-primary: '.ndxstudio_elementor_global_colors( 'system_colors', 0 ).';'."\n";
            $css .=  '--ndxstudio-elementor-color-primary-rgb: '.ndxstudio_hex2rgba(ndxstudio_elementor_global_colors( 'system_colors', 0 ), false).';'."\n";
            $css .=  '--ndxstudio-elementor-color-secondary: '.ndxstudio_elementor_global_colors( 'system_colors', 1 ).';'."\n";
            $css .=  '--ndxstudio-elementor-color-secondary-rgb: '.ndxstudio_hex2rgba(ndxstudio_elementor_global_colors( 'system_colors', 1 ), false).';'."\n";
            $css .=  '--ndxstudio-elementor-color-text: '.ndxstudio_elementor_global_colors( 'system_colors', 2 ).';'."\n";
            $css .=  '--ndxstudio-elementor-color-text-rgb: '.ndxstudio_hex2rgba(ndxstudio_elementor_global_colors( 'system_colors', 2 ), false).';'."\n";
            $css .=  '--ndxstudio-elementor-color-accent: '.ndxstudio_elementor_global_colors( 'system_colors', 3 ).';'."\n";
            $css .=  '--ndxstudio-elementor-color-accent-rgb: '.ndxstudio_hex2rgba(ndxstudio_elementor_global_colors( 'system_colors', 3 ), false).';'."\n";

            $css .=  '--ndxstudio-elementor-color-custom-1: '.ndxstudio_elementor_global_colors( 'custom_colors', 0 ).';'."\n";
            $css .=  '--ndxstudio-elementor-color-custom-1-rgb: '.ndxstudio_hex2rgba(ndxstudio_elementor_global_colors( 'custom_colors', 0 ), false).';'."\n";
            $css .=  '--ndxstudio-elementor-color-custom-2: '.ndxstudio_elementor_global_colors( 'custom_colors', 1 ).';'."\n";
            $css .=  '--ndxstudio-elementor-color-custom-2-rgb: '.ndxstudio_hex2rgba(ndxstudio_elementor_global_colors( 'custom_colors', 1 ), false).';'."\n";
            $css .=  '--ndxstudio-elementor-color-custom-3: '.ndxstudio_elementor_global_colors( 'custom_colors', 2 ).';'."\n";
            $css .=  '--ndxstudio-elementor-color-custom-3-rgb: '.ndxstudio_hex2rgba(ndxstudio_elementor_global_colors( 'custom_colors', 2 ), false).';'."\n";
            $css .=  '--ndxstudio-elementor-color-custom-4: '.ndxstudio_elementor_global_colors( 'custom_colors', 3 ).';'."\n";
            $css .=  '--ndxstudio-elementor-color-custom-4-rgb: '.ndxstudio_hex2rgba(ndxstudio_elementor_global_colors( 'custom_colors', 3 ), false).';'."\n";

            $css .=  '--ndxstudio-elementor-typo-primary-font-family: '.ndxstudio_elementor_global_colors( 'system_typography', 0 )['typography_font_family'].';'."\n";
            $css .=  '--ndxstudio-elementor-typo-primary-font-weight: '.ndxstudio_elementor_global_colors( 'system_typography', 0 )['typography_font_weight'].';'."\n";
            $css .=  '--ndxstudio-elementor-typo-secondary-font-family: '.ndxstudio_elementor_global_colors( 'system_typography', 1 )['typography_font_family'].';'."\n";
            $css .=  '--ndxstudio-elementor-typo-secondary-font-weight: '.ndxstudio_elementor_global_colors( 'system_typography', 1 )['typography_font_weight'].';'."\n";
            $css .=  '--ndxstudio-elementor-typo-text-font-family: '.ndxstudio_elementor_global_colors( 'system_typography', 2 )['typography_font_family'].';'."\n";
            $css .=  '--ndxstudio-elementor-typo-text-font-weight: '.ndxstudio_elementor_global_colors( 'system_typography', 2 )['typography_font_weight'].';'."\n";
            $css .=  '--ndxstudio-elementor-typo-accent-font-family: '.ndxstudio_elementor_global_colors( 'system_typography', 3 )['typography_font_family'].';'."\n";
            $css .=  '--ndxstudio-elementor-typo-accent-font-weight: '.ndxstudio_elementor_global_colors( 'system_typography', 3 )['typography_font_weight'].';'."\n";

            return $css;

        }

        function add_inline_styles() {

            wp_register_style( 'ndxstudio-elementor-addon-inline', '', array (), NDXSTUDIO_ELEMENTOR_ADDON_VERSION, 'all' );
            wp_enqueue_style( 'ndxstudio-elementor-addon-inline' );

            $css = apply_filters( 'ndxstudio_elementor_addon_inline_style', '' );

            if( !empty( $css ) ) {
                wp_add_inline_style( 'ndxstudio-elementor-addon-inline', $css );
            }

            // add inline css from elementor widgets
            do_action('ndxstudio_elementor_add_inline_styles');

        }

        function enqueue_ele_scripts() {
            wp_enqueue_style( 'ele-custom-css', NDXSTUDIO_ELEMENTOR_ADDON_DIR_URL . 'assets/css/ndxstudio-ele.css', NDXSTUDIO_ELEMENTOR_ADDON_VERSION, true );
        }

        function enqueue_scripts() {

            wp_register_script( 'ndxstudio-parallax-scroll', NDXSTUDIO_ELEMENTOR_ADDON_DIR_URL . 'assets/js/parallax-scroll.min.js', array ('jquery'), NDXSTUDIO_ELEMENTOR_ADDON_VERSION, true );
			wp_register_script( 'ndxstudio-parallax', NDXSTUDIO_ELEMENTOR_ADDON_DIR_URL . 'assets/js/parallax.min.js', array ('jquery'), NDXSTUDIO_ELEMENTOR_ADDON_VERSION, true );

            wp_enqueue_script( 'ndxstudio-elementor-addon-core', NDXSTUDIO_ELEMENTOR_ADDON_DIR_URL . 'assets/js/core.js', array ('jquery'), NDXSTUDIO_ELEMENTOR_ADDON_VERSION, true );

            $globals = apply_filters(
				'ndxstudio_elementor_addon_js_globals',
				array (
					'ajaxUrl' => admin_url('admin-ajax.php')
				)
			);

            wp_localize_script('ndxstudio-elementor-addon-core', 'ndxstudioElementorAddonGlobals', $globals );

            // add js files from elementor widgets
            do_action('ndxstudio_elementor_enqueue_scripts');

        }


    }
}

if( !function_exists( 'ndxstudio_elementor_addon' ) ) {
    function ndxstudio_elementor_addon() {
        return NdxstudioElementorAddon::instance();
    }
}

if (  defined( 'ELEMENTOR_VERSION' ) ) {
    ndxstudio_elementor_addon();
} else {
    add_action( 'admin_init', 'ndxstudio_init' );
    function ndxstudio_init() {
        deactivate_plugins( plugin_basename( __FILE__ ) );
    }
}

register_activation_hook( __FILE__, 'ndxstudio_elementor_addon_activation_hook' );
function ndxstudio_elementor_addon_activation_hook() {

    if ( ! defined( 'ELEMENTOR_VERSION' ) ) {
        deactivate_plugins( plugin_basename( __FILE__ ) );
        $message = sprintf(
            esc_html__( '"%1$s" requires "%2$s" to be installed and activated.', 'ndxstudio-elementor-addon' ),
            '<strong>' . esc_html__( 'Ndxstudio Elementor Addon', 'ndxstudio-elementor-addon' ) . '</strong>',
            '<strong>' . esc_html__( 'Elementor Plugin', 'ndxstudio-elementor-addon' ) . '</strong>'
        );
        wp_die( sprintf( '<div class="notice notice-warning is-dismissible"><p>%1$s</p></div>', $message ), 'Plugin dependency check', array( 'back_link' => true ) );
    } else {
        ndxstudio_elementor_addon();
    }

}