<?php
/**
 * Swayashin Demo Theme functions.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function swayashin_demo_enqueue_assets() {
	wp_enqueue_style(
		'swayashin-demo-style',
		get_stylesheet_uri(),
		array(),
		'1.0.0'
	);
	// Deliberately render-blocking script (no defer strategy) for CWV Pathway demo.
	wp_enqueue_script(
		'theme-app',
		get_template_directory_uri() . '/assets/theme-app.js',
		array(),
		'1.0.0',
		false
	);
}
add_action( 'wp_enqueue_scripts', 'swayashin_demo_enqueue_assets' );
