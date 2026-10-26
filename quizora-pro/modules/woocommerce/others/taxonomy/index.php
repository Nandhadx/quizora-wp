<?php

/**
 * WooCommerce - Taxonomy Core Class
 */


if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

if( !class_exists( 'Quizora_Shop_Others_Taxonomy' ) ) {

    class Quizora_Shop_Others_Taxonomy {

        private static $_instance = null;

        public static function instance() {

            if ( is_null( self::$_instance ) ) {
                self::$_instance = new self();
            }

            return self::$_instance;

        }

        function __construct() {

            // Create page - Custom Fields
                add_action('product_cat_add_form_fields', array ( $this, 'quizora_shop_taxonomy_add_new_meta_field' ), 20, 1);

            // Edit page - Custom Fields
                add_action('product_cat_edit_form_fields', array ( $this, 'quizora_shop_taxonomy_edit_meta_field' ), 20, 1);

            // Save - Custom Fields
                add_action('edited_product_cat', array ( $this, 'quizora_shop_save_taxonomy_custom_meta' ), 20, 1);
                add_action('create_product_cat', array ( $this, 'quizora_shop_save_taxonomy_custom_meta' ), 20, 1);

            // Enqueue Admin Scripts
                add_action ( 'admin_enqueue_scripts', array ( $this, 'quizora_shop_admin_enqueue_scripts' ) );

            // Load Modules
				$this->load_modules();

        }


        /*
        Module Paths
        */

            function module_dir_path() {

                if( quizora_is_file_in_theme( __FILE__ ) ) {
                    return QUIZORA_MODULE_DIR . '/woocommerce/others/taxonomy/';
                } else {
                    return trailingslashit( plugin_dir_path( __FILE__ ) );
                }

            }

            function module_dir_url() {

                if( quizora_is_file_in_theme( __FILE__ ) ) {
                    return QUIZORA_MODULE_URI . '/woocommerce/others/taxonomy/';
                } else {
                    return trailingslashit( plugin_dir_url( __FILE__ ) );
                }

            }


        /**
         * Create page - Custom Fields
         */
            function quizora_shop_taxonomy_add_new_meta_field( $terms ) {

                ?>
                <div class="form-field">
                    <label for="quizora_shop_cat_color"><?php esc_html_e('Color', 'quizora-pro'); ?></label>
                    <input type="text" name="quizora_shop_cat_color" id="quizora_shop_cat_color" class="ndxstudio-shop-color-picker-alpha">
                    <p class="description"><?php esc_html_e('If you wish choose specific color for your category.', 'quizora-pro'); ?></p>
                </div>
                <?php
            }

        /**
         * Edit page - Custom Fields
         */
            function quizora_shop_taxonomy_edit_meta_field( $term ) {

                 $term_id = $term->term_id;

                // retrieve the existing value(s) for this meta field.
                $vogify_shop_cat_color = get_term_meta($term_id, 'vogify_shop_cat_color', true);


                $image_id = get_term_meta($term_id, 'category_second_image_id', true);
                $image_url = $image_id ? wp_get_attachment_url($image_id) : '';

                
                $icon_id = get_term_meta($term->term_id, 'category_icon_id', true);
                $icon_url = $icon_id ? wp_get_attachment_url($icon_id) : '';
                
                ?>
                <tr class="form-field">
                    <th scope="row" valign="top"><label for="vogify_shop_cat_color"><?php esc_html_e('Color', 'vogify-pro'); ?></label></th>
                    <td>
                        <input type="text" name="vogify_shop_cat_color" id="vogify_shop_cat_color" class="ndxstudio-shop-color-picker-alpha" value="<?php echo esc_attr($vogify_shop_cat_color) ? esc_attr($vogify_shop_cat_color) : ''; ?>">
                        <p class="description"><?php esc_html_e('If you wish choose specific color for your category.', 'vogify-pro'); ?></p>
                    </td>
                </tr>

                <tr class="form-field">
                    <th scope="row" valign="top">
                        <label for="category_second_image"><?php _e('Second Image'); ?></label>
                    </th>
                    <td>
                        <div id="category_second_image_preview" style="margin-bottom:10px;">
                            <?php if ($image_url): ?>
                                <img src="<?php echo esc_url($image_url); ?>" style="max-width:150px;" />
                            <?php endif; ?>
                        </div>
                        <input type="hidden" id="category_second_image_id" name="category_second_image_id" value="<?php echo esc_attr($image_id); ?>" />
                        <button type="button" class="upload_category_image_button button">Upload/Add Image</button>
                        <button type="button" class="remove_category_image_button button">Remove Image</button>
                    </td>
                </tr>

                <tr class="form-field">
                    <th scope="row" valign="top">
                        <label for="category_icon"><?php _e('Category Icon'); ?></label>
                    </th>
                    <td>
                        <div id="category_icon_preview" style="margin-bottom:10px;">
                            <?php if ($icon_url): ?>
                                <img src="<?php echo esc_url($icon_url); ?>" style="max-width:100px;" />
                            <?php endif; ?>
                        </div>
                        <input type="hidden" id="category_icon_id" name="category_icon_id" value="<?php echo esc_attr($icon_id); ?>" />
                        <button type="button" class="upload_category_icon_button button">Upload/Add Icon</button>
                        <button type="button" class="remove_category_icon_button button">Remove Icon</button>
                    </td>
                </tr>

                <?php
            }

        /**
         * Save - Custom Fields
         */
            function quizora_shop_save_taxonomy_custom_meta( $term_id ) {

                $quizora_shop_cat_color = filter_input(INPUT_POST, 'quizora_shop_cat_color');
                update_term_meta($term_id, 'quizora_shop_cat_color', $quizora_shop_cat_color);
                 if (isset($_POST['category_second_image_id'])) {
                    update_term_meta($term_id, 'category_second_image_id', sanitize_text_field($_POST['category_second_image_id']));
                }
                 if (isset($_POST['category_icon_id'])) {
                    update_term_meta($term_id, 'category_icon_id', sanitize_text_field($_POST['category_icon_id']));
                }

            }

        /**
         * Enqueue Admin Scripts
         */
            function quizora_shop_admin_enqueue_scripts() {

                $current_screen = get_current_screen();
                if($current_screen->id == 'edit-product_cat') {

                    wp_enqueue_script('ndxstudio-shop-taxonomy', $this->module_dir_url() . 'assets/js/taxonomy.js', array ('jquery'), false, true);

                }

            }

        /**
         * Load Modules
         */
            function load_modules() {

                include_once $this->module_dir_path(). 'elementor/index.php';

            }

    }

}

if( !function_exists('quizora_shop_others_taxonomy') ) {
	function quizora_shop_others_taxonomy() {
        $reflection = new ReflectionClass('Quizora_Shop_Others_Taxonomy');
        return $reflection->newInstanceWithoutConstructor();
	}
}

Quizora_Shop_Others_Taxonomy::instance();