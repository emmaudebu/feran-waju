<?php
/**
 * Development gallery with lightbox (inside the loop).
 *
 * @package feran-waju
 */

$ids = fw_gallery_ids( get_the_ID() );
if ( ! $ids ) {
	return;
}
$count = count( $ids );
?>
<section class="section section--ivory gallery" id="gallery" aria-labelledby="gallery-title">
	<div class="container">
		<div class="section-head section-head--split reveal">
			<div>
				<?php fw_eyebrow( __( 'Gallery', 'feran-waju' ) ); ?>
				<h2 class="section-title" id="gallery-title"><?php esc_html_e( 'A closer look.', 'feran-waju' ); ?></h2>
			</div>
			<p class="section-head__text">
				<?php
				/* translators: %d: number of photos */
				echo esc_html( sprintf( _n( '%d photo', '%d photos', $count, 'feran-waju' ), $count ) );
				if ( get_post_meta( get_the_ID(), 'fw_illustrative', true ) ) {
					echo ' &middot; ' . esc_html__( 'Images are illustrative of the planned design direction.', 'feran-waju' );
				}
				?>
			</p>
		</div>

		<ul class="gallery__grid" role="list">
			<?php
			foreach ( $ids as $i => $id ) :
				$full    = wp_get_attachment_image_src( $id, 'full' );
				$caption = get_post_meta( $id, '_wp_attachment_image_alt', true );
				?>
				<li class="gallery__item reveal" style="--i:<?php echo (int) ( $i % 3 ); ?>">
					<a class="gallery__link" href="<?php echo esc_url( $full[0] ); ?>" data-lightbox data-index="<?php echo (int) $i; ?>" data-caption="<?php echo esc_attr( $caption ); ?>">
						<?php echo wp_get_attachment_image( $id, 0 === $i ? 'fw-wide' : 'fw-card', false, array( 'loading' => 'lazy', 'class' => 'gallery__img' ) ); ?>
						<span class="gallery__zoom" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.3"><path d="M4 9V4h5M20 9V4h-5M4 15v5h5M20 15v5h-5"/></svg></span>
						<span class="screen-reader-text"><?php echo esc_html( sprintf( /* translators: 1: index, 2: total */ __( 'Open photo %1$d of %2$d', 'feran-waju' ), $i + 1, $count ) ); ?></span>
					</a>
				</li>
			<?php endforeach; ?>
		</ul>
	</div>

	<dialog class="lightbox" aria-label="<?php esc_attr_e( 'Photo viewer', 'feran-waju' ); ?>">
		<div class="lightbox__bar">
			<span class="lightbox__count" aria-live="polite"></span>
			<button type="button" class="lightbox__close" data-lightbox-close aria-label="<?php esc_attr_e( 'Close', 'feran-waju' ); ?>">
				<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.4" aria-hidden="true"><path d="M5 5l14 14M19 5L5 19"/></svg>
			</button>
		</div>
		<figure class="lightbox__stage">
			<img class="lightbox__img" src="" alt="">
			<figcaption class="lightbox__caption"></figcaption>
		</figure>
		<button type="button" class="lightbox__nav lightbox__nav--prev" data-lightbox-prev aria-label="<?php esc_attr_e( 'Previous photo', 'feran-waju' ); ?>">
			<svg viewBox="0 0 24 12" fill="none" stroke="currentColor" stroke-width="1.3" aria-hidden="true"><path d="M24 6H2M7 1L2 6l5 5"/></svg>
		</button>
		<button type="button" class="lightbox__nav lightbox__nav--next" data-lightbox-next aria-label="<?php esc_attr_e( 'Next photo', 'feran-waju' ); ?>">
			<svg viewBox="0 0 24 12" fill="none" stroke="currentColor" stroke-width="1.3" aria-hidden="true"><path d="M0 6h22M17 1l5 5-5 5"/></svg>
		</button>
	</dialog>
</section>
