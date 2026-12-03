<?php
/**
 * Projects: three sample jobs, each a before/after drawing.
 *
 * Without JS every project is shown, before and after side by side. With
 * JS the projects become tabs (a row that swipes on phones) and each
 * drawing pair becomes a compare slider driven by a native range input.
 *
 * @package Tubero
 */

defined( 'ABSPATH' ) || exit;

$tubero_projects = tubero_projects();
?>
<section class="tb-work" id="work" aria-labelledby="tb-work-title">
	<?php tubero_sheet_tag( 9, __( 'Projects', 'tubero' ) ); ?>
	<div class="tb-work__head">
		<h2 class="tb-work__title" id="tb-work-title" data-tb-reveal><?php esc_html_e( 'Before, and after we left.', 'tubero' ); ?></h2>
		<p class="tb-work__note"><?php esc_html_e( 'Three sample jobs, drawn from the job notes. Drag across a drawing to compare.', 'tubero' ); ?> <span class="tb-tag"><?php esc_html_e( 'Illustrations of sample projects', 'tubero' ); ?></span></p>
	</div>

	<div class="tb-tabs tb-work__tabs tb-js-only" role="tablist" aria-label="<?php esc_attr_e( 'Projects', 'tubero' ); ?>" data-tb-tabs="work">
		<?php foreach ( $tubero_projects as $tubero_i => $tubero_p ) : ?>
			<button class="tb-tabs__tab" type="button" role="tab" id="tb-work-tab-<?php echo esc_attr( $tubero_p['id'] ); ?>" aria-controls="tb-proj-<?php echo esc_attr( $tubero_p['id'] ); ?>" aria-selected="<?php echo 0 === $tubero_i ? 'true' : 'false'; ?>"<?php echo 0 === $tubero_i ? '' : ' tabindex="-1"'; ?>><span class="tb-tabs__n" aria-hidden="true"><?php echo esc_html( sprintf( '%02d', $tubero_i + 1 ) ); ?></span> <?php echo esc_html( $tubero_p['tab'] ); ?></button>
		<?php endforeach; ?>
	</div>

	<div class="tb-work__panels">
		<?php foreach ( $tubero_projects as $tubero_i => $tubero_p ) : ?>
			<article class="tb-proj" id="tb-proj-<?php echo esc_attr( $tubero_p['id'] ); ?>" aria-labelledby="tb-proj-<?php echo esc_attr( $tubero_p['id'] ); ?>-title" data-tb-panel>
				<div class="tb-compare" data-tb-compare style="--pos: 50%;">
					<figure class="tb-compare__side tb-compare__before">
						<?php get_template_part( 'template-parts/sections/project-drawing', null, array( 'id' => $tubero_p['id'], 'state' => 'before' ) ); ?>
						<figcaption class="tb-compare__label"><?php esc_html_e( 'Before', 'tubero' ); ?></figcaption>
					</figure>
					<figure class="tb-compare__side tb-compare__after">
						<?php get_template_part( 'template-parts/sections/project-drawing', null, array( 'id' => $tubero_p['id'], 'state' => 'after' ) ); ?>
						<figcaption class="tb-compare__label"><?php esc_html_e( 'After', 'tubero' ); ?></figcaption>
					</figure>
					<span class="tb-compare__handle" aria-hidden="true"></span>
					<input class="tb-compare__range tb-js-only" type="range" min="0" max="100" value="50" step="1" aria-label="<?php esc_attr_e( 'Compare before and after: slide right to show more of the before drawing', 'tubero' ); ?>" data-tb-range>
				</div>

				<div class="tb-proj__text">
					<h3 class="tb-proj__title" id="tb-proj-<?php echo esc_attr( $tubero_p['id'] ); ?>-title"><?php echo esc_html( $tubero_p['title'] ); ?></h3>
					<ul class="tb-proj__facts">
						<?php foreach ( $tubero_p['facts'] as $tubero_fact ) : ?>
							<li><?php echo esc_html( $tubero_fact ); ?></li>
						<?php endforeach; ?>
					</ul>
					<div class="tb-proj__legends">
						<div class="tb-proj__legend">
							<h4><?php esc_html_e( 'Before', 'tubero' ); ?></h4>
							<ol>
								<?php foreach ( $tubero_p['before'] as $tubero_note ) : ?>
									<li><?php echo esc_html( $tubero_note ); ?></li>
								<?php endforeach; ?>
							</ol>
						</div>
						<div class="tb-proj__legend tb-proj__legend--after">
							<h4><?php esc_html_e( 'After', 'tubero' ); ?></h4>
							<ol>
								<?php foreach ( $tubero_p['after'] as $tubero_note ) : ?>
									<li><?php echo esc_html( $tubero_note ); ?></li>
								<?php endforeach; ?>
							</ol>
						</div>
					</div>
				</div>
			</article>
		<?php endforeach; ?>
	</div>
</section>
