<?php
/**
 * Fallback template.
 *
 * @package Tubero
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>
<div class="tb-page-wrap">
	<?php if ( have_posts() ) : ?>
		<?php
		while ( have_posts() ) :
			the_post();
			?>
			<article id="post-<?php the_ID(); ?>" <?php post_class( 'tb-entry' ); ?>>
				<h1 class="tb-entry__title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h1>
				<div class="tb-entry__content"><?php the_excerpt(); ?></div>
			</article>
		<?php endwhile; ?>
		<?php the_posts_pagination(); ?>
	<?php else : ?>
		<h1 class="tb-entry__title"><?php esc_html_e( 'Nothing here yet', 'tubero' ); ?></h1>
	<?php endif; ?>
</div>
<?php
get_footer();
