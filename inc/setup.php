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
 * Search descriptions for the main page templates, used when a page has no excerpt.
 */
function fw_template_descriptions() {
	return array(
		'page-templates/about.php'        => __( 'FERAN & WAJU LLC is a privately owned real estate investment and development company based in Dallas, Texas, serving Dallas–Fort Worth and surrounding areas.', 'feran-waju' ),
		'page-templates/developments.php' => __( 'Residential development projects by FERAN & WAJU LLC across Dallas–Fort Worth and surrounding areas, from concept and planning through construction.', 'feran-waju' ),
		'page-templates/investments.php'  => __( 'Long-term real estate investment and rental property opportunities pursued by FERAN & WAJU LLC across Dallas–Fort Worth and surrounding areas.', 'feran-waju' ),
		'page-templates/government.php'   => __( 'Government and commercial services from FERAN & WAJU LLC: residential rehabilitation and construction, real estate development, facilities support, janitorial and building services across North Texas.', 'feran-waju' ),
		'page-templates/sell.php'         => __( 'Sell vacant land, a tear-down, a renovation opportunity or a residential development site in Dallas–Fort Worth. Submit your property to FERAN & WAJU LLC for review.', 'feran-waju' ),
		'page-templates/partner.php'      => __( 'Builders, real estate professionals and landowners: partner with FERAN & WAJU LLC on residential development across Dallas–Fort Worth.', 'feran-waju' ),
		'page-templates/contractors.php'  => __( 'Licensed and insured contractors and trade professionals: apply to join the FERAN & WAJU LLC contractor network in Dallas–Fort Worth.', 'feran-waju' ),
		'page-templates/contact.php'      => __( 'Contact FERAN & WAJU LLC, 4245 N Central Expy, Suite 490, Dallas, TX 75205. Property, partnership, contractor and government inquiries welcome.', 'feran-waju' ),
	);
}

function fw_get_meta_description() {
	$description = '';
	if ( is_singular() && has_excerpt() ) {
		$description = get_the_excerpt();
	}
	if ( ! $description && is_page() ) {
		$templates   = fw_template_descriptions();
		$template    = get_page_template_slug();
		$description = isset( $templates[ $template ] ) ? $templates[ $template ] : '';
	}
	if ( ! $description ) {
		$description = fw_opt( 'meta_description' );
	}
	return wp_strip_all_tags( $description );
}

/**
 * Share image: the page's featured image, else the first homepage slide, else the logo.
 */
function fw_share_image() {
	$id = is_singular() && has_post_thumbnail() ? get_post_thumbnail_id() : 0;
	if ( ! $id ) {
		$slides = fw_hero_slides();
		$id     = $slides ? $slides[0] : 0;
	}
	$src = $id ? wp_get_attachment_image_src( $id, 'fw-wide' ) : false;
	return $src ? $src[0] : fw_img( 'logo.png' );
}

function fw_meta_description() {
	$description = fw_get_meta_description();
	if ( $description ) {
		printf( "<meta name=\"description\" content=\"%s\">\n", esc_attr( $description ) );
	}
	printf( "<meta name=\"theme-color\" content=\"#1a3327\">\n" );
	if ( fw_opt( 'gsc_verify' ) ) {
		printf( "<meta name=\"google-site-verification\" content=\"%s\">\n", esc_attr( fw_opt( 'gsc_verify' ) ) );
	}

	$tags = array(
		'og:type'        => is_front_page() ? 'website' : 'article',
		'og:site_name'   => 'FERAN & WAJU',
		'og:title'       => wp_get_document_title(),
		'og:description' => $description,
		'og:url'         => is_front_page() ? home_url( '/' ) : ( is_singular() ? get_permalink() : '' ),
		'og:image'       => fw_share_image(),
		'og:locale'      => 'en_US',
	);
	foreach ( $tags as $property => $content ) {
		if ( $content ) {
			printf( "<meta property=\"%s\" content=\"%s\">\n", esc_attr( $property ), esc_attr( $content ) );
		}
	}
	echo "<meta name=\"twitter:card\" content=\"summary_large_image\">\n";
}
add_action( 'wp_head', 'fw_meta_description', 1 );

function fw_schema() {
	if ( ! is_front_page() && ! is_page_template( 'page-templates/government.php' ) ) {
		return;
	}
	$schema = array(
		'@context'    => 'https://schema.org',
		'@type'       => 'Organization',
		'name'        => 'FERAN & WAJU LLC',
		'legalName'   => 'FERAN & WAJU LLC',
		'url'         => home_url( '/' ),
		'logo'        => FW_URI . '/assets/images/logo.png',
		'slogan'      => 'Building Value. Creating Legacies.',
		'email'       => fw_opt( 'email' ),
		'areaServed'  => array( 'Dallas–Fort Worth, Texas', 'North Texas' ),
		'naics'       => wp_list_pluck( fw_naics_codes(), 'code' ),
		'address'     => array(
			'@type'           => 'PostalAddress',
			'name'            => 'Business mailing address',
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
	$same_as = array_values( array_filter( array( fw_opt( 'linkedin' ), fw_opt( 'instagram' ), fw_opt( 'facebook' ) ) ) );
	if ( $same_as ) {
		$schema['sameAs'] = $same_as;
	}
	echo '<script type="application/ld+json">' . wp_json_encode( $schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) . "</script>\n";
}
add_action( 'wp_head', 'fw_schema', 20 );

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
