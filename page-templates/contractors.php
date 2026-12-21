<?php
/**
 * Template Name: Contractor Application
 *
 * @package feran-waju
 */

get_header();

fw_page_hero(
	array(
		'eyebrow' => __( 'Contractor Network', 'feran-waju' ),
		'title'   => __( 'Join our network of <em>trusted trades.</em>', 'feran-waju' ),
		'lead'    => __( 'We are building a network of reliable contractors and trade professionals across Dallas–Fort Worth and surrounding areas for residential, redevelopment and property service projects.', 'feran-waju' ),
	)
);

$steps = array(
	array( 'document', __( 'Apply', 'feran-waju' ), __( 'Tell us about your company, trade, service area and the kind of work you do best.', 'feran-waju' ) ),
	array( 'search', __( 'Review', 'feran-waju' ), __( 'Our team reviews each application, including licensing, insurance and references.', 'feran-waju' ) ),
	array( 'handshake', __( 'Connect', 'feran-waju' ), __( 'When a project matches your trade and area, we reach out to discuss scope and bidding.', 'feran-waju' ) ),
);
?>

<section class="section section--ivory">
	<div class="container">
		<div class="section-head section-head--center reveal">
			<?php fw_eyebrow( __( 'How It Works', 'feran-waju' ) ); ?>
			<h2 class="section-title"><?php esc_html_e( 'Quality work. Clear communication.', 'feran-waju' ); ?></h2>
		</div>
		<div class="focus__grid focus__grid--3">
			<?php foreach ( $steps as $i => $step ) : ?>
				<article class="focus-card reveal" style="--i:<?php echo (int) $i; ?>">
					<?php echo fw_icon( $step[0], 'focus-card__icon' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					<h3 class="focus-card__title"><?php echo esc_html( $step[1] ); ?></h3>
					<p class="focus-card__text"><?php echo esc_html( $step[2] ); ?></p>
				</article>
			<?php endforeach; ?>
		</div>
	</div>
</section>

<section class="section section--light form-section">
	<div class="container form-layout">
		<aside class="form-layout__aside reveal">
			<?php fw_eyebrow( __( 'Apply', 'feran-waju' ) ); ?>
			<h2 class="section-title section-title--sm"><?php esc_html_e( 'Tell us about your company and your trade.', 'feran-waju' ); ?></h2>
			<p><?php esc_html_e( 'We value craftsmanship, reliability and integrity. Applications are kept on file and reviewed as new projects come up.', 'feran-waju' ); ?></p>
			<h3 class="aside-heading"><?php esc_html_e( 'What we look for', 'feran-waju' ); ?></h3>
			<ul class="check-list check-list--sm" role="list">
				<?php
				$requirements = array(
					array( 'badge', __( 'Licensed where your trade requires it', 'feran-waju' ) ),
					array( 'shield', __( 'General liability insurance and workers’ compensation', 'feran-waju' ) ),
					array( 'document', __( 'W-9 and certificate of insurance on request', 'feran-waju' ) ),
					array( 'conversation', __( 'Verifiable references from recent projects', 'feran-waju' ) ),
					array( 'hardhat', __( 'A commitment to safety and clean job sites', 'feran-waju' ) ),
				);
				foreach ( $requirements as list( $icon, $label ) ) :
					?>
					<li><?php echo fw_icon( $icon ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><span><?php echo esc_html( $label ); ?></span></li>
				<?php endforeach; ?>
			</ul>
			<?php
			while ( have_posts() ) :
				the_post();
				echo '<div class="prose prose--sm">';
				the_content();
				echo '</div>';
			endwhile;
			?>
			<div class="aside-links">
				<a class="aside-link" href="<?php echo esc_url( fw_page_url( 'partner-with-us' ) ); ?>">
					<?php echo fw_icon( 'builder' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					<span><strong><?php esc_html_e( 'Builder, agent or landowner?', 'feran-waju' ); ?></strong> <?php esc_html_e( 'Use our partnership form.', 'feran-waju' ); ?></span>
				</a>
			</div>
		</aside>
		<div class="form-layout__main reveal" style="--i:1">
			<h2 class="form-title"><?php esc_html_e( 'Contractor Application', 'feran-waju' ); ?></h2>
			<?php fw_render_form( 'contractor' ); ?>
		</div>
	</div>
</section>

<?php
get_footer();
