<?php
/**
 * The Footer: widgets area, logo, footer menu and socials
 *
 * @package SEA
 * @since SEA 1.0
 */

							do_action( 'sea_action_page_content_end_text' );
							
							// Widgets area below the content
							sea_create_widgets_area( 'widgets_below_content' );
						
							do_action( 'sea_action_page_content_end' );
							?>
						</div>
						<?php
						
						do_action( 'sea_action_after_page_content' );

						// Show main sidebar
						get_sidebar();

						do_action( 'sea_action_content_wrap_end' );
						?>
					</div>
					<?php

					do_action( 'sea_action_after_content_wrap' );

					// Widgets area below the page and related posts below the page
					$sea_body_style = sea_get_theme_option( 'body_style' );
					$sea_widgets_name = sea_get_theme_option( 'widgets_below_page', 'hide' );
					$sea_show_widgets = ! sea_is_off( $sea_widgets_name ) && is_active_sidebar( $sea_widgets_name );
					$sea_show_related = sea_is_single() && sea_get_theme_option( 'related_position', 'below_content' ) == 'below_page';
					if ( $sea_show_widgets || $sea_show_related ) {
						if ( 'fullscreen' != $sea_body_style ) {
							?>
							<div class="content_wrap">
							<?php
						}
						// Show related posts before footer
						if ( $sea_show_related ) {
							do_action( 'sea_action_related_posts' );
						}

						// Widgets area below page content
						if ( $sea_show_widgets ) {
							sea_create_widgets_area( 'widgets_below_page' );
						}
						if ( 'fullscreen' != $sea_body_style ) {
							?>
							</div>
							<?php
						}
					}
					do_action( 'sea_action_page_content_wrap_end' );
					?>
			</div>
			<?php
			do_action( 'sea_action_after_page_content_wrap' );

			// Don't display the footer elements while actions 'full_post_loading' and 'prev_post_loading'
			if ( ( ! sea_is_singular( 'post' ) && ! sea_is_singular( 'attachment' ) ) || ! in_array ( sea_get_value_gp( 'action' ), array( 'full_post_loading', 'prev_post_loading' ) ) ) {
				
				// Skip link anchor to fast access to the footer from keyboard
				?>
				<span id="footer_skip_link_anchor" class="sea_skip_link_anchor"></span>
				<?php

				do_action( 'sea_action_before_footer' );

				// Footer
				$sea_footer_type = sea_get_theme_option( 'footer_type' );
				if ( 'custom' == $sea_footer_type && ! sea_is_layouts_available() ) {
					$sea_footer_type = 'default';
				}
				get_template_part( apply_filters( 'sea_filter_get_template_part', "templates/footer-" . sanitize_file_name( $sea_footer_type ) ) );

				do_action( 'sea_action_after_footer' );

			}
			?>

			<?php do_action( 'sea_action_page_wrap_end' ); ?>

		</div>

		<?php do_action( 'sea_action_after_page_wrap' ); ?>

	</div>

	<?php do_action( 'sea_action_after_body' ); ?>

	<?php wp_footer(); ?>

</body>
</html>