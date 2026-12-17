<?php
/**
 * Product result delegates markup and commerce behavior to WooCommerce.
 *
 * @package Hazels
 */

if ( function_exists( 'wc_get_template_part' ) ) {
	wc_get_template_part( 'content', 'product' );
}
