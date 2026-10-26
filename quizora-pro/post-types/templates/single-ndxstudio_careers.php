<?php
    get_header();

    echo '<section id="primary" class="' . esc_attr(quizora_get_primary_classes()) . '">';

    do_action('quizora_before_single_page_content_wrap');

    if (have_posts()) :
        while (have_posts()) : the_post();

            echo '<div id="post-' . get_the_ID() . '" class="' . esc_attr(implode(' ', get_post_class())) . '">';

            do_action('quizora_before_single_page_content');

            echo '<div class="ndxstudio_careers_single-wrapper">';

                $career_settings = get_post_meta(get_the_ID(), '_quizora_career_settings', true);
                $career_mode_options = array(
					'full_time'  => 'Full-time',
					'part_time'  => 'Part-time',
					'internship' => 'Internship',
				);

				$career_type_options = array(
					'on_site' => 'On-site',
					'remote'  => 'Remote',
					'hybrid'  => 'Hybrid',
				);
                $career_settings['career_mode'] = isset($career_settings['career_mode']) ? $career_mode_options[$career_settings['career_mode']] : '';
                $career_settings['career_type'] = isset($career_settings['career_type']) ? $career_type_options[$career_settings['career_type']] : '';
                
                // @Main Content

                echo '<div class="primary-wrap">';
                    
                    echo '<div class="featured_image_wrap">';

                        if (has_post_thumbnail()) {
                            echo '<div class="careers-featured-image">';
                            the_post_thumbnail('full');
                            echo '</div>';
                        }
                    echo '</div>';

                    the_content();


                echo '</div>';

            echo '</div>';

            do_action('quizora_after_single_page_content');

            echo '</div><!-- #post-' . get_the_ID() . ' -->';

        endwhile;
    endif;

    do_action('quizora_after_single_page_content_wrap');

    echo '</section><!-- Primary End -->';

    echo '<section id="secondary" class="' . esc_attr(quizora_get_secondary_classes()) . '"><div class="ndxstudio-sidebar-wrapper">';
        do_action( 'quizora_before_single_sidebar_wrap' );

        get_sidebar();

        do_action( 'quizora_after_single_sidebar_wrap' );
    echo '</div></section><!-- Secondary End -->';

    get_footer();

?>