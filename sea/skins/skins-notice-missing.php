<?php
/**
 * The template to display Admin notices
 *
 * @package SEA
 * @since SEA 1.98.0
 */

$sea_skins_url   = get_admin_url( null, 'admin.php?page=trx_addons_theme_panel#trx_addons_theme_panel_section_skins' );
$sea_active_skin = sea_skins_get_active_skin_name();
?>
<div class="sea_admin_notice sea_skins_notice notice notice-error">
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
		<?php esc_html_e( 'Active skin is missing!', 'sea' ); ?>
	</h3>
	<div class="sea_notice_text">
		<p>
			<?php
			// Translators: Add a current skin name to the message
			echo wp_kses_data( sprintf( __( "Your active skin <b>'%s'</b> is missing. Usually this happens when the theme is updated directly through the server or FTP.", 'sea' ), ucfirst( $sea_active_skin ) ) );
			?>
		</p>
		<p>
			<?php
			echo wp_kses_data( __( "Please use only <b>'ThemeREX Updater v.1.6.0+'</b> plugin for your future updates.", 'sea' ) );
			?>
		</p>
		<p>
			<?php
			echo wp_kses_data( __( "But no worries! You can re-download the skin via 'Skins Manager' ( Theme Panel - Theme Dashboard - Skins ).", 'sea' ) );
			?>
		</p>
	</div>
	<?php

	// Buttons
	?>
	<div class="sea_notice_buttons">
		<?php
		// Link to the theme dashboard page
		?>
		<a href="<?php echo esc_url( $sea_skins_url ); ?>" class="button button-primary"><i class="dashicons dashicons-update"></i> 
			<?php
			// Translators: Add theme name
			esc_html_e( 'Go to Skins manager', 'sea' );
			?>
		</a>
	</div>
</div>
