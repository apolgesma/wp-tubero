<?php
/**
 * The signature story: a section drawing of a Chicago two-flat, told in sheets.
 *
 * Without JS (or with reduced motion) this is a readable sequence: the sheets
 * scroll past a sticky drawing. With motion, story.js pins the stage and
 * drives copy, rail, camera and drawing from one scrubbed timeline.
 *
 * @package Tubero
 */

defined( 'ABSPATH' ) || exit;

$tubero_states = tubero_story_states();
$tubero_last   = count( $tubero_states ) - 1;
?>
<section class="tb-story" id="story" data-tb-story aria-labelledby="tb-step-0-title">
	<div class="tb-story__stage">

		<div class="tb-story__steps">
			<div class="tb-sheethead" aria-hidden="true">
				<span class="tb-sheethead__no"><span class="tb-sheethead__p">P–</span><span class="tb-sheethead__roll"><span class="tb-sheethead__track">
					<?php foreach ( $tubero_states as $tubero_i => $tubero_state ) : ?>
						<span><?php echo esc_html( sprintf( '%02d', $tubero_i ) ); ?></span>
					<?php endforeach; ?>
				</span></span></span>
				<span class="tb-sheethead__meta">
					<span class="tb-sheethead__roll tb-sheethead__roll--name"><span class="tb-sheethead__track">
						<?php foreach ( $tubero_states as $tubero_state ) : ?>
							<span><?php echo esc_html( $tubero_state['name'] ); ?></span>
						<?php endforeach; ?>
					</span></span>
					<span class="tb-sheethead__set"><?php esc_html_e( 'Plumbing sheets · Section A–A', 'tubero' ); ?></span>
				</span>
			</div>
			<?php
			foreach ( $tubero_states as $tubero_i => $tubero_state ) :
				$tubero_num = sprintf( '%02d', $tubero_i );
				?>
				<article class="tb-step" id="tb-step-<?php echo (int) $tubero_i; ?>" data-rect="<?php echo esc_attr( $tubero_state['rect'] ); ?>" data-rect-m="<?php echo esc_attr( $tubero_state['rect_m'] ); ?>" aria-labelledby="tb-step-<?php echo (int) $tubero_i; ?>-title">
					<p class="tb-step__kicker"><span class="tb-step__num"><?php echo esc_html( $tubero_num ); ?></span> <span><?php echo esc_html( $tubero_state['kicker'] ); ?></span></p>

					<?php if ( 0 === $tubero_i ) : ?>
						<h1 class="tb-step__title tb-step__title--h1" id="tb-step-0-title"><?php echo esc_html( $tubero_state['title'] ); ?></h1>
					<?php else : ?>
						<h2 class="tb-step__title" id="tb-step-<?php echo (int) $tubero_i; ?>-title"><?php echo esc_html( $tubero_state['title'] ); ?></h2>
					<?php endif; ?>

					<p class="tb-step__body"><?php echo esc_html( $tubero_state['body'] ); ?></p>

					<?php if ( ! empty( $tubero_state['notes'] ) ) : ?>
						<ul class="tb-step__notes" aria-label="<?php esc_attr_e( 'Notes on this sheet of the drawing', 'tubero' ); ?>">
							<?php foreach ( $tubero_state['notes'] as $tubero_note ) : ?>
								<li data-x="<?php echo esc_attr( $tubero_note[0] ); ?>" data-y="<?php echo esc_attr( $tubero_note[1] ); ?>" data-side="<?php echo esc_attr( $tubero_note[2] ); ?>"><?php echo esc_html( $tubero_note[3] ); ?></li>
							<?php endforeach; ?>
						</ul>
					<?php endif; ?>

					<?php if ( isset( $tubero_state['fact'] ) ) : ?>
						<p class="tb-step__fact">
							<span class="tb-step__fact-label"><?php echo esc_html( $tubero_state['fact'][0] ); ?></span>
							<span class="tb-step__fact-fig"><?php if ( 0 === strpos( $tubero_state['fact'][1], '$' ) ) : ?><small><?php esc_html_e( 'from', 'tubero' ); ?></small> <?php endif; ?><?php echo esc_html( $tubero_state['fact'][1] ); ?></span>
							<span class="tb-step__fact-note"><?php echo esc_html( $tubero_state['fact'][2] ); ?></span>
						</p>
					<?php elseif ( isset( $tubero_state['meta'] ) ) : ?>
						<p class="tb-step__meta"><?php echo esc_html( $tubero_state['meta'] ); ?></p>
					<?php endif; ?>

					<div class="tb-step__actions">
						<?php if ( isset( $tubero_state['cta'] ) ) : ?>
							<?php tubero_book_button(); ?>
							<a class="tb-step__phone" href="<?php echo esc_url( tubero_tel_url(), array( 'tel' ) ); ?>"><span><?php echo esc_html( tubero_opt( 'phone_note' ) ); ?></span> <?php echo esc_html( tubero_opt( 'phone' ) ); ?></a>
						<?php elseif ( isset( $tubero_state['link'] ) ) : ?>
							<a class="tb-step__link" href="#book" data-tb-job="<?php echo esc_attr( $tubero_state['link'][1] ); ?>"><?php echo esc_html( $tubero_state['link'][0] ); ?> <span aria-hidden="true">→</span></a>
						<?php endif; ?>
					</div>
				</article>
			<?php endforeach; ?>
		</div>

		<nav class="tb-rail" aria-label="<?php esc_attr_e( 'Story sheets', 'tubero' ); ?>">
			<p class="tb-rail__title" aria-hidden="true"><?php esc_html_e( 'Sheet index', 'tubero' ); ?></p>
			<p class="tb-rail__now" aria-hidden="true"><span class="tb-rail__word"><?php esc_html_e( 'Sheet', 'tubero' ); ?> </span><b data-tb-now-num>00</b>/<?php echo esc_html( sprintf( '%02d', $tubero_last ) ); ?> <span class="tb-rail__dot">·</span> <span data-tb-now-name><?php echo esc_html( $tubero_states[0]['name'] ); ?></span></p>
			<ol class="tb-rail__list">
				<?php foreach ( $tubero_states as $tubero_i => $tubero_state ) : ?>
					<li><a class="tb-rail__link" href="#tb-step-<?php echo (int) $tubero_i; ?>" data-tb-goto="<?php echo (int) $tubero_i; ?>"<?php echo 0 === $tubero_i ? ' aria-current="step"' : ''; ?>><span class="tb-rail__num"><?php echo esc_html( sprintf( '%02d', $tubero_i ) ); ?></span> <span class="tb-rail__name"><?php echo esc_html( $tubero_state['name'] ); ?></span></a></li>
				<?php endforeach; ?>
			</ol>
			<span class="tb-rail__track" aria-hidden="true"><span class="tb-rail__fill"></span></span>
		</nav>

		<div class="tb-story__view">
			<figure class="tb-story__figure">
				<?php get_template_part( 'template-parts/story/drawing' ); ?>
				<div class="tb-story__callouts" aria-hidden="true"></div>
				<figcaption class="tb-titleblock">
					<span class="tb-titleblock__cell tb-titleblock__firm"><?php echo esc_html( get_bloginfo( 'name' ) ); ?> <?php esc_html_e( 'Plumbing', 'tubero' ); ?></span>
					<span class="tb-titleblock__cell"><?php esc_html_e( 'Section A–A · a Chicago two-flat', 'tubero' ); ?></span>
					<span class="tb-titleblock__cell"><?php esc_html_e( 'Drawn: R. Kowalczyk', 'tubero' ); ?></span>
					<span class="tb-titleblock__cell tb-titleblock__note"><?php esc_html_e( 'Illustration · fictional business', 'tubero' ); ?></span>
				</figcaption>
			</figure>
		</div>

	</div>
	<p class="tb-sr-only" aria-live="polite" data-tb-live></p>
</section>
