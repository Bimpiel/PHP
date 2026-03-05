<?php
/**
 * The template to display Admin notices
 *
 * @package SEA
 * @since SEA 1.0.64
 */

$sea_skins_url  = get_admin_url( null, 'admin.php?page=trx_addons_theme_panel#trx_addons_theme_panel_section_skins' );
$sea_skins_args = get_query_var( 'sea_skins_notice_args' );
?>
<div class="sea_admin_notice sea_skins_notice notice notice-info is-dismissible" data-notice="skins">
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
		<?php esc_html_e( 'New skins are available', 'sea' ); ?>
	</h3>
	<?php

	// Description
	$sea_total      = $sea_skins_args['update'];	// Store value to the separate variable to avoid warnings from ThemeCheck plugin!
	$sea_skins_msg  = $sea_total > 0
							// Translators: Add new skins number
							? '<strong>' . sprintf( _n( '%d new version', '%d new versions', $sea_total, 'sea' ), $sea_total ) . '</strong>'
							: '';
	$sea_total      = $sea_skins_args['free'];
	$sea_skins_msg .= $sea_total > 0
							? ( ! empty( $sea_skins_msg ) ? ' ' . esc_html__( 'and', 'sea' ) . ' ' : '' )
								// Translators: Add new skins number
								. '<strong>' . sprintf( _n( '%d free skin', '%d free skins', $sea_total, 'sea' ), $sea_total ) . '</strong>'
							: '';
	$sea_total      = $sea_skins_args['pay'];
	$sea_skins_msg .= $sea_skins_args['pay'] > 0
							? ( ! empty( $sea_skins_msg ) ? ' ' . esc_html__( 'and', 'sea' ) . ' ' : '' )
								// Translators: Add new skins number
								. '<strong>' . sprintf( _n( '%d paid skin', '%d paid skins', $sea_total, 'sea' ), $sea_total ) . '</strong>'
							: '';
	?>
	<div class="sea_notice_text">
		<p>
			<?php
			// Translators: Add new skins info
			echo wp_kses_data( sprintf( __( "We are pleased to announce that %s are available for your theme", 'sea' ), $sea_skins_msg ) );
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
			esc_html_e( 'Go to Skins manager', 'sea' );
			?>
		</a>
		<?php
		// Dismiss notice for 7 days
		?>
		<a href="#" role="button" class="button button-secondary sea_notice_button_dismiss" data-notice="skins"><i class="dashicons dashicons-no-alt"></i> 
			<?php
			esc_html_e( 'Dismiss', 'sea' );
			?>
		</a>
		<?php
		// Hide notice forever
		?>
		<a href="#" role="button" class="button button-secondary sea_notice_button_hide" data-notice="skins"><i class="dashicons dashicons-no-alt"></i> 
			<?php
			esc_html_e( 'Never show again', 'sea' );
			?>
		</a>
	</div>
</div>
