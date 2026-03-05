<?php
/**
 * This file is NOT updated when the theme engine is updated
 * and contains features that affect all skins in the theme lineup.
 *
 * @package SEA
 * @since SEA 2.34.6
 */

if ( ! function_exists( 'sea_ai_assistant_type' ) ) {
	add_filter( 'trx_addons_filter_ai_assistant_type', 'sea_ai_assistant_type' );
	/**
	 * Set the type of AI Support Assistant to use.
	 *
	 * @since SEA 2.34.6
	 * 
	 * @hooked trx_addons_filter_ai_assistant_type
	 * 
	 * @param string $type  The type of AI Support Assistant to use: 'v1' for Qwery-based, 'v2' for Sea-based themes
	 *
	 * @return string  The modified type of AI Support Assistant to use
	 */
	function sea_ai_assistant_type( $type = 'v1') {
		return 'v2';
	}
}

/* ThemeREX Addons components
------------------------------------------------------------------------------- */
if ( ! function_exists( 'sea_skins_trx_addons_theme_specific_setup1' ) ) {
	add_action( 'after_setup_theme', 'sea_skins_trx_addons_theme_specific_setup1', 1 );
	function sea_skins_trx_addons_theme_specific_setup1() {
		if ( sea_exists_trx_addons() ) {
			add_filter( 'trx_addons_addons_list', 'sea_trx_addons_addons_list', 100 );
		}
	}
}

// Addons
if ( ! function_exists( 'sea_trx_addons_addons_list' ) ) {
	//Handler of the add_filter( 'trx_addons_addons_list', 'sea_trx_addons_addons_list', 100 );
	function sea_trx_addons_addons_list( $list = array() ) {
		// To do: Enable/Disable theme-specific addons via add/remove it in the list
		if ( is_array( $list ) ) {
			// List of the theme/skin required addons:
			// array(
			// 		'addon1-slug' => array( 'title' => "Title of the addon 1" ),
			// 		'addon2-slug' => array( 'title' => "Title of the addon 2" ),
			// 		...
			//      )
			$required_addons = array(
				'elementor-templates' => array( 'title' => esc_html__( 'Elementor Templates', 'sea' ) ),
				'elementor-widgets'   => array( 'title' => esc_html__( 'Elementor Widgets', 'sea' ) ),
				'expand-collapse'     => array( 'title' => esc_html__( 'Expand / Collapse', 'sea' ) ),
			);
			foreach( $required_addons as $k => $v ) {
				if ( ! isset( $list[ $k ] ) || ! is_array( $list[ $k ] ) ) {
					$list[ $k ] = $v;
				}
				$list[ $k ]['required'] = true;
			}
		}
		return $list;
	}
}