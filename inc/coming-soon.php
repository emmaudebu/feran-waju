<?php
/**
 * Coming Soon mode: visitors see a holding page while logged-in editors see the full site.
 *
 * On by default until switched off in Customizer > FERAN & WAJU Settings > Coming Soon Mode.
 *
 * @package feran-waju
 */

defined( 'ABSPATH' ) || exit;

function fw_coming_soon_enabled() {
	return (bool) get_theme_mod( 'fw_coming_soon', true );
}

/**
 * Whether the current request should get the holding page instead of the site.
 */
function fw_coming_soon_applies() {
	if ( ! fw_coming_soon_enabled() || is_admin() || wp_doing_ajax() || wp_doing_cron() || ( defined( 'REST_REQUEST' ) && REST_REQUEST ) ) {
		return false;
	}
	// Editors can preview the holding page with ?coming-soon=preview.
	// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- read-only preview flag.
	if ( isset( $_GET['coming-soon'] ) && 'preview' === $_GET['coming-soon'] ) {
		return true;
	}
	return ! current_user_can( 'edit_posts' );
}

function fw_coming_soon_render() {
	if ( ! fw_coming_soon_applies() ) {
		return;
	}
	// Keep the placeholder out of search results until launch.
	add_filter( 'wp_robots', 'wp_robots_no_robots' );
	add_filter(
		'pre_get_document_title',
		function () {
			return __( 'FERAN & WAJU — Coming Soon', 'feran-waju' );
		}
	);
	status_header( 200 );
	nocache_headers();
	get_template_part( 'template-parts/coming-soon' );
	exit;
}
add_action( 'template_redirect', 'fw_coming_soon_render', 0 );

/**
 * Admin-bar reminder that visitors currently see the holding page.
 */
function fw_coming_soon_admin_bar( $bar ) {
	if ( ! fw_coming_soon_enabled() || ! current_user_can( 'edit_posts' ) ) {
		return;
	}
	$bar->add_node(
		array(
			'id'    => 'fw-coming-soon',
			'title' => __( 'Coming Soon mode is ON', 'feran-waju' ),
			'href'  => admin_url( 'customize.php?autofocus[section]=fw_coming_soon' ),
			'meta'  => array( 'title' => __( 'Visitors see the Coming Soon page. Click to switch it off when you are ready to launch.', 'feran-waju' ) ),
		)
	);
	$bar->add_node(
		array(
			'parent' => 'fw-coming-soon',
			'id'     => 'fw-coming-soon-preview',
			'title'  => __( 'Preview the Coming Soon page', 'feran-waju' ),
			'href'   => add_query_arg( 'coming-soon', 'preview', home_url( '/' ) ),
		)
	);
}
add_action( 'admin_bar_menu', 'fw_coming_soon_admin_bar', 100 );

function fw_coming_soon_admin_bar_style() {
	if ( fw_coming_soon_enabled() && is_admin_bar_showing() ) {
		echo '<style>#wpadminbar #wp-admin-bar-fw-coming-soon > .ab-item{background:#c8b07a;color:#1a3327}</style>';
	}
}
add_action( 'wp_head', 'fw_coming_soon_admin_bar_style' );
add_action( 'admin_head', 'fw_coming_soon_admin_bar_style' );
