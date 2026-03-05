<?php
/**
 * Required plugins
 *
 * @package SEA
 * @since SEA 1.76.0
 */

// THEME-SUPPORTED PLUGINS
// If plugin not need - remove its settings from next array
//----------------------------------------------------------
if ( ! function_exists( 'sea_skin_required_plugins' ) ) {
	add_action( 'after_setup_theme', 'sea_skin_required_plugins', -1 );
	function sea_skin_required_plugins() {
		$sea_theme_required_plugins_groups = array(
			'core'          => esc_html__( 'Core', 'sea' ),
			'page_builders' => esc_html__( 'Page Builders', 'sea' ),
			'ecommerce'     => esc_html__( 'E-Commerce & Donations', 'sea' ),
			'socials'       => esc_html__( 'Socials and Communities', 'sea' ),
			'events'        => esc_html__( 'Events and Appointments', 'sea' ),
			'content'       => esc_html__( 'Content', 'sea' ),
			'other'         => esc_html__( 'Other', 'sea' ),
		);
		$sea_theme_required_plugins        = array(
			// Core
			'trx_addons'                 => array(
				'title'       => esc_html__( 'ThemeREX Addons', 'sea' ),
				'description' => esc_html__( "Will allow you to install recommended plugins, demo content, and improve the theme's functionality overall with multiple theme options", 'sea' ),
				'required'    => true, // Check this plugin in the list on load Theme Dashboard
				'logo'        => 'trx_addons.png',
				'group'       => $sea_theme_required_plugins_groups['core'],
			),
			// Page Builders
			'elementor'                  => array(
				'title'       => esc_html__( 'Elementor', 'sea' ),
				'description' => esc_html__( "Is a beautiful PageBuilder, even the free version of which allows you to create great pages using a variety of modules.", 'sea' ),
				'required'    => false, // Leave this plugin unchecked on load Theme Dashboard
				'logo'        => 'elementor.png',
				'group'       => $sea_theme_required_plugins_groups['page_builders'],
			),
			'gutenberg'                  => array(
				'title'       => esc_html__( 'Gutenberg', 'sea' ),
				'description' => esc_html__( "It's a posts editor coming in place of the classic TinyMCE. Can be installed and used in parallel with Elementor", 'sea' ),
				'required'    => false,
				'install'     => false, // Do not offer installation of the plugin in the Theme Dashboard and TGMPA
				'logo'        => 'gutenberg.png',
				'group'       => $sea_theme_required_plugins_groups['page_builders'],
			),
			// Events
			'the-events-calendar'        => array(
				'title'       => esc_html__( 'The Events Calendar', 'sea' ),
				'description' => '',
				'required'    => false,
				'logo'        => 'the-events-calendar.png',
				'group'       => $sea_theme_required_plugins_groups['events'],
			),
			'event-tickets'              => array(
				'title'       => esc_html__( 'Event Tickets', 'sea' ),
				'description' => '',
				'required'    => false,
				'logo'        => 'event-tickets.png',
				'group'       => $sea_theme_required_plugins_groups['events'],
			),
			// E-Commerce & Donations
			'give'                       => array(
				'title'       => esc_html__( 'Give', 'sea' ),
				'description' => '',
				'required'    => false,
				'logo'        => 'give.png',
				'group'       => $sea_theme_required_plugins_groups['ecommerce'],
			),
			// Content
			'sitepress-multilingual-cms' => array(
				'title'       => esc_html__( 'WPML - Sitepress Multilingual CMS', 'sea' ),
				'description' => esc_html__( "Allows you to make your website multilingual", 'sea' ),
				'required'    => false,
				'install'     => false, // Do not offer installation of the plugin in the Theme Dashboard and TGMPA
				'logo'        => 'sitepress-multilingual-cms.png',
				'group'       => $sea_theme_required_plugins_groups['content'],
			),
			'metform'                    => array(
				'title'       => esc_html__( 'MetForm', 'sea' ),
				'description' => esc_html__( "Contact Form, Survey, Quiz, & Custom Form Builder for Elementor", 'sea' ),
				'required'    => false,
				'logo'        => 'metform.png',
				'group'       => $sea_theme_required_plugins_groups['content'],
			),
			'woocommerce'                => array(
				'title'       => esc_html__( 'WooCommerce', 'sea' ),
				'description' => esc_html__( "Connect the store to your website and start selling now", 'sea' ),
				'required'    => false,
				'install'     => false, // Do not offer installation of the plugin in the Theme Dashboard and TGMPA
				'logo'        => 'woocommerce.png',
				'group'       => $sea_theme_required_plugins_groups['ecommerce'],
			),
			// Other
			'trx_updater'                => array(
				'title'       => esc_html__( 'ThemeREX Updater', 'sea' ),
				'description' => esc_html__( "Update theme and theme-specific plugins from developer's upgrade server.", 'sea' ),
				'required'    => false,
				'logo'        => 'trx_updater.png',
				'group'       => $sea_theme_required_plugins_groups['other'],
			)
		);

		if ( SEA_THEME_FREE ) {
			unset( $sea_theme_required_plugins['sitepress-multilingual-cms'] );
			unset( $sea_theme_required_plugins['trx_updater'] );
		}

		// Add plugins list to the global storage
		sea_storage_set( 'required_plugins', $sea_theme_required_plugins );
	}
}
