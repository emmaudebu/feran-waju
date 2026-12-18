<?php
/**
 * Core values grid.
 *
 * @package feran-waju
 */

$values = array(
	__( 'Integrity', 'feran-waju' )      => __( 'Honesty, transparency and accountability in every relationship and every transaction.', 'feran-waju' ),
	__( 'Excellence', 'feran-waju' )     => __( 'Quality and thoughtful execution, from the first evaluation to the final detail.', 'feran-waju' ),
	__( 'Innovation', 'feran-waju' )     => __( 'Creative, forward-thinking solutions that unlock the potential of every property.', 'feran-waju' ),
	__( 'Value Creation', 'feran-waju' ) => __( 'Meaningful, sustainable value for owners, partners and neighborhoods alike.', 'feran-waju' ),
	__( 'Community', 'feran-waju' )      => __( 'Responsible development that enhances the communities we build in.', 'feran-waju' ),
	__( 'Legacy', 'feran-waju' )         => __( 'Building with purpose for future generations.', 'feran-waju' ),
);
?>
<section class="section section--light values">
	<div class="container">
		<div class="section-head section-head--center reveal">
			<?php fw_eyebrow( __( 'What Guides Us', 'feran-waju' ) ); ?>
			<h2 class="section-title"><?php esc_html_e( 'Our Core Values', 'feran-waju' ); ?></h2>
		</div>
		<div class="values__grid">
			<?php
			$i = 0;
			foreach ( $values as $title => $text ) :
				?>
				<div class="value reveal" style="--i:<?php echo (int) ( $i % 3 ); ?>">
					<span class="value__num"><?php echo esc_html( sprintf( '%02d', ++$i ) ); ?></span>
					<h3 class="value__title"><?php echo esc_html( $title ); ?></h3>
					<p class="value__text"><?php echo esc_html( $text ); ?></p>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
</section>
