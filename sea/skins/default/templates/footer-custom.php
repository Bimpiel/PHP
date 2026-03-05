<?php
/**
 * The template to display default site footer
 *
 * @package SEA
 * @since SEA 1.0.10
 */

$sea_footer_id = sea_get_custom_footer_id();
$sea_footer_meta = sea_get_custom_layout_meta( $sea_footer_id );
if ( ! empty( $sea_footer_meta['margin'] ) ) {
	sea_add_inline_css( sprintf( '.page_content_wrap{padding-bottom:%s}', esc_attr( sea_prepare_css_value( $sea_footer_meta['margin'] ) ) ) );
}
?>
<footer class="footer_wrap footer_custom footer_custom_<?php echo esc_attr( $sea_footer_id ); ?> footer_custom_<?php echo esc_attr( sanitize_title( get_the_title( $sea_footer_id ) ) ); ?>">
	<?php
	// Custom footer's layout
	do_action( 'sea_action_show_layout', $sea_footer_id );
	?>
</footer>