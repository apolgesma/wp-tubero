<?php
/**
 * Post types for services and reviews. When none are published, the
 * homepage falls back to the sample content in inc/content.php.
 *
 * @package Tubero
 */

defined( 'ABSPATH' ) || exit;

/**
 * Register tubero_service and tubero_testimonial, and their meta.
 */
function tubero_register_post_types() {
	register_post_type(
		'tubero_service',
		array(
			'labels'       => array(
				'name'          => __( 'Services', 'tubero' ),
				'singular_name' => __( 'Service', 'tubero' ),
				'add_new_item'  => __( 'Add service', 'tubero' ),
				'edit_item'     => __( 'Edit service', 'tubero' ),
			),
			'description'  => __( 'Homepage service rows. Excerpt = one-line summary; each line of the content = one bullet.', 'tubero' ),
			'public'       => false,
			'show_ui'      => true,
			'show_in_rest' => true,
			'menu_icon'    => 'dashicons-hammer',
			'supports'     => array( 'title', 'editor', 'excerpt', 'page-attributes', 'custom-fields', 'thumbnail' ),
		)
	);

	register_post_type(
		'tubero_testimonial',
		array(
			'labels'       => array(
				'name'          => __( 'Reviews', 'tubero' ),
				'singular_name' => __( 'Review', 'tubero' ),
				'add_new_item'  => __( 'Add review', 'tubero' ),
				'edit_item'     => __( 'Edit review', 'tubero' ),
			),
			'description'  => __( 'Customer reviews. Title = customer name; content = the quote.', 'tubero' ),
			'public'       => false,
			'show_ui'      => true,
			'show_in_rest' => true,
			'menu_icon'    => 'dashicons-format-quote',
			'supports'     => array( 'title', 'editor', 'custom-fields' ),
		)
	);

	$meta = array(
		'tubero_service'     => array( 'tubero_turnaround', 'tubero_job' ),
		'tubero_testimonial' => array( 'tubero_where', 'tubero_job_done' ),
	);
	foreach ( $meta as $type => $keys ) {
		foreach ( $keys as $key ) {
			register_post_meta(
				$type,
				$key,
				array(
					'type'              => 'string',
					'single'            => true,
					'show_in_rest'      => true,
					'sanitize_callback' => 'sanitize_text_field',
					'auth_callback'     => static function () {
						return current_user_can( 'edit_posts' );
					},
				)
			);
		}
	}
}
add_action( 'init', 'tubero_register_post_types' );
