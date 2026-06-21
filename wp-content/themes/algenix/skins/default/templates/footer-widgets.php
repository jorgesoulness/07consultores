<?php
/**
 * The template to display the widgets area in the footer
 *
 * @package ALGENIX
 * @since ALGENIX 1.0.10
 */

// Footer sidebar
$algenix_footer_name    = algenix_get_theme_option( 'footer_widgets' );
$algenix_footer_present = ! algenix_is_off( $algenix_footer_name ) && is_active_sidebar( $algenix_footer_name );
if ( $algenix_footer_present ) {
	algenix_storage_set( 'current_sidebar', 'footer' );
	ob_start();
	if ( is_active_sidebar( $algenix_footer_name ) ) {
		dynamic_sidebar( $algenix_footer_name );
	}
	$algenix_out = trim( ob_get_contents() );
	ob_end_clean();
	if ( ! empty( $algenix_out ) ) {
		$algenix_out          = preg_replace( "/<\\/aside>[\r\n\s]*<aside/", '</aside><aside', $algenix_out );
		$algenix_need_columns = true;   //or check: strpos($algenix_out, 'columns_wrap')===false;
		if ( $algenix_need_columns ) {
			$algenix_columns = max( 0, (int) algenix_get_theme_option( 'footer_columns' ) );			
			if ( 0 == $algenix_columns ) {
				$algenix_columns = min( 4, max( 1, algenix_tags_count( $algenix_out, 'aside' ) ) );
			}
			if ( $algenix_columns > 1 ) {
				$algenix_out = preg_replace( '/<aside([^>]*)class="widget/', '<aside$1class="column-1_' . esc_attr( $algenix_columns ) . ' widget', $algenix_out );
			} else {
				$algenix_need_columns = false;
			}
		}
		?>
		<div class="footer_widgets_wrap widget_area sc_layouts_row">
			<?php do_action( 'algenix_action_before_sidebar_wrap', 'footer' ); ?>
			<div class="footer_widgets_inner widget_area_inner">
				<div class="content_wrap">
					<?php
					if ( $algenix_need_columns ) {
						?>
						<div class="columns_wrap">
						<?php
					}
					do_action( 'algenix_action_before_sidebar', 'footer' );
					algenix_show_layout( $algenix_out );
					do_action( 'algenix_action_after_sidebar', 'footer' );
					if ( $algenix_need_columns ) {
						?>
						</div>
						<?php
					}
					?>
				</div>
			</div>
			<?php do_action( 'algenix_action_after_sidebar_wrap', 'footer' ); ?>
		</div>
		<?php
	}
}
