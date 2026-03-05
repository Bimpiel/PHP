<?php
/**
 * The Classic template to display the content
 *
 * Used for index/archive/search.
 *
 * @package SEA
 * @since SEA 1.0
 */

$sea_template_args = get_query_var( 'sea_template_args' );

if ( is_array( $sea_template_args ) ) {
	$sea_columns       = empty( $sea_template_args['columns'] ) ? 1 : max( 1, $sea_template_args['columns'] );
	$sea_blog_style    = array( $sea_template_args['type'], $sea_columns );
	$sea_columns_class = sea_get_column_class( 1, $sea_columns, ! empty( $sea_template_args['columns_tablet']) ? $sea_template_args['columns_tablet'] : '', ! empty($sea_template_args['columns_mobile']) ? $sea_template_args['columns_mobile'] : '' );
} else {
	$sea_template_args = array();
	$sea_blog_style    = explode( '_', sea_get_theme_option( 'blog_style' ) );
	$sea_columns       = empty( $sea_blog_style[1] ) ? 1 : max( 1, $sea_blog_style[1] );
	$sea_columns_class = sea_get_column_class( 1, $sea_columns );
}
$sea_expanded   = ! sea_sidebar_present() && sea_get_theme_option( 'expand_content' ) == 'expand';

$sea_post_format = get_post_format();
$sea_post_format = empty( $sea_post_format ) ? 'standard' : str_replace( 'post-format-', '', $sea_post_format );

?><div class="<?php
	if ( ! empty( $sea_template_args['slider'] ) ) {
		echo ' slider-slide swiper-slide';
	} else {
		echo ( sea_is_blog_style_use_masonry( $sea_blog_style[0] )
			? 'masonry_item masonry_item-1_' . esc_attr( $sea_columns )
			: esc_attr( $sea_columns_class )
			);
	}
?>"><article id="post-<?php the_ID(); ?>" data-post-id="<?php the_ID(); ?>"
	<?php
	post_class(
		'post_item post_item_container post_format_' . esc_attr( $sea_post_format )
				. ' post_layout_classic post_layout_classic_' . esc_attr( $sea_columns )
				. ' post_layout_' . esc_attr( $sea_blog_style[0] )
				. ' post_layout_' . esc_attr( $sea_blog_style[0] ) . '_' . esc_attr( $sea_columns )
	);
	sea_add_blog_animation( $sea_template_args );
	?>
>
	<?php

	// Sticky label
	if ( is_sticky() && ! is_paged() ) {
		?><span class="post_label label_sticky"></span><?php
	}

	// Featured image
	$sea_hover      = ! empty( $sea_template_args['hover'] ) && ! sea_is_inherit( $sea_template_args['hover'] )
							? $sea_template_args['hover']
							: sea_get_theme_option( 'image_hover' );

	$sea_components = ! empty( $sea_template_args['meta_parts'] )
							? ( is_array( $sea_template_args['meta_parts'] )
								? $sea_template_args['meta_parts']
								: array_map( 'trim', explode( ',', $sea_template_args['meta_parts'] ) )
								)
							: sea_array_get_keys_by_value( sea_get_theme_option( 'meta_parts' ) );

	sea_show_post_featured( apply_filters( 'sea_filter_args_featured',
		array(
			'thumb_size' => ! empty( $sea_template_args['thumb_size'] )
								? $sea_template_args['thumb_size']
								: sea_get_thumb_size(
									strpos( sea_get_theme_option( 'body_style' ), 'full' ) !== false
										? ( $sea_columns > 2 ? 'big' : 'full' )
										: ( $sea_columns > 2
											? 'med'
											: ( $sea_expanded || $sea_columns == 1 ? 
												( $sea_expanded && $sea_columns == 1 ? 'huge' : 'big' ) 
												: 'med' 
												)
											)												
								),
			'hover'      => $sea_hover,
			'meta_parts' => $sea_components,
			'no_links'   => ! empty( $sea_template_args['no_links'] ),
		),
		'content-classic',
		$sea_template_args
	) );

	// Title and post meta
	$sea_show_title = get_the_title() != '';
	$sea_show_meta  = count( $sea_components ) > 0;

	if ( $sea_show_title ) {
		?><div class="post_header entry-header"><?php
			// Categories
			if ( apply_filters( 'sea_filter_show_blog_categories', $sea_show_meta && in_array( 'categories', $sea_components ), array( 'categories' ), 'classic' ) ) {
				do_action( 'sea_action_before_post_category' );
				?><div class="post_category"><?php
					sea_show_post_meta( apply_filters(
														'sea_filter_post_meta_args',
														array(
															'components' => 'categories',
															'seo'        => false,
															'echo'       => true,
															),
														'hover_' . $sea_hover, 1
														)
										);
				?></div><?php
				$sea_components = sea_array_delete_by_value( $sea_components, 'categories' );
				do_action( 'sea_action_after_post_category' );
			}
			// Post title
			if ( apply_filters( 'sea_filter_show_blog_title', true, 'classic' ) ) {
				do_action( 'sea_action_before_post_title' );
				if ( empty( $sea_template_args['no_links'] ) ) {
					the_title( sprintf( '<h3 class="post_title entry-title"><a href="%s" rel="bookmark">', esc_url( get_permalink() ) ), '</a></h3>' );
				} else {
					the_title( '<h3 class="post_title entry-title">', '</h3>' );
				}
				do_action( 'sea_action_after_post_title' );
			}
		?></div><?php
	}
	
	// Post meta
	if ( apply_filters( 'sea_filter_show_blog_meta', $sea_show_meta, $sea_components, 'classic' ) ) {
		if ( count( $sea_components ) > 0 ) {
			do_action( 'sea_action_before_post_meta' );
			sea_show_post_meta(
				apply_filters(
					'sea_filter_post_meta_args', array(
						'components' => join( ',', $sea_components ),
						'seo'        => false,
						'echo'       => true,
						'author_avatar' => false,
					), $sea_blog_style[0], $sea_columns
				)
			);
			do_action( 'sea_action_after_post_meta' );
		}
	}

	// Post content
	ob_start();
	if ( apply_filters( 'sea_filter_show_blog_excerpt', ( ! isset( $sea_template_args['hide_excerpt'] ) || (int)$sea_template_args['hide_excerpt'] == 0 ) && (int)sea_get_theme_option( 'excerpt_length' ) > 0, 'classic' ) ) {
		sea_show_post_content( $sea_template_args, '<div class="post_content_inner">', '</div>' );
	}
	$sea_content = ob_get_contents();
	ob_end_clean();

	sea_show_layout( $sea_content, '<div class="post_content entry-content">', '</div>' );

		
	// More button
	if ( apply_filters( 'sea_filter_show_blog_readmore', ! $sea_show_title || ! empty( $sea_template_args['more_button'] ), 'classic' ) ) {
		if ( empty( $sea_template_args['no_links'] ) ) {
			do_action( 'sea_action_before_post_readmore' );
			sea_show_post_more_link( $sea_template_args, '<p>', '</p>' );
			do_action( 'sea_action_after_post_readmore' );
		}
	}

	?>

</article></div><?php
// Need opening PHP-tag above, because <div> is a inline-block element (used as column)!
