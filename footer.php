<?php
/**
 * Site footer.
 *
 * @package feran-waju
 */

?>
</main>

<footer class="site-footer">
	<div class="container">
		<div class="site-footer__brand">
			<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="site-footer__logo-link" aria-label="<?php esc_attr_e( 'FERAN & WAJU Real Estate — Home', 'feran-waju' ); ?>">
				<img class="site-footer__logo" src="<?php echo esc_url( fw_img( 'logo.png' ) ); ?>" alt="<?php esc_attr_e( 'FERAN & WAJU Real Estate', 'feran-waju' ); ?>" width="392" height="256" loading="lazy">
			</a>
			<p class="site-footer__tagline"><?php esc_html_e( 'Building Value. Creating Legacies.', 'feran-waju' ); ?></p>
		</div>

		<div class="site-footer__cols">
			<div class="site-footer__col">
				<h2 class="site-footer__heading"><?php esc_html_e( 'Explore', 'feran-waju' ); ?></h2>
				<nav aria-label="<?php esc_attr_e( 'Footer', 'feran-waju' ); ?>">
					<?php fw_menu( 'footer', 'site-footer__menu' ); ?>
				</nav>
			</div>
			<div class="site-footer__col">
				<h2 class="site-footer__heading"><?php esc_html_e( 'Contact Us', 'feran-waju' ); ?></h2>
				<?php fw_contact_block(); ?>
				<?php fw_social_links(); ?>
				<?php fw_capability_button( 'outline', 'btn--sm site-footer__download' ); ?>
			</div>
			<div class="site-footer__col site-footer__col--cta">
				<h2 class="site-footer__heading"><?php esc_html_e( 'Have a Property?', 'feran-waju' ); ?></h2>
				<p><?php esc_html_e( 'We evaluate vacant land, tear-downs, renovation opportunities and residential development sites across Dallas–Fort Worth and surrounding areas.', 'feran-waju' ); ?></p>
				<?php fw_button( __( 'Submit Your Property', 'feran-waju' ), fw_page_url( 'sell-your-property' ), 'outline', 'btn--sm' ); ?>
			</div>
		</div>

		<div class="site-footer__legal">
			<nav aria-label="<?php esc_attr_e( 'Legal', 'feran-waju' ); ?>">
				<?php fw_menu( 'legal', 'site-footer__legal-menu' ); ?>
			</nav>
			<p class="site-footer__copy">&copy; <?php echo esc_html( gmdate( 'Y' ) ); ?> FERAN &amp; WAJU LLC. <?php esc_html_e( 'All rights reserved.', 'feran-waju' ); ?></p>
		</div>
		<p class="site-footer__note"><?php esc_html_e( 'Photographs and renderings on this website are illustrative and do not depict completed FERAN & WAJU projects unless a project is identified as completed.', 'feran-waju' ); ?></p>
	</div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
