<?php
/**
 * Reviews: one large quote at a time, picked from an index of reviewers.
 * Without JS every review is listed in full.
 *
 * @package Tubero
 */

defined( 'ABSPATH' ) || exit;

$tubero_reviews = tubero_reviews();
if ( ! $tubero_reviews ) {
	return;
}
?>
<section class="tb-reviews" id="reviews" aria-labelledby="tb-reviews-title">
	<?php tubero_sheet_tag( 11, __( 'Reviews', 'tubero' ) ); ?>
	<div class="tb-reviews__inner">
		<div class="tb-reviews__side">
			<h2 class="tb-reviews__title" id="tb-reviews-title"><?php esc_html_e( 'What people said after we’d gone', 'tubero' ); ?></h2>
			<p class="tb-reviews__score"><strong>4.9</strong> <?php esc_html_e( 'out of 5, from', 'tubero' ); ?> <strong>1,180</strong> <?php esc_html_e( 'reviews', 'tubero' ); ?> <span class="tb-tag tb-tag--dark"><?php esc_html_e( 'Sample figures', 'tubero' ); ?></span></p>
			<div class="tb-reviews__index tb-js-only" role="tablist" aria-label="<?php esc_attr_e( 'Reviews', 'tubero' ); ?>" aria-orientation="vertical" data-tb-tabs="reviews">
				<?php foreach ( $tubero_reviews as $tubero_i => $tubero_r ) : ?>
					<button class="tb-reviews__who" type="button" role="tab" id="tb-review-tab-<?php echo (int) $tubero_i; ?>" aria-controls="tb-review-<?php echo (int) $tubero_i; ?>" aria-selected="<?php echo 0 === $tubero_i ? 'true' : 'false'; ?>"<?php echo 0 === $tubero_i ? '' : ' tabindex="-1"'; ?>>
						<span class="tb-reviews__name"><?php echo esc_html( $tubero_r['name'] ); ?></span>
						<span class="tb-reviews__job"><?php echo esc_html( $tubero_r['job'] ); ?></span>
					</button>
				<?php endforeach; ?>
			</div>
		</div>

		<div class="tb-reviews__quotes">
			<?php foreach ( $tubero_reviews as $tubero_i => $tubero_r ) : ?>
				<figure class="tb-quote" id="tb-review-<?php echo (int) $tubero_i; ?>" data-tb-panel>
					<blockquote class="tb-quote__text"><p><?php echo esc_html( '“' . $tubero_r['quote'] . '”' ); ?></p></blockquote>
					<figcaption class="tb-quote__by">
						<span class="tb-quote__name"><?php echo esc_html( $tubero_r['name'] ); ?></span>
						<span><?php echo esc_html( $tubero_r['where'] ); ?></span>
						<span><?php echo esc_html( $tubero_r['job'] . ' · ' . $tubero_r['when'] ); ?></span>
						<span class="tb-tag tb-tag--dark"><?php esc_html_e( 'Sample review', 'tubero' ); ?></span>
					</figcaption>
				</figure>
			<?php endforeach; ?>
		</div>
	</div>
</section>
