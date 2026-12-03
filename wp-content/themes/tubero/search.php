<?php
/**
 * Search results.
 *
 * @package Tubero
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>
<div class="tb-page-wrap">
	<p class="tb-page-kicker"><?php esc_html_e( 'Search', 'tubero' ); ?></p>
	<h1 class="tb-entry__title">
		<?php
		/* translators: %s: search terms. */
		printf( esc_html__( 'Results for “%s”', 'tubero' ), esc_html( get_search_query() ) );
		?>
	</h1>
	<?php get_search_form(); ?>
	<?php if ( have_posts() ) : ?>
		<?php
		while ( have_posts() ) :
			the_post();
			?>
			<article id="post-<?php the_ID(); ?>" <?php post_class( 'tb-entry' ); ?>>
				<h2 class="tb-entry__h"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
				<div class="tb-entry__content"><?php the_excerpt(); ?></div>
			</article>
		<?php endwhile; ?>
		<?php the_posts_pagination(); ?>
	<?php else : ?>
		<p><?php esc_html_e( 'Nothing matched. For anything plumbing, it may be quicker to call us.', 'tubero' ); ?></p>
	<?php endif; ?>
</div>
<?php
get_footer();
