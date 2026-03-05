<?php
/**
 * The template to display single post
 *
 * @package SEA
 * @since SEA 1.0
 */

// Full post loading
$full_post_loading          = sea_get_value_gp( 'action' ) == 'full_post_loading';

// Prev post loading
$prev_post_loading          = sea_get_value_gp( 'action' ) == 'prev_post_loading';
$prev_post_loading_type     = sea_get_theme_option( 'posts_navigation_scroll_which_block', 'article' );

// Position of the related posts
$sea_related_position   = sea_get_theme_option( 'related_position', 'below_content' );

// Type of the prev/next post navigation
$sea_posts_navigation   = sea_get_theme_option( 'posts_navigation' );
$sea_prev_post          = false;
$sea_prev_post_same_cat = (int)sea_get_theme_option( 'posts_navigation_scroll_same_cat', 1 );

// Rewrite style of the single post if current post loading via AJAX and featured image and title is not in the content
if ( ( $full_post_loading 
		|| 
		( $prev_post_loading && 'article' == $prev_post_loading_type )
	) 
	&& 
	! in_array( sea_get_theme_option( 'single_style' ), array( 'style-6' ) )
) {
	sea_storage_set_array( 'options_meta', 'single_style', 'style-6' );
}

do_action( 'sea_action_prev_post_loading', $prev_post_loading, $prev_post_loading_type );

get_header();

while ( have_posts() ) {

	the_post();

	// Type of the prev/next post navigation
	if ( 'scroll' == $sea_posts_navigation ) {
		$sea_prev_post = get_previous_post( $sea_prev_post_same_cat );  // Get post from same category
		if ( ! $sea_prev_post && $sea_prev_post_same_cat ) {
			$sea_prev_post = get_previous_post( false );                    // Get post from any category
		}
		if ( ! $sea_prev_post ) {
			$sea_posts_navigation = 'links';
		}
	}

	// Override some theme options to display featured image, title and post meta in the dynamic loaded posts
	if ( $full_post_loading || ( $prev_post_loading && $sea_prev_post ) ) {
		sea_sc_layouts_showed( 'featured', false );
		sea_sc_layouts_showed( 'title', false );
		sea_sc_layouts_showed( 'postmeta', false );
	}

	// If related posts should be inside the content
	if ( strpos( $sea_related_position, 'inside' ) === 0 ) {
		ob_start();
	}

	// Display post's content
	get_template_part( apply_filters( 'sea_filter_get_template_part', 'templates/content', 'single-' . sea_get_theme_option( 'single_style' ) ), 'single-' . sea_get_theme_option( 'single_style' ) );

	// If related posts should be inside the content
	if ( strpos( $sea_related_position, 'inside' ) === 0 ) {
		$sea_content = ob_get_contents();
		ob_end_clean();

		ob_start();
		do_action( 'sea_action_related_posts' );
		$sea_related_content = ob_get_contents();
		ob_end_clean();

		if ( ! empty( $sea_related_content ) ) {
			$sea_related_position_inside = max( 0, min( 9, sea_get_theme_option( 'related_position_inside' ) ) );
			if ( 0 == $sea_related_position_inside ) {
				$sea_related_position_inside = mt_rand( 1, 9 );
			}

			$sea_p_number         = 0;
			$sea_related_inserted = false;
			$sea_in_block         = false;
			$sea_content_start    = strpos( $sea_content, '<div class="post_content' );
			$sea_content_end      = strrpos( $sea_content, '</div>' );

			for ( $i = max( 0, $sea_content_start ); $i < min( strlen( $sea_content ) - 3, $sea_content_end ); $i++ ) {
				if ( $sea_content[ $i ] != '<' ) {
					continue;
				}
				if ( $sea_in_block ) {
					if ( strtolower( substr( $sea_content, $i + 1, 12 ) ) == '/blockquote>' ) {
						$sea_in_block = false;
						$i += 12;
					}
					continue;
				} else if ( strtolower( substr( $sea_content, $i + 1, 10 ) ) == 'blockquote' && in_array( $sea_content[ $i + 11 ], array( '>', ' ' ) ) ) {
					$sea_in_block = true;
					$i += 11;
					continue;
				} else if ( 'p' == $sea_content[ $i + 1 ] && in_array( $sea_content[ $i + 2 ], array( '>', ' ' ) ) ) {
					$sea_p_number++;
					if ( $sea_related_position_inside == $sea_p_number ) {
						$sea_related_inserted = true;
						$sea_content = ( $i > 0 ? substr( $sea_content, 0, $i ) : '' )
											. $sea_related_content
											. substr( $sea_content, $i );
					}
				}
			}
			if ( ! $sea_related_inserted ) {
				if ( $sea_content_end > 0 ) {
					$sea_content = substr( $sea_content, 0, $sea_content_end ) . $sea_related_content . substr( $sea_content, $sea_content_end );
				} else {
					$sea_content .= $sea_related_content;
				}
			}
		}

		sea_show_layout( $sea_content );
	}

	// Comments
	do_action( 'sea_action_before_comments' );
	comments_template();
	do_action( 'sea_action_after_comments' );

	// Related posts
	if ( 'below_content' == $sea_related_position
		&& ( 'scroll' != $sea_posts_navigation || (int)sea_get_theme_option( 'posts_navigation_scroll_hide_related', 0 ) == 0 )
		&& ( ! $full_post_loading || (int)sea_get_theme_option( 'open_full_post_hide_related', 1 ) == 0 )
	) {
		do_action( 'sea_action_related_posts' );
	}

	// Post navigation: type 'scroll'
	if ( 'scroll' == $sea_posts_navigation && ! $full_post_loading ) {
		?>
		<div class="nav-links-single-scroll"
			data-post-id="<?php echo esc_attr( get_the_ID( $sea_prev_post ) ); ?>"
			data-post-link="<?php echo esc_attr( get_permalink( $sea_prev_post ) ); ?>"
			data-post-title="<?php the_title_attribute( array( 'post' => $sea_prev_post ) ); ?>"
			data-cur-post-link="<?php echo esc_attr( get_permalink() ); ?>"
			data-cur-post-title="<?php the_title_attribute(); ?>"
			<?php do_action( 'sea_action_nav_links_single_scroll_data', $sea_prev_post ); ?>
		></div>
		<?php
	}
}

get_footer();
