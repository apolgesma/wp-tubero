<?php
/**
 * Site footer, the mobile booking dock, and the document end.
 *
 * @package Tubero
 */

defined( 'ABSPATH' ) || exit;
?>
</main>
<footer class="tb-footer">
	<div class="tb-footer__inner">
		<div class="tb-footer__firm">
			<p class="tb-footer__brand"><?php tubero_mark(); ?> <span><?php echo esc_html( get_bloginfo( 'name' ) ); ?></span></p>
			<p class="tb-footer__line"><?php esc_html_e( 'Licensed plumbers for Chicago’s houses, two-flats and greystones since 1998.', 'tubero' ); ?></p>
			<?php tubero_phone_link( 'tb-footer__phone' ); ?>
		</div>

		<nav class="tb-footer__nav" id="tb-footer-nav" aria-label="<?php esc_attr_e( 'Page index', 'tubero' ); ?>" tabindex="-1">
			<h2 class="tb-footer__h"><?php esc_html_e( 'Sheet index', 'tubero' ); ?></h2>
			<?php get_template_part( 'template-parts/site/nav-list', null, array( 'class' => 'tb-fnav' ) ); ?>
			<?php
			if ( has_nav_menu( 'footer' ) ) {
				wp_nav_menu(
					array(
						'theme_location' => 'footer',
						'container'      => false,
						'menu_class'     => 'tb-fnav__list tb-fnav__list--extra',
						'depth'          => 1,
						'fallback_cb'    => false,
					)
				);
			}
			?>
		</nav>

		<div class="tb-footer__contact">
			<h2 class="tb-footer__h"><?php esc_html_e( 'Shop', 'tubero' ); ?></h2>
			<p><?php echo esc_html( tubero_opt( 'address' ) ); ?></p>
			<p><?php echo esc_html( tubero_opt( 'hours' ) ); ?></p>
			<p><a href="mailto:<?php echo esc_attr( antispambot( tubero_opt( 'email' ) ) ); ?>"><?php echo esc_html( antispambot( tubero_opt( 'email' ) ) ); ?></a></p>
			<p class="tb-footer__licence"><?php echo esc_html( tubero_opt( 'licence' ) ); ?></p>
		</div>
	</div>

	<div class="tb-footer__base">
		<p class="tb-footer__disclaimer"><strong><?php esc_html_e( 'Design demo.', 'tubero' ); ?></strong> <?php esc_html_e( 'Tubero is a fictional plumbing company. The people, prices, reviews, figures, projects and drawings on this page are illustrations, and no request sent from this site reaches a real plumber.', 'tubero' ); ?></p>
		<p class="tb-footer__meta">© <?php echo esc_html( gmdate( 'Y' ) ); ?> <?php echo esc_html( get_bloginfo( 'name' ) ); ?> · <?php esc_html_e( 'Drawings made for this demo', 'tubero' ); ?></p>
	</div>
</footer>

<?php if ( is_front_page() ) : ?>
	<div class="tb-dock tb-js-only" data-tb-dock>
		<a class="tb-dock__call" href="<?php echo esc_url( tubero_tel_url(), array( 'tel' ) ); ?>">
			<svg class="tb-icon" viewBox="0 0 20 20" width="18" height="18" aria-hidden="true" focusable="false"><path d="M6.2 2.5 8.4 6 6.9 7.6a10 10 0 0 0 5.5 5.5L14 11.6l3.5 2.2-.9 3.1c-.2.6-.8 1-1.4.9C8.6 17.1 2.9 11.4 2.2 4.8c-.1-.6.3-1.2.9-1.4z" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linejoin="round"/></svg>
			<span><?php esc_html_e( 'Call', 'tubero' ); ?></span>
		</a>
		<p class="tb-dock__slot"><span><?php esc_html_e( 'Next window', 'tubero' ); ?></span> <?php echo esc_html( tubero_opt( 'next_slot' ) ); ?></p>
		<?php tubero_book_button( 'tb-dock__book' ); ?>
	</div>
<?php endif; ?>
<?php wp_footer(); ?>
</body>
</html>
