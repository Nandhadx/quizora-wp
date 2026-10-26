<?php
/*
 * Template Name: Portfolio Listings Single Page Template
 */
?>

<?php get_header('ndxstudio'); ?>
<section id="primary" class="content-full-width">

	<?php
	/**
	* ndxstudio_before_main_content hook.
	*/
	do_action( 'ndxstudio_before_main_content' );
	?>

		<?php
		/**
		* ndxstudio_before_content hook.
		*/
		do_action( 'ndxstudio_before_content' );
		?>

			<?php
			if( have_posts() ):
				while( have_posts() ):
				the_post();

					the_content();

				endwhile;
			endif;
			?>

		<?php
		/**
		* ndxstudio_after_content hook.
		*/
		do_action( 'ndxstudio_after_content' );
		?>

	<?php
	/**
	* ndxstudio_after_main_content hook.
	*/
	do_action( 'ndxstudio_after_main_content' );
	?>
</section>
<?php get_footer('ndxstudio'); ?>