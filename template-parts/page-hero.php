<?php
/**
 * Inner page hero.
 *
 * @package feran-waju
 *
 * @var array $args { eyebrow, title, lead, crumb }
 */

$args = wp_parse_args(
	$args,
	array(
		'eyebrow' => '',
		'title'   => get_the_title(),
		'lead'    => '',
		'crumb'   => is_singular() ? get_the_title() : '',
	)
);
if ( ! $args['crumb'] ) {
	$args['crumb'] = $args['title'];
}
$bg_id = fw_page_hero_image();
?>
<section class="page-hero<?php echo $bg_id ? ' page-hero--photo' : ''; ?>">
	<?php if ( $bg_id ) : ?>
		<div class="page-hero__bg" aria-hidden="true">
			<?php
			echo wp_get_attachment_image(
				$bg_id,
				'fw-wide',
				false,
				array(
					'alt'           => '',
					'sizes'         => '100vw',
					'loading'       => 'eager',
					'fetchpriority' => 'high',
					'decoding'      => 'async',
				)
			);
			?>
		</div>
	<?php endif; ?>
	<div class="page-hero__grid" aria-hidden="true"></div>
	<img class="page-hero__mark" src="<?php echo esc_url( fw_img( 'logo-mark.png' ) ); ?>" alt="" width="296" height="168">
	<div class="container page-hero__inner">
		<nav class="breadcrumb" aria-label="<?php esc_attr_e( 'Breadcrumb', 'feran-waju' ); ?>">
			<a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Home', 'feran-waju' ); ?></a>
			<span aria-hidden="true">/</span>
			<span aria-current="page"><?php echo esc_html( wp_strip_all_tags( $args['crumb'] ) ); ?></span>
		</nav>
		<?php if ( $args['eyebrow'] ) : ?>
			<?php fw_eyebrow( $args['eyebrow'] ); ?>
		<?php endif; ?>
		<h1 class="page-hero__title"><?php echo wp_kses( $args['title'], array( 'em' => array(), 'br' => array() ) ); ?></h1>
		<?php if ( $args['lead'] ) : ?>
			<p class="page-hero__lead"><?php echo esc_html( $args['lead'] ); ?></p>
		<?php endif; ?>
	</div>
</section>
