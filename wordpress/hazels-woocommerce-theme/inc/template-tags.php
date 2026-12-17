<?php
/**
 * Reusable presentation helpers.
 *
 * @package Hazels
 */

function hazels_get_option( $key, $default = '' ) {
	return get_theme_mod( 'hazels_' . $key, $default );
}

function hazels_whatsapp_url( $message = '' ) {
	$number = preg_replace( '/\D+/', '', (string) hazels_get_option( 'whatsapp', '2348037763989' ) );
	$url    = 'https://wa.me/' . $number;

	if ( $message ) {
		$url .= '?text=' . rawurlencode( $message );
	}

	return $url;
}

/**
 * Routes prominent order calls to the WooCommerce cart-order journey.
 *
 * The MIDR plugin remains responsible for building and sending the real cart
 * payload. General enquiry links continue to use hazels_whatsapp_url().
 *
 * @return string Shop URL for an empty cart, otherwise the Cart URL.
 */
function hazels_order_journey_url() {
	$shop_url = function_exists( 'wc_get_page_permalink' )
		? wc_get_page_permalink( 'shop' )
		: home_url( '/shop/' );

	if ( function_exists( 'WC' ) && WC()->cart && ! WC()->cart->is_empty() && function_exists( 'wc_get_cart_url' ) ) {
		return wc_get_cart_url();
	}

	return $shop_url;
}

function hazels_logo() {
	if ( has_custom_logo() ) {
		the_custom_logo();
		return;
	}

	printf(
		'<a class="brand" href="%1$s" rel="home"><img class="brand-logo" src="%2$s" alt="%3$s"></a>',
		esc_url( home_url( '/' ) ),
		esc_url( get_template_directory_uri() . '/assets/images/brand/hazels-official-logo.png' ),
		esc_attr( get_bloginfo( 'name' ) )
	);
}

function hazels_fallback_menu() {
	$links = array(
		__( 'Home', 'hazels' )     => home_url( '/' ),
		__( 'About us', 'hazels' ) => hazels_page_url( 'about-us' ),
		__( 'Shop', 'hazels' )     => function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'shop' ) : home_url( '/shop/' ),
		__( 'Contact', 'hazels' )  => hazels_page_url( 'contact' ),
	);

	echo '<ul class="menu">';
	foreach ( $links as $label => $url ) {
		$current = untrailingslashit( (string) home_url( wp_unslash( $_SERVER['REQUEST_URI'] ?? '/' ) ) ) === untrailingslashit( $url );
		printf( '<li%1$s><a href="%2$s"%3$s>%4$s</a></li>', $current ? ' class="current-menu-item"' : '', esc_url( $url ), $current ? ' aria-current="page"' : '', esc_html( $label ) );
	}
	echo '</ul>';
}

function hazels_page_url( $slug ) {
	$page = get_page_by_path( sanitize_title( $slug ) );
	return $page instanceof WP_Post ? get_permalink( $page ) : home_url( '/' . trim( $slug, '/' ) . '/' );
}

/**
 * Returns the published customer-policy pages used in the site footer.
 *
 * @return array<string,string> Policy label and URL pairs.
 */
function hazels_policy_pages() {
	$pages = array(
		__( 'Privacy Policy', 'hazels' )           => 'privacy-policy',
		__( 'Terms & Conditions', 'hazels' )       => 'terms-and-conditions',
		__( 'Refund & Return Policy', 'hazels' )   => 'refund-return-policy',
		__( 'Delivery & Pickup Policy', 'hazels' ) => 'delivery-pickup-policy',
	);
	$links = array();

	foreach ( $pages as $label => $slug ) {
		$page = get_page_by_path( $slug );
		if ( $page instanceof WP_Post && 'publish' === $page->post_status ) {
			$links[ $label ] = get_permalink( $page );
		}
	}

	return $links;
}

/**
 * Renders the compact policy navigation when policy pages exist.
 */
function hazels_footer_policy_links() {
	$links = hazels_policy_pages();
	if ( ! $links ) {
		return;
	}

	echo '<nav class="footer-policy-links" aria-label="' . esc_attr__( 'Customer policies', 'hazels' ) . '">';
	foreach ( $links as $label => $url ) {
		printf( '<a href="%1$s">%2$s</a>', esc_url( $url ), esc_html( $label ) );
	}
	echo '</nav>';
}

function hazels_footer_explore_fallback() {
	$links = array(
		__( 'Home', 'hazels' )       => home_url( '/' ),
		__( 'About us', 'hazels' )   => hazels_page_url( 'about-us' ),
		__( 'Shop', 'hazels' )       => function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'shop' ) : home_url( '/shop/' ),
		__( 'Contact us', 'hazels' ) => hazels_page_url( 'contact' ),
	);
	if ( function_exists( 'wc_get_page_permalink' ) ) {
		$links[ __( 'My account', 'hazels' ) ] = wc_get_page_permalink( 'myaccount' );
		$links[ __( 'Cart', 'hazels' ) ]       = wc_get_cart_url();
	}
	echo '<ul class="menu">';
	foreach ( $links as $label => $url ) {
		printf( '<li><a href="%1$s">%2$s</a></li>', esc_url( $url ), esc_html( $label ) );
	}
	echo '</ul>';
}

function hazels_footer_categories_fallback() {
	if ( ! taxonomy_exists( 'product_cat' ) ) {
		return;
	}
	$categories = get_terms(
		array(
			'taxonomy'   => 'product_cat',
			'hide_empty' => false,
			'number'     => 0,
		)
	);
	if ( is_wp_error( $categories ) || ! $categories ) {
		return;
	}
	if ( count( $categories ) > 1 ) {
		$default_category = (int) get_option( 'default_product_cat', 0 );
		$categories       = array_values(
			array_filter(
				$categories,
				static function ( $category ) use ( $default_category ) {
					return (int) $category->term_id !== $default_category && 'uncategorized' !== $category->slug;
				}
			)
		);
	}
	$categories = array_slice( $categories, 0, 8 );
	echo '<ul class="menu">';
	foreach ( $categories as $category ) {
		printf( '<li><a href="%1$s">%2$s</a></li>', esc_url( get_term_link( $category ) ), esc_html( $category->name ) );
	}
	echo '</ul>';
}

function hazels_cart_count() {
	return function_exists( 'WC' ) && WC()->cart ? WC()->cart->get_cart_contents_count() : 0;
}

function hazels_theme_image( $setting, $fallback ) {
	$image = hazels_get_option( $setting );
	return $image ? $image : get_template_directory_uri() . '/assets/images/client-products/' . $fallback;
}

function hazels_styled_heading( $text ) {
	$parts = array_map( 'trim', explode( '|', (string) $text, 2 ) );
	echo esc_html( $parts[0] );
	if ( ! empty( $parts[1] ) ) {
		echo '<br><em>' . esc_html( $parts[1] ) . '</em>';
	}
}
