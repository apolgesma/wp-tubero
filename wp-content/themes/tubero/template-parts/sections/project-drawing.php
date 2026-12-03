<?php
/**
 * One project drawing, before or after.
 *
 * Expects $args['id'] (lead, flood, stack) and $args['state'] (before,
 * after). Numbered markers match the legend lists in work.php.
 *
 * @package Tubero
 */

defined( 'ABSPATH' ) || exit;

$tubero_id    = isset( $args['id'] ) ? $args['id'] : 'lead';
$tubero_after = isset( $args['state'] ) && 'after' === $args['state'];

$tubero_mark = static function ( $x, $y, $n ) {
	printf( '<g class="pd-mark"><circle cx="%1$d" cy="%2$d" r="14"/><text x="%1$d" y="%2$d">%3$d</text></g>', (int) $x, (int) $y, (int) $n );
};
$tubero_valve = static function ( $x, $y, $class ) {
	printf( '<path class="%3$s" d="M%1$d %2$dm-9 -8l18 16v-16l-18 16z"/>', (int) $x, (int) $y, esc_attr( $class ) );
};
?>
<svg class="tb-pd" viewBox="0 0 640 400" aria-hidden="true" focusable="false">
	<?php if ( 'lead' === $tubero_id ) : ?>
		<rect class="pd-soil" x="0" y="120" width="640" height="280"/>
		<rect class="pd-room" x="424" y="56" width="216" height="274"/>
		<path class="pd-line" d="M0 120H400M150 112h100v8H150z"/>
		<path class="pd-poche" d="M400 0h24v346h-24zM400 40h240v16H400zM400 330h240v16H400z"/>
		<circle class="pd-main" cx="60" cy="300" r="24"/>
		<text class="pd-note" x="16" y="108"><?php esc_html_e( 'PARKWAY', 'tubero' ); ?></text>
		<text class="pd-note" x="440" y="84"><?php esc_html_e( 'BASEMENT', 'tubero' ); ?></text>
		<text class="pd-note" x="16" y="356"><?php esc_html_e( 'WATER MAIN', 'tubero' ); ?></text>
		<path class="pd-thin" d="M226 120v150M234 120v150M222 120h16"/>
		<?php if ( ! $tubero_after ) : ?>
			<path class="pd-lead" d="M84 298c16-26 34 6 52-14L400 252H458"/>
			<?php $tubero_valve( 448, 252, 'pd-rustfix' ); ?>
			<rect class="pd-fix" x="470" y="240" width="30" height="24"/>
			<path class="pd-galv" d="M500 252h30V56"/>
			<circle class="pd-rust" cx="448" cy="262" r="3"/><circle class="pd-rust" cx="455" cy="266" r="2"/>
			<?php
			$tubero_mark( 130, 258, 1 );
			$tubero_mark( 485, 214, 2 );
			$tubero_mark( 448, 296, 3 );
			?>
		<?php else : ?>
			<path class="pd-trench" d="M96 120V312H396V120"/>
			<path class="pd-cu" d="M84 298L400 252H540V56"/>
			<?php $tubero_valve( 446, 252, 'pd-cufix' ); ?>
			<rect class="pd-fix" x="466" y="240" width="30" height="24"/>
			<?php $tubero_valve( 516, 252, 'pd-cufix' ); ?>
			<?php
			$tubero_mark( 250, 236, 1 );
			$tubero_mark( 482, 214, 2 );
			$tubero_mark( 250, 150, 3 );
			?>
		<?php endif; ?>

	<?php elseif ( 'flood' === $tubero_id ) : ?>
		<rect class="pd-soil" x="0" y="100" width="640" height="300"/>
		<rect class="pd-room" x="140" y="36" width="460" height="274"/>
		<path class="pd-line" d="M0 100H120"/>
		<path class="pd-poche" d="M120 20h20v310h-20zM600 20h20v310h-20zM120 20h500v16H120zM120 310h360v18H120zM530 310h90v18h-90z"/>
		<rect class="pd-pit" x="480" y="310" width="50" height="70"/>
		<circle class="pd-sewer" cx="50" cy="362" r="30"/>
		<text class="pd-note" x="160" y="62"><?php esc_html_e( 'GARDEN UNIT', 'tubero' ); ?></text>
		<text class="pd-note" x="12" y="312"><?php esc_html_e( 'SEWER', 'tubero' ); ?></text>
		<path class="pd-ci" d="M560 36V340H140L78 356M300 312V340"/>
		<path class="pd-thin" d="M290 310h20"/>
		<?php if ( ! $tubero_after ) : ?>
			<path class="pd-water" d="M140 282q15-5 30 0t30 0 30 0 30 0 30 0 30 0 30 0 30 0 30 0 30 0 30 0 30 0 30 0 30 0 30 0 10 0V310H140z"/>
			<path class="pd-fix" d="M360 262h50v48h-50zM414 276h36v34h-36z"/>
			<path class="pd-arrow" d="M292 300l8-8 8 8M292 288l8-8 8 8"/>
			<?php
			$tubero_mark( 240, 362, 1 );
			$tubero_mark( 220, 252, 2 );
			$tubero_mark( 505, 352, 3 );
			?>
		<?php else : ?>
			<path class="pd-fix" d="M186 330h28v20h-28zM190 348l20-16"/>
			<path class="pd-cover" d="M186 310h28v18h-28z"/>
			<path class="pd-fix" d="M360 200h90v4h-90zM364 160h40v40h-40zM410 172h32v28h-32z"/>
			<rect class="pd-fix" x="494" y="350" width="22" height="26"/>
			<path class="pd-cu" d="M505 350V80H600"/>
			<rect class="pd-fix" x="546" y="280" width="30" height="30"/>
			<?php
			$tubero_mark( 200, 288, 1 );
			$tubero_mark( 300, 280, 2 );
			$tubero_mark( 561, 252, 3 );
			?>
		<?php endif; ?>

	<?php else : ?>
		<rect class="pd-room" x="0" y="14" width="640" height="276"/>
		<rect class="pd-room pd-room--below" x="0" y="322" width="640" height="78"/>
		<path class="pd-poche" d="M0 0h640v14H0zM0 290h640v18H0z"/>
		<path class="pd-thin" d="M236 14v276M304 14v276"/>
		<text class="pd-note" x="460" y="60"><?php esc_html_e( '2ND-FLOOR BATH', 'tubero' ); ?></text>
		<text class="pd-note" x="460" y="370"><?php esc_html_e( 'UNIT BELOW', 'tubero' ); ?></text>
		<path class="pd-fix" d="M380 190h20v60h-20zM336 250h64v8c0 18-14 32-32 32h-16zM450 230h170v60H450z"/>
		<?php if ( ! $tubero_after ) : ?>
			<path class="pd-line" d="M0 322h200q70 14 140 0h300"/>
			<ellipse class="pd-stain" cx="270" cy="332" rx="62" ry="8"/>
			<rect class="pd-poche" x="260" y="0" width="20" height="400"/>
			<path class="pd-crack" d="M270 120l-4 12 6 10-5 14 5 12-4 14 4 16"/>
			<path class="pd-drip" d="M281 150v40M285 168v34M281 214v30"/>
			<path class="pd-galv" d="M318 400V230H382"/>
			<circle class="pd-rust" cx="318" cy="230" r="4"/><circle class="pd-rust" cx="324" cy="236" r="2.5"/>
			<?php
			$tubero_mark( 212, 160, 1 );
			$tubero_mark( 340, 206, 2 );
			$tubero_mark( 170, 352, 3 );
			?>
		<?php else : ?>
			<path class="pd-line" d="M0 322H640"/>
			<path class="pd-cover" d="M232 60h76v200h-76zM210 322h120"/>
			<rect class="pd-pvc" x="262" y="0" width="16" height="400"/>
			<path class="pd-fix" d="M258 96h24v10h-24zM258 296h24v10h-24z"/>
			<path class="pd-cu" d="M318 400V230H382"/>
			<?php $tubero_valve( 354, 230, 'pd-cufix' ); ?>
			<?php
			$tubero_mark( 212, 160, 1 );
			$tubero_mark( 354, 204, 2 );
			$tubero_mark( 170, 352, 3 );
			?>
		<?php endif; ?>
	<?php endif; ?>
</svg>
