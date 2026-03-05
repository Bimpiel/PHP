<?php
/**
 * Generate custom CSS for theme hovers
 *
 * @package SEA
 * @since SEA 1.0
 */

// Theme init priorities:
// 3 - add/remove Theme Options elements
if ( ! function_exists( 'sea_hovers_theme_setup3' ) ) {
	add_action( 'after_setup_theme', 'sea_hovers_theme_setup3', 3 );
	function sea_hovers_theme_setup3() {
		// Add 'Image hover' option
		sea_storage_set_array_after(
			'options', 'general_misc_info', array(
				'image_hover'  => array(
					'title'    => esc_html__( "Image hover", 'sea' ),
					'desc'     => wp_kses_data( __( 'Select a hover effect for theme images', 'sea' ) ),
					'std'      => 'default',
					'options'  => sea_get_list_hovers(),
					'type'     => 'select',
				),
			)
		);
	}
}

// Theme init priorities:
// 9 - register other filters (for installer, etc.)
if ( ! function_exists( 'sea_hovers_theme_setup9' ) ) {
	add_action( 'after_setup_theme', 'sea_hovers_theme_setup9', 9 );
	function sea_hovers_theme_setup9() {
		add_action( 'wp_enqueue_scripts', 'sea_hovers_frontend_styles', 1100 );       // Priority 1100 -  after theme/skin styles (1050)
		add_filter( 'sea_filter_merge_styles', 'sea_hovers_merge_styles' );
		add_action( 'sea_action_add_hover_icons','sea_hovers_add_icons', 10, 2 );
	}
}

// Enqueue styles for frontend
if ( ! function_exists( 'sea_hovers_frontend_styles' ) ) {
	//Handler of the add_action( 'wp_enqueue_scripts', 'sea_hovers_frontend_styles', 1100 );
	function sea_hovers_frontend_styles() {
		if ( sea_is_on( sea_get_theme_option( 'debug_mode' ) ) ) {
			$sea_url = sea_get_file_url( 'theme-specific/theme-hovers/theme-hovers.css' );
			if ( '' != $sea_url ) {
				wp_enqueue_style( 'sea-hovers', $sea_url, array(), null );
			}
		}
	}
}

// Merge hover effects into single css
if ( ! function_exists( 'sea_hovers_merge_styles' ) ) {
	//Handler of the add_filter( 'sea_filter_merge_styles', 'sea_hovers_merge_styles' );
	function sea_hovers_merge_styles( $list ) {
		$list[ 'theme-specific/theme-hovers/theme-hovers.css' ] = true;
		return $list;
	}
}

// Add hover icons on the featured image
if ( ! function_exists( 'sea_hovers_add_icons' ) ) {
	//Handler of the add_action( 'sea_action_add_hover_icons','sea_hovers_add_icons', 10, 2 );
	function sea_hovers_add_icons( $hover, $args = array() ) {

		// Additional parameters
		$args = array_merge(
			array(
				'cat'        => '',
				'image'      => null,
				'no_links'   => false,
				'link'       => '',
				'post_info'  => '',
				'meta_parts' => ''
			), $args
		);

		$post_link = empty( $args['no_links'] )
						? ( ! empty( $args['link'] )
							? $args['link']
							: apply_filters( 'sea_filter_get_post_link', get_permalink() )
							)
						: '';
		$no_link   = 'javascript:void(0)';
		$target    = ! empty( $post_link ) && sea_is_external_url( $post_link ) && function_exists( 'sea_external_links_target' ) ? sea_external_links_target() : '';

		if ( 'default' == $hover ) {
			// Hover style 'Default'
			if ( ! empty( $args['post_info'] ) ) {
				sea_show_layout( $args['post_info'] );
			}
			?>
			<a href="<?php echo ! empty( $post_link ) ? esc_url( $post_link ) : $no_link; ?>" <?php sea_show_layout( $target ); ?> aria-hidden="true" class="cover-link"></a>
			<?php

		} elseif ( 'dots' == $hover ) {
			// Hover style 'Dots'
			if ( ! empty( $args['post_info'] ) ) {
				sea_show_layout( $args['post_info'] );
			}
			?>
			<a href="<?php echo ! empty( $post_link ) ? esc_url( $post_link ) : $no_link; ?>" <?php sea_show_layout( $target ); ?> aria-hidden="true" class="icons"><span></span><span></span><span></span></a>
			<?php

		} else {

			do_action( 'sea_action_custom_hover_icons', $args, $hover );

			if ( ! empty( $args['post_info'] ) ) {
				sea_show_layout( $args['post_info'] );
			}
			if ( ! empty( $post_link ) ) {
				?>
				<a href="<?php echo esc_url( $post_link ); ?>" <?php sea_show_layout( $target ); ?> aria-hidden="true" class="icons"></a>
				<?php
			}
		}
	}
}
