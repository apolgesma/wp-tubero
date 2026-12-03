<?php
/**
 * Emergencies: the dark showpiece. The same section drawing at 2 am, water
 * on the basement floor, and what to do before the plumber arrives.
 *
 * @package Tubero
 */

defined( 'ABSPATH' ) || exit;

$tubero_steps = array(
	array( __( 'Shut the water off at the main.', 'tubero' ), __( 'It’s on the front wall of the basement, just after the meter. Turn it clockwise until it stops.', 'tubero' ) ),
	array( __( 'Stay out of water near power.', 'tubero' ), __( 'If water is near outlets or the furnace, stay on the stairs and tell us. Don’t reach for the breaker panel standing in it.', 'tubero' ) ),
	array( __( 'Stop using every drain.', 'tubero' ), __( 'No flushing, no washer, no dishwasher. Whatever goes down upstairs comes back up in the basement.', 'tubero' ) ),
	array( __( 'Photograph it, then lift what you can.', 'tubero' ), __( 'Your insurer will want the water line on the wall. We add our notes and photos to the invoice.', 'tubero' ) ),
);

/* Rain outside the building, deterministic so the markup never changes. */
$tubero_rain = '';
$tubero_seed = 7;
for ( $tubero_r = 0; $tubero_r < 34; $tubero_r++ ) {
	$tubero_seed  = ( $tubero_seed * 1103515245 + 12345 ) % 2147483648;
	$tubero_x     = 6 + ( $tubero_seed % 186 );
	$tubero_seed  = ( $tubero_seed * 1103515245 + 12345 ) % 2147483648;
	$tubero_y     = -40 + ( $tubero_seed % 220 );
	$tubero_rain .= sprintf( 'M%d %dl-5 16', $tubero_x, $tubero_y );
}

/* Basement stairs: ten risers from the floor to the first-floor slab. */
$tubero_stair = 'M560 470';
for ( $tubero_s = 0; $tubero_s < 10; $tubero_s++ ) {
	$tubero_stair .= 'v-28.6h14';
}
?>
<section class="tb-night" id="emergency" aria-labelledby="tb-night-title">
	<?php tubero_sheet_tag( 7, __( 'Emergencies', 'tubero' ) ); ?>
	<div class="tb-night__inner">
		<div class="tb-night__copy">
			<p class="tb-night__clock" aria-hidden="true">2:07 <span>am</span></p>
			<h2 class="tb-night__title" id="tb-night-title" data-tb-reveal><?php esc_html_e( 'When the basement floods at 2 am, call. Don’t book.', 'tubero' ); ?></h2>
			<p class="tb-night__lede"><?php esc_html_e( 'A licensed plumber is on call every night of the year. Tell us what you can see, and we’ll talk you through shutting things off while we drive.', 'tubero' ); ?></p>
			<a class="tb-night__phone" href="<?php echo esc_url( tubero_tel_url(), array( 'tel' ) ); ?>">
				<span class="tb-night__phone-note"><?php echo esc_html( tubero_opt( 'phone_note' ) ); ?></span>
				<span class="tb-night__phone-num"><?php echo esc_html( tubero_opt( 'phone' ) ); ?></span>
			</a>
			<p class="tb-night__stat"><?php esc_html_e( 'Average after-hours arrival last winter:', 'tubero' ); ?> <strong>52&nbsp;min</strong> <span class="tb-tag tb-tag--dark"><?php esc_html_e( 'Sample figure', 'tubero' ); ?></span></p>
		</div>

		<figure class="tb-night__fig">
			<svg class="tb-ndraw" viewBox="0 0 760 540" role="img" aria-labelledby="tb-ndraw-title" data-tb-night>
				<title id="tb-ndraw-title"><?php esc_html_e( 'Section drawing at night: water four inches deep on the basement floor, backing up through the floor drain, a flashlight pointed at the main shut-off on the front wall.', 'tubero' ); ?></title>
				<defs>
					<clipPath id="tb-nclip-out"><rect x="0" y="0" width="200" height="200"/></clipPath>
				</defs>
				<rect class="n-soil" x="0" y="200" width="760" height="340"/>
				<path class="n-line" d="M0 200H200"/>
				<!-- street lamp -->
				<polygon class="n-glow" points="104,74 40,200 168,200"/>
				<path class="n-line" d="M90 200V68h16"/>
				<rect class="n-lit" x="100" y="66" width="12" height="7"/>
				<g class="n-rain" clip-path="url(#tb-nclip-out)"><path d="<?php echo esc_attr( $tubero_rain ); ?>"/><path d="<?php echo esc_attr( $tubero_rain ); ?>" transform="translate(0 -220)"/></g>
				<!-- sewer under the street, full -->
				<circle class="n-poche" cx="110" cy="480" r="30"/>
				<circle class="n-water" cx="110" cy="480" r="22"/>
				<path class="n-pipe" d="M138 486L340 505"/>
				<!-- the lit first floor -->
				<rect class="n-room" x="224" y="0" width="492" height="160"/>
				<path class="n-ink" d="M300 160V96h36v64M560 160v-52h90v52M576 108v-14h58v14"/>
				<!-- walls and slabs -->
				<path class="n-poche" d="M200 0h24v60h-24zM200 140h24v344h-24zM716 0h24v484h-24zM200 160h540v24H200zM190 470h560v22H190z"/>
				<path class="n-glass" d="M206 60v80M212 60v80M218 60v80"/>
				<rect class="n-base" x="224" y="184" width="492" height="286"/>
				<!-- water service, meter and the main shut-off -->
				<path class="n-cold" d="M0 250H300M300 250V184"/>
				<rect class="n-fix" x="266" y="240" width="22" height="20"/>
				<path class="n-fix" d="M236 242l14 16v-16l-14 16z"/>
				<circle class="n-ring" cx="243" cy="250" r="15"/>
				<!-- water heater, floor drain -->
				<rect class="n-fix" x="410" y="372" width="44" height="98" rx="6"/>
				<path class="n-fix" d="M432 372v-30h40v-158"/>
				<path class="n-fix" d="M330 470h20M340 470v24"/>
				<!-- stairs, and someone on them with a flashlight -->
				<path class="n-fix" d="<?php echo esc_attr( $tubero_stair ); ?>"/>
				<path class="n-fix" d="M560 470L700 184"/>
				<polygon class="n-beam" points="604,326 252,230 252,276"/>
				<g class="n-person">
					<circle cx="616" cy="286" r="9"/>
					<path d="M604 300h22l3 44h-28z"/>
					<path d="M606 344h7v40h-7zM617 344h7v32h-7z"/>
					<path d="M606 304l-8 22 6 2 8-20z"/>
				</g>
				<!-- the water: 4 inches and rising -->
				<g class="n-flood" data-tb-flood>
					<path class="n-water" d="M224 420q20-6 40 0t40 0 40 0 40 0 40 0 40 0 40 0 40 0 40 0 40 0 40 0 40 0 12 0V470H224z"/>
					<path class="n-wave" d="M224 420q20-6 40 0t40 0 40 0 40 0 40 0 40 0 40 0 40 0 40 0 40 0 40 0 40 0 12 0"/>
				</g>
				<path class="n-up" d="M332 446l8-8 8 8M332 432l8-8 8 8"/>
				<!-- labels -->
				<text class="n-label" x="264" y="226"><?php esc_html_e( 'SHUT-OFF: TURN CLOCKWISE', 'tubero' ); ?></text>
				<text class="n-label" x="280" y="364"><?php esc_html_e( 'DRAIN BACKING UP', 'tubero' ); ?></text>
				<text class="n-label n-label--lit" x="232" y="408">▽ <?php esc_html_e( '+4″ AND RISING', 'tubero' ); ?></text>
			</svg>
			<figcaption class="tb-night__cap"><?php esc_html_e( 'Illustration · Section A–A at 2:07 am', 'tubero' ); ?></figcaption>
		</figure>

		<div class="tb-night__steps">
			<h3 class="tb-night__steps-title"><?php esc_html_e( 'Before we get there', 'tubero' ); ?></h3>
			<ol class="tb-night__list">
				<?php foreach ( $tubero_steps as $tubero_i => $tubero_step ) : ?>
					<li class="tb-night__step" data-tb-reveal>
						<span class="tb-night__n" aria-hidden="true"><?php echo esc_html( $tubero_i + 1 ); ?></span>
						<strong><?php echo esc_html( $tubero_step[0] ); ?></strong>
						<span><?php echo esc_html( $tubero_step[1] ); ?></span>
					</li>
				<?php endforeach; ?>
			</ol>
		</div>
	</div>
</section>
