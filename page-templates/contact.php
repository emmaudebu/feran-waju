<?php
/**
 * Template Name: Contact
 *
 * @package feran-waju
 */

get_header();

fw_page_hero(
	array(
		'eyebrow' => __( 'Contact', 'feran-waju' ),
		'title'   => __( 'Let’s start a <em>conversation.</em>', 'feran-waju' ),
		'lead'    => __( 'Whether you have a property to sell, a partnership in mind or a general question, we would be glad to hear from you.', 'feran-waju' ),
	)
);
?>

<section class="section section--light form-section">
	<div class="container form-layout">
		<aside class="form-layout__aside reveal">
			<?php fw_eyebrow( __( 'Get in Touch', 'feran-waju' ) ); ?>
			<h2 class="section-title section-title--sm">FERAN &amp; WAJU LLC</h2>

			<ul class="contact-list" role="list">
				<li>
					<?php echo fw_icon( 'pin' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					<div>
						<span class="contact-list__label"><?php esc_html_e( 'Mailing Address', 'feran-waju' ); ?></span>
						<address><?php echo esc_html( fw_opt( 'address_line1' ) ); ?><br><?php echo esc_html( fw_opt( 'address_line2' ) ); ?></address>
					</div>
				</li>
				<li>
					<?php echo fw_icon( 'mail' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					<div>
						<span class="contact-list__label"><?php esc_html_e( 'Email', 'feran-waju' ); ?></span>
						<a href="mailto:<?php echo esc_attr( antispambot( fw_opt( 'email' ) ) ); ?>"><?php echo esc_html( antispambot( fw_opt( 'email' ) ) ); ?></a>
					</div>
				</li>
				<?php if ( fw_opt( 'phone' ) ) : ?>
					<li>
						<?php echo fw_icon( 'phone' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						<div>
							<span class="contact-list__label"><?php esc_html_e( 'Phone', 'feran-waju' ); ?></span>
							<a href="tel:<?php echo esc_attr( preg_replace( '/[^0-9+]/', '', fw_opt( 'phone' ) ) ); ?>"><?php echo esc_html( fw_opt( 'phone' ) ); ?></a>
						</div>
					</li>
				<?php endif; ?>
				<?php if ( fw_opt( 'hours' ) ) : ?>
					<li>
						<?php echo fw_icon( 'clock' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						<div>
							<span class="contact-list__label"><?php esc_html_e( 'Meetings', 'feran-waju' ); ?></span>
							<span><?php echo esc_html( fw_opt( 'hours' ) ); ?></span>
						</div>
					</li>
				<?php endif; ?>
			</ul>

			<?php
			while ( have_posts() ) :
				the_post();
				echo '<div class="prose prose--sm">';
				the_content();
				echo '</div>';
			endwhile;
			?>

			<div class="gov-box">
				<span class="contact-list__label"><?php esc_html_e( 'Government & Agency Inquiries', 'feran-waju' ); ?></span>
				<p><?php esc_html_e( 'Contracting officers and prime contractors can reach us directly through this form. Choose the government inquiry subject and it is routed to our business email.', 'feran-waju' ); ?></p>
				<a class="text-link" href="<?php echo esc_url( add_query_arg( 'subject', rawurlencode( FW_GOV_SUBJECT ), get_permalink() ) . '#fw-form-contact' ); ?>"><?php esc_html_e( 'Start a government inquiry', 'feran-waju' ); ?></a>
				<?php fw_capability_button( 'outline', 'btn--sm' ); ?>
			</div>

			<div class="aside-links">
				<a class="aside-link" href="<?php echo esc_url( fw_page_url( 'sell-your-property' ) ); ?>">
					<?php echo fw_icon( 'home' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					<span><strong><?php esc_html_e( 'Selling a property?', 'feran-waju' ); ?></strong> <?php esc_html_e( 'Use our property submission form.', 'feran-waju' ); ?></span>
				</a>
				<a class="aside-link" href="<?php echo esc_url( fw_page_url( 'contractor-application' ) ); ?>">
					<?php echo fw_icon( 'repairs' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					<span><strong><?php esc_html_e( 'Contractor or trade professional?', 'feran-waju' ); ?></strong> <?php esc_html_e( 'Apply to join our network.', 'feran-waju' ); ?></span>
				</a>
				<a class="aside-link" href="<?php echo esc_url( fw_page_url( 'partner-with-us' ) ); ?>">
					<?php echo fw_icon( 'handshake' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					<span><strong><?php esc_html_e( 'Builder or real estate professional?', 'feran-waju' ); ?></strong> <?php esc_html_e( 'Introduce your business.', 'feran-waju' ); ?></span>
				</a>
			</div>
		</aside>
		<div class="form-layout__main reveal" style="--i:1">
			<h2 class="form-title"><?php esc_html_e( 'Send a Message', 'feran-waju' ); ?></h2>
			<?php fw_render_form( 'contact' ); ?>
		</div>
	</div>
</section>

<?php
get_footer();
