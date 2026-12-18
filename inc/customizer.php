<?php
/**
 * Customizer: company details, homepage hero, forms.
 *
 * @package feran-waju
 */

defined( 'ABSPATH' ) || exit;

function fw_customize_register( $wp_customize ) {
	$defaults = fw_defaults();

	$wp_customize->add_panel(
		'fw_panel',
		array(
			'title'    => __( 'FERAN & WAJU Settings', 'feran-waju' ),
			'priority' => 30,
		)
	);

	$sections = array(
		'fw_company' => __( 'Company & Contact Details', 'feran-waju' ),
		'fw_hero'    => __( 'Homepage Hero', 'feran-waju' ),
		'fw_forms'   => __( 'Forms & Notifications', 'feran-waju' ),
		'fw_social'  => __( 'Social Profiles', 'feran-waju' ),
		'fw_seo'     => __( 'Search Appearance', 'feran-waju' ),
	);
	foreach ( $sections as $id => $title ) {
		$wp_customize->add_section( $id, array( 'title' => $title, 'panel' => 'fw_panel' ) );
	}

	$fields = array(
		'email'            => array( 'fw_company', __( 'Public email address', 'feran-waju' ), 'email', 'sanitize_email' ),
		'phone'            => array( 'fw_company', __( 'Phone number (leave blank to hide)', 'feran-waju' ), 'text', 'sanitize_text_field' ),
		'address_line1'    => array( 'fw_company', __( 'Address line 1', 'feran-waju' ), 'text', 'sanitize_text_field' ),
		'address_line2'    => array( 'fw_company', __( 'Address line 2', 'feran-waju' ), 'text', 'sanitize_text_field' ),
		'hours'            => array( 'fw_company', __( 'Availability note', 'feran-waju' ), 'text', 'sanitize_text_field' ),
		'hero_eyebrow'     => array( 'fw_hero', __( 'Small heading above title', 'feran-waju' ), 'text', 'sanitize_text_field' ),
		'hero_title'       => array( 'fw_hero', __( 'Hero title', 'feran-waju' ), 'text', 'sanitize_text_field' ),
		'hero_text'        => array( 'fw_hero', __( 'Hero introduction', 'feran-waju' ), 'textarea', 'sanitize_textarea_field' ),
		'notify_email'     => array( 'fw_forms', __( 'Send form notifications to (defaults to the public email)', 'feran-waju' ), 'email', 'sanitize_email' ),
		'consent_text'     => array( 'fw_forms', __( 'Consent checkbox wording (use owner-approved text)', 'feran-waju' ), 'textarea', 'sanitize_textarea_field' ),
		'linkedin'         => array( 'fw_social', __( 'LinkedIn URL', 'feran-waju' ), 'url', 'esc_url_raw' ),
		'instagram'        => array( 'fw_social', __( 'Instagram URL', 'feran-waju' ), 'url', 'esc_url_raw' ),
		'facebook'         => array( 'fw_social', __( 'Facebook URL', 'feran-waju' ), 'url', 'esc_url_raw' ),
		'meta_description' => array( 'fw_seo', __( 'Default meta description', 'feran-waju' ), 'textarea', 'sanitize_textarea_field' ),
	);

	foreach ( $fields as $key => $field ) {
		list( $section, $label, $type, $sanitize ) = $field;
		$wp_customize->add_setting(
			'fw_' . $key,
			array(
				'default'           => $defaults[ $key ],
				'sanitize_callback' => $sanitize,
			)
		);
		$wp_customize->add_control(
			'fw_' . $key,
			array(
				'section' => $section,
				'label'   => $label,
				'type'    => $type,
			)
		);
	}

	for ( $n = 1; $n <= FW_HERO_SLIDES; $n++ ) {
		$wp_customize->add_setting(
			'fw_hero_slide_' . $n,
			array(
				'default'           => '',
				'sanitize_callback' => 'absint',
			)
		);
		$wp_customize->add_control(
			new WP_Customize_Media_Control(
				$wp_customize,
				'fw_hero_slide_' . $n,
				array(
					'section'     => 'fw_hero',
					'mime_type'   => 'image',
					/* translators: %d: slide number */
					'label'       => sprintf( __( 'Background slide %d', 'feran-waju' ), $n ),
					'description' => 1 === $n ? __( 'Photos crossfade slowly behind the hero text and gold illustration. Use landscape images at least 1800px wide that the company owns or has licensed. Leave all empty for a plain dark background.', 'feran-waju' ) : '',
				)
			)
		);
	}
}
add_action( 'customize_register', 'fw_customize_register' );
