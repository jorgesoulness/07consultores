<?php
/**
 * The template to display the Author bio
 *
 * @package ALGENIX
 * @since ALGENIX 1.0
 */
?>

<div class="author_info author vcard"<?php
	if ( algenix_is_on( algenix_get_theme_option( 'seo_snippets' ) ) ) {
		?> itemprop="author" itemscope="itemscope" itemtype="<?php echo esc_attr( algenix_get_protocol( true ) ); ?>//schema.org/Person"<?php
	}
?>>

	<div class="author_avatar"<?php
		if ( algenix_is_on( algenix_get_theme_option( 'seo_snippets' ) ) ) {
			?> itemprop="image"<?php
	}
	?>>
		<?php
		$algenix_mult = algenix_get_retina_multiplier();
		echo get_avatar( get_the_author_meta( 'user_email' ), 120 * $algenix_mult );
		?>
	</div>

	<div class="author_description">
		<h6 class="author_title"<?php
			if ( algenix_is_on( algenix_get_theme_option( 'seo_snippets' ) ) ) {
				?> itemprop="name"<?php
			}
		?>><a class="author_link fn" href="<?php echo esc_url( get_author_posts_url( get_the_author_meta( 'ID' ) ) ); ?>" rel="author"><?php
			the_author();
		?></a></h6>
		<div class="author_label"><?php esc_html_e( 'About Author', 'algenix' ); ?></div>
		<div class="author_bio"<?php
			if ( algenix_is_on( algenix_get_theme_option( 'seo_snippets' ) ) ) {
				?> itemprop="description"<?php
			}
		?>>
			<?php echo wp_kses( wpautop( get_the_author_meta( 'description' ) ), 'algenix_kses_content' ); ?>
			<div class="author_links">
				<?php do_action( 'algenix_action_user_meta', 'author-bio' ); ?>
			</div>
		</div>

	</div>

</div>
