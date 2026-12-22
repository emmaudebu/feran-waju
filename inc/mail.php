<?php
/**
 * Outgoing mail.
 *
 * Site emails are sent from an address on the site's own domain, with a matching envelope
 * sender (Return-Path), so SPF and the server's DKIM signature both align with the From
 * address and pass the domain's DMARC policy.
 *
 * Transport, in order of preference:
 * 1. SMTP, when a mailbox password is set in wp-config.php:
 *
 *        define( 'FW_SMTP_PASS', '...' );
 *
 *    Optional overrides: FW_SMTP_USER (default no-reply@<domain>), FW_SMTP_HOST (default
 *    mail.<domain>), FW_SMTP_PORT (default 465, SSL).
 * 2. PHP's mail() function.
 * 3. The server's sendmail program, for hosts that disable mail() but still allow popen().
 * 4. Plain SMTP to the server's own mail service on localhost:25, for hosts (like Truehost)
 *    that disable both. cPanel's Exim accepts local connections without a password.
 *
 * Dashboard → "Website Email" shows the active transport and sends a test message.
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
 * How this server can send mail: 'smtp', 'mail', 'sendmail', 'local', or '' when it can't.
 */
function fw_mail_transport() {
	if ( fw_smtp_configured() ) {
		$transport = 'smtp';
	} elseif ( function_exists( 'mail' ) ) {
		$transport = 'mail';
	} elseif ( function_exists( 'popen' ) && function_exists( 'escapeshellcmd' ) && function_exists( 'escapeshellarg' ) ) {
		$transport = 'sendmail';
	} elseif ( function_exists( 'stream_socket_client' ) ) {
		$transport = 'local';
	} else {
		$transport = '';
	}
	return apply_filters( 'fw_mail_transport', $transport );
}

function fw_mail_can_send() {
	return '' !== fw_mail_transport();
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

		$transport = fw_mail_transport();
		if ( 'sendmail' === $transport ) {
			$phpmailer->isSendmail();
			return;
		}
		if ( 'local' === $transport ) {
			$phpmailer->isSMTP();
			$phpmailer->Host        = defined( 'FW_SMTP_HOST' ) ? FW_SMTP_HOST : 'localhost';
			$phpmailer->Port        = 25;
			$phpmailer->SMTPAuth    = false;
			$phpmailer->SMTPAutoTLS = false; // Loopback only; the server certificate won't match "localhost".
			$phpmailer->Timeout     = 15;
			return;
		}
		if ( 'smtp' !== $transport ) {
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
 * fatally call a disabled function. Returning non-null short-circuits wp_mail().
 */
add_filter(
	'pre_wp_mail',
	function ( $result ) {
		if ( null === $result && ! fw_mail_can_send() ) {
			error_log( 'FERAN & WAJU: email not sent — this server allows neither mail() nor sendmail, and SMTP is not configured (define FW_SMTP_PASS in wp-config.php).' ); // phpcs:ignore WordPress.PHP.DevelopmentFunctions.error_log_error_log
			return false;
		}
		return $result;
	}
);

/**
 * The mail server's queue ID for the last message sent over SMTP (e.g. Exim's
 * "1vXabc-0001Ab-Cd"). cPanel → Track Delivery can look a message up by it.
 */
function fw_mail_last_queue_id() {
	global $phpmailer;
	// phpcs:ignore WordPress.NamingConventions.ValidVariableName.UsedPropertyNotSnakeCase -- PHPMailer API.
	if ( ! $phpmailer instanceof PHPMailer\PHPMailer\PHPMailer || 'smtp' !== $phpmailer->Mailer ) {
		return '';
	}
	$id = $phpmailer->getSMTPInstance()->getLastTransactionID();
	return is_string( $id ) ? $id : '';
}

/**
 * The mail server's own words when it refused the last SMTP message, e.g.
 * "550 Rejected: message looks like spam". PHPMailer only reports "Data not accepted".
 */
function fw_mail_server_error() {
	global $phpmailer;
	// phpcs:ignore WordPress.NamingConventions.ValidVariableName.UsedPropertyNotSnakeCase -- PHPMailer API.
	if ( ! $phpmailer instanceof PHPMailer\PHPMailer\PHPMailer || 'smtp' !== $phpmailer->Mailer ) {
		return '';
	}
	$smtp  = $phpmailer->getSMTPInstance();
	$error = $smtp->getError();
	$reply = ! empty( $error['detail'] ) ? $error['detail'] : $smtp->getLastReply();
	return trim( preg_replace( '/\s+/', ' ', (string) $reply ) );
}

/**
 * wp_mail() that also reports what happened: sent or not, the server's queue ID and any error.
 */
function fw_mail_send( $to, $subject, $message, $headers = array() ) {
	$error   = '';
	$capture = function ( $wp_error ) use ( &$error ) {
		$error = $wp_error->get_error_message();
	};
	add_action( 'wp_mail_failed', $capture );
	$sent = wp_mail( $to, $subject, $message, $headers );
	remove_action( 'wp_mail_failed', $capture );

	if ( ! $sent ) {
		$reply = fw_mail_server_error();
		if ( $reply ) {
			/* translators: %s: the mail server's reply */
			$error .= ' ' . sprintf( __( 'Mail server said: %s', 'feran-waju' ), $reply );
		}
		error_log( 'FERAN & WAJU: email to ' . $to . ' failed. ' . $error ); // phpcs:ignore WordPress.PHP.DevelopmentFunctions.error_log_error_log
	}

	return array(
		'sent'      => (bool) $sent,
		'to'        => $to,
		'transport' => fw_mail_transport(),
		'queue_id'  => $sent ? fw_mail_last_queue_id() : '',
		'error'     => $error,
		'time'      => time(),
	);
}

/**
 * One line describing a fw_mail_send() result, for the dashboard.
 */
function fw_mail_result_text( $result ) {
	if ( ! is_array( $result ) || ! isset( $result['sent'] ) ) {
		return __( 'Not recorded (received before email logging was added).', 'feran-waju' );
	}
	if ( ! $result['sent'] ) {
		/* translators: 1: email address, 2: error message */
		return sprintf( __( 'Not sent to %1$s. %2$s', 'feran-waju' ), $result['to'], $result['error'] );
	}
	$text = sprintf( /* translators: %s: email address */ __( 'Accepted by the mail server for %s.', 'feran-waju' ), $result['to'] );
	if ( $result['queue_id'] ) {
		/* translators: %s: mail server message ID */
		$text .= ' ' . sprintf( __( 'Server message ID: %s (search for it in cPanel → Track Delivery).', 'feran-waju' ), $result['queue_id'] );
	}
	return $text;
}

/* ---------- Dashboard: status and test email ---------- */

function fw_mail_transport_label( $transport ) {
	$labels = array(
		'smtp'     => __( 'SMTP (authenticated mailbox)', 'feran-waju' ),
		'mail'     => __( 'PHP mail()', 'feran-waju' ),
		'sendmail' => __( 'Server sendmail', 'feran-waju' ),
		'local'    => __( 'Server mail service (localhost SMTP)', 'feran-waju' ),
	);
	return isset( $labels[ $transport ] ) ? $labels[ $transport ] : __( 'None — emails cannot be sent', 'feran-waju' );
}

function fw_mail_notify_address() {
	return fw_opt( 'notify_email' ) ? fw_opt( 'notify_email' ) : fw_opt( 'email' );
}

function fw_mail_dashboard_widget() {
	if ( current_user_can( 'manage_options' ) ) {
		wp_add_dashboard_widget( 'fw_mail_status', __( 'Website Email', 'feran-waju' ), 'fw_mail_dashboard_widget_html' );
	}
}
add_action( 'wp_dashboard_setup', 'fw_mail_dashboard_widget' );

function fw_mail_dashboard_widget_html() {
	$transport = fw_mail_transport();
	// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- display-only result flag.
	$result = isset( $_GET['fw_mail_test'] ) ? sanitize_key( $_GET['fw_mail_test'] ) : '';
	if ( in_array( $result, array( 'sent', 'failed' ), true ) ) {
		$test = get_transient( 'fw_mail_test_result' );
		printf(
			'<div class="notice notice-%1$s inline"><p>%2$s%3$s</p></div>',
			'sent' === $result ? 'success' : 'error',
			esc_html( fw_mail_result_text( $test ) ),
			'sent' === $result ? ' ' . esc_html__( 'Check that inbox, including Junk.', 'feran-waju' ) : ''
		);
		$log = get_transient( 'fw_mail_test_log' );
		if ( $log ) {
			echo '<details><summary>' . esc_html__( 'Mail server conversation', 'feran-waju' ) . '</summary><pre style="white-space:pre-wrap;font-size:11px;max-height:260px;overflow:auto">' . esc_html( $log ) . '</pre></details>';
		}
	}
	printf(
		'<p><strong>%1$s</strong> %2$s<br><strong>%3$s</strong> %4$s<br><strong>%5$s</strong> %6$s</p>',
		esc_html__( 'Sending method:', 'feran-waju' ),
		esc_html( fw_mail_transport_label( $transport ) ),
		esc_html__( 'From:', 'feran-waju' ),
		esc_html( fw_mail_from_address() ),
		esc_html__( 'Form notifications go to:', 'feran-waju' ),
		esc_html( fw_mail_notify_address() )
	);
	$checks = array();
	foreach ( array( 'mail', 'popen', 'stream_socket_client' ) as $fn ) {
		$checks[] = $fn . ( function_exists( $fn ) ? ' ✓' : ' ✗' );
	}
	echo '<p class="description">' . esc_html__( 'Server functions:', 'feran-waju' ) . ' ' . esc_html( implode( ' · ', $checks ) ) . ( fw_smtp_configured() ? ' · FW_SMTP_PASS ✓' : '' ) . '</p>';
	if ( $transport ) {
		printf(
			'<form method="post" action="%1$s"><input type="hidden" name="action" value="fw_mail_test">%2$s<p><label for="fw_mail_test_to">%3$s</label><br><input type="email" id="fw_mail_test_to" name="fw_mail_test_to" class="regular-text" value="%4$s"></p><p class="description">%5$s</p><p><label><input type="radio" name="fw_mail_test_kind" value="simple" checked> %7$s</label><br><label><input type="radio" name="fw_mail_test_kind" value="form"> %8$s</label></p><p><button type="submit" class="button button-primary">%6$s</button></p></form>',
			esc_url( admin_url( 'admin-post.php' ) ),
			wp_nonce_field( 'fw_mail_test', '_wpnonce', true, false ), // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- core markup.
			esc_html__( 'Send test to', 'feran-waju' ),
			esc_attr( fw_mail_notify_address() ),
			esc_html__( 'To check delivery and authentication, send a test to a Gmail address and use “Show original”: SPF, DKIM and DMARC should all say PASS.', 'feran-waju' ),
			esc_html__( 'Send test email', 'feran-waju' ),
			esc_html__( 'Short plain test', 'feran-waju' ),
			esc_html__( 'Sample form notification (same as a real Contact form email)', 'feran-waju' )
		);
	}
}

function fw_mail_send_test() {
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( esc_html__( 'You are not allowed to do that.', 'feran-waju' ) );
	}
	check_admin_referer( 'fw_mail_test' );

	// Record the SMTP conversation, keeping only commands and server replies (never AUTH data or the message).
	$log   = array();
	$debug = function ( $phpmailer ) use ( &$log ) {
		// phpcs:disable WordPress.NamingConventions.ValidVariableName.UsedPropertyNotSnakeCase -- PHPMailer API.
		$phpmailer->SMTPDebug   = 2;
		$phpmailer->Debugoutput = function ( $line ) use ( &$log ) {
			$line = trim( $line );
			if ( 0 === strpos( $line, 'CLIENT -> SERVER:' ) ) {
				$command = trim( substr( $line, 17 ) );
				if ( 0 === stripos( $command, 'AUTH' ) ) {
					$line = 'CLIENT -> SERVER: AUTH [hidden]';
				} elseif ( ! preg_match( '/^(EHLO|HELO|STARTTLS|MAIL FROM|RCPT TO|DATA|QUIT|RSET)\b/i', $command ) ) {
					return;
				}
			}
			$log[] = $line;
		};
		// phpcs:enable
	};
	add_action( 'phpmailer_init', $debug, 99 );
	$to   = isset( $_POST['fw_mail_test_to'] ) ? sanitize_email( wp_unslash( $_POST['fw_mail_test_to'] ) ) : '';
	$to   = is_email( $to ) ? $to : fw_mail_notify_address();
	if ( isset( $_POST['fw_mail_test_kind'] ) && 'form' === $_POST['fw_mail_test_kind'] ) {
		// TEMP diagnostic: strip parts of the sample to find what the spam filter objects to.
		$variant = isset( $_POST['fw_variant'] ) ? sanitize_key( $_POST['fw_variant'] ) : '';
		add_filter(
			'wp_mail',
			function ( $atts ) use ( $variant ) {
				if ( false !== strpos( $variant, 'noreplyto' ) ) {
					$atts['headers'] = array_values( array_filter( (array) $atts['headers'], function ( $h ) { return 0 !== stripos( $h, 'Reply-To:' ); } ) );
				}
				if ( false !== strpos( $variant, 'nopre' ) ) {
					$atts['message'] = preg_replace( '#<div style="display:none;[^"]*">.*?</div>#s', '', $atts['message'] );
				}
				return $atts;
			}
		);
		$test = fw_mail_send_sample_submission( $to );
	} else {
		$test = fw_mail_send(
			$to,
			__( '[FERAN & WAJU] Website email test', 'feran-waju' ),
			sprintf(
				/* translators: 1: site URL, 2: sending method, 3: date and time */
				__( "This is a test from %1\$s.\n\nIf you can read this, form notifications from the website will reach this inbox.\n\nSending method: %2\$s\nSent: %3\$s", 'feran-waju' ),
				home_url( '/' ),
				fw_mail_transport_label( fw_mail_transport() ),
				wp_date( 'F j, Y g:i a' )
			)
		);
	}
	remove_action( 'phpmailer_init', $debug, 99 );
	// The global PHPMailer is reused by later sends; turn debugging back off.
	global $phpmailer;
	if ( $phpmailer instanceof PHPMailer\PHPMailer\PHPMailer ) {
		$phpmailer->SMTPDebug = 0; // phpcs:ignore WordPress.NamingConventions.ValidVariableName.UsedPropertyNotSnakeCase
	}

	set_transient( 'fw_mail_test_result', $test, 10 * MINUTE_IN_SECONDS );
	set_transient( 'fw_mail_test_log', implode( "\n", $log ), 10 * MINUTE_IN_SECONDS );
	wp_safe_redirect( add_query_arg( 'fw_mail_test', $test['sent'] ? 'sent' : 'failed', admin_url( 'index.php' ) ) . '#fw_mail_status' );
	exit;
}
add_action( 'admin_post_fw_mail_test', 'fw_mail_send_test' );

/**
 * Send the same email a Contact form government inquiry produces, filled with sample details.
 */
function fw_mail_send_sample_submission( $to ) {
	$values = array(
		'name'         => 'Sample Visitor',
		'email'        => 'sample.visitor@gmail.com',
		'phone'        => '(214) 555-0123',
		'organization' => 'Sample Agency',
		'subject'      => FW_GOV_SUBJECT,
		'message'      => __( 'This is a sample message sent from the dashboard to test form notifications. No one submitted this form.', 'feran-waju' ),
		'consent'      => '1',
	);
	$labelled = array();
	foreach ( fw_input_fields( fw_forms()['contact'] ) as $key => $field ) {
		$labelled[ $field['label'] ] = $values[ $key ];
	}
	$labelled[ __( 'Consent', 'feran-waju' ) ] = fw_opt( 'consent_text' );

	$route = function () use ( $to ) {
		return $to;
	};
	add_filter( 'fw_submission_email_to', $route );
	$result = fw_send_submission_email( 'contact', $values, __( 'Government Inquiry', 'feran-waju' ) . ' — ' . $values['name'] . ' (sample)', $labelled );
	remove_filter( 'fw_submission_email_to', $route );
	return $result;
}
