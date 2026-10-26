<div class="side-navigation <?php echo esc_attr($classes); ?>">
    <div class="side-nav-container">
        <?php
        $parent = wp_get_post_parent_id($id);
        $start_id = $parent ? $parent : $id;

        $css = '';

        function render_side_nav_recursive($parent_id, $current_id, &$css) {
            $args = array(
                'parent' => $parent_id,
                'sort_order' => 'ASC',
                'sort_column' => 'menu_order',
                'post_type' => 'page',
                'post_status' => 'publish'
            );

            $pages = get_pages($args);

            if (empty($pages)) {
                return;
            }

            echo '<ul class="side-nav">';

            foreach ($pages as $page) {
                $pid = $page->ID;
                $title = get_the_title($pid);
                $permalink = get_permalink($pid);
                $current = ($current_id === $pid) ? 'current_page_item' : '';

                echo '<li class="side-nav-page-' . esc_attr($pid) . ' ' . esc_attr($current) . '">';
                echo '<a href="' . esc_url($permalink) . '">' . esc_html($title) . '</a>';

                $settings = get_post_meta($pid, '_quizora_sidenav_settings', true);
                $settings = is_array($settings) ? array_filter($settings) : array();
                $icon_prefix = isset($settings['icon_prefix']) ? $settings['icon_prefix'] : false;

                if (isset($settings['style']) && $settings['style'] == 'type2' && $icon_prefix) {
                    $css .= '.side-navigation.type2 ul.side-nav li.side-nav-page-' . esc_attr($pid) . ' a:before {';
                    $css .= 'background-image:url(' . esc_url($icon_prefix) . ');';
                    $css .= '}';
                }

                render_side_nav_recursive($pid, $current_id, $css);

                echo '</li>';
            }

            echo '</ul>';
        }

        render_side_nav_recursive($start_id, $id, $css);

        if (!empty($css)) {
            echo '<style type="text/css">' . $css . '</style>';
        }
        ?>
    </div>

    <?php
    if (!empty($show_content) && !empty($content_id)) {
        if (class_exists('\Elementor\Plugin')) {
            $elementor_instance = Elementor\Plugin::instance();

            if (class_exists('\Elementor\Core\Files\CSS\Post')) {
                $css_file = new \Elementor\Core\Files\CSS\Post($content_id);
                $css_file->enqueue();
            }

            if (!empty($elementor_instance)) {
                echo quizora_html_output($elementor_instance->frontend->get_builder_content_for_display($content_id));
            }
        } else {
            $content = get_the_content('', false, $content_id);
            echo do_shortcode($content);
        }
    }
    ?>
</div>