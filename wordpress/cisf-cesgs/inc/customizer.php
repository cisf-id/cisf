<?php
/**
 * WordPress Customizer options for CISF Academic Theme.
 * Lets admins edit contact info, socials, and homepage CTA from wp-admin
 * with zero code edits on Hostinger or Clouden.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function cisf_customize_register( WP_Customize_Manager $wp_customize ): void {
	$wp_customize->add_section(
		'cisf_contact_section',
		array(
			'title'    => __( 'CISF Contact & Socials', 'cisf-cesgs' ),
			'priority' => 30,
		)
	);

	$fields = array(
		'cisf_address'   => array( 'label' => 'Office Address', 'default' => "Semolowaru Elok Blok N-15, Semolowaru,\nSukolilo, Surabaya, Jawa Timur, Indonesia", 'type' => 'textarea' ),
		'cisf_maps_url'  => array( 'label' => 'Google Maps URL', 'default' => 'https://maps.app.goo.gl/g2SQQfDuyKXGj4sz8', 'type' => 'url' ),
		'cisf_phone'     => array( 'label' => 'Phone / WhatsApp Display', 'default' => '+62 856-4129-6090', 'type' => 'text' ),
		'cisf_whatsapp'  => array( 'label' => 'WhatsApp Digits (no +)', 'default' => '6285641296090', 'type' => 'text' ),
		'cisf_email'     => array( 'label' => 'Contact Email', 'default' => 'cs@cisf.or.id', 'type' => 'email' ),
		'cisf_instagram' => array( 'label' => 'Instagram URL', 'default' => 'https://www.instagram.com/cisf.indonesia', 'type' => 'url' ),
		'cisf_youtube'   => array( 'label' => 'YouTube URL', 'default' => 'https://www.youtube.com/@CenterofIslamicSocialFinance', 'type' => 'url' ),
		'cisf_linkedin'  => array( 'label' => 'LinkedIn URL', 'default' => 'https://www.linkedin.com/company/center-of-islamic-social-finance', 'type' => 'url' ),
	);

	foreach ( $fields as $key => $cfg ) {
		$sanitize = 'sanitize_text_field';
		if ( $cfg['type'] === 'url' ) {
			$sanitize = 'esc_url_raw';
		} elseif ( $cfg['type'] === 'email' ) {
			$sanitize = 'sanitize_email';
		} elseif ( $cfg['type'] === 'textarea' ) {
			$sanitize = 'sanitize_textarea_field';
		}

		$wp_customize->add_setting(
			$key,
			array(
				'default'           => $cfg['default'],
				'sanitize_callback' => $sanitize,
			)
		);

		$wp_customize->add_control(
			$key,
			array(
				'label'   => $cfg['label'],
				'section' => 'cisf_contact_section',
				'type'    => $cfg['type'],
			)
		);
	}
}
add_action( 'customize_register', 'cisf_customize_register' );
