<?php if (! defined('ABSPATH')) {
	exit;
} ?>

<div class="entry-post-navigation <?php echo esc_attr($select_post_navigation); ?>">
	<?php
	// 1. Identify the current post type (e.g., 'service' or 'post')
	$current_post_type = get_post_type();

	// --- PREVIOUS POST LOGIC ---
	$prev_post = get_previous_post();

	// If no older post exists, get the newest post of the SAME post type to loop back
	if (empty($prev_post)) {
		$last_posts = get_posts(array(
			'post_type'      => $current_post_type, // FIX: Stay in current post type
			'posts_per_page' => 1,
			'order'          => 'DESC',
			'post_status'    => 'publish'
		));
		if (! empty($last_posts)) {
			$prev_post = $last_posts[0];
		}
	}

	if (! empty($prev_post)) : ?>
		<div class="post-prev-link">
			<?php if (has_post_thumbnail($prev_post->ID)) :
				$url = get_the_post_thumbnail_url($prev_post->ID, 'full'); ?>
				<a href="<?php echo get_permalink($prev_post->ID); ?>" style="background-image:url(<?php echo esc_url($url); ?>);" class="prev-post-bgimg"></a>
			<?php endif; ?>

			<div class="nav-title-wrap">
				<p><a href="<?php echo get_permalink($prev_post->ID); ?>" title="<?php echo esc_attr(get_the_title($prev_post->ID)); ?>"><?php esc_html_e('Previous', 'quizora'); ?></a></p>
				<span class="zmdi zmdi-long-arrow-left zmdi-hc-fw"></span>
				<h3>
					<a href="<?php echo get_permalink($prev_post->ID); ?>" title="<?php echo esc_attr(get_the_title($prev_post->ID)); ?>">
						<?php echo (get_the_title($prev_post->ID) == '') ? esc_html__('Previous Post', 'quizora') : esc_html(get_the_title($prev_post->ID)); ?>
					</a>
				</h3>
			</div>
		</div>
	<?php endif; ?>

	<?php
	// --- NEXT POST LOGIC ---
	$next_post = get_next_post();

	// If no newer post exists, get the oldest post of the SAME post type to start over
	if (empty($next_post)) {
		$first_posts = get_posts(array(
			'post_type'      => $current_post_type, // FIX: Stay in current post type
			'posts_per_page' => 1,
			'order'          => 'ASC',
			'post_status'    => 'publish'
		));
		if (! empty($first_posts)) {
			$next_post = $first_posts[0];
		}
	}

	if (! empty($next_post)) : ?>
		<div class="post-next-link">
			<?php if (has_post_thumbnail($next_post->ID)) :
				$url = get_the_post_thumbnail_url($next_post->ID, 'full'); ?>
				<a href="<?php echo get_permalink($next_post->ID); ?>" style="background-image:url(<?php echo esc_url($url); ?>);" class="next-post-bgimg"></a>
			<?php endif; ?>

			<div class="nav-title-wrap">
				<p><a href="<?php echo get_permalink($next_post->ID); ?>" title="<?php echo esc_attr(get_the_title($next_post->ID)); ?>"><?php esc_html_e('Next', 'quizora'); ?></a></p>
				<span class="zmdi zmdi-long-arrow-right zmdi-hc-fw"></span>
				<h3>
					<a href="<?php echo get_permalink($next_post->ID); ?>" title="<?php echo esc_attr(get_the_title($next_post->ID)); ?>">
						<?php echo (get_the_title($next_post->ID) == '') ? esc_html__('Next Post', 'quizora') : esc_html(get_the_title($next_post->ID)); ?>
					</a>
				</h3>
			</div>
		</div>
	<?php endif; ?>
</div>