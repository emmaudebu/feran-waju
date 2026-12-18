<?php
/**
 * Site header.
 *
 * @package feran-waju
 */

?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="icon" href="<?php echo esc_url( fw_img( 'favicon.png' ) ); ?>" sizes="any">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip-link" href="#main"><?php esc_html_e( 'Skip to content', 'feran-waju' ); ?></a>

<header class="site-header" id="site-header">
	<div class="container site-header__inner">
		<?php fw_brand(); ?>

		<nav class="primary-nav" aria-label="<?php esc_attr_e( 'Primary', 'feran-waju' ); ?>">
			<?php fw_menu( 'primary', 'primary-nav__list' ); ?>
		</nav>

		<div class="site-header__actions">
			<a class="btn btn--outline btn--sm site-header__cta" href="<?php echo esc_url( fw_page_url( 'sell-your-property' ) ); ?>"><span><?php esc_html_e( 'Sell Your Property', 'feran-waju' ); ?></span></a>
			<button class="nav-toggle" type="button" aria-controls="mobile-menu" aria-expanded="false">
				<span class="nav-toggle__bars" aria-hidden="true"><span></span><span></span><span></span></span>
				<span class="screen-reader-text"><?php esc_html_e( 'Menu', 'feran-waju' ); ?></span>
			</button>
		</div>
	</div>
</header>

<div class="mobile-menu" id="mobile-menu" inert>
	<div class="mobile-menu__inner container">
		<nav aria-label="<?php esc_attr_e( 'Mobile', 'feran-waju' ); ?>">
			<?php fw_menu( 'footer', 'mobile-menu__list' ); ?>
		</nav>
		<div class="mobile-menu__footer">
			<a class="btn btn--gold" href="<?php echo esc_url( fw_page_url( 'sell-your-property' ) ); ?>"><span><?php esc_html_e( 'Sell Your Property', 'feran-waju' ); ?></span><?php echo fw_arrow(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></a>
			<p class="mobile-menu__contact">
				<a href="mailto:<?php echo esc_attr( antispambot( fw_opt( 'email' ) ) ); ?>"><?php echo esc_html( antispambot( fw_opt( 'email' ) ) ); ?></a>
				<span><?php echo esc_html( fw_opt( 'address_line1' ) . ', ' . fw_opt( 'address_line2' ) ); ?></span>
			</p>
		</div>
	</div>
</div>

<main id="main" class="site-main">
