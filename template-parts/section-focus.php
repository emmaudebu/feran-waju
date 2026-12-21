<?php
/**
 * Areas of focus cards.
 *
 * @package feran-waju
 */

$focus = array(
	array(
		'icon'  => 'residential',
		'title' => __( 'Residential Development', 'feran-waju' ),
		'text'  => __( 'Thoughtfully planned luxury homes, duplexes, townhomes and single-family homes.', 'feran-waju' ),
	),
	array(
		'icon'  => 'redevelopment',
		'title' => __( 'Property Redevelopment', 'feran-waju' ),
		'text'  => __( 'Identifying homes with potential for renovation and improved functionality.', 'feran-waju' ),
	),
	array(
		'icon'  => 'land',
		'title' => __( 'Land Acquisition', 'feran-waju' ),
		'text'  => __( 'Evaluating vacant lots and redevelopment sites across Dallas–Fort Worth and surrounding areas.', 'feran-waju' ),
	),
	array(
		'icon'  => 'investments',
		'title' => __( 'Real Estate Investments', 'feran-waju' ),
		'text'  => __( 'Pursuing long-term investment and rental property opportunities for responsible value creation.', 'feran-waju' ),
	),
);
?>
<section class="section section--ivory focus" id="focus">
	<div class="container">
		<div class="section-head section-head--split reveal">
			<div>
				<?php fw_eyebrow( __( 'What We Do', 'feran-waju' ) ); ?>
				<h2 class="section-title"><?php esc_html_e( 'Our Areas of Focus', 'feran-waju' ); ?></h2>
			</div>
			<p class="section-head__text"><?php esc_html_e( 'Through thoughtful planning, innovative design, responsible investment and a commitment to quality, we create properties that combine modern elegance, functionality, comfort and enduring value.', 'feran-waju' ); ?></p>
		</div>

		<div class="focus__grid">
			<?php foreach ( $focus as $i => $item ) : ?>
				<article class="focus-card reveal" style="--i:<?php echo (int) $i; ?>">
					<span class="focus-card__num"><?php echo esc_html( sprintf( '%02d', $i + 1 ) ); ?></span>
					<?php echo fw_icon( $item['icon'], 'focus-card__icon' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					<h3 class="focus-card__title"><?php echo esc_html( $item['title'] ); ?></h3>
					<p class="focus-card__text"><?php echo esc_html( $item['text'] ); ?></p>
				</article>
			<?php endforeach; ?>
		</div>
	</div>
</section>
