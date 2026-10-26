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
            <div id="ndxstudio-layer-slider" class="ndxstudio-main-slider"><?php
                echo do_shortcode('[layerslider id="'.esc_attr( $code ).'"/]');
            ?></div>
        </div>
    <?php } ?>