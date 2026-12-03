<?php
/**
 * Customizer: business details and hero copy.
 *
 * @package Tubero
 */

defined( 'ABSPATH' ) || exit;

/**
 * Field definitions: key => [ section, label, type, sanitize callback ].
 *
 * @return array
 */
function tubero_customizer_fields() {
	return array(
		'phone'        => array( 'tubero_business', __( 'Phone (display)', 'tubero' ), 'text', 'sanitize_text_field' ),
		'phone_e164'   => array( 'tubero_business', __( 'Phone (dialling, e.g. +13125550148)', 'tubero' ), 'text', 'tubero_sanitize_phone' ),
		'phone_note'   => array( 'tubero_business', __( 'Phone note', 'tubero' ), 'text', 'sanitize_text_field' ),
		'email'        => array( 'tubero_business', __( 'Email', 'tubero' ), 'email', 'sanitize_email' ),
		'address'      => array( 'tubero_business', __( 'Address', 'tubero' ), 'text', 'sanitize_text_field' ),
		'hours'        => array( 'tubero_business', __( 'Opening hours', 'tubero' ), 'text', 'sanitize_text_field' ),
		'book_label'   => array( 'tubero_business', __( 'Booking button label', 'tubero' ), 'text', 'sanitize_text_field' ),
		'next_slot'    => array( 'tubero_business', __( 'Next arrival window shown', 'tubero' ), 'text', 'sanitize_text_field' ),
		'licence'      => array( 'tubero_business', __( 'Licence line', 'tubero' ), 'text', 'sanitize_text_field' ),
		'hero_kicker'  => array( 'tubero_hero', __( 'Hero kicker', 'tubero' ), 'text', 'sanitize_text_field' ),
		'hero_heading' => array( 'tubero_hero', __( 'Hero heading (the page h1)', 'tubero' ), 'textarea', 'sanitize_text_field' ),
		'hero_lede'    => array( 'tubero_hero', __( 'Hero introduction', 'tubero' ), 'textarea', 'sanitize_textarea_field' ),
	);
}

/**
 * Keep only + and digits.
 *
 * @param string $value Raw value.
 * @return string
 */
function tubero_sanitize_phone( $value ) {
	return preg_replace( '/[^0-9+]/', '', (string) $value );
}

/**
 * Register sections, settings and controls.
 *
 * @param WP_Customize_Manager $wp_customize Customizer manager.
 */
function tubero_customize_register( $wp_customize ) {
	$wp_customize->add_section(
		'tubero_business',
		array(
			'title'    => __( 'Business details', 'tubero' ),
			'priority' => 30,
		)
	);
	$wp_customize->add_section(
		'tubero_hero',
		array(
			'title'    => __( 'Homepage story: opening', 'tubero' ),
			'priority' => 31,
		)
	);

	$defaults = tubero_defaults();
	foreach ( tubero_customizer_fields() as $key => $field ) {
		$wp_customize->add_setting(
			'tubero_' . $key,
			array(
				'default'           => $defaults[ $key ],
				'sanitize_callback' => $field[3],
			)
		);
		$wp_customize->add_control(
			'tubero_' . $key,
			array(
				'section' => $field[0],
				'label'   => $field[1],
				'type'    => $field[2],
			)
		);
	}

	$wp_customize->add_section(
		'tubero_form',
		array(
			'title'    => __( 'Booking form', 'tubero' ),
			'priority' => 32,
		)
	);
	$wp_customize->add_setting(
		'tubero_demo_mode',
		array(
			'default'           => true,
			'sanitize_callback' => 'rest_sanitize_boolean',
		)
	);
	$wp_customize->add_control(
		'tubero_demo_mode',
		array(
			'section'     => 'tubero_form',
			'type'        => 'checkbox',
			'label'       => __( 'Demo mode: check requests, never send or store them', 'tubero' ),
			'description' => __( 'Turn off only when this site belongs to a real business and the address below is monitored.', 'tubero' ),
		)
	);
	$wp_customize->add_setting(
		'tubero_form_to',
		array(
			'default'           => get_option( 'admin_email' ),
			'sanitize_callback' => 'sanitize_email',
		)
	);
	$wp_customize->add_control(
		'tubero_form_to',
		array(
			'section' => 'tubero_form',
			'type'    => 'email',
			'label'   => __( 'Send requests to', 'tubero' ),
		)
	);
}
add_action( 'customize_register', 'tubero_customize_register' );
