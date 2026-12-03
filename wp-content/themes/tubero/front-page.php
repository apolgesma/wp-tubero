<?php
/**
 * Front page: the story, then the homepage sections in order.
 *
 * Volumes alternate on purpose: services (medium), emergencies (loud, dark),
 * guarantees (medium), projects (loud), founder (quiet), reviews (loud,
 * colour), prices (medium), FAQ (quiet), booking (loud).
 *
 * @package Tubero
 */

defined( 'ABSPATH' ) || exit;

get_header();

get_template_part( 'template-parts/story/story' );

foreach ( array( 'services', 'emergency', 'why', 'work', 'about', 'reviews', 'prices', 'faq', 'contact' ) as $tubero_section ) {
	get_template_part( 'template-parts/sections/' . $tubero_section );
}

get_footer();
