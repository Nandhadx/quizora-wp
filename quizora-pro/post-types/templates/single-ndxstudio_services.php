<?php
get_header();

echo '<section id="primary" class="' . esc_attr(quizora_get_primary_classes()) . '">';

do_action('quizora_before_single_page_content_wrap');

if (have_posts()) :
    while (have_posts()) : the_post();

        echo '<div id="post-' . get_the_ID() . '" class="' . esc_attr(implode(' ', get_post_class())) . '">';
        do_action('quizora_before_single_page_content');

        echo '<div class="ndxstudio_services_single-wrapper">';

        $service_settings = get_post_meta(get_the_ID(), '_quizora_service_settings', true);

        // Featured image
        echo '<div class="featured_image_wrap">';
        if (has_post_thumbnail()) {
            echo '<div class="services-featured-image">';
            the_post_thumbnail('large');
            echo '</div>';
        }
        echo '</div>';

        echo '<div class="ndxstudio-service-meta-wrap">';

        if (!empty($service_settings['service_icon'])) {
            $icon_url = esc_url($service_settings['service_icon']);
            $ext = strtolower(pathinfo($icon_url, PATHINFO_EXTENSION));

            echo '<div class="service-icon-wrap">';
            if ($ext === 'svg') {
                $attachment_id = attachment_url_to_postid($icon_url);
                $svg_path = $attachment_id ? get_attached_file($attachment_id) : '';

                if ($svg_path && file_exists($svg_path)) {
                    $svg = file_get_contents($svg_path);
                    echo $svg; // Inline SVG
                } else {
                    echo '<img src="' . $icon_url . '" alt="Service Icon" />';
                }
            } else {
                echo '<img src="' . $icon_url . '" alt="Service Icon" />';
            }
            echo '</div>';
        }

        $price         = $service_settings['service_price'] ?? '';
        $offer_price   = $service_settings['service_offer_price'] ?? '';
        $duration      = $service_settings['service_price_duration'] ?? '';
        $global        = get_option('_quizora_service_settings', []);
        $currency      = esc_html($global['currency_symbol'] ?? '');

        $duration_label = match ($duration) {
            'day'   => esc_html__(' / day', 'quizora-pro'),
            'month' => esc_html__(' / month', 'quizora-pro'),
            'year'  => esc_html__(' / year', 'quizora-pro'),
            default => ''
        };

        if (!empty($price)) {
            echo '<div class="ndxstudio-service-type-price-group">';
            echo '<div class="ndxstudio-service-type-price">';
            if (!empty($offer_price)) {
                echo '<del>' . $currency . esc_html($price) . '</del>';
            } else {
                echo esc_html($currency . $price . $duration_label);
            }
            echo '</div>';

            if (!empty($offer_price)) {
                echo '<div class="ndxstudio-service-type-offerprice">';
                echo esc_html($currency . $offer_price . $duration_label);
                echo '</div>';
            }
            echo '</div>';
        }

        if (!empty($service_settings['service_features']) && is_array($service_settings['service_features'])) {
            echo '<div class="service-features-wrap">';
            echo '<h3>' . esc_html__('Service Features', 'quizora-pro') . '</h3>';
            echo '<div class="service-features-list">';
            foreach ($service_settings['service_features'] as $feature) {
                $icon  = esc_url($feature['feature_icon'] ?? '');
                $image = esc_url($feature['feature_image'] ?? '');
                $desc  = esc_html($feature['feature_description'] ?? '');

                echo '<div class="service-feature-item">';
                if ($icon) {
                    echo '<img src="' . $icon . '" alt="Feature Icon" class="feature-icon" />';
                } elseif ($image) {
                    echo '<img src="' . $image . '" alt="Feature Image" class="feature-image" />';
                }
                if ($desc) {
                    echo '<p class="feature-description">' . $desc . '</p>';
                }
                echo '</div>';
            }
            echo '</div>';
            echo '</div>';
        }

        if (!empty($service_settings['contact_socials']) && is_array($service_settings['contact_socials'])) {
            echo '<div class="ndxstudio-service-social-icons">';
            echo '<h4>' . esc_html__('Follow Us', 'quizora-pro') . '</h4>';
            echo '<ul class="ndxstudio-social-list">';
            foreach ($service_settings['contact_socials'] as $social) {
                $icon = esc_attr($social['social_icon'] ?? '');
                $url  = esc_url($social['social_url'] ?? '');
                if ($icon && $url) {
                    echo '<li><a href="' . $url . '" target="_blank" rel="noopener noreferrer"><i class="' . $icon . '"></i></a></li>';
                }
            }
            echo '</ul>';
            echo '</div>';
        }

        echo '</div>'; // .ndxstudio-service-meta-wrap

        the_content();

        echo '</div>'; // .ndxstudio_services_single-wrapper

        do_action('quizora_after_single_page_content');

        echo '</div><!-- #post-' . get_the_ID() . ' -->';

    endwhile;
endif;

do_action('quizora_after_single_page_content_wrap');
    echo '</section><!-- Primary End -->';

    if (quizora_get_secondary_classes() !== "content-full-width" && !empty(quizora_get_secondary_classes())) {
        echo '<section id="secondary" class="' . esc_attr(quizora_get_secondary_classes()) . '"><div class="ndxstudio-sidebar-wrapper">';
        do_action('quizora_before_single_sidebar_wrap');
        get_sidebar();
        do_action('quizora_after_single_sidebar_wrap');
        echo '</div></section><!-- Secondary End -->';
    }

get_footer();
