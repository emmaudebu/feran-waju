<?php
/**
 * Not found.
 *
 * @package feran-waju
 */

get_header();

fw_page_hero(
	array(
		'eyebrow' => __( 'Error 404', 'feran-waju' ),
		'title'   => __( 'This page could not be found.', 'feran-waju' ),
		'lead'    => __( 'The page you are looking for may have moved. Let us help you find your way.', 'feran-waju' ),
	)
);
?>
<section class="section section--light">
	<div class="container">
		<div class="btn-row btn-row--center">
			<?php fw_button( __( 'Return Home', 'feran-waju' ), home_url( '/' ), 'gold' ); ?>
			<?php fw_button( __( 'Contact Us', 'feran-waju' ), fw_page_url( 'contact' ), 'link' ); ?>
		</div>
	</div>
</section>
<?php
get_footer();
