<?php
add_action( 'quizora_after_main_css', 'footer_style' );
function footer_style() {
    wp_enqueue_style( 'quizora-footer', get_theme_file_uri('/modules/footer/assets/css/footer.css'), false, QUIZORA_THEME_VERSION, 'all');
}

add_action( 'quizora_footer', 'footer_content' );
function footer_content() {
    quizora_template_part( 'content', 'content', 'footer' );
}