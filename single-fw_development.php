<?php
/**
 * Single development.
 *
 * @package feran-waju
 */

get_header();

while ( have_posts() ) :
	the_post();
	$details = array(
		__( 'Location', 'feran-waju' ) => get_post_meta( get_the_ID(), 'fw_location', true ),
		__( 'Type', 'feran-waju' )     => get_post_meta( get_the_ID(), 'fw_type', true ),
		__( 'Status', 'feran-waju' )   => get_post_meta( get_the_ID(), 'fw_status', true ),
	);
	$details = array_filter( $details );

	fw_page_hero(
		array(
			'eyebrow' => __( 'Development', 'feran-waju' ),
			'title'   => get_the_title(),
			'lead'    => has_excerpt() ? get_the_excerpt() : '',
		)
	);
	?>
	<section class="section section--light">
		<div class="container">
			<?php if ( has_post_thumbnail() ) : ?>
				<figure class="single-media">
					<?php the_post_thumbnail( 'fw-wide' ); ?>
					<?php if ( get_post_meta( get_the_ID(), 'fw_illustrative', true ) ) : ?>
						<?php fw_illustrative_tag( __( 'Concept image — not a photo of a completed project', 'feran-waju' ) ); ?>
					<?php endif; ?>
				</figure>
			<?php endif; ?>
			<div class="project-layout">
				<article class="prose"><?php the_content(); ?></article>
				<?php if ( $details ) : ?>
					<aside class="project-details">
						<?php foreach ( $details as $label => $value ) : ?>
							<div class="project-details__row">
								<span class="project-details__label"><?php echo esc_html( $label ); ?></span>
								<span class="project-details__value"><?php echo esc_html( $value ); ?></span>
							</div>
						<?php endforeach; ?>
						<?php if ( fw_gallery_ids( get_the_ID() ) ) : ?>
							<a class="btn btn--dark btn--sm project-details__cta" href="#gallery"><span><?php esc_html_e( 'View Gallery', 'feran-waju' ); ?></span><?php echo fw_arrow(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></a>
						<?php endif; ?>
					</aside>
				<?php endif; ?>
			</div>
		</div>
	</section>

	<?php get_template_part( 'template-parts/project-gallery' ); ?>

	<section class="section section--light project-more">
		<div class="container">
			<p class="back-link"><a class="text-link" href="<?php echo esc_url( fw_page_url( 'developments' ) ); ?>"><?php esc_html_e( 'All developments', 'feran-waju' ); ?></a></p>
		</div>
	</section>
	<?php
endwhile;

get_template_part( 'template-parts/section-sell' );

get_footer();
