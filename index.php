<?php
/**
 * Fallback listing template (blog, archives, search).
 *
 * @package feran-waju
 */

get_header();

if ( is_search() ) {
	/* translators: %s: search query */
	$title = sprintf( __( 'Search results for “%s”', 'feran-waju' ), get_search_query() );
} elseif ( is_archive() ) {
	$title = get_the_archive_title();
} elseif ( is_home() && get_option( 'page_for_posts' ) ) {
	$title = get_the_title( get_option( 'page_for_posts' ) );
} else {
	$title = __( 'Insights', 'feran-waju' );
}

fw_page_hero( array( 'title' => esc_html( wp_strip_all_tags( $title ) ) ) );
?>

<section class="section section--light">
	<div class="container">
		<?php if ( have_posts() ) : ?>
			<div class="post-grid">
				<?php
				while ( have_posts() ) :
					the_post();
					?>
					<article <?php post_class( 'post-card reveal' ); ?>>
						<a class="post-card__link" href="<?php the_permalink(); ?>">
							<?php if ( has_post_thumbnail() ) : ?>
								<div class="post-card__media"><?php the_post_thumbnail( 'fw-card', array( 'loading' => 'lazy' ) ); ?></div>
							<?php endif; ?>
							<div class="post-card__body">
								<p class="post-card__date"><?php echo esc_html( get_the_date() ); ?></p>
								<h2 class="post-card__title"><?php the_title(); ?></h2>
								<p class="post-card__excerpt"><?php echo esc_html( get_the_excerpt() ); ?></p>
								<span class="text-link"><?php esc_html_e( 'Read more', 'feran-waju' ); ?></span>
							</div>
						</a>
					</article>
				<?php endwhile; ?>
			</div>
			<div class="pagination">
				<?php
				the_posts_pagination(
					array(
						'prev_text' => __( 'Previous', 'feran-waju' ),
						'next_text' => __( 'Next', 'feran-waju' ),
					)
				);
				?>
			</div>
		<?php else : ?>
			<div class="prose">
				<p><?php esc_html_e( 'Nothing has been published here yet. Please check back soon.', 'feran-waju' ); ?></p>
			</div>
		<?php endif; ?>
	</div>
</section>

<?php
get_footer();
