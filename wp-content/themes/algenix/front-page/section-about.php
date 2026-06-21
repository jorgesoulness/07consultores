<div class="front_page_section front_page_section_about<?php
	$algenix_scheme = algenix_get_theme_option( 'front_page_about_scheme' );
	if ( ! empty( $algenix_scheme ) && ! algenix_is_inherit( $algenix_scheme ) ) {
		echo ' scheme_' . esc_attr( $algenix_scheme );
	}
	echo ' front_page_section_paddings_' . esc_attr( algenix_get_theme_option( 'front_page_about_paddings' ) );
	if ( algenix_get_theme_option( 'front_page_about_stack' ) ) {
		echo ' sc_stack_section_on';
	}
?>"
		<?php
		$algenix_css      = '';
		$algenix_bg_image = algenix_get_theme_option( 'front_page_about_bg_image' );
		if ( ! empty( $algenix_bg_image ) ) {
			$algenix_css .= 'background-image: url(' . esc_url( algenix_get_attachment_url( $algenix_bg_image ) ) . ');';
		}
		if ( ! empty( $algenix_css ) ) {
			echo ' style="' . esc_attr( $algenix_css ) . '"';
		}
		?>
>
<?php
	// Add anchor
	$algenix_anchor_icon = algenix_get_theme_option( 'front_page_about_anchor_icon' );
	$algenix_anchor_text = algenix_get_theme_option( 'front_page_about_anchor_text' );
if ( ( ! empty( $algenix_anchor_icon ) || ! empty( $algenix_anchor_text ) ) && shortcode_exists( 'trx_sc_anchor' ) ) {
	echo do_shortcode(
		'[trx_sc_anchor id="front_page_section_about"'
									. ( ! empty( $algenix_anchor_icon ) ? ' icon="' . esc_attr( $algenix_anchor_icon ) . '"' : '' )
									. ( ! empty( $algenix_anchor_text ) ? ' title="' . esc_attr( $algenix_anchor_text ) . '"' : '' )
									. ']'
	);
}
?>
	<div class="front_page_section_inner front_page_section_about_inner
	<?php
	if ( algenix_get_theme_option( 'front_page_about_fullheight' ) ) {
		echo ' algenix-full-height sc_layouts_flex sc_layouts_columns_middle';
	}
	?>
			"
			<?php
			$algenix_css           = '';
			$algenix_bg_mask       = algenix_get_theme_option( 'front_page_about_bg_mask' );
			$algenix_bg_color_type = algenix_get_theme_option( 'front_page_about_bg_color_type' );
			if ( 'custom' == $algenix_bg_color_type ) {
				$algenix_bg_color = algenix_get_theme_option( 'front_page_about_bg_color' );
			} elseif ( 'scheme_bg_color' == $algenix_bg_color_type ) {
				$algenix_bg_color = algenix_get_scheme_color( 'bg_color', $algenix_scheme );
			} else {
				$algenix_bg_color = '';
			}
			if ( ! empty( $algenix_bg_color ) && $algenix_bg_mask > 0 ) {
				$algenix_css .= 'background-color: ' . esc_attr(
					1 == $algenix_bg_mask ? $algenix_bg_color : algenix_hex2rgba( $algenix_bg_color, $algenix_bg_mask )
				) . ';';
			}
			if ( ! empty( $algenix_css ) ) {
				echo ' style="' . esc_attr( $algenix_css ) . '"';
			}
			?>
	>
		<div class="front_page_section_content_wrap front_page_section_about_content_wrap content_wrap">
			<?php
			// Caption
			$algenix_caption = algenix_get_theme_option( 'front_page_about_caption' );
			if ( ! empty( $algenix_caption ) || ( current_user_can( 'edit_theme_options' ) && is_customize_preview() ) ) {
				?>
				<h2 class="front_page_section_caption front_page_section_about_caption front_page_block_<?php echo ! empty( $algenix_caption ) ? 'filled' : 'empty'; ?>"><?php echo wp_kses( $algenix_caption, 'algenix_kses_content' ); ?></h2>
				<?php
			}

			// Description (text)
			$algenix_description = algenix_get_theme_option( 'front_page_about_description' );
			if ( ! empty( $algenix_description ) || ( current_user_can( 'edit_theme_options' ) && is_customize_preview() ) ) {
				?>
				<div class="front_page_section_description front_page_section_about_description front_page_block_<?php echo ! empty( $algenix_description ) ? 'filled' : 'empty'; ?>"><?php echo wp_kses( wpautop( $algenix_description ), 'algenix_kses_content' ); ?></div>
				<?php
			}

			// Content
			$algenix_content = algenix_get_theme_option( 'front_page_about_content' );
			if ( ! empty( $algenix_content ) || ( current_user_can( 'edit_theme_options' ) && is_customize_preview() ) ) {
				?>
				<div class="front_page_section_content front_page_section_about_content front_page_block_<?php echo ! empty( $algenix_content ) ? 'filled' : 'empty'; ?>">
					<?php
					$algenix_page_content_mask = '%%CONTENT%%';
					if ( strpos( $algenix_content, $algenix_page_content_mask ) !== false ) {
						$algenix_content = preg_replace(
							'/(\<p\>\s*)?' . $algenix_page_content_mask . '(\s*\<\/p\>)/i',
							sprintf(
								'<div class="front_page_section_about_source">%s</div>',
								apply_filters( 'the_content', get_the_content() )
							),
							$algenix_content
						);
					}
					algenix_show_layout( $algenix_content );
					?>
				</div>
				<?php
			}
			?>
		</div>
	</div>
</div>
