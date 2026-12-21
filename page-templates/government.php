<?php
/**
 * Template Name: Government & Commercial Services
 *
 * Company identifiers, NAICS codes, certifications and the capability statement are managed in
 * Appearance → Customize → FERAN & WAJU Settings.
 *
 * @package feran-waju
 */

get_header();

$gov_inquiry = add_query_arg( 'subject', rawurlencode( FW_GOV_SUBJECT ), fw_page_url( 'contact' ) ) . '#fw-form-contact';

fw_page_hero(
	array(
		'eyebrow'    => __( 'Government & Public Sector Services', 'feran-waju' ),
		'title'      => __( 'Building Properties. <em>Serving Communities.</em>', 'feran-waju' ),
		'crumb'      => __( 'Government Services', 'feran-waju' ),
		'lead'       => __( 'Residential construction, housing rehabilitation and facility service solutions across Dallas–Fort Worth and surrounding areas.', 'feran-waju' ),
		'class'      => 'page-hero--forest',
		'capability' => true,
		'buttons'    => array( array( __( 'Partner With Us', 'feran-waju' ), $gov_inquiry, 'outline' ) ),
	)
);

$services = array(
	array( 'redevelopment', __( 'Residential Rehabilitation', 'feran-waju' ), __( 'Residential remodeling, housing improvements, property restoration, accessibility modifications and home repair projects.', 'feran-waju' ) ),
	array( 'builder', __( 'Residential Construction', 'feran-waju' ), __( 'Single-family and multifamily residential construction opportunities, including affordable housing and community development initiatives.', 'feran-waju' ) ),
	array( 'residential', __( 'Real Estate Development', 'feran-waju' ), __( 'Residential development, new housing for sale, duplexes, townhomes and community revitalization opportunities.', 'feran-waju' ) ),
	array( 'facility', __( 'Facilities Support Services', 'feran-waju' ), __( 'Coordinated building operations, facility support and property maintenance solutions.', 'feran-waju' ) ),
	array( 'janitorial', __( 'Janitorial Services', 'feran-waju' ), __( 'Commercial cleaning, custodial services, common-area cleaning and property turnover cleaning.', 'feran-waju' ) ),
	array( 'repairs', __( 'Building and Property Services', 'feran-waju' ), __( 'Specialty building maintenance, pressure washing, gutter cleaning and other qualifying property support services.', 'feran-waju' ) ),
);

$commitments = array(
	array( 'shield', __( 'Quality workmanship and documented project standards', 'feran-waju' ) ),
	array( 'conversation', __( 'Transparent communication and accountability', 'feran-waju' ) ),
	array( 'clipboard', __( 'Responsible cost and schedule management', 'feran-waju' ) ),
	array( 'hardhat', __( 'Safety and regulatory compliance', 'feran-waju' ) ),
	array( 'handshake', __( 'Professional relationships with qualified industry partners', 'feran-waju' ) ),
);

$naics  = fw_naics_codes();
$badges = fw_certifications();
?>

<section class="section section--light gov-intro">
	<div class="container gov-intro__grid">
		<div class="reveal">
			<?php fw_eyebrow( __( 'Who We Are', 'feran-waju' ) ); ?>
			<h2 class="section-title"><?php esc_html_e( 'A Dallas-based partner for', 'feran-waju' ); ?> <em><?php esc_html_e( 'stronger communities.', 'feran-waju' ); ?></em></h2>
		</div>
		<div class="gov-intro__body reveal" style="--i:1">
			<p class="lead"><?php esc_html_e( 'FERAN & WAJU LLC is a Dallas-based, woman-owned small business focused on real estate development, residential construction, housing rehabilitation and property services.', 'feran-waju' ); ?></p>
			<p><?php esc_html_e( 'Our mission is to contribute to stronger communities through responsible development, quality workmanship, accountable project management and reliable service delivery.', 'feran-waju' ); ?></p>
			<p><?php esc_html_e( 'We welcome opportunities to collaborate with government agencies, housing authorities, municipalities, established prime contractors and qualified industry partners throughout North Texas.', 'feran-waju' ); ?></p>
			<?php
			while ( have_posts() ) :
				the_post();
				the_content();
			endwhile;
			?>
		</div>
	</div>
</section>

<section class="section section--ivory" id="services">
	<div class="container">
		<div class="section-head section-head--split reveal">
			<div>
				<?php fw_eyebrow( __( 'What We Offer', 'feran-waju' ) ); ?>
				<h2 class="section-title"><?php esc_html_e( 'Our Service Focus', 'feran-waju' ); ?></h2>
			</div>
			<p class="section-head__text"><?php esc_html_e( 'Housing, construction and property services for public agencies, prime contractors and commercial clients across Dallas–Fort Worth and surrounding areas.', 'feran-waju' ); ?></p>
		</div>
		<div class="focus__grid focus__grid--3">
			<?php foreach ( $services as $i => $service ) : ?>
				<article class="focus-card reveal" style="--i:<?php echo (int) $i % 3; ?>">
					<span class="focus-card__num"><?php echo esc_html( sprintf( '%02d', $i + 1 ) ); ?></span>
					<?php echo fw_icon( $service[0], 'focus-card__icon' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					<h3 class="focus-card__title"><?php echo esc_html( $service[1] ); ?></h3>
					<p class="focus-card__text"><?php echo esc_html( $service[2] ); ?></p>
				</article>
			<?php endforeach; ?>
		</div>
	</div>
</section>

<section class="section section--forest gov-data" id="company-data">
	<div class="container">
		<div class="section-head section-head--split reveal">
			<div>
				<?php fw_eyebrow( __( 'Company Data', 'feran-waju' ) ); ?>
				<h2 class="section-title"><?php esc_html_e( 'Credentials at a', 'feran-waju' ); ?> <em><?php esc_html_e( 'glance.', 'feran-waju' ); ?></em></h2>
			</div>
			<p class="section-head__text"><?php esc_html_e( 'Only verified identifiers and approved certifications are published here. Details are updated as registrations are completed.', 'feran-waju' ); ?></p>
		</div>

		<div class="gov-data__grid">
			<div class="gov-panel reveal">
				<h3 class="gov-panel__title"><?php echo fw_icon( 'id' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><?php esc_html_e( 'Company Identifiers', 'feran-waju' ); ?></h3>
				<dl class="gov-ids">
					<?php foreach ( fw_company_identifiers() as list( $label, $value, $pending ) ) : ?>
						<div class="gov-ids__row">
							<dt><?php echo esc_html( $label ); ?></dt>
							<dd<?php echo $pending ? ' class="is-pending"' : ''; ?>><?php echo esc_html( $value ); ?></dd>
						</div>
					<?php endforeach; ?>
				</dl>
			</div>

			<div class="gov-panel reveal" style="--i:1">
				<h3 class="gov-panel__title"><?php echo fw_icon( 'document' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><?php esc_html_e( 'NAICS Classifications', 'feran-waju' ); ?></h3>
				<ul class="naics-list" role="list">
					<?php foreach ( $naics as $code ) : ?>
						<li><span class="naics-list__code"><?php echo esc_html( $code['code'] ); ?></span><span><?php echo esc_html( $code['title'] ); ?></span></li>
					<?php endforeach; ?>
				</ul>
			</div>

			<div class="gov-panel reveal" style="--i:2">
				<h3 class="gov-panel__title"><?php echo fw_icon( 'badge' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><?php esc_html_e( 'Certifications', 'feran-waju' ); ?></h3>
				<?php if ( $badges ) : ?>
					<ul class="gov-certs" role="list">
						<?php foreach ( $badges as $badge_id ) : ?>
							<?php $label = get_the_title( $badge_id ); ?>
							<li>
								<?php echo wp_get_attachment_image( $badge_id, 'medium', false, array( 'alt' => $label, 'loading' => 'lazy' ) ); ?>
								<?php if ( $label ) : ?>
									<span><?php echo esc_html( $label ); ?></span>
								<?php endif; ?>
							</li>
						<?php endforeach; ?>
					</ul>
				<?php else : ?>
					<p class="gov-panel__note"><?php esc_html_e( 'Certifications will be listed here once they have been verified and approved.', 'feran-waju' ); ?></p>
				<?php endif; ?>
			</div>

			<div class="gov-panel gov-panel--cap reveal" style="--i:3">
				<h3 class="gov-panel__title"><?php echo fw_icon( 'download' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><?php esc_html_e( 'Capability Statement', 'feran-waju' ); ?></h3>
				<?php if ( fw_capability_url() ) : ?>
					<p class="gov-panel__note"><?php esc_html_e( 'Our capability statement summarizes our core competencies, NAICS codes and company data in one page.', 'feran-waju' ); ?></p>
					<?php fw_capability_button( 'gold', 'btn--sm' ); ?>
				<?php else : ?>
					<p class="gov-panel__note"><?php esc_html_e( 'Our updated capability statement will be available to download here once it is approved. Contracting officers can request a copy in the meantime.', 'feran-waju' ); ?></p>
					<a class="text-link" href="<?php echo esc_url( $gov_inquiry ); ?>"><?php esc_html_e( 'Request a copy', 'feran-waju' ); ?></a>
				<?php endif; ?>
			</div>
		</div>
	</div>
</section>

<section class="section section--light gov-commit">
	<div class="container">
		<div class="section-head section-head--center reveal">
			<?php fw_eyebrow( __( 'How We Work', 'feran-waju' ) ); ?>
			<h2 class="section-title"><?php esc_html_e( 'Our Commitments', 'feran-waju' ); ?></h2>
		</div>
		<ul class="commit-list" role="list">
			<?php foreach ( $commitments as $i => $item ) : ?>
				<li class="commit-list__item reveal" style="--i:<?php echo (int) $i; ?>">
					<?php echo fw_icon( $item[0], 'commit-list__icon' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					<span><?php echo esc_html( $item[1] ); ?></span>
				</li>
			<?php endforeach; ?>
		</ul>
	</div>
</section>

<section class="section section--sand gov-ready">
	<div class="container gov-ready__grid">
		<div class="gov-ready__col reveal">
			<?php echo fw_icon( 'civic', 'gov-ready__icon' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			<h2 class="section-title section-title--sm"><?php esc_html_e( 'Government Contracting Readiness', 'feran-waju' ); ?></h2>
			<p><?php esc_html_e( 'FERAN & WAJU LLC is a registered Texas business currently completing its federal contracting registration and developing its public-sector service capabilities.', 'feran-waju' ); ?></p>
			<?php fw_button( __( 'Start a Government Inquiry', 'feran-waju' ), $gov_inquiry, 'dark' ); ?>
		</div>
		<div class="gov-ready__col reveal" style="--i:1">
			<?php echo fw_icon( 'handshake', 'gov-ready__icon' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			<h2 class="section-title section-title--sm"><?php esc_html_e( 'Partner With Us', 'feran-waju' ); ?></h2>
			<p><?php esc_html_e( 'We welcome inquiries from qualified general contractors, licensed tradespeople, commercial cleaning companies, facility maintenance professionals and government contracting partners.', 'feran-waju' ); ?></p>
			<?php fw_button( __( 'Join Our Contractor Network', 'feran-waju' ), fw_page_url( 'contractor-application' ), 'outline' ); ?>
		</div>
	</div>
</section>

<section class="section section--forest gov-contact">
	<div class="container gov-contact__inner reveal">
		<?php fw_eyebrow( __( 'Contact Us', 'feran-waju' ) ); ?>
		<h2 class="section-title">FERAN &amp; WAJU LLC</h2>
		<div class="gov-contact__grid">
			<div>
				<span class="gov-contact__label"><?php esc_html_e( 'Business mailing address', 'feran-waju' ); ?></span>
				<address><?php echo esc_html( fw_opt( 'address_line1' ) ); ?><br><?php echo esc_html( fw_opt( 'address_line2' ) ); ?></address>
			</div>
			<div>
				<span class="gov-contact__label"><?php esc_html_e( 'Email', 'feran-waju' ); ?></span>
				<a href="mailto:<?php echo esc_attr( antispambot( fw_opt( 'email' ) ) ); ?>"><?php echo esc_html( antispambot( fw_opt( 'email' ) ) ); ?></a>
			</div>
			<?php if ( fw_opt( 'phone' ) ) : ?>
				<div>
					<span class="gov-contact__label"><?php esc_html_e( 'Phone', 'feran-waju' ); ?></span>
					<a href="tel:<?php echo esc_attr( preg_replace( '/[^0-9+]/', '', fw_opt( 'phone' ) ) ); ?>"><?php echo esc_html( fw_opt( 'phone' ) ); ?></a>
				</div>
			<?php endif; ?>
			<div>
				<span class="gov-contact__label"><?php esc_html_e( 'Website', 'feran-waju' ); ?></span>
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php echo esc_html( preg_replace( '/^www\./', '', (string) wp_parse_url( home_url(), PHP_URL_HOST ) ) ); ?></a>
			</div>
		</div>
		<p class="gov-contact__tagline"><?php esc_html_e( 'Building with purpose. Delivering with integrity.', 'feran-waju' ); ?></p>
	</div>
</section>

<?php
get_footer();
