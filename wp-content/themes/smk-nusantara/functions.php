<?php
/**
 * SMK Nusantara theme functions.
 */

add_action( 'wp_enqueue_scripts', function () {
	wp_enqueue_style(
		'smk-fonts',
		'https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap',
		array(),
		null
	);
	wp_enqueue_style( 'smk-style', get_stylesheet_uri(), array( 'smk-fonts' ), '1.0.0' );
} );

add_action( 'after_setup_theme', function () {
	add_theme_support( 'editor-styles' );
	add_editor_style( 'style.css' );
} );

add_filter( 'excerpt_length', function () {
	return 26;
} );

add_filter( 'excerpt_more', function () {
	return '…';
} );
