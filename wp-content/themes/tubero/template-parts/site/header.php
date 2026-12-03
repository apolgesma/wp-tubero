<?php
/**
 * Site header: brand, section navigation, emergency phone, booking button,
 * and the mobile menu.
 *
 * Without JS the menu button is a link to the footer's page index.
 *
 * @package Tubero
 */

defined( 'ABSPATH' ) || exit;
?>
<header class="tb-header" data-tb-header>
	<div class="tb-header__inner">
		<?php if ( has_custom_logo() ) : ?>
			<div class="tb-brand tb-brand--logo"><?php the_custom_logo(); ?></div>
		<?php else : ?>
			<a class="tb-brand" href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home">
				<?php tubero_mark(); ?>
				<span class="tb-brand__name"><?php echo esc_html( get_bloginfo( 'name' ) ); ?></span>
				<span class="tb-brand__sub"><?php esc_html_e( 'Plumbing · Chicago', 'tubero' ); ?></span>
			</a>
		<?php endif; ?>

		<nav class="tb-nav" aria-label="<?php esc_attr_e( 'Main', 'tubero' ); ?>">
			<?php get_template_part( 'template-parts/site/nav-list', null, array( 'class' => 'tb-nav' ) ); ?>
		</nav>

		<div class="tb-header__actions">
			<a class="tb-header__phone" href="<?php echo esc_url( tubero_tel_url(), array( 'tel' ) ); ?>">
				<svg class="tb-icon" viewBox="0 0 20 20" width="18" height="18" aria-hidden="true" focusable="false"><path d="M6.2 2.5 8.4 6 6.9 7.6a10 10 0 0 0 5.5 5.5L14 11.6l3.5 2.2-.9 3.1c-.2.6-.8 1-1.4.9C8.6 17.1 2.9 11.4 2.2 4.8c-.1-.6.3-1.2.9-1.4z" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linejoin="round"/></svg>
				<span class="tb-header__phone-note"><?php echo esc_html( tubero_opt( 'phone_note' ) ); ?></span>
				<span class="tb-header__phone-num"><?php echo esc_html( tubero_opt( 'phone' ) ); ?></span>
				<span class="tb-sr-only"><?php esc_html_e( 'Call', 'tubero' ); ?></span>
			</a>
			<?php tubero_book_button( is_front_page() ? 'tb-header__book tb-header__book--docked' : 'tb-header__book' ); ?>
			<button class="tb-menu-btn tb-js-only" type="button" aria-expanded="false" aria-controls="tb-menu" data-tb-menu-btn>
				<span class="tb-menu-btn__icon" aria-hidden="true"><span></span><span></span></span>
				<span class="tb-menu-btn__label"><?php esc_html_e( 'Menu', 'tubero' ); ?></span>
			</button>
			<a class="tb-menu-btn tb-nojs-only" href="#tb-footer-nav">
				<span class="tb-menu-btn__icon" aria-hidden="true"><span></span><span></span></span>
				<span class="tb-menu-btn__label"><?php esc_html_e( 'Menu', 'tubero' ); ?></span>
			</a>
		</div>
	</div>
</header>

<div class="tb-menu tb-js-only" id="tb-menu" data-tb-menu>
	<nav class="tb-menu__inner" aria-label="<?php esc_attr_e( 'Menu', 'tubero' ); ?>">
		<?php get_template_part( 'template-parts/site/nav-list', null, array( 'class' => 'tb-menu' ) ); ?>
		<div class="tb-menu__foot">
			<?php tubero_phone_link( 'tb-menu__phone' ); ?>
			<p class="tb-menu__hours"><?php echo esc_html( tubero_opt( 'hours' ) ); ?></p>
		</div>
	</nav>
</div>
