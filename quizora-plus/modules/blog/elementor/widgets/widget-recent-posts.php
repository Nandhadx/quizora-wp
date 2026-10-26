<?php
function quizora_register_recent_posts_widget() {
	register_widget('Quizora_Widget_Recent_Posts');
}
add_action('widgets_init', 'quizora_register_recent_posts_widget');

class Quizora_Widget_Recent_Posts extends WP_Widget {
	
	function __construct() {
		$widget_options = array(
			'classname'   => 'widget_recent_posts',
			'description' => esc_html__('Advanced recent posts widget with multiple display options', 'quizora-plus')
		);

        $theme_name = defined('QUIZORA_THEME_NAME') ? QUIZORA_THEME_NAME : 'Quizora';
		parent::__construct(false, $theme_name . esc_html__(' Recent Posts','quizora-plus'), $widget_options);
	}

	function form($instance) {
		$instance = wp_parse_args((array) $instance, array(
			'title'              => '',
			'_post_count'        => '5',
			'_post_categories'   => '',
			'_enabled_image'     => '',
			'_excerpt'           => 'show title only',
			'_show_date'         => true,
			'_show_author'       => false,
			'_show_comment_count'=> false,
			'_show_category'     => false,
			'_image_size'        => 'thumbnail',
			'_order_by'          => 'date',
			'_order'             => 'DESC',
			'_excerpt_length'    => '10',
			'_enable_icons'      => false
		));

		$title               = strip_tags($instance['title']);
		$_post_count         = !empty($instance['_post_count']) ? strip_tags($instance['_post_count']) : "5";
		$_post_categories    = !empty($instance['_post_categories']) ? $instance['_post_categories'] : array();
		$_enabled_image      = isset($instance['_enabled_image']) ? (bool) $instance['_enabled_image'] : false;
		$_excerpt            = !empty($instance['_excerpt']) ? $instance['_excerpt'] : 'show title only';
		$_show_date          = isset($instance['_show_date']) ? (bool) $instance['_show_date'] : true;
		$_show_author        = isset($instance['_show_author']) ? (bool) $instance['_show_author'] : false;
		$_show_comment_count = isset($instance['_show_comment_count']) ? (bool) $instance['_show_comment_count'] : false;
		$_show_category      = isset($instance['_show_category']) ? (bool) $instance['_show_category'] : false;
		$_image_size         = !empty($instance['_image_size']) ? $instance['_image_size'] : 'thumbnail';
		$_order_by           = !empty($instance['_order_by']) ? $instance['_order_by'] : 'date';
		$_order              = !empty($instance['_order']) ? $instance['_order'] : 'DESC';
		$_excerpt_length     = !empty($instance['_excerpt_length']) ? strip_tags($instance['_excerpt_length']) : "10";
		$_enable_icons       = isset($instance['_enable_icons']) ? (bool) $instance['_enable_icons'] : false;
		?>

        <!-- Form -->
        <p>
        	<label for="<?php echo esc_attr($this->get_field_id('title')); ?>">
        		<?php esc_html_e('Title:','quizora-plus');?>
        	</label>
        	<input class="widefat" id="<?php echo esc_attr($this->get_field_id('title')); ?>" name="<?php echo esc_attr($this->get_field_name('title')); ?>" type="text" value="<?php echo esc_attr($title); ?>"/>
		</p>

		<p>
			<label for="<?php echo esc_attr($this->get_field_id('_post_count'));?>">
				<?php esc_html_e('Number of posts to show:','quizora-plus');?>
			</label>
			<input class="widefat" id="<?php echo esc_attr($this->get_field_id('_post_count')); ?>" name="<?php echo esc_attr($this->get_field_name('_post_count')); ?>" value="<?php echo esc_attr($_post_count);?>"/>
		</p>

	    <p>
	    	<label for="<?php echo esc_attr($this->get_field_id('_post_categories')); ?>">
	    		<?php esc_html_e('Choose categories (multiple selection possible):','quizora-plus');?>
	    	</label>
            <select class="widefat" id="<?php echo esc_attr($this->get_field_id('_post_categories').'[]');?>" name="<?php echo esc_attr($this->get_field_name('_post_categories').'[]');?>" multiple="multiple" style="height: 100px;">
            	<option value=""><?php esc_html_e("All Categories",'quizora-plus');?></option><?php
            	$cats = get_categories('orderby=name&hide_empty=0');
            	foreach ($cats as $cat):
					$id       = esc_attr($cat->term_id);
					$selected = (in_array($id, $_post_categories)) ? 'selected="selected"' : '';
					$title    = esc_html($cat->name);?>
        			<option <?php echo esc_attr($selected);?> value="<?php echo esc_attr($id);?>"><?php echo esc_attr($title);?></option><?php
				endforeach;?>
            </select>
        </p>

        <p>
        	<label for="<?php echo esc_attr($this->get_field_id('_order_by')); ?>">
        		<?php esc_html_e('Order by:','quizora-plus');?>
        	</label>
        	<select class="widefat" id="<?php echo esc_attr($this->get_field_id('_order_by')); ?>" name="<?php echo esc_attr($this->get_field_name('_order_by')); ?>"><?php
        		$order_options = array(
					'date'          => 'Date',
					'title'         => 'Title',
					'name'          => 'Slug',
					'modified'      => 'Last Modified',
					'comment_count' => 'Comment Count',
					'rand'          => 'Random',
					'ID'            => 'ID'
				);
		   		foreach ($order_options as $key => $value):
		   			$selected = ($_order_by == $key) ? "selected='selected'" : "";?>
		   			<option <?php echo esc_attr($selected);?> value="<?php echo esc_attr($key);?>"><?php echo esc_attr($value);?></option><?php
		   		endforeach;?>
           </select>
        </p>

        <p>
        	<label for="<?php echo esc_attr($this->get_field_id('_order')); ?>">
        		<?php esc_html_e('Order:','quizora-plus');?>
        	</label>
        	<select class="widefat" id="<?php echo esc_attr($this->get_field_id('_order')); ?>" name="<?php echo esc_attr($this->get_field_name('_order')); ?>"><?php
        		$order_directions = array('DESC' => 'Descending', 'ASC' => 'Ascending');
		   		foreach ($order_directions as $key => $value):
		   			$selected = ($_order == $key) ? "selected='selected'" : "";?>
		   			<option <?php echo esc_attr($selected);?> value="<?php echo esc_attr($key);?>"><?php echo esc_attr($value);?></option><?php
		   		endforeach;?>
           </select>
        </p>

        <p>
        	<label for="<?php echo esc_attr($this->get_field_id('_excerpt')); ?>">
        		<?php esc_html_e('Content display:','quizora-plus');?>
        	</label>
        	<select class="widefat" id="<?php echo esc_attr($this->get_field_id('_excerpt')); ?>" name="<?php echo esc_attr($this->get_field_name('_excerpt')); ?>"><?php
        		$answers = array(
					'show title only'      => 'Show Title Only',
					'show title and excerpt' => 'Show Title and Excerpt'
				);
		   		foreach ($answers as $key => $value):
		   			$selected = ($_excerpt == $key) ? "selected='selected'" : "";?>
		   			<option <?php echo esc_attr($selected);?> value="<?php echo esc_attr($key);?>"><?php echo esc_attr($value);?></option><?php
		   		endforeach;?>
           </select>
        </p>

        <?php if ($_excerpt == 'show title and excerpt'): ?>
        <p>
			<label for="<?php echo esc_attr($this->get_field_id('_excerpt_length'));?>">
				<?php esc_html_e('Excerpt length (words):','quizora-plus');?>
			</label>
			<input class="widefat" id="<?php echo esc_attr($this->get_field_id('_excerpt_length')); ?>" name="<?php echo esc_attr($this->get_field_name('_excerpt_length')); ?>" value="<?php echo esc_attr($_excerpt_length);?>"/>
		</p>
        <?php endif; ?>

        <p>
        	<input type="checkbox" id="<?php echo esc_attr($this->get_field_id('_enabled_image'));?>" name="<?php echo esc_attr($this->get_field_name('_enabled_image'));?>" <?php checked($_enabled_image);?>/>
        	<label for="<?php echo esc_attr($this->get_field_id('_enabled_image'));?>">
        		<?php esc_html_e("Show featured image",'quizora-plus');?>
        	</label>
        </p>

        <?php if ($_enabled_image): ?>
        <p>
        	<label for="<?php echo esc_attr($this->get_field_id('_image_size')); ?>">
        		<?php esc_html_e('Image size:','quizora-plus');?>
        	</label>
        	<select class="widefat" id="<?php echo esc_attr($this->get_field_id('_image_size')); ?>" name="<?php echo esc_attr($this->get_field_name('_image_size')); ?>"><?php
        		$image_sizes = get_intermediate_image_sizes();
        		$image_sizes[] = 'full';
		   		foreach ($image_sizes as $size):
		   			$selected = ($_image_size == $size) ? "selected='selected'" : "";?>
		   			<option <?php echo esc_attr($selected);?> value="<?php echo esc_attr($size);?>"><?php echo esc_attr(ucfirst(str_replace(['-', '_'], ' ', $size)));?></option><?php
		   		endforeach;?>
           </select>
        </p>
        <?php endif; ?>

        <p><strong><?php esc_html_e('Display Options:', 'quizora-plus'); ?></strong></p>

        <p>
        	<input type="checkbox" id="<?php echo esc_attr($this->get_field_id('_show_date'));?>" name="<?php echo esc_attr($this->get_field_name('_show_date'));?>" <?php checked($_show_date);?>/>
        	<label for="<?php echo esc_attr($this->get_field_id('_show_date'));?>">
        		<?php esc_html_e("Show post date",'quizora-plus');?>
        	</label>
        </p>

        <p>
        	<input type="checkbox" id="<?php echo esc_attr($this->get_field_id('_show_author'));?>" name="<?php echo esc_attr($this->get_field_name('_show_author'));?>" <?php checked($_show_author);?>/>
        	<label for="<?php echo esc_attr($this->get_field_id('_show_author'));?>">
        		<?php esc_html_e("Show author",'quizora-plus');?>
        	</label>
        </p>

        <p>
        	<input type="checkbox" id="<?php echo esc_attr($this->get_field_id('_show_comment_count'));?>" name="<?php echo esc_attr($this->get_field_name('_show_comment_count'));?>" <?php checked($_show_comment_count);?>/>
        	<label for="<?php echo esc_attr($this->get_field_id('_show_comment_count'));?>">
        		<?php esc_html_e("Show comment count",'quizora-plus');?>
        	</label>
        </p>

        <p>
        	<input type="checkbox" id="<?php echo esc_attr($this->get_field_id('_show_category'));?>" name="<?php echo esc_attr($this->get_field_name('_show_category'));?>" <?php checked($_show_category);?>/>
        	<label for="<?php echo esc_attr($this->get_field_id('_show_category'));?>">
        		<?php esc_html_e("Show category",'quizora-plus');?>
        	</label>
        </p>

        <p>
        	<input type="checkbox" id="<?php echo esc_attr($this->get_field_id('_enable_icons'));?>" name="<?php echo esc_attr($this->get_field_name('_enable_icons'));?>" <?php checked($_enable_icons);?>/>
        	<label for="<?php echo esc_attr($this->get_field_id('_enable_icons'));?>">
        		<?php esc_html_e("Enable icons for meta information",'quizora-plus');?>
        	</label>
        </p>
       <!-- Form end--><?php
	}

	function update($new_instance, $old_instance) {
		$instance = $old_instance;

		$instance['title']               = strip_tags($new_instance['title']);
		$instance['_post_count']         = strip_tags($new_instance['_post_count']);
		$instance['_post_categories']    = $new_instance['_post_categories'];
		$instance['_excerpt']            = $new_instance['_excerpt'];
		$instance['_enabled_image']      = !empty($new_instance['_enabled_image']) ? 1 : 0;
		$instance['_show_date']          = !empty($new_instance['_show_date']) ? 1 : 0;
		$instance['_show_author']        = !empty($new_instance['_show_author']) ? 1 : 0;
		$instance['_show_comment_count'] = !empty($new_instance['_show_comment_count']) ? 1 : 0;
		$instance['_show_category']      = !empty($new_instance['_show_category']) ? 1 : 0;
		$instance['_image_size']         = $new_instance['_image_size'];
		$instance['_order_by']           = $new_instance['_order_by'];
		$instance['_order']              = $new_instance['_order'];
		$instance['_excerpt_length']     = strip_tags($new_instance['_excerpt_length']);
		$instance['_enable_icons']       = !empty($new_instance['_enable_icons']) ? 1 : 0;

		return $instance;
	}

	function widget($args, $instance) {
		extract($args);

		global $post;

		$title               = empty($instance['title']) ? '' : strip_tags($instance['title']);
		$_post_count         = (int) $instance['_post_count'];

		$_post_categories = array();
		if (!empty($instance['_post_categories'])) {
			$_post_categories = is_array($instance['_post_categories']) ? array_map('intval', $instance['_post_categories']) : array(intval($instance['_post_categories']));
		}

		$_enabled_image      = isset($instance['_enabled_image']) ? $instance['_enabled_image'] : 0;
		$show_title          = ($instance['_excerpt'] == 'show title only') ? true : false;
		$_show_date          = isset($instance['_show_date']) ? $instance['_show_date'] : true;
		$_show_author        = isset($instance['_show_author']) ? $instance['_show_author'] : false;
		$_show_comment_count = isset($instance['_show_comment_count']) ? $instance['_show_comment_count'] : false;
		$_show_category      = isset($instance['_show_category']) ? $instance['_show_category'] : false;
		$_image_size         = isset($instance['_image_size']) ? $instance['_image_size'] : 'thumbnail';
		$_order_by           = isset($instance['_order_by']) ? $instance['_order_by'] : 'date';
		$_order              = isset($instance['_order']) ? $instance['_order'] : 'DESC';
		$_excerpt_length     = isset($instance['_excerpt_length']) ? (int) $instance['_excerpt_length'] : 10;
		$_enable_icons       = isset($instance['_enable_icons']) ? $instance['_enable_icons'] : false;

		$args = array(
			'posts_per_page'      => $_post_count,
			'no_found_rows'       => true,
			'post_status'         => array('publish', 'private'),
			'post_type'           => 'post',
			'ignore_sticky_posts' => true,
			'orderby'             => $_order_by,
			'order'               => $_order,
		);

		if (!empty($_post_categories)) {
			$args['category__in'] = $_post_categories;
		}

		echo quizora_pro_before_after_widget($before_widget);

		if (!empty($title)) {
			echo quizora_pro_widget_title($before_title . $title . $after_title);
		}

		echo "<div class='recent-posts-widget'><ul>";
		$the_query = new WP_Query($args);
		if ($the_query->have_posts()) :
			while ($the_query->have_posts()):
				$the_query->the_post();
				$title = get_the_title();
				echo "<li>";
					if (1 == $_enabled_image):
						$image = wp_get_attachment_image_src(get_post_thumbnail_id($post->ID), $_image_size, false);
						$image = ($image != false) ? $image[0] : QUIZORA_PLUS_DIR_URL . 'modules/blog/assets/images/post-thumb.jpg';
						$image_alt = get_post_meta(get_post_thumbnail_id($post->ID), '_wp_attachment_image_alt', true);
						$image_alt = !empty($image_alt) ? $image_alt : the_title_attribute(['echo' => false]);
						echo "<div class='entry-image'>
							<a rel='nofollow' href='" . get_permalink() . "' class='thumb' aria-label='" . the_title_attribute(['echo' => false]) . "'>
								<img src='{$image}' alt='" . esc_attr($image_alt) . "' title='" . the_title_attribute(['echo' => false]) . "' loading='lazy'>
							</a>
						</div>";
					endif;
					
					echo '<div class="post-details">';
						echo '<div class="post-meta">';
							if ($_show_date):
								echo '<span class="post-date">';
								if ($_enable_icons) {
									echo '<i class="ndxstudioicon-calendar"></i> ';
								}
								echo get_the_date(get_option('date_format'));
								echo '</span>';
							endif;

							if ($_show_author):
								echo '<span class="post-author">';
								if ($_enable_icons) {
									echo '<i class="ndxstudioicon-user"></i> ';
								}
								echo esc_html__('By ', 'quizora-plus') . get_the_author();
								echo '</span>';
							endif;

							if ($_show_comment_count && comments_open()):
								$comment_count = get_comments_number();
								echo '<span class="post-comments">';
								if ($_enable_icons) {
									echo '<i class="ndxstudioicon-comments-o"></i> ';
								}
								echo $comment_count . ' ' . _n('comment', 'comments', $comment_count, 'quizora-plus');
								echo '</span>';
							endif;

							if ($_show_category):
								$categories = get_the_category();
								if (!empty($categories)):
									echo '<span class="post-category">';
									if ($_enable_icons) {
										echo '<i class="ndxstudioicon-folder"></i> ';
									}
									echo esc_html($categories[0]->name);
									echo '</span>';
								endif;
							endif;
							
						echo '</div>';

						echo "<div class='entry-title'><h3><a href='".get_permalink()."'>{$title}</a></h3></div>";
						
						if (!$show_title):
							echo "<div class='entry-content'>" . $this->custom_excerpt($_excerpt_length) . "</div>";
						endif;
					echo '</div>';
				echo "</li>";
			endwhile;
		else:
			echo "<li><h3>".esc_html__('No Posts found','quizora-plus')."</h3></li>";
		endif;
		wp_reset_postdata();
		echo "</ul></div>";

		echo quizora_pro_before_after_widget($after_widget);
	}

	private function custom_excerpt($length = 10) {
		$excerpt = get_the_excerpt();
		$words = explode(' ', $excerpt, $length + 1);
		
		if (count($words) > $length) {
			array_pop($words);
			return implode(' ', $words) . '...';
		}
		
		return $excerpt;
	}
}