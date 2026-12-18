<?php
/**
 * Coming Soon holding page (standalone document).
 *
 * @package feran-waju
 */

$slides = fw_hero_slides();
$bg_id  = $slides ? $slides[0] : 0;
$email  = fw_opt( 'email' );
$phone  = fw_opt( 'phone' );
?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="icon" href="<?php echo esc_url( fw_img( 'favicon.png' ) ); ?>" sizes="any">
	<?php wp_head(); ?>
</head>
<body <?php body_class( 'coming-soon-page' ); ?>>
<?php wp_body_open(); ?>

<div class="cs">
	<?php if ( $bg_id ) : ?>
		<div class="cs__bg" aria-hidden="true">
			<?php
			echo wp_get_attachment_image(
				$bg_id,
				'fw-wide',
				false,
				array(
					'alt'           => '',
					'sizes'         => '100vw',
					'fetchpriority' => 'high',
				)
			);
			?>
		</div>
	<?php endif; ?>
	<div class="cs__grid" aria-hidden="true"></div>

	<header class="cs__top container">
		<span class="brand">
			<img class="brand__mark" src="<?php echo esc_url( fw_img( 'logo-mark.png' ) ); ?>" alt="" width="296" height="168">
			<span class="brand__text"><span class="brand__name">FERAN &amp; WAJU</span><span class="brand__sub"><?php esc_html_e( 'Real Estate', 'feran-waju' ); ?></span></span>
		</span>
		<span class="cs__status"><span class="cs__pulse" aria-hidden="true"></span><?php esc_html_e( 'New website in progress', 'feran-waju' ); ?></span>
	</header>

	<main class="cs__main container">
		<div class="cs__content">
			<?php fw_eyebrow( fw_opt( 'hero_eyebrow' ) ); ?>
			<h1 class="cs__title">
				<span class="cs__line"><?php esc_html_e( 'Something lasting', 'feran-waju' ); ?></span>
				<span class="cs__line cs__line--accent"><?php esc_html_e( 'is being built.', 'feran-waju' ); ?></span>
			</h1>
			<p class="cs__text"><?php echo esc_html( fw_opt( 'coming_soon_text' ) ); ?></p>

			<div class="cs__progress" aria-hidden="true"><span></span></div>

			<div class="btn-row cs__actions">
				<?php if ( $email ) : ?>
					<a class="btn btn--gold" href="mailto:<?php echo esc_attr( antispambot( $email ) ); ?>"><span><?php esc_html_e( 'Get in Touch', 'feran-waju' ); ?></span><?php echo fw_arrow(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static SVG. ?></a>
				<?php endif; ?>
				<?php fw_capability_button( 'outline' ); ?>
			</div>
		</div>
		<div class="cs__art">
			<?php get_template_part( 'template-parts/hero-art' ); ?>
		</div>
	</main>

	<footer class="cs__bottom container">
		<ul class="cs__contact" role="list">
			<li><?php echo fw_icon( 'pin' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><span><?php echo esc_html( fw_opt( 'address_line1' ) . ', ' . fw_opt( 'address_line2' ) ); ?></span></li>
			<?php if ( $email ) : ?>
				<li><?php echo fw_icon( 'mail' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><a href="mailto:<?php echo esc_attr( antispambot( $email ) ); ?>"><?php echo esc_html( antispambot( $email ) ); ?></a></li>
			<?php endif; ?>
			<?php if ( $phone ) : ?>
				<li><?php echo fw_icon( 'phone' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><a href="tel:<?php echo esc_attr( preg_replace( '/[^0-9+]/', '', $phone ) ); ?>"><?php echo esc_html( $phone ); ?></a></li>
			<?php endif; ?>
		</ul>
		<?php fw_social_links(); ?>
		<p class="cs__copy">&copy; <?php echo esc_html( gmdate( 'Y' ) ); ?> FERAN &amp; WAJU LLC</p>
	</footer>
</div>

<?php wp_footer(); ?>
</body>
</html>
