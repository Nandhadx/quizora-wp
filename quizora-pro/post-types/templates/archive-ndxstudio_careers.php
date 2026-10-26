<?php
/**
 * Archive template for ndxstudio_careers post type
 */
get_header();
echo '<section id="primary" class="' . esc_attr(quizora_get_primary_classes()) . '">';
// Get global settings
// $global_settings = get_option('_quizora_career_settings', []);
$column_class = 'ndxstudio-columns-2'; 
$paged = (get_query_var('paged')) ? get_query_var('paged') : 1;
?>
<div class="ndxstudio-careers-archive-wrapper <?php echo esc_attr($column_class); ?>">
    <?php if (have_posts()) : ?>
        <?php while (have_posts()) : the_post(); ?>
       <?php
            $career_settings = get_post_meta(get_the_ID(), '_quizora_career_settings', true);
            $career_mode_options = [
                'full_time'  => 'Full-time',
                'part_time'  => 'Part-time',
                'internship' => 'Internship',
            ];
            $career_type_options = [
                'on_site' => 'On-site',
                'remote'  => 'Remote',
                'hybrid'  => 'Hybrid',
            ];
            $career_mode = $career_mode_options[$career_settings['career_mode'] ?? 'full_time'] ?? '';
            $career_type = $career_type_options[$career_settings['career_type'] ?? 'on_site'] ?? '';
            $career_location = $career_settings['career_location'] ?? '';
            ?>
            <div class="ndxstudio-column">
                <div class="ndxstudio-career-item ndxstudio-career-type-1 ndxstudio__animated">
                    <div class="ndxstudio-career-content-group">
                        <div class="ndxstudio-career-title">
                            <h5>
                                <a href="<?php echo esc_url(get_permalink()); ?>">
                                    <?php the_title(); ?>
                                </a>
                            </h5>
                        </div>
                        <div class="ndxstudio-career-content-wrapper">
                            <?php if ($career_type): ?>
                                <span class="ndxstudio-career-type"><?php echo esc_html($career_type); ?></span>
                            <?php endif; ?>
                            <?php if ($career_location): ?>
                                <span class="ndxstudio-career-location"><?php echo esc_html($career_location); ?></span>
                            <?php endif; ?>
                            <?php if ($career_mode): ?>
                                <span class="ndxstudio-career-mode"><?php echo esc_html($career_mode); ?></span>
                            <?php endif; ?>
                        </div>
                    </div>
                    <div class="ndxstudio-career-button-wrapper">
                        <div class="ndxstudio-career-button">
                            <a href="<?php echo esc_url(get_permalink()); ?>">
                                <?php esc_html_e('Read More', 'quizora-pro'); ?>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        <?php endwhile; ?>
    <?php else : ?>
        <p><?php esc_html_e('No careers found.', 'quizora-pro'); ?></p>
    <?php endif; ?>
</div>

<!-- Pagination -->
<div class="pagination booking-pagination">
    <?php
    $pagination_args = array(
        'prev_text' => '<i class="icon-double-arrow-left"></i> ',
        'next_text' => ' <i class="icon-double-arrow-right"></i>',
        'mid_size' => 2,
        'type' => 'list',
        'current' => max(1, get_query_var('paged')),
    );
    
    echo paginate_links($pagination_args);
    ?>
</div><!-- .ndxstudio-careers-archive-wrapper -->
<?php
    get_footer();
?>