<?php
/**
 * The template to display custom header from the ThemeREX Addons Layouts
 *
 * @package SEA
 * @since SEA 1.0.06
 */

$sea_header_css   = '';
$sea_header_image = get_header_image();
if ( ! empty( $sea_header_image ) && sea_trx_addons_featured_image_override( sea_is_singular() || sea_storage_isset( 'blog_archive' ) || is_category() ) ) {
	$sea_header_image = sea_get_current_mode_image( $sea_header_image );
}

$sea_header_id = sea_get_custom_header_id();
$sea_header_meta = sea_get_custom_layout_meta( $sea_header_id );
if ( ! empty( $sea_header_meta['margin'] ) ) {
	sea_add_inline_css( sprintf( '.page_content_wrap{padding-top:%s}', esc_attr( sea_prepare_css_value( $sea_header_meta['margin'] ) ) ) );
	sea_storage_set( 'custom_header_margin', sea_prepare_css_value( $sea_header_meta['margin'] ) );
}

?><header class="top_panel top_panel_custom top_panel_custom_<?php echo esc_attr( $sea_header_id ); ?> top_panel_custom_<?php echo esc_attr( sanitize_title( get_the_title( $sea_header_id ) ) ); ?>
				<?php
				echo ! empty( $sea_header_image )
					? ' with_bg_image'
					: ' without_bg_image';
				if ( '' != $sea_header_image ) {
					echo ' ' . esc_attr( sea_add_inline_css_class( 'background-image: url(' . esc_url( $sea_header_image ) . ');' ) );
				}
				if ( sea_is_single() && has_post_thumbnail() ) {
					echo ' with_featured_image';
				}
				?>
">
	<?php

	// Custom header's layout
	do_action( 'sea_action_show_layout', $sea_header_id );

	?>
</header>
