<?php if (! defined('ABSPATH')) {
	exit;
} ?>
<div class="entry-post-navigation <?php echo esc_attr($select_post_navigation); ?>">
	<?php
	if (! is_attachment()) :

		$prev_post = get_previous_post();

		// If no previous post, fetch the literal last post (Looping to end)
		if (empty($prev_post)) {
			$last_post_args = array(
				'posts_per_page' => 1,
				'order'          => 'DESC',
				'post_status'    => 'publish'
			);
			$last_post_query = get_posts($last_post_args);
			if (!empty($last_post_query)) {
				$prev_post = $last_post_query[0];
			}
		}

		if (!empty($prev_post)): ?>
			<div class="post-prev-link">
				<?php if (has_post_thumbnail($prev_post->ID)):
					$url = get_the_post_thumbnail_url($prev_post->ID, 'full'); ?>
					<a href="<?php echo get_permalink($prev_post->ID); ?>" style="background-image:url(<?php echo esc_url($url); ?>)" class="prev-post-bgimg"></a>
				<?php endif; ?>

				<div class="nav-title-wrap">
					<p><a href="<?php echo get_permalink($prev_post->ID); ?>"><?php esc_html_e('Previous', 'quizora-pro'); ?></a></p>
				</div>
			</div>
		<?php endif;


		$next_post = get_next_post();

		// If no next post, fetch the literal first post (Looping to start)
		if (empty($next_post)) {
			$first_post_args = array(
				'posts_per_page' => 1,
				'order'          => 'ASC',
				'post_status'    => 'publish'
			);
			$first_post_query = get_posts($first_post_args);
			if (!empty($first_post_query)) {
				$next_post = $first_post_query[0];
			}
		}

		if (!empty($next_post)): ?>
			<div class="post-next-link">
				<?php if (has_post_thumbnail($next_post->ID)):
					$url = get_the_post_thumbnail_url($next_post->ID, 'full'); ?>
					<a href="<?php echo get_permalink($next_post->ID); ?>" style="background-image:url(<?php echo esc_url($url); ?>)" class="next-post-bgimg"></a>
				<?php endif; ?>

				<div class="nav-title-wrap">
					<p><a href="<?php echo get_permalink($next_post->ID); ?>"><?php esc_html_e('Next', 'quizora-pro'); ?></a></p>
				</div>
			</div>
	<?php endif;

	endif; ?>
</div>