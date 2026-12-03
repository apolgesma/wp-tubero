<?php
/**
 * Small template helpers.
 *
 * @package Tubero
 */

defined( 'ABSPATH' ) || exit;

/**
 * Tel: URL for the business phone.
 *
 * @return string
 */
function tubero_tel_url() {
	return 'tel:' . tubero_sanitize_phone( tubero_opt( 'phone_e164' ) );
}

/**
 * URL of the booking form (an anchor on the front page, absolute elsewhere).
 *
 * @return string
 */
function tubero_book_url() {
	return is_front_page() ? '#book' : home_url( '/#book' );
}

/**
 * URL of a homepage section.
 *
 * @param string $id Section id.
 * @return string
 */
function tubero_section_url( $id ) {
	return is_front_page() ? '#' . $id : home_url( '/#' . $id );
}

/**
 * Echo a sheet tag: the drawing-set number that continues the story's sheets.
 *
 * @param int    $num   Sheet number.
 * @param string $label Sheet name.
 */
function tubero_sheet_tag( $num, $label ) {
	printf(
		'<p class="tb-sheettag" aria-hidden="true"><span class="tb-sheettag__no">P–%1$s</span><span class="tb-sheettag__name">%2$s</span></p>',
		esc_html( sprintf( '%02d', $num ) ),
		esc_html( $label )
	);
}

/**
 * Echo the emergency phone link.
 *
 * @param string $class Class name.
 * @param bool   $note  Include the "24/7 emergency" note.
 */
function tubero_phone_link( $class, $note = true ) {
	printf(
		'<a class="%1$s" href="%2$s">%3$s<span class="%1$s-num">%4$s</span></a>',
		esc_attr( $class ),
		esc_url( tubero_tel_url(), array( 'tel' ) ),
		$note ? '<span class="' . esc_attr( $class ) . '-note">' . esc_html( tubero_opt( 'phone_note' ) ) . '</span> ' : '',
		esc_html( tubero_opt( 'phone' ) )
	);
}

/**
 * Echo the primary booking button (the one place the accent colour is used).
 *
 * @param string $extra_class Extra classes.
 * @param string $job         Optional job type to pre-select in the request form.
 * @param string $label       Optional label (defaults to the Customizer label).
 */
function tubero_book_button( $extra_class = '', $job = '', $label = '' ) {
	printf(
		'<a class="tb-btn tb-btn--book %1$s" href="%4$s"%2$s>%3$s</a>',
		esc_attr( $extra_class ),
		$job ? ' data-tb-job="' . esc_attr( $job ) . '"' : '',
		esc_html( $label ? $label : tubero_opt( 'book_label' ) ),
		esc_url( tubero_book_url() )
	);
}

/**
 * The Tubero mark: an elbow fitting drawn with the same line as the story.
 */
function tubero_mark() {
	echo '<svg class="tb-mark" viewBox="0 0 32 32" width="32" height="32" aria-hidden="true" focusable="false"><rect x="1" y="1" width="30" height="30" fill="none" stroke="currentColor" stroke-width="1.5"/><path d="M10 5v9a8 8 0 0 0 8 8h9" fill="none" stroke="currentColor" stroke-width="4.5"/><path d="M6.5 8h7M24 18.5v7" stroke="currentColor" stroke-width="2"/></svg>';
}
