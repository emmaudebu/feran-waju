<?php
/**
 * Partner With Us band.
 *
 * @package feran-waju
 */

$partners = array(
	'builder'   => __( 'Builders', 'feran-waju' ),
	'repairs'   => __( 'Contractors', 'feran-waju' ),
	'key'       => __( 'Real Estate Professionals', 'feran-waju' ),
	'land'      => __( 'Landowners', 'feran-waju' ),
);
?>
<section class="section section--sand partner-band">
	<div class="container partner-band__grid">
		<div class="reveal">
			<?php fw_eyebrow( __( 'Partner With Us', 'feran-waju' ) ); ?>
			<h2 class="section-title"><?php esc_html_e( 'Built on relationships that share our standards.', 'feran-waju' ); ?></h2>
		</div>
		<div class="reveal" style="--i:1">
			<p class="partner-band__text"><?php esc_html_e( 'We welcome connections with builders, contractors, real estate professionals and landowners who share our commitment to quality and integrity.', 'feran-waju' ); ?></p>
			<ul class="chip-list" role="list">
				<?php foreach ( $partners as $icon => $label ) : ?>
					<li class="chip"><?php echo fw_icon( $icon, 'chip__icon' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><?php echo esc_html( $label ); ?></li>
				<?php endforeach; ?>
			</ul>
			<?php fw_button( __( 'Start a Conversation', 'feran-waju' ), fw_page_url( 'partner-with-us' ), 'dark' ); ?>
		</div>
	</div>
</section>
