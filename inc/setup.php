<?php
/**
 * Theme setup, assets and head output.
 *
 * @package feran-waju
 */

defined( 'ABSPATH' ) || exit;

function fw_setup() {
	load_theme_textdomain( 'feran-waju', FW_DIR . '/languages' );

	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'align-wide' );
	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script', 'navigation-widgets' ) );
	add_theme_support(
		'custom-logo',
		array(
			'height'      => 168,
			'width'       => 296,
			'flex-height' => true,
			'flex-width'  => true,
		)
	);

	add_theme_support(
		'editor-color-palette',
		array(
			array( 'name' => __( 'Forest Green', 'feran-waju' ), 'slug' => 'black', 'color' => '#1a3327' ),
			array( 'name' => __( 'Muted Gold', 'feran-waju' ), 'slug' => 'gold', 'color' => '#c8b07a' ),
			array( 'name' => __( 'Deep Gold', 'feran-waju' ), 'slug' => 'gold-deep', 'color' => '#76663d' ),
			array( 'name' => __( 'Ivory', 'feran-waju' ), 'slug' => 'ivory', 'color' => '#f5f0e6' ),
			array( 'name' => __( 'Sand', 'feran-waju' ), 'slug' => 'sand', 'color' => '#e9e1d0' ),
			array( 'name' => __( 'Ink', 'feran-waju' ), 'slug' => 'ink', 'color' => '#1d2b24' ),
		)
	);

	add_theme_support( 'editor-styles' );
	add_editor_style( array( fw_fonts_url(), 'assets/css/editor.css' ) );

	add_image_size( 'fw-card', 900, 675, true );
	add_image_size( 'fw-wide', 1800, 1000, true );

	register_nav_menus(
		array(
			'primary' => __( 'Primary Menu', 'feran-waju' ),
			'footer'  => __( 'Footer Explore Menu', 'feran-waju' ),
			'legal'   => __( 'Footer Legal Menu', 'feran-waju' ),
		)
	);
}
add_action( 'after_setup_theme', 'fw_setup' );

function fw_fonts_url() {
	return 'https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,400;0,500;0,600;1,400;1,500&family=Jost:wght@300;400;500;600&display=swap';
}

function fw_asset_version( $relative ) {
	$path = FW_DIR . '/' . $relative;
	return file_exists( $path ) ? FW_VERSION . '.' . filemtime( $path ) : FW_VERSION;
}

function fw_enqueue_assets() {
	wp_enqueue_style( 'fw-fonts', fw_fonts_url(), array(), null );
	wp_enqueue_style( 'fw-main', FW_URI . '/assets/css/main.css', array( 'fw-fonts' ), fw_asset_version( 'assets/css/main.css' ) );
	wp_enqueue_script(
		'fw-main',
		FW_URI . '/assets/js/main.js',
		array(),
		fw_asset_version( 'assets/js/main.js' ),
		array(
			'in_footer' => true,
			'strategy'  => 'defer',
		)
	);
}
add_action( 'wp_enqueue_scripts', 'fw_enqueue_assets' );

function fw_resource_hints( $urls, $relation ) {
	if ( 'preconnect' === $relation ) {
		$urls[] = 'https://fonts.googleapis.com';
		$urls[] = array(
			'href' => 'https://fonts.gstatic.com',
			'crossorigin',
		);
	}
	return $urls;
}
add_filter( 'wp_resource_hints', 'fw_resource_hints', 10, 2 );

/**
 * Mark the document as JS-capable before first paint so reveal animations don't flash.
 */
function fw_js_class() {
	echo "<script>document.documentElement.classList.add('js');</script>\n";
}
add_action( 'wp_head', 'fw_js_class', 0 );

/**
 * Google Analytics 4, once a Measurement ID is set. Logged-in editors are not tracked
 * so the team's own visits don't skew the numbers.
 */
function fw_analytics() {
	$id = fw_opt( 'ga_id' );
	if ( ! $id || current_user_can( 'edit_posts' ) || is_customize_preview() ) {
		return;
	}
	printf(
		"<script async src=\"https://www.googletagmanager.com/gtag/js?id=%1\$s\"></script>\n<script>window.dataLayer=window.dataLayer||[];function gtag(){dataLayer.push(arguments);}gtag('js',new Date());gtag('config','%1\$s',{anonymize_ip:true});</script>\n",
		esc_attr( $id )
	);
}
add_action( 'wp_head', 'fw_analytics', 5 );

function fw_body_classes( $classes ) {
	$classes[] = 'fw';
	if ( is_front_page() ) {
		$classes[] = 'fw-home';
	}
	return $classes;
}
add_filter( 'body_class', 'fw_body_classes' );

function fw_excerpt_length() {
	return 24;
}
add_filter( 'excerpt_length', 'fw_excerpt_length' );

function fw_excerpt_more() {
	return '…';
}
add_filter( 'excerpt_more', 'fw_excerpt_more' );
