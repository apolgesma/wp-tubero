<?php
/**
 * Why choose us: four promises, each keyed to the line of a sample work
 * order that proves it. Hovering a promise marks its line (CSS only).
 *
 * @package Tubero
 */

defined( 'ABSPATH' ) || exit;

$tubero_promises = array(
	array( '2 h', __( 'A two-hour window, kept.', 'tubero' ), __( 'Your plumber texts when they set off. If we miss the window, the call-out is free.', 'tubero' ) ),
	array( '$0', __( 'Between the quote and the invoice.', 'tubero' ), __( 'The price is fixed before any tools come out. If we find something else, we stop and ask first.', 'tubero' ) ),
	array( '9/10', __( 'Jobs finished on the first visit.', 'tubero' ), __( 'Each van carries the valves, fittings and heaters Chicago houses need most. (Sample figure.)', 'tubero' ) ),
	array( '2 yr', __( 'Labour guarantee, in writing.', 'tubero' ), __( 'Printed on the invoice. If our repair fails, we come back and fix it for free.', 'tubero' ) ),
);
?>
<section class="tb-why" id="why" aria-labelledby="tb-why-title">
	<?php tubero_sheet_tag( 8, __( 'Guarantees', 'tubero' ) ); ?>
	<div class="tb-why__inner">
		<figure class="tb-ticket" aria-labelledby="tb-ticket-cap">
			<div class="tb-ticket__paper">
				<p class="tb-ticket__head"><span class="tb-ticket__firm"><?php tubero_mark(); ?> <?php echo esc_html( get_bloginfo( 'name' ) ); ?></span><span><?php esc_html_e( 'Work order', 'tubero' ); ?> № 26-1187</span></p>
				<dl class="tb-ticket__rows">
					<div class="tb-ticket__row" data-k="1"><dt><?php esc_html_e( 'Window', 'tubero' ); ?></dt><dd><?php esc_html_e( 'Tue 14 Oct, 10–12', 'tubero' ); ?> <i class="tb-ticket__k" aria-hidden="true">1</i></dd></div>
					<div class="tb-ticket__row" data-k="1"><dt><?php esc_html_e( 'Arrived', 'tubero' ); ?></dt><dd>10:41 am</dd></div>
					<div class="tb-ticket__row"><dt><?php esc_html_e( 'Where', 'tubero' ); ?></dt><dd><?php esc_html_e( 'Portage Park, 60634', 'tubero' ); ?></dd></div>
					<div class="tb-ticket__row"><dt><?php esc_html_e( 'Job', 'tubero' ); ?></dt><dd><?php esc_html_e( 'Replace 40 gal gas water heater; haul old tank', 'tubero' ); ?></dd></div>
					<div class="tb-ticket__row" data-k="2"><dt><?php esc_html_e( 'Quoted', 'tubero' ); ?></dt><dd>$1,650.00 <?php esc_html_e( 'flat', 'tubero' ); ?> <i class="tb-ticket__k" aria-hidden="true">2</i></dd></div>
					<div class="tb-ticket__row" data-k="2"><dt><?php esc_html_e( 'Invoiced', 'tubero' ); ?></dt><dd>$1,650.00</dd></div>
					<div class="tb-ticket__row" data-k="3"><dt><?php esc_html_e( 'Parts', 'tubero' ); ?></dt><dd><?php esc_html_e( 'From van stock · finished 1st visit', 'tubero' ); ?> <i class="tb-ticket__k" aria-hidden="true">3</i></dd></div>
					<div class="tb-ticket__row" data-k="4"><dt><?php esc_html_e( 'Warranty', 'tubero' ); ?></dt><dd><?php esc_html_e( 'Labour 2 yr · tank 6 yr', 'tubero' ); ?> <i class="tb-ticket__k" aria-hidden="true">4</i></dd></div>
					<div class="tb-ticket__row"><dt><?php esc_html_e( 'Plumber', 'tubero' ); ?></dt><dd>Dana Reyes</dd></div>
				</dl>
				<p class="tb-ticket__stamp" aria-hidden="true"><?php esc_html_e( 'Paid · matches quote', 'tubero' ); ?></p>
			</div>
			<figcaption class="tb-ticket__cap" id="tb-ticket-cap"><?php esc_html_e( 'A sample work order. The customer, address and numbers are illustrations.', 'tubero' ); ?></figcaption>
		</figure>

		<div class="tb-why__copy">
			<h2 class="tb-why__title" id="tb-why-title" data-tb-reveal><?php esc_html_e( 'Four things you can hold us to.', 'tubero' ); ?></h2>
			<ol class="tb-promises">
				<?php foreach ( $tubero_promises as $tubero_i => $tubero_p ) : ?>
					<li class="tb-promise" data-k="<?php echo (int) $tubero_i + 1; ?>">
						<span class="tb-promise__k" aria-hidden="true"><?php echo (int) $tubero_i + 1; ?></span>
						<span class="tb-promise__fig"><?php echo esc_html( $tubero_p[0] ); ?></span>
						<span class="tb-promise__text"><strong><?php echo esc_html( $tubero_p[1] ); ?></strong> <?php echo esc_html( $tubero_p[2] ); ?></span>
					</li>
				<?php endforeach; ?>
			</ol>
		</div>
	</div>
</section>
