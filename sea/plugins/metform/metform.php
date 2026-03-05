<?php
/* MetForm support functions
------------------------------------------------------------------------------- */

// Theme init priorities:
// 9 - register other filters (for installer, etc.)
if ( ! function_exists( 'sea_metform_theme_setup9' ) ) {
	add_action( 'after_setup_theme', 'sea_metform_theme_setup9', 9 );
	function sea_metform_theme_setup9() {
		if ( is_admin() ) {
			add_filter( 'sea_filter_tgmpa_required_plugins', 'sea_metform_tgmpa_required_plugins' );
			add_filter( 'sea_filter_theme_plugins', 'sea_metform_theme_plugins' );
		}
	}
}

// Filter to add in the required plugins list
if ( ! function_exists( 'sea_metform_tgmpa_required_plugins' ) ) {
	//Handler of the add_filter('sea_filter_tgmpa_required_plugins',	'sea_metform_tgmpa_required_plugins');
	function sea_metform_tgmpa_required_plugins( $list = array() ) {
		if ( sea_storage_isset( 'required_plugins', 'metform' ) && sea_storage_get_array( 'required_plugins', 'metform', 'install' ) !== false ) {
			$list[] = array(
				'name'     => sea_storage_get_array( 'required_plugins', 'metform', 'title' ),
				'slug'     => 'metform',
				'required' => false,
			);
		}
		return $list;
	}
}

// Filter theme-supported plugins list
if ( ! function_exists( 'sea_metform_theme_plugins' ) ) {
	//Handler of the add_filter( 'sea_filter_theme_plugins', 'sea_metform_theme_plugins' );
	function sea_metform_theme_plugins( $list = array() ) {
		return sea_add_group_and_logo_to_slave( $list, 'metform', 'metform-' );
	}
}



// Check if a plugin is installed and activated
if ( ! function_exists( 'sea_exists_metform' ) ) {
	function sea_exists_metform() {
		return class_exists( 'MetForm\Plugin' );
	}
}
