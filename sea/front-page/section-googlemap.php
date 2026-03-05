<div class="front_page_section front_page_section_googlemap<?php
	$sea_scheme = sea_get_theme_option( 'front_page_googlemap_scheme' );
	if ( ! empty( $sea_scheme ) && ! sea_is_inherit( $sea_scheme ) ) {
		echo ' scheme_' . esc_attr( $sea_scheme );
	}
	echo ' front_page_section_paddings_' . esc_attr( sea_get_theme_option( 'front_page_googlemap_paddings' ) );
	if ( sea_get_theme_option( 'front_page_googlemap_stack' ) ) {
		echo ' sc_stack_section_on';
	}
?>"
		<?php
		$sea_css      = '';
		$sea_bg_image = sea_get_theme_option( 'front_page_googlemap_bg_image' );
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
	$sea_anchor_icon = sea_get_theme_option( 'front_page_googlemap_anchor_icon' );
	$sea_anchor_text = sea_get_theme_option( 'front_page_googlemap_anchor_text' );
if ( ( ! empty( $sea_anchor_icon ) || ! empty( $sea_anchor_text ) ) && shortcode_exists( 'trx_sc_anchor' ) ) {
	echo do_shortcode(
		'[trx_sc_anchor id="front_page_section_googlemap"'
									. ( ! empty( $sea_anchor_icon ) ? ' icon="' . esc_attr( $sea_anchor_icon ) . '"' : '' )
									. ( ! empty( $sea_anchor_text ) ? ' title="' . esc_attr( $sea_anchor_text ) . '"' : '' )
									. ']'
	);
}
?>
	<div class="front_page_section_inner front_page_section_googlemap_inner
		<?php
		$sea_layout = sea_get_theme_option( 'front_page_googlemap_layout' );
		echo ' front_page_section_layout_' . esc_attr( $sea_layout );
		if ( sea_get_theme_option( 'front_page_googlemap_fullheight' ) ) {
			echo ' sea-full-height sc_layouts_flex sc_layouts_columns_middle';
		}
		?>
		"
			<?php
			$sea_css      = '';
			$sea_bg_mask  = sea_get_theme_option( 'front_page_googlemap_bg_mask' );
			$sea_bg_color_type = sea_get_theme_option( 'front_page_googlemap_bg_color_type' );
			if ( 'custom' == $sea_bg_color_type ) {
				$sea_bg_color = sea_get_theme_option( 'front_page_googlemap_bg_color' );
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
		<div class="front_page_section_content_wrap front_page_section_googlemap_content_wrap
		<?php
		if ( 'fullwidth' != $sea_layout ) {
			echo ' content_wrap';
		}
		?>
		">
			<?php
			// Content wrap with title and description
			$sea_caption     = sea_get_theme_option( 'front_page_googlemap_caption' );
			$sea_description = sea_get_theme_option( 'front_page_googlemap_description' );
			if ( ! empty( $sea_caption ) || ! empty( $sea_description ) || ( current_user_can( 'edit_theme_options' ) && is_customize_preview() ) ) {
				if ( 'fullwidth' == $sea_layout ) {
					?>
					<div class="content_wrap">
					<?php
				}
					// Caption
				if ( ! empty( $sea_caption ) || ( current_user_can( 'edit_theme_options' ) && is_customize_preview() ) ) {
					?>
					<h2 class="front_page_section_caption front_page_section_googlemap_caption front_page_block_<?php echo ! empty( $sea_caption ) ? 'filled' : 'empty'; ?>">
					<?php
					echo wp_kses( $sea_caption, 'sea_kses_content' );
					?>
					</h2>
					<?php
				}

					// Description (text)
				if ( ! empty( $sea_description ) || ( current_user_can( 'edit_theme_options' ) && is_customize_preview() ) ) {
					?>
					<div class="front_page_section_description front_page_section_googlemap_description front_page_block_<?php echo ! empty( $sea_description ) ? 'filled' : 'empty'; ?>">
					<?php
					echo wp_kses( wpautop( $sea_description ), 'sea_kses_content' );
					?>
					</div>
					<?php
				}
				if ( 'fullwidth' == $sea_layout ) {
					?>
					</div>
					<?php
				}
			}

			// Content (text)
			$sea_content = sea_get_theme_option( 'front_page_googlemap_content' );
			if ( ! empty( $sea_content ) || ( current_user_can( 'edit_theme_options' ) && is_customize_preview() ) ) {
				if ( 'columns' == $sea_layout ) {
					?>
					<div class="front_page_section_columns front_page_section_googlemap_columns columns_wrap">
						<div class="column-1_3">
					<?php
				} elseif ( 'fullwidth' == $sea_layout ) {
					?>
					<div class="content_wrap">
					<?php
				}

				?>
				<div class="front_page_section_content front_page_section_googlemap_content front_page_block_<?php echo ! empty( $sea_content ) ? 'filled' : 'empty'; ?>">
				<?php
					echo wp_kses( $sea_content, 'sea_kses_content' );
				?>
				</div>
				<?php

				if ( 'columns' == $sea_layout ) {
					?>
					</div><div class="column-2_3">
					<?php
				} elseif ( 'fullwidth' == $sea_layout ) {
					?>
					</div>
					<?php
				}
			}

			// Widgets output
			?>
			<div class="front_page_section_output front_page_section_googlemap_output">
				<?php
				if ( is_active_sidebar( 'front_page_googlemap_widgets' ) ) {
					dynamic_sidebar( 'front_page_googlemap_widgets' );
				} elseif ( current_user_can( 'edit_theme_options' ) ) {
					if ( ! sea_exists_trx_addons() ) {
						sea_customizer_need_trx_addons_message();
					} else {
						sea_customizer_need_widgets_message( 'front_page_googlemap_caption', 'ThemeREX Addons - Google map' );
					}
				}
				?>
			</div>
			<?php

			if ( 'columns' == $sea_layout && ( ! empty( $sea_content ) || ( current_user_can( 'edit_theme_options' ) && is_customize_preview() ) ) ) {
				?>
				</div></div>
				<?php
			}
			?>
		</div>
	</div>
</div>
