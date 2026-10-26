<?php if ( ! defined( 'ABSPATH' ) ) { exit; } ?>

<?php
if(  ! post_password_required() && ( comments_open() || get_comments_number() ) ) { ?>
	<!-- Entry Comment -->
		<div class="single-entry-comments">
		<div class="comment-wrap"><?php
			comments_popup_link(
				esc_html__('No Comments', 'quizora'),
				esc_html__('1 Comment', 'quizora'),
				esc_html__('% Comments', 'quizora'),
				'',
				esc_html__('Comments Off', 'quizora')
			); ?>
		</div>
	</div><!-- Entry Comment --><?php
}
?>