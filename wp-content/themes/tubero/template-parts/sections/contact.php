<?php
/**
 * Booking: the request form (the page's main conversion), the shop's
 * details and the service-area map.
 *
 * The form works without JS (server-side validation in inc/form.php). With
 * JS it validates as you go; in demo mode it never leaves the browser.
 *
 * @package Tubero
 */

defined( 'ABSPATH' ) || exit;

$tubero_state  = tubero_form_state();
$tubero_errors = $tubero_state['errors'];
$tubero_values = wp_parse_args(
	$tubero_state['values'],
	array(
		'name'     => '',
		'phone'    => '',
		'email'    => '',
		'zip'      => '',
		'job'      => '',
		'urgency'  => '',
		'message'  => '',
		'building' => '',
		'access'   => '',
		'windows'  => array(),
	)
);
$tubero_demo   = tubero_form_is_demo();

/**
 * Attributes tying a field to its hint and error.
 *
 * @param string $key  Field key.
 * @param bool   $hint Whether the field has a hint.
 */
$tubero_aria = static function ( $key, $hint = false ) use ( $tubero_errors ) {
	$ids = array();
	if ( $hint ) {
		$ids[] = 'tb-hint-' . $key;
	}
	$ids[] = 'tb-err-' . $key;
	echo ' aria-describedby="' . esc_attr( implode( ' ', $ids ) ) . '"';
	if ( isset( $tubero_errors[ $key ] ) ) {
		echo ' aria-invalid="true"';
	}
};

/**
 * The error slot for a field (always present, filled by server or JS).
 *
 * @param string $key Field key.
 */
$tubero_err = static function ( $key ) use ( $tubero_errors ) {
	printf(
		'<p class="tb-field__error" id="tb-err-%1$s" data-tb-error="%1$s">%2$s</p>',
		esc_attr( $key ),
		isset( $tubero_errors[ $key ] ) ? esc_html( $tubero_errors[ $key ] ) : ''
	);
};

$tubero_status_text = array(
	'demo'   => array( __( 'That would have worked.', 'tubero' ), __( 'This is a demo: your request passed every check, but it was not sent to anyone and nothing was stored. In a real Tubero site, a plumber would call you back within the hour.', 'tubero' ) ),
	'sent'   => array( __( 'Request received.', 'tubero' ), __( 'We’ll call you within the hour, 7 am to 7 pm, to confirm your window. For an emergency, call us now.', 'tubero' ) ),
	'failed' => array( __( 'Your request didn’t go through.', 'tubero' ), __( 'Our mail server didn’t accept it. Please call us instead; nothing you typed was kept.', 'tubero' ) ),
);
?>
<section class="tb-book" id="book" aria-labelledby="tb-book-title">
	<?php tubero_sheet_tag( 14, __( 'Booking', 'tubero' ) ); ?>
	<div class="tb-book__inner">
		<div class="tb-book__main">
			<h2 class="tb-book__title" id="tb-book-title" data-tb-reveal><?php /* translators: %s: "two-hour", kept on one line. */ printf( esc_html__( 'Book a %s window', 'tubero' ), '<span class="tb-nowrap">' . esc_html__( 'two-hour', 'tubero' ) . '</span>' ); ?></h2>
			<p class="tb-book__next"><?php esc_html_e( 'Next open window:', 'tubero' ); ?> <strong><?php echo esc_html( tubero_opt( 'next_slot' ) ); ?></strong> <span class="tb-tag"><?php esc_html_e( 'Sample slot', 'tubero' ); ?></span></p>

			<div class="tb-form-wrap">
				<?php if ( isset( $tubero_status_text[ $tubero_state['status'] ] ) ) : ?>
					<div class="tb-form__done tb-form__done--<?php echo esc_attr( $tubero_state['status'] ); ?>" role="status" tabindex="-1" data-tb-done>
						<p class="tb-form__done-title"><?php echo esc_html( $tubero_status_text[ $tubero_state['status'] ][0] ); ?></p>
						<p><?php echo esc_html( $tubero_status_text[ $tubero_state['status'] ][1] ); ?></p>
						<p><a href="<?php echo esc_url( home_url( '/' ) ); ?>#book"><?php esc_html_e( 'Start a new request', 'tubero' ); ?></a></p>
					</div>
				<?php endif; ?>

				<div class="tb-form__done tb-form__done--demo" role="status" tabindex="-1" data-tb-demo-done hidden>
					<p class="tb-form__done-title"><?php echo esc_html( $tubero_status_text['demo'][0] ); ?></p>
					<p><?php esc_html_e( 'This is a demo: your request passed every check, but it was not sent anywhere and nothing was stored. Here is what Tubero would have received:', 'tubero' ); ?></p>
					<dl class="tb-form__summary" data-tb-summary></dl>
					<p><button class="tb-linkbtn" type="button" data-tb-again><?php esc_html_e( 'Edit the request', 'tubero' ); ?></button></p>
				</div>

				<form class="tb-form" method="post" action="<?php echo esc_url( home_url( '/' ) ); ?>#book" novalidate data-tb-form data-tb-messages="<?php echo esc_attr( wp_json_encode( tubero_form_messages() ) ); ?>" data-demo="<?php echo $tubero_demo ? '1' : '0'; ?>"<?php echo isset( $tubero_status_text[ $tubero_state['status'] ] ) ? ' hidden' : ''; ?>>
					<input type="hidden" name="tb_action" value="request">
					<?php wp_nonce_field( 'tubero_request', '_tbnonce', false ); ?>

					<?php if ( $tubero_demo ) : ?>
						<p class="tb-form__demo"><strong><?php esc_html_e( 'Demo form.', 'tubero' ); ?></strong> <?php esc_html_e( 'It checks what you type, but nothing is sent or stored.', 'tubero' ); ?></p>
					<?php endif; ?>

					<div class="tb-form__errors" role="alert" tabindex="-1" data-tb-errors<?php echo $tubero_errors ? '' : ' hidden'; ?>>
						<?php if ( $tubero_errors ) : ?>
							<p><?php echo esc_html( tubero_form_messages()['summary'] ); ?></p>
							<ul>
								<?php foreach ( $tubero_errors as $tubero_key => $tubero_msg ) : ?>
									<li><?php if ( 'form' === $tubero_key ) : ?><?php echo esc_html( $tubero_msg ); ?><?php else : ?><a href="#tb-f-<?php echo esc_attr( $tubero_key ); ?>"><?php echo esc_html( $tubero_msg ); ?></a><?php endif; ?></li>
								<?php endforeach; ?>
							</ul>
						<?php endif; ?>
					</div>

					<fieldset class="tb-form__set">
						<legend class="tb-form__legend"><span aria-hidden="true">1</span> <?php esc_html_e( 'Who we’re calling', 'tubero' ); ?></legend>
						<div class="tb-form__grid">
							<div class="tb-field">
								<label class="tb-field__label" for="tb-f-name"><?php esc_html_e( 'Your name', 'tubero' ); ?></label>
								<input class="tb-input" id="tb-f-name" name="tb_name" type="text" autocomplete="name" required minlength="2" maxlength="80" value="<?php echo esc_attr( $tubero_values['name'] ); ?>"<?php $tubero_aria( 'name' ); ?>>
								<?php $tubero_err( 'name' ); ?>
							</div>
							<div class="tb-field">
								<label class="tb-field__label" for="tb-f-phone"><?php esc_html_e( 'Phone', 'tubero' ); ?></label>
								<input class="tb-input" id="tb-f-phone" name="tb_phone" type="tel" autocomplete="tel" inputmode="tel" required value="<?php echo esc_attr( $tubero_values['phone'] ); ?>"<?php $tubero_aria( 'phone', true ); ?>>
								<p class="tb-field__hint" id="tb-hint-phone"><?php esc_html_e( 'We call to confirm the window.', 'tubero' ); ?></p>
								<?php $tubero_err( 'phone' ); ?>
							</div>
							<div class="tb-field">
								<label class="tb-field__label" for="tb-f-email"><?php esc_html_e( 'Email', 'tubero' ); ?> <span class="tb-field__opt"><?php esc_html_e( 'optional', 'tubero' ); ?></span></label>
								<input class="tb-input" id="tb-f-email" name="tb_email" type="email" autocomplete="email" value="<?php echo esc_attr( $tubero_values['email'] ); ?>"<?php $tubero_aria( 'email', true ); ?>>
								<p class="tb-field__hint" id="tb-hint-email"><?php esc_html_e( 'For the quote and invoice.', 'tubero' ); ?></p>
								<?php $tubero_err( 'email' ); ?>
							</div>
							<div class="tb-field">
								<label class="tb-field__label" for="tb-f-zip"><?php esc_html_e( 'ZIP code of the property', 'tubero' ); ?></label>
								<input class="tb-input tb-input--short" id="tb-f-zip" name="tb_zip" type="text" autocomplete="postal-code" inputmode="numeric" required maxlength="5" pattern="[0-9]{5}" value="<?php echo esc_attr( $tubero_values['zip'] ); ?>"<?php $tubero_aria( 'zip' ); ?>>
								<?php $tubero_err( 'zip' ); ?>
							</div>
						</div>
					</fieldset>

					<fieldset class="tb-form__set">
						<legend class="tb-form__legend"><span aria-hidden="true">2</span> <?php esc_html_e( 'What’s wrong', 'tubero' ); ?></legend>
						<div class="tb-field">
							<label class="tb-field__label" for="tb-f-job"><?php esc_html_e( 'The visit is for', 'tubero' ); ?></label>
							<select class="tb-select" id="tb-f-job" name="tb_job" required<?php $tubero_aria( 'job' ); ?>>
								<option value=""><?php esc_html_e( 'Choose one', 'tubero' ); ?></option>
								<?php foreach ( tubero_jobs() as $tubero_key => $tubero_label ) : ?>
									<option value="<?php echo esc_attr( $tubero_key ); ?>"<?php selected( $tubero_values['job'], $tubero_key ); ?>><?php echo esc_html( $tubero_label ); ?></option>
								<?php endforeach; ?>
							</select>
							<?php $tubero_err( 'job' ); ?>
							<p class="tb-field__warn" data-tb-emergency-note hidden><?php esc_html_e( 'For water you can’t stop, don’t wait for a call back:', 'tubero' ); ?> <a href="<?php echo esc_url( tubero_tel_url(), array( 'tel' ) ); ?>"><?php echo esc_html( tubero_opt( 'phone' ) ); ?></a></p>
						</div>
						<div class="tb-field">
							<label class="tb-field__label" for="tb-f-message"><?php esc_html_e( 'What you can see, hear or smell', 'tubero' ); ?> <span class="tb-field__opt"><?php esc_html_e( 'optional', 'tubero' ); ?></span></label>
							<textarea class="tb-input tb-input--area" id="tb-f-message" name="tb_message" rows="4" maxlength="2000"<?php $tubero_aria( 'message', true ); ?>><?php echo esc_textarea( $tubero_values['message'] ); ?></textarea>
							<p class="tb-field__hint" id="tb-hint-message"><?php esc_html_e( 'Photos can come later, by text.', 'tubero' ); ?></p>
							<?php $tubero_err( 'message' ); ?>
						</div>
					</fieldset>

					<fieldset class="tb-form__set">
						<legend class="tb-form__legend"><span aria-hidden="true">3</span> <?php esc_html_e( 'When', 'tubero' ); ?></legend>
						<div class="tb-field" id="tb-f-urgency" tabindex="-1" role="radiogroup" aria-labelledby="tb-urgency-label"<?php $tubero_aria( 'urgency' ); ?>>
							<p class="tb-field__label" id="tb-urgency-label"><?php esc_html_e( 'How soon', 'tubero' ); ?></p>
							<div class="tb-chips">
								<?php foreach ( tubero_urgencies() as $tubero_key => $tubero_label ) : ?>
									<label class="tb-chip"><input type="radio" name="tb_urgency" value="<?php echo esc_attr( $tubero_key ); ?>" required<?php checked( $tubero_values['urgency'], $tubero_key ); ?>><span><?php echo esc_html( $tubero_label ); ?></span></label>
								<?php endforeach; ?>
							</div>
							<?php $tubero_err( 'urgency' ); ?>
						</div>
						<div class="tb-field" role="group" aria-labelledby="tb-windows-label">
							<p class="tb-field__label" id="tb-windows-label"><?php esc_html_e( 'Windows that suit you', 'tubero' ); ?> <span class="tb-field__opt"><?php esc_html_e( 'optional, pick any', 'tubero' ); ?></span></p>
							<div class="tb-chips tb-chips--row">
								<?php foreach ( tubero_windows() as $tubero_key => $tubero_label ) : ?>
									<label class="tb-chip"><input type="checkbox" name="tb_windows[]" value="<?php echo esc_attr( $tubero_key ); ?>"<?php checked( in_array( $tubero_key, (array) $tubero_values['windows'], true ) ); ?>><span><?php echo esc_html( $tubero_label ); ?></span></label>
								<?php endforeach; ?>
							</div>
						</div>
					</fieldset>

					<details class="tb-form__more"<?php echo ( $tubero_values['building'] || $tubero_values['access'] ) ? ' open' : ''; ?>>
						<summary><?php esc_html_e( 'About the building', 'tubero' ); ?> <span class="tb-field__opt"><?php esc_html_e( 'optional', 'tubero' ); ?></span></summary>
						<div class="tb-form__grid">
							<div class="tb-field">
								<label class="tb-field__label" for="tb-f-building"><?php esc_html_e( 'Building type', 'tubero' ); ?></label>
								<select class="tb-select" id="tb-f-building" name="tb_building">
									<option value=""><?php esc_html_e( 'Not sure / skip', 'tubero' ); ?></option>
									<?php foreach ( tubero_buildings() as $tubero_key => $tubero_b ) : ?>
										<option value="<?php echo esc_attr( $tubero_key ); ?>"<?php selected( $tubero_values['building'], $tubero_key ); ?>><?php echo esc_html( $tubero_b[0] ); ?></option>
									<?php endforeach; ?>
								</select>
							</div>
							<div class="tb-field">
								<label class="tb-field__label" for="tb-f-access"><?php esc_html_e( 'Parking, gate code, pets', 'tubero' ); ?></label>
								<input class="tb-input" id="tb-f-access" name="tb_access" type="text" maxlength="300" value="<?php echo esc_attr( $tubero_values['access'] ); ?>">
							</div>
						</div>
					</details>

					<p class="tb-hp" aria-hidden="true">
						<label for="tb-f-website"><?php esc_html_e( 'Leave this empty', 'tubero' ); ?></label>
						<input id="tb-f-website" name="tb_website" type="text" tabindex="-1" autocomplete="off" value="">
					</p>

					<div class="tb-form__send">
						<button class="tb-btn tb-btn--book tb-form__submit" type="submit"><?php esc_html_e( 'Send booking request', 'tubero' ); ?></button>
						<p class="tb-form__small">
							<?php if ( $tubero_demo ) : ?>
								<?php esc_html_e( 'Demo: nothing is sent or stored.', 'tubero' ); ?>
							<?php else : ?>
								<?php esc_html_e( 'We use your details only to arrange this visit.', 'tubero' ); ?>
							<?php endif; ?>
						</p>
					</div>
				</form>
			</div>
		</div>

		<aside class="tb-book__side" aria-label="<?php esc_attr_e( 'The shop', 'tubero' ); ?>">
			<figure class="tb-map">
				<div class="tb-map__frame"><?php get_template_part( 'template-parts/sections/map' ); ?></div>
				<figcaption class="tb-map__cap"><?php esc_html_e( 'Illustrated map, not to scale. The shop address is a sample.', 'tubero' ); ?></figcaption>
			</figure>
			<dl class="tb-shop">
				<div><dt><?php esc_html_e( 'Call', 'tubero' ); ?></dt><dd><a href="<?php echo esc_url( tubero_tel_url(), array( 'tel' ) ); ?>"><?php echo esc_html( tubero_opt( 'phone' ) ); ?></a> · <?php echo esc_html( tubero_opt( 'phone_note' ) ); ?></dd></div>
				<div><dt><?php esc_html_e( 'Hours', 'tubero' ); ?></dt><dd><?php echo esc_html( tubero_opt( 'hours' ) ); ?></dd></div>
				<div><dt><?php esc_html_e( 'Shop', 'tubero' ); ?></dt><dd><?php echo esc_html( tubero_opt( 'address' ) ); ?></dd></div>
				<div><dt><?php esc_html_e( 'Email', 'tubero' ); ?></dt><dd><a href="mailto:<?php echo esc_attr( antispambot( tubero_opt( 'email' ) ) ); ?>"><?php echo esc_html( antispambot( tubero_opt( 'email' ) ) ); ?></a></dd></div>
			</dl>
		</aside>
	</div>
</section>
