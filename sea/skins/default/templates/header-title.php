<?php
/**
 * The template to display the page title and breadcrumbs
 *
 * @package SEA
 * @since SEA 1.0
 */

// Page (category, tag, archive, author) title

if ( sea_need_page_title() ) {
	sea_sc_layouts_showed( 'title', true );
	?>
	<div class="top_panel_title sc_layouts_row">
		<div class="content_wrap">
			<div class="sc_layouts_column sc_layouts_column_align_center">
				<div class="sc_layouts_item">
					<div class="sc_layouts_title sc_align_center">
						<?php
						// Blog/Page title
						?>
						<div class="sc_layouts_title_title">
							<?php
							$sea_blog_title           = sea_get_blog_title();
							$sea_blog_title_text      = '';
							$sea_blog_title_class     = '';
							$sea_blog_title_link      = '';
							$sea_blog_title_link_text = '';
							if ( is_array( $sea_blog_title ) ) {
								$sea_blog_title_text      = $sea_blog_title['text'];
								$sea_blog_title_class     = ! empty( $sea_blog_title['class'] ) ? ' ' . $sea_blog_title['class'] : '';
								$sea_blog_title_link      = ! empty( $sea_blog_title['link'] ) ? $sea_blog_title['link'] : '';
								$sea_blog_title_link_text = ! empty( $sea_blog_title['link_text'] ) ? $sea_blog_title['link_text'] : '';
							} else {
								$sea_blog_title_text = $sea_blog_title;
							}
							?>
							<h1 class="sc_layouts_title_caption<?php echo esc_attr( $sea_blog_title_class ); ?>"<?php
								if ( sea_is_on( sea_get_theme_option( 'seo_snippets' ) ) ) {
									?> itemprop="headline"<?php
								}
							?>>
								<?php
								$sea_top_icon = sea_get_term_image_small();
								if ( ! empty( $sea_top_icon ) ) {
									$sea_attr = sea_getimagesize( $sea_top_icon );
									?>
									<img src="<?php echo esc_url( $sea_top_icon ); ?>" alt="<?php esc_attr_e( 'Site icon', 'sea' ); ?>"
										<?php
										if ( ! empty( $sea_attr[3] ) ) {
											sea_show_layout( $sea_attr[3] );
										}
										?>
									>
									<?php
								}
								echo wp_kses_data( $sea_blog_title_text );
								?>
							</h1>
							<?php
							if ( ! empty( $sea_blog_title_link ) && ! empty( $sea_blog_title_link_text ) ) {
								?>
								<a href="<?php echo esc_url( $sea_blog_title_link ); ?>" class="theme_button sc_layouts_title_link"><?php echo esc_html( $sea_blog_title_link_text ); ?></a>
								<?php
							}

							// Category/Tag description
							if ( ! is_paged() && ( is_category() || is_tag() || is_tax() ) ) {
								the_archive_description( '<div class="sc_layouts_title_description">', '</div>' );
							}

							?>
						</div>
						<?php

						// Breadcrumbs
						ob_start();
						do_action( 'sea_action_breadcrumbs' );
						$sea_breadcrumbs = ob_get_contents();
						ob_end_clean();
						sea_show_layout( $sea_breadcrumbs, '<div class="sc_layouts_title_breadcrumbs">', '</div>' );
						?>
					</div>
				</div>
			</div>
		</div>
	</div>
	<?php
}
