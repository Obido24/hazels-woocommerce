<?php
/**
 * Dynamic featured-products section.
 *
 * @package Hazels
 */

if ( ! class_exists( 'WC_Product_Query' ) ) {
	return;
}

$hazels_query = new WC_Product_Query(
	array(
		'limit'    => 4,
		'status'   => 'publish',
		'featured' => true,
		'return'   => 'objects',
	)
);
$hazels_products = $hazels_query->get_products();

$hazels_approved_order = array( 'hazels-coconut-bread', 'cheese-roll', 'hazels-family-loaf', 'hazels-chin-chin' );
usort(
	$hazels_products,
	static function ( $first, $second ) use ( $hazels_approved_order ) {
		$first_position  = array_search( $first->get_slug(), $hazels_approved_order, true );
		$second_position = array_search( $second->get_slug(), $hazels_approved_order, true );
		$first_position  = false === $first_position ? PHP_INT_MAX : $first_position;
		$second_position = false === $second_position ? PHP_INT_MAX : $second_position;
		return $first_position <=> $second_position;
	}
);

if ( ! $hazels_products ) {
	return;
}
?>
<section class="section section-shell products-section home-featured-section">
	<div class="section-heading centered"><span class="eyebrow"><?php esc_html_e( 'Fresh from our kitchen', 'hazels' ); ?></span><h2><?php esc_html_e( 'The treats Abuja', 'hazels' ); ?><br><em><?php esc_html_e( 'keeps coming back for.', 'hazels' ); ?></em></h2></div>
	<ul class="products columns-4 product-grid" aria-label="<?php esc_attr_e( 'Featured products', 'hazels' ); ?>">
		<?php foreach ( $hazels_products as $hazels_product ) : ?>
			<?php
			$post_object        = get_post( $hazels_product->get_id() );
			$GLOBALS['post'] = $post_object; // phpcs:ignore WordPress.WP.GlobalVariablesOverride.Prohibited
			$GLOBALS['product'] = $hazels_product; // phpcs:ignore WordPress.WP.GlobalVariablesOverride.Prohibited
			setup_postdata( $post_object );
			wc_get_template_part( 'content', 'product' );
			?>
		<?php endforeach; ?>
	</ul>
	<?php wp_reset_postdata(); ?>
	<div class="center-action"><a class="button button-dark" href="<?php echo esc_url( wc_get_page_permalink( 'shop' ) ); ?>"><?php esc_html_e( 'Shop all products', 'hazels' ); ?> <span>↗</span></a></div>
</section>
