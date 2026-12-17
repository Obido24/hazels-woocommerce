<?php
/**
 * Approved single-product composition backed entirely by WooCommerce.
 *
 * @package Hazels
 */

defined( 'ABSPATH' ) || exit;

global $product;

do_action( 'woocommerce_before_single_product' );

if ( post_password_required() ) {
	echo get_the_password_form(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	return;
}

$hazels_terms    = get_the_terms( $product->get_id(), 'product_cat' );
$hazels_category = $hazels_terms && ! is_wp_error( $hazels_terms ) ? $hazels_terms[0]->name : __( 'Fresh from our kitchen', 'hazels' );
$hazels_stock    = wc_get_stock_html( $product );
$hazels_sections = hazels_product_information_sections( $product->get_description() );
$hazels_tabs     = apply_filters( 'woocommerce_product_tabs', array() );
unset( $hazels_tabs['description'] );
?>
<article id="product-<?php the_ID(); ?>" <?php wc_product_class( '', $product ); ?>>
	<section class="product-detail section-shell section">
		<div class="product-gallery">
			<?php do_action( 'woocommerce_before_single_product_summary' ); ?>
			<?php if ( $product->is_on_sale() ) : ?><?php woocommerce_show_product_sale_flash(); ?><?php endif; ?>
			<?php woocommerce_show_product_images(); ?>
		</div>
		<div class="product-info summary entry-summary">
			<?php woocommerce_breadcrumb(); ?>
			<span class="eyebrow"><?php echo esc_html( $hazels_category ); ?></span>
			<?php woocommerce_template_single_title(); ?>
			<?php if ( wc_review_ratings_enabled() && $product->get_rating_count() ) : ?><?php woocommerce_template_single_rating(); ?><?php endif; ?>
			<?php woocommerce_template_single_price(); ?>
			<?php woocommerce_template_single_excerpt(); ?>
			<?php if ( $hazels_stock ) : ?><div class="product-stock"><?php echo wp_kses_post( $hazels_stock ); ?></div><?php endif; ?>
			<?php if ( hazels_is_price_on_request_product( $product ) ) : ?>
				<a class="button button-primary price-request-cta" href="<?php echo esc_url( hazels_whatsapp_url( sprintf( __( "Hello Hazel's, I would like to request the current price for %s.", 'hazels' ), $product->get_name() ) ) ); ?>" target="_blank" rel="noopener noreferrer"><?php esc_html_e( 'Request cake price on WhatsApp', 'hazels' ); ?> ↗</a>
				<p class="price-request-note"><?php esc_html_e( 'The final price is confirmed before an order is accepted.', 'hazels' ); ?></p>
			<?php else : ?>
				<?php woocommerce_template_single_add_to_cart(); ?>
				<a class="whatsapp-order" href="<?php echo esc_url( function_exists( 'wc_get_cart_url' ) ? wc_get_cart_url() : hazels_order_journey_url() ); ?>"><?php esc_html_e( 'Add to cart above, then order on WhatsApp', 'hazels' ); ?> →</a>
			<?php endif; ?>
			<div class="product-assurances">
				<div><span>✦</span><p><strong><?php esc_html_e( 'Freshly prepared', 'hazels' ); ?></strong><br><?php esc_html_e( 'Made with care in Abuja', 'hazels' ); ?></p></div>
				<div><span>♡</span><p><strong><?php esc_html_e( 'Secure checkout', 'hazels' ); ?></strong><br><?php esc_html_e( 'WooCommerce-powered ordering', 'hazels' ); ?></p></div>
			</div>
			<?php woocommerce_template_single_meta(); ?>
			<?php if ( $hazels_sections || $hazels_tabs ) : ?>
				<div class="product-information" aria-label="<?php esc_attr_e( 'Product information', 'hazels' ); ?>">
					<?php foreach ( $hazels_sections as $hazels_index => $hazels_section ) : ?>
						<details class="product-information-block" <?php echo 0 === $hazels_index ? 'open' : ''; ?>>
							<summary><?php echo esc_html( $hazels_section['title'] ); ?></summary>
							<div class="product-information-copy"><?php echo wp_kses_post( apply_filters( 'the_content', $hazels_section['content'] ) ); ?></div>
						</details>
					<?php endforeach; ?>
					<?php foreach ( $hazels_tabs as $hazels_tab_key => $hazels_tab ) : ?>
						<?php if ( ! empty( $hazels_tab['callback'] ) && is_callable( $hazels_tab['callback'] ) ) : ?>
							<details class="product-information-block product-information-<?php echo esc_attr( $hazels_tab_key ); ?>">
								<summary><?php echo wp_kses_post( apply_filters( 'woocommerce_product_' . $hazels_tab_key . '_tab_title', $hazels_tab['title'], $hazels_tab_key ) ); ?></summary>
								<div class="product-information-copy"><?php call_user_func( $hazels_tab['callback'], $hazels_tab_key, $hazels_tab ); ?></div>
							</details>
						<?php endif; ?>
					<?php endforeach; ?>
				</div>
			<?php endif; ?>
		</div>
	</section>

	<section class="section section-shell related">
		<div class="section-heading centered"><span class="eyebrow"><?php esc_html_e( 'You may also love', 'hazels' ); ?></span><h2><?php esc_html_e( "More from Hazel's kitchen.", 'hazels' ); ?></h2></div>
		<?php woocommerce_output_related_products(); ?>
	</section>
</article>
<?php do_action( 'woocommerce_after_single_product' ); ?>
