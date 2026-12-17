<?php
/**
 * Styles and scripts.
 *
 * @package Hazels
 */

function hazels_asset_version( $relative_path ) {
	$file = get_template_directory() . $relative_path;
	return file_exists( $file ) ? (string) filemtime( $file ) : wp_get_theme()->get( 'Version' );
}

function hazels_enqueue_assets() {
	wp_enqueue_style(
		'hazels-fonts',
		'https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:ital,wght@0,700;1,700&display=swap',
		array(),
		null
	);
	wp_enqueue_style(
		'hazels-approved-storefront',
		get_template_directory_uri() . '/assets/css/approved-storefront.css',
		array( 'hazels-fonts' ),
		hazels_asset_version( '/assets/css/approved-storefront.css' )
	);
	wp_enqueue_style(
		'hazels-wordpress',
		get_template_directory_uri() . '/assets/css/wordpress.css',
		array( 'hazels-approved-storefront' ),
		hazels_asset_version( '/assets/css/wordpress.css' )
	);
	wp_enqueue_style(
		'hazels-woocommerce-components',
		get_template_directory_uri() . '/assets/css/woocommerce.css',
		array( 'hazels-wordpress' ),
		hazels_asset_version( '/assets/css/woocommerce.css' )
	);
	wp_enqueue_style(
		'hazels-stage-six',
		get_template_directory_uri() . '/assets/css/stage6.css',
		array( 'hazels-woocommerce-components' ),
		hazels_asset_version( '/assets/css/stage6.css' )
	);

	wp_enqueue_script(
		'hazels-site',
		get_template_directory_uri() . '/assets/js/navigation.js',
		array(),
		hazels_asset_version( '/assets/js/navigation.js' ),
		true
	);

	if ( is_page_template( 'page-templates/contact.php' ) ) {
		wp_enqueue_script(
			'hazels-contact',
			get_template_directory_uri() . '/assets/js/contact.js',
			array(),
			hazels_asset_version( '/assets/js/contact.js' ),
			true
		);
		wp_localize_script(
			'hazels-contact',
			'hazelsContact',
			array(
				'whatsappUrl' => hazels_whatsapp_url(),
				'intro'       => __( "Hello Hazel's,", 'hazels' ),
			)
		);
	}

	if ( class_exists( 'WooCommerce' ) ) {
		wp_enqueue_script(
			'hazels-woocommerce',
			get_template_directory_uri() . '/assets/js/woocommerce.js',
			array( 'jquery' ),
			hazels_asset_version( '/assets/js/woocommerce.js' ),
			true
		);
	}
}
add_action( 'wp_enqueue_scripts', 'hazels_enqueue_assets' );
