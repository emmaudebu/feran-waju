<?php
/**
 * Outgoing mail.
 *
 * Site emails are sent from an address on the site's own domain, with a matching envelope
 * sender (Return-Path), so SPF and the server's DKIM signature both align with the From
 * address and pass the domain's DMARC policy.
 *
 * Hosts that disable PHP's mail() need SMTP. Add the mailbox password to wp-config.php and
 * all site mail goes through it:
 *
 *     define( 'FW_SMTP_PASS', '...' );
 *
 * Optional overrides: FW_SMTP_USER (default no-reply@<domain>), FW_SMTP_HOST (default
 * mail.<domain>), FW_SMTP_PORT (default 465, SSL).
 *
 * @package feran-waju
 */

defined( 'ABSPATH' ) || exit;

function fw_mail_domain() {
	return preg_replace( '/^www\./', '', (string) wp_parse_url( home_url(), PHP_URL_HOST ) );
}

function fw_mail_from_address() {
	return defined( 'FW_SMTP_USER' ) ? FW_SMTP_USER : 'no-reply@' . fw_mail_domain();
}

function fw_smtp_configured() {
	return defined( 'FW_SMTP_PASS' ) && '' !== FW_SMTP_PASS;
}

/**
 * Whether this server can send mail at all (SMTP set up, or PHP mail() available).
 */
function fw_mail_can_send() {
	return fw_smtp_configured() || function_exists( 'mail' );
}

add_filter( 'wp_mail_from', 'fw_mail_from_address' );

add_filter(
	'wp_mail_from_name',
	function () {
		return 'FERAN & WAJU Website';
	}
);

// phpcs:disable WordPress.NamingConventions.ValidVariableName.UsedPropertyNotSnakeCase -- PHPMailer API.
add_action(
	'phpmailer_init',
	function ( $phpmailer ) {
		$phpmailer->Sender = $phpmailer->From;

		if ( ! fw_smtp_configured() ) {
			return;
		}
		$phpmailer->isSMTP();
		$phpmailer->Host       = defined( 'FW_SMTP_HOST' ) ? FW_SMTP_HOST : 'mail.' . fw_mail_domain();
		$phpmailer->Port       = defined( 'FW_SMTP_PORT' ) ? (int) FW_SMTP_PORT : 465;
		$phpmailer->SMTPSecure = 587 === $phpmailer->Port ? 'tls' : 'ssl';
		$phpmailer->SMTPAuth   = true;
		$phpmailer->Username   = fw_mail_from_address();
		$phpmailer->Password   = FW_SMTP_PASS;
	}
);
// phpcs:enable

/**
 * Last line of defence: if mail can't be sent, skip it instead of letting PHPMailer
 * fatally call a disabled mail() function. Returning non-null short-circuits wp_mail().
 */
add_filter(
	'pre_wp_mail',
	function ( $result ) {
		if ( null === $result && ! fw_mail_can_send() ) {
			error_log( 'FERAN & WAJU: email not sent — PHP mail() is disabled on this server and SMTP is not configured (define FW_SMTP_PASS in wp-config.php).' ); // phpcs:ignore WordPress.PHP.DevelopmentFunctions.error_log_error_log
			return false;
		}
		return $result;
	}
);
