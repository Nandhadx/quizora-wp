<?php
if (! defined('ABSPATH')) {
	exit; // Exit if accessed directly.
}

if (! class_exists('QuizoraProCareersPostType')) {

	class QuizoraProCareersPostType
	{

		private static $_instance = null;

		public static function instance()
		{
			if (is_null(self::$_instance)) {
				self::$_instance = new self();
			}
			return self::$_instance;
		}

		function __construct()
		{
			add_action('init', array($this, 'quizora_register_cpt'));
			add_filter('template_include', array($this, 'quizora_template_include'));
			add_action('init', array($this, 'register_ndxstudio_career_category_taxonomy'));
			add_filter('quizora_breadcrumbs', array($this, 'breadcrumbs_career_module'), 10, 1 );
			add_action('init', array($this, 'add_excerpt_support'));
            add_filter('cs_metabox_options', array($this, 'careers_metabox'));

			add_action('pre_get_posts', array($this, 'modify_ndxstudio_careers_archive_query') );
        }

		function quizora_register_cpt()
		{

			$labels = array(
				'name'               => __('Careers', 'quizora-pro'),
				'singular_name'      => __('Careers', 'quizora-pro'),
				'menu_name'          => __('Careers', 'quizora-pro'),
				'add_new'            => __('Add Careers', 'quizora-pro'),
				'add_new_item'       => __('Add New Careers', 'quizora-pro'),
				'edit'               => __('Edit Careers', 'quizora-pro'),
				'edit_item'          => __('Edit Careers', 'quizora-pro'),
				'new_item'           => __('New Careers', 'quizora-pro'),
				'view'               => __('View Careers', 'quizora-pro'),
				'view_item'          => __('View Careers', 'quizora-pro'),
				'search_items'       => __('Search Careers', 'quizora-pro'),
				'not_found'          => __('No Careers found', 'quizora-pro'),
				'not_found_in_trash' => __('No Careers found in Trash', 'quizora-pro'),
			);
			$args = array(
				'labels'             => $labels,
				'public' 			 => true,
			    'publicly_queryable' => true,
        		'has_archive'        => true,
        		'rewrite'            => array('slug' => 'ndxstudio_careers'),
				'exclude_from_search'=> false,
				'show_in_nav_menus'  => true,
				'show_in_rest'       => true,
				'menu_position'      => 26,
				'menu_icon'          => 'dashicons-editor-insertmore',
				'hierarchical'       => false,
				'supports'           => array('title', 'editor', 'author', 'revisions', 'thumbnail', 'post-formats', 'excerpt', 'page-attributes', 'custom-fields'),
				'taxonomies'         => array('ndxstudio_career_category'),
			);
			register_post_type('ndxstudio_careers', $args);
		}

		function register_ndxstudio_career_category_taxonomy()
		{
			$labels = array(
				'name'              => __('Career Categories', 'quizora-pro'),
				'singular_name'     => __('Career Category', 'quizora-pro'),
				'search_items'      => __('Search career Categories', 'quizora-pro'),
				'all_items'         => __('All career Categories', 'quizora-pro'),
				'parent_item'       => __('Parent career Category', 'quizora-pro'),
				'parent_item_colon' => __('Parent career Category:', 'quizora-pro'),
				'edit_item'         => __('Edit career Category', 'quizora-pro'),
				'update_item'       => __('Update career Category', 'quizora-pro'),
				'add_new_item'      => __('Add New career Category', 'quizora-pro'),
				'new_item_name'     => __('New career Category Name', 'quizora-pro'),
			);

			$args = array(
				'labels'            => $labels,
				'hierarchical'      => true,
				'public'            => true,
				'show_ui'           => true,
				'show_in_rest'      => true, 
				'show_admin_column' => true,
				'query_var'         => true,
				'rewrite'           => array('slug' => 'career-category'),
			);

			register_taxonomy('ndxstudio_career_category', array('ndxstudio_careers'), $args);
		}

		function add_excerpt_support() {
        	add_post_type_support('ndxstudio_careers', 'excerpt');
    	}

		function careers_metabox($options) {

			$options[] = array(
				'id'        => '_quizora_career_settings',
				'title'     => esc_html__('career Settings', 'quizora-pro'),
				'post_type' => 'ndxstudio_careers',
				'context'   => 'advanced',
				'priority'  => 'high',
				'sections'  => array(
					array(
						'name'   => 'career_options_section',
						'fields' => array(
							array(
                                'id'      => 'career_mode',
                                'type'    => 'select',
                                'title'   => esc_html__('Career Mode', 'quizora-pro'),
                                'desc'    => esc_html__('Select the career mode.', 'quizora-pro'),
                                'options' => array(
                                    'full_time'   => 'Full-time',
                                    'part_time'   => 'Part-time',
                                    'internship'  => 'Internship',
                                ),
                                'default' => 'full_time',
                            ),
                            array(
                                'id'      => 'career_location',
                                'type'    => 'text',
                                'title'   => esc_html__('Location', 'quizora-pro'),
                                'desc'    => esc_html__('Enter the job location.', 'quizora-pro'),
                                'default' => '',
                            ),
                            array(
                                'id'      => 'career_type',
                                'type'    => 'select',
                                'title'   => esc_html__('Career Type', 'quizora-pro'),
                                'desc'    => esc_html__('Select the career type.', 'quizora-pro'),
                                'options' => array(
                                    'on_site' => 'On-site',
                                    'remote'  => 'Remote',
                                    'hybrid'  => 'Hybrid',
                                ),
                                'default' => 'on_site',
                            ),
							array(
								'id'     => 'career_features',
								'type'   => 'group',
								'title'  => esc_html__('Career Features', 'quizora-pro'),
								'desc'   => esc_html__('Add multiple career features.', 'quizora-pro'),
								'button_title' => esc_html__('Add Feature', 'quizora-pro'),
								'fields' => array(
									array(
										'id'    => 'feature_title',
										'type'  => 'text',
										'title' => esc_html__('Feature Title', 'quizora-pro'),
									),
									array(
										'id'    => 'feature_description',
										'type'  => 'textarea',
										'title' => esc_html__('Feature Description', 'quizora-pro'),
									),
								),
								'clone' => true,
							),
						),
					),
				),
			);

			return $options;
		}
		

		function render_category_metabox($post)
		{
			$taxonomy = 'ndxstudio_career_category';
			?>
			<div class="categorydiv">
				<h2><?php _e('career Categories', 'quizora-pro'); ?></h2>
				<ul>
					<?php wp_terms_checklist($post->ID, array('taxonomy' => $taxonomy)); ?>
				</ul>
			</div>
        	<?php
		}

		function quizora_template_include($template)
		{
			if (is_singular('ndxstudio_careers')) {
				if (! file_exists(get_stylesheet_directory() . '/single-ndxstudio_careers.php')) {
					$template = QUIZORA_PRO_DIR_PATH . 'post-types/templates/single-ndxstudio_careers.php';
				}
			}
			elseif (is_post_type_archive('ndxstudio_careers')) {
					if (! file_exists(get_stylesheet_directory() . '/archive-ndxstudio_careers.php')) {
						$template = QUIZORA_PRO_DIR_PATH . 'post-types/templates/archive-ndxstudio_careers.php';
					}
				}
			// elseif (is_tax('ndxstudio_career_category')) {
			// 		if (! file_exists(get_stylesheet_directory() . '/taxonomy-ndxstudio_career_category.php')) {
			// 			$template = QUIZORA_PRO_DIR_PATH . 'post-types/templates/taxonomy-ndxstudio_career_category.php';
			// 		}
			// 	}
			
			return $template;
		}
		function breadcrumbs_career_module( $breadcrumbs ) {

			if (is_singular( 'ndxstudio_careers' )) {

				global $post;

				$terms = get_the_terms(
					$post->ID,
					'ndxstudio_career_category'
				);

				if(isset($terms[0]) && !empty($terms[0])) {
					$breadcrumbs[] = '<a href="'.get_term_link( $terms[0] ).'">'.$terms[0]->name.'</a>';
				}
				$breadcrumbs[] = '<span class="current">'.get_the_title($post->ID).'</span>';

			} elseif (is_tax ( 'ndxstudio_career_category' )) {

				$breadcrumbs[] = '<span class="current">'.single_term_title( '', false ).'</span>';

			} elseif ( is_post_type_archive( 'ndxstudio_careers' ) ) {

				$breadcrumbs[] = '<span class="current">' . post_type_archive_title( '', false ) . '</span>';

			}

			return $breadcrumbs;

		}

		function modify_ndxstudio_careers_archive_query($query) {

			if (!is_admin() && $query->is_main_query() && is_post_type_archive('ndxstudio_careers')) {
				// $global_settings = get_option('_quizora_service_settings', []);
				// $post_count = isset($global_settings['count']) ? absint($global_settings['count']) : 6;
				$post_count = 4;
				$query->set('posts_per_page', $post_count);
				$query->set('post_type', 'ndxstudio_careers');
			}
		}
	}
}

QuizoraProCareersPostType::instance();