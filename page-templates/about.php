<?php
/**
 * Template Name: About
 *
 * @package feran-waju
 */

get_header();

fw_page_hero(
	array(
		'eyebrow' => __( 'About Us', 'feran-waju' ),
		'title'   => __( 'More Than Real Estate. <em>A Lasting Legacy.</em>', 'feran-waju' ),
		'lead'    => __( 'A privately owned real estate investment and development company based in Dallas, Texas.', 'feran-waju' ),
	)
);
?>

<section class="section section--light story">
	<div class="container story__grid">
		<div class="story__aside reveal">
			<?php fw_eyebrow( __( 'Our Story', 'feran-waju' ) ); ?>
			<h2 class="section-title"><?php esc_html_e( 'Transforming opportunity into lasting value.', 'feran-waju' ); ?></h2>
			<div class="story__stat">
				<span class="story__stat-label"><?php esc_html_e( 'Headquartered in', 'feran-waju' ); ?></span>
				<span class="story__stat-value"><?php esc_html_e( 'Dallas, Texas', 'feran-waju' ); ?></span>
			</div>
			<div class="story__stat">
				<span class="story__stat-label"><?php esc_html_e( 'Focused on', 'feran-waju' ); ?></span>
				<span class="story__stat-value"><?php esc_html_e( 'Dallas–Fort Worth & surrounding areas', 'feran-waju' ); ?></span>
			</div>
			<?php fw_capability_button( 'outline', 'story__download' ); ?>
			<?php get_template_part( 'template-parts/certifications' ); ?>
		</div>
		<div class="story__body prose reveal" style="--i:1">
			<p class="lead"><?php esc_html_e( 'FERAN & WAJU LLC is a privately owned real estate investment and development company based in Dallas, Texas, with a vision to transform real estate opportunities into exceptional properties and lasting value.', 'feran-waju' ); ?></p>
			<p><?php esc_html_e( 'Founded with a passion for real estate, entrepreneurship and generational wealth, FERAN & WAJU is built on the belief that real estate is more than acquiring, developing and selling properties. It is about creating opportunities, enhancing communities and building a meaningful legacy for future generations.', 'feran-waju' ); ?></p>
			<p><?php esc_html_e( 'Our focus includes residential development, land acquisition, property redevelopment and strategic real estate investments across Dallas–Fort Worth and surrounding areas. Through thoughtful planning, innovative design, responsible investment and a commitment to quality, we aspire to create properties that combine modern elegance, functionality, comfort and enduring value.', 'feran-waju' ); ?></p>
			<?php
			while ( have_posts() ) :
				the_post();
				the_content();
			endwhile;
			?>
		</div>
	</div>
</section>

<?php
get_template_part( 'template-parts/section-mission' );
get_template_part( 'template-parts/section-values' );
?>

<section class="section section--ivory areas">
	<div class="container">
		<div class="section-head section-head--split reveal">
			<div>
				<?php fw_eyebrow( __( 'Where We Invest Our Effort', 'feran-waju' ) ); ?>
				<h2 class="section-title"><?php esc_html_e( 'Our Areas of Focus', 'feran-waju' ); ?></h2>
			</div>
			<p class="section-head__text"><?php esc_html_e( 'Every opportunity is evaluated with the same discipline: thoughtful planning, responsible investment and a commitment to quality.', 'feran-waju' ); ?></p>
		</div>
		<ol class="area-list" role="list">
			<li class="area-list__item reveal">
				<span class="area-list__num">01</span>
				<h3 class="area-list__title"><?php esc_html_e( 'Residential Development', 'feran-waju' ); ?></h3>
				<p><?php esc_html_e( 'Luxury homes, duplexes and townhomes designed for modern living.', 'feran-waju' ); ?></p>
			</li>
			<li class="area-list__item reveal">
				<span class="area-list__num">02</span>
				<h3 class="area-list__title"><?php esc_html_e( 'Property Acquisitions & Redevelopment', 'feran-waju' ); ?></h3>
				<p><?php esc_html_e( 'Identifying homes with potential for renovation and improved functionality.', 'feran-waju' ); ?></p>
			</li>
			<li class="area-list__item reveal">
				<span class="area-list__num">03</span>
				<h3 class="area-list__title"><?php esc_html_e( 'Land Acquisition', 'feran-waju' ); ?></h3>
				<p><?php esc_html_e( 'Evaluating vacant lots and redevelopment sites across Dallas–Fort Worth and surrounding areas.', 'feran-waju' ); ?></p>
			</li>
			<li class="area-list__item reveal">
				<span class="area-list__num">04</span>
				<h3 class="area-list__title"><?php esc_html_e( 'Long-Term Investments & Rentals', 'feran-waju' ); ?></h3>
				<p><?php esc_html_e( 'Long-term real estate investments and rental property opportunities.', 'feran-waju' ); ?></p>
			</li>
		</ol>
	</div>
</section>

<?php
get_template_part( 'template-parts/section-quote' );
get_template_part( 'template-parts/section-partner' );

get_footer();
