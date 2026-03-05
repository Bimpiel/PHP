<div class="front_page_section front_page_section_about<?php
	$sea_scheme = sea_get_theme_option( 'front_page_about_scheme' );
	if ( ! empty( $sea_scheme ) && ! sea_is_inherit( $sea_scheme ) ) {
		echo ' scheme_' . esc_attr( $sea_scheme );
	}
	echo ' front_page_section_paddings_' . esc_attr( sea_get_theme_option( 'front_page_about_paddings' ) );
	if ( sea_get_theme_option( 'front_page_about_stack' ) ) {
		echo ' sc_stack_section_on';
	}
?>"
		<?php
		$sea_css      = '';
		$sea_bg_image = sea_get_theme_option( 'front_page_about_bg_image' );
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
	$sea_anchor_icon = sea_get_theme_option( 'front_page_about_anchor_icon' );
	$sea_anchor_text = sea_get_theme_option( 'front_page_about_anchor_text' );
if ( ( ! empty( $sea_anchor_icon ) || ! empty( $sea_anchor_text ) ) && shortcode_exists( 'trx_sc_anchor' ) ) {
	echo do_shortcode(
		'[trx_sc_anchor id="front_page_section_about"'
									. ( ! empty( $sea_anchor_icon ) ? ' icon="' . esc_attr( $sea_anchor_icon ) . '"' : '' )
									. ( ! empty( $sea_anchor_text ) ? ' title="' . esc_attr( $sea_anchor_text ) . '"' : '' )
									. ']'
	);
}
?>
	<div class="front_page_section_inner front_page_section_about_inner
	<?php
	if ( sea_get_theme_option( 'front_page_about_fullheight' ) ) {
		echo ' sea-full-height sc_layouts_flex sc_layouts_columns_middle';
	}
	?>
			"
			<?php
			$sea_css           = '';
			$sea_bg_mask       = sea_get_theme_option( 'front_page_about_bg_mask' );
			$sea_bg_color_type = sea_get_theme_option( 'front_page_about_bg_color_type' );
			if ( 'custom' == $sea_bg_color_type ) {
				$sea_bg_color = sea_get_theme_option( 'front_page_about_bg_color' );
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
		<div class="front_page_section_content_wrap front_page_section_about_content_wrap content_wrap">
			<?php
			// Caption
			$sea_caption = sea_get_theme_option( 'front_page_about_caption' );
			if ( ! empty( $sea_caption ) || ( current_user_can( 'edit_theme_options' ) && is_customize_preview() ) ) {
				?>
				<h2 class="front_page_section_caption front_page_section_about_caption front_page_block_<?php echo ! empty( $sea_caption ) ? 'filled' : 'empty'; ?>"><?php echo wp_kses( $sea_caption, 'sea_kses_content' ); ?></h2>
				<?php
			}

			// Description (text)
			$sea_description = sea_get_theme_option( 'front_page_about_description' );
			if ( ! empty( $sea_description ) || ( current_user_can( 'edit_theme_options' ) && is_customize_preview() ) ) {
				?>
				<div class="front_page_section_description front_page_section_about_description front_page_block_<?php echo ! empty( $sea_description ) ? 'filled' : 'empty'; ?>"><?php echo wp_kses( wpautop( $sea_description ), 'sea_kses_content' ); ?></div>
				<?php
			}

			// Content
			$sea_content = sea_get_theme_option( 'front_page_about_content' );
			if ( ! empty( $sea_content ) || ( current_user_can( 'edit_theme_options' ) && is_customize_preview() ) ) {
				?>
				<div class="front_page_section_content front_page_section_about_content front_page_block_<?php echo ! empty( $sea_content ) ? 'filled' : 'empty'; ?>">
					<?php
					$sea_page_content_mask = '%%CONTENT%%';
					if ( strpos( $sea_content, $sea_page_content_mask ) !== false ) {
						$sea_content = preg_replace(
							'/(\<p\>\s*)?' . $sea_page_content_mask . '(\s*\<\/p\>)/i',
							sprintf(
								'<div class="front_page_section_about_source">%s</div>',
								apply_filters( 'the_content', get_the_content() )
							),
							$sea_content
						);
					}
					sea_show_layout( $sea_content );
					?>
				</div>
				<?php
			}
			?>
		</div>
	</div>
</div>
