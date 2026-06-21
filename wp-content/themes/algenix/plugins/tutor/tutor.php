<?php
/* Tutor LMS support functions
------------------------------------------------------------------------------- */

// Theme init priorities:
// 1 - register filters, that add/remove lists items for the Theme Options
if ( ! function_exists( 'algenix_tutor_theme_setup1' ) ) {
	add_action( 'after_setup_theme', 'algenix_tutor_theme_setup1', 1 );
	function algenix_tutor_theme_setup1() {
		add_filter( 'algenix_filter_list_sidebars', 'algenix_tutor_list_sidebars' );
	}
}

// Theme init priorities:
// 3 - add/remove Theme Options elements
if ( ! function_exists( 'algenix_tutor_theme_setup3' ) ) {
	add_action( 'after_setup_theme', 'algenix_tutor_theme_setup3', 3 );
	function algenix_tutor_theme_setup3() {
		if ( algenix_exists_tutor() ) {
			// Section 'Tutor'
			algenix_storage_merge_array(
				'options', '', array_merge(
					array(
						'tutor' => array(
							"title" => esc_html__( 'Tutor LMS', 'algenix' ),
							"desc" => wp_kses_data( __( 'Select parameters to display the Tutor LMS pages', 'algenix' ) ),
							'icon'  => 'icon-courses',
							"type" => "section"
							),
					),
					algenix_options_get_list_cpt_options( 'tutor' )
				)
			);
		}
	}
}


// Theme init priorities:
// 9 - register other filters (for installer, etc.)
if ( ! function_exists( 'algenix_tutor_theme_setup9' ) ) {
	add_action( 'after_setup_theme', 'algenix_tutor_theme_setup9', 9 );
	function algenix_tutor_theme_setup9() {
		if ( algenix_exists_tutor() ) {
			add_action( 'wp_enqueue_scripts', 'algenix_tutor_frontend_scripts', 1100 );
			add_action( 'trx_addons_action_load_scripts_front_tutor', 'algenix_tutor_frontend_scripts', 10, 1 );
			add_action( 'wp_enqueue_scripts', 'algenix_tutor_frontend_scripts_responsive', 2000 );
			add_action( 'trx_addons_action_load_scripts_front_tutor', 'algenix_tutor_frontend_scripts_responsive', 10, 1 );
			add_filter( 'algenix_filter_merge_styles', 'algenix_tutor_merge_styles' );
			add_filter( 'algenix_filter_merge_styles_responsive', 'algenix_tutor_merge_styles_responsive' );
			add_filter( 'algenix_filter_post_type_taxonomy', 'algenix_tutor_post_type_taxonomy', 10, 2 );
			add_action( 'algenix_action_override_theme_options', 'algenix_tutor_override_theme_options' );
			add_filter( 'algenix_filter_list_posts_types', 'algenix_tutor_list_post_types');
			add_filter( 'algenix_filter_detect_blog_mode', 'algenix_tutor_detect_blog_mode' );
			add_filter( 'trx_addons_filter_get_blog_title', 'algenix_tutor_get_blog_title' );
			add_filter( 'algenix_filter_get_post_categories', 'algenix_tutor_get_post_categories', 10, 2 );
			add_filter( 'tutor_course_thumbnail_size', 'algenix_tutor_course_thumbnail_size', 10, 2 );
			// Redirect templates to the skin
			add_filter( 'tutor_get_template_path', 'algenix_tutor_get_template_path', 10000, 2 );
			add_filter( 'tutor_get_template_part_path', 'algenix_tutor_get_template_part_path', 10000, 2 );
		}
		if ( is_admin() ) {
			add_filter( 'algenix_filter_tgmpa_required_plugins', 'algenix_tutor_tgmpa_required_plugins' );
			add_filter( 'algenix_filter_theme_plugins', 'algenix_tutor_theme_plugins' );
		}
	}
}


// Filter to add in the required plugins list
if ( !function_exists( 'algenix_tutor_tgmpa_required_plugins' ) ) {
	//Handler of the add_filter( 'algenix_filter_tgmpa_required_plugins', 'algenix_tutor_tgmpa_required_plugins' );
	function algenix_tutor_tgmpa_required_plugins( $list = array() ) {
		if ( algenix_storage_isset( 'required_plugins', 'tutor' ) && algenix_storage_get_array( 'required_plugins', 'tutor', 'install' ) !== false ) {
			$list[] = array(
					'name' 		=> algenix_storage_get_array( 'required_plugins', 'tutor', 'title' ),
					'slug' 		=> 'tutor',
					'required' 	=> false
				);
		}
		if ( algenix_storage_isset( 'required_plugins', 'tutor-lms-elementor-addons' ) && algenix_storage_get_array( 'required_plugins', 'tutor-lms-elementor-addons', 'install' ) !== false ) {
			$list[] = array(
					'name' 		=> algenix_storage_get_array( 'required_plugins', 'tutor-lms-elementor-addons', 'title' ),
					'slug' 		=> 'tutor-lms-elementor-addons',
					'required' 	=> false
				);
		}
		return $list;
	}
}


// Filter theme-supported plugins list
if ( ! function_exists( 'algenix_tutor_theme_plugins' ) ) {
	//Handler of the add_filter( 'algenix_filter_theme_plugins', 'algenix_tutor_theme_plugins' );
	function algenix_tutor_theme_plugins( $list = array() ) {
		return algenix_add_group_and_logo_to_slave( $list, 'tutor', 'tutor-' );
	}
}


// Check if Tutor LMS installed and activated
if ( ! function_exists( 'algenix_exists_tutor' ) ) {
	function algenix_exists_tutor() {
		return function_exists('tutor_utils');
	}
}

// Return a list of option names for Tutor LMS pages
if ( ! function_exists( 'algenix_tutor_get_options_page_ids' ) ) {
	function algenix_tutor_get_options_page_ids() {
		return apply_filters( 'algenix_filter_tutor_pages', array(
			'tutor_dashboard_page_id',
			'tutor_toc_page_id',
			'tutor_cart_page_id',
			'tutor_checkout_page_id',
			'course_archive_page',
			'instructor_register_page',
			'student_register_page'
		) );
	}
}

// Return true, if current page is any tutor page
if ( ! function_exists( 'algenix_is_tutor_page' ) ) {
	function algenix_is_tutor_page() {
		$rez = false;
		if ( algenix_exists_tutor() && ! is_search() && ! is_admin() ) {
			$rez = tutor_utils()->is_tutor_frontend_dashboard()
					|| tutor_utils()->get_course_builder_screen()
					|| is_post_type_archive( tutor()->course_post_type )
					|| is_tax( 'course-category' )
					|| is_tax( 'course-tag' )
					|| is_singular( array(
							tutor()->course_post_type,
							tutor()->lesson_post_type,
							tutor()->quiz_post_type,
							tutor()->assignment_post_type,
							tutor()->zoom_post_type,
							tutor()->meet_post_type,
						) )
					|| ( algenix_check_url( '/profile/' ) && algenix_check_url( 'view=student' ) )
					|| ( algenix_check_url( '/profile/' ) && algenix_check_url( 'view=instructor' ) );
			if ( ! $rez ) {
				$id = get_the_ID();
				if ( $id > 0 ) {
					foreach( algenix_tutor_get_options_page_ids() as $page ) {
						$page_id = (int)tutor_utils()->get_option( $page );
						if ( $page_id > 0 && is_page() && $id == $page_id ) {
							$rez = true;
							break;
						}
					}
				}
			}
		}
		return $rez;
	}
}

// Detect current blog mode
if ( ! function_exists( 'algenix_tutor_detect_blog_mode' ) ) {
	//Handler of the add_filter( 'algenix_filter_detect_blog_mode', 'algenix_tutor_detect_blog_mode' );
	function algenix_tutor_detect_blog_mode( $mode = '' ) {
		if ( algenix_is_tutor_page() ) {
			$mode = 'tutor';
		}
		return $mode;
	}
}


// Return taxonomy for current post type
if ( ! function_exists( 'algenix_tutor_post_type_taxonomy' ) ) {
	//Handler of the add_filter( 'algenix_filter_post_type_taxonomy', 'algenix_tutor_post_type_taxonomy', 10, 2 );
	function algenix_tutor_post_type_taxonomy( $tax = '', $post_type = '' ) {
		if ( algenix_exists_tutor() ) {
			if ( $post_type == tutor()->course_post_type ) {
				$tax = 'course-category';
			}
		}
		return $tax;
	}
}

// Show categories of the current course
if ( ! function_exists( 'algenix_tutor_get_post_categories' ) ) {
	//Handler of the add_filter( 'algenix_filter_get_post_categories', 'algenix_tutor_get_post_categories', 10, 2 );
	function algenix_tutor_get_post_categories( $cats = '', $args = array() ) {
		if ( algenix_exists_tutor() && get_post_type() == tutor()->course_post_type ) {
			$cat_sep = apply_filters(
									'algenix_filter_post_meta_cat_separator',
									'<span class="post_meta_item_cat_separator">' . ( ! isset( $args['cat_sep'] ) || ! empty( $args['cat_sep'] ) ? ', ' : ' ' ) . '</span>',
									$args
									);
			$cats = algenix_get_post_terms( $cat_sep, get_the_ID(), 'course-category' );
		}
		return $cats;
	}
}

// Enqueue styles for frontend
if ( ! function_exists( 'algenix_tutor_frontend_scripts' ) ) {
	//Handler of the add_action( 'wp_enqueue_scripts', 'algenix_tutor_frontend_scripts', 1100 );
	//Handler of the add_action( 'trx_addons_action_load_scripts_front_tutor', 'algenix_tutor_frontend_scripts', 10, 1 );
	function algenix_tutor_frontend_scripts( $force = false ) {
		algenix_enqueue_optimized( 'tutor', $force, array(
			'css' => array(
				'algenix-tutor' => array( 'src' => 'plugins/tutor/tutor.css' ),
			)
		) );
	}
}

// Enqueue responsive styles for frontend
if ( ! function_exists( 'algenix_tutor_frontend_scripts_responsive' ) ) {
	//Handler of the add_action( 'wp_enqueue_scripts', 'algenix_tutor_frontend_scripts_responsive', 2000 );
	//Handler of the add_action( 'trx_addons_action_load_scripts_front_tutor', 'algenix_tutor_frontend_scripts_responsive', 10, 1 );
	function algenix_tutor_frontend_scripts_responsive( $force = false ) {
		algenix_enqueue_optimized_responsive( 'tutor', $force, array(
			'css' => array(
				'algenix-tutor-responsive' => array( 'src' => 'plugins/tutor/tutor-responsive.css', 'media' => 'all' ),
			)
		) );
	}
}


// Merge custom styles
if ( ! function_exists( 'algenix_tutor_merge_styles' ) ) {
	//Handler of the add_filter('algenix_filter_merge_styles', 'algenix_tutor_merge_styles');
	function algenix_tutor_merge_styles( $list ) {
		$list[ 'plugins/tutor/tutor.css' ] = false;
		return $list;
	}
}

// Merge responsive styles
if ( ! function_exists( 'algenix_tutor_merge_styles_responsive' ) ) {
	//Handler of the add_filter('algenix_filter_merge_styles_responsive', 'algenix_tutor_merge_styles_responsive');
	function algenix_tutor_merge_styles_responsive( $list ) {
		$list[ 'plugins/tutor/tutor-responsive.css' ] = false;
		return $list;
	}
}


// Override options with stored page meta on 'tutor' pages
if ( ! function_exists( 'algenix_tutor_override_theme_options' ) ) {
	//Handler of the add_action( 'algenix_action_override_theme_options', 'algenix_tutor_override_theme_options' );
	function algenix_tutor_override_theme_options() {
		if ( algenix_is_tutor_page() ) {
			$id = (int)tutor_utils()->get_option( 'course_archive_page' );
			if ( 0 < $id ) {
				// Get Theme Options from the courses page
				$courses_meta = get_post_meta( $id, 'algenix_options', true );
				// Add (override) with current post (course) options
				if ( is_array( $courses_meta ) && count( $courses_meta ) > 0 ) {
					// Get Theme Options from the current post/page
					$options_meta = algenix_storage_get( 'options_meta' );
					if ( is_array( $options_meta ) ) {
						$courses_meta = array_merge( $courses_meta, $options_meta );
					}
					algenix_storage_set( 'options_meta', $courses_meta );
				}
			}
		}
	}
}


// Check if meta box is allowed
if ( ! function_exists( 'algenix_tutor_allow_override_options' ) ) {
	if ( ! ALGENIX_THEME_FREE ) {
		add_filter( 'algenix_filter_allow_override_options', 'algenix_tutor_allow_override_options', 10, 2);
	}
	function algenix_tutor_allow_override_options( $allow, $post_type ) {
		return $allow || ( algenix_exists_tutor() && tutor()->course_post_type == $post_type );
	}
}


// Return current page title
if ( !function_exists( 'algenix_tutor_get_blog_title' ) ) {
	//Handler of the add_filter( 'trx_addons_filter_get_blog_title', 'algenix_tutor_get_blog_title' );
	function algenix_tutor_get_blog_title( $title = '' ) {
		if ( ! algenix_exists_trx_addons() && algenix_exists_tutor() && is_post_type_archive( tutor()->course_post_type ) ) {
			$id = (int)tutor_utils()->get_option( 'course_archive_page' );
			$title = $id ? get_the_title( $id ) : esc_html__( 'Tutor LMS', 'algenix' );
		}
		return $title;
	}
}


// Add 'course' to the list of the supported post-types
if ( ! function_exists( 'algenix_tutor_list_post_types' ) ) {
	//Handler of the add_filter( 'algenix_filter_list_posts_types', 'algenix_tutor_list_post_types');
	function algenix_tutor_list_post_types( $list = array() ) {
		if ( algenix_exists_tutor() ) {
			$list[ tutor()->course_post_type ] = esc_html__( 'Courses', 'algenix' );
		}
		return $list;
	}
}



// Redirect Tutor templates to the skin
//------------------------------------------------------------------------

// Search theme-specific template's part in the skin dir (if exists)
if ( ! function_exists( 'algenix_tutor_get_template_part_path' ) ) {
	//Handler of the add_filter( 'tutor_get_template_part_path', 'algenix_tutor_get_template_part_path', 10000, 2 );
	function algenix_tutor_get_template_part_path( $path, $template ) {
		$theme_dir = apply_filters( 'algenix_filter_get_theme_file_dir', '', "tutor/template.php" );
		if ( '' != $theme_dir ) {
			$path = $theme_dir;
		}
		return $path;
	}
}

// Search theme-specific template in the skin dir (if exists)
if ( ! function_exists( 'algenix_tutor_get_template_path' ) ) {
	//Handler of the add_filter( 'tutor_get_template_path', 'algenix_tutor_get_template_path', 10000, 5 );
	function algenix_tutor_get_template_path( $path, $template ) {
		$theme_dir = apply_filters( 'algenix_filter_get_theme_file_dir', '', "tutor/{$template}.php" );
		if ( '' != $theme_dir ) {
			$path = $theme_dir;
		}
		return $path;
	}
}



// Add Tutor specific items into lists
//------------------------------------------------------------------------

// Add sidebar
if ( ! function_exists( 'algenix_tutor_list_sidebars' ) ) {
	//Handler of the add_filter( 'algenix_filter_list_sidebars', 'algenix_tutor_list_sidebars' );
	function algenix_tutor_list_sidebars( $list = array() ) {
		$list['tutor_widgets'] = array(
			'name'        => esc_html__( 'Tutor Widgets', 'algenix' ),
			'description' => esc_html__( 'Widgets to be shown on the Tutor LMS pages', 'algenix' ),
		);
		return $list;
	}
}



// Decorate courses
//------------------------------------------------------------------------

// Replace a Tutor thumbsize with a theme-specific one
if ( ! function_exists( 'algenix_tutor_course_thumbnail_size' ) ) {
	//Handler of the add_filter( 'tutor_course_thumbnail_size', 'algenix_tutor_course_thumbnail_size', 10, 2 );
	function algenix_tutor_course_thumbnail_size( $thumb_size ) {
		$thumb_size = algenix_get_thumb_size( 'big' );
		return $thumb_size;
	}
}

// Add plugin-specific colors and fonts to the custom CSS
if ( algenix_exists_tutor() ) {
	$algenix_fdir = algenix_get_file_dir( 'plugins/tutor/tutor-style.php' );
	if ( ! empty( $algenix_fdir ) ) {
		require_once $algenix_fdir;
	}
}
