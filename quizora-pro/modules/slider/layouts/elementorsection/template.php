<?php
	if( empty( $code ) ) {
	    return;
	}
    $post_id = get_the_ID();
	$breadcrumb_settings = get_post_meta($post_id, '_quizora_breadcrumb_settings', true);
	$breadcrumb_layout = isset($breadcrumb_settings['layout']) ? $breadcrumb_settings['layout'] : 'global-option';

	if ($breadcrumb_layout === 'disable') {
    ?>
        <div id="slider">
            <div id="ndxstudio-elementor-section" class="ndxstudio-main-slider"><?php

                $content_id = $code;

                if( !empty( $content_id ) ){
                    if( class_exists( '\Elementor\Plugin' ) ) {
                        $elementor_instance = Elementor\Plugin::instance();

                        if( class_exists( '\Elementor\Core\Files\CSS\Post' ) ) {
                            $css_file = new \Elementor\Core\Files\CSS\Post( $content_id );
                            $css_file->enqueue();
                        }

                        if( !empty( $elementor_instance ) ) {
                            echo quizora_html_output($elementor_instance->frontend->get_builder_content_for_display( $content_id ));
                        }

                    } else {
                        $content = get_the_content( '', false, $content_id );
                        echo do_shortcode( $content );
                    }
                }

            ?></div>
        </div>
    <?php } ?>