<?php
/**
 * Services: an index of rows. Each row opens (native <details>, so it works
 * without JS) to show what's included, with links to book that job, to see
 * it in the story drawing and to its prices.
 *
 * @package Tubero
 */

defined( 'ABSPATH' ) || exit;

$tubero_services = tubero_services();
$tubero_prices   = tubero_price_list();
?>
<section class="tb-services" id="services" aria-labelledby="tb-services-title">
	<?php tubero_sheet_tag( 6, __( 'Services', 'tubero' ) ); ?>
	<div class="tb-services__head">
		<h2 class="tb-services__title" id="tb-services-title" data-tb-reveal><?php esc_html_e( 'What we’re called out for', 'tubero' ); ?></h2>
		<p class="tb-services__intro"><?php esc_html_e( 'Six kinds of work. The same habits on every one: a two-hour window, a flat price before we start, and a floor left cleaner than we found it.', 'tubero' ); ?></p>
	</div>

	<div class="tb-services__list">
		<?php
		foreach ( $tubero_services as $tubero_i => $tubero_svc ) :
			$tubero_job = $tubero_svc['job'];
			?>
			<details class="tb-svcrow" name="tb-services" data-tb-reveal>
				<summary class="tb-svcrow__sum">
					<span class="tb-svcrow__num" aria-hidden="true"><?php echo esc_html( sprintf( '%02d', $tubero_i + 1 ) ); ?></span>
					<h3 class="tb-svcrow__name"><?php echo esc_html( $tubero_svc['title'] ); ?></h3>
					<span class="tb-svcrow__summary"><?php echo esc_html( $tubero_svc['summary'] ); ?></span>
					<span class="tb-svcrow__time"><?php echo esc_html( $tubero_svc['turnaround'] ); ?></span>
					<span class="tb-svcrow__toggle" aria-hidden="true"></span>
				</summary>
				<div class="tb-svcrow__body">
					<?php if ( $tubero_svc['items'] ) : ?>
						<ul class="tb-svcrow__items">
							<?php foreach ( $tubero_svc['items'] as $tubero_item ) : ?>
								<li><?php echo esc_html( $tubero_item ); ?></li>
							<?php endforeach; ?>
						</ul>
					<?php endif; ?>
					<p class="tb-svcrow__links">
						<?php if ( 'emergency' === $tubero_job ) : ?>
							<a class="tb-svcrow__go" href="<?php echo esc_url( tubero_tel_url(), array( 'tel' ) ); ?>"><?php /* translators: %s: phone number. */ printf( esc_html__( 'Call %s, day or night', 'tubero' ), esc_html( tubero_opt( 'phone' ) ) ); ?></a>
							<a class="tb-svcrow__more" href="#emergency"><?php esc_html_e( 'What to do before we arrive', 'tubero' ); ?></a>
						<?php else : ?>
							<a class="tb-svcrow__go" href="#book" data-tb-job="<?php echo esc_attr( $tubero_job ); ?>"><?php /* translators: %s: service name, lower case. */ printf( esc_html__( 'Book: %s', 'tubero' ), esc_html( $tubero_svc['title'] ) ); ?> <span aria-hidden="true">→</span></a>
							<?php if ( isset( $tubero_prices[ $tubero_job ] ) ) : ?>
								<a class="tb-svcrow__more" href="#prices" data-tb-show-prices="<?php echo esc_attr( $tubero_job ); ?>"><?php esc_html_e( 'Prices', 'tubero' ); ?></a>
							<?php endif; ?>
							<?php if ( $tubero_svc['sheet'] >= 0 ) : ?>
								<a class="tb-svcrow__more" href="#tb-step-<?php echo (int) $tubero_svc['sheet']; ?>" data-tb-sheet="<?php echo (int) $tubero_svc['sheet']; ?>"><?php /* translators: %s: sheet number. */ printf( esc_html__( 'See it on sheet P–%s', 'tubero' ), esc_html( sprintf( '%02d', $tubero_svc['sheet'] ) ) ); ?></a>
							<?php endif; ?>
						<?php endif; ?>
					</p>
				</div>
			</details>
		<?php endforeach; ?>
	</div>
</section>
