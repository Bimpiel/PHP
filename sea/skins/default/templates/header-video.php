<?php
/**
 * The template to display the background video in the header
 *
 * @package SEA
 * @since SEA 1.0.14
 */
$sea_header_video = sea_get_header_video();
$sea_embed_video  = '';
if ( ! empty( $sea_header_video ) && ! sea_is_from_uploads( $sea_header_video ) ) {
	if ( sea_is_youtube_url( $sea_header_video ) && preg_match( '/[=\/]([^=\/]*)$/', $sea_header_video, $matches ) && ! empty( $matches[1] ) ) {
		?><div id="background_video" data-youtube-code="<?php echo esc_attr( $matches[1] ); ?>"></div>
		<?php
	} else {
		?>
		<div id="background_video"><?php sea_show_layout( sea_get_embed_video( $sea_header_video ) ); ?></div>
		<?php
	}
}