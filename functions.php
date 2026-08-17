<?php

function helloxonie_setup() {
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	register_nav_menus( array(
		'primary' => __( 'Primary Menu', 'helloxonie' ),
	) );
}
add_action( 'after_setup_theme', 'helloxonie_setup' );

function helloxonie_styles() {
	wp_enqueue_style( 'helloxonie-style', get_stylesheet_uri() );
}
add_action( 'wp_enqueue_scripts', 'helloxonie_styles' );
