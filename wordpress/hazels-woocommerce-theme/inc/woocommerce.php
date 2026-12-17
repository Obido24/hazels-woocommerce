<?php
/**
 * WooCommerce integration boundary.
 *
 * Keep commerce behavior in WooCommerce. This file adapts wrappers, image
 * support and small presentation-oriented hook arguments only.
 *
 * @package Hazels
 */

function hazels_woocommerce_setup() {
	add_theme_support(
		'woocommerce',
		array(
			'thumbnail_image_width' => 760,
			'single_image_width'    => 1200,
			'product_grid'          => array(
				'default_rows'    => 4,
				'min_rows'        => 1,
				'max_rows'        => 8,
				'default_columns' => 4,
				'min_columns'     => 2,
				'max_columns'     => 4,
			),
		)
	);
	add_theme_support( 'wc-product-gallery-zoom' );
	add_theme_support( 'wc-product-gallery-lightbox' );
	add_theme_support( 'wc-product-gallery-slider' );
}
add_action( 'after_setup_theme', 'hazels_woocommerce_setup' );

function hazels_prepare_woocommerce_hooks() {
	if ( ! class_exists( 'WooCommerce' ) ) {
		return;
	}

	remove_action( 'woocommerce_before_main_content', 'woocommerce_output_content_wrapper', 10 );
	remove_action( 'woocommerce_after_main_content', 'woocommerce_output_content_wrapper_end', 10 );
	remove_action( 'woocommerce_before_shop_loop', 'woocommerce_result_count', 20 );
	remove_action( 'woocommerce_before_shop_loop', 'woocommerce_catalog_ordering', 30 );
	remove_action( 'woocommerce_after_shop_loop', 'woocommerce_pagination', 10 );

	if ( is_product() ) {
		remove_action( 'woocommerce_before_main_content', 'woocommerce_breadcrumb', 20 );
		remove_action( 'woocommerce_before_single_product_summary', 'woocommerce_show_product_sale_flash', 10 );
		remove_action( 'woocommerce_before_single_product_summary', 'woocommerce_show_product_images', 20 );
		remove_action( 'woocommerce_single_product_summary', 'woocommerce_template_single_title', 5 );
		remove_action( 'woocommerce_single_product_summary', 'woocommerce_template_single_rating', 10 );
		remove_action( 'woocommerce_single_product_summary', 'woocommerce_template_single_price', 10 );
		remove_action( 'woocommerce_single_product_summary', 'woocommerce_template_single_excerpt', 20 );
		remove_action( 'woocommerce_single_product_summary', 'woocommerce_template_single_add_to_cart', 30 );
		remove_action( 'woocommerce_single_product_summary', 'woocommerce_template_single_meta', 40 );
		remove_action( 'woocommerce_single_product_summary', 'woocommerce_template_single_sharing', 50 );
		remove_action( 'woocommerce_after_single_product_summary', 'woocommerce_output_product_data_tabs', 10 );
		remove_action( 'woocommerce_after_single_product_summary', 'woocommerce_upsell_display', 15 );
		remove_action( 'woocommerce_after_single_product_summary', 'woocommerce_output_related_products', 20 );
	}
}
add_action( 'wp', 'hazels_prepare_woocommerce_hooks' );

function hazels_loop_columns() {
	return 4;
}
add_filter( 'loop_shop_columns', 'hazels_loop_columns' );

function hazels_related_products_args( $args ) {
	$args['posts_per_page'] = 4;
	$args['columns']        = 4;
	return $args;
}
add_filter( 'woocommerce_output_related_products_args', 'hazels_related_products_args' );

/**
 * Replace WooCommerce's generic repeated panel heading with a quieter label.
 */
function hazels_product_description_heading() {
	return '';
}
add_filter( 'woocommerce_product_description_heading', 'hazels_product_description_heading' );

/**
 * Split the saved WooCommerce description into the compact information
 * sections used by the approved product preview.
 *
 * Product copy remains catalogue-owned; heading elements only define the
 * reusable section boundaries.
 *
 * @param string $description Product description HTML.
 * @return array<int, array{title:string,content:string}>
 */
function hazels_product_information_sections( $description ) {
	$description = trim( (string) $description );
	if ( '' === $description ) {
		return array();
	}

	$parts = preg_split( '/(<h[2-6][^>]*>.*?<\/h[2-6]>)/is', $description, -1, PREG_SPLIT_DELIM_CAPTURE | PREG_SPLIT_NO_EMPTY );
	if ( ! $parts ) {
		return array();
	}

	$sections = array();
	$title    = __( 'Description', 'hazels' );
	$content  = '';

	foreach ( $parts as $part ) {
		if ( preg_match( '/^<h[2-6][^>]*>(.*?)<\/h[2-6]>$/is', trim( $part ), $heading ) ) {
			if ( '' !== trim( wp_strip_all_tags( $content ) ) ) {
				$sections[] = array( 'title' => $title, 'content' => $content );
			}
			$title   = trim( wp_strip_all_tags( $heading[1] ) );
			$content = '';
			continue;
		}

		$content .= $part;
	}

	if ( '' !== trim( wp_strip_all_tags( $content ) ) ) {
		$sections[] = array( 'title' => $title, 'content' => $content );
	}

	return $sections;
}

/**
 * Add a small editorial introduction without replacing WooCommerce login logic.
 */
function hazels_account_login_intro() {
	if ( is_user_logged_in() ) {
		return;
	}
	?>
	<div class="account-login-intro">
		<span class="eyebrow"><?php esc_html_e( "Hazel's Treats", 'hazels' ); ?></span>
		<h2><?php esc_html_e( 'Welcome back.', 'hazels' ); ?></h2>
		<p><?php esc_html_e( 'Sign in to view your orders and manage your account.', 'hazels' ); ?></p>
	</div>
	<?php
}
add_action( 'woocommerce_before_customer_login_form', 'hazels_account_login_intro' );

function hazels_cart_link_fragment( $fragments ) {
	ob_start();
	?>
	<span class="cart-count" aria-hidden="true"><?php echo esc_html( hazels_cart_count() ); ?></span>
	<?php
	$fragments['span.cart-count'] = ob_get_clean();
	return $fragments;
}
add_filter( 'woocommerce_add_to_cart_fragments', 'hazels_cart_link_fragment' );

function hazels_products_per_page() {
	return 12;
}
add_filter( 'loop_shop_per_page', 'hazels_products_per_page' );

function hazels_product_search_post_type( $query ) {
	if ( is_admin() || ! $query->is_main_query() || ! $query->is_search() ) {
		return;
	}
	if ( isset( $_GET['post_type'] ) && 'product' === sanitize_key( wp_unslash( $_GET['post_type'] ) ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		$query->set( 'post_type', 'product' );
	}
}
add_action( 'pre_get_posts', 'hazels_product_search_post_type' );

function hazels_product_loop_classes( $classes, $product ) {
	$classes[] = 'hazels-product-card';
	if ( $product && $product->is_on_sale() ) {
		$classes[] = 'is-on-sale';
	}
	if ( $product && ! $product->is_in_stock() ) {
		$classes[] = 'is-out-of-stock';
	}
	return array_unique( $classes );
}
add_filter( 'woocommerce_post_class', 'hazels_product_loop_classes', 10, 2 );

/**
 * Whether a product is intentionally quoted rather than numerically priced.
 *
 * @param WC_Product|null $product Product object.
 * @return bool
 */
function hazels_is_price_on_request_product( $product ) {
	return $product instanceof WC_Product && 'yes' === $product->get_meta( '_hazels_price_on_request', true );
}

/**
 * Gives quotation products an explicit customer-facing price state.
 *
 * The catalogue keeps the numeric WooCommerce price empty, so these products
 * cannot be added to an order before Hazel's supplies a quotation.
 *
 * @param string     $price_html Existing price HTML.
 * @param WC_Product $product    Product object.
 * @return string
 */
function hazels_price_on_request_html( $price_html, $product ) {
	if ( hazels_is_price_on_request_product( $product ) ) {
		return '<span class="price-on-request">' . esc_html__( 'Price on request', 'hazels' ) . '</span>';
	}

	return $price_html;
}
add_filter( 'woocommerce_get_price_html', 'hazels_price_on_request_html', 10, 2 );

/**
 * Replaces the generic “Read more” label on quotation-product cards.
 *
 * @param string     $text    Existing button text.
 * @param WC_Product $product Product object.
 * @return string
 */
function hazels_price_request_loop_text( $text, $product ) {
	return hazels_is_price_on_request_product( $product ) ? __( 'Request price', 'hazels' ) : $text;
}
add_filter( 'woocommerce_product_add_to_cart_text', 'hazels_price_request_loop_text', 10, 2 );

/**
 * Accessible card action description for quotation products.
 *
 * @param string     $description Existing description.
 * @param WC_Product $product     Product object.
 * @return string
 */
function hazels_price_request_loop_description( $description, $product ) {
	if ( hazels_is_price_on_request_product( $product ) ) {
		return sprintf( __( 'Request the current price for %s', 'hazels' ), $product->get_name() );
	}

	return $description;
}
add_filter( 'woocommerce_product_add_to_cart_description', 'hazels_price_request_loop_description', 10, 2 );
