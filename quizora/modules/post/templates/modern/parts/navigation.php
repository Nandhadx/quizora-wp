<?php if (! defined('ABSPATH')) {
	exit;
} ?>
<div class="entry-post-navigation <?php echo esc_attr($select_post_navigation); ?>">
	<?php
	if (! is_attachment()) :
		// 1. Get current post type
		$current_post_type = get_post_type();

		// --- PREVIOUS POST LOGIC ---
		$prev_post = get_previous_post();

		// If no previous post, loop to the latest post of this post type
		if (empty($prev_post)) {
			$last_posts = get_posts(array(
				'post_type'      => $current_post_type,
				'posts_per_page' => 1,
				'order'          => 'DESC'
			));
			if (! empty($last_posts)) {
				$prev_post = $last_posts[0];
			}
		}

		if (!empty($prev_post)): ?>
			<div class="post-prev-link">
				<?php
				if (has_post_thumbnail($prev_post->ID)):
					$url = get_the_post_thumbnail_url($prev_post->ID, 'full');
					$entry_bg = "style=background-image:url(" . esc_url($url) . ")"; ?>
					<a href="<?php echo  esc_url( get_permalink( $prev_post->ID ) ); ?>" <?php echo wp_kses_post( $entry_bg ); ?> class="prev-post-bgimg"></a>
				<?php endif; ?>

				<div class="nav-title-wrap">
					<p><a href="<?php echo  esc_url( get_permalink( $prev_post->ID ) ); ?>"><?php esc_html_e('Previous', 'quizora'); ?></a></p>
					<span class="zmdi zmdi-long-arrow-left zmdi-hc-fw"></span>
					<h3>
						<a href="<?php echo  esc_url( get_permalink( $prev_post->ID ) ); ?>">
							<?php echo (get_the_title($prev_post->ID) == '') ? esc_html__('Previous Post', 'quizora') : esc_html(get_the_title($prev_post->ID)); ?>
						</a>
					</h3>
				</div>
			</div>
		<?php endif;

		// --- NEXT POST LOGIC ---
		$next_post = get_next_post();

		// If no next post, loop back to the oldest post of this post type
		if (empty($next_post)) {
			$first_posts = get_posts(array(
				'post_type'      => $current_post_type,
				'posts_per_page' => 1,
				'order'          => 'ASC'
			));
			if (! empty($first_posts)) {
				$next_post = $first_posts[0];
			}
		}

		if (!empty($next_post)): ?>
			<div class="post-next-link">
				<?php
				if (has_post_thumbnail($next_post->ID)):
					$url = get_the_post_thumbnail_url($next_post->ID, 'full');
					$entry_bg = "style=background-image:url(" . esc_url($url) . ")"; ?>
					<a href="<?php echo  esc_url( get_permalink( $next_post->ID ) ); ?>" <?php echo wp_kses_post( $entry_bg ); ?> class="next-post-bgimg"></a>
				<?php endif; ?>

				<div class="nav-title-wrap">
					<p><a href="<?php echo  esc_url( get_permalink( $next_post->ID ) ); ?>"><?php esc_html_e('Next', 'quizora'); ?></a></p>
					<span class="zmdi zmdi-long-arrow-right zmdi-hc-fw"></span>
					<h3>
						<a href="<?php echo  esc_url( get_permalink( $next_post->ID ) ); ?>">
							<?php echo (get_the_title($next_post->ID) == '') ? esc_html__('Next Post', 'quizora') : esc_html(get_the_title($next_post->ID)); ?>
						</a>
					</h3>
				</div>
			</div>
	<?php endif;

	endif; ?>
</div>