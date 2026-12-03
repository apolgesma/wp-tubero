<?php
/**
 * Prices: a price sheet with dotted leaders, grouped by trade, and an
 * estimator that uses the same numbers.
 *
 * Without JS every group is listed and the estimator (which needs JS) is
 * not shown. With JS the groups become tabs (a swiping row on phones).
 *
 * @package Tubero
 */

defined( 'ABSPATH' ) || exit;

$tubero_groups    = tubero_price_list();
$tubero_fees      = tubero_timing_fees();
$tubero_buildings = tubero_buildings();

/**
 * Price text for an item: "$189" (fixed) or "$165–$240".
 *
 * @param array $item [ name, low, high ].
 * @return string
 */
$tubero_price_text = static function ( $item ) {
	return $item[2] ? tubero_money( $item[1] ) . '–' . tubero_money( $item[2] ) : tubero_money( $item[1] );
};

$tubero_first_key  = array_key_first( $tubero_groups );
$tubero_first_item = $tubero_groups[ $tubero_first_key ]['items'][0];
?>
<section class="tb-prices" id="prices" aria-labelledby="tb-prices-title">
	<?php tubero_sheet_tag( 12, __( 'Prices', 'tubero' ) ); ?>
	<div class="tb-prices__head">
		<h2 class="tb-prices__title" id="tb-prices-title" data-tb-reveal><?php esc_html_e( 'Prices, before you ask', 'tubero' ); ?></h2>
		<p class="tb-prices__intro"><?php esc_html_e( 'Ranges cover the usual differences between houses. On site we give you one flat number, and that’s the number you pay.', 'tubero' ); ?> <span class="tb-tag"><?php esc_html_e( 'Sample prices', 'tubero' ); ?></span></p>
	</div>

	<div class="tb-prices__body">
		<div class="tb-prices__sheet">
			<div class="tb-tabs tb-prices__tabs tb-js-only" role="tablist" aria-label="<?php esc_attr_e( 'Price groups', 'tubero' ); ?>" data-tb-tabs="prices">
				<?php
				$tubero_n = 0;
				foreach ( $tubero_groups as $tubero_key => $tubero_g ) :
					?>
					<button class="tb-tabs__tab" type="button" role="tab" id="tb-prices-tab-<?php echo esc_attr( $tubero_key ); ?>" aria-controls="tb-prices-<?php echo esc_attr( $tubero_key ); ?>" aria-selected="<?php echo 0 === $tubero_n ? 'true' : 'false'; ?>"<?php echo 0 === $tubero_n ? '' : ' tabindex="-1"'; ?> data-tb-key="<?php echo esc_attr( $tubero_key ); ?>"><?php echo esc_html( $tubero_g['name'] ); ?></button>
					<?php
					++$tubero_n;
				endforeach;
				?>
			</div>

			<div class="tb-prices__groups">
			<?php foreach ( $tubero_groups as $tubero_key => $tubero_g ) : ?>
				<div class="tb-prices__group" id="tb-prices-<?php echo esc_attr( $tubero_key ); ?>" data-tb-panel>
					<h3 class="tb-prices__cat"><?php echo esc_html( $tubero_g['name'] ); ?></h3>
					<ul class="tb-prices__list">
						<?php foreach ( $tubero_g['items'] as $tubero_item ) : ?>
							<li class="tb-prices__row">
								<span class="tb-prices__name"><?php echo esc_html( $tubero_item[0] ); ?></span>
								<span class="tb-prices__lead" aria-hidden="true"></span>
								<span class="tb-prices__amt"><?php echo esc_html( $tubero_price_text( $tubero_item ) ); ?></span>
							</li>
						<?php endforeach; ?>
					</ul>
				</div>
			<?php endforeach; ?>
			</div>

			<ul class="tb-prices__fees">
				<?php foreach ( $tubero_fees as $tubero_fee ) : ?>
					<li><span><?php echo esc_html( $tubero_fee[0] ); ?></span> <strong><?php echo $tubero_fee[1] ? esc_html( '+' . tubero_money( $tubero_fee[1] ) ) : esc_html__( 'no call-out fee', 'tubero' ); ?></strong></li>
				<?php endforeach; ?>
			</ul>
		</div>

		<form class="tb-est tb-js-only" data-tb-est aria-labelledby="tb-est-title">
			<h3 class="tb-est__title" id="tb-est-title"><?php esc_html_e( 'Work out a rough price', 'tubero' ); ?></h3>

			<label class="tb-est__label" for="tb-est-job"><?php esc_html_e( 'The job', 'tubero' ); ?></label>
			<select class="tb-select" id="tb-est-job" data-tb-est-job>
				<?php foreach ( $tubero_groups as $tubero_key => $tubero_g ) : ?>
					<optgroup label="<?php echo esc_attr( $tubero_g['name'] ); ?>">
						<?php foreach ( $tubero_g['items'] as $tubero_j => $tubero_item ) : ?>
							<option value="<?php echo esc_attr( $tubero_key . ':' . $tubero_j ); ?>" data-cat="<?php echo esc_attr( $tubero_key ); ?>" data-lo="<?php echo (int) $tubero_item[1]; ?>" data-hi="<?php echo (int) $tubero_item[2]; ?>"><?php echo esc_html( $tubero_item[0] ); ?></option>
						<?php endforeach; ?>
					</optgroup>
				<?php endforeach; ?>
			</select>

			<fieldset class="tb-est__set">
				<legend class="tb-est__label"><?php esc_html_e( 'The building', 'tubero' ); ?></legend>
				<div class="tb-chips">
					<?php
					$tubero_n = 0;
					foreach ( $tubero_buildings as $tubero_key => $tubero_b ) :
						?>
						<label class="tb-chip"><input type="radio" name="tb_est_building" value="<?php echo esc_attr( $tubero_key ); ?>" data-m="<?php echo esc_attr( $tubero_b[1] ); ?>"<?php checked( 0, $tubero_n ); ?>><span><?php echo esc_html( $tubero_b[0] ); ?></span></label>
						<?php
						++$tubero_n;
					endforeach;
					?>
				</div>
			</fieldset>

			<fieldset class="tb-est__set">
				<legend class="tb-est__label"><?php esc_html_e( 'When', 'tubero' ); ?></legend>
				<div class="tb-chips">
					<?php
					$tubero_n = 0;
					foreach ( $tubero_fees as $tubero_key => $tubero_fee ) :
						?>
						<label class="tb-chip"><input type="radio" name="tb_est_when" value="<?php echo esc_attr( $tubero_key ); ?>" data-fee="<?php echo (int) $tubero_fee[1]; ?>"<?php checked( 0, $tubero_n ); ?>><span><?php echo esc_html( $tubero_fee[0] ); ?></span></label>
						<?php
						++$tubero_n;
					endforeach;
					?>
				</div>
			</fieldset>

			<p class="tb-est__out">
				<span class="tb-est__out-label"><?php esc_html_e( 'Rough price', 'tubero' ); ?></span>
				<output class="tb-est__fig" for="tb-est-job" data-tb-est-out aria-live="polite"><?php echo esc_html( $tubero_price_text( $tubero_first_item ) ); ?></output>
				<span class="tb-tag"><?php esc_html_e( 'Sample estimate', 'tubero' ); ?></span>
			</p>
			<p class="tb-est__small"><?php esc_html_e( 'Not a quote. Your plumber gives you one flat price on site, before any work starts.', 'tubero' ); ?></p>
			<?php tubero_book_button( 'tb-est__book', $tubero_first_key, __( 'Book this job', 'tubero' ) ); ?>
		</form>
	</div>
</section>
