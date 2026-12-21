<?php
/**
 * Template Name: Partner With Us
 *
 * @package feran-waju
 */

get_header();

fw_page_hero(
	array(
		'eyebrow' => __( 'Partner With Us', 'feran-waju' ),
		'title'   => __( 'Let’s build something <em>lasting</em> together.', 'feran-waju' ),
		'lead'    => __( 'We welcome connections with builders, contractors, real estate professionals and landowners who share our commitment to quality and integrity.', 'feran-waju' ),
	)
);

$partners = array(
	array( 'builder', __( 'Builders', 'feran-waju' ), __( 'Residential builders who share our standard for thoughtful design and quality construction.', 'feran-waju' ) ),
	array( 'repairs', __( 'Contractors', 'feran-waju' ), __( 'Trade professionals who take pride in craftsmanship, reliability and clear communication.', 'feran-waju' ) ),
	array( 'key', __( 'Real Estate Professionals', 'feran-waju' ), __( 'Agents, brokers and advisors who can connect us with opportunities across Dallas–Fort Worth and surrounding areas.', 'feran-waju' ) ),
	array( 'land', __( 'Landowners', 'feran-waju' ), __( 'Owners of vacant lots and redevelopment sites exploring what their land could become.', 'feran-waju' ) ),
);
?>

<section class="section section--ivory">
	<div class="container">
		<div class="section-head section-head--center reveal">
			<?php fw_eyebrow( __( 'Who We Work With', 'feran-waju' ) ); ?>
			<h2 class="section-title"><?php esc_html_e( 'Relationships built on trust.', 'feran-waju' ); ?></h2>
		</div>
		<div class="focus__grid">
			<?php foreach ( $partners as $i => $partner ) : ?>
				<article class="focus-card reveal" style="--i:<?php echo (int) $i; ?>">
					<?php echo fw_icon( $partner[0], 'focus-card__icon' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					<h3 class="focus-card__title"><?php echo esc_html( $partner[1] ); ?></h3>
					<p class="focus-card__text"><?php echo esc_html( $partner[2] ); ?></p>
				</article>
			<?php endforeach; ?>
		</div>
	</div>
</section>

<section class="section section--light form-section">
	<div class="container form-layout">
		<aside class="form-layout__aside reveal">
			<?php fw_eyebrow( __( 'Introduce Yourself', 'feran-waju' ) ); ?>
			<h2 class="section-title section-title--sm"><?php esc_html_e( 'Tell us about your business and how we might work together.', 'feran-waju' ); ?></h2>
			<p><?php esc_html_e( 'Our ambition is not simply to build properties, but to build trust and meaningful relationships. We look forward to learning about your work.', 'feran-waju' ); ?></p>
			<?php
			while ( have_posts() ) :
				the_post();
				echo '<div class="prose prose--sm">';
				the_content();
				echo '</div>';
			endwhile;
			?>
			<div class="aside-links">
				<a class="aside-link" href="<?php echo esc_url( fw_page_url( 'contractor-application' ) ); ?>">
					<?php echo fw_icon( 'repairs' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					<span><strong><?php esc_html_e( 'Contractor or trade professional?', 'feran-waju' ); ?></strong> <?php esc_html_e( 'Use our contractor application.', 'feran-waju' ); ?></span>
				</a>
			</div>
			<div class="aside-contact">
				<?php echo fw_icon( 'mail' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				<div>
					<span class="aside-contact__label"><?php esc_html_e( 'Prefer email?', 'feran-waju' ); ?></span>
					<a href="mailto:<?php echo esc_attr( antispambot( fw_opt( 'email' ) ) ); ?>"><?php echo esc_html( antispambot( fw_opt( 'email' ) ) ); ?></a>
				</div>
			</div>
		</aside>
		<div class="form-layout__main reveal" style="--i:1">
			<h2 class="form-title"><?php esc_html_e( 'Partnership Inquiry', 'feran-waju' ); ?></h2>
			<?php fw_render_form( 'partner' ); ?>
		</div>
	</div>
</section>

<?php
get_footer();
