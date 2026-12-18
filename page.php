<?php
/**
 * Default page template (Privacy Policy, Terms of Use, any new page).
 *
 * @package feran-waju
 */

get_header();

while ( have_posts() ) :
	the_post();
	fw_page_hero(
		array(
			'title' => get_the_title(),
			'lead'  => has_excerpt() ? get_the_excerpt() : '',
		)
	);
	?>
	<section class="section section--light">
		<div class="container">
			<article <?php post_class( 'prose prose--page' ); ?>>
				<?php
				the_content();
				wp_link_pages();
				?>
				<?php if ( in_array( get_post_field( 'post_name' ), array( 'privacy-policy', 'terms-of-use' ), true ) ) : ?>
					<p class="prose__updated"><?php printf( /* translators: %s: date */ esc_html__( 'Last updated: %s', 'feran-waju' ), esc_html( get_the_modified_date() ) ); ?></p>
				<?php endif; ?>
			</article>
		</div>
	</section>
	<?php
endwhile;

get_footer();
