<?php

/*
* Update Summary - Options Filter
*/

if( ! function_exists( 'quizora_shop_woo_single_summary_options_bn_render' ) ) {
	function quizora_shop_woo_single_summary_options_bn_render( $options ) {

		$options['buy_now'] = esc_html__('Summary Buy Now', 'quizora-pro');
		return $options;

	}
	add_filter( 'quizora_shop_woo_single_summary_options', 'quizora_shop_woo_single_summary_options_bn_render', 10, 1 );

}

/*
* Update Summary - Styles Filter
*/

if( ! function_exists( 'quizora_shop_woo_single_summary_styles_bn_render' ) ) {
	function quizora_shop_woo_single_summary_styles_bn_render( $styles ) {

		array_push( $styles, 'ndxstudio-shop-buy-now' );
		return $styles;

	}
	add_filter( 'quizora_shop_woo_single_summary_styles', 'quizora_shop_woo_single_summary_styles_bn_render', 10, 1 );

}

/*
* Update Summary - Scripts Filter
*/

if( ! function_exists( 'quizora_shop_woo_single_summary_scripts_bn_render' ) ) {
	function quizora_shop_woo_single_summary_scripts_bn_render( $scripts ) {

		array_push( $scripts, 'ndxstudio-shop-buy-now' );
		return $scripts;

	}
	add_filter( 'quizora_shop_woo_single_summary_scripts', 'quizora_shop_woo_single_summary_scripts_bn_render', 10, 1 );

}