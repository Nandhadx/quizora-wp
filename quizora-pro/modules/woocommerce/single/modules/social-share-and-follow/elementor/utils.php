<?php

/*
* Update Summary Options Filter
*/

if( ! function_exists( 'quizora_shop_woo_single_summary_options_ssf_render' ) ) {
	function quizora_shop_woo_single_summary_options_ssf_render( $options ) {

		$options['share_follow'] = esc_html__('Summary Share / Follow', 'quizora-pro');
		return $options;

	}
	add_filter( 'quizora_shop_woo_single_summary_options', 'quizora_shop_woo_single_summary_options_ssf_render', 10, 1 );

}


/*
* Update Summary - Styles Filter
*/

if( ! function_exists( 'quizora_shop_woo_single_summary_styles_ssf_render' ) ) {
	function quizora_shop_woo_single_summary_styles_ssf_render( $styles ) {

		array_push( $styles, 'ndxstudio-shop-social-share-and-follow' );
		return $styles;

	}
	add_filter( 'quizora_shop_woo_single_summary_styles', 'quizora_shop_woo_single_summary_styles_ssf_render', 10, 1 );

}
