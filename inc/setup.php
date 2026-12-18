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
			array( 'name' => __( 'Black', 'feran-waju' ), 'slug' => 'black', 'color' => '#0b0b0b' ),
			array( 'name' => __( 'Gold', 'feran-waju' ), 'slug' => 'gold', 'color' => '#c9a45c' ),
			array( 'name' => __( 'Deep Gold', 'feran-waju' ), 'slug' => 'gold-deep', 'color' => '#86682f' ),
			array( 'name' => __( 'Ivory', 'feran-waju' ), 'slug' => 'ivory', 'color' => '#f7f3ec' ),
			array( 'name' => __( 'Sand', 'feran-waju' ), 'slug' => 'sand', 'color' => '#ebe3d4' ),
			array( 'name' => __( 'Ink', 'feran-waju' ), 'slug' => 'ink', 'color' => '#1c1b19' ),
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

function fw_meta_description() {
	$description = '';
	if ( is_singular() && has_excerpt() ) {
		$description = get_the_excerpt();
	}
	if ( ! $description ) {
		$description = fw_opt( 'meta_description' );
	}
	if ( $description ) {
		printf( "<meta name=\"description\" content=\"%s\">\n", esc_attr( wp_strip_all_tags( $description ) ) );
	}
	printf( "<meta name=\"theme-color\" content=\"#0b0b0b\">\n" );
}
add_action( 'wp_head', 'fw_meta_description', 1 );

function fw_schema() {
	if ( ! is_front_page() ) {
		return;
	}
	$schema = array(
		'@context'    => 'https://schema.org',
		'@type'       => 'Organization',
		'name'        => 'FERAN & WAJU LLC',
		'url'         => home_url( '/' ),
		'logo'        => FW_URI . '/assets/images/logo.png',
		'slogan'      => 'Building Value. Creating Legacies.',
		'email'       => fw_opt( 'email' ),
		'areaServed'  => 'Dallas–Fort Worth, Texas',
		'address'     => array(
			'@type'           => 'PostalAddress',
			'streetAddress'   => fw_opt( 'address_line1' ),
			'addressLocality' => 'Dallas',
			'addressRegion'   => 'TX',
			'postalCode'      => '75205',
			'addressCountry'  => 'US',
		),
	);
	if ( fw_opt( 'phone' ) ) {
		$schema['telephone'] = fw_opt( 'phone' );
	}
	echo '<script type="application/ld+json">' . wp_json_encode( $schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) . "</script>\n";
}
add_action( 'wp_head', 'fw_schema', 20 );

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
