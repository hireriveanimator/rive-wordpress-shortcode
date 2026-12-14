<?php
/**
 * Plugin Name: Rive Embed (shortcode)
 * Description: Adds a [rive] shortcode that plays a .riv file with the official Rive web runtime. Lazy-loads and respects reduced motion.
 * Version:     1.0.0
 * Author:      Maxim Tincu
 * Author URI:  https://hireriveanimator.com/
 * License:     MIT
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// Pin the runtime version and test before you upgrade it.
const RIVE_EMBED_RUNTIME = 'https://unpkg.com/@rive-app/webgl2@2.59.0';

// 1. Let people who can upload files add .riv files to the Media Library.
add_filter( 'upload_mimes', function ( $mimes ) {
	if ( current_user_can( 'upload_files' ) ) {
		$mimes['riv'] = 'application/octet-stream';
	}
	return $mimes;
} );

// A .riv is a binary file. If WordPress can't confirm its type, fill it in.
add_filter( 'wp_check_filetype_and_ext', function ( $data, $file, $filename ) {
	$is_riv = 'riv' === strtolower( pathinfo( $filename, PATHINFO_EXTENSION ) );
	if ( $is_riv && empty( $data['type'] ) && current_user_can( 'upload_files' ) ) {
		$data['ext']  = 'riv';
		$data['type'] = 'application/octet-stream';
	}
	return $data;
}, 10, 3 );

// 2. Register the scripts. They only load on pages that use [rive].
add_action( 'wp_enqueue_scripts', function () {
	wp_register_script( 'rive-runtime', RIVE_EMBED_RUNTIME, array(), null, true );
	wp_register_script(
		'rive-embed',
		plugins_url( 'rive-embed.js', __FILE__ ),
		array( 'rive-runtime' ),
		'1.0.0',
		true
	);
} );

// Accept only simple CSS sizes like 400px, 100%, 60vh or 20rem.
function rive_embed_css_size( $value, $fallback ) {
	return preg_match( '/^\d+(\.\d+)?(px|%|vh|vw|rem|em)$/', $value ) ? $value : $fallback;
}

// 3. [rive src="..." state_machine="..." height="400px" label="..."]
add_shortcode( 'rive', function ( $atts ) {
	$a = shortcode_atts( array(
		'src'           => '',
		'artboard'      => '',
		'state_machine' => 'State Machine 1',
		'fit'           => 'contain',
		'width'         => '100%',
		'height'        => '400px',
		'label'         => '',
	), $atts, 'rive' );

	if ( '' === $a['src'] ) {
		return '';
	}

	wp_enqueue_script( 'rive-embed' );

	$width  = rive_embed_css_size( $a['width'], '100%' );
	$height = rive_embed_css_size( $a['height'], '400px' );

	// A label makes the canvas an image for screen readers. No label: hide it.
	$a11y = '' !== $a['label']
		? sprintf( 'role="img" aria-label="%s"', esc_attr( $a['label'] ) )
		: 'aria-hidden="true"';

	return sprintf(
		'<canvas class="rive-embed" data-src="%s" data-artboard="%s" data-state-machine="%s" data-fit="%s" style="display:block;max-width:100%%;width:%s;height:%s" %s></canvas>',
		esc_url( $a['src'] ),
		esc_attr( $a['artboard'] ),
		esc_attr( $a['state_machine'] ),
		esc_attr( $a['fit'] ),
		esc_attr( $width ),
		esc_attr( $height ),
		$a11y
	);
} );
