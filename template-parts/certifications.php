<?php
/**
 * Certification badges row. Renders nothing until approved badges are added in the Customizer.
 *
 * @package feran-waju
 */

$badges = fw_certifications();
if ( ! $badges ) {
	return;
}
?>
<div class="certs">
	<p class="certs__heading"><?php esc_html_e( 'Certifications', 'feran-waju' ); ?></p>
	<ul class="certs__list" role="list">
		<?php foreach ( $badges as $badge_id ) : ?>
			<?php $label = get_the_title( $badge_id ); ?>
			<li class="certs__item"<?php echo $label ? ' title="' . esc_attr( $label ) . '"' : ''; ?>>
				<?php echo wp_get_attachment_image( $badge_id, 'medium', false, array( 'class' => 'certs__img', 'alt' => $label, 'loading' => 'lazy' ) ); ?>
				<?php if ( $label ) : ?>
					<span class="certs__label"><?php echo esc_html( $label ); ?></span>
				<?php endif; ?>
			</li>
		<?php endforeach; ?>
	</ul>
</div>
