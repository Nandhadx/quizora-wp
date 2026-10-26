<?php

class Quizora_Widget_Product_Availability extends WP_Widget {

    #1.constructor
	function __construct() {
		$widget_options = array(
			'classname'   => 'widget_product_availability',
			'description' => esc_html__('To add product Availability', 'quizora-pro')
		);

        $theme_name =  defined('QUIZORA_THEME_NAME') ? QUIZORA_THEME_NAME : 'Quizora';
		parent::__construct( false, $theme_name . esc_html__(' Product Availability','quizora-pro'), $widget_options );
	}

	#2.widget input form in back-end
	function form($instance) {
		$instance = wp_parse_args( (array) $instance, array(
			'title'            => '',
			'availability'     => '',
		) );
	
		$title            = strip_tags($instance['title']);
	
		?>
		<!-- Form -->
		<p>
			<label for="<?php echo esc_attr($this->get_field_id('title')); ?>">
				<?php esc_html_e('Title:','quizora-pro');?>
				<input class="widefat" id="<?php echo esc_attr($this->get_field_id('title')); ?>" name="<?php echo esc_attr($this->get_field_name('title')); ?>" type="text" value="<?php echo esc_attr($title); ?>"/>
			</label>
		</p>
		<!-- Form end-->
		<?php
	}

	#3.processes & saves the twitter widget option
	function update( $new_instance, $old_instance ) {
		$instance = $old_instance;
	
		$instance['title']            = strip_tags($new_instance['title']);
		$instance['availability']     = strip_tags($new_instance['availability']);
	
		return $instance;
	}

	#4.output in front-end
function widget($args, $instance) {
	extract($args);
	global $post;
	$title         = empty($instance['title']) ? '' : strip_tags($instance['title']);
	$availability = empty($instance['availability']) ? '' : strip_tags($instance['availability']);
	$in_stock_url_param = isset($_GET['availability']) ? $_GET['availability'] : '';

	// Query the database to get the count of in-stock and out-of-stock products
	$in_stock_query = new WP_Query(array(
		'post_type' => 'product',
		'posts_per_page' => -1,
		'meta_query' => array(
			array(
				'key' => '_stock_status',
				'value' => 'instock',
				'compare' => '='
			)
		)
	));
	$in_stock_count = $in_stock_query->found_posts;

	$out_of_stock_query = new WP_Query(array(
		'post_type' => 'product',
		'posts_per_page' => -1,
		'meta_query' => array(
			array(
				'key' => '_stock_status',
				'value' => 'outofstock',
				'compare' => '='
			)
		)
	));
	$out_of_stock_count = $out_of_stock_query->found_posts;

	echo quizora_pro_before_after_widget( $before_widget );
	echo "<h2 class='widgettitle'>$title</h2>";
	echo '<form method="GET" action="" name="product_availability" id="product_availability_form">';
	foreach ($_GET as $key => $value) {
		if ($key !== 'availability') {
			if (is_array($value)) {
				foreach ($value as $v) {
					echo '<input type="hidden" name="' . esc_attr($key) . '[]" value="' . esc_attr($v) . '">';
				}
			} else {
				echo '<input type="hidden" name="' . esc_attr($key) . '" value="' . esc_attr($value) . '">';
			}
		}
	}

		echo "<p><input type='radio' name='availability' value='in_stock' " . checked($in_stock_url_param, 'in_stock', false) . "> In Stock ($in_stock_count)</p>";
		echo "<p><input type='radio' name='availability' value='out_of_stock' " . checked($in_stock_url_param, 'out_of_stock', false) . "> Out of Stock ($out_of_stock_count)</p>";
	echo '<input type="submit" value="Filter Products" class="button" />';
	echo '</form>';
	 
	echo quizora_pro_before_after_widget( $after_widget );
	wp_reset_postdata();
}
}
?>