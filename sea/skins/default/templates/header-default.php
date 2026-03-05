<?php
/**
 * The template to display default site header
 *
 * @package SEA
 * @since SEA 1.0
 */

$sea_header_css   = '';
$sea_header_image = get_header_image();
$sea_header_video = sea_get_header_video();
if ( ! empty( $sea_header_image ) && sea_trx_addons_featured_image_override( sea_is_singular() || sea_storage_isset( 'blog_archive' ) || is_category() ) ) {
	$sea_header_image = sea_get_current_mode_image( $sea_header_image );
}
?><header class="top_panel top_panel_default
	<?php
	echo ! empty( $sea_header_image ) || ! empty( $sea_header_video ) ? ' with_bg_image' : ' without_bg_image';
	if ( '' != $sea_header_video ) {
		echo ' with_bg_video';
	}
	if ( '' != $sea_header_image ) {
		echo ' ' . esc_attr( sea_add_inline_css_class( 'background-image: url(' . esc_url( $sea_header_image ) . ');' ) );
	}
	if ( sea_is_singular() && has_post_thumbnail() ) {
		echo ' with_featured_image';
	}
	?>
">
	<?php

	// Background video
	if ( ! empty( $sea_header_video ) ) {
		get_template_part( apply_filters( 'sea_filter_get_template_part', 'templates/header-video' ) );
	}

	// Main menu
	get_template_part( apply_filters( 'sea_filter_get_template_part', 'templates/header-navi' ) );

	// Page title and breadcrumbs area
	if ( ! sea_is_single() ) {
		get_template_part( apply_filters( 'sea_filter_get_template_part', 'templates/header-title' ) );
	}
	?>
</header>
