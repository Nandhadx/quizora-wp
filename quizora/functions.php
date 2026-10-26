<?php

if( !class_exists( 'Quizora_Loader' ) ) {

    class Quizora_Loader {

        private static $_instance = null;

        private $theme_defaults = array ();

        public static function instance() {
            if ( is_null( self::$_instance ) ) {
                self::$_instance = new self();
            }

            return self::$_instance;
        }

        function __construct() {
            $this->define_constants();
            $this->load_helpers();

            $this->theme_defaults = quizora_theme_defaults();
            add_action( 'after_setup_theme', array( $this, 'set_theme_support' ) );

            add_action( 'wp_enqueue_scripts', array( $this, 'enqueue_js' ), 50 );

            add_action( 'wp_enqueue_scripts', array( $this, 'enqueue_css' ), 50 );
            add_action( 'wp_enqueue_scripts', array( $this, 'add_inline_style' ), 60 );

            add_action( 'quizora_after_main_css', array( $this, 'add_google_fonts' ) );

            add_action( 'after_setup_theme', array( $this, 'include_module_helpers' ) );
            // Disable emoji script and styles
            remove_action('wp_head',array($this,'remove_emoji_detection_script'), 7);
            remove_action('wp_print_styles', array($this,'print_emoji_styles'), 10);

            
            //One click demo import
            add_filter('ocdi/import_files', array($this, 'ocdi_import_files'), 10);
            add_filter('ocdi/after_import', array($this, 'import_elementor_on_theme_activation'), 11);
            add_filter('ocdi/import_files', array($this, 'ocdi_before_widgets_import'), 9);
            add_action('after_switch_theme', array($this, 'modify_xml_file'));
            add_action('ocdi/before_content_import', array($this, 'woocommerce_before_content_import'));
            add_filter('ocdi/regenerate_thumbnails_in_content_import', '__return_false');
            add_filter('ocdi/after_import', array($this, 'quizora_import_all_service_meta'), 12);
        }
        function define_constants() {
            define( 'QUIZORA_ROOT_DIR', get_template_directory() );
            define( 'QUIZORA_ROOT_URI', get_template_directory_uri() );
            define( 'QUIZORA_MODULE_DIR', QUIZORA_ROOT_DIR.'/modules'  );
            define( 'QUIZORA_MODULE_URI', QUIZORA_ROOT_URI.'/modules' );
            define( 'QUIZORA_LANG_DIR', QUIZORA_ROOT_DIR.'/languages' );

            $theme = wp_get_theme();
            define( 'QUIZORA_THEME_NAME', $theme->get('Name'));
            define( 'QUIZORA_THEME_VERSION', $theme->get('Version'));
        }

        function load_helpers() {
            include_once QUIZORA_ROOT_DIR . '/helpers/helper.php';
        }
         //one click demo import
        function woocommerce_before_content_import()
        {
            $woocommerce_pages = [
                'shop',
                'cart',
                'checkout',
                'my-account',
            ];
            foreach (
                $woocommerce_pages as $slug
            ) {
                $page = get_page_by_path($slug);
                if (
                    $page
                ) {
                    wp_delete_post($page->ID, true);
                }
            }
        }
        function ocdi_import_files()
        {
            return array(
                array(
                    'import_file_name'           => 'Default Demo',
                    'import_file_url'            => QUIZORA_ROOT_URI . '/ocdi/theme-content.xml',
                    'import_customizer_file_url' => QUIZORA_ROOT_URI . '/ocdi/theme-customizer.dat',
                    'import_widget_file_url'     => QUIZORA_ROOT_URI . '/ocdi/theme-widgets.wie',
                    'import_preview_image_url'   => QUIZORA_ROOT_URI . '/screenshot.png',
                    'import_notice'              => __('After you import this demo, you will have to setup the slider separately.', 'quizora'),
                    'preview_url'                => 'https://wdthms.wpengine.com/',
                )
            );
        }
        function modify_xml_file()
        {
            // Define paths
            $themeRootDirUri = get_template_directory_uri() . '/ocdi/uploads/';
            $themeRootDirUri1 = get_template_directory_uri();
            $themeRootDir = get_template_directory();
            $themeName = basename($themeRootDir); // Get the current theme directory name
            $xmlFilePath = $themeRootDir . '/ocdi/theme-content.xml';
            if (file_exists($xmlFilePath)) {
                $dom = new DOMDocument();
                $dom->load($xmlFilePath);
                $xmlContent = $dom->saveXML();
                $replacements = [
                    '<wp:attachment_url><![CDATA[https://wdthms.wpengine.com/wp-content/uploads/' => '<wp:attachment_url><![CDATA[' . $themeRootDirUri,
                    'src="https://wdthms.wpengine.com/wp-content/uploads/' => 'src="' . $themeRootDirUri,
                    '<guid isPermaLink="false">https://wdthms.wpengine.com/wp-content/uploads/' => '<guid isPermaLink="false">' . $themeRootDirUri,
                    '<link>https://wdthms.wpengine.com' => '<link>' .  $themeRootDirUri1,
                    'href="https://wdthms.wpengine.com' => 'href="' . $themeRootDirUri1,
                    'https:\/\/wdthms.wpengine.com' => home_url(),
                    'https://wdthms.wpengine.com' => home_url(),
                    '\/wp-content\/uploads' => '\/wp-content\/themes\/' . $themeName . '\/ocdi\/uploads'
                ];
                foreach ($replacements as $oldUrl => $newUrl) {
                    $xmlContent = str_replace($oldUrl, $newUrl, $xmlContent);
                }
                $dom->loadXML($xmlContent);
                $dom->save($xmlFilePath);
                echo "XML file has been modified and saved successfully.";
            } else {
                echo "XML file does not exist.";
            }
        }
        function ocdi_before_widgets_import()
        {
            $widget_file_path = QUIZORA_ROOT_DIR . '/ocdi/theme-widgets.wie';
            $json_data = file_get_contents($widget_file_path);
            $settings = json_decode($json_data, true);
            $term = 'ndxstudio-cw-';
            $newarr = array();
            foreach ($settings as $key => $value) {
                if (stripos($key, $term) !== false) {
                    $separated_string = str_replace($term, "", $key);
                    register_sidebar(array(
                        'name'          => $key,
                        'id'            => $key,
                        'before_widget' => '<div class="widget">',
                        'after_widget'  => '</div>',
                        'before_title'  => '<h2 class="widget-title">',
                        'after_title'   => '</h2>',
                    ));
                    $newarr[] = $key;
                }
            }

            $widget_areas_option = get_option('quizora-widget-areas');
            if (!empty($widget_areas_option) && is_array($widget_areas_option)) {
                $widget_areas1['widget-areas'] = array_unique(array_merge($newarr, $widget_areas_option['widget-areas']));
                update_option('quizora-widget-areas', $widget_areas1);
            } else {
                $widget_empty = array('widget-areas' => array());
                $widget_areas1['widget-areas'] = array_unique(array_merge($newarr, $widget_empty['widget-areas']));
                update_option('quizora-widget-areas', $widget_areas1);
            }
        }
        function import_elementor_on_theme_activation()
        {
            $theme_dir = get_template_directory();
            $file_path = $theme_dir . '/ocdi/site-settings.json';
            if (file_exists($file_path)) {
                $json_data = file_get_contents($file_path);
                $settings = json_decode($json_data, true);
                $settings_data = $settings['settings'];
                unset($settings_data['template']);
                $args = array(
                    'post_type' => 'elementor_library',
                    'post_status' => 'publish',
                    'post_title' => 'Default Kit',
                    'fields' => 'ids',
                );
                $query = new WP_Query($args);
                if ($query->have_posts()) {
                    while ($query->have_posts()) {
                        $query->the_post();
                        $post_id = get_the_ID();
                        $meta_data = array(
                            '_elementor_edit_mode' => 'builder',
                            '_wp_page_template' => 'default',
                            '_elementor_page_settings' => $settings_data,
                        );
                        foreach ($meta_data as $meta_key => $meta_value) {
                            add_post_meta($post_id, $meta_key, $meta_value);
                        }
                    }
                    wp_reset_postdata();
                }
            }

            // Helper function to get page ID by title
            function get_page_id_by_title($title)
            {
                $query = new WP_Query(array(
                    'post_type' => 'page',
                    'title' => $title,
                    'post_status' => 'publish',
                    'posts_per_page' => 1,
                    'fields' => 'ids',
                ));
                if ($query->have_posts()) {
                    $query->the_post();
                    $page_id = get_the_ID();
                    wp_reset_postdata();
                    return $page_id;
                }
                return null;
            }
            
            // Set default pages
            $front_page_id = get_page_id_by_title('Home - Consulting Firm');
            $shop_cart_id = get_page_id_by_title('Cart');
            $shop_checkout_id = get_page_id_by_title('Checkout');
            if ($front_page_id) {
                update_option('show_on_front', 'page');
                update_option('page_on_front', $front_page_id);
            }
            if ($shop_cart_id) {
                update_option('woocommerce_cart_page_id', $shop_cart_id);
            }
            if ($shop_checkout_id) {
                update_option('woocommerce_checkout_page_id', $shop_checkout_id);
            }
        }

        function quizora_import_all_service_meta() {

            $theme_dir = get_template_directory();
            $file = $theme_dir . '/ocdi/quizora-all-services.json';

            if (!file_exists($file)) return;

            $data = json_decode(file_get_contents($file), true);
            if (empty($data) || !is_array($data)) return;

            $services = get_posts([
                'post_type'      => 'ndxstudio_services',
                'posts_per_page' => -1,
                'post_status'    => 'any'
            ]);

            if (empty($services)) return;

            // 🔹 Index JSON by slug for faster lookup
            $data_by_slug = [];
            foreach ($data as $item) {
                if (!empty($item['slug'])) {
                    $data_by_slug[$item['slug']] = $item;
                }
            }

            foreach ($services as $service) {

                $slug = $service->post_name;

                if (empty($data_by_slug[$slug])) continue;

                $item = $data_by_slug[$slug];

                if (empty($item['meta']['_quizora_service_settings'])) continue;

                $settings = $item['meta']['_quizora_service_settings'];

                // 🔹 Replace service_icon URL
                if (!empty($settings['service_icon'])) {
                    $settings['service_icon'] = str_replace(
                        'https://wdthms.wpengine.com',
                        home_url(),
                        $settings['service_icon']
                    );

                    // Optional: convert to attachment ID
                    $id = attachment_url_to_postid($settings['service_icon']);
                    if ($id) {
                        $settings['service_icon'] = $id;
                    }
                }

                // 🔹 Replace feature_icon URLs
                if (!empty($settings['service_features']) && is_array($settings['service_features'])) {

                    foreach ($settings['service_features'] as $index => $feature) {

                        if (!empty($feature['feature_icon'])) {

                            $url = str_replace(
                                'https://wdthms.wpengine.com',
                                home_url(),
                                $feature['feature_icon']
                            );

                            // Optional: convert to attachment ID
                            $id = attachment_url_to_postid($url);

                            $settings['service_features'][$index]['feature_icon'] = $id ? $id : $url;
                        }
                    }
                }

                // 🔹 Update meta
                update_post_meta($service->ID, '_quizora_service_settings', $settings);
            }
        }

        function set_theme_support() {
            load_theme_textdomain( 'quizora', QUIZORA_LANG_DIR );
            add_theme_support( 'automatic-feed-links' );
            add_theme_support( 'title-tag' );
            add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption' ) );
            add_theme_support( 'post-formats', array('status', 'quote', 'gallery', 'image', 'video', 'audio', 'link', 'aside', 'chat'));
            add_theme_support( 'post-thumbnails' );
            add_post_type_support( 'page', 'excerpt' );
            add_theme_support( 'custom-logo' );
            add_theme_support( 'custom-background', array( 'default-color' => '#d1e4dd' ) );
            add_theme_support( 'custom-header' );

			add_theme_support( 'align-wide' ); // Gutenberg wide images.
            add_theme_support( 'editor-color-palette', array(
                array(
                    'name'  => esc_html__( 'Primary Color', 'quizora' ),
                    'slug'  => 'primary',
                    'color'	=> $this->theme_defaults['primary_color'],
                ),
                array(
                    'name'  => esc_html__( 'Secondary Color', 'quizora' ),
                    'slug'  => 'secondary',
                    'color' => $this->theme_defaults['secondary_color'],
                ),
                array(
                    'name'  => esc_html__( 'Tertiary Color', 'quizora' ),
                    'slug'  => 'tertiary',
                    'color' => $this->theme_defaults['tertiary_color'],
                ),
                array(
                    'name'  => esc_html__( 'Body Background Color', 'quizora' ),
                    'slug'  => 'body-bg',
                    'color' => $this->theme_defaults['body_bg_color'],
                ),
                array(
                    'name'  => esc_html__( 'Body Text Color', 'quizora' ),
                    'slug'  => 'body-text',
                    'color' => $this->theme_defaults['body_text_color'],
                ),
                array(
                    'name'  => esc_html__( 'Alternate Color', 'quizora' ),
                    'slug'  => 'alternate',
                    'color' => $this->theme_defaults['headalt_color'],
                ),
                array(
                    'name'  => esc_html__( 'Transparent Color', 'quizora' ),
                    'slug'  => 'transparent',
                    'color' => 'rgba(0,0,0,0)',
                )
            ) );

            add_theme_support( 'editor-styles' );
            add_editor_style( './assets/css/style-editor.css' );

            $GLOBALS['content_width'] = apply_filters( 'quizora_set_content_width', 1230 );
            register_nav_menus( array(
                'main-menu' => esc_html__('Main Menu', 'quizora'),
            ) );
        }

       function enqueue_js() {
            // Enqueue WooCommerce cart fragments (do not defer)
            wp_enqueue_script('wc-cart-fragments');
            // Enqueue jQuery Select2 with defer
            wp_enqueue_script('jquery-select2', get_theme_file_uri('/assets/lib/select2/select2.full.js'), array('jquery'), false, true);
            add_filter('script_loader_tag', function($tag, $handle) {
                if ('jquery-select2' === $handle) {
                    return str_replace('src=', 'defer src=', $tag);
                }
                return $tag;
            }, 10, 2);
            // Enqueue Flatpickr with defer
            wp_enqueue_script('flatpickr');
            add_filter('script_loader_tag', function($tag, $handle) {
                if ('flatpickr' === $handle) {
                    return str_replace('src=', 'defer src=', $tag);
                }
                return $tag;
            }, 10, 2);
            /**
             * Before Hook
             */
            do_action('quizora_before_enqueue_js');
            // Enqueue custom JavaScript with defer
            wp_enqueue_script('quizora-jqcustom', get_theme_file_uri('/assets/js/custom.js'), array('jquery'), false, true);
            wp_localize_script('quizora-jqcustom', 'quizoraValidation', array(
                'author'  => __('Please enter your name.', 'quizora'),
                'email'   => __('Please enter a valid email address.', 'quizora'),
                'comment' => __('Please enter your comment.', 'quizora'),
            ));
            add_filter('script_loader_tag', function($tag, $handle) {
                if ('quizora-jqcustom' === $handle) {
                    return str_replace('src=', 'defer src=', $tag);
                }
                return $tag;
            }, 10, 2);
            if (is_singular() && comments_open() && get_option('thread_comments')) {
                wp_enqueue_script('comment-reply');
            }
            if (class_exists( 'WooCommerce' ) && is_product()) {
                wp_enqueue_script('variation-swatches-js', get_theme_file_uri('/assets/js/variation-swatches.js'), array('jquery'), false, true); 
                //}
                wp_localize_script('variation-swatches-js', 'ajax_object', array(
                    'ajaxurl' => admin_url('admin-ajax.php')
                )); 
            }
            /**
             * After Hook
             */
            do_action('quizora_after_enqueue_js');
        }

        function enqueue_css() {
            /**
             * Before Hook
             */
            do_action( 'quizora_before_main_css' );
               
                wp_enqueue_style( 'quizora', get_stylesheet_uri(), false, QUIZORA_THEME_VERSION, 'all' );
                wp_enqueue_style( 'quizora-icons', get_theme_file_uri('/assets/css/icons.css'), false, QUIZORA_THEME_VERSION, 'all');
                $css = $this->generate_theme_default_css();
                if( !empty( $css ) ) {
                    wp_add_inline_style( 'quizora', ':root {'.$css.'}' );
                }
                wp_enqueue_style( 'quizora-base', get_theme_file_uri('/assets/css/base.css'), false, QUIZORA_THEME_VERSION, 'all');
                wp_enqueue_style( 'quizora-grid', get_theme_file_uri('/assets/css/grid.css'), false, QUIZORA_THEME_VERSION, 'all');
                wp_enqueue_style( 'quizora-layout', get_theme_file_uri('/assets/css/layout.css'), false, QUIZORA_THEME_VERSION, 'all');
                wp_enqueue_style( 'quizora-widget', get_theme_file_uri('/assets/css/widget.css'), false, QUIZORA_THEME_VERSION, 'all');
                if (class_exists( 'WooCommerce' ) && is_product()) { wp_enqueue_style( 'variation-swatches-css', get_theme_file_uri('/modules/woocommerce/assets/css/variation-swatches.css'), false, QUIZORA_THEME_VERSION, 'all'); }
    
                wp_enqueue_style( 'quizora-additional', get_theme_file_uri('/assets/css/additional.css'), false, QUIZORA_THEME_VERSION, 'all');
                wp_enqueue_style( 'quizora-additional-2', get_theme_file_uri('/assets/css/additional-2.css'), false, QUIZORA_THEME_VERSION, 'all');

            /**
             * After Hook
             */
            do_action( 'quizora_after_main_css' ); 
            wp_enqueue_style('flatpickr');
            wp_enqueue_style( 'jquery-select2', get_theme_file_uri('/assets/lib/select2/select2.css'), false, QUIZORA_THEME_VERSION, 'all');

            wp_enqueue_style( 'quizora-theme', get_theme_file_uri('/assets/css/theme.css'), false, QUIZORA_THEME_VERSION, 'all');
        }

        function generate_theme_default_css()
        {
            $css = '';

            $css .= apply_filters('quizora_primary_color_css_var',  '--ndxstudioPrimaryColor: ' . $this->theme_defaults['primary_color'] . ';');
            $css .= apply_filters('quizora_primary_rgb_color_css_var',  '--ndxstudioPrimaryColorRgb: ' . $this->theme_defaults['primary_color_rgb'] . ';');
            $css .= apply_filters('quizora_secondary_color_css_var',  '--ndxstudioSecondaryColor: ' . $this->theme_defaults['secondary_color'] . ';');
            $css .= apply_filters('quizora_secondary_rgb_color_css_var',  '--ndxstudioSecondaryColorRgb: ' . $this->theme_defaults['secondary_color_rgb'] . ';');
            $css .= apply_filters('quizora_tertiary_color_css_var',  '--ndxstudioTertiaryColor: ' . $this->theme_defaults['tertiary_color'] . ';');
            $css .= apply_filters('quizora_tertiary_rgb_color_css_var',  '--ndxstudioTertiaryColorRgb: ' . $this->theme_defaults['tertiary_color_rgb'] . ';');
            $css .= apply_filters('quizora_body_bg_color_css_var',  '--ndxstudioBodyBGColor: ' . $this->theme_defaults['body_bg_color'] . ';');
            $css .= apply_filters('quizora_body_bg_rgb_color_css_var',  '--ndxstudioBodyBGColorRgb: ' . $this->theme_defaults['body_bg_color_rgb'] . ';');
            $css .= apply_filters('quizora_body_text_color_css_var',  '--ndxstudioBodyTxtColor:' . $this->theme_defaults['body_text_color'] . ';');
            $css .= apply_filters('quizora_body_text_rgb_color_css_var',  '--ndxstudioBodyTxtColorRgb:' . $this->theme_defaults['body_text_color_rgb'] . ';');
            $css .= apply_filters('quizora_headalt_color_css_var',  '--ndxstudioHeadAltColor: ' . $this->theme_defaults['headalt_color'] . ';');
            $css .= apply_filters('quizora_headalt_rgb_color_css_var',  '--ndxstudioHeadAltColorRgb: ' . $this->theme_defaults['headalt_color_rgb'] . ';');
            $css .= apply_filters('quizora_link_color_css_var',  '--ndxstudioLinkColor: ' . $this->theme_defaults['link_color'] . ';');
            $css .= apply_filters('quizora_link_rgb_color_css_var',  '--ndxstudioLinkColorRgb: ' . $this->theme_defaults['link_color_rgb'] . ';');
            $css .= apply_filters('quizora_link_hover_color_css_var',  '--ndxstudioLinkHoverColor: ' . $this->theme_defaults['link_hover_color'] . ';');
            $css .= apply_filters('quizora_link_hover_rgb_color_css_var',  '--ndxstudioLinkHoverColorRgb: ' . $this->theme_defaults['link_hover_color_rgb'] . ';');
            $css .= apply_filters('quizora_border_color_css_var',  '--ndxstudioBorderColor: ' . $this->theme_defaults['border_color'] . ';');
            $css .= apply_filters('quizora_border_rgb_color_css_var',  '--ndxstudioBorderColorRgb: ' . $this->theme_defaults['border_color_rgb'] . ';');
            $css .= apply_filters('quizora_accent_text_color_css_var',  '--ndxstudioAccentTxtColor: ' . $this->theme_defaults['accent_text_color'] . ';');
            $css .= apply_filters('quizora_accent_text_rgb_color_css_var',  '--ndxstudioAccentTxtColorRgb: ' . $this->theme_defaults['accent_text_color_rgb'] . ';');


            /* Body Typography */
            if (isset($this->theme_defaults['body_typo']) && !empty($this->theme_defaults['body_typo'])) {

                $body_typo_css_var = apply_filters('quizora_body_typo_customizer_update', $this->theme_defaults['body_typo']);

                $font_family = function_exists('quizora_get_font_family_css')
                    ? quizora_get_font_family_css($body_typo_css_var)
                    : ($body_typo_css_var['font-family'] ?? 'inherit');

                $css .= '--ndxstudioFontTypo_Base: ' . $font_family . ';';
                $css .= '--ndxstudioFontWeight_Base: ' . ($body_typo_css_var['font-weight'] ?? 'inherit') . ';';
                $css .= '--ndxstudioFontSize_Base: ' . ($body_typo_css_var['fs-desktop'] ?? '16') . ($body_typo_css_var['fs-desktop-unit'] ?? 'px') . ';';
                $css .= '--ndxstudioLineHeight_Base: ' . ($body_typo_css_var['lh-desktop'] ?? '1.5') . ($body_typo_css_var['lh-desktop-unit'] ?? 'em') . ';';
            }


            /* H1 Typography */
            if (isset($this->theme_defaults['h1_typo']) && !empty($this->theme_defaults['h1_typo'])) {

                $h1_typo_css_var = apply_filters('quizora_h1_typo_customizer_update', $this->theme_defaults['h1_typo']);

                $font_family = function_exists('quizora_get_font_family_css')
                    ? quizora_get_font_family_css($h1_typo_css_var)
                    : ($h1_typo_css_var['font-family'] ?? 'inherit');

                $css .= '--ndxstudioFontTypo_Alt: ' . $font_family . ';';
                $css .= '--ndxstudioFontWeight_Alt: ' . ($h1_typo_css_var['font-weight'] ?? 'inherit') . ';';
                $css .= '--ndxstudioFontSize_Alt: ' . ($h1_typo_css_var['fs-desktop'] ?? '48') . ($h1_typo_css_var['fs-desktop-unit'] ?? 'px') . ';';
                $css .= '--ndxstudioLineHeight_Alt: ' . ($h1_typo_css_var['lh-desktop'] ?? '1.2') . ($h1_typo_css_var['lh-desktop-unit'] ?? 'em') . ';';

                $css .= '--ndxstudioFontTypo_H1: ' . $font_family . ';';
                $css .= '--ndxstudioFontWeight_H1: ' . ($h1_typo_css_var['font-weight'] ?? 'inherit') . ';';
                $css .= '--ndxstudioFontSize_H1: ' . ($h1_typo_css_var['fs-desktop'] ?? '48') . ($h1_typo_css_var['fs-desktop-unit'] ?? 'px') . ';';
                $css .= '--ndxstudioLineHeight_H1: ' . ($h1_typo_css_var['lh-desktop'] ?? '1.2') . ($h1_typo_css_var['lh-desktop-unit'] ?? 'em') . ';';
            }


            /* H2 Typography */
            if (isset($this->theme_defaults['h2_typo']) && !empty($this->theme_defaults['h2_typo'])) {

                $h2_typo_css_var = apply_filters('quizora_h2_typo_customizer_update', $this->theme_defaults['h2_typo']);

                $font_family = function_exists('quizora_get_font_family_css')
                    ? quizora_get_font_family_css($h2_typo_css_var)
                    : ($h2_typo_css_var['font-family'] ?? 'inherit');

                $css .= '--ndxstudioFontTypo_H2: ' . $font_family . ';';
                $css .= '--ndxstudioFontWeight_H2: ' . ($h2_typo_css_var['font-weight'] ?? 'inherit') . ';';
                $css .= '--ndxstudioFontSize_H2: ' . ($h2_typo_css_var['fs-desktop'] ?? '36') . ($h2_typo_css_var['fs-desktop-unit'] ?? 'px') . ';';
                $css .= '--ndxstudioLineHeight_H2: ' . ($h2_typo_css_var['lh-desktop'] ?? '1.3') . ($h2_typo_css_var['lh-desktop-unit'] ?? 'em') . ';';
            }


            /* H3 Typography */
            if (isset($this->theme_defaults['h3_typo']) && !empty($this->theme_defaults['h3_typo'])) {

                $h3_typo_css_var = apply_filters('quizora_h3_typo_customizer_update', $this->theme_defaults['h3_typo']);

                $font_family = function_exists('quizora_get_font_family_css')
                    ? quizora_get_font_family_css($h3_typo_css_var)
                    : ($h3_typo_css_var['font-family'] ?? 'inherit');

                $css .= '--ndxstudioFontTypo_H3: ' . $font_family . ';';
                $css .= '--ndxstudioFontWeight_H3: ' . ($h3_typo_css_var['font-weight'] ?? 'inherit') . ';';
                $css .= '--ndxstudioFontSize_H3: ' . ($h3_typo_css_var['fs-desktop'] ?? '30') . ($h3_typo_css_var['fs-desktop-unit'] ?? 'px') . ';';
                $css .= '--ndxstudioLineHeight_H3: ' . ($h3_typo_css_var['lh-desktop'] ?? '1.4') . ($h3_typo_css_var['lh-desktop-unit'] ?? 'em') . ';';
            }


            /* H4 Typography */
            if (isset($this->theme_defaults['h4_typo']) && !empty($this->theme_defaults['h4_typo'])) {

                $h4_typo_css_var = apply_filters('quizora_h4_typo_customizer_update', $this->theme_defaults['h4_typo']);

                $font_family = function_exists('quizora_get_font_family_css')
                    ? quizora_get_font_family_css($h4_typo_css_var)
                    : ($h4_typo_css_var['font-family'] ?? 'inherit');

                $css .= '--ndxstudioFontTypo_H4: ' . $font_family . ';';
                $css .= '--ndxstudioFontWeight_H4: ' . ($h4_typo_css_var['font-weight'] ?? 'inherit') . ';';
                $css .= '--ndxstudioFontSize_H4: ' . ($h4_typo_css_var['fs-desktop'] ?? '24') . ($h4_typo_css_var['fs-desktop-unit'] ?? 'px') . ';';
                $css .= '--ndxstudioLineHeight_H4: ' . ($h4_typo_css_var['lh-desktop'] ?? '1.5') . ($h4_typo_css_var['lh-desktop-unit'] ?? 'em') . ';';
            }


            /* H5 Typography */
            if (isset($this->theme_defaults['h5_typo']) && !empty($this->theme_defaults['h5_typo'])) {

                $h5_typo_css_var = apply_filters('quizora_h5_typo_customizer_update', $this->theme_defaults['h5_typo']);

                $font_family = function_exists('quizora_get_font_family_css')
                    ? quizora_get_font_family_css($h5_typo_css_var)
                    : ($h5_typo_css_var['font-family'] ?? 'inherit');

                $css .= '--ndxstudioFontTypo_H5: ' . $font_family . ';';
                $css .= '--ndxstudioFontWeight_H5: ' . ($h5_typo_css_var['font-weight'] ?? 'inherit') . ';';
                $css .= '--ndxstudioFontSize_H5: ' . ($h5_typo_css_var['fs-desktop'] ?? '20') . ($h5_typo_css_var['fs-desktop-unit'] ?? 'px') . ';';
                $css .= '--ndxstudioLineHeight_H5: ' . ($h5_typo_css_var['lh-desktop'] ?? '1.6') . ($h5_typo_css_var['lh-desktop-unit'] ?? 'em') . ';';
            }


            /* H6 Typography */
            if (isset($this->theme_defaults['h6_typo']) && !empty($this->theme_defaults['h6_typo'])) {

                $h6_typo_css_var = apply_filters('quizora_h6_typo_customizer_update', $this->theme_defaults['h6_typo']);

                $font_family = function_exists('quizora_get_font_family_css')
                    ? quizora_get_font_family_css($h6_typo_css_var)
                    : ($h6_typo_css_var['font-family'] ?? 'inherit');

                $css .= '--ndxstudioFontTypo_H6: ' . $font_family . ';';
                $css .= '--ndxstudioFontWeight_H6: ' . ($h6_typo_css_var['font-weight'] ?? 'inherit') . ';';
                $css .= '--ndxstudioFontSize_H6: ' . ($h6_typo_css_var['fs-desktop'] ?? '16') . ($h6_typo_css_var['fs-desktop-unit'] ?? 'px') . ';';
                $css .= '--ndxstudioLineHeight_H6: ' . ($h6_typo_css_var['lh-desktop'] ?? '1.7') . ($h6_typo_css_var['lh-desktop-unit'] ?? 'em') . ';';
            }


            /* Extra Typography */
            if (isset($this->theme_defaults['extra_typo']) && !empty($this->theme_defaults['extra_typo'])) {

                $extra_typo_css_var = $this->theme_defaults['extra_typo'];

                $font_family = function_exists('quizora_get_font_family_css')
                    ? quizora_get_font_family_css($extra_typo_css_var)
                    : ($extra_typo_css_var['font-family'] ?? 'inherit');

                $css .= apply_filters('quizora_typo_font_family_css_var', '--ndxstudioFontTypo_Ext: ' . $font_family . ';');
                $css .= apply_filters('quizora_typo_font_weight_css_var', '--ndxstudioFontWeight_Ext: ' . ($extra_typo_css_var['font-weight'] ?? 'inherit') . ';');
                $css .= apply_filters('quizora_typo_fs_desktop_css_var', '--ndxstudioFontSize_Ext: ' . ($extra_typo_css_var['fs-desktop'] ?? '16') . ($extra_typo_css_var['fs-desktop-unit'] ?? 'px') . ';');
                $css .= apply_filters('quizora_typo_lh_desktop_css_var', '--ndxstudioLineHeight_Ext: ' . ($extra_typo_css_var['lh-desktop'] ?? '1.5') . ($extra_typo_css_var['lh-desktop-unit'] ?? 'em') . ';');
            }

            return $css;
        }

        function add_inline_style() {

            wp_register_style( 'quizora-admin', '', array(), QUIZORA_THEME_VERSION, 'all' );
            wp_enqueue_style( 'quizora-admin' );

            $css = apply_filters( 'quizora_add_inline_style', $css = '' );

            if( !empty( $css ) ) {
                wp_add_inline_style( 'quizora-admin', $css );
            }

            /**
             * Responsive CSS
             */

                # Tablet Landscape
                    $tablet_landscape = apply_filters( 'quizora_add_tablet_landscape_inline_style', $tablet_landscape = '' );
                    if( !empty( $tablet_landscape ) ) {
                        $tablet_landscape = '@media only screen and (min-width:1025px) and (max-width:1280px) {'."\n".$tablet_landscape."\n".'}';
                        wp_add_inline_style( 'quizora-admin', $tablet_landscape );
                    }

                # Tablet Portrait
                    $tablet_portrait = apply_filters( 'quizora_add_tablet_portrait_inline_style', $tablet_portrait = '' );
                    if( !empty( $tablet_portrait ) ) {
                        $tablet_portrait = '@media only screen and (min-width:768px) and (max-width:1024px) {'."\n".$tablet_portrait."\n".'}';
                        wp_add_inline_style( 'quizora-admin', $tablet_portrait );
                    }

                # Mobile
                    $mobile_res = apply_filters( 'quizora_add_mobile_res_inline_style', $mobile_res = '' );
                    if( !empty( $mobile_res ) ) {
                        $mobile_res = '@media (max-width: 767px) {'."\n".$mobile_res."\n".'}';
                        wp_add_inline_style( 'quizora-admin', $mobile_res );
                    }

        }

        function add_google_fonts() {
            $subset = apply_filters( 'quizora_google_font_supsets', 'latin-ext' );
            $fonts  = apply_filters( 'quizora_google_fonts_list', array(
            'Outfit:100,200,300,400,500,600,700,800,900',
            'Syne:400,500,600,700,800',
            'Marcellus:400',
            'Poppins:100,200,300,400,500,600,700,800,900'
            ) );

            foreach( $fonts as $font ) {
				$url = '//fonts.googleapis.com/css?family=' . str_replace( ' ', '+', $font );
                $url .= !empty( $subset ) ? '&subset=' . $subset : '';

				$key = md5( $font . $subset );

				// check that the URL is valid. we're going to use transients to make this faster.
				$url_is_valid = get_transient( $key );

				// transient does not exist
				if ( false === $url_is_valid ) {
					$response = wp_remote_get( 'https:' . $url );
					if ( ! is_array( $response ) ) {
						// the url was not properly formatted,
						// cache for 12 hours and continue to the next field
						set_transient( $key, null, 12 * HOUR_IN_SECONDS );
						continue;
					}

					// check the response headers.
					if ( isset( $response['response'] ) && isset( $response['response']['code'] ) ) {
						if ( 200 == $response['response']['code'] ) {
							// URL was ok
							// set transient to true and cache for a week
							set_transient( $key, true, 7 * 24 * HOUR_IN_SECONDS );
							$url_is_valid = true;
						}
					}
				}

				// If the font-link is valid, enqueue it.
				if ( $url_is_valid ) {
					wp_enqueue_style( $key, $url, null, null );
				}
			}
        }

        function include_module_helpers() {

            /**
             * Before Hook
             */
            do_action( 'quizora_before_load_module_helpers' );

            foreach( glob( QUIZORA_ROOT_DIR. '/modules/*/helper.php'  ) as $helper ) {
                include_once $helper;
            }

            /**
             * After Hook
             */
            do_action( 'quizora_after_load_module_helpers' );
        }

    }

    Quizora_Loader::instance();
} 