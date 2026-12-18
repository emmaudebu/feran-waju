<?php
/**
 * Single blog post.
 *
 * @package feran-waju
 */

get_header();

while ( have_posts() ) :
	the_post();
	fw_page_hero(
		array(
			'eyebrow' => get_the_date(),
			'title'   => get_the_title(),
		)
	);
	?>
	<section class="section section--light">
		<div class="container">
			<?php if ( has_post_thumbnail() ) : ?>
				<figure class="single-media"><?php the_post_thumbnail( 'fw-wide' ); ?></figure>
			<?php endif; ?>
			<article <?php post_class( 'prose prose--page' ); ?>>
				<?php the_content(); ?>
			</article>
		</div>
	</section>
	<?php
endwhile;

get_footer();
