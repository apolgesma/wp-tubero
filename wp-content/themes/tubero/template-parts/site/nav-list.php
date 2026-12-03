<?php
/**
 * The section list used by the header nav, the mobile menu and the footer.
 *
 * Uses the "primary" menu when one is assigned, otherwise the homepage
 * sections from tubero_nav_items().
 *
 * @package Tubero
 */

defined( 'ABSPATH' ) || exit;

$tubero_class = isset( $args['class'] ) ? $args['class'] : 'tb-nav';

if ( has_nav_menu( 'primary' ) ) {
	wp_nav_menu(
		array(
			'theme_location' => 'primary',
			'container'      => false,
			'menu_class'     => $tubero_class . '__list',
			'depth'          => 1,
			'fallback_cb'    => false,
		)
	);
	return;
}
?>
<ol class="<?php echo esc_attr( $tubero_class ); ?>__list">
	<?php
	$tubero_sheets = tubero_sheets();
	foreach ( tubero_nav_items() as $tubero_id => $tubero_label ) :
		?>
		<li><a class="<?php echo esc_attr( $tubero_class ); ?>__link" href="<?php echo esc_url( tubero_section_url( $tubero_id ) ); ?>" data-tb-spy="<?php echo esc_attr( $tubero_id ); ?>"><span class="<?php echo esc_attr( $tubero_class ); ?>__num" aria-hidden="true"><?php echo esc_html( sprintf( '%02d', isset( $tubero_sheets[ $tubero_id ] ) ? $tubero_sheets[ $tubero_id ] : 0 ) ); ?></span><span class="<?php echo esc_attr( $tubero_class ); ?>__label"><?php echo esc_html( $tubero_label ); ?></span></a></li>
	<?php endforeach; ?>
</ol>
