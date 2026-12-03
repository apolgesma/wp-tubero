<?php
/**
 * Theme supports and menus.
 *
 * @package Tubero
 */

defined( 'ABSPATH' ) || exit;

/**
 * Register theme supports and menu locations.
 */
function tubero_setup() {
	load_theme_textdomain( 'tubero', get_template_directory() . '/languages' );

	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support(
		'custom-logo',
		array(
			'height'      => 64,
			'width'       => 220,
			'flex-width'  => true,
			'flex-height' => true,
		)
	);
	add_theme_support( 'html5', array( 'search-form', 'gallery', 'caption', 'style', 'script', 'navigation-widgets' ) );

	register_nav_menus(
		array(
			'primary' => __( 'Primary', 'tubero' ),
			'footer'  => __( 'Footer', 'tubero' ),
		)
	);
}
add_action( 'after_setup_theme', 'tubero_setup' );
