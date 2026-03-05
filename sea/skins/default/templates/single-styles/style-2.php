<?php
/**
 * The "Style 2" template to display the post header of the single post or attachment:
 * featured image and title placed in the post header
 *
 * @package SEA
 * @since SEA 1.75.0
 */

if ( apply_filters( 'sea_filter_single_post_header', sea_is_singular( 'post' ) || sea_is_singular( 'attachment' ) ) ) {
	$sea_post_format = str_replace( 'post-format-', '', get_post_format() );

	// Featured image
	ob_start();
	sea_show_post_featured_image( array(
		'thumb_bg'  => true,
	) );
	$sea_post_header = ob_get_contents();
	ob_end_clean();

	$sea_with_featured_image = sea_is_with_featured_image( $sea_post_header );

	// Post title and meta
	ob_start();
	sea_show_post_title_and_meta( array(
										'content_wrap'  => true,
										'share_type'    => 'list',
										'show_labels'   => true,
										'author_avatar' => false,
										'add_spaces'    => false,
										'cat_sep' 	    => false,
										)
									);
	$sea_post_header .= ob_get_contents();
	ob_end_clean();

	if ( strpos( $sea_post_header, 'post_featured' ) !== false
		|| strpos( $sea_post_header, 'post_title' ) !== false
		|| strpos( $sea_post_header, 'post_meta' ) !== false
	) {
		?>
		<div class="post_header_wrap post_header_wrap_in_header post_header_wrap_style_<?php
			echo esc_attr( sea_get_theme_option( 'single_style' ) );
			if ( $sea_with_featured_image ) {
				echo ' with_featured_image';
			}
		?>">
			<?php
			do_action( 'sea_action_before_post_header' );
			sea_show_layout( $sea_post_header );
			do_action( 'sea_action_after_post_header' );
			?>
		</div>
		<?php
	}
}
