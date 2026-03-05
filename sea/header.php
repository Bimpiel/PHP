<?php
/**
 * The Header: Logo and main menu
 *
 * @package SEA
 * @since SEA 1.0
 */
?><!DOCTYPE html>
<html <?php language_attributes(); ?> class="no-js<?php
	// Class scheme_xxx need in the <html> as context for the <body>!
	echo ' scheme_' . esc_attr( sea_get_theme_option( 'color_scheme' ) );
?>">

<head>
	<?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>

	<?php
	if ( function_exists( 'wp_body_open' ) ) {
		wp_body_open();
	} else {
		do_action( 'wp_body_open' );
	}
	do_action( 'sea_action_before_body' );
	?>

	<div class="<?php echo esc_attr( apply_filters( 'sea_filter_body_wrap_class', 'body_wrap' ) ); ?>" <?php do_action('sea_action_body_wrap_attributes'); ?>>

		<?php do_action( 'sea_action_before_page_wrap' ); ?>

		<div class="<?php echo esc_attr( apply_filters( 'sea_filter_page_wrap_class', 'page_wrap' ) ); ?>" <?php do_action('sea_action_page_wrap_attributes'); ?>>

			<?php do_action( 'sea_action_page_wrap_start' ); ?>

			<?php
			$sea_full_post_loading = ( sea_is_singular( 'post' ) || sea_is_singular( 'attachment' ) ) && sea_get_value_gp( 'action' ) == 'full_post_loading';
			$sea_prev_post_loading = ( sea_is_singular( 'post' ) || sea_is_singular( 'attachment' ) ) && sea_get_value_gp( 'action' ) == 'prev_post_loading';

			// Don't display the header elements while actions 'full_post_loading' and 'prev_post_loading'
			if ( ! $sea_full_post_loading && ! $sea_prev_post_loading ) {

				// Short links to fast access to the content, sidebar and footer from the keyboard
				?>
				<a class="sea_skip_link skip_to_content_link" href="#content_skip_link_anchor" tabindex="<?php echo esc_attr( apply_filters( 'sea_filter_skip_links_tabindex', 0 ) ); ?>"><?php esc_html_e( "Skip to content", 'sea' ); ?></a>
				<?php if ( sea_sidebar_present() ) { ?>
				<a class="sea_skip_link skip_to_sidebar_link" href="#sidebar_skip_link_anchor" tabindex="<?php echo esc_attr( apply_filters( 'sea_filter_skip_links_tabindex', 0 ) ); ?>"><?php esc_html_e( "Skip to sidebar", 'sea' ); ?></a>
				<?php } ?>
				<a class="sea_skip_link skip_to_footer_link" href="#footer_skip_link_anchor" tabindex="<?php echo esc_attr( apply_filters( 'sea_filter_skip_links_tabindex', 0 ) ); ?>"><?php esc_html_e( "Skip to footer", 'sea' ); ?></a>

				<?php
				do_action( 'sea_action_before_header' );

				// Header
				$sea_header_type = sea_get_theme_option( 'header_type' );
				if ( 'custom' == $sea_header_type && ! sea_is_layouts_available() ) {
					$sea_header_type = 'default';
				}
				get_template_part( apply_filters( 'sea_filter_get_template_part', "templates/header-" . sanitize_file_name( $sea_header_type ) ) );

				// Side menu
				if ( in_array( sea_get_theme_option( 'menu_side', 'none' ), array( 'left', 'right' ) ) ) {
					get_template_part( apply_filters( 'sea_filter_get_template_part', 'templates/header-navi-side' ) );
				}

				// Mobile menu
				if ( apply_filters( 'sea_filter_use_navi_mobile', sea_sc_layouts_showed( 'menu_button' ) || $sea_header_type == 'default' ) ) {
					get_template_part( apply_filters( 'sea_filter_get_template_part', 'templates/header-navi-mobile' ) );
				}

				do_action( 'sea_action_after_header' );

			}
			?>

			<?php do_action( 'sea_action_before_page_content_wrap' ); ?>

			<div class="page_content_wrap<?php
				if ( sea_is_off( sea_get_theme_option( 'remove_margins' ) ) ) {
					if ( empty( $sea_header_type ) ) {
						$sea_header_type = sea_get_theme_option( 'header_type' );
					}
					if ( 'custom' == $sea_header_type && sea_is_layouts_available() ) {
						$sea_header_id = sea_get_custom_header_id();
						if ( $sea_header_id > 0 ) {
							$sea_header_meta = sea_get_custom_layout_meta( $sea_header_id );
							if ( ! empty( $sea_header_meta['margin'] ) ) {
								?> page_content_wrap_custom_header_margin<?php
							}
						}
					}
					$sea_footer_type = sea_get_theme_option( 'footer_type' );
					if ( 'custom' == $sea_footer_type && sea_is_layouts_available() ) {
						$sea_footer_id = sea_get_custom_footer_id();
						if ( $sea_footer_id ) {
							$sea_footer_meta = sea_get_custom_layout_meta( $sea_footer_id );
							if ( ! empty( $sea_footer_meta['margin'] ) ) {
								?> page_content_wrap_custom_footer_margin<?php
							}
						}
					}
				}
				do_action( 'sea_action_page_content_wrap_class', $sea_prev_post_loading );
				?>"<?php
				if ( apply_filters( 'sea_filter_is_prev_post_loading', $sea_prev_post_loading ) ) {
					?> data-single-style="<?php echo esc_attr( sea_get_theme_option( 'single_style' ) ); ?>"<?php
				}
				do_action( 'sea_action_page_content_wrap_data', $sea_prev_post_loading );
			?>>
				<?php
				do_action( 'sea_action_page_content_wrap', $sea_full_post_loading || $sea_prev_post_loading );

				// Single posts banner
				if ( apply_filters( 'sea_filter_single_post_header', sea_is_singular( 'post' ) || sea_is_singular( 'attachment' ) ) ) {
					if ( $sea_prev_post_loading ) {
						if ( sea_get_theme_option( 'posts_navigation_scroll_which_block', 'article' ) != 'article' ) {
							do_action( 'sea_action_between_posts' );
						}
					}
					// Single post thumbnail and title
					$sea_path = apply_filters( 'sea_filter_get_template_part', 'templates/single-styles/' . sea_get_theme_option( 'single_style' ) );
					if ( sea_get_file_dir( $sea_path . '.php' ) != '' ) {
						get_template_part( $sea_path );
					}
				}

				// Widgets area above page
				$sea_body_style   = sea_get_theme_option( 'body_style' );
				$sea_widgets_name = sea_get_theme_option( 'widgets_above_page', 'hide' );
				$sea_show_widgets = ! sea_is_off( $sea_widgets_name ) && is_active_sidebar( $sea_widgets_name );
				if ( $sea_show_widgets ) {
					if ( 'fullscreen' != $sea_body_style ) {
						?>
						<div class="content_wrap">
							<?php
					}
					sea_create_widgets_area( 'widgets_above_page' );
					if ( 'fullscreen' != $sea_body_style ) {
						?>
						</div>
						<?php
					}
				}

				// Content area
				do_action( 'sea_action_before_content_wrap' );
				?>
				<div class="content_wrap<?php echo 'fullscreen' == $sea_body_style ? '_fullscreen' : ''; ?>">

					<?php do_action( 'sea_action_content_wrap_start' ); ?>

					<div class="content">
						<?php
						do_action( 'sea_action_page_content_start' );

						// Skip link anchor to fast access to the content from keyboard
						?>
						<span id="content_skip_link_anchor" class="sea_skip_link_anchor"></span>
						<?php
						// Single posts banner between prev/next posts
						if ( ( sea_is_singular( 'post' ) || sea_is_singular( 'attachment' ) )
							&& $sea_prev_post_loading 
							&& sea_get_theme_option( 'posts_navigation_scroll_which_block', 'article' ) == 'article'
						) {
							do_action( 'sea_action_between_posts' );
						}

						// Widgets area above content
						sea_create_widgets_area( 'widgets_above_content' );

						do_action( 'sea_action_page_content_start_text' );
