<?php

/*
* Update Summary - Options Filter
*/

if( ! function_exists( 'quizora_shop_woo_single_summary_button_options_sg_render' ) ) {
	function quizora_shop_woo_single_summary_button_options_sg_render( $options ) {

		$options['sizeguide'] = esc_html__('Button Size Guide', 'quizora-pro');
		return $options;

	}
	add_filter( 'quizora_shop_woo_single_summary_button_options', 'quizora_shop_woo_single_summary_button_options_sg_render', 10, 1 );

}

/*
* Update Summary - Styles Filter
*/

if( ! function_exists( 'quizora_shop_woo_single_summary_styles_sg_render' ) ) {
	function quizora_shop_woo_single_summary_styles_sg_render( $styles ) {

		array_push( $styles, 'swiper' );
		array_push( $styles, 'ndxstudio-shop-size-guide' );
		return $styles;

	}
	add_filter( 'quizora_shop_woo_single_summary_styles', 'quizora_shop_woo_single_summary_styles_sg_render', 10, 1 );

}

/*
* Update Summary - Scripts Filter
*/

if( ! function_exists( 'quizora_shop_woo_single_summary_scripts_sg_render' ) ) {
	function quizora_shop_woo_single_summary_scripts_sg_render( $scripts ) {

		array_push( $scripts, 'size-jquery-swiper' );
		array_push( $scripts, 'ndxstudio-shop-size-guide' );
		return $scripts;

	}
	add_filter( 'quizora_shop_woo_single_summary_scripts', 'quizora_shop_woo_single_summary_scripts_sg_render', 10, 1 );

}