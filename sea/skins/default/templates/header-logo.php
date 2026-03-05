<?php
/**
 * The template to display the logo or the site name and the slogan in the Header
 *
 * @package SEA
 * @since SEA 1.0
 */

$sea_args = get_query_var( 'sea_logo_args' );

// Site logo
$sea_logo_type   = isset( $sea_args['type'] ) ? $sea_args['type'] : '';
$sea_logo_image  = sea_get_logo_image( $sea_logo_type );
$sea_logo_text   = sea_is_on( sea_get_theme_option( 'logo_text' ) ) ? get_bloginfo( 'name' ) : '';
$sea_logo_slogan = get_bloginfo( 'description', 'display' );
if ( ! empty( $sea_logo_image['logo'] ) || ! empty( $sea_logo_text ) ) {
	?><a class="sc_layouts_logo" href="<?php echo esc_url( home_url( '/' ) ); ?>">
		<?php
		if ( ! empty( $sea_logo_image['logo'] ) ) {
			if ( empty( $sea_logo_type ) && function_exists( 'the_custom_logo' ) && is_numeric( $sea_logo_image['logo'] ) && (int) $sea_logo_image['logo'] > 0 ) {
				the_custom_logo();
			} else {
				$sea_attr = sea_getimagesize( $sea_logo_image['logo'] );
				echo '<img src="' . esc_url( $sea_logo_image['logo'] ) . '"'
						. ( ! empty( $sea_logo_image['logo_retina'] ) ? ' srcset="' . esc_url( $sea_logo_image['logo_retina'] ) . ' 2x"' : '' )
						. ' alt="' . esc_attr( $sea_logo_text ) . '"'
						. ( ! empty( $sea_attr[3] ) ? ' ' . wp_kses_data( $sea_attr[3] ) : '' )
						. '>';
			}
		} else {
			sea_show_layout( sea_prepare_macros( $sea_logo_text ), '<span class="logo_text">', '</span>' );
			sea_show_layout( sea_prepare_macros( $sea_logo_slogan ), '<span class="logo_slogan">', '</span>' );
		}
		?>
	</a>
	<?php
}
