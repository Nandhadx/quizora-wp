<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

if( !class_exists( 'QuizoraPlusHeaderIconsWidget' ) ) {
    class QuizoraPlusHeaderIconsWidget {

        private static $_instance = null;

        public static function instance() {
            if ( is_null( self::$_instance ) ) {
                self::$_instance = new self();
            }

            return self::$_instance;
        }

        function __construct() {
            add_action( 'elementor/widgets/register', array( $this, 'register_widgets' ) );
            add_action( 'elementor/frontend/after_register_styles', array( $this, 'register_widget_styles' ) );
            add_action( 'elementor/frontend/after_register_scripts', array( $this, 'register_widget_scripts' ) );
            add_action( 'elementor/preview/enqueue_styles', array( $this, 'register_preview_styles') );

            add_action( 'wp_ajax_yith_wcwl_update_wishlist_count', array( $this, 'yith_wcwl_ajax_update_count' ) );
            add_action( 'wp_ajax_nopriv_yith_wcwl_update_wishlist_count', array( $this, 'yith_wcwl_ajax_update_count' ) );

            // Search filter
            add_action( 'pre_get_posts', array( $this, 'filter_search_results' ) );
        }

        function register_widgets( $widgets_manager ) {
            require QUIZORA_PLUS_DIR_PATH. 'modules/menu/elementor/widgets/header-icons/class-widget-header-icons.php';
            $widgets_manager->register( new \Elementor_Header_Icons() );
        }

        function register_widget_styles() {
            wp_register_style( 'ndxstudio-header-icons',
                QUIZORA_PLUS_DIR_URL . 'modules/menu/elementor/widgets/assets/css/header-icons.css', array(), QUIZORA_PLUS_VERSION );

            if( function_exists( 'is_woocommerce' ) ) {
                wp_register_style( 'ndxstudio-header-carticons',
                    QUIZORA_PLUS_DIR_URL . 'modules/menu/elementor/widgets/assets/css/header-carticon.css', array(), QUIZORA_PLUS_VERSION );
            }
        }

        function register_widget_scripts() {
            wp_register_script( 'jquery-nicescroll',
                QUIZORA_PLUS_DIR_URL . 'modules/menu/elementor/widgets/assets/js/jquery.nicescroll.js', array(), QUIZORA_PLUS_VERSION, true );
            wp_register_script( 'ndxstudio-header-icons',
                QUIZORA_PLUS_DIR_URL . 'modules/menu/elementor/widgets/assets/js/header-icons.js', array(), QUIZORA_PLUS_VERSION, true );
        }

        function register_preview_styles() {
            wp_enqueue_style( 'ndxstudio-header-icons' );
            wp_enqueue_style( 'ndxstudio-header-carticons' );
            wp_enqueue_script( 'jquery-nicescroll' );
            wp_enqueue_script( 'ndxstudio-header-icons' );
        }

        function yith_wcwl_ajax_update_count() {
            wp_send_json( array(
                'count' => yith_wcwl_count_products()
            ) );
        }

        public function render_search_form() {

            ob_start();
            ?>

            <form role="search" method="get" class="ndxstudio-search-form" action="<?php echo esc_url( home_url('/') ); ?>">

                <?php wp_nonce_field( 'ndxstudio_search_filter_action', 'ndxstudio_search_nonce' ); ?>

                <select name="search_type" class="ndxstudio-search-filter">
                    <option value="all"><?php esc_html_e('All','quizora-plus'); ?></option>
                    <option value="post"><?php esc_html_e('Posts','quizora-plus'); ?></option>
                    <option value="page"><?php esc_html_e('Pages','quizora-plus'); ?></option>

                    <?php if( class_exists('WooCommerce') ) : ?>
                        <option value="product"><?php esc_html_e('Products','quizora-plus'); ?></option>
                    <?php endif; ?>
                    <?php if( post_type_exists('ndxstudio_services') ) : ?>
                    <option value="ndxstudio_services"><?php esc_html_e('Services','quizora-plus'); ?></option>
                    <?php endif; ?>
                </select>

                <input type="search"
                    name="s"
                    value="<?php echo esc_attr( get_search_query() ); ?>"
                    placeholder="<?php esc_attr_e('Search...','quizora-plus'); ?>"
                />

                <button type="submit">
                    <i class="fas fa-search"></i>
                </button>

            </form>

            <?php

            return ob_get_clean();
        }

        public function filter_search_results( $query ) {

            if ( is_admin() || ! $query->is_main_query() || ! $query->is_search() ) {
                return;
            }

            if (
                !isset($_GET['ndxstudio_search_nonce']) ||
                !wp_verify_nonce(
                    sanitize_text_field($_GET['ndxstudio_search_nonce']),
                    'ndxstudio_search_filter_action'
                )
            ) {
                return;
            }

            if ( isset($_GET['search_type']) ) {

                $allowed = array('post','page','product','ndxstudio_services');

                $type = sanitize_text_field($_GET['search_type']);

                if( in_array($type, $allowed, true) && $type !== 'all' ) {
                    $query->set( 'post_type', $type );
                }

            }
        }


    }
}

QuizoraPlusHeaderIconsWidget::instance();
