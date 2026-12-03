<?php
/**
 * FAQ: a sticky heading beside a ruled list of questions (native
 * <details>, so every answer opens without JS).
 *
 * @package Tubero
 */

defined( 'ABSPATH' ) || exit;

$tubero_faqs = tubero_faqs();
?>
<section class="tb-faq" id="faq" aria-labelledby="tb-faq-title">
	<?php tubero_sheet_tag( 13, __( 'Questions', 'tubero' ) ); ?>
	<div class="tb-faq__inner">
		<div class="tb-faq__side">
			<h2 class="tb-faq__title" id="tb-faq-title"><?php esc_html_e( 'Questions we hear on the phone', 'tubero' ); ?></h2>
			<p class="tb-faq__call"><?php esc_html_e( 'Not here? Ask a plumber, not a call centre:', 'tubero' ); ?> <a href="<?php echo esc_url( tubero_tel_url(), array( 'tel' ) ); ?>"><?php echo esc_html( tubero_opt( 'phone' ) ); ?></a></p>
		</div>
		<div class="tb-faq__list">
			<?php foreach ( $tubero_faqs as $tubero_i => $tubero_q ) : ?>
				<details class="tb-qa"<?php echo 0 === $tubero_i ? ' open' : ''; ?>>
					<summary class="tb-qa__q"><h3><?php echo esc_html( $tubero_q[0] ); ?></h3><span class="tb-qa__icon" aria-hidden="true"></span></summary>
					<div class="tb-qa__a"><p><?php echo esc_html( $tubero_q[1] ); ?></p></div>
				</details>
			<?php endforeach; ?>
		</div>
	</div>
</section>
