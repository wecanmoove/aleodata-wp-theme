<?php
/**
 * ALEODATA theme setup
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function aleodata_setup() {
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'html5', array( 'search-form', 'gallery', 'caption', 'style', 'script' ) );

	register_nav_menus( array(
		'primary' => __( 'Menu principal', 'aleodata' ),
		'footer'  => __( 'Menu pied de page', 'aleodata' ),
	) );
}
add_action( 'after_setup_theme', 'aleodata_setup' );

function aleodata_enqueue_assets() {
	wp_enqueue_style(
		'aleodata-google-fonts',
		'https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap',
		array(),
		null
	);

	wp_enqueue_style(
		'aleodata-style',
		get_stylesheet_uri(),
		array( 'aleodata-google-fonts' ),
		wp_get_theme()->get( 'Version' )
	);

	wp_enqueue_script(
		'aleodata-main',
		get_template_directory_uri() . '/assets/js/main.js',
		array(),
		wp_get_theme()->get( 'Version' ),
		true
	);
}
add_action( 'wp_enqueue_scripts', 'aleodata_enqueue_assets' );

/**
 * Fallback menu when no menu is assigned in Apparence > Menus.
 */
function aleodata_default_menu() {
	echo '<a href="#services">Services</a>';
	echo '<a href="#process">Processus</a>';
	echo '<a href="#contact">Contact</a>';
}
