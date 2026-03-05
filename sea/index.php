<?php
/**
 * The main template file.
 *
 * This is the most generic template file in a WordPress theme
 * and one of the two required files for a theme (the other being style.css).
 * It is used to display a page when nothing more specific matches a query.
 * E.g., it puts together the home page when no home.php file exists.
 * Learn more: //codex.wordpress.org/Template_Hierarchy
 *
 * @package SEA
 * @since SEA 1.0
 */

$sea_template = apply_filters( 'sea_filter_get_template_part', sea_blog_archive_get_template() );

if ( ! empty( $sea_template ) && 'index' != $sea_template ) {

	get_template_part( $sea_template );

} else {

	sea_storage_set( 'blog_archive', true );

	get_header();

	if ( have_posts() ) {

		// Query params
		$sea_stickies   = is_home()
								|| ( in_array( sea_get_theme_option( 'post_type' ), array( '', 'post' ) )
									&& (int) sea_get_theme_option( 'parent_cat' ) == 0
									)
										? get_option( 'sticky_posts' )
										: false;
		$sea_post_type  = sea_get_theme_option( 'post_type' );
		$sea_args       = array(
								'blog_style'     => sea_get_theme_option( 'blog_style' ),
								'post_type'      => $sea_post_type,
								'taxonomy'       => sea_get_post_type_taxonomy( $sea_post_type ),
								'parent_cat'     => sea_get_theme_option( 'parent_cat' ),
								'posts_per_page' => sea_get_theme_option( 'posts_per_page' ),
								'sticky'         => sea_get_theme_option( 'sticky_style', 'inherit' ) == 'columns'
															&& is_array( $sea_stickies )
															&& count( $sea_stickies ) > 0
															&& get_query_var( 'paged' ) < 1
								);

		sea_blog_archive_start();

		do_action( 'sea_action_blog_archive_start' );

		if ( is_author() ) {
			do_action( 'sea_action_before_page_author' );
			get_template_part( apply_filters( 'sea_filter_get_template_part', 'templates/author-page' ) );
			do_action( 'sea_action_after_page_author' );
		}

		if ( sea_get_theme_option( 'show_filters', 0 ) ) {
			do_action( 'sea_action_before_page_filters' );
			sea_show_filters( $sea_args );
			do_action( 'sea_action_after_page_filters' );
		} else {
			do_action( 'sea_action_before_page_posts' );
			sea_show_posts( array_merge( $sea_args, array( 'cat' => $sea_args['parent_cat'] ) ) );
			do_action( 'sea_action_after_page_posts' );
		}

		do_action( 'sea_action_blog_archive_end' );

		sea_blog_archive_end();

	} else {

		if ( is_search() ) {
			get_template_part( apply_filters( 'sea_filter_get_template_part', 'templates/content', 'none-search' ), 'none-search' );
		} else {
			get_template_part( apply_filters( 'sea_filter_get_template_part', 'templates/content', 'none-archive' ), 'none-archive' );
		}
	}

	get_footer();
}
