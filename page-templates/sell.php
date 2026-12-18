<?php
/**
 * Template Name: Sell Your Property
 *
 * @package feran-waju
 */

get_header();

fw_page_hero(
	array(
		'eyebrow' => __( 'Sell Your Property', 'feran-waju' ),
		'title'   => __( 'Have a property or vacant lot in <em>Dallas–Fort Worth?</em>', 'feran-waju' ),
		'lead'    => __( 'We welcome opportunities to evaluate homes needing repairs, tear-downs, vacant land and other residential properties.', 'feran-waju' ),
	)
);

$types = array(
	'repairs'  => __( 'Homes needing repairs', 'feran-waju' ),
	'teardown' => __( 'Tear-downs', 'feran-waju' ),
	'land'     => __( 'Vacant land & lots', 'feran-waju' ),
	'home'     => __( 'Other residential properties', 'feran-waju' ),
);

$steps = array(
	array( __( 'Submit your details', 'feran-waju' ), __( 'Share the property address, condition and anything else we should know.', 'feran-waju' ) ),
	array( __( 'We review', 'feran-waju' ), __( 'Our team evaluates each submission against our current acquisition focus.', 'feran-waju' ) ),
	array( __( 'We follow up', 'feran-waju' ), __( 'If the property aligns with our goals, we will reach out to discuss next steps.', 'feran-waju' ) ),
);
?>

<section class="section section--light form-section">
	<div class="container form-layout">
		<aside class="form-layout__aside reveal">
			<?php fw_eyebrow( __( 'What We Consider', 'feran-waju' ) ); ?>
			<h2 class="section-title section-title--sm"><?php esc_html_e( 'Submit your property for consideration.', 'feran-waju' ); ?></h2>
			<ul class="check-list" role="list">
				<?php foreach ( $types as $icon => $label ) : ?>
					<li><?php echo fw_icon( $icon ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><span><?php echo esc_html( $label ); ?></span></li>
				<?php endforeach; ?>
			</ul>

			<h3 class="aside-heading"><?php esc_html_e( 'How it works', 'feran-waju' ); ?></h3>
			<ol class="mini-steps" role="list">
				<?php foreach ( $steps as $i => $step ) : ?>
					<li>
						<span class="mini-steps__num"><?php echo esc_html( $i + 1 ); ?></span>
						<div>
							<strong><?php echo esc_html( $step[0] ); ?></strong>
							<p><?php echo esc_html( $step[1] ); ?></p>
						</div>
					</li>
				<?php endforeach; ?>
			</ol>

			<p class="notice"><?php esc_html_e( 'Submission does not guarantee an offer.', 'feran-waju' ); ?></p>

			<?php
			while ( have_posts() ) :
				the_post();
				echo '<div class="prose prose--sm">';
				the_content();
				echo '</div>';
			endwhile;
			?>
		</aside>

		<div class="form-layout__main reveal" style="--i:1">
			<h2 class="form-title"><?php esc_html_e( 'Property Details', 'feran-waju' ); ?></h2>
			<p class="form-intro"><?php esc_html_e( 'Tell us about your property. The more detail you share, the faster we can review it.', 'feran-waju' ); ?></p>
			<?php fw_render_form( 'sell' ); ?>
		</div>
	</div>
</section>

<?php
get_footer();
