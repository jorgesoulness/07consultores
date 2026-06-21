<?php
/**
 * The template to display Admin notices
 *
 * @package ALGENIX
 * @since ALGENIX 1.0.1
 */

$algenix_theme_slug = get_template();
$algenix_theme_obj  = wp_get_theme( $algenix_theme_slug );
?>
<div class="algenix_admin_notice algenix_welcome_notice notice notice-info is-dismissible" data-notice="admin">
	<?php
	// Theme image
	$algenix_theme_img = algenix_get_file_url( 'screenshot.jpg' );
	if ( '' != $algenix_theme_img ) {
		?>
		<div class="algenix_notice_image"><img src="<?php echo esc_url( $algenix_theme_img ); ?>" alt="<?php esc_attr_e( 'Theme screenshot', 'algenix' ); ?>"></div>
		<?php
	}

	// Title
	?>
	<h3 class="algenix_notice_title">
		<?php
		echo esc_html(
			sprintf(
				// Translators: Add theme name and version to the 'Welcome' message
				__( 'Welcome to %1$s v.%2$s', 'algenix' ),
				$algenix_theme_obj->get( 'Name' ) . ( ALGENIX_THEME_FREE ? ' ' . __( 'Free', 'algenix' ) : '' ),
				$algenix_theme_obj->get( 'Version' )
			)
		);
		?>
	</h3>
	<?php

	// Description
	?>
	<div class="algenix_notice_text">
		<p class="algenix_notice_text_description">
			<?php
			echo str_replace( '. ', '.<br>', wp_kses_data( $algenix_theme_obj->description ) );
			?>
		</p>
		<p class="algenix_notice_text_info">
			<?php
			echo wp_kses_data( __( 'Attention! Plugin "ThemeREX Addons" is required! Please, install and activate it!', 'algenix' ) );
			?>
		</p>
	</div>
	<?php

	// Buttons
	?>
	<div class="algenix_notice_buttons">
		<?php
		// Link to the page 'About Theme'
		?>
		<a href="<?php echo esc_url( admin_url() . 'themes.php?page=algenix_about' ); ?>" class="button button-primary"><i class="dashicons dashicons-nametag"></i> 
			<?php
			echo esc_html__( 'Install plugin "ThemeREX Addons"', 'algenix' );
			?>
		</a>
	</div>
</div>
