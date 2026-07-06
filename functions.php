<?php
/**
 * SSDI Theme functions and definitions.
 *
 * @package SSDI
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

define( 'SSDI_VERSION', '1.0.0' );
define( 'SSDI_DIR', get_template_directory() );
define( 'SSDI_URI', get_template_directory_uri() );

/**
 * Theme setup: nav menus, supports, image sizes.
 */
function ssdi_theme_setup() {
	load_theme_textdomain( 'ssdi', SSDI_DIR . '/languages' );

	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' ) );
	add_theme_support( 'custom-logo', array(
		'height'      => 60,
		'width'       => 200,
		'flex-height' => true,
		'flex-width'  => true,
	) );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'align-wide' );
	add_theme_support( 'automatic-feed-links' );

	register_nav_menus( array(
		'primary' => __( 'Primary Navigation', 'ssdi' ),
		'footer-explore'   => __( 'Footer — Explore', 'ssdi' ),
		'footer-resources' => __( 'Footer — Resources', 'ssdi' ),
		'mobile'  => __( 'Mobile Navigation (optional override)', 'ssdi' ),
	) );

	add_image_size( 'ssdi-card', 640, 420, true );
	add_image_size( 'ssdi-hero', 1600, 900, true );
	add_image_size( 'ssdi-avatar', 200, 200, true );
	add_image_size( 'ssdi-gallery', 600, 600, true );

	global $content_width;
	if ( ! isset( $content_width ) ) {
		$content_width = 1240;
	}
}
add_action( 'after_setup_theme', 'ssdi_theme_setup' );

/**
 * Enqueue styles and scripts.
 */
function ssdi_enqueue_assets() {
	// Google Fonts.
	wp_enqueue_style(
		'ssdi-fonts',
		'https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,500;9..144,600;9..144,700&family=Inter:wght@400;500;600;700;800&family=JetBrains+Mono:wght@400;500;600;700&display=swap',
		array(),
		null
	);

	// Design-system CSS, loaded in dependency order.
	wp_enqueue_style( 'ssdi-tokens', SSDI_URI . '/assets/css/tokens.css', array(), SSDI_VERSION );
	wp_enqueue_style( 'ssdi-base', SSDI_URI . '/assets/css/base.css', array( 'ssdi-tokens' ), SSDI_VERSION );
	wp_enqueue_style( 'ssdi-header-footer', SSDI_URI . '/assets/css/header-footer.css', array( 'ssdi-base' ), SSDI_VERSION );
	wp_enqueue_style( 'ssdi-components', SSDI_URI . '/assets/css/components.css', array( 'ssdi-base' ), SSDI_VERSION );

	// Theme stylesheet (header only — required by WP, kept minimal).
	wp_enqueue_style( 'ssdi-style', get_stylesheet_uri(), array( 'ssdi-components' ), SSDI_VERSION );

	// Main JS.
	wp_enqueue_script( 'ssdi-main', SSDI_URI . '/assets/js/main.js', array(), SSDI_VERSION, true );

	wp_localize_script( 'ssdi-main', 'ssdiTheme', array(
		'ajaxUrl' => admin_url( 'admin-ajax.php' ),
		'nonce'   => wp_create_nonce( 'ssdi_form_nonce' ),
	) );

	if ( is_singular() && comments_open() ) {
		wp_enqueue_script( 'comment-reply' );
	}
}
add_action( 'wp_enqueue_scripts', 'ssdi_enqueue_assets' );

/**
 * Register widget areas (footer columns are menu-driven, but keep one
 * sidebar available for blog template / page builder flexibility).
 */
function ssdi_widgets_init() {
	register_sidebar( array(
		'name'          => __( 'Blog Sidebar', 'ssdi' ),
		'id'            => 'blog-sidebar',
		'description'   => __( 'Appears on the blog archive and single post template.', 'ssdi' ),
		'before_widget' => '<div class="widget card">',
		'after_widget'  => '</div>',
		'before_title'  => '<h4 class="widget-title">',
		'after_title'   => '</h4>',
	) );
}
add_action( 'widgets_init', 'ssdi_widgets_init' );

/**
 * Includes — custom post types, taxonomies, meta boxes, AJAX handlers,
 * Elementor compatibility, and theme customizer settings.
 */
require_once SSDI_DIR . '/inc/svg-icons.php';
require_once SSDI_DIR . '/inc/custom-post-types.php';
require_once SSDI_DIR . '/inc/meta-boxes.php';
require_once SSDI_DIR . '/inc/ajax-handlers.php';
require_once SSDI_DIR . '/inc/customizer.php';
require_once SSDI_DIR . '/inc/template-tags.php';
require_once SSDI_DIR . '/inc/elementor-compat.php';
require_once SSDI_DIR . '/inc/nav-walkers.php';
require_once SSDI_DIR . '/inc/sample-content.php';

/**
 * Fallback menu if no "primary" menu is assigned in
 * Appearance → Menus, so the theme never ships broken nav.
 */
function ssdi_fallback_primary_menu() {
	echo '<ul class="nav-list">';
	$pages = array(
		'home'              => __( 'Home', 'ssdi' ),
		'about'             => __( 'About', 'ssdi' ),
		'programs'          => __( 'Programs', 'ssdi' ),
		'courses'           => __( 'Courses', 'ssdi' ),
		'instructors'       => __( 'Instructors', 'ssdi' ),
		'success-stories'   => __( 'Success Stories', 'ssdi' ),
		'blog'              => __( 'Blog', 'ssdi' ),
		'gallery'           => __( 'Gallery', 'ssdi' ),
		'contact'           => __( 'Contact', 'ssdi' ),
	);
	foreach ( $pages as $slug => $label ) {
		$url = ( 'home' === $slug ) ? home_url( '/' ) : home_url( '/' . $slug . '/' );
		printf( '<li><a href="%s">%s</a></li>', esc_url( $url ), esc_html( $label ) );
	}
	echo '</ul>';
}

/**
 * Excerpt length + "Read more" string tuned for blog cards.
 */
add_filter( 'excerpt_length', function () {
	return 22;
} );
add_filter( 'excerpt_more', function () {
	return '&hellip;';
} );

/**
 * Body classes: add program-color context and template hooks
 * so CSS in components.css can target specific page types.
 */
function ssdi_body_classes( $classes ) {
	if ( is_page_template( 'page-templates/template-program-single.php' ) ) {
		$program = get_post_meta( get_the_ID(), 'ssdi_program_color_key', true );
		if ( $program ) {
			$classes[] = 'program-context-' . sanitize_html_class( $program );
		}
	}
	return $classes;
}
add_filter( 'body_class', 'ssdi_body_classes' );

/**
 * Security/cleanup: remove version query strings from core asset URLs
 * in production-style output, and disable XML-RPC pingback header noise.
 */
add_filter( 'style_loader_src', 'ssdi_remove_version_query', 9999 );
add_filter( 'script_loader_src', 'ssdi_remove_version_query', 9999 );
function ssdi_remove_version_query( $src ) {
	if ( strpos( $src, 'ver=' . SSDI_VERSION ) !== false ) {
		return $src; // Keep our own cache-busting version.
	}
	if ( strpos( $src, 'ver=' ) ) {
		$src = remove_query_arg( 'ver', $src );
	}
	return $src;
}
remove_action( 'wp_head', 'rsd_link' );
remove_action( 'wp_head', 'wlwmanifest_link' );

/**
 * Register Customizer-driven contact info as a helper accessible
 * from any template part (header topbar, footer, contact page).
 */
function ssdi_get_contact_info() {
	return array(
		'phone'        => get_theme_mod( 'ssdi_phone', '+252 61 000 0000' ),
		'email'        => get_theme_mod( 'ssdi_email', 'info@ssdi.so' ),
		'address'      => get_theme_mod( 'ssdi_address', 'Maka Al Mukarama Road, Mogadishu, Banaadir, Somalia' ),
		'whatsapp'     => get_theme_mod( 'ssdi_whatsapp', '252610000000' ),
		'office_hours' => get_theme_mod( 'ssdi_office_hours', 'Saturday – Thursday, 9:00 AM – 5:00 PM' ),
		'map_embed'    => get_theme_mod( 'ssdi_map_embed', 'https://www.google.com/maps?q=Mogadishu,Somalia&output=embed' ),
	);
}
