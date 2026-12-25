<?php
/**
 * Search engine optimisation: page titles, meta descriptions, social sharing tags,
 * structured data, robots rules and the XML sitemap.
 *
 * Each page and development has a "Search appearance" box in the editor to override its
 * title and description, or to hide it from search engines. Without an override, the
 * defaults below are used.
 *
 * @package feran-waju
 */

defined( 'ABSPATH' ) || exit;

/**
 * Search titles (aim for 60 characters or fewer) and descriptions (aim for 155 or fewer)
 * for the homepage and each page template.
 */
function fw_seo_defaults() {
	return array(
		'front'                           => array(
			'title'       => __( 'Dallas Real Estate Investment & Development | FERAN & WAJU', 'feran-waju' ),
			'description' => __( 'Dallas-based real estate investment and development company focused on residential development, redevelopment and land acquisition across Dallas–Fort Worth.', 'feran-waju' ),
		),
		'page-templates/about.php'        => array(
			'title'       => __( 'About FERAN & WAJU | Dallas Real Estate Developer', 'feran-waju' ),
			'description' => __( 'FERAN & WAJU LLC is a privately owned real estate investment and development company based in Dallas, Texas, serving Dallas–Fort Worth and nearby areas.', 'feran-waju' ),
		),
		'page-templates/developments.php' => array(
			'title'       => __( 'Residential Development Projects in DFW | FERAN & WAJU', 'feran-waju' ),
			'description' => __( 'Residential development projects by FERAN & WAJU LLC across Dallas–Fort Worth and surrounding areas, from concept and planning through construction.', 'feran-waju' ),
		),
		'page-templates/investments.php'  => array(
			'title'       => __( 'Real Estate Investment in Dallas–Fort Worth | FERAN & WAJU', 'feran-waju' ),
			'description' => __( 'Long-term real estate investment and rental property opportunities pursued by FERAN & WAJU LLC across Dallas–Fort Worth and surrounding areas.', 'feran-waju' ),
		),
		'page-templates/government.php'   => array(
			'title'       => __( 'Government & Commercial Services in Texas | FERAN & WAJU', 'feran-waju' ),
			'description' => __( 'Residential rehabilitation, construction, real estate development, facilities support and janitorial services for agencies and businesses in North Texas.', 'feran-waju' ),
		),
		'page-templates/sell.php'         => array(
			'title'       => __( 'Sell Land or a Fixer-Upper in DFW | FERAN & WAJU', 'feran-waju' ),
			'description' => __( 'Selling vacant land, a tear-down, a fixer-upper or a development site in Dallas–Fort Worth? Submit your property to FERAN & WAJU for review.', 'feran-waju' ),
		),
		'page-templates/partner.php'      => array(
			'title'       => __( 'Partner With a Dallas Real Estate Developer | FERAN & WAJU', 'feran-waju' ),
			'description' => __( 'Builders, real estate professionals and landowners: partner with FERAN & WAJU LLC on residential development across Dallas–Fort Worth.', 'feran-waju' ),
		),
		'page-templates/contractors.php'  => array(
			'title'       => __( 'Join Our Contractor Network in DFW | FERAN & WAJU', 'feran-waju' ),
			'description' => __( 'Licensed and insured contractors and trade professionals: apply to join the FERAN & WAJU LLC contractor network in Dallas–Fort Worth.', 'feran-waju' ),
		),
		'page-templates/contact.php'      => array(
			'title'       => __( 'Contact FERAN & WAJU | Dallas, Texas', 'feran-waju' ),
			'description' => __( 'Contact FERAN & WAJU LLC, 4245 N Central Expy, Suite 490, Dallas, TX. Property, partnership, contractor and government inquiries welcome.', 'feran-waju' ),
		),
	);
}

function fw_seo_is_front( $post ) {
	return 'page' === get_option( 'show_on_front' ) && (int) get_option( 'page_on_front' ) === (int) $post->ID;
}

function fw_seo_default( $post, $field ) {
	$key      = ( ! $post || fw_seo_is_front( $post ) ) ? 'front' : get_page_template_slug( $post );
	$defaults = fw_seo_defaults();
	return isset( $defaults[ $key ][ $field ] ) ? $defaults[ $key ][ $field ] : '';
}

/**
 * Shorten text to a search-friendly length at a word boundary.
 */
function fw_seo_trim( $text, $length = 155 ) {
	$text = trim( preg_replace( '/\s+/', ' ', wp_strip_all_tags( $text ) ) );
	if ( mb_strlen( $text ) <= $length ) {
		return $text;
	}
	$text = mb_substr( $text, 0, $length - 1 );
	return preg_replace( '/\s+\S*$/', '', $text ) . '…';
}

/**
 * The title a post gets in search results when its "Search appearance" title is blank.
 * Returns '' to leave WordPress's own "Page | FERAN & WAJU" title in place.
 */
function fw_seo_auto_title( $post ) {
	$default = fw_seo_default( $post, 'title' );
	if ( $default ) {
		return $default;
	}
	if ( 'fw_development' === $post->post_type ) {
		$location = get_post_meta( $post->ID, 'fw_location', true );
		return get_the_title( $post ) . ( $location ? ' — ' . $location : '' ) . ' | FERAN & WAJU';
	}
	return '';
}

/**
 * The description a post gets when its "Search appearance" description is blank:
 * its excerpt, else the template's default, else the start of its content, else the
 * site-wide fallback.
 */
function fw_seo_auto_description( $post ) {
	if ( has_excerpt( $post ) ) {
		return fw_seo_trim( get_the_excerpt( $post ) );
	}
	$default = fw_seo_default( $post, 'description' );
	if ( $default ) {
		return $default;
	}
	if ( 'fw_development' === $post->post_type && trim( $post->post_content ) ) {
		return fw_seo_trim( strip_shortcodes( $post->post_content ) );
	}
	return fw_seo_trim( fw_opt( 'meta_description' ) );
}

/**
 * The post the current request is about, if any (the static homepage included).
 */
function fw_seo_post() {
	return is_singular() ? get_queried_object() : null;
}

function fw_seo_title() {
	$post = fw_seo_post();
	if ( $post ) {
		$custom = get_post_meta( $post->ID, 'fw_seo_title', true );
		return $custom ? $custom : fw_seo_auto_title( $post );
	}
	return is_front_page() ? fw_seo_default( null, 'title' ) : '';
}

function fw_get_meta_description() {
	$post = fw_seo_post();
	if ( $post ) {
		$custom = get_post_meta( $post->ID, 'fw_seo_description', true );
		return $custom ? $custom : fw_seo_auto_description( $post );
	}
	return is_front_page() ? fw_seo_default( null, 'description' ) : fw_seo_trim( fw_opt( 'meta_description' ) );
}

add_filter(
	'pre_get_document_title',
	function ( $title ) {
		$seo = fw_seo_title();
		return $seo ? esc_html( $seo ) : $title;
	}
);

add_filter(
	'document_title_separator',
	function () {
		return '|';
	}
);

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

function fw_seo_url() {
	if ( is_front_page() ) {
		return home_url( '/' );
	}
	return is_singular() ? get_permalink() : '';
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
		'og:type'        => is_singular( 'fw_development' ) ? 'article' : 'website',
		'og:site_name'   => 'FERAN & WAJU',
		'og:title'       => wp_get_document_title(),
		'og:description' => $description,
		'og:url'         => fw_seo_url(),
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

/**
 * Structured data for search engines: the company and website on every page, plus the
 * page itself and its breadcrumb trail.
 */
function fw_schema() {
	$home = home_url( '/' );
	$org  = array(
		'@type'      => 'Organization',
		'@id'        => $home . '#organization',
		'name'       => 'FERAN & WAJU LLC',
		'legalName'  => 'FERAN & WAJU LLC',
		'url'        => $home,
		'logo'       => FW_URI . '/assets/images/logo.png',
		'slogan'     => 'Building Value. Creating Legacies.',
		'email'      => fw_opt( 'email' ),
		'areaServed' => array( 'Dallas–Fort Worth, Texas', 'North Texas' ),
		'naics'      => wp_list_pluck( fw_naics_codes(), 'code' ),
		'address'    => array(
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
		$org['telephone'] = fw_opt( 'phone' );
	}
	$same_as = array_values( array_filter( array( fw_opt( 'linkedin' ), fw_opt( 'instagram' ), fw_opt( 'facebook' ) ) ) );
	if ( $same_as ) {
		$org['sameAs'] = $same_as;
	}

	$graph = array(
		$org,
		array(
			'@type'      => 'WebSite',
			'@id'        => $home . '#website',
			'url'        => $home,
			'name'       => 'FERAN & WAJU',
			'publisher'  => array( '@id' => $home . '#organization' ),
			'inLanguage' => 'en-US',
		),
	);

	$url = fw_seo_url();
	if ( $url ) {
		$type = 'WebPage';
		if ( is_page_template( 'page-templates/about.php' ) ) {
			$type = 'AboutPage';
		} elseif ( is_page_template( 'page-templates/contact.php' ) ) {
			$type = 'ContactPage';
		} elseif ( is_page_template( 'page-templates/developments.php' ) ) {
			$type = 'CollectionPage';
		}
		$page = array(
			'@type'       => $type,
			'@id'         => $url . '#webpage',
			'url'         => $url,
			'name'        => html_entity_decode( wp_get_document_title(), ENT_QUOTES, 'UTF-8' ),
			'description' => fw_get_meta_description(),
			'isPartOf'    => array( '@id' => $home . '#website' ),
			'about'       => array( '@id' => $home . '#organization' ),
			'inLanguage'  => 'en-US',
		);

		if ( ! is_front_page() ) {
			$crumbs = array( array( __( 'Home', 'feran-waju' ), $home ) );
			if ( is_singular( 'fw_development' ) ) {
				$crumbs[] = array( __( 'Developments', 'feran-waju' ), fw_page_url( 'developments' ) );
			}
			$crumbs[] = array( single_post_title( '', false ), $url );

			$items = array();
			foreach ( $crumbs as $i => $crumb ) {
				$items[] = array(
					'@type'    => 'ListItem',
					'position' => $i + 1,
					'name'     => html_entity_decode( $crumb[0], ENT_QUOTES, 'UTF-8' ),
					'item'     => $crumb[1],
				);
			}
			$page['breadcrumb'] = array( '@id' => $url . '#breadcrumb' );
			$graph[]            = array(
				'@type'           => 'BreadcrumbList',
				'@id'             => $url . '#breadcrumb',
				'itemListElement' => $items,
			);
		}
		$graph[] = $page;
	}

	$schema = array(
		'@context' => 'https://schema.org',
		'@graph'   => $graph,
	);
	echo '<script type="application/ld+json">' . wp_json_encode( $schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) . "</script>\n";
}
add_action( 'wp_head', 'fw_schema', 20 );

/* ---------- Robots and sitemap ---------- */

/**
 * Keep thin pages out of search results: pages marked hidden in "Search appearance",
 * and archive listings (the site has no blog, so these only duplicate other pages).
 */
add_filter(
	'wp_robots',
	function ( $robots ) {
		$post = fw_seo_post();
		if ( ( $post && get_post_meta( $post->ID, 'fw_seo_noindex', true ) ) || is_archive() ) {
			$robots['noindex'] = true;
			$robots['follow']  = true;
			unset( $robots['max-image-preview'] );
		}
		return $robots;
	}
);

/**
 * Attachment pages are an image on an empty page; send visitors and search engines to
 * the page the image belongs to instead.
 */
add_action(
	'template_redirect',
	function () {
		if ( ! is_attachment() ) {
			return;
		}
		$parent = wp_get_post_parent_id( get_queried_object_id() );
		wp_safe_redirect( $parent && 'publish' === get_post_status( $parent ) ? get_permalink( $parent ) : home_url( '/' ), 301 );
		exit;
	}
);

function fw_has_blog() {
	return (int) wp_count_posts( 'post' )->publish > 0;
}

// Blog posts and categories only appear in the sitemap once the site publishes posts.
add_filter(
	'wp_sitemaps_post_types',
	function ( $post_types ) {
		if ( ! fw_has_blog() ) {
			unset( $post_types['post'] );
		}
		return $post_types;
	}
);

add_filter(
	'wp_sitemaps_taxonomies',
	function ( $taxonomies ) {
		return fw_has_blog() ? $taxonomies : array();
	}
);

// Pages hidden from search engines stay out of the sitemap too.
add_filter(
	'wp_sitemaps_posts_query_args',
	function ( $args ) {
		$args['meta_query'] = array( // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_query
			'relation' => 'OR',
			array(
				'key'     => 'fw_seo_noindex',
				'compare' => 'NOT EXISTS',
			),
			array(
				'key'     => 'fw_seo_noindex',
				'value'   => '1',
				'compare' => '!=',
			),
		);
		return $args;
	}
);

/* ---------- Editor: "Search appearance" box ---------- */

function fw_seo_post_types() {
	return array( 'page', 'fw_development' );
}

function fw_seo_register_meta() {
	$fields = array(
		'fw_seo_title'       => array( 'string', 'sanitize_text_field' ),
		'fw_seo_description' => array( 'string', 'sanitize_textarea_field' ),
		'fw_seo_noindex'     => array( 'boolean', 'rest_sanitize_boolean' ),
	);
	foreach ( fw_seo_post_types() as $post_type ) {
		foreach ( $fields as $key => $field ) {
			register_post_meta(
				$post_type,
				$key,
				array(
					'type'              => $field[0],
					'single'            => true,
					'show_in_rest'      => true,
					'sanitize_callback' => $field[1],
					'auth_callback'     => function ( $allowed, $meta_key, $post_id ) {
						return current_user_can( 'edit_post', $post_id );
					},
				)
			);
		}
	}
}
add_action( 'init', 'fw_seo_register_meta' );

function fw_seo_meta_box() {
	add_meta_box( 'fw_seo', __( 'Search appearance', 'feran-waju' ), 'fw_seo_meta_box_html', fw_seo_post_types(), 'normal', 'low' );
}
add_action( 'add_meta_boxes', 'fw_seo_meta_box' );

function fw_seo_meta_box_html( $post ) {
	wp_nonce_field( 'fw_seo_save', 'fw_seo_nonce' );
	$title       = get_post_meta( $post->ID, 'fw_seo_title', true );
	$description = get_post_meta( $post->ID, 'fw_seo_description', true );
	$auto_title  = fw_seo_auto_title( $post );
	$auto_title  = $auto_title ? $auto_title : get_the_title( $post ) . ' | FERAN & WAJU';
	?>
	<p><?php esc_html_e( 'How this page appears in Google and when shared. Leave a field blank to use the text shown in grey.', 'feran-waju' ); ?></p>
	<p>
		<label for="fw_seo_title"><strong><?php esc_html_e( 'Search title', 'feran-waju' ); ?></strong> <span class="description"><?php esc_html_e( '(aim for 60 characters or fewer)', 'feran-waju' ); ?></span></label><br>
		<input type="text" id="fw_seo_title" name="fw_seo_title" class="widefat" maxlength="120" value="<?php echo esc_attr( $title ); ?>" placeholder="<?php echo esc_attr( $auto_title ); ?>">
	</p>
	<p>
		<label for="fw_seo_description"><strong><?php esc_html_e( 'Search description', 'feran-waju' ); ?></strong> <span class="description"><?php esc_html_e( '(aim for 155 characters or fewer)', 'feran-waju' ); ?></span></label><br>
		<textarea id="fw_seo_description" name="fw_seo_description" class="widefat" rows="3" maxlength="320" placeholder="<?php echo esc_attr( fw_seo_auto_description( $post ) ); ?>"><?php echo esc_textarea( $description ); ?></textarea>
	</p>
	<p>
		<label><input type="checkbox" name="fw_seo_noindex" value="1" <?php checked( (bool) get_post_meta( $post->ID, 'fw_seo_noindex', true ) ); ?>> <?php esc_html_e( 'Hide this page from search engines', 'feran-waju' ); ?></label>
	</p>
	<?php
}

function fw_seo_save( $post_id ) {
	if ( ! isset( $_POST['fw_seo_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['fw_seo_nonce'] ) ), 'fw_seo_save' ) ) {
		return;
	}
	if ( ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) || ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}
	$fields = array(
		'fw_seo_title'       => isset( $_POST['fw_seo_title'] ) ? sanitize_text_field( wp_unslash( $_POST['fw_seo_title'] ) ) : '',
		'fw_seo_description' => isset( $_POST['fw_seo_description'] ) ? sanitize_textarea_field( wp_unslash( $_POST['fw_seo_description'] ) ) : '',
		'fw_seo_noindex'     => empty( $_POST['fw_seo_noindex'] ) ? '' : '1',
	);
	foreach ( $fields as $key => $value ) {
		if ( '' === $value ) {
			delete_post_meta( $post_id, $key );
		} else {
			update_post_meta( $post_id, $key, $value );
		}
	}
}
add_action( 'save_post_page', 'fw_seo_save' );
add_action( 'save_post_fw_development', 'fw_seo_save' );
