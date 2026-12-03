<?php
/**
 * Asset loading from the shared manifest (assets.json).
 *
 * The static preview renderer reads the same manifest, so both builds load
 * exactly the same files.
 *
 * @package Tubero
 */

defined( 'ABSPATH' ) || exit;

/**
 * Decoded asset manifest.
 *
 * @return array
 */
function tubero_asset_manifest() {
	static $manifest = null;
	if ( null === $manifest ) {
		$file     = get_theme_file_path( 'assets.json' );
		$manifest = file_exists( $file ) ? wp_json_file_decode( $file, array( 'associative' => true ) ) : array();
		$manifest = is_array( $manifest ) ? $manifest : array();
	}
	return $manifest;
}

/**
 * Version string for an asset: file modification time, or the theme version.
 *
 * @param string $src Theme-relative path.
 * @return string
 */
function tubero_asset_version( $src ) {
	$path = get_theme_file_path( $src );
	return file_exists( $path ) ? (string) filemtime( $path ) : TUBERO_VERSION;
}

/**
 * Whether an asset with this scope belongs on the current request.
 *
 * @param string $scope "global" or "front".
 * @return bool
 */
function tubero_asset_in_scope( $scope ) {
	return 'front' !== $scope || is_front_page();
}

/**
 * Enqueue styles and scripts listed in the manifest.
 */
function tubero_enqueue_assets() {
	$manifest = tubero_asset_manifest();

	foreach ( (array) ( $manifest['styles'] ?? array() ) as $handle => $asset ) {
		if ( ! tubero_asset_in_scope( $asset['scope'] ?? 'global' ) ) {
			continue;
		}
		wp_enqueue_style( $handle, get_theme_file_uri( $asset['src'] ), $asset['deps'] ?? array(), tubero_asset_version( $asset['src'] ) );
	}

	foreach ( (array) ( $manifest['scripts'] ?? array() ) as $handle => $asset ) {
		if ( ! tubero_asset_in_scope( $asset['scope'] ?? 'global' ) ) {
			continue;
		}
		wp_enqueue_script(
			$handle,
			get_theme_file_uri( $asset['src'] ),
			$asset['deps'] ?? array(),
			tubero_asset_version( $asset['src'] ),
			array(
				'in_footer' => true,
				'strategy'  => 'defer',
			)
		);
	}
}
add_action( 'wp_enqueue_scripts', 'tubero_enqueue_assets' );

/**
 * Early head output: JS/motion class switch and font preloads.
 *
 * The inline script swaps no-js for tb-js and, when motion is allowed on the
 * front page, adds tb-motion so the pinned layout is in place before first
 * paint. If the story script has not started within five seconds (blocked or
 * failed), tb-motion is removed and the static, readable layout returns.
 */
function tubero_head_early() {
	$motion = is_front_page() ? 'true' : 'false';
	echo "<script>(function(d){var c=d.documentElement.classList;c.remove('no-js');c.add('tb-js');if(" . $motion . "&&window.matchMedia&&matchMedia('(prefers-reduced-motion: no-preference)').matches){c.add('tb-motion');setTimeout(function(){if(!window.tuberoStory){c.remove('tb-motion');}},5000);}})(document);</script>\n"; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static markup.

	$manifest = tubero_asset_manifest();
	foreach ( (array) ( $manifest['preload'] ?? array() ) as $font ) {
		printf( '<link rel="preload" href="%s" as="font" type="font/woff2" crossorigin>' . "\n", esc_url( get_theme_file_uri( $font ) ) );
	}
}
add_action( 'wp_head', 'tubero_head_early', 1 );
