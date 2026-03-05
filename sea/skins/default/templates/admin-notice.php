<?php
/**
 * The template to display Admin notices
 *
 * @package SEA
 * @since SEA 1.0.1
 */

$sea_theme_slug = get_template();
$sea_theme_obj  = wp_get_theme( $sea_theme_slug );
?>
<div class="sea_admin_notice sea_welcome_notice notice notice-info is-dismissible" data-notice="admin">
	<?php
	// Theme image
	$sea_theme_img = sea_get_file_url( 'screenshot.jpg' );
	if ( '' != $sea_theme_img ) {
		?>
		<div class="sea_notice_image"><img src="<?php echo esc_url( $sea_theme_img ); ?>" alt="<?php esc_attr_e( 'Theme screenshot', 'sea' ); ?>"></div>
		<?php
	}

	// Title
	?>
	<h3 class="sea_notice_title">
		<?php
		echo esc_html(
			sprintf(
				// Translators: Add theme name and version to the 'Welcome' message
				__( 'Welcome to %1$s v.%2$s', 'sea' ),
				$sea_theme_obj->get( 'Name' ) . ( SEA_THEME_FREE ? ' ' . __( 'Free', 'sea' ) : '' ),
				$sea_theme_obj->get( 'Version' )
			)
		);
		?>
	</h3>
	<?php

	// Description
	?>
	<div class="sea_notice_text">
		<p class="sea_notice_text_description">
			<?php
			echo str_replace( '. ', '.<br>', wp_kses_data( $sea_theme_obj->description ) );
			?>
		</p>
		<p class="sea_notice_text_info">
			<?php
			echo wp_kses_data( __( 'Attention! Plugin "ThemeREX Addons" is required! Please, install and activate it!', 'sea' ) );
			?>
		</p>
	</div>
	<?php

	// Buttons
	?>
	<div class="sea_notice_buttons">
		<?php
		// Link to the page 'About Theme'
		?>
		<a href="<?php echo esc_url( admin_url() . 'themes.php?page=sea_about' ); ?>" class="button button-primary"><i class="dashicons dashicons-nametag"></i> 
			<?php
			echo esc_html__( 'Install plugin "ThemeREX Addons"', 'sea' );
			?>
		</a>
	</div>
</div>
