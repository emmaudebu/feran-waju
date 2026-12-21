<?php
/**
 * Template helpers.
 *
 * @package feran-waju
 */

defined( 'ABSPATH' ) || exit;

/**
 * Default values for every Customizer option.
 */
function fw_defaults() {
	return array(
		'email'            => 'hello@feranandwaju.com',
		'notify_email'     => '',
		'gov_email'        => '',
		'phone'            => '',
		'address_line1'    => '4245 N Central Expy, Suite 490',
		'address_line2'    => 'Dallas, TX 75205',
		'hours'            => 'By appointment only',
		'hero_eyebrow'     => 'Dallas – Fort Worth',
		'hero_title'       => 'Building Value. Creating Legacies.',
		'hero_text'        => 'FERAN & WAJU LLC is a Dallas-based real estate investment and development company focused on identifying opportunities, thoughtfully transforming properties and creating lasting value across Dallas–Fort Worth and surrounding areas.',
		'coming_soon_text' => 'Our new website is almost ready. FERAN & WAJU LLC is a Dallas-based real estate investment and development company transforming opportunities into exceptional properties and lasting value across Dallas–Fort Worth and surrounding areas.',
		'meta_description' => 'FERAN & WAJU LLC is a Dallas-based real estate investment and development company focused on residential development, property redevelopment, land acquisition and long-term real estate investment across Dallas–Fort Worth and surrounding areas.',
		'consent_text'     => 'I agree that FERAN & WAJU LLC may contact me by phone or email about this submission. I understand that submitting this form does not create any obligation and does not guarantee an offer.',
		'linkedin'         => '',
		'instagram'        => '',
		'facebook'         => '',
		'uei'              => '',
		'cage'             => '',
		'tx_file'          => '',
		'naics'            => "236118 — Residential Remodelers\n236115 — New Single-Family Housing Construction (except For-Sale Builders)\n236116 — New Multifamily Housing Construction (except For-Sale Builders)\n236117 — New Housing For-Sale Builders\n561210 — Facilities Support Services\n561720 — Janitorial Services\n561790 — Other Services to Buildings and Dwellings",
		'ga_id'            => '',
		'gsc_verify'       => '',
	);
}

function fw_opt( $key ) {
	$defaults = fw_defaults();
	$value    = get_theme_mod( 'fw_' . $key, isset( $defaults[ $key ] ) ? $defaults[ $key ] : '' );
	return is_string( $value ) ? trim( $value ) : $value;
}

/**
 * Permalink for a page by slug, falling back to a pretty URL.
 */
function fw_page_url( $slug ) {
	if ( 'home' === $slug ) {
		return home_url( '/' );
	}
	$page = get_page_by_path( $slug );
	return $page ? get_permalink( $page ) : home_url( '/' . $slug . '/' );
}

/**
 * Attachment IDs chosen for the homepage hero slideshow, in order.
 */
function fw_hero_slides() {
	$ids = array();
	for ( $n = 1; $n <= FW_HERO_SLIDES; $n++ ) {
		$id = absint( get_theme_mod( 'fw_hero_slide_' . $n ) );
		if ( $id && wp_attachment_is_image( $id ) ) {
			$ids[] = $id;
		}
	}
	return $ids;
}

/**
 * Background photo for an inner page hero: the page's featured image,
 * otherwise one of the homepage slides (stable per page so it doesn't change on reload).
 */
function fw_page_hero_image() {
	$post_id = get_queried_object_id();
	if ( $post_id && has_post_thumbnail( $post_id ) ) {
		return get_post_thumbnail_id( $post_id );
	}
	$slides = fw_hero_slides();
	if ( ! $slides ) {
		return 0;
	}
	return $slides[ $post_id % count( $slides ) ];
}

/**
 * URL of the capability statement PDF chosen in the Customizer, or ''.
 */
function fw_capability_url() {
	$id = absint( get_theme_mod( 'fw_capability_pdf' ) );
	return $id && 'application/pdf' === get_post_mime_type( $id ) ? wp_get_attachment_url( $id ) : '';
}

function fw_capability_button( $variant = 'outline', $extra_class = '' ) {
	$url = fw_capability_url();
	if ( ! $url ) {
		return;
	}
	printf(
		'<a class="btn btn--%2$s %3$s" href="%1$s" download target="_blank" rel="noopener">%4$s<span>%5$s</span></a>',
		esc_url( $url ),
		esc_attr( $variant ),
		esc_attr( $extra_class ),
		fw_icon( 'download' ), // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static SVG.
		esc_html__( 'Download Capability Statement', 'feran-waju' )
	);
}

/**
 * Attachment IDs of approved certification badges, in order.
 */
function fw_certifications() {
	$ids = array();
	for ( $n = 1; $n <= FW_CERT_BADGES; $n++ ) {
		$id = absint( get_theme_mod( 'fw_cert_' . $n ) );
		if ( $id && wp_attachment_is_image( $id ) ) {
			$ids[] = $id;
		}
	}
	return $ids;
}

/**
 * NAICS codes from the Customizer, one "code — title" per line.
 *
 * @return array[] Each item: array( 'code' => ..., 'title' => ... ).
 */
function fw_naics_codes() {
	$codes = array();
	foreach ( preg_split( '/\R/', (string) fw_opt( 'naics' ) ) as $line ) {
		$parts = preg_split( '/\s*[—–-]\s*/u', trim( $line ), 2 );
		if ( '' !== $parts[0] ) {
			$codes[] = array( 'code' => $parts[0], 'title' => isset( $parts[1] ) ? $parts[1] : '' );
		}
	}
	return $codes;
}

/**
 * Company identifiers for the Government Services page. Federal identifiers stay
 * listed as pending until they are entered in the Customizer.
 */
function fw_company_identifiers() {
	$pending = __( 'Registration in progress', 'feran-waju' );
	$ids     = array(
		array( __( 'Legal name', 'feran-waju' ), 'FERAN & WAJU LLC', false ),
		array( __( 'Entity type', 'feran-waju' ), __( 'Texas limited liability company', 'feran-waju' ), false ),
	);
	if ( fw_opt( 'tx_file' ) ) {
		$ids[] = array( __( 'Texas SOS file number', 'feran-waju' ), fw_opt( 'tx_file' ), false );
	}
	$ids[] = array( __( 'SAM.gov UEI', 'feran-waju' ), fw_opt( 'uei' ) ? fw_opt( 'uei' ) : $pending, ! fw_opt( 'uei' ) );
	$ids[] = array( __( 'CAGE code', 'feran-waju' ), fw_opt( 'cage' ) ? fw_opt( 'cage' ) : $pending, ! fw_opt( 'cage' ) );
	return $ids;
}

function fw_img( $file ) {
	return FW_URI . '/assets/images/' . $file;
}

/**
 * Header brand: custom logo if uploaded, otherwise the FW mark plus wordmark.
 */
function fw_brand() {
	if ( has_custom_logo() ) {
		echo '<div class="brand brand--custom">' . get_custom_logo() . '</div>';
		return;
	}
	printf(
		'<a class="brand" href="%1$s" rel="home" aria-label="%2$s">
			<img class="brand__mark" src="%3$s" alt="" width="296" height="168">
			<span class="brand__text"><span class="brand__name">FERAN &amp; WAJU</span><span class="brand__sub">Real Estate</span></span>
		</a>',
		esc_url( home_url( '/' ) ),
		esc_attr__( 'FERAN & WAJU Real Estate — Home', 'feran-waju' ),
		esc_url( fw_img( 'logo-mark.png' ) )
	);
}

/**
 * Default links used when no menu is assigned to a location.
 */
function fw_default_links( $location ) {
	$links = array(
		'primary' => array(
			'about'               => __( 'About', 'feran-waju' ),
			'developments'        => __( 'Developments', 'feran-waju' ),
			'investments'         => __( 'Investments', 'feran-waju' ),
			'government-services' => __( 'Government Services', 'feran-waju' ),
			'partner-with-us'     => __( 'Partner With Us', 'feran-waju' ),
			'contact'             => __( 'Contact', 'feran-waju' ),
		),
		'footer'  => array(
			'home'              => __( 'Home', 'feran-waju' ),
			'about'             => __( 'About Us', 'feran-waju' ),
			'developments'      => __( 'Developments', 'feran-waju' ),
			'investments'       => __( 'Investments', 'feran-waju' ),
			'government-services' => __( 'Government Services', 'feran-waju' ),
			'sell-your-property' => __( 'Sell Your Property', 'feran-waju' ),
			'partner-with-us'   => __( 'Partner With Us', 'feran-waju' ),
			'contractor-application' => __( 'Contractor Network', 'feran-waju' ),
			'contact'           => __( 'Contact', 'feran-waju' ),
		),
		'legal'   => array(
			'privacy-policy' => __( 'Privacy Policy', 'feran-waju' ),
			'terms-of-use'   => __( 'Terms of Use', 'feran-waju' ),
		),
	);
	return isset( $links[ $location ] ) ? $links[ $location ] : array();
}

function fw_menu( $location, $class ) {
	if ( has_nav_menu( $location ) ) {
		wp_nav_menu(
			array(
				'theme_location' => $location,
				'container'      => false,
				'menu_class'     => $class,
				'depth'          => 2,
			)
		);
		return;
	}
	echo '<ul class="' . esc_attr( $class ) . '">';
	foreach ( fw_default_links( $location ) as $slug => $label ) {
		$url     = fw_page_url( $slug );
		$current = ( 'home' === $slug && is_front_page() ) || ( 'home' !== $slug && is_page( $slug ) );
		printf(
			'<li class="menu-item%3$s"><a href="%1$s"%4$s>%2$s</a></li>',
			esc_url( $url ),
			esc_html( $label ),
			$current ? ' current-menu-item' : '',
			$current ? ' aria-current="page"' : ''
		);
	}
	echo '</ul>';
}

function fw_eyebrow( $text, $tag = 'p' ) {
	printf( '<%1$s class="eyebrow">%2$s</%1$s>', tag_escape( $tag ), esc_html( $text ) );
}

function fw_arrow() {
	return '<svg class="btn__arrow" viewBox="0 0 24 12" aria-hidden="true" focusable="false"><path d="M0 6h22M17 1l5 5-5 5" fill="none" stroke="currentColor" stroke-width="1.3"/></svg>';
}

/**
 * Button helper. Variants: gold, outline, dark, link.
 */
function fw_button( $label, $url, $variant = 'gold', $extra_class = '' ) {
	printf(
		'<a class="btn btn--%3$s %4$s" href="%2$s"><span>%1$s</span>%5$s</a>',
		esc_html( $label ),
		esc_url( $url ),
		esc_attr( $variant ),
		esc_attr( $extra_class ),
		fw_arrow() // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static SVG.
	);
}

/**
 * Tag marking a stock or concept photo, so it is never mistaken for a completed company project.
 */
function fw_illustrative_tag( $text = '' ) {
	printf( '<span class="illustrative-tag">%s</span>', esc_html( $text ? $text : __( 'Illustrative image', 'feran-waju' ) ) );
}

function fw_page_hero( $args ) {
	get_template_part( 'template-parts/page-hero', null, $args );
}

function fw_social_links() {
	$networks = array(
		'linkedin'  => 'LinkedIn',
		'instagram' => 'Instagram',
		'facebook'  => 'Facebook',
	);
	$out = '';
	foreach ( $networks as $key => $label ) {
		$url = fw_opt( $key );
		if ( $url ) {
			$out .= sprintf( '<li><a href="%1$s" target="_blank" rel="noopener">%2$s<span class="screen-reader-text"> %3$s</span></a></li>', esc_url( $url ), fw_icon( $key ), esc_html( $label ) );
		}
	}
	if ( $out ) {
		echo '<ul class="social-links">' . $out . '</ul>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped above.
	}
}

function fw_contact_block() {
	?>
	<address class="contact-block">
		<span class="contact-block__label"><?php esc_html_e( 'Business mailing address', 'feran-waju' ); ?></span>
		<span class="contact-block__name">FERAN &amp; WAJU LLC</span>
		<span><?php echo esc_html( fw_opt( 'address_line1' ) ); ?></span>
		<span><?php echo esc_html( fw_opt( 'address_line2' ) ); ?></span>
	</address>
	<p class="contact-block__line"><a href="mailto:<?php echo esc_attr( antispambot( fw_opt( 'email' ) ) ); ?>"><?php echo esc_html( antispambot( fw_opt( 'email' ) ) ); ?></a></p>
	<?php if ( fw_opt( 'phone' ) ) : ?>
		<p class="contact-block__line"><a href="tel:<?php echo esc_attr( preg_replace( '/[^0-9+]/', '', fw_opt( 'phone' ) ) ); ?>"><?php echo esc_html( fw_opt( 'phone' ) ); ?></a></p>
	<?php endif; ?>
	<?php if ( fw_opt( 'hours' ) ) : ?>
		<p class="contact-block__line contact-block__muted"><?php echo esc_html( fw_opt( 'hours' ) ); ?></p>
	<?php endif; ?>
	<?php
}
