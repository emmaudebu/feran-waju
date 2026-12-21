<?php
/**
 * Homepage.
 *
 * @package feran-waju
 */

get_header();

$slides = fw_hero_slides();
?>

<section class="hero<?php echo $slides ? ' hero--slides' : ''; ?>" style="--hero-interval:7s" data-interval="7000">
	<?php if ( $slides ) : ?>
		<div class="hero__slides" aria-hidden="true">
			<?php foreach ( $slides as $i => $slide_id ) : ?>
				<div class="hero__slide<?php echo 0 === $i ? ' is-active' : ''; ?>">
					<?php
					echo wp_get_attachment_image(
						$slide_id,
						'fw-wide',
						false,
						array(
							'alt'           => '',
							'sizes'         => '100vw',
							'loading'       => 0 === $i ? 'eager' : 'lazy',
							'fetchpriority' => 0 === $i ? 'high' : 'low',
							'decoding'      => 'async',
						)
					);
					?>
				</div>
			<?php endforeach; ?>
		</div>
		<?php fw_illustrative_tag( __( 'Illustrative images', 'feran-waju' ) ); ?>
	<?php endif; ?>
	<div class="hero__grid" aria-hidden="true"></div>
	<div class="container hero__inner">
		<div class="hero__content">
			<?php fw_eyebrow( fw_opt( 'hero_eyebrow' ) ); ?>
			<h1 class="hero__title">
				<?php
				// Put each sentence on its own line ("Building Value." / "Creating Legacies.").
				$sentences = preg_split( '/(?<=\.)\s+/', fw_opt( 'hero_title' ) );
				foreach ( $sentences as $n => $sentence ) {
					printf( '<span class="hero__line%2$s">%1$s</span>', esc_html( $sentence ), 1 === $n ? ' hero__line--accent' : '' );
				}
				?>
			</h1>
			<p class="hero__text"><?php echo esc_html( fw_opt( 'hero_text' ) ); ?></p>
			<div class="btn-row">
				<?php fw_button( __( 'Explore Our Vision', 'feran-waju' ), fw_page_url( 'about' ), 'gold' ); ?>
				<?php fw_button( __( 'Sell Your Property', 'feran-waju' ), fw_page_url( 'sell-your-property' ), 'outline' ); ?>
			</div>
		</div>
		<div class="hero__art">
			<?php get_template_part( 'template-parts/hero-art' ); ?>
		</div>
	</div>
	<div class="hero__bar">
		<div class="container hero__bar-inner">
			<ul class="hero__pillars" role="list">
				<li><?php esc_html_e( 'Residential Development', 'feran-waju' ); ?></li>
				<li><?php esc_html_e( 'Property Redevelopment', 'feran-waju' ); ?></li>
				<li><?php esc_html_e( 'Land Acquisition', 'feran-waju' ); ?></li>
				<li><?php esc_html_e( 'Real Estate Investments', 'feran-waju' ); ?></li>
			</ul>
			<?php if ( count( $slides ) > 1 ) : ?>
				<div class="hero__slider-ui">
					<div class="hero__dots">
						<?php foreach ( $slides as $i => $slide_id ) : ?>
							<button type="button" class="hero__dot<?php echo 0 === $i ? ' is-active' : ''; ?>" data-slide="<?php echo (int) $i; ?>" aria-label="<?php echo esc_attr( sprintf( /* translators: %d: slide number */ __( 'Show background photo %d', 'feran-waju' ), $i + 1 ) ); ?>"<?php echo 0 === $i ? ' aria-current="true"' : ''; ?>></button>
						<?php endforeach; ?>
					</div>
					<button type="button" class="hero__pause" aria-pressed="false" data-label-pause="<?php esc_attr_e( 'Pause background slideshow', 'feran-waju' ); ?>" data-label-play="<?php esc_attr_e( 'Play background slideshow', 'feran-waju' ); ?>" aria-label="<?php esc_attr_e( 'Pause background slideshow', 'feran-waju' ); ?>">
						<svg class="hero__pause-icon" viewBox="0 0 12 12" aria-hidden="true"><path d="M3 2v8M9 2v8" stroke="currentColor" stroke-width="1.4"/></svg>
						<svg class="hero__play-icon" viewBox="0 0 12 12" aria-hidden="true"><path d="M3 1.5v9l7.5-4.5z" fill="currentColor"/></svg>
					</button>
				</div>
			<?php endif; ?>
			<a class="hero__scroll" href="#intro"><span><?php esc_html_e( 'Scroll', 'feran-waju' ); ?></span><span class="hero__scroll-line" aria-hidden="true"></span></a>
		</div>
	</div>
</section>

<section class="section section--light intro" id="intro">
	<img class="intro__watermark" src="<?php echo esc_url( fw_img( 'logo-mark.png' ) ); ?>" alt="" width="296" height="168" loading="lazy">
	<div class="container intro__grid">
		<div class="intro__head reveal">
			<?php fw_eyebrow( __( 'About FERAN & WAJU', 'feran-waju' ) ); ?>
			<h2 class="section-title"><?php esc_html_e( 'More Than Real Estate.', 'feran-waju' ); ?> <em><?php esc_html_e( 'A Lasting Legacy.', 'feran-waju' ); ?></em></h2>
			<?php get_template_part( 'template-parts/certifications' ); ?>
		</div>
		<div class="intro__body reveal" style="--i:1">
			<p class="lead"><?php esc_html_e( 'Founded with a vision to build a lasting family legacy, FERAN & WAJU LLC is guided by integrity, thoughtful planning and a commitment to quality.', 'feran-waju' ); ?></p>
			<p><?php esc_html_e( 'Our mission is to identify and transform real estate opportunities into desirable living spaces and long-term value. We believe real estate is more than acquiring, developing and selling properties — it is about creating opportunities, enhancing communities and building a meaningful legacy for future generations.', 'feran-waju' ); ?></p>
			<?php fw_button( __( 'Discover Our Story', 'feran-waju' ), fw_page_url( 'about' ), 'link' ); ?>
		</div>
	</div>
</section>

<?php
get_template_part( 'template-parts/section-focus' );
get_template_part( 'template-parts/section-mission' );
get_template_part( 'template-parts/section-values' );
get_template_part( 'template-parts/section-sell' );
get_template_part( 'template-parts/section-partner' );
get_template_part( 'template-parts/section-quote' );

get_footer();
