<?php
/**
 * Approved product-card presentation backed by a WC_Product object.
 *
 * @package Hazels
 */

defined( 'ABSPATH' ) || exit;

global $product;

if ( ! is_a( $product, 'WC_Product' ) || ! $product->is_visible() ) {
	return;
}

$hazels_terms    = get_the_terms( $product->get_id(), 'product_cat' );
$hazels_category = $hazels_terms && ! is_wp_error( $hazels_terms ) ? $hazels_terms[0]->name : '';
$hazels_classes  = array( 'product-card' );
$hazels_classes[] = $product->is_on_sale() ? 'is-on-sale' : '';
$hazels_classes[] = $product->is_in_stock() ? '' : 'is-out-of-stock';

$hazels_add_classes = array( 'button', 'quick-add', 'product_type_' . $product->get_type() );
if ( $product->supports( 'ajax_add_to_cart' ) && $product->is_purchasable() && $product->is_in_stock() ) {
	$hazels_add_classes[] = 'add_to_cart_button';
	$hazels_add_classes[] = 'ajax_add_to_cart';
}
?>
<li <?php wc_product_class( array_filter( $hazels_classes ), $product ); ?>>
	<div class="product-media">
		<a href="<?php echo esc_url( $product->get_permalink() ); ?>" aria-label="<?php echo esc_attr( sprintf( __( 'View %s', 'hazels' ), $product->get_name() ) ); ?>">
			<?php echo wp_kses_post( $product->get_image( 'woocommerce_thumbnail', array( 'loading' => 'lazy' ) ) ); ?>
			<?php if ( ! $product->is_in_stock() ) : ?><span class="product-tag stock-tag"><?php esc_html_e( 'Out of stock', 'hazels' ); ?></span><?php elseif ( $product->is_on_sale() ) : ?><span class="product-tag sale-tag"><?php esc_html_e( 'Sale', 'hazels' ); ?></span><?php endif; ?>
		</a>
		<a href="<?php echo esc_url( $product->add_to_cart_url() ); ?>" data-quantity="1" class="<?php echo esc_attr( implode( ' ', $hazels_add_classes ) ); ?>" data-product_id="<?php echo esc_attr( $product->get_id() ); ?>" data-product_sku="<?php echo esc_attr( $product->get_sku() ); ?>" aria-label="<?php echo esc_attr( $product->add_to_cart_description() ); ?>" rel="nofollow"><span class="cart-plus">+</span><span class="add-label"><?php echo esc_html( $product->add_to_cart_text() ); ?></span></a>
	</div>
	<div class="product-meta">
		<?php if ( $hazels_category ) : ?><small><?php echo esc_html( $hazels_category ); ?></small><?php endif; ?>
		<h3><a href="<?php echo esc_url( $product->get_permalink() ); ?>"><?php echo esc_html( $product->get_name() ); ?></a></h3>
		<div class="product-price"><?php echo wp_kses_post( $product->get_price_html() ); ?></div>
	</div>
</li>
