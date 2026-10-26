<?php

/*
* Update Summary - Options Filter
*/

if( ! function_exists( 'quizora_shop_woo_single_summary_options_chms_render' ) ) {
	function quizora_shop_woo_single_summary_options_chms_render( $options ) {

		$options['countdown'] = esc_html__('Summary Count Down', 'quizora-pro');
		return $options;

	}
	add_filter( 'quizora_shop_woo_single_summary_options', 'quizora_shop_woo_single_summary_options_chms_render', 10, 1 );

}

/*
* Update Summary - Styles Filter
*/

if( ! function_exists( 'quizora_shop_woo_single_summary_styles_chms_render' ) ) {
	function quizora_shop_woo_single_summary_styles_chms_render( $styles ) {

		array_push( $styles, 'ndxstudio-shop-coundown-timer' );
		return $styles;

	}
	add_filter( 'quizora_shop_woo_single_summary_styles', 'quizora_shop_woo_single_summary_styles_chms_render', 10, 1 );

}

/*
* Update Summary - Scripts Filter
*/

if( ! function_exists( 'quizora_shop_woo_single_summary_scripts_chms_render' ) ) {
	function quizora_shop_woo_single_summary_scripts_chms_render( $scripts ) {

		array_push( $scripts, 'jquery-downcount' );
		array_push( $scripts, 'ndxstudio-shop-coundown-timer' );
		return $scripts;

	}
	add_filter( 'quizora_shop_woo_single_summary_scripts', 'quizora_shop_woo_single_summary_scripts_chms_render', 10, 1 );

}