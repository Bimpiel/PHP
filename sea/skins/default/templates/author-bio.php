<?php
/**
 * The template to display the Author bio
 *
 * @package SEA
 * @since SEA 1.0
 */
?>

<div class="author_info author vcard"<?php
	if ( sea_is_on( sea_get_theme_option( 'seo_snippets' ) ) ) {
		?> itemprop="author" itemscope="itemscope" itemtype="<?php echo esc_attr( sea_get_protocol( true ) ); ?>//schema.org/Person"<?php
	}
?>>

	<div class="author_avatar"<?php
		if ( sea_is_on( sea_get_theme_option( 'seo_snippets' ) ) ) {
			?> itemprop="image"<?php
	}
	?>>
		<?php
		$sea_mult = sea_get_retina_multiplier();
		echo get_avatar( get_the_author_meta( 'user_email' ), 120 * $sea_mult );
		?>
	</div>

	<div class="author_description">
		<h6 class="author_title"<?php
			if ( sea_is_on( sea_get_theme_option( 'seo_snippets' ) ) ) {
				?> itemprop="name"<?php
			}
		?>><a class="author_link fn" href="<?php echo esc_url( get_author_posts_url( get_the_author_meta( 'ID' ) ) ); ?>" rel="author"><?php
			the_author();
		?></a></h6>
		<div class="author_label"><?php esc_html_e( 'About Author', 'sea' ); ?></div>
		<div class="author_bio"<?php
			if ( sea_is_on( sea_get_theme_option( 'seo_snippets' ) ) ) {
				?> itemprop="description"<?php
			}
		?>>
			<?php echo wp_kses( wpautop( get_the_author_meta( 'description' ) ), 'sea_kses_content' ); ?>
			<div class="author_links">
				<?php do_action( 'sea_action_user_meta', 'author-bio' ); ?>
			</div>
		</div>

	</div>

</div>
