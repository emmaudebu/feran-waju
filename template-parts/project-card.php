<?php
/**
 * Development card (inside the loop).
 *
 * @package feran-waju
 */

$location = get_post_meta( get_the_ID(), 'fw_location', true );
$status   = get_post_meta( get_the_ID(), 'fw_status', true );
$type     = get_post_meta( get_the_ID(), 'fw_type', true );
?>
<article class="project-card reveal" data-stage="<?php echo esc_attr( fw_development_stage( get_the_ID() ) ); ?>">
	<a class="project-card__link" href="<?php the_permalink(); ?>">
		<div class="project-card__media">
			<?php if ( has_post_thumbnail() ) : ?>
				<?php the_post_thumbnail( 'fw-card', array( 'loading' => 'lazy' ) ); ?>
			<?php else : ?>
				<div class="project-card__placeholder"><?php echo fw_icon( 'residential' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></div>
			<?php endif; ?>
			<?php if ( $status ) : ?>
				<span class="project-card__status"><?php echo esc_html( $status ); ?></span>
			<?php endif; ?>
			<?php if ( has_post_thumbnail() && get_post_meta( get_the_ID(), 'fw_illustrative', true ) ) : ?>
				<?php fw_illustrative_tag( __( 'Concept image', 'feran-waju' ) ); ?>
			<?php endif; ?>
		</div>
		<div class="project-card__body">
			<?php if ( $type ) : ?>
				<p class="project-card__type"><?php echo esc_html( $type ); ?></p>
			<?php endif; ?>
			<h3 class="project-card__title"><?php the_title(); ?></h3>
			<?php if ( $location ) : ?>
				<p class="project-card__location"><?php echo fw_icon( 'pin' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><?php echo esc_html( $location ); ?></p>
			<?php endif; ?>
		</div>
	</a>
</article>
