<?php
/**
 * The template to display the copyright info in the footer
 *
 * @package SEA
 * @since SEA 1.0.10
 */

// Copyright area
?> 
<div class="footer_copyright_wrap">
	<div class="footer_copyright_inner">
		<div class="content_wrap">
			<div class="copyright_text">
				<?php
					$sea_copyright = sea_get_theme_option( 'copyright' );
					if ( ! empty( $sea_copyright ) ) {
						// Replace {{Y}} or {Y} with the current year
						$sea_copyright = str_replace( array( '{{Y}}', '{Y}' ), date( 'Y' ), $sea_copyright );
						// Replace {{...}} and ((...)) on the <i>...</i> and <b>...</b>
						$sea_copyright = sea_prepare_macros( $sea_copyright );
						// Display copyright
						echo wp_kses( nl2br( $sea_copyright ), 'sea_kses_content' );
					}
				?>
			</div>
		</div>
	</div>
</div>