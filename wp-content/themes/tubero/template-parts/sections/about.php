<?php
/**
 * About: a letter from the (fictional) founder. The quiet section: one
 * centred column, no ornament except the signature, which is the page's
 * only italic.
 *
 * @package Tubero
 */

defined( 'ABSPATH' ) || exit;

$tubero_facts = array(
	array( '1998', __( 'Opened in Avondale', 'tubero' ) ),
	array( '14', __( 'Licensed plumbers', 'tubero' ) ),
	array( '9', __( 'Vans on the road', 'tubero' ) ),
	array( '3', __( 'Apprentices in training', 'tubero' ) ),
);
?>
<section class="tb-letter" id="about" aria-labelledby="tb-letter-title">
	<?php tubero_sheet_tag( 10, __( 'Founder', 'tubero' ) ); ?>
	<div class="tb-letter__col">
		<h2 class="tb-sr-only" id="tb-letter-title"><?php esc_html_e( 'About Tubero: a letter from the founder', 'tubero' ); ?></h2>

		<div class="tb-letter__top">
			<figure class="tb-letter__portrait">
				<svg viewBox="0 0 120 140" width="120" height="140" aria-hidden="true" focusable="false">
					<rect class="lp-bg" x="0.75" y="0.75" width="118.5" height="138.5"/>
					<path class="lp-ink" d="M16 140c2-26 14-38 30-42l14 8 14-8c16 4 28 16 30 42z"/>
					<path class="lp-paper" d="M46 98l14 22 14-22M60 120v20M86 116v24"/>
					<path class="lp-ink" d="M52 82h16v18H52z"/>
					<ellipse class="lp-ink" cx="60" cy="62" rx="17" ry="21"/>
					<ellipse class="lp-ink" cx="42.5" cy="64" rx="3.5" ry="6"/>
					<path class="lp-ink" d="M41 54c0-16 9-24 19-24s19 8 19 24z"/>
					<path class="lp-ink" d="M77 51h17v5H77z"/>
					<path class="lp-pencil" d="M38 47l-6 20"/>
				</svg>
				<figcaption><?php esc_html_e( 'Ray Kowalczyk, founder. Illustration of a fictional person.', 'tubero' ); ?></figcaption>
			</figure>
			<p class="tb-letter__date"><?php esc_html_e( 'Avondale, Chicago', 'tubero' ); ?><br><?php esc_html_e( 'From the shop on Belmont', 'tubero' ); ?></p>
		</div>

		<div class="tb-letter__body">
			<p class="tb-letter__hello"><?php esc_html_e( 'Dear neighbour,', 'tubero' ); ?></p>
			<p><?php esc_html_e( 'My grandfather plumbed two-flats in Avondale when the lead lines on sheet P–01 were new. My father kept one van running for twenty-two years. When I opened Tubero in 1998 I wrote three rules on the wall of the shop, and we still work to them.', 'tubero' ); ?></p>
			<p class="tb-letter__rules"><?php esc_html_e( 'Turn up when we said we would. Give one price before the work, and charge that price. Leave the basement cleaner than we found it.', 'tubero' ); ?></p>
			<p><?php esc_html_e( 'There are fourteen of us now, all licensed. Dana Reyes, who you’re more likely to meet than me, runs the vans. Theo Banks, our newest, starts the fourth year of his apprenticeship in January.', 'tubero' ); ?></p>
			<p><?php esc_html_e( 'If you call at 2 am, one of us answers. If you call at 2 pm to ask whether your pipe is lead, one of us answers that too, and nobody will try to sell you anything on the phone.', 'tubero' ); ?></p>
		</div>

		<p class="tb-letter__sign">
			<span class="tb-letter__sig">Ray Kowalczyk</span>
			<span class="tb-letter__role"><?php esc_html_e( 'Founder and master plumber', 'tubero' ); ?></span>
		</p>

		<dl class="tb-letter__facts">
			<?php foreach ( $tubero_facts as $tubero_f ) : ?>
				<div><dt><?php echo esc_html( $tubero_f[1] ); ?></dt><dd><?php echo esc_html( $tubero_f[0] ); ?></dd></div>
			<?php endforeach; ?>
		</dl>
		<p class="tb-letter__note"><?php esc_html_e( 'Tubero, its people and these figures are fictional.', 'tubero' ); ?></p>
	</div>
</section>
