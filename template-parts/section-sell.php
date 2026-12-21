<?php
/**
 * "Have a property to sell?" call to action.
 *
 * @package feran-waju
 */

$types = array(
	'land'        => __( 'Vacant land & lots', 'feran-waju' ),
	'teardown'    => __( 'Tear-downs', 'feran-waju' ),
	'repairs'     => __( 'Renovation opportunities', 'feran-waju' ),
	'residential' => __( 'Residential development sites', 'feran-waju' ),
);
?>
<section class="section section--charcoal sell-cta">
	<div class="sell-cta__lines" aria-hidden="true"></div>
	<div class="container sell-cta__grid">
		<div class="sell-cta__content reveal">
			<?php fw_eyebrow( __( 'Sell Your Property', 'feran-waju' ) ); ?>
			<h2 class="section-title"><?php esc_html_e( 'Have a property or vacant lot in Dallas–Fort Worth?', 'feran-waju' ); ?></h2>
			<p class="sell-cta__text"><?php esc_html_e( 'We welcome opportunities to evaluate vacant land, tear-downs, renovation opportunities and residential development sites across Dallas–Fort Worth and surrounding areas. Submit your property details for consideration.', 'feran-waju' ); ?></p>
			<div class="btn-row">
				<?php fw_button( __( 'Submit Your Property', 'feran-waju' ), fw_page_url( 'sell-your-property' ), 'gold' ); ?>
			</div>
			<p class="fine-print"><?php esc_html_e( 'Submission does not guarantee an offer.', 'feran-waju' ); ?></p>
		</div>
		<ul class="sell-cta__list" role="list">
			<?php
			$i = 0;
			foreach ( $types as $icon => $label ) :
				?>
				<li class="sell-cta__item reveal" style="--i:<?php echo (int) $i++; ?>">
					<?php echo fw_icon( $icon, 'sell-cta__icon' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					<span><?php echo esc_html( $label ); ?></span>
				</li>
			<?php endforeach; ?>
		</ul>
	</div>
</section>
