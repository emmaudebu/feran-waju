<?php
/**
 * Outgoing mail identity.
 *
 * Site emails are sent from an address on the site's own domain, with a matching envelope
 * sender (Return-Path), so SPF and the server's DKIM signature both align with the From
 * address and pass the domain's DMARC policy.
 *
 * @package feran-waju
 */

defined( 'ABSPATH' ) || exit;

function fw_mail_from_address() {
	$host = wp_parse_url( home_url(), PHP_URL_HOST );
	return 'no-reply@' . preg_replace( '/^www\./', '', $host );
}

add_filter( 'wp_mail_from', 'fw_mail_from_address' );

add_filter(
	'wp_mail_from_name',
	function () {
		return 'FERAN & WAJU Website';
	}
);

add_action(
	'phpmailer_init',
	function ( $phpmailer ) {
		// phpcs:ignore WordPress.NamingConventions.ValidVariableName.UsedPropertyNotSnakeCase -- PHPMailer API.
		$phpmailer->Sender = $phpmailer->From;
	}
);
