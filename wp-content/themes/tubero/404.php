<?php
/**
 * Not found.
 *
 * @package Tubero
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>
<div class="tb-page-wrap">
	<p class="tb-page-kicker">404</p>
	<h1 class="tb-entry__title"><?php esc_html_e( 'That page isn’t on any of our sheets.', 'tubero' ); ?></h1>
	<p><?php esc_html_e( 'Try a search, or head back to the homepage.', 'tubero' ); ?></p>
	<?php get_search_form(); ?>
	<p><a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Back to the homepage', 'tubero' ); ?></a></p>
</div>
<?php
get_footer();
