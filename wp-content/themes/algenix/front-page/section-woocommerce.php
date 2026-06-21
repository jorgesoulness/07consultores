<?php
$algenix_woocommerce_sc = algenix_get_theme_option( 'front_page_woocommerce_products' );
if ( ! empty( $algenix_woocommerce_sc ) ) {
	?><div class="front_page_section front_page_section_woocommerce<?php
		$algenix_scheme = algenix_get_theme_option( 'front_page_woocommerce_scheme' );
		if ( ! empty( $algenix_scheme ) && ! algenix_is_inherit( $algenix_scheme ) ) {
			echo ' scheme_' . esc_attr( $algenix_scheme );
		}
		echo ' front_page_section_paddings_' . esc_attr( algenix_get_theme_option( 'front_page_woocommerce_paddings' ) );
		if ( algenix_get_theme_option( 'front_page_woocommerce_stack' ) ) {
			echo ' sc_stack_section_on';
		}
	?>"
			<?php
			$algenix_css      = '';
			$algenix_bg_image = algenix_get_theme_option( 'front_page_woocommerce_bg_image' );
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
		$algenix_anchor_icon = algenix_get_theme_option( 'front_page_woocommerce_anchor_icon' );
		$algenix_anchor_text = algenix_get_theme_option( 'front_page_woocommerce_anchor_text' );
		if ( ( ! empty( $algenix_anchor_icon ) || ! empty( $algenix_anchor_text ) ) && shortcode_exists( 'trx_sc_anchor' ) ) {
			echo do_shortcode(
				'[trx_sc_anchor id="front_page_section_woocommerce"'
											. ( ! empty( $algenix_anchor_icon ) ? ' icon="' . esc_attr( $algenix_anchor_icon ) . '"' : '' )
											. ( ! empty( $algenix_anchor_text ) ? ' title="' . esc_attr( $algenix_anchor_text ) . '"' : '' )
											. ']'
			);
		}
	?>
		<div class="front_page_section_inner front_page_section_woocommerce_inner
			<?php
			if ( algenix_get_theme_option( 'front_page_woocommerce_fullheight' ) ) {
				echo ' algenix-full-height sc_layouts_flex sc_layouts_columns_middle';
			}
			?>
				"
				<?php
				$algenix_css      = '';
				$algenix_bg_mask  = algenix_get_theme_option( 'front_page_woocommerce_bg_mask' );
				$algenix_bg_color_type = algenix_get_theme_option( 'front_page_woocommerce_bg_color_type' );
				if ( 'custom' == $algenix_bg_color_type ) {
					$algenix_bg_color = algenix_get_theme_option( 'front_page_woocommerce_bg_color' );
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
			<div class="front_page_section_content_wrap front_page_section_woocommerce_content_wrap content_wrap woocommerce">
				<?php
				// Content wrap with title and description
				$algenix_caption     = algenix_get_theme_option( 'front_page_woocommerce_caption' );
				$algenix_description = algenix_get_theme_option( 'front_page_woocommerce_description' );
				if ( ! empty( $algenix_caption ) || ! empty( $algenix_description ) || ( current_user_can( 'edit_theme_options' ) && is_customize_preview() ) ) {
					// Caption
					if ( ! empty( $algenix_caption ) || ( current_user_can( 'edit_theme_options' ) && is_customize_preview() ) ) {
						?>
						<h2 class="front_page_section_caption front_page_section_woocommerce_caption front_page_block_<?php echo ! empty( $algenix_caption ) ? 'filled' : 'empty'; ?>">
						<?php
							echo wp_kses( $algenix_caption, 'algenix_kses_content' );
						?>
						</h2>
						<?php
					}

					// Description (text)
					if ( ! empty( $algenix_description ) || ( current_user_can( 'edit_theme_options' ) && is_customize_preview() ) ) {
						?>
						<div class="front_page_section_description front_page_section_woocommerce_description front_page_block_<?php echo ! empty( $algenix_description ) ? 'filled' : 'empty'; ?>">
						<?php
							echo wp_kses( wpautop( $algenix_description ), 'algenix_kses_content' );
						?>
						</div>
						<?php
					}
				}

				// Content (widgets)
				?>
				<div class="front_page_section_output front_page_section_woocommerce_output list_products shop_mode_thumbs">
					<?php
					if ( 'products' == $algenix_woocommerce_sc ) {
						$algenix_woocommerce_sc_ids      = algenix_get_theme_option( 'front_page_woocommerce_products_per_page' );
						$algenix_woocommerce_sc_per_page = count( explode( ',', $algenix_woocommerce_sc_ids ) );
					} else {
						$algenix_woocommerce_sc_per_page = max( 1, (int) algenix_get_theme_option( 'front_page_woocommerce_products_per_page' ) );
					}
					$algenix_woocommerce_sc_columns = max( 1, min( $algenix_woocommerce_sc_per_page, (int) algenix_get_theme_option( 'front_page_woocommerce_products_columns' ) ) );
					echo do_shortcode(
						"[{$algenix_woocommerce_sc}"
										. ( 'products' == $algenix_woocommerce_sc
												? ' ids="' . esc_attr( $algenix_woocommerce_sc_ids ) . '"'
												: '' )
										. ( 'product_category' == $algenix_woocommerce_sc
												? ' category="' . esc_attr( algenix_get_theme_option( 'front_page_woocommerce_products_categories' ) ) . '"'
												: '' )
										. ( 'best_selling_products' != $algenix_woocommerce_sc
												? ' orderby="' . esc_attr( algenix_get_theme_option( 'front_page_woocommerce_products_orderby' ) ) . '"'
													. ' order="' . esc_attr( algenix_get_theme_option( 'front_page_woocommerce_products_order' ) ) . '"'
												: '' )
										. ' per_page="' . esc_attr( $algenix_woocommerce_sc_per_page ) . '"'
										. ' columns="' . esc_attr( $algenix_woocommerce_sc_columns ) . '"'
						. ']'
					);
					?>
				</div>
			</div>
		</div>
	</div>
	<?php
}
