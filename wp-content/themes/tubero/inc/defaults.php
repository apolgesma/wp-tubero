<?php
/**
 * Default business details and hero copy (all fictional).
 *
 * Every value can be changed in Appearance > Customize.
 *
 * @package Tubero
 */

defined( 'ABSPATH' ) || exit;

/**
 * Default values for theme options.
 *
 * @return array<string,string>
 */
function tubero_defaults() {
	return array(
		'phone'        => '(312) 555-0148',
		'phone_e164'   => '+13125550148',
		'phone_note'   => __( '24/7 emergency', 'tubero' ),
		'email'        => 'hello@tubero.example',
		'address'      => __( 'Avondale, Chicago, IL 60618 (sample address)', 'tubero' ),
		'hours'        => __( 'Mon–Sat 7 am – 7 pm · emergencies 24/7', 'tubero' ),
		'book_label'   => __( 'Book a service', 'tubero' ),
		'next_slot'    => __( 'Thursday, 8–10 am', 'tubero' ),
		'licence'      => __( 'Illinois plumbing licence 058-000000 (sample)', 'tubero' ),
		'hero_kicker'  => __( 'Tubero Plumbing · Chicago, IL', 'tubero' ),
		'hero_heading' => __( 'Every pipe in a Chicago two-flat, from the street to the stack.', 'tubero' ),
		'hero_lede'    => __( 'Most plumbing trouble in this city starts where you can’t see it: under the parkway, below the basement floor, behind a hundred-year-old wall. Scroll through the building with us. This is where we work.', 'tubero' ),
	);
}

/**
 * Read a theme option with its default.
 *
 * @param string $key Option key without the tubero_ prefix.
 * @return string
 */
function tubero_opt( $key ) {
	$defaults = tubero_defaults();
	$default  = isset( $defaults[ $key ] ) ? $defaults[ $key ] : '';
	$value    = get_theme_mod( 'tubero_' . $key, $default );
	return ( '' === $value || null === $value ) ? $default : (string) $value;
}
