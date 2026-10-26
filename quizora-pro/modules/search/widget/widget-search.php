<?php

class Quizora_Widget_Search extends WP_Widget {

	/* 1. Constructor */
	function __construct() {

		$widget_options = array(
			'classname'   => 'widget_search',
			'description' => esc_html__('Custom search widget','quizora-pro')
		);

		$theme_name = defined('QUIZORA_THEME_NAME') ? QUIZORA_THEME_NAME : 'Quizora';

		parent::__construct(
			'quizora_widget_search',
			$theme_name . esc_html__(' Search','quizora-pro'),
			$widget_options
		);

		add_action('pre_get_posts', array($this,'filter_search_results'));
	}

	/* 2. Backend Form */
	function form($instance) {

		$title = isset($instance['title']) ? esc_attr($instance['title']) : '';
		$filter = isset($instance['filter']) ? esc_attr($instance['filter']) : 'post';
	?>

	<p>
		<label for="<?php echo esc_attr($this->get_field_id('title')); ?>">
		<?php esc_html_e('Title','quizora-pro'); ?>
		</label>

		<input class="widefat"
		id="<?php echo esc_attr($this->get_field_id('title')); ?>"
		name="<?php echo esc_attr($this->get_field_name('title')); ?>"
		type="text"
		value="<?php echo esc_attr($title); ?>">
	</p>


	<p>
		<label for="<?php echo esc_attr($this->get_field_id('filter')); ?>">
		<?php esc_html_e('Search Filter','quizora-pro'); ?>
		</label>

		<select class="widefat"
		id="<?php echo esc_attr($this->get_field_id('filter')); ?>"
		name="<?php echo esc_attr($this->get_field_name('filter')); ?>">

			<option value="all" <?php selected($filter,'all'); ?>>
			<?php esc_html_e('All','quizora-pro'); ?>
			</option>

			<option value="post" <?php selected($filter,'post'); ?>>
			<?php esc_html_e('Posts','quizora-pro'); ?>
			</option>

			<option value="page" <?php selected($filter,'page'); ?>>
			<?php esc_html_e('Pages','quizora-pro'); ?>
			</option>

			<option value="ndxstudio_services" <?php selected($filter,'ndxstudio_services'); ?>>
			<?php esc_html_e('Services','quizora-pro'); ?>
			</option>

			<option value="product" <?php selected($filter,'product'); ?>>
			<?php esc_html_e('Products','quizora-pro'); ?>
			</option>

		</select>
	</p>

	<?php
	}

	/* 3. Save Widget */
	function update($new_instance,$old_instance){

		$instance = array();

		$instance['title']  = sanitize_text_field($new_instance['title']);
		$instance['filter'] = sanitize_text_field($new_instance['filter']);

		return $instance;
	}

	/* 4. Frontend Output */
	function widget($args,$instance){

		echo $args['before_widget'];

		$title  = !empty($instance['title']) ? esc_html($instance['title']) : '';
		$filter = !empty($instance['filter']) ? esc_attr($instance['filter']) : 'post';

		if($title){
			echo $args['before_title'] . $title . $args['after_title'];
		}

	?>

	<div class="ndxstudio-sidebar-search">

		<form role="search" method="get" class="ndxstudio-sidebar-search-form" action="<?php echo esc_url(home_url('/')); ?>">

			<?php wp_nonce_field('quizora_widget_search','quizora_widget_nonce'); ?>

			<input type="search" name="s" class="text_input" placeholder="<?php esc_attr_e('Enter Keyword','quizora-pro'); ?>" >

			<input type="hidden" name="search_filter" value="<?php echo esc_attr($filter); ?>">
			<button type="submit"> <i class="fas fa-search"></i> </button>

		</form>

	</div>

	<?php

		echo $args['after_widget'];
	}


	/* 5. Filter Search Results */
	function filter_search_results($query){

		if(is_admin() || !$query->is_main_query() || !$query->is_search()){
			return;
		}

		if(
			!isset($_GET['quizora_widget_nonce']) ||
			!wp_verify_nonce(
				sanitize_text_field($_GET['quizora_widget_nonce']),
				'quizora_widget_search'
			)
		){
			return;
		}

		if(isset($_GET['search_filter'])){

			$allowed = array('post','page','product','ndxstudio_services');

			$type = sanitize_text_field($_GET['search_filter']);

			if(in_array($type,$allowed,true)){
				$query->set('post_type',$type);
			}

		}

	}

}
