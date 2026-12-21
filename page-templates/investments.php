<?php
/**
 * Template Name: Investments
 *
 * @package feran-waju
 */

get_header();

fw_page_hero(
	array(
		'eyebrow' => __( 'Investments', 'feran-waju' ),
		'title'   => __( 'Responsible Growth. <em>Enduring Value.</em>', 'feran-waju' ),
		'lead'    => __( 'Pursuing real estate opportunities for responsible, long-term value creation across Dallas–Fort Worth and surrounding areas.', 'feran-waju' ),
	)
);

$pillars = array(
	array( 'investments', __( 'Long-Term Real Estate Investments', 'feran-waju' ), __( 'Strategic holdings selected for sustainable, long-term value rather than short-term speculation.', 'feran-waju' ) ),
	array( 'key', __( 'Rental Property Opportunities', 'feran-waju' ), __( 'Quality residential properties that provide comfortable, well-maintained places to live.', 'feran-waju' ) ),
	array( 'land', __( 'Land Acquisition', 'feran-waju' ), __( 'Evaluating vacant lots and redevelopment sites with the potential to become exceptional properties.', 'feran-waju' ) ),
	array( 'redevelopment', __( 'Acquisition & Redevelopment', 'feran-waju' ), __( 'Identifying homes with potential for renovation, improved functionality and renewed value.', 'feran-waju' ) ),
);

$approach = array(
	array( 'search', __( 'Identify', 'feran-waju' ), __( 'We seek out properties and sites across Dallas–Fort Worth with untapped potential.', 'feran-waju' ) ),
	array( 'document', __( 'Evaluate', 'feran-waju' ), __( 'Every opportunity is assessed through thoughtful planning and responsible investment discipline.', 'feran-waju' ) ),
	array( 'redevelopment', __( 'Transform', 'feran-waju' ), __( 'Through innovative design and quality execution, we create homes that combine elegance and function.', 'feran-waju' ) ),
	array( 'builder', __( 'Sustain', 'feran-waju' ), __( 'We build with purpose — creating value that endures for communities and future generations.', 'feran-waju' ) ),
);
?>

<section class="section section--light">
	<div class="container">
		<div class="section-head section-head--split reveal">
			<div>
				<?php fw_eyebrow( __( 'Investment Focus', 'feran-waju' ) ); ?>
				<h2 class="section-title"><?php esc_html_e( 'Where we create long-term value.', 'feran-waju' ); ?></h2>
			</div>
			<p class="section-head__text"><?php esc_html_e( 'Our investment philosophy is rooted in the belief that real estate is more than a transaction — it is a way to create opportunities, enhance communities and build a meaningful legacy.', 'feran-waju' ); ?></p>
		</div>
		<div class="pillar-grid">
			<?php foreach ( $pillars as $i => $pillar ) : ?>
				<article class="pillar reveal" style="--i:<?php echo (int) ( $i % 2 ); ?>">
					<?php echo fw_icon( $pillar[0], 'pillar__icon' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					<div>
						<h3 class="pillar__title"><?php echo esc_html( $pillar[1] ); ?></h3>
						<p><?php echo esc_html( $pillar[2] ); ?></p>
					</div>
				</article>
			<?php endforeach; ?>
		</div>
	</div>
</section>

<section class="section section--dark approach">
	<div class="container">
		<div class="section-head section-head--center reveal">
			<?php fw_eyebrow( __( 'Our Approach', 'feran-waju' ) ); ?>
			<h2 class="section-title"><?php esc_html_e( 'Thoughtful planning. Responsible investment.', 'feran-waju' ); ?></h2>
		</div>
		<ol class="steps" role="list">
			<?php foreach ( $approach as $i => $step ) : ?>
				<li class="step reveal" style="--i:<?php echo (int) $i; ?>">
					<span class="step__num"><?php echo esc_html( sprintf( '%02d', $i + 1 ) ); ?></span>
					<?php echo fw_icon( $step[0], 'step__icon' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					<h3 class="step__title"><?php echo esc_html( $step[1] ); ?></h3>
					<p><?php echo esc_html( $step[2] ); ?></p>
				</li>
			<?php endforeach; ?>
		</ol>
	</div>
</section>

<?php
while ( have_posts() ) :
	the_post();
	if ( get_the_content() ) :
		?>
		<section class="section section--light">
			<div class="container prose"><?php the_content(); ?></div>
		</section>
		<?php
	endif;
endwhile;

get_template_part( 'template-parts/section-partner' );
?>

<section class="disclaimer">
	<div class="container">
		<p><?php esc_html_e( 'The information on this website is provided for general informational purposes only and does not constitute an offer to sell, or a solicitation of an offer to buy, any security or investment interest.', 'feran-waju' ); ?></p>
	</div>
</section>

<?php
get_footer();
