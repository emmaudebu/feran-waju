<?php
/**
 * Certification badges. Renders nothing until approved badges are added in the Customizer.
 *
 * @package feran-waju
 */

$badges = fw_certifications();
if ( ! $badges ) {
	return;
}
?>
<section class="section section--light certs">
	<div class="container">
		<div class="section-head section-head--center reveal">
			<?php fw_eyebrow( __( 'Certifications', 'feran-waju' ) ); ?>
			<h2 class="section-title"><?php esc_html_e( 'Verified credentials.', 'feran-waju' ); ?></h2>
		</div>
		<ul class="certs__list" role="list">
			<?php foreach ( $badges as $i => $badge_id ) : ?>
				<?php $label = get_the_title( $badge_id ); ?>
				<li class="certs__item reveal" style="--i:<?php echo (int) $i; ?>">
					<?php echo wp_get_attachment_image( $badge_id, 'medium', false, array( 'class' => 'certs__img', 'alt' => $label, 'loading' => 'lazy' ) ); ?>
					<?php if ( $label ) : ?>
						<span class="certs__label"><?php echo esc_html( $label ); ?></span>
					<?php endif; ?>
				</li>
			<?php endforeach; ?>
		</ul>
	</div>
</section>
