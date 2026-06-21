<?php
/**
 * The template to display the user's avatar, bio and socials on the Author page
 *
 * @package ALGENIX
 * @since ALGENIX 1.71.0
 */
?>

<div class="author_page author vcard"<?php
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

	<h4 class="author_title"<?php
		if ( algenix_is_on( algenix_get_theme_option( 'seo_snippets' ) ) ) {
			?> itemprop="name"<?php
		}
	?>><span class="fn"><?php the_author(); ?></span></h4>

	<?php
	$algenix_author_description = get_the_author_meta( 'description' );
	if ( ! empty( $algenix_author_description ) ) {
		?>
		<div class="author_bio"<?php
			if ( algenix_is_on( algenix_get_theme_option( 'seo_snippets' ) ) ) {
				?> itemprop="description"<?php
			}
		?>><?php echo wp_kses( wpautop( $algenix_author_description ), 'algenix_kses_content' ); ?></div>
		<?php
	}
	?>

	<div class="author_details">
		<span class="author_posts_total">
			<?php
			$algenix_posts_total = count_user_posts( get_the_author_meta('ID'), 'post' );	// get_the_author_posts() return posts number by post_type from first post in the result
			if ( $algenix_posts_total > 0 ) {
				// Translators: Add the author's posts number to the message
				echo wp_kses( sprintf( _n( '%s article published', '%s articles published', $algenix_posts_total, 'algenix' ),
										'<span class="author_posts_total_value">' . number_format_i18n( $algenix_posts_total ) . '</span>'
								 		),
							'algenix_kses_content'
							);
			} else {
				esc_html_e( 'No posts published.', 'algenix' );
			}
			?>
		</span><?php
			ob_start();
			do_action( 'algenix_action_user_meta', 'author-page' );
			$algenix_socials = ob_get_contents();
			ob_end_clean();
			algenix_show_layout( $algenix_socials,
				'<span class="author_socials"><span class="author_socials_caption">' . esc_html__( 'Follow:', 'algenix' ) . '</span>',
				'</span>'
			);
		?>
	</div>

</div>
