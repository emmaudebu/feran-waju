<?php
/**
 * Customizer: company details, homepage hero, credentials, forms.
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
		'fw_credentials' => __( 'Capability Statement & Certifications', 'feran-waju' ),
		'fw_government'  => __( 'Government Services Page', 'feran-waju' ),
		'fw_forms'   => __( 'Forms & Notifications', 'feran-waju' ),
		'fw_social'  => __( 'Social Profiles', 'feran-waju' ),
		'fw_coming_soon' => __( 'Coming Soon Mode', 'feran-waju' ),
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
		'gov_email'        => array( 'fw_forms', __( 'Business email for government / agency inquiries (defaults to the address above)', 'feran-waju' ), 'email', 'sanitize_email' ),
		'consent_text'     => array( 'fw_forms', __( 'Consent checkbox wording (use owner-approved text)', 'feran-waju' ), 'textarea', 'sanitize_textarea_field' ),
		'linkedin'         => array( 'fw_social', __( 'LinkedIn URL', 'feran-waju' ), 'url', 'esc_url_raw' ),
		'instagram'        => array( 'fw_social', __( 'Instagram URL', 'feran-waju' ), 'url', 'esc_url_raw' ),
		'facebook'         => array( 'fw_social', __( 'Facebook URL', 'feran-waju' ), 'url', 'esc_url_raw' ),
		'coming_soon_text' => array( 'fw_coming_soon', __( 'Coming Soon message', 'feran-waju' ), 'textarea', 'sanitize_textarea_field' ),
		'meta_description' => array( 'fw_seo', __( 'Fallback search description, for pages without one of their own', 'feran-waju' ), 'textarea', 'sanitize_textarea_field' ),
		'ga_id'            => array( 'fw_seo', __( 'Google Analytics 4 Measurement ID (G-XXXXXXXXXX). Leave blank to turn analytics off.', 'feran-waju' ), 'text', 'fw_sanitize_ga_id' ),
		'gsc_verify'       => array( 'fw_seo', __( 'Google Search Console verification code (the content="…" value only)', 'feran-waju' ), 'text', 'sanitize_text_field' ),
		'uei'              => array( 'fw_government', __( 'SAM.gov Unique Entity ID (UEI). Leave blank until verified; the page shows "Registration in progress".', 'feran-waju' ), 'text', 'sanitize_text_field' ),
		'cage'             => array( 'fw_government', __( 'CAGE code. Leave blank until assigned.', 'feran-waju' ), 'text', 'sanitize_text_field' ),
		'tx_file'          => array( 'fw_government', __( 'Texas Secretary of State file number (optional; hidden when blank)', 'feran-waju' ), 'text', 'sanitize_text_field' ),
		'naics'            => array( 'fw_government', __( 'NAICS codes, one per line as "code — title"', 'feran-waju' ), 'textarea', 'sanitize_textarea_field' ),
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

	$wp_customize->add_setting( 'fw_coming_soon', array( 'default' => true, 'sanitize_callback' => 'wp_validate_boolean' ) );
	$wp_customize->add_control(
		'fw_coming_soon',
		array(
			'section'     => 'fw_coming_soon',
			'type'        => 'checkbox',
			'priority'    => 1,
			'label'       => __( 'Show the Coming Soon page to visitors', 'feran-waju' ),
			'description' => __( 'While this is ticked, visitors only see the Coming Soon page. Logged-in editors still see the full site. Untick and Publish to launch.', 'feran-waju' ),
		)
	);

	$wp_customize->add_setting( 'fw_capability_pdf', array( 'default' => '', 'sanitize_callback' => 'absint' ) );
	$wp_customize->add_control(
		new WP_Customize_Media_Control(
			$wp_customize,
			'fw_capability_pdf',
			array(
				'section'     => 'fw_credentials',
				'mime_type'   => 'application/pdf',
				'label'       => __( 'Capability statement (PDF)', 'feran-waju' ),
				'description' => __( 'Shows a "Download Capability Statement" button in the footer and on the About, Contact and Government Services pages. Replace the file here whenever the statement is updated. Leave empty to hide the buttons.', 'feran-waju' ),
			)
		)
	);

	for ( $n = 1; $n <= FW_CERT_BADGES; $n++ ) {
		$wp_customize->add_setting( 'fw_cert_' . $n, array( 'default' => '', 'sanitize_callback' => 'absint' ) );
		$wp_customize->add_control(
			new WP_Customize_Media_Control(
				$wp_customize,
				'fw_cert_' . $n,
				array(
					'section'     => 'fw_credentials',
					'mime_type'   => 'image',
					/* translators: %d: badge number */
					'label'       => sprintf( __( 'Certification badge %d', 'feran-waju' ), $n ),
					'description' => 1 === $n ? __( 'Only add badges for certifications that have been verified and approved. The badge image\'s Title (set in the Media Library) is used as its label. Badges appear on the homepage About section, the About page and the Government Services page, and stay hidden until at least one badge is added.', 'feran-waju' ) : '',
				)
			)
		);
	}
}
add_action( 'customize_register', 'fw_customize_register' );

function fw_sanitize_ga_id( $value ) {
	$value = strtoupper( trim( (string) $value ) );
	return preg_match( '/^G-[A-Z0-9]{4,16}$/', $value ) ? $value : '';
}
