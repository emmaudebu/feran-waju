<?php
/**
 * HTML notification email for form submissions (table layout + inline styles for email clients).
 *
 * @package feran-waju
 *
 * @var array $args { form_label, heading, rows, consent, name, email, phone, dashboard_url, badge, submitted }
 */

$c = array(
	'black' => '#1a3327',
	'gold'  => '#c8b07a',
	'deep'  => '#76663d',
	'ivory' => '#f5f0e6',
	'page'  => '#ede7db',
	'ink'   => '#1d2b24',
	'muted' => '#5a6159',
	'line'  => '#e4dccb',
	'cream' => '#f3eee5',
);
$serif = "Georgia, 'Times New Roman', serif";
$sans  = "'Helvetica Neue', Helvetica, Arial, sans-serif";

$first_name = trim( strtok( $args['name'], ' ' ) );
$reply_url  = 'mailto:' . $args['email'] . '?subject=' . rawurlencode( 'Re: ' . $args['form_label'] . ' — FERAN & WAJU' );

$preheader = $args['name'] . ' · ' . $args['email'] . ( $args['phone'] ? ' · ' . $args['phone'] : '' );
?>
<!doctype html>
<html lang="en" xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="x-apple-disable-message-reformatting">
<meta name="color-scheme" content="light only">
<meta name="supported-color-schemes" content="light only">
<title><?php echo esc_html( $args['heading'] ); ?></title>
<style>
	body { margin: 0; padding: 0; width: 100% !important; -webkit-text-size-adjust: 100%; }
	a { text-decoration: none; }
	@media only screen and (max-width: 620px) {
		.fw-shell { width: 100% !important; }
		.fw-pad { padding-left: 24px !important; padding-right: 24px !important; }
		.fw-h1 { font-size: 28px !important; }
		.fw-btn { display: block !important; width: 100% !important; margin: 0 0 10px !important; }
		.fw-label, .fw-value { display: block !important; width: 100% !important; }
		.fw-label { padding-bottom: 2px !important; }
		.fw-value { border-top: 0 !important; padding-top: 0 !important; padding-bottom: 14px !important; }
		.fw-hide-sm { display: none !important; }
	}
</style>
</head>
<body style="margin:0;padding:0;background:<?php echo esc_attr( $c['page'] ); ?>;">
<div style="display:none;max-height:0;overflow:hidden;opacity:0;color:transparent;"><?php echo esc_html( $preheader ); ?></div>

<table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="background:<?php echo esc_attr( $c['page'] ); ?>;">
<tr><td align="center" style="padding:32px 12px;">

	<table role="presentation" class="fw-shell" width="600" cellpadding="0" cellspacing="0" border="0" style="width:600px;max-width:600px;background:#ffffff;">

		<!-- Header -->
		<tr><td class="fw-pad" style="background:<?php echo esc_attr( $c['black'] ); ?>;padding:28px 40px;">
			<table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0"><tr>
				<td valign="middle">
					<img src="<?php echo esc_url( fw_img( 'logo-mark.png' ) ); ?>" width="56" height="32" alt="FW" style="display:inline-block;vertical-align:middle;border:0;width:56px;height:auto;">
					<span style="display:inline-block;vertical-align:middle;padding-left:12px;">
						<span style="display:block;font-family:<?php echo esc_attr( $sans ); ?>;font-size:15px;letter-spacing:3px;color:<?php echo esc_attr( $c['cream'] ); ?>;">FERAN &amp; WAJU</span>
						<span style="display:block;font-family:<?php echo esc_attr( $sans ); ?>;font-size:9px;letter-spacing:5px;color:<?php echo esc_attr( $c['gold'] ); ?>;padding-top:3px;">REAL ESTATE</span>
					</span>
				</td>
				<td class="fw-hide-sm" align="right" valign="middle" style="font-family:<?php echo esc_attr( $sans ); ?>;font-size:10px;letter-spacing:3px;color:#b4b9ab;">NEW SUBMISSION</td>
			</tr></table>
		</td></tr>
		<tr><td style="height:3px;line-height:3px;font-size:0;background:<?php echo esc_attr( $c['gold'] ); ?>;">&nbsp;</td></tr>

		<!-- Title -->
		<tr><td class="fw-pad" style="padding:40px 40px 8px;background:<?php echo esc_attr( $c['ivory'] ); ?>;">
			<p style="margin:0 0 12px;font-family:<?php echo esc_attr( $sans ); ?>;font-size:11px;letter-spacing:3px;color:<?php echo esc_attr( $c['deep'] ); ?>;text-transform:uppercase;">&mdash;&nbsp; <?php echo esc_html( $args['form_label'] ); ?></p>
			<h1 class="fw-h1" style="margin:0;font-family:<?php echo esc_attr( $serif ); ?>;font-size:34px;line-height:1.15;font-weight:normal;color:<?php echo esc_attr( $c['ink'] ); ?>;"><?php echo esc_html( $args['heading'] ); ?></h1>
			<p style="margin:12px 0 0;font-family:<?php echo esc_attr( $sans ); ?>;font-size:13px;color:<?php echo esc_attr( $c['muted'] ); ?>;"><?php echo esc_html( $args['submitted'] ); ?></p>
			<?php if ( $args['badge'] ) : ?>
				<p style="margin:16px 0 0;"><span style="display:inline-block;padding:6px 12px;border:1px solid <?php echo esc_attr( $c['gold'] ); ?>;font-family:<?php echo esc_attr( $sans ); ?>;font-size:10px;letter-spacing:2px;text-transform:uppercase;color:<?php echo esc_attr( $c['deep'] ); ?>;background:#ffffff;"><?php echo esc_html( $args['badge'] ); ?></span></p>
			<?php endif; ?>
		</td></tr>

		<!-- Contact card -->
		<tr><td class="fw-pad" style="padding:24px 40px 36px;background:<?php echo esc_attr( $c['ivory'] ); ?>;">
			<table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="background:#ffffff;border:1px solid <?php echo esc_attr( $c['line'] ); ?>;border-top:3px solid <?php echo esc_attr( $c['gold'] ); ?>;">
				<tr><td style="padding:24px 26px;">
					<p style="margin:0;font-family:<?php echo esc_attr( $serif ); ?>;font-size:24px;line-height:1.2;color:<?php echo esc_attr( $c['ink'] ); ?>;"><?php echo esc_html( $args['name'] ); ?></p>
					<p style="margin:10px 0 0;font-family:<?php echo esc_attr( $sans ); ?>;font-size:14px;line-height:1.7;color:<?php echo esc_attr( $c['muted'] ); ?>;">
						<a href="mailto:<?php echo esc_attr( $args['email'] ); ?>" style="color:<?php echo esc_attr( $c['deep'] ); ?>;text-decoration:none;"><?php echo esc_html( $args['email'] ); ?></a>
						<?php if ( $args['phone'] ) : ?>
							<br><a href="tel:<?php echo esc_attr( preg_replace( '/[^0-9+]/', '', $args['phone'] ) ); ?>" style="color:<?php echo esc_attr( $c['deep'] ); ?>;text-decoration:none;"><?php echo esc_html( $args['phone'] ); ?></a>
						<?php endif; ?>
					</p>
					<table role="presentation" cellpadding="0" cellspacing="0" border="0" style="margin-top:20px;"><tr>
						<td class="fw-btn" style="padding-right:10px;">
							<a href="<?php echo esc_url( $reply_url, array( 'mailto' ) ); ?>" style="display:inline-block;padding:13px 22px;background:<?php echo esc_attr( $c['gold'] ); ?>;font-family:<?php echo esc_attr( $sans ); ?>;font-size:11px;font-weight:bold;letter-spacing:2px;text-transform:uppercase;color:<?php echo esc_attr( $c['black'] ); ?>;text-decoration:none;text-align:center;">
								<?php
								/* translators: %s: first name of the person who submitted the form */
								echo esc_html( $first_name ? sprintf( __( 'Reply to %s', 'feran-waju' ), $first_name ) : __( 'Reply', 'feran-waju' ) );
								?>
							</a>
						</td>
						<?php if ( $args['dashboard_url'] ) : ?>
							<td class="fw-btn">
								<a href="<?php echo esc_url( $args['dashboard_url'] ); ?>" style="display:inline-block;padding:12px 21px;border:1px solid <?php echo esc_attr( $c['deep'] ); ?>;font-family:<?php echo esc_attr( $sans ); ?>;font-size:11px;font-weight:bold;letter-spacing:2px;text-transform:uppercase;color:<?php echo esc_attr( $c['ink'] ); ?>;text-decoration:none;text-align:center;"><?php esc_html_e( 'View in Dashboard', 'feran-waju' ); ?></a>
							</td>
						<?php endif; ?>
					</tr></table>
				</td></tr>
			</table>
		</td></tr>

		<!-- Details -->
		<tr><td class="fw-pad" style="padding:36px 40px 8px;">
			<p style="margin:0 0 14px;font-family:<?php echo esc_attr( $sans ); ?>;font-size:11px;letter-spacing:3px;color:<?php echo esc_attr( $c['deep'] ); ?>;text-transform:uppercase;"><?php esc_html_e( 'Submission details', 'feran-waju' ); ?></p>
			<table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0">
				<?php foreach ( $args['rows'] as $row ) : ?>
					<?php if ( 'textarea' === $row['type'] ) : ?>
						<tr><td colspan="2" style="padding:18px 0;border-top:1px solid <?php echo esc_attr( $c['line'] ); ?>;">
							<p style="margin:0 0 10px;font-family:<?php echo esc_attr( $sans ); ?>;font-size:11px;letter-spacing:1.5px;text-transform:uppercase;color:<?php echo esc_attr( $c['muted'] ); ?>;"><?php echo esc_html( $row['label'] ); ?></p>
							<div style="padding:16px 18px;background:<?php echo esc_attr( $c['ivory'] ); ?>;border-left:3px solid <?php echo esc_attr( $c['gold'] ); ?>;font-family:<?php echo esc_attr( $serif ); ?>;font-size:16px;line-height:1.65;color:<?php echo esc_attr( $c['ink'] ); ?>;"><?php echo nl2br( esc_html( $row['value'] ) ); ?></div>
						</td></tr>
					<?php else : ?>
						<tr>
							<td class="fw-label" valign="top" width="38%" style="width:38%;padding:13px 16px 13px 0;border-top:1px solid <?php echo esc_attr( $c['line'] ); ?>;font-family:<?php echo esc_attr( $sans ); ?>;font-size:11px;line-height:1.5;letter-spacing:1.5px;text-transform:uppercase;color:<?php echo esc_attr( $c['muted'] ); ?>;"><?php echo esc_html( $row['label'] ); ?></td>
							<td class="fw-value" valign="top" style="padding:13px 0;border-top:1px solid <?php echo esc_attr( $c['line'] ); ?>;font-family:<?php echo esc_attr( $sans ); ?>;font-size:15px;line-height:1.5;color:<?php echo esc_attr( $c['ink'] ); ?>;">
								<?php if ( 'email' === $row['type'] ) : ?>
									<a href="mailto:<?php echo esc_attr( $row['value'] ); ?>" style="color:<?php echo esc_attr( $c['deep'] ); ?>;text-decoration:none;"><?php echo esc_html( $row['value'] ); ?></a>
								<?php elseif ( 'tel' === $row['type'] ) : ?>
									<a href="tel:<?php echo esc_attr( preg_replace( '/[^0-9+]/', '', $row['value'] ) ); ?>" style="color:<?php echo esc_attr( $c['deep'] ); ?>;text-decoration:none;"><?php echo esc_html( $row['value'] ); ?></a>
								<?php elseif ( 'url' === $row['type'] ) : ?>
									<a href="<?php echo esc_url( $row['value'] ); ?>" style="color:<?php echo esc_attr( $c['deep'] ); ?>;text-decoration:none;word-break:break-all;"><?php echo esc_html( $row['value'] ); ?></a>
								<?php else : ?>
									<?php echo esc_html( $row['value'] ); ?>
								<?php endif; ?>
							</td>
						</tr>
					<?php endif; ?>
				<?php endforeach; ?>
			</table>
		</td></tr>

		<!-- Consent -->
		<tr><td class="fw-pad" style="padding:20px 40px 40px;">
			<table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="border-top:1px solid <?php echo esc_attr( $c['line'] ); ?>;"><tr><td style="padding-top:16px;font-family:<?php echo esc_attr( $sans ); ?>;font-size:12px;line-height:1.6;color:<?php echo esc_attr( $c['muted'] ); ?>;">
				<strong style="color:<?php echo esc_attr( $c['ink'] ); ?>;font-weight:bold;">&#10003; <?php esc_html_e( 'Consent given:', 'feran-waju' ); ?></strong> <?php echo esc_html( $args['consent'] ); ?>
			</td></tr></table>
		</td></tr>

		<!-- Footer -->
		<tr><td class="fw-pad" style="background:<?php echo esc_attr( $c['black'] ); ?>;padding:28px 40px;">
			<p style="margin:0;font-family:<?php echo esc_attr( $serif ); ?>;font-style:italic;font-size:17px;color:<?php echo esc_attr( $c['gold'] ); ?>;">Building Value. Creating Legacies.</p>
			<p style="margin:10px 0 0;font-family:<?php echo esc_attr( $sans ); ?>;font-size:12px;line-height:1.7;color:#b4b9ab;">
				<?php
				/* translators: 1: form name, 2: site domain */
				echo esc_html( sprintf( __( 'Sent from the %1$s form on %2$s. Reply to this email to respond directly.', 'feran-waju' ), $args['form_label'], wp_parse_url( home_url(), PHP_URL_HOST ) ) );
				?>
				<br><?php echo esc_html( fw_opt( 'address_line1' ) . ', ' . fw_opt( 'address_line2' ) ); ?>
			</p>
		</td></tr>

	</table>

</td></tr>
</table>
</body>
</html>
