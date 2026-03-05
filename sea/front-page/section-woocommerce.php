<?php
$sea_woocommerce_sc = sea_get_theme_option( 'front_page_woocommerce_products' );
if ( ! empty( $sea_woocommerce_sc ) ) {
	?><div class="front_page_section front_page_section_woocommerce<?php
		$sea_scheme = sea_get_theme_option( 'front_page_woocommerce_scheme' );
		if ( ! empty( $sea_scheme ) && ! sea_is_inherit( $sea_scheme ) ) {
			echo ' scheme_' . esc_attr( $sea_scheme );
		}
		echo ' front_page_section_paddings_' . esc_attr( sea_get_theme_option( 'front_page_woocommerce_paddings' ) );
		if ( sea_get_theme_option( 'front_page_woocommerce_stack' ) ) {
			echo ' sc_stack_section_on';
		}
	?>"
			<?php
			$sea_css      = '';
			$sea_bg_image = sea_get_theme_option( 'front_page_woocommerce_bg_image' );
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
		$sea_anchor_icon = sea_get_theme_option( 'front_page_woocommerce_anchor_icon' );
		$sea_anchor_text = sea_get_theme_option( 'front_page_woocommerce_anchor_text' );
		if ( ( ! empty( $sea_anchor_icon ) || ! empty( $sea_anchor_text ) ) && shortcode_exists( 'trx_sc_anchor' ) ) {
			echo do_shortcode(
				'[trx_sc_anchor id="front_page_section_woocommerce"'
											. ( ! empty( $sea_anchor_icon ) ? ' icon="' . esc_attr( $sea_anchor_icon ) . '"' : '' )
											. ( ! empty( $sea_anchor_text ) ? ' title="' . esc_attr( $sea_anchor_text ) . '"' : '' )
											. ']'
			);
		}
	?>
		<div class="front_page_section_inner front_page_section_woocommerce_inner
			<?php
			if ( sea_get_theme_option( 'front_page_woocommerce_fullheight' ) ) {
				echo ' sea-full-height sc_layouts_flex sc_layouts_columns_middle';
			}
			?>
				"
				<?php
				$sea_css      = '';
				$sea_bg_mask  = sea_get_theme_option( 'front_page_woocommerce_bg_mask' );
				$sea_bg_color_type = sea_get_theme_option( 'front_page_woocommerce_bg_color_type' );
				if ( 'custom' == $sea_bg_color_type ) {
					$sea_bg_color = sea_get_theme_option( 'front_page_woocommerce_bg_color' );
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
			<div class="front_page_section_content_wrap front_page_section_woocommerce_content_wrap content_wrap woocommerce">
				<?php
				// Content wrap with title and description
				$sea_caption     = sea_get_theme_option( 'front_page_woocommerce_caption' );
				$sea_description = sea_get_theme_option( 'front_page_woocommerce_description' );
				if ( ! empty( $sea_caption ) || ! empty( $sea_description ) || ( current_user_can( 'edit_theme_options' ) && is_customize_preview() ) ) {
					// Caption
					if ( ! empty( $sea_caption ) || ( current_user_can( 'edit_theme_options' ) && is_customize_preview() ) ) {
						?>
						<h2 class="front_page_section_caption front_page_section_woocommerce_caption front_page_block_<?php echo ! empty( $sea_caption ) ? 'filled' : 'empty'; ?>">
						<?php
							echo wp_kses( $sea_caption, 'sea_kses_content' );
						?>
						</h2>
						<?php
					}

					// Description (text)
					if ( ! empty( $sea_description ) || ( current_user_can( 'edit_theme_options' ) && is_customize_preview() ) ) {
						?>
						<div class="front_page_section_description front_page_section_woocommerce_description front_page_block_<?php echo ! empty( $sea_description ) ? 'filled' : 'empty'; ?>">
						<?php
							echo wp_kses( wpautop( $sea_description ), 'sea_kses_content' );
						?>
						</div>
						<?php
					}
				}

				// Content (widgets)
				?>
				<div class="front_page_section_output front_page_section_woocommerce_output list_products shop_mode_thumbs">
					<?php
					if ( 'products' == $sea_woocommerce_sc ) {
						$sea_woocommerce_sc_ids      = sea_get_theme_option( 'front_page_woocommerce_products_per_page' );
						$sea_woocommerce_sc_per_page = count( explode( ',', $sea_woocommerce_sc_ids ) );
					} else {
						$sea_woocommerce_sc_per_page = max( 1, (int) sea_get_theme_option( 'front_page_woocommerce_products_per_page' ) );
					}
					$sea_woocommerce_sc_columns = max( 1, min( $sea_woocommerce_sc_per_page, (int) sea_get_theme_option( 'front_page_woocommerce_products_columns' ) ) );
					echo do_shortcode(
						"[{$sea_woocommerce_sc}"
										. ( 'products' == $sea_woocommerce_sc
												? ' ids="' . esc_attr( $sea_woocommerce_sc_ids ) . '"'
												: '' )
										. ( 'product_category' == $sea_woocommerce_sc
												? ' category="' . esc_attr( sea_get_theme_option( 'front_page_woocommerce_products_categories' ) ) . '"'
												: '' )
										. ( 'best_selling_products' != $sea_woocommerce_sc
												? ' orderby="' . esc_attr( sea_get_theme_option( 'front_page_woocommerce_products_orderby' ) ) . '"'
													. ' order="' . esc_attr( sea_get_theme_option( 'front_page_woocommerce_products_order' ) ) . '"'
												: '' )
										. ' per_page="' . esc_attr( $sea_woocommerce_sc_per_page ) . '"'
										. ' columns="' . esc_attr( $sea_woocommerce_sc_columns ) . '"'
						. ']'
					);
					?>
				</div>
			</div>
		</div>
	</div>
	<?php
}
