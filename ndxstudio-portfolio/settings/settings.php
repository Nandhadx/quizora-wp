<?php

require_once NDXSTUDIO_PLUGIN_PATH . 'settings/settings-utils.php';


function ndxstudio_settings_options() {

	$tabs = array (
		'general'   => array (
			'label' => esc_html__('General','ndxstudio-portfolio'),
			'path' => NDXSTUDIO_PLUGIN_PATH . 'settings/settings-general-utils.php'
		),
		'label'     =>  array (
			'label' => esc_html__('Labels','ndxstudio-portfolio'),
			'path' => NDXSTUDIO_PLUGIN_PATH . 'settings/settings-label-utils.php'
		),
		'permalink' =>  array (
			'label' => esc_html__('Permalink','ndxstudio-portfolio'),
			'path' => NDXSTUDIO_PLUGIN_PATH . 'settings/settings-permalink-utils.php'
		),
		'archives' =>  array (
			'label' => esc_html__('Archives','ndxstudio-portfolio'),
			'path' => NDXSTUDIO_PLUGIN_PATH . 'settings/settings-archives-utils.php'
		),
	);

	$tabs = apply_filters( 'ndxstudio_settings', $tabs );

	$current = isset( $_GET['parenttab'] ) ? ndxstudio_sanitize_fields($_GET['parenttab']) : 'general';

	ndxstudio_get_settings_submenus($current, $tabs);
	ndxstudio_get_settings_tab($current, $tabs);

}

function ndxstudio_get_settings_submenus($current, $tabs) {

    echo '<h2 class="ndxstudio-custom-nav nav-tab-wrapper">';
		foreach( $tabs as $key => $tab ) {
			$class = ( $key == $current ) ? 'nav-tab-active' : '';
			echo '<a class="nav-tab '.esc_attr( $class ).'" href="?post_type=ndxstudio_listings&page=ndxstudio-settings-options&parenttab='.esc_attr( $key ).'">'.esc_html( $tab['label'] ).'</a>';
		}
    echo '</h2>';

}

function ndxstudio_get_settings_tab($current, $tabs) {
	require_once $tabs[$current]['path'];
}

?>