<?php
/**
 * Document head and site header.
 *
 * @package Tubero
 */

defined( 'ABSPATH' ) || exit;
?><!doctype html>
<html <?php language_attributes(); ?> class="no-js">
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="tb-skip" href="#tb-main"><?php esc_html_e( 'Skip to content', 'tubero' ); ?></a>
<?php get_template_part( 'template-parts/site/header' ); ?>
<main id="tb-main" class="tb-main" tabindex="-1">
