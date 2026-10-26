<?php

if( !function_exists('quizora_pro_get_template_plugin_part') ) {
    function quizora_pro_get_template_plugin_part( $file_path, $module, $template, $slug ) {

        $html             = '';
        $template_path    = QUIZORA_PRO_DIR_PATH . 'modules/' . esc_attr($module);
        $temp_path        = $template_path . '/' . esc_attr($template);
        $plugin_file_path = '';

        if ( ! empty( $temp_path ) ) {
            if ( ! empty( $slug ) ) {
                $plugin_file_path = "{$temp_path}-{$slug}.php";
                if ( ! file_exists( $plugin_file_path ) ) {
                    $plugin_file_path = $temp_path . '.php';
                }
            } else {
                $plugin_file_path = $temp_path . '.php';
            }
        }

        if ( $plugin_file_path && file_exists( $plugin_file_path ) ) {
            return $plugin_file_path;
        }

        return $file_path;

    }
    add_filter( 'quizora_get_template_plugin_part', 'quizora_pro_get_template_plugin_part', 20, 4 );
}

if( !function_exists('quizora_pro_before_after_widget') ) {
    function quizora_pro_before_after_widget ( $content ) {
        $allowed_html = array(
            'aside' => array(
                'id'    => array(),
                'class' => array()
            ),
            'div' => array(
                'id'    => array(),
                'class' => array(),
            )
        );

        $data = wp_kses( $content, $allowed_html );

        return $data;
    }
}

if( !function_exists('quizora_pro_widget_title') ) {
    function quizora_pro_widget_title( $content ) {

        $allowed_html = array(
            'div' => array(
                'id'    => array(),
                'class' => array()
            ),
            'h2' => array(
                'class' => array()
            ),
            'h3' => array(
                'class' => array()
            ),
            'h4' => array(
                'class' => array()
            ),
            'h5' => array(
                'class' => array()
            ),
            'h6' => array(
                'class' => array()
            ),
            'span' => array(
                'id'    => array(),
                'class' => array()
            ),
            'p' => array(
                'id'    => array(),
                'class' => array()
            ),
        );

        $data = wp_kses( $content, $allowed_html );

        return $data;
    }
}

/** Function for Enabling Header and Footer Options in Elementor -> Settings */
if( !function_exists('quizora_custom_post_type_elementor_support') ) {
    function quizora_custom_post_type_elementor_support() {
      
        $custom_post_types = array('ndxstudio_headers', 'ndxstudio_footers');
     
        $elementor_supported_post_types = get_option('elementor_cpt_support', array('page', 'post'));
        
        $supported_post_types = array_merge($elementor_supported_post_types, $custom_post_types);
        $supported_post_types = array_unique($supported_post_types);
        
        update_option('elementor_cpt_support', $supported_post_types);
    }
}
add_action('init', 'quizora_custom_post_type_elementor_support');

# Filter HTML Output
if(!function_exists('quizora_html_output')) {
	function quizora_html_output( $html ) {
		return apply_filters( 'quizora_html_output', $html );
	}
}


/**
 * Returns string for time duration.
 */
if ( ! function_exists( 'quizora_pro_duration_to_string' ) ) {
	
    function quizora_pro_duration_to_string( $duration ) {
        
        if ( !is_numeric( $duration ) || $duration < 0 ) {
            return ''; 
        }

        $hours   = (int)( $duration / 3600 );
        $minutes = (int)( ( $duration % 3600 ) / 60 );
        $result  = '';

        if ( $hours > 0 ) {
            $result = ( $hours == 1 ) ? sprintf( esc_html__( '%d hr', 'quizora-pro' ), $hours ) : sprintf( esc_html__( '%d hrs', 'quizora-pro' ), $hours );
            if ( $minutes > 0 ) {
                $result .= ' ';
            }
        }

        if ( $minutes > 0 ) {
            $result .= sprintf( esc_html__( '%d mins', 'quizora-pro' ), $minutes );
        }

        return $result;
    }
}

if ( ! function_exists( 'quizora_get_registration_template_url' ) ) {
	function quizora_get_registration_template_url() {
		$args = array(
			'post_type'      => 'page',
			'posts_per_page' => 1,
			'meta_key'       => '_wp_page_template',
			'meta_value'     => 'tpl-registration.php',
			'post_status'    => 'publish',
		);
		$pages = get_posts($args);
		if (!empty($pages)) {
			return get_permalink($pages[0]->ID);
		}
		return false;
	}
}
if (! function_exists('ndxstudio_get_theme_color')) {

    function ndxstudio_get_theme_color($key, $post_id = null)
    {
        if (empty($key)) return '';
        $is_rgb   = str_ends_with($key, '_rgb');
        $base_key = $is_rgb ? str_replace('_rgb', '', $key) : $key;
        $post_id = $post_id ?: get_the_ID();
        $color   = '';
        if ($post_id) {
            $page_settings = get_post_meta($post_id, '_quizora_pagecolor_settings', true);
            if (! empty($page_settings['layout']) && $page_settings['layout'] === 'individual-option') {
                $page_key = 'page_' . $base_key;
                $color = $page_settings[$page_key] ?? '';
            }
        }
        if (empty($color) && function_exists('ndxstudio_theme_defaults')) {
            $defaults = ndxstudio_theme_defaults();
            $color = $defaults[$base_key] ?? '';
        }
        return ($is_rgb && function_exists('quizora_hex2rgba')) ? quizora_hex2rgba($color) : $color;
    }

    add_filter('ndxstudio_get_theme_color', fn($color, $key) => ndxstudio_get_theme_color($key), 10, 2);

    add_action('wp_head', function () {
        $post_id = get_the_ID();
        $page_settings = get_post_meta($post_id, '_quizora_pagecolor_settings', true);
        if (empty($page_settings['layout']) || $page_settings['layout'] !== 'individual-option') return;
        $base_keys = [
            'primary_color'      => 'PrimaryColor',
            'secondary_color'    => 'SecondaryColor',
            'tertiary_color'     => 'TertiaryColor',
            'background_color'   => 'BodyBGColor',
            'body_text_color'    => 'BodyTxtColor',
            'headalt_color'      => 'HeadAltColor',
            'link_color'         => 'LinkColor',
            'link_hover_color'   => 'LinkHoverColor',
            'border_color'       => 'BorderColor',
            'accent_text_color'  => 'AccentTxtColor',
        ];

        $css = ':root {';
        foreach ($base_keys as $key => $var_name) {
            $hex = ndxstudio_get_theme_color($key, $post_id);
            if ($hex) {
                $css .= "--ndxstudio{$var_name}: {$hex}; ";
                if (function_exists('quizora_hex2rgba')) {
                    $css .= "--ndxstudio{$var_name}Rgb: " . quizora_hex2rgba($hex) . "; ";
                }
            }
        }
        $css .= '}';

        echo "<style>{$css}</style>";
    });
}
