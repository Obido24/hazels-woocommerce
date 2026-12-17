<?php
/**
 * Theme setup.
 *
 * @package Hazels
 */

function hazels_setup() {
	load_theme_textdomain( 'hazels', get_template_directory() . '/languages' );

	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'align-wide' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'editor-styles' );
	add_editor_style( 'assets/css/editor.css' );
	add_theme_support(
		'custom-logo',
		array(
			'height'      => 180,
			'width'       => 420,
			'flex-height' => true,
			'flex-width'  => true,
		)
	);
	add_theme_support(
		'html5',
		array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' )
	);

	register_nav_menus(
		array(
			'primary'         => __( 'Primary navigation', 'hazels' ),
			'footer-explore'  => __( 'Footer: Explore', 'hazels' ),
			'footer-shopping' => __( 'Footer: Shop categories', 'hazels' ),
		)
	);

	add_image_size( 'hazels-product-card', 760, 864, true );
	add_image_size( 'hazels-feature', 1600, 1200, false );
}
add_action( 'after_setup_theme', 'hazels_setup' );

function hazels_content_width() {
	$GLOBALS['content_width'] = apply_filters( 'hazels_content_width', 760 );
}
add_action( 'after_setup_theme', 'hazels_content_width', 0 );
