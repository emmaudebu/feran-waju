<?php
/**
 * Template Name: Developments
 *
 * Lists entries from Developments in wp-admin. Shows the "taking shape" message until the first one is published.
 *
 * @package feran-waju
 */

get_header();

fw_page_hero(
	array(
		'eyebrow' => __( 'Portfolio', 'feran-waju' ),
		'title'   => __( 'Developments', 'feran-waju' ),
		'lead'    => __( 'Thoughtfully planned duplexes, townhomes, luxury and single-family homes across Dallas–Fort Worth and surrounding areas.', 'feran-waju' ),
	)
);

$projects = new WP_Query(
	array(
		'post_type'      => 'fw_development',
		'posts_per_page' => -1,
		'orderby'        => array( 'menu_order' => 'ASC', 'date' => 'DESC' ),
	)
);
?>

<section class="section section--light">
	<div class="container">
		<?php if ( $projects->have_posts() ) : ?>
			<?php
			$stages = array();
			foreach ( $projects->posts as $project ) {
				$stages[ fw_development_stage( $project->ID ) ] = true;
			}
			?>
			<div class="portfolio-bar reveal">
				<?php if ( count( $stages ) > 1 ) : ?>
					<div class="portfolio-filter" role="group" aria-label="<?php esc_attr_e( 'Filter projects by stage', 'feran-waju' ); ?>">
						<button type="button" class="portfolio-filter__btn" data-filter="all" aria-pressed="true"><?php esc_html_e( 'All Projects', 'feran-waju' ); ?></button>
						<?php foreach ( fw_development_stages() as $stage => $label ) : ?>
							<?php if ( isset( $stages[ $stage ] ) ) : ?>
								<button type="button" class="portfolio-filter__btn" data-filter="<?php echo esc_attr( $stage ); ?>" aria-pressed="false"><?php echo esc_html( $label ); ?></button>
							<?php endif; ?>
						<?php endforeach; ?>
					</div>
				<?php endif; ?>
				<p class="portfolio-note"><?php esc_html_e( 'Projects in concept, planning or pre-development are proposed and not yet built. Images marked “Concept image” are illustrations, not photographs of completed FERAN & WAJU projects.', 'feran-waju' ); ?></p>
			</div>
			<div class="project-grid" data-portfolio>
				<?php
				while ( $projects->have_posts() ) :
					$projects->the_post();
					get_template_part( 'template-parts/project-card' );
				endwhile;
				wp_reset_postdata();
				?>
			</div>
		<?php else : ?>
			<div class="empty-state reveal">
				<div class="empty-state__art">
					<?php get_template_part( 'template-parts/hero-art' ); ?>
				</div>
				<div class="empty-state__content">
					<?php fw_eyebrow( __( 'Coming Soon', 'feran-waju' ) ); ?>
					<h2 class="section-title"><?php esc_html_e( 'Our portfolio is taking shape.', 'feran-waju' ); ?></h2>
					<p><?php esc_html_e( 'Future acquisitions and development projects will be added here as they progress, from concept and planning through construction and completion.', 'feran-waju' ); ?></p>
					<ul class="stage-list" role="list">
						<?php foreach ( fw_development_stages() as $label ) : ?>
							<li><?php echo esc_html( $label ); ?></li>
						<?php endforeach; ?>
					</ul>
					<div class="btn-row">
						<?php fw_button( __( 'Sell Your Property', 'feran-waju' ), fw_page_url( 'sell-your-property' ), 'gold' ); ?>
						<?php fw_button( __( 'Partner With Us', 'feran-waju' ), fw_page_url( 'partner-with-us' ), 'link' ); ?>
					</div>
				</div>
			</div>
		<?php endif; ?>
	</div>
</section>

<section class="section section--ivory build-types">
	<div class="container">
		<div class="section-head section-head--center reveal">
			<?php fw_eyebrow( __( 'What We Build', 'feran-waju' ) ); ?>
			<h2 class="section-title"><?php esc_html_e( 'Modern elegance, functionality and enduring value.', 'feran-waju' ); ?></h2>
		</div>
		<ul class="type-grid" role="list">
			<?php
			$build = array(
				array( 'home', __( 'Luxury Homes', 'feran-waju' ) ),
				array( 'home', __( 'Single-Family Homes', 'feran-waju' ) ),
				array( 'residential', __( 'Townhomes', 'feran-waju' ) ),
				array( 'residential', __( 'Duplexes', 'feran-waju' ) ),
			);
			foreach ( $build as $i => list( $icon, $label ) ) :
				?>
				<li class="type-grid__item reveal" style="--i:<?php echo (int) $i; ?>">
					<?php echo fw_icon( $icon, 'type-grid__icon' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					<span><?php echo esc_html( $label ); ?></span>
				</li>
			<?php endforeach; ?>
		</ul>
	</div>
</section>

<?php
get_template_part( 'template-parts/section-sell' );

get_footer();
