<?php
/**
 * Recommends plugins for use with the theme via the TGMA Script
 *
 * @package Quizora WordPress theme
 */

function quizora_tgmpa_plugins_register() {

	// Get array of recommended plugins.

	$plugins_list = array(

		array(
			'name' => esc_html__('Quizora Plus', 'quizora'),
			'slug' => 'quizora-plus',
			'source' => QUIZORA_MODULE_DIR . '/plugins/quizora-plus.rar',
			'required' => true,
			'version' => '1.0.0',
			'force_activation' => false,
			'force_deactivation' => false,
		),
		array(
			'name' => esc_html__('Quizora Pro', 'quizora'),
			'slug' => 'quizora-pro',
			'source' => QUIZORA_MODULE_DIR . '/plugins/quizora-pro.rar',
			'required' => true,
			'version' => '1.0.0',
			'force_activation' => false,
			'force_deactivation' => false,
		),
		array(
			'name' => esc_html__('Elementor', 'quizora'),
			'slug' => 'elementor',
			'required' => true,
		),
		array(
			'name' => esc_html__('Ndxstudio Elementor Addon', 'quizora'),
			'slug' => 'ndxstudio-elementor-addon',
			'source' => QUIZORA_MODULE_DIR . '/plugins/ndxstudio-elementor-addon.rar',
			'required' => true,
			'version' => '1.0.0',
			'force_activation' => false,
			'force_deactivation' => false,
		),
		array(
			'name' => esc_html__('Ndxstudio Portfolio', 'quizora'),
			'slug' => 'ndxstudio-portfolio',
			'source' => QUIZORA_MODULE_DIR . '/plugins/ndxstudio-portfolio.rar',
			'required' => true,
			'version' => '1.0.0',
			'force_activation' => false,
			'force_deactivation' => false,
		),
		array(
			'name' => esc_html__('Contact Form 7', 'quizora'),
			'slug' => 'contact-form-7',
			'required' => true,
		),
		array(
			'name' => esc_html__('One Click Demo Import', 'quizora'),
			'slug' => 'one-click-demo-import',
			'required' => true,
		)
	);

    $plugins = apply_filters('quizora_required_plugins_list', $plugins_list);

	// Register notice
	tgmpa( $plugins, array(
		'id'           => 'quizora_theme',
		'domain'       => 'quizora',
		'menu'         => 'install-required-plugins',
		'has_notices'  => true,
		'is_automatic' => true,
		'dismissable'  => true,
	) );

}
add_action( 'tgmpa_register', 'quizora_tgmpa_plugins_register' );