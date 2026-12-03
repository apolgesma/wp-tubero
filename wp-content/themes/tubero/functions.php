<?php
/**
 * Tubero theme bootstrap.
 *
 * @package Tubero
 */

defined( 'ABSPATH' ) || exit;

define( 'TUBERO_VERSION', '0.3.0' );

$tubero_includes = array(
	'inc/defaults.php',
	'inc/setup.php',
	'inc/assets.php',
	'inc/customizer.php',
	'inc/template-tags.php',
	'inc/story.php',
	'inc/content.php',
	'inc/cpt.php',
	'inc/form.php',
);

foreach ( $tubero_includes as $tubero_file ) {
	require_once get_template_directory() . '/' . $tubero_file;
}
unset( $tubero_includes, $tubero_file );
