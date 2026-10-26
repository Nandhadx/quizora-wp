<?php

if( !function_exists('quizora_single_post_params_default') ) {
    function quizora_single_post_params_default() {
        $params = array(
            'enable_title'   		 => 0,
            'enable_image_lightbox'  => 0,
            'enable_disqus_comments' => 0,
            'post_disqus_shortname'  => '',
            'post_dynamic_elements'  => array( 'content', 'navigation', 'comment_box'),
            'post_commentlist_style' => 'rounded',
            'select_post_navigation' => 'type1',
        );

        return $params;
    }
}

if( !function_exists('quizora_single_post_misc_default') ) {
    function quizora_single_post_misc_default() {
        $params = array(
            'enable_related_article'=> 0,
            'rposts_title'   		=> esc_html__('Related Posts', 'quizora'),
            'rposts_column'         => 'one-third-column',
            'rposts_count'          => 3,
            'rposts_excerpt'        => 0,
            'rposts_excerpt_length' => 25,
            'rposts_carousel'       => 0,
            'rposts_carousel_nav'   => ''
        );

        return $params;
    }
}

if( !function_exists('quizora_single_post_params') ) {
    function quizora_single_post_params() {
        $params = quizora_single_post_params_default();
        return apply_filters( 'quizora_single_post_params', $params );
    }
}

add_action( 'quizora_after_main_css', 'post_style' );
function post_style() {
    if( is_singular('post') || is_attachment() ) {
        wp_enqueue_style( 'quizora-post', get_theme_file_uri('/modules/post/assets/css/post.css'), false, QUIZORA_THEME_VERSION, 'all');

        $post_style = quizora_get_single_post_style( get_the_ID() );
        if ( file_exists( get_theme_file_path('/modules/post/templates/'.$post_style.'/assets/css/post-'.$post_style.'.css') ) ) {
            wp_enqueue_style( 'quizora-post-'.$post_style, get_theme_file_uri('/modules/post/templates/'.$post_style.'/assets/css/post-'.$post_style.'.css'), false, QUIZORA_THEME_VERSION, 'all');
        }
    }
}

if( !function_exists('quizora_get_single_post_style') ) {
	function quizora_get_single_post_style( $post_id ) {
		return apply_filters( 'quizora_single_post_style', 'modern', $post_id );
	}
}

if( !function_exists('quizora_breadcrumb_template_part') ) {
    function quizora_breadcrumb_template_part($args, $post_id) {
        $post_style = quizora_get_single_post_style( get_the_ID() );
        if(is_single($post_id) && $post_style == 'simple') {
           return;
        } else{
            echo quizora_html_output($args);
        }
    }
    add_filter( 'quizora_breadcrumb_get_template_part', 'quizora_breadcrumb_template_part', 10, 2 );
}

if( ! function_exists( 'quizora_breadcrumb_header_wrapper_classes' )  ) {
	function quizora_breadcrumb_header_wrapper_classes($classes) {
        $post_id = get_the_ID();
        $post_style = quizora_get_single_post_style( $post_id );
        if(is_single($post_id) && $post_style == 'simple') {
            array_push($classes, 'ndxstudio-no-breadcrumb');
        }

        $settings = get_post_meta( $post_id, '_quizora_slider_settings', true );
		if ( ! empty( $settings ) && ! empty( $settings['show'] ) ) {
			$position = isset( $settings['position'] ) ? $settings['position'] : 'header-top-relative';
            
			switch ( $position ) {
				case 'header-top-absolute':
                    array_push($classes, 'slider-absolute');
					break;
				case 'header-top-relative':
                    array_push($classes, 'slider-relative');
					break;
			}
		}
        return $classes;
	}
	add_filter( 'quizora_header_wrapper_classes', 'quizora_breadcrumb_header_wrapper_classes', 10, 1 );
}

add_action( 'quizora_after_main_css', 'quizora_single_post_enqueue_css' );
if( !function_exists( 'quizora_single_post_enqueue_css' ) ) {
    function quizora_single_post_enqueue_css() {

        wp_enqueue_style( 'quizora-magnific-popup', get_theme_file_uri('/modules/post/assets/css/magnific-popup.css'), false, QUIZORA_THEME_VERSION, 'all');
    }
}

add_action( 'quizora_before_enqueue_js', 'quizora_single_post_enqueue_js' );
if( !function_exists( 'quizora_single_post_enqueue_js' ) ) {
    function quizora_single_post_enqueue_js() {

        wp_enqueue_script('jquery-magnific-popup', get_theme_file_uri('/modules/post/assets/js/jquery.magnific-popup.js'), array(), false, true);
    }
}

add_filter('post_class', 'quizora_single_set_post_class', 10, 3);
if( !function_exists('quizora_single_set_post_class') ) {
    function quizora_single_set_post_class( $classes, $class, $post_id ) {

        if( is_singular('post') || is_attachment() ) {
        	$classes[] = 'blog-single-entry';
        	$classes[] = 'post-'.quizora_get_single_post_style( $post_id );
        }

        return $classes;
    }
}

add_filter( 'comment_form_default_fields', 'quizora_custom_placeholder_comment_section', 10 );
function quizora_custom_placeholder_comment_section( $fields ) {

    $req = get_option( 'require_name_email' );
    $required_attribute = 'required="required"';
    $required_indicator = '<span class="required" aria-hidden="true">*</span>';

    $fields['author'] = sprintf(
        '<p class="comment-form-author">%s %s</p>',
        sprintf(
            esc_html__( 'Name *', 'quizora' ),
            ( $req ? $required_indicator : '' )
        ),
        sprintf(
            '<input id="author" name="author" type="text" value="%s" size="30" maxlength="245" %s placeholder="Your Name" />',
            esc_attr( isset($commenter['comment_author']) && !empty($commenter['comment_author']) ? $commenter['comment_author'] : '' ),
            ( $req ? $required_attribute : '' )
        ),
        
    );
    $fields['email'] = sprintf(
        '<p class="comment-form-email">%s %s</p>',
        sprintf(
            esc_html__( 'Email ID *', 'quizora' ),
            ( $req ? $required_indicator : '' )
        ),
        sprintf(
            '<input id="email" name="email" type="email" value="%s" size="30" maxlength="100" aria-describedby="email-notes"%s placeholder="Your Email" />',
            esc_attr( isset($commenter['comment_author_email']) && !empty($commenter['comment_author_email']) ? $commenter['comment_author_email'] : '' ),
            ( $req ? $required_attribute : '' )
        ),
        
    );

    $fields['author'] = '<div class="comment-author-wrapper">' . $fields['author'] . $fields['email'] . '</div>';
    $fields['email']  = ''; 

    $fields['url'] = sprintf(
        '<p class="comment-form-url">%s %s</p>',
        sprintf(
            esc_html__( 'Website', 'quizora' )
        ),
        sprintf(
            '<input id="url" name="url" type="text" value="%s" size="30" maxlength="200" placeholder="Your Website "/>',
            esc_attr( isset($commenter['comment_author_url']) && !empty($commenter['comment_author_url']) ? $commenter['comment_author_url'] : '' )
        ),
        
    );

    return $fields;

}

add_filter('comment_form_submit_button', 'custom_comment_submit_button', 10, 2);
function custom_comment_submit_button($submit_button, $args) {
    $Arrowbtn = '<span class="ndxstudio-button-icon"><span class="ndxstudio-button-icon-inner"><i class="comment_submit_arrow"></i></span></span>';
    return  $Arrowbtn .$submit_button;
}

add_filter( 'comment_form_defaults', 'quizora_custom_placeholder_textarea_section', 10 );
function quizora_custom_placeholder_textarea_section( $fields ) {

    $req = get_option( 'require_name_email' );
    $required_attribute = 'required="required"';
    $required_indicator = '<span class="required" aria-hidden="true">*</span>';

    $replace_comment = esc_html__('Enter your comment', 'quizora');

    $fields['comment_field'] = sprintf(
        '<p class="comment-form-comment">%s %s</p>',
         sprintf(
            esc_html__( 'Comment *', 'quizora' ),
            $required_indicator
        ),
        '<textarea id="comment" name="comment" cols="45" rows="8" maxlength="65525" ' . $required_attribute . ' placeholder="Your Comments"></textarea>',
       
    );

    return $fields;
}


add_filter( 'comment_form_fields', 'quizora_reorder_comment_fields' );
function quizora_reorder_comment_fields( $fields ) {
    $comment_field = isset($fields['comment']) ? $fields['comment'] : '';
    unset($fields['comment']);
    $new_order = array();
    if ( isset($fields['author']) )  $new_order['author']  = $fields['author'];  
    if ( isset($fields['email']) )   $new_order['email']   = $fields['email'];
    if ( isset($fields['url']) )     $new_order['url']     = $fields['url'];
    if ( !empty($comment_field) )    $new_order['comment'] = $comment_field;
    if ( isset($fields['cookies']) ) $new_order['cookies'] = $fields['cookies'];
    return $new_order;
}