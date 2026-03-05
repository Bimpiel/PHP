<?php
/**
 * The Sidebar containing the main widget areas.
 *
 * @package SEA
 * @since SEA 1.0
 */

if ( sea_sidebar_present() ) {
	
	$sea_sidebar_type = sea_get_theme_option( 'sidebar_type' );
	if ( 'custom' == $sea_sidebar_type && ! sea_is_layouts_available() ) {
		$sea_sidebar_type = 'default';
	}
	
	// Catch output to the buffer
	ob_start();
	if ( 'default' == $sea_sidebar_type ) {
		// Default sidebar with widgets
		$sea_sidebar_name = sea_get_theme_option( 'sidebar_widgets' );
		sea_storage_set( 'current_sidebar', 'sidebar' );
		if ( is_active_sidebar( $sea_sidebar_name ) ) {
			dynamic_sidebar( $sea_sidebar_name );
		}
	} else {
		// Custom sidebar from Layouts Builder
		$sea_sidebar_id = sea_get_custom_sidebar_id();
		do_action( 'sea_action_show_layout', $sea_sidebar_id );
	}
	$sea_out = trim( ob_get_contents() );
	ob_end_clean();
	
	// If any html is present - display it
	if ( ! empty( $sea_out ) ) {
		$sea_sidebar_position    = sea_get_theme_option( 'sidebar_position' );
		$sea_sidebar_position_ss = sea_get_theme_option( 'sidebar_position_ss', 'below' );
		?>
		<div class="sidebar widget_area
			<?php
			echo ' ' . esc_attr( $sea_sidebar_position );
			echo ' sidebar_' . esc_attr( $sea_sidebar_position_ss );
			echo ' sidebar_' . esc_attr( $sea_sidebar_type );

			$sea_sidebar_scheme = apply_filters( 'sea_filter_sidebar_scheme', sea_get_theme_option( 'sidebar_scheme', 'inherit' ) );
			if ( ! empty( $sea_sidebar_scheme ) && ! sea_is_inherit( $sea_sidebar_scheme ) && 'custom' != $sea_sidebar_type ) {
				echo ' scheme_' . esc_attr( $sea_sidebar_scheme );
			}
			?>
		" role="complementary">
			<?php

			// Skip link anchor to fast access to the sidebar from keyboard
			?>
			<span id="sidebar_skip_link_anchor" class="sea_skip_link_anchor"></span>
			<?php

			do_action( 'sea_action_before_sidebar_wrap', 'sidebar' );

			// Button to show/hide sidebar on mobile
			if ( in_array( $sea_sidebar_position_ss, array( 'above', 'float' ) ) ) {
				$sea_title = apply_filters( 'sea_filter_sidebar_control_title', 'float' == $sea_sidebar_position_ss ? esc_html__( 'Show Sidebar', 'sea' ) : '' );
				$sea_text  = apply_filters( 'sea_filter_sidebar_control_text', 'above' == $sea_sidebar_position_ss ? esc_html__( 'Show Sidebar', 'sea' ) : '' );
				?>
				<a href="#" role="button" class="sidebar_control" title="<?php echo esc_attr( $sea_title ); ?>"><?php echo esc_html( $sea_text ); ?></a>
				<?php
			}
			?>
			<div class="sidebar_inner">
				<?php
				do_action( 'sea_action_before_sidebar', 'sidebar' );
				sea_show_layout( preg_replace( "/<\/aside>[\r\n\s]*<aside/", '</aside><aside', $sea_out ) );
				do_action( 'sea_action_after_sidebar', 'sidebar' );
				?>
			</div>
			<?php

			do_action( 'sea_action_after_sidebar_wrap', 'sidebar' );

			?>
		</div>
		<div class="clearfix"></div>
		<?php
	}
}
