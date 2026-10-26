<?php
class Quizora_Widget_Layered_Nav extends WP_Widget {
    
    function __construct() {
        $widget_options = array(
            'classname'   => 'layered-nav quizora-widget',
            'description' => esc_html__('To display attribute filters in a widget for Shop filter area.', 'quizora-pro')
        );

        $theme_name = defined('QUIZORA_THEME_NAME') ? QUIZORA_THEME_NAME : 'Quizora';
        parent::__construct(false, $theme_name . esc_html__(' Attribute Filter','quizora-pro'), $widget_options);
    }

    #2.widget input form in back-end
    function form($instance) {
        $instance = wp_parse_args((array) $instance, array(
            'title' => '',
            'attribute' => 'pa_color',
            'display_type' => 'list',
            'query_type' => 'and'
        ));

        $title = strip_tags($instance['title']);
        $attribute = !empty($instance['attribute']) ? $instance['attribute'] : 'pa_color';
        $display_type = !empty($instance['display_type']) ? $instance['display_type'] : 'list';
        $query_type = !empty($instance['query_type']) ? $instance['query_type'] : 'and';
        ?>
        <p>
            <label for="<?php echo esc_attr($this->get_field_id('title')); ?>">
                <?php esc_html_e('Title:','quizora-pro');?>
                <input class="widefat" id="<?php echo esc_attr($this->get_field_id('title')); ?>" name="<?php echo esc_attr($this->get_field_name('title')); ?>" type="text" value="<?php echo esc_attr($title); ?>"/>
            </label>
        </p>

        <p>
            <label for="<?php echo esc_attr($this->get_field_id('attribute')); ?>">
                <?php esc_html_e('Attribute:','quizora-pro');?>
            </label>
            <select class="widefat" id="<?php echo esc_attr($this->get_field_id('attribute')); ?>" name="<?php echo esc_attr($this->get_field_name('attribute')); ?>"><?php
                $attribute_taxonomies = wc_get_attribute_taxonomies();
                foreach ($attribute_taxonomies as $taxonomy) {
                    $selected = ($attribute === 'pa_' . $taxonomy->attribute_name) ? "selected='selected'" : "";
                    echo '<option ' . esc_attr($selected) . ' value="pa_' . esc_attr($taxonomy->attribute_name) . '">' . esc_html($taxonomy->attribute_label) . '</option>';
                }
            ?></select>
        </p>

        <p>
            <label for="<?php echo esc_attr($this->get_field_id('display_type')); ?>">
                <?php esc_html_e('Display Type:','quizora-pro');?>
            </label>
            <select class="widefat" id="<?php echo esc_attr($this->get_field_id('display_type')); ?>" name="<?php echo esc_attr($this->get_field_name('display_type')); ?>"><?php
                $options = array(
                    'list' => esc_html__('List', 'quizora-pro'),
                    // 'dropdown' => esc_html__('Dropdown', 'quizora-pro')
                );
                foreach ($options as $option_key => $option) {
                    $selected = ($display_type == $option_key) ? "selected='selected'" : "";
                    echo '<option ' . esc_attr($selected) . ' value="' . esc_attr($option_key) . '">' . esc_html($option) . '</option>';
                }
            ?></select>
        </p>

        
        <?php
    }

    #4.output in front-end
    function widget($args, $instance) {
        extract($args);

        global $wp_query;

        $title = empty($instance['title']) ? '' : strip_tags($instance['title']);
        $attribute = isset($instance['attribute']) ? $instance['attribute'] : 'pa_color';
        $display_type = isset($instance['display_type']) ? $instance['display_type'] : 'list';
        $query_type = isset($instance['query_type']) ? $instance['query_type'] : 'and';

        echo quizora_pro_before_after_widget($before_widget);

        if (!empty($title)) {
            echo quizora_pro_widget_title($before_title . $title . $after_title);
        }

        echo '<div class="ndxstudio-shop-filters-widget-area">';

        // Get terms for the attribute
        $terms = get_terms(array(
            'taxonomy' => $attribute,
            'hide_empty' => true
        ));

        if (is_wp_error($terms) || empty($terms)) {
            echo '<p>' . sprintf(esc_html__('No %s options available.', 'quizora-pro'), $this->get_attribute_label($attribute)) . '</p>';
            echo '</div>';
            echo quizora_pro_before_after_widget($after_widget);
            return;
        }

        // Get current filters
        $current_filters = isset($_GET['filter_' . sanitize_title($attribute)]) ? explode(',', wc_clean($_GET['filter_' . sanitize_title($attribute)])) : array();

        if ($display_type === 'dropdown') {
            $this->render_dropdown($terms, $attribute, $current_filters);
        } else {
            $this->render_list($terms, $attribute, $current_filters, $query_type);
        }

        echo '</div>';
        echo quizora_pro_before_after_widget($after_widget);
    }

    /**
     * Get attribute label
     */
    private function get_attribute_label($attribute) {
        $attribute_taxonomies = wc_get_attribute_taxonomies();
        foreach ($attribute_taxonomies as $tax) {
            if ('pa_' . $tax->attribute_name === $attribute) {
                return strtolower($tax->attribute_label);
            }
        }
        return 'options';
    }

    /**
     * Check if attribute is color
     */
    private function is_color_attribute($attribute) {
        return $attribute === 'pa_color';
    }

    /**
     * Check if attribute is size
     */
    private function is_size_attribute($attribute) {
        return $attribute === 'pa_size';
    }

    /**
     * Render as dropdown
     */
    private function render_dropdown($terms, $attribute, $current_filters) {
        $attribute_label = $this->get_attribute_label($attribute);
        
        echo '<select class="quizora-attribute-filter-dropdown" name="filter_' . esc_attr(sanitize_title($attribute)) . '">';
        echo '<option value="">' . sprintf(esc_html__('Select a %s', 'quizora-pro'), $attribute_label) . '</option>';
        
        foreach ($terms as $term) {
            $selected = in_array($term->slug, $current_filters) ? 'selected' : '';
            
            echo '<option value="' . esc_attr($term->slug) . '" ' . $selected . '>';
            
            // Show color swatch only for color attribute
            if ($this->is_color_attribute($attribute)) {
                $color_code = get_term_meta($term->term_id, 'custom_fieldvariant_color', true);
                if ($color_code) {
                    echo '<span class="color-swatch" style="background:' . esc_attr($color_code) . '"></span> ';
                }
            }
            
            echo esc_html($term->name) . ' (' . esc_html($term->count) . ')';
            echo '</option>';
        }
        
        echo '</select>';
    }

    /**
     * Render as list with appropriate styling
     */
    private function render_list($terms, $attribute, $current_filters, $query_type) {
        $is_color = $this->is_color_attribute($attribute);
        $is_size = $this->is_size_attribute($attribute);
        
        $list_class = 'quizora-attribute-filter-list';
        if ($is_color) {
            $list_class .= ' quizora-color-filter-list';
        } elseif ($is_size) {
            $list_class .= ' quizora-size-filter-list';
        }
        
        echo '<ul class="' . esc_attr($list_class) . '">';
        
        foreach ($terms as $term) {

            
            $current = in_array($term->slug, $current_filters);
            $count = $term->count;
            
            // Generate link
            $params = $_GET;
            unset($params['paged']); 
            $custom_attr = str_replace('pa_', '', $attribute);
            $key = 'filter_' . $custom_attr;
            $current_filters = isset($_GET[$key]) ? (array) $_GET[$key] : [];
            $current = in_array($term->slug, $current_filters);
            
            // $custom_attr = str_replace('pa_', '', $attribute);
            // $key = 'filter_' . $custom_attr;


            if (!isset($params[$key])) {
                $params[$key] = [];
            } else {
                $params[$key] = (array) $params[$key];
            }

            if ($current) {
                $params[$key] = array_diff($params[$key], [$term->slug]);
            } else {
                $params[$key] = $term->slug;
            }

            if (empty($params[$key])) {
                unset($params[$key]);
            }

            $base_url = get_permalink(wc_get_page_id('shop'));
            $link = add_query_arg($params, $base_url);
            
            $item_class = 'quizora-attribute-filter-item';
            if ($is_color) {
                $item_class .= ' quizora-color-filter-item';
            } elseif ($is_size) {
                $item_class .= ' quizora-size-filter-item';
            }
            if ($current) {
                $item_class .= ' current-filter';
            }

            
            
            echo '<li class="' . esc_attr($item_class) . '">';
            echo '<a href="' . esc_url($link) . '" rel="nofollow">';
            
            // Display color swatch for color attribute
            if ($is_color) {
                $color_code = get_term_meta($term->term_id, 'custom_fieldvariant_color', true);
                if ($color_code) {
                    echo '<span class="color-swatch" style="background:' . esc_attr($color_code) . '; display:inline-block; width:20px; height:20px; border-radius:50%; border:1px solid #ccc; margin-right:8px;"></span>';
                }
            }
            // Display size label for size attribute
            elseif ($is_size) {
                echo '<span class="size-swatch" style="display:inline-block; padding:4px 8px; border:1px solid #ccc; margin-right:8px; text-align:center; min-width:30px;">';
                echo esc_html($term->name);
                echo '</span>';
            }
            // Default display for other attributes
            else {
                echo '<span class="attribute-label">' . esc_html($term->name) . '</span>';
            }
            
            echo '</a>';
            echo '</li>';
        }
        
        echo '</ul>';
    }

    /**
     * Update widget settings
     */
    function update($new_instance, $old_instance) {
        $instance = $old_instance;
        $instance['title'] = strip_tags($new_instance['title']);
        $instance['attribute'] = strip_tags($new_instance['attribute']);
        $instance['display_type'] = strip_tags($new_instance['display_type']);
        $instance['query_type'] = strip_tags($new_instance['query_type']);
        return $instance;
    }
}