<?php if ( ! defined( 'ABSPATH' ) ) { exit; } ?>

<!-- Entry Social Share -->
<div class="entry-social-share"><?php
	$output = '<div class="share">';

		$title = get_the_title( $post_ID );
		$title = urlencode($title);

		$link = get_permalink( $post_ID );
		$link = rawurlencode( $link );

		$output .= '<i class="ndxstudioicon-share-alt-square"></i>';
		$output .= '<ul class="ndxstudio-share-list">';
			$output .= '<li><a href="http://www.facebook.com/sharer.php?u='.esc_attr($link).'&amp;t='.esc_attr($title).'" class="ndxstudioicon-facebook" target="_blank"><span class="screen-reader-text">Share on Facebook</span></a></li>';
			$output .= '<li><a href="http://twitter.com/share?text='.esc_attr($title).'&amp;url='.esc_attr($link).'" class="ndxstudio-icon-ext-x-icon" target="_blank"><span class="screen-reader-text">Share on Twitter</span></a></li>';
			$output .= '<li><a href="http://plus.google.com/share?url='.esc_attr($link).'" class="ndxstudioicon-google" target="_blank"><span class="screen-reader-text">Share on Google+</span></a></li>';
			$output .= '<li><a href="http://pinterest.com/pin/create/button/?url='.esc_attr($link).'&media='.get_the_post_thumbnail_url($post_ID, 'full').'" class="ndxstudioicon-pinterest" target="_blank"><span class="screen-reader-text">Share on Pinterest</span></a></li>';
			$output .= '<li><a href="mailto:?subject=I%20wanted%20to%20share%20this%20article%20with%20you&body='.esc_attr($link).'" class="ndxstudioicon-envelope" target="_blank"><span class="screen-reader-text">Share by Email</span></a>';
		$output .= '</ul>';

	$output .= '</div>';
	echo quizora_html_output($output); ?></div><!-- Entry Social Share -->