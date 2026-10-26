<?php

    add_action( 'quizora_after_main_css', 'search_style' );
    function search_style() {
        wp_enqueue_style( 'quizora-quick-search', get_theme_file_uri('/modules/search/assets/css/search.css'), false, QUIZORA_THEME_VERSION, 'all');
    }

    add_action('wp_ajax_quizora_search_data_fetch' , 'quizora_search_data_fetch');
	add_action('wp_ajax_nopriv_quizora_search_data_fetch','quizora_search_data_fetch');
	function quizora_search_data_fetch(){
        $nonce = $_POST['security'];
        if ( ! wp_verify_nonce( $nonce, 'search_data_fetch_nonce' ) ) {
            die( 'Security check failed' );
        }
        $search_val = quizora_sanitization($_POST['search_val']);

        $the_query = new WP_Query( array( 'posts_per_page' => 5, 's' => $search_val, 'post_type' => array('post', 'product','ndxstudio_services', 'ndxstudio_careers','page') ) );
        if( $the_query->have_posts() ) :
            while( $the_query->have_posts() ): $the_query->the_post(); ?>
                <li class="quick_search_data_item">
                    <a href="<?php echo esc_url( get_permalink() ); ?>">
                        <?php the_post_thumbnail( 'thumbnail', array( 'class' => ' ' ) ); ?>
                        <?php the_title();?>
                    </a>
                </li>
            <?php endwhile;
            wp_reset_postdata();
        else:
            echo'<p>'. esc_html__( 'No Results Found', 'quizora') .'</p>';
        endif;

        die();
}
?>