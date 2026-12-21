<?php
/**
 * Security hardening that doesn't depend on a plugin.
 *
 * HTTPS redirects and HSTS live in the site's .htaccess.
 *
 * @package feran-waju
 */

defined( 'ABSPATH' ) || exit;

// No theme/plugin file editor in wp-admin: a stolen admin login can't be turned into code changes.
if ( ! defined( 'DISALLOW_FILE_EDIT' ) ) {
	define( 'DISALLOW_FILE_EDIT', true );
}

// XML-RPC is unused here and is a common brute-force target.
add_filter( 'xmlrpc_enabled', '__return_false' );
add_filter(
	'wp_headers',
	function ( $headers ) {
		unset( $headers['X-Pingback'] );
		return $headers;
	}
);

// Don't advertise the WordPress version.
remove_action( 'wp_head', 'wp_generator' );
add_filter( 'the_generator', '__return_empty_string' );

/**
 * Basic browser security headers for every front-end and admin response.
 */
function fw_security_headers() {
	if ( headers_sent() ) {
		return;
	}
	header( 'X-Content-Type-Options: nosniff' );
	header( 'X-Frame-Options: SAMEORIGIN' );
	header( 'Referrer-Policy: strict-origin-when-cross-origin' );
	header( 'Permissions-Policy: camera=(), microphone=(), geolocation=(), payment=()' );
}
add_action( 'send_headers', 'fw_security_headers' );
add_action( 'admin_init', 'fw_security_headers' );
add_action( 'login_init', 'fw_security_headers' );

/**
 * Stop visitors discovering admin usernames through ?author=N and the public users API.
 */
function fw_block_author_scans() {
	// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- read-only check.
	if ( ! is_admin() && isset( $_GET['author'] ) && ! current_user_can( 'list_users' ) ) {
		wp_safe_redirect( home_url( '/' ), 301 );
		exit;
	}
}
add_action( 'template_redirect', 'fw_block_author_scans', 0 );

add_filter(
	'rest_endpoints',
	function ( $endpoints ) {
		if ( ! current_user_can( 'list_users' ) ) {
			unset( $endpoints['/wp/v2/users'], $endpoints['/wp/v2/users/(?P<id>[\d]+)'] );
		}
		return $endpoints;
	}
);

// Author archives would also reveal usernames; the site has no blog authors to show.
add_filter(
	'author_link',
	function () {
		return home_url( '/' );
	}
);

// Same message for a wrong username or a wrong password.
add_filter(
	'login_errors',
	function () {
		return __( 'The login details you entered are incorrect.', 'feran-waju' );
	}
);

// Leave sitemap user listings out for the same reason.
add_filter(
	'wp_sitemaps_add_provider',
	function ( $provider, $name ) {
		return 'users' === $name ? false : $provider;
	},
	10,
	2
);
