<?php
/**
 * The template to display the widgets area in the footer
 *
 * @package SEA
 * @since SEA 1.0.10
 */

// Footer sidebar
$sea_footer_name    = sea_get_theme_option( 'footer_widgets' );
$sea_footer_present = ! sea_is_off( $sea_footer_name ) && is_active_sidebar( $sea_footer_name );
if ( $sea_footer_present ) {
	sea_storage_set( 'current_sidebar', 'footer' );
	ob_start();
	if ( is_active_sidebar( $sea_footer_name ) ) {
		dynamic_sidebar( $sea_footer_name );
	}
	$sea_out = trim( ob_get_contents() );
	ob_end_clean();
	if ( ! empty( $sea_out ) ) {
		$sea_out          = preg_replace( "/<\\/aside>[\r\n\s]*<aside/", '</aside><aside', $sea_out );
		$sea_need_columns = true;   //or check: strpos($sea_out, 'columns_wrap')===false;
		if ( $sea_need_columns ) {
			$sea_columns = max( 0, (int) sea_get_theme_option( 'footer_columns' ) );			
			if ( 0 == $sea_columns ) {
				$sea_columns = min( 4, max( 1, sea_tags_count( $sea_out, 'aside' ) ) );
			}
			if ( $sea_columns > 1 ) {
				$sea_out = preg_replace( '/<aside([^>]*)class="widget/', '<aside$1class="column-1_' . esc_attr( $sea_columns ) . ' widget', $sea_out );
			} else {
				$sea_need_columns = false;
			}
		}
		?>
		<div class="footer_widgets_wrap widget_area sc_layouts_row">
			<?php do_action( 'sea_action_before_sidebar_wrap', 'footer' ); ?>
			<div class="footer_widgets_inner widget_area_inner">
				<div class="content_wrap">
					<?php
					if ( $sea_need_columns ) {
						?>
						<div class="columns_wrap">
						<?php
					}
					do_action( 'sea_action_before_sidebar', 'footer' );
					sea_show_layout( $sea_out );
					do_action( 'sea_action_after_sidebar', 'footer' );
					if ( $sea_need_columns ) {
						?>
						</div>
						<?php
					}
					?>
				</div>
			</div>
			<?php do_action( 'sea_action_after_sidebar_wrap', 'footer' ); ?>
		</div>
		<?php
	}
}
