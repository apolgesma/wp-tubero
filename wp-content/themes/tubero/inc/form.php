<?php
/**
 * The booking request form: server-side validation and wp_mail().
 *
 * The form posts back to the front page. On an error the page is rendered
 * again with the messages and the visitor's values (nothing is stored); on
 * success it redirects (post/redirect/get) with a status flag.
 *
 * In demo mode (the default, see the Customizer) a valid request is not
 * mailed or stored anywhere: the visitor is told exactly that.
 *
 * Field names carry a tb_ prefix: WordPress reads some POST keys such as
 * "name" as query vars, which would turn the front page into a 404.
 *
 * @package Tubero
 */

defined( 'ABSPATH' ) || exit;

/**
 * Whether the form is in demo mode (validates, never sends).
 *
 * @return bool
 */
function tubero_form_is_demo() {
	return (bool) get_theme_mod( 'tubero_demo_mode', true );
}

/**
 * Validation messages, shared by the server and the browser script.
 *
 * @return array<string,string>
 */
function tubero_form_messages() {
	return array(
		'name'    => __( 'Tell us who to ask for.', 'tubero' ),
		'phone'   => __( 'Enter a 10-digit phone number, e.g. 312 555 0148.', 'tubero' ),
		'email'   => __( 'That email address doesn’t look right. It’s optional, so you can leave it empty.', 'tubero' ),
		'zip'     => __( 'Enter the 5-digit ZIP code of the property.', 'tubero' ),
		'job'     => __( 'Choose what the visit is for.', 'tubero' ),
		'urgency' => __( 'Choose when you need us.', 'tubero' ),
		'message' => __( 'Please keep the description under 2,000 characters.', 'tubero' ),
		'summary' => __( 'Please check these before sending:', 'tubero' ),
	);
}

/**
 * Shared form state for the template: status, errors, values.
 *
 * @param array|null $set Replace the state (handler only).
 * @return array
 */
function tubero_form_state( $set = null ) {
	static $state = null;
	if ( null !== $set ) {
		$state = $set;
	}
	if ( null === $state ) {
		$status = '';
		// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- display flag only, whitelisted.
		$flag = isset( $_GET['tb_request'] ) ? sanitize_key( wp_unslash( $_GET['tb_request'] ) ) : '';
		if ( in_array( $flag, array( 'sent', 'demo', 'failed' ), true ) ) {
			$status = $flag;
		}
		$state = array(
			'status' => $status,
			'errors' => array(),
			'values' => array(),
		);
	}
	return $state;
}

/**
 * Read one posted text field.
 *
 * @param string $key       Field name.
 * @param bool   $multiline Keep line breaks.
 * @return string
 */
function tubero_posted( $key, $multiline = false ) {
	// phpcs:ignore WordPress.Security.NonceVerification.Missing -- verified in tubero_handle_request() before use.
	if ( ! isset( $_POST[ $key ] ) || ! is_string( $_POST[ $key ] ) ) {
		return '';
	}
	// phpcs:ignore WordPress.Security.NonceVerification.Missing
	$raw = wp_unslash( $_POST[ $key ] );
	return $multiline ? sanitize_textarea_field( $raw ) : sanitize_text_field( $raw );
}

/**
 * Validate a submission. Returns [ values, errors ].
 *
 * @return array{0:array,1:array}
 */
function tubero_validate_request() {
	$v = array(
		'name'     => tubero_posted( 'tb_name' ),
		'phone'    => tubero_posted( 'tb_phone' ),
		'email'    => tubero_posted( 'tb_email' ),
		'zip'      => tubero_posted( 'tb_zip' ),
		'job'      => sanitize_key( tubero_posted( 'tb_job' ) ),
		'urgency'  => sanitize_key( tubero_posted( 'tb_urgency' ) ),
		'message'  => tubero_posted( 'tb_message', true ),
		'building' => sanitize_key( tubero_posted( 'tb_building' ) ),
		'access'   => tubero_posted( 'tb_access' ),
		'windows'  => array(),
	);

	// Checkbox values: keep only whitelisted keys.
	// phpcs:ignore WordPress.Security.NonceVerification.Missing -- verified by the caller.
	$windows = isset( $_POST['tb_windows'] ) ? (array) wp_unslash( $_POST['tb_windows'] ) : array();
	$windows = array_map( 'sanitize_key', array_filter( $windows, 'is_string' ) );
	$v['windows'] = array_values( array_intersect( array_keys( tubero_windows() ), $windows ) );

	$m      = tubero_form_messages();
	$e      = array();
	$digits = preg_replace( '/\D/', '', $v['phone'] );
	if ( mb_strlen( $v['name'] ) < 2 || mb_strlen( $v['name'] ) > 80 ) {
		$e['name'] = $m['name'];
	}
	if ( strlen( $digits ) < 10 || strlen( $digits ) > 11 ) {
		$e['phone'] = $m['phone'];
	}
	if ( '' !== $v['email'] && ! is_email( $v['email'] ) ) {
		$e['email'] = $m['email'];
	}
	if ( ! preg_match( '/^\d{5}$/', $v['zip'] ) ) {
		$e['zip'] = $m['zip'];
	}
	if ( ! array_key_exists( $v['job'], tubero_jobs() ) ) {
		$e['job'] = $m['job'];
	}
	if ( ! array_key_exists( $v['urgency'], tubero_urgencies() ) ) {
		$e['urgency'] = $m['urgency'];
	}
	if ( '' !== $v['building'] && ! array_key_exists( $v['building'], tubero_buildings() ) ) {
		$v['building'] = '';
	}
	if ( mb_strlen( $v['message'] ) > 2000 ) {
		$e['message'] = $m['message'];
	}
	if ( mb_strlen( $v['access'] ) > 300 ) {
		$v['access'] = mb_substr( $v['access'], 0, 300 );
	}
	return array( $v, $e );
}

/**
 * Handle a posted request on the front page.
 */
function tubero_handle_request() {
	if ( ! isset( $_SERVER['REQUEST_METHOD'] ) || 'POST' !== $_SERVER['REQUEST_METHOD'] || ! isset( $_POST['tb_action'] ) ) {
		return;
	}
	$back = home_url( '/' );

	if ( ! isset( $_POST['_tbnonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['_tbnonce'] ) ), 'tubero_request' ) ) {
		tubero_form_state(
			array(
				'status' => 'error',
				'errors' => array( 'form' => __( 'This page was open too long to send safely. Please check your details and send again.', 'tubero' ) ),
				'values' => tubero_validate_request()[0],
			)
		);
		return;
	}

	// Honeypot: a person never sees this field. Pretend success, send nothing.
	if ( '' !== tubero_posted( 'tb_website' ) ) {
		wp_safe_redirect( add_query_arg( 'tb_request', tubero_form_is_demo() ? 'demo' : 'sent', $back ) . '#book', 303 );
		exit;
	}

	list( $values, $errors ) = tubero_validate_request();
	if ( $errors ) {
		tubero_form_state(
			array(
				'status' => 'error',
				'errors' => $errors,
				'values' => $values,
			)
		);
		return;
	}

	if ( tubero_form_is_demo() ) {
		wp_safe_redirect( add_query_arg( 'tb_request', 'demo', $back ) . '#book', 303 );
		exit;
	}

	$sent = tubero_mail_request( $values );
	wp_safe_redirect( add_query_arg( 'tb_request', $sent ? 'sent' : 'failed', $back ) . '#book', 303 );
	exit;
}
add_action( 'template_redirect', 'tubero_handle_request' );

/**
 * Mail a validated request to the business.
 *
 * @param array $v Validated values.
 * @return bool
 */
function tubero_mail_request( $v ) {
	$jobs      = tubero_jobs();
	$urgencies = tubero_urgencies();
	$windows   = tubero_windows();
	$buildings = tubero_buildings();

	$lines = array(
		__( 'Name', 'tubero' ) . ': ' . $v['name'],
		__( 'Phone', 'tubero' ) . ': ' . $v['phone'],
		__( 'Email', 'tubero' ) . ': ' . ( $v['email'] ? $v['email'] : '—' ),
		__( 'ZIP', 'tubero' ) . ': ' . $v['zip'],
		__( 'Job', 'tubero' ) . ': ' . $jobs[ $v['job'] ],
		__( 'When', 'tubero' ) . ': ' . $urgencies[ $v['urgency'] ],
		__( 'Windows', 'tubero' ) . ': ' . ( $v['windows'] ? implode( ', ', array_map( static fn( $k ) => $windows[ $k ], $v['windows'] ) ) : '—' ),
		__( 'Building', 'tubero' ) . ': ' . ( $v['building'] ? $buildings[ $v['building'] ][0] : '—' ),
		__( 'Access', 'tubero' ) . ': ' . ( $v['access'] ? $v['access'] : '—' ),
		'',
		$v['message'] ? $v['message'] : __( '(no description)', 'tubero' ),
	);

	$headers = array();
	if ( $v['email'] ) {
		$headers[] = 'Reply-To: ' . $v['name'] . ' <' . $v['email'] . '>';
	}

	$to = sanitize_email( (string) get_theme_mod( 'tubero_form_to', get_option( 'admin_email' ) ) );
	/* translators: 1: job type, 2: ZIP code. */
	$subject = sprintf( __( 'Booking request: %1$s, %2$s', 'tubero' ), $jobs[ $v['job'] ], $v['zip'] );

	return (bool) wp_mail( $to, $subject, implode( "\n", $lines ), $headers );
}
