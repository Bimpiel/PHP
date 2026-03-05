<?php
/**
 * The template 'Style 2' to displaying related posts
 *
 * @package SEA
 * @since SEA 1.0
 */

$sea_link        = get_permalink();
$sea_post_format = get_post_format();
$sea_post_format = empty( $sea_post_format ) ? 'standard' : str_replace( 'post-format-', '', $sea_post_format );

?><div id="post-<?php the_ID(); ?>" <?php post_class( 'related_item post_format_' . esc_attr( $sea_post_format ) ); ?> data-post-id="<?php the_ID(); ?>">
	<?php
	sea_show_post_featured(
		array(
			'thumb_size' => apply_filters( 'sea_filter_related_thumb_size', sea_get_thumb_size(
				(int) sea_get_theme_option( 'related_posts' ) == 1 || (int) sea_get_theme_option( 'related_columns' ) == 1 ? 'full' : 'big' )
			),
		)
	);
	?>
	<div class="post_header entry-header">
		<?php
		if ( in_array( get_post_type(), array( 'post', 'attachment' ) ) ) {
			sea_show_post_meta(
				array(
					'components' => 'categories',
					'class'      => 'post_meta_categories',
				)
			);	
		}
		?>
		<h4 class="post_title entry-title"><a href="<?php echo esc_url( $sea_link ); ?>"><?php
			if ( '' == get_the_title() ) {
				esc_html_e( 'No title', 'sea' );
			} else {
				the_title();
			}
		?></a></h4>
		<?php
		if ( in_array( get_post_type(), array( 'post', 'attachment' ) ) ) {
			sea_show_post_meta(
				array(
					'components' => 'date, comments',
					'class'      => 'post_meta_info',
				)
			);	
		}
		?>
	</div>
</div>
