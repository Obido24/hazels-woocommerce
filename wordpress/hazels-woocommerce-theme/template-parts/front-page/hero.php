<?php
/**
 * Approved home hero structure with owner-editable page fields.
 *
 * @package Hazels
 */

$hazels_page_id = get_queried_object_id();
$hazels_title   = hazels_get_option( 'hero_title', __( 'Joy, baked|beautifully.', 'hazels' ) );
$hazels_excerpt = hazels_get_option( 'hero_text', __( "From soft, golden breads to celebration cakes and vibrant fresh juices—every Hazel's order is made naturally, generously and just for you.", 'hazels' ) );
$hazels_image   = $hazels_page_id ? get_the_post_thumbnail_url( $hazels_page_id, 'hazels-feature' ) : '';
$hazels_shop    = function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'shop' ) : home_url( '/shop/' );

$hazels_image   = $hazels_image ?: get_template_directory_uri() . '/assets/images/client-products/illustrative-celebration-cake.png';
$hazels_feature = array();
if ( class_exists( 'WooCommerce' ) ) {
	$hazels_feature = wc_get_products( array( 'limit' => 1, 'featured' => true, 'status' => 'publish' ) );
	if ( ! $hazels_feature ) {
		$hazels_feature = wc_get_products( array( 'limit' => 1, 'orderby' => 'date', 'order' => 'DESC', 'status' => 'publish' ) );
	}
}
?>
<section class="hero section-shell">
	<div class="hero-copy reveal">
		<span class="eyebrow"><span>✦</span> <?php esc_html_e( 'Baked fresh in Gwarinpa, Abuja', 'hazels' ); ?></span>
		<h1><?php hazels_styled_heading( $hazels_title ); ?></h1>
		<p><?php echo esc_html( $hazels_excerpt ); ?></p>
		<div class="button-row">
			<a class="button button-primary" href="<?php echo esc_url( $hazels_shop ); ?>"><?php esc_html_e( 'Shop fresh treats', 'hazels' ); ?> <span>↗</span></a>
			<a class="button button-light" href="<?php echo esc_url( hazels_order_journey_url() ); ?>"><?php esc_html_e( 'Order on WhatsApp', 'hazels' ); ?> <span>↗</span></a>
		</div>
		<div class="hero-proof">
			<span class="proof-mark" aria-hidden="true">✦</span>
			<p><strong><?php esc_html_e( 'Made daily', 'hazels' ); ?></strong><br><?php esc_html_e( 'with 100% natural ingredients', 'hazels' ); ?></p>
		</div>
	</div>
	<div class="hero-visual reveal delay-1">
		<div class="hero-orbit orbit-one"><?php esc_html_e( 'Fresh', 'hazels' ); ?><br><strong><?php esc_html_e( 'Daily', 'hazels' ); ?></strong></div>
		<img class="hero-main-image" src="<?php echo esc_url( $hazels_image ); ?>" alt="">
		<?php if ( $hazels_feature ) : ?>
			<?php $hazels_product = $hazels_feature[0]; ?>
			<a class="floating-card" href="<?php echo esc_url( $hazels_product->get_permalink() ); ?>">
				<?php echo wp_kses_post( $hazels_product->get_image( 'woocommerce_thumbnail' ) ); ?>
				<div><small><?php esc_html_e( 'Freshly made', 'hazels' ); ?></small><strong><?php echo esc_html( $hazels_product->get_name() ); ?></strong><span><?php echo wp_kses_post( $hazels_product->get_price_html() ); ?></span></div>
			</a>
		<?php endif; ?>
		<svg class="doodle" viewBox="0 0 130 90" aria-hidden="true"><path d="M5 65c35 20 85 3 111-55M99 8l19 2-2 19"/></svg>
	</div>
</section>
<section class="trust-strip" aria-label="<?php esc_attr_e( 'Brand promises', 'hazels' ); ?>">
	<div><span>✦</span> <?php esc_html_e( 'Made fresh to order', 'hazels' ); ?></div>
	<div><span>✦</span> <?php esc_html_e( 'Natural ingredients', 'hazels' ); ?></div>
	<div><span>✦</span> <?php esc_html_e( 'Beautifully presented', 'hazels' ); ?></div>
	<div><span>✦</span> <?php echo esc_html( hazels_get_option( 'delivery_message', 'Delivery across FCT • Pickup in Gwarinpa' ) ); ?></div>
</section>
