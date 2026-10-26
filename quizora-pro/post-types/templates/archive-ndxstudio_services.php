<?php
/**
 * Archive template for ndxstudio_services post type
 */

get_header();

echo '<section id="primary" class="' . esc_attr(quizora_get_primary_classes()) . '">';
// Get global settings
$global_settings = get_option('_quizora_service_settings', []);
$currency_symbol = esc_html($global_settings['currency_symbol'] ?? '');
$column_count = isset($global_settings['layout']) ? absint($global_settings['layout']) : 3;
$service_default_one = isset($global_settings['service_default_one']) ? absint($global_settings['service_default_one']) : 2;
$column_class = 'ndxstudio-columns-' . max(1, min(5, $column_count));
$archive_page_excerpt_length         = ndxstudio_option('archives','archive-page-excerpt-length');
$paged = (get_query_var('paged')) ? get_query_var('paged') : 1;
?>

<div class="ndxstudio-service-archive-wrapper <?php echo esc_attr($column_class); ?>">
    
    <?php if (have_posts()) : ?>
        <?php $count = 0; ?>
        <?php while (have_posts()) : the_post(); ?>
            <?php
            $count++; 
            $service_id = get_the_ID();
            $meta = get_post_meta($service_id, '_quizora_service_settings', true);
            $meta = is_array($meta) ? $meta : [];
            $price = $meta['service_price'] ?? '';
            $offerprice = $meta['service_offer_price'] ?? '';
            $duration = $meta['service_price_duration'] ?? '';
            $icon       = $meta['service_icon'] ?? '';
            $archive_page_excerpt_length = ! empty( $archive_page_excerpt_length ) ? (int) $archive_page_excerpt_length : 20;
            $excerpt = wp_trim_words( get_the_excerpt(), $archive_page_excerpt_length );
            if($count == $service_default_one){
                $active_class = 'ndxstudio-service-active-hover' ;
            }else{
                $active_class = '';
            }
            ?>
            <div class="ndxstudio-service-item <?php echo esc_attr( $active_class ); ?>">
                <div class="ndxstudio-service-media-group">
                    <div class="ndxstudio-service-image">
                        <?php
                        if (has_post_thumbnail()) {
                            the_post_thumbnail('full');
                        } else {
                            $title = get_the_title();
                            $placeholder_url = 'https://dummyimage.com/1200x800/cccccc/999999.jpg?text=' . esc_attr($title);
                            echo '<img src="' . esc_url($placeholder_url) . '" alt="' . esc_attr($title) . '" />';
                        }
                        ?>
                    </div>
                </div>
                <div class="ndxstudio-service-content-group">
                    <div class="ndxstudio-service-icon">
                        <?php
                        if (!empty($icon)) {
                            if (strpos($icon, '.svg') !== false) {
                                $svg_path = ABSPATH . str_replace(site_url('/'), '', $icon);
                                if (file_exists($svg_path)) {
                                    $svg_content = file_get_contents($svg_path);
                                    if ($svg_content !== false) {
                                        echo '<div class="ndxstudio-service-type-icon svg-icon">' . $svg_content . '</div>';
                                    }
                                }
                            } else {
                                echo '<div class="ndxstudio-service-type-icon">
                                        <img src="' . esc_url($icon) . '" alt="Service Icon" title="Service Icon">
                                    </div>';
                            }
                        }
                        ?>
                    </div>
                    <div class="ndxstudio-service-title">
                        <h5><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h5>
                    </div>
                     <div class="ndxstudio-service-description">
                        <?php echo esc_html( $excerpt ); ?>
                    </div>
                    <div class="ndxstudio-service-button">
                        <a href="<?php the_permalink(); ?>">
                            <?php esc_html_e('Explore the service', 'quizora-pro'); ?><span class="ndxstudio-service-button-icon"></span>
                        </a>
                    </div>
                </div>
            </div>
        <?php endwhile; ?>
        <!-- Pagination -->
        <div class="pagination booking-pagination">
            <?php
            $pagination_args = array(
                'prev_text' => '<i class="fa fa-angle-left"></i>',
                'next_text' => '<i class="fa fa-angle-right"></i>',
                'mid_size' => 2,
                'type' => 'list',
                'current' => max(1, get_query_var('paged')),
            );
            
            echo paginate_links($pagination_args);
            ?>
        </div>

    <?php else : ?>

        <p><?php esc_html_e('No services found.', 'quizora-pro'); ?></p>

    <?php endif; ?>

</div>

<?php
echo '</section><!-- Primary End -->';

    get_footer();
?>