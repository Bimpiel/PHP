<div class="front_page_section front_page_section_contacts<?php
	$sea_scheme = sea_get_theme_option( 'front_page_contacts_scheme' );
	if ( ! empty( $sea_scheme ) && ! sea_is_inherit( $sea_scheme ) ) {
		echo ' scheme_' . esc_attr( $sea_scheme );
	}
	echo ' front_page_section_paddings_' . esc_attr( sea_get_theme_option( 'front_page_contacts_paddings' ) );
	if ( sea_get_theme_option( 'front_page_contacts_stack' ) ) {
		echo ' sc_stack_section_on';
	}
?>"
		<?php
		$sea_css      = '';
		$sea_bg_image = sea_get_theme_option( 'front_page_contacts_bg_image' );
		if ( ! empty( $sea_bg_image ) ) {
			$sea_css .= 'background-image: url(' . esc_url( sea_get_attachment_url( $sea_bg_image ) ) . ');';
		}
		if ( ! empty( $sea_css ) ) {
			echo ' style="' . esc_attr( $sea_css ) . '"';
		}
		?>
>
<?php
	// Add anchor
	$sea_anchor_icon = sea_get_theme_option( 'front_page_contacts_anchor_icon' );
	$sea_anchor_text = sea_get_theme_option( 'front_page_contacts_anchor_text' );
if ( ( ! empty( $sea_anchor_icon ) || ! empty( $sea_anchor_text ) ) && shortcode_exists( 'trx_sc_anchor' ) ) {
	echo do_shortcode(
		'[trx_sc_anchor id="front_page_section_contacts"'
									. ( ! empty( $sea_anchor_icon ) ? ' icon="' . esc_attr( $sea_anchor_icon ) . '"' : '' )
									. ( ! empty( $sea_anchor_text ) ? ' title="' . esc_attr( $sea_anchor_text ) . '"' : '' )
									. ']'
	);
}
?>
	<div class="front_page_section_inner front_page_section_contacts_inner
	<?php
	if ( sea_get_theme_option( 'front_page_contacts_fullheight' ) ) {
		echo ' sea-full-height sc_layouts_flex sc_layouts_columns_middle';
	}
	?>
			"
			<?php
			$sea_css      = '';
			$sea_bg_mask  = sea_get_theme_option( 'front_page_contacts_bg_mask' );
			$sea_bg_color_type = sea_get_theme_option( 'front_page_contacts_bg_color_type' );
			if ( 'custom' == $sea_bg_color_type ) {
				$sea_bg_color = sea_get_theme_option( 'front_page_contacts_bg_color' );
			} elseif ( 'scheme_bg_color' == $sea_bg_color_type ) {
				$sea_bg_color = sea_get_scheme_color( 'bg_color', $sea_scheme );
			} else {
				$sea_bg_color = '';
			}
			if ( ! empty( $sea_bg_color ) && $sea_bg_mask > 0 ) {
				$sea_css .= 'background-color: ' . esc_attr(
					1 == $sea_bg_mask ? $sea_bg_color : sea_hex2rgba( $sea_bg_color, $sea_bg_mask )
				) . ';';
			}
			if ( ! empty( $sea_css ) ) {
				echo ' style="' . esc_attr( $sea_css ) . '"';
			}
			?>
	>
		<div class="front_page_section_content_wrap front_page_section_contacts_content_wrap content_wrap">
			<?php

			// Title and description
			$sea_caption     = sea_get_theme_option( 'front_page_contacts_caption' );
			$sea_description = sea_get_theme_option( 'front_page_contacts_description' );
			if ( ! empty( $sea_caption ) || ! empty( $sea_description ) || ( current_user_can( 'edit_theme_options' ) && is_customize_preview() ) ) {
				// Caption
				if ( ! empty( $sea_caption ) || ( current_user_can( 'edit_theme_options' ) && is_customize_preview() ) ) {
					?>
					<h2 class="front_page_section_caption front_page_section_contacts_caption front_page_block_<?php echo ! empty( $sea_caption ) ? 'filled' : 'empty'; ?>">
					<?php
						echo wp_kses( $sea_caption, 'sea_kses_content' );
					?>
					</h2>
					<?php
				}

				// Description
				if ( ! empty( $sea_description ) || ( current_user_can( 'edit_theme_options' ) && is_customize_preview() ) ) {
					?>
					<div class="front_page_section_description front_page_section_contacts_description front_page_block_<?php echo ! empty( $sea_description ) ? 'filled' : 'empty'; ?>">
					<?php
						echo wp_kses( wpautop( $sea_description ), 'sea_kses_content' );
					?>
					</div>
					<?php
				}
			}

			// Content (text)
			$sea_content = sea_get_theme_option( 'front_page_contacts_content' );
			$sea_layout  = sea_get_theme_option( 'front_page_contacts_layout' );
			if ( 'columns' == $sea_layout && ( ! empty( $sea_content ) || ( current_user_can( 'edit_theme_options' ) && is_customize_preview() ) ) ) {
				?>
				<div class="front_page_section_columns front_page_section_contacts_columns columns_wrap">
					<div class="column-1_3">
				<?php
			}

			if ( ( ! empty( $sea_content ) || ( current_user_can( 'edit_theme_options' ) && is_customize_preview() ) ) ) {
				?>
				<div class="front_page_section_content front_page_section_contacts_content front_page_block_<?php echo ! empty( $sea_content ) ? 'filled' : 'empty'; ?>">
					<?php
					echo wp_kses( $sea_content, 'sea_kses_content' );
					?>
				</div>
				<?php
			}

			if ( 'columns' == $sea_layout && ( ! empty( $sea_content ) || ( current_user_can( 'edit_theme_options' ) && is_customize_preview() ) ) ) {
				?>
				</div><div class="column-2_3">
				<?php
			}

			// Shortcode output
			$sea_sc = sea_get_theme_option( 'front_page_contacts_shortcode' );
			if ( ! empty( $sea_sc ) || ( current_user_can( 'edit_theme_options' ) && is_customize_preview() ) ) {
				?>
				<div class="front_page_section_output front_page_section_contacts_output front_page_block_<?php echo ! empty( $sea_sc ) ? 'filled' : 'empty'; ?>">
					<?php
					sea_show_layout( do_shortcode( $sea_sc ) );
					?>
				</div>
				<?php
			}

			if ( 'columns' == $sea_layout && ( ! empty( $sea_content ) || ( current_user_can( 'edit_theme_options' ) && is_customize_preview() ) ) ) {
				?>
				</div></div>
				<?php
			}
			?>

		</div>
	</div>
</div>
