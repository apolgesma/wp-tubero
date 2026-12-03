<?php
/**
 * Illustrated service-area map of Chicago's North and Northwest Sides.
 *
 * Not to scale and not a real map: a street grid in the same drawing
 * language. Grid: 800 address numbers to the mile, 0.1 units per number,
 * State St at x 520, Madison St at y 520.
 *
 * @package Tubero
 */

defined( 'ABSPATH' ) || exit;

$tubero_ns = array( // North–south streets: name => x.
	'Cicero'     => 40,
	'Pulaski'    => 120,
	'Kedzie'     => 200,
	'Western'    => 280,
	'Ashland'    => 360,
	'Halsted'    => 440,
);
$tubero_ew = array( // East–west streets: name => y.
	'Lawrence'    => 40,
	'Irving Park' => 120,
	'Belmont'     => 200,
	'Fullerton'   => 280,
	'North'       => 360,
	'Chicago'     => 440,
	'Madison'     => 520,
	'Roosevelt'   => 640,
);
$tubero_hoods = array(
	array( 'Portage Park', 62, 160 ),
	array( 'Albany Park', 160, 84, true ),
	array( 'Lincoln Sq.', 318, 84, true ),
	array( 'North Center', 322, 164, true ),
	array( 'Lakeview', 470, 164 ),
	array( 'Logan Square', 236, 252 ),
	array( 'Lincoln Park', 470, 316 ),
	array( 'Humboldt Park', 160, 404, true ),
	array( 'Wicker Park', 330, 400 ),
	array( 'West Town', 392, 480, true ),
);
?>
<svg class="tb-mapsvg" viewBox="0 0 900 680" preserveAspectRatio="xMinYMid slice" role="img" aria-labelledby="tb-map-title">
	<title id="tb-map-title"><?php esc_html_e( 'Illustrated map of the North and Northwest Sides of Chicago, showing the Tubero shop in Avondale and the usual service area from Lawrence Avenue south to Madison Street.', 'tubero' ); ?></title>
	<rect class="m-land" x="0" y="0" width="900" height="680"/>
	<path class="m-lake" d="M566 0L560 100 552 220 546 300 548 380 542 470 548 560 556 680H900V0z"/>
	<g class="m-streets">
		<?php foreach ( $tubero_ns as $tubero_x ) : ?>
			<path d="M<?php echo (int) $tubero_x; ?> 0V680"/>
		<?php endforeach; ?>
		<?php foreach ( $tubero_ew as $tubero_y ) : ?>
			<path d="M0 <?php echo (int) $tubero_y; ?>H<?php echo (int) ( $tubero_y < 300 ? 556 : 548 ); ?>"/>
		<?php endforeach; ?>
		<path class="m-diag" d="M470 500L320 360 200 262 176 200 76 120 20 64"/>
		<path class="m-diag" d="M500 360L440 280 360 200 280 40"/>
	</g>
	<path class="m-river" d="M556 505H515L470 480 440 420 410 360 360 300 300 240 250 196 220 120 200 40 192 0M515 505L505 600 470 680"/>
	<path class="m-area" d="M20 26H560L548 380 540 500 520 540H20Z"/>
	<g class="m-labels">
		<?php foreach ( $tubero_ns as $tubero_name => $tubero_x ) : ?>
			<text class="m-street" x="<?php echo (int) $tubero_x + 5; ?>" y="672" transform="rotate(-90 <?php echo (int) $tubero_x + 5; ?> 672)"><?php echo esc_html( strtoupper( $tubero_name ) ); ?></text>
		<?php endforeach; ?>
		<?php foreach ( $tubero_ew as $tubero_name => $tubero_y ) : ?>
			<text class="m-street" x="6" y="<?php echo (int) $tubero_y - 5; ?>"><?php echo esc_html( strtoupper( $tubero_name ) ); ?></text>
		<?php endforeach; ?>
		<?php foreach ( $tubero_hoods as $tubero_h ) : ?>
			<text class="m-hood<?php echo empty( $tubero_h[3] ) ? '' : ' m-hood--minor'; ?>" x="<?php echo (int) $tubero_h[1]; ?>" y="<?php echo (int) $tubero_h[2]; ?>"><?php echo esc_html( $tubero_h[0] ); ?></text>
		<?php endforeach; ?>
		<text class="m-lake-label" x="616" y="230" transform="rotate(90 616 230)"><?php esc_html_e( 'LAKE MICHIGAN', 'tubero' ); ?></text>
		<text class="m-area-label" x="30" y="560"><?php esc_html_e( 'Two-hour windows inside the dashed line', 'tubero' ); ?></text>
	</g>
	<g class="m-shop">
		<circle class="m-shop-ring" cx="196" cy="200" r="22"/>
		<circle class="m-shop-dot" cx="196" cy="200" r="7"/>
		<text class="m-shop-label" x="226" y="196"><?php esc_html_e( 'TUBERO', 'tubero' ); ?></text>
		<text class="m-shop-sub" x="226" y="216"><?php esc_html_e( 'Avondale shop', 'tubero' ); ?></text>
	</g>
	<g class="m-scale">
		<path d="M576 640h80M576 634v12M616 637v6M656 634v12"/>
		<text x="576" y="626"><?php esc_html_e( '1 MILE', 'tubero' ); ?></text>
	</g>
	<g class="m-north">
		<path d="M640 82V40l-10 18M640 40l10 18"/>
		<text x="640" y="104">N</text>
	</g>
</svg>
