<?php
/**
 * Front-end assets: one stylesheet, self-hosted font, and scripts only where needed.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Versioned URL for a theme file, busting caches when the file changes.
 */
function yea_asset_version( $relative_path ) {
	$file = get_template_directory() . '/' . ltrim( $relative_path, '/' );
	return file_exists( $file ) ? YEA_VERSION . '.' . filemtime( $file ) : YEA_VERSION;
}

function yea_asset_url( $relative_path ) {
	return get_template_directory_uri() . '/' . ltrim( $relative_path, '/' );
}

/**
 * Whether the current request renders a Contact Form 7 form.
 */
function yea_page_has_contact_form() {
	if ( ! is_singular() ) {
		return false;
	}
	$post = get_queried_object();
	if ( ! $post instanceof WP_Post ) {
		return false;
	}
	$content = (string) $post->post_content;
	return has_shortcode( $content, 'contact-form-7' )
		|| has_shortcode( $content, 'contact-form' )
		|| has_block( 'contact-form-7/contact-form-selector', $post )
		|| false !== strpos( $content, 'wpcf7' );
}

function yea_enqueue_scripts() {
	wp_enqueue_style( 'yea-app', yea_asset_url( 'assets/css/app.css' ), array(), yea_asset_version( 'assets/css/app.css' ) );
	wp_add_inline_style( 'yea-app', yea_get_theme_css_variables() );
	// Keep saved Gutenberg image sizes and grid settings from changing partner mark alignment.
	wp_add_inline_style( 'yea-app', '
		.logo-wall-grid.wp-block-group {
			grid-template-columns: repeat(5, minmax(0, 1fr)) !important;
			gap: 12px;
		}
		.logo-wall-grid .logo-wall-card, .logos .logo-box {
			grid-template-columns: minmax(0, 1fr);
			min-width: 0;
			padding: 8px;
		}
		.logo-wall-card .partner-logo-frame,
		.logo-wall-card .partner-logo-frame figure {
			grid-template-columns: minmax(0, 1fr);
			min-width: 0;
		}
		.partner-logo-frame figure a { display: block; width: 100%; }
		.logo-wall-grid .logo-wall-card img, .logos .logo-box img {
			display: block;
			width: 100% !important;
			max-width: 180px;
			height: clamp(96px, 11vw, 124px) !important;
			max-height: none;
			margin: auto;
			object-fit: contain !important;
			object-position: center;
		}
		@media (max-width: 900px) {
			.logo-wall-grid.wp-block-group { grid-template-columns: repeat(3, minmax(0, 1fr)) !important; }
		}
		@media (max-width: 480px) {
			.logo-wall-grid.wp-block-group { grid-template-columns: repeat(2, minmax(0, 1fr)) !important; }
		}
	' );

	if ( is_page_template( array( 'page-project-directory', 'page-project-directory.html' ) ) ) {
		wp_enqueue_script( 'yea-project-directory', yea_asset_url( 'js/project-directory.js' ), array(), yea_asset_version( 'js/project-directory.js' ), array( 'in_footer' => true, 'strategy' => 'defer' ) );
	}

	if ( is_page_template( array( 'page-award-portal', 'page-award-portal.html' ) ) ) {
		wp_enqueue_style( 'yea-award-portal', yea_asset_url( 'assets/css/components/award-portal.css' ), array( 'yea-app' ), yea_asset_version( 'assets/css/components/award-portal.css' ) );
		wp_enqueue_script( 'yea-award-portal', yea_asset_url( 'js/award-portal.js' ), array( 'yea-theme' ), yea_asset_version( 'js/award-portal.js' ), true );
		wp_localize_script( 'yea-award-portal', 'yeaAward', array( 'deliveryRoot' => esc_url_raw( rest_url( 'yea/v1/award-delivery/' ) ) ) );
	}

	if ( is_singular() ) {
		wp_enqueue_script( 'yea-editorial', yea_asset_url( 'js/editorial.js' ), array(), yea_asset_version( 'js/editorial.js' ), array( 'in_footer' => true, 'strategy' => 'defer' ) );
	}

	wp_enqueue_script( 'yea-navigation', yea_asset_url( 'js/navigation.js' ), array(), yea_asset_version( 'js/navigation.js' ), array( 'in_footer' => true, 'strategy' => 'defer' ) );
	wp_enqueue_script( 'yea-motion', yea_asset_url( 'js/motion.js' ), array(), yea_asset_version( 'js/motion.js' ), array( 'in_footer' => true, 'strategy' => 'defer' ) );
	wp_enqueue_script( 'yea-theme', yea_asset_url( 'js/theme.js' ), array(), yea_asset_version( 'js/theme.js' ), true );
	wp_localize_script( 'yea-theme', 'yeaOptions', array(
		'openMenu'      => __( 'Open menu', 'yea-theme' ),
		'closeMenu'     => __( 'Close menu', 'yea-theme' ),
		'menuLabel'     => __( 'Navigation', 'yea-theme' ),
		'toggleSubmenu' => __( 'Toggle submenu:', 'yea-theme' ),
	) );

	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}
}
add_action( 'wp_enqueue_scripts', 'yea_enqueue_scripts' );

/**
 * Contact Form 7 loads its CSS and JS on every page by default. Load them only
 * on pages that contain a form.
 */
add_filter( 'wpcf7_load_js', 'yea_page_has_contact_form' );
add_filter( 'wpcf7_load_css', 'yea_page_has_contact_form' );

/**
 * Preload the main font file so text renders in Inter on first paint.
 */
function yea_preload_font() {
	printf(
		'<link rel="preload" href="%s" as="font" type="font/woff2" crossorigin>' . "\n",
		esc_url( yea_asset_url( 'assets/fonts/inter-latin-wght-normal.woff2' ) )
	);
}
add_action( 'wp_head', 'yea_preload_font', 1 );

/**
 * Editor parity: the block editor uses the same tokens and font.
 */
function yea_editor_styles() {
	add_editor_style( array( 'assets/css/app.css', 'editor-style.css', 'assets/css/components/award-portal.css' ) );
}
add_action( 'after_setup_theme', 'yea_editor_styles', 20 );
