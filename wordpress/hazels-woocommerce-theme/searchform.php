<?php
/**
 * Accessible site/product search form.
 *
 * @package Hazels
 */

$hazels_search_id = wp_unique_id( 'search-field-' );
?>
<form role="search" method="get" class="search-form" action="<?php echo esc_url( home_url( '/' ) ); ?>">
	<label for="<?php echo esc_attr( $hazels_search_id ); ?>" class="screen-reader-text"><?php esc_html_e( 'Search for:', 'hazels' ); ?></label>
	<input type="search" id="<?php echo esc_attr( $hazels_search_id ); ?>" class="search-field" placeholder="<?php esc_attr_e( 'Search products and pages…', 'hazels' ); ?>" value="<?php echo esc_attr( get_search_query() ); ?>" name="s">
	<?php if ( class_exists( 'WooCommerce' ) ) : ?><input type="hidden" name="post_type" value="product"><?php endif; ?>
	<button type="submit" class="button button-primary"><?php esc_html_e( 'Search', 'hazels' ); ?></button>
</form>
