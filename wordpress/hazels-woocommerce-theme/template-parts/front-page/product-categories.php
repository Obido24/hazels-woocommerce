<?php
/**
 * Dynamic WooCommerce category section.
 *
 * @package Hazels
 */

if ( ! taxonomy_exists( 'product_cat' ) ) {
	return;
}

$hazels_categories = get_terms(
	array(
		'taxonomy'   => 'product_cat',
		'hide_empty' => true,
		'number'     => 0,
	)
);

if ( ! is_wp_error( $hazels_categories ) ) {
	$hazels_approved_order = array( 'cakes', 'breads', 'pastries', 'ready-to-eat-snacks', 'small-chops', 'fresh-juices' );
	$hazels_categories     = array_values(
		array_filter(
			$hazels_categories,
			static function ( $category ) use ( $hazels_approved_order ) {
				return in_array( $category->slug, $hazels_approved_order, true );
			}
		)
	);
	usort(
		$hazels_categories,
		static function ( $first, $second ) use ( $hazels_approved_order ) {
			return array_search( $first->slug, $hazels_approved_order, true ) <=> array_search( $second->slug, $hazels_approved_order, true );
		}
	);
}

if ( is_wp_error( $hazels_categories ) || ! $hazels_categories ) {
	return;
}
?>
<section class="section section-shell home-category-section">
	<div class="section-heading split-heading">
		<div><span class="eyebrow"><?php esc_html_e( 'Find your favourite', 'hazels' ); ?></span><h2><?php esc_html_e( 'A treat for every', 'hazels' ); ?><br><em><?php esc_html_e( 'kind of craving.', 'hazels' ); ?></em></h2></div>
		<a class="text-link" href="<?php echo esc_url( wc_get_page_permalink( 'shop' ) ); ?>"><?php esc_html_e( 'Explore all categories', 'hazels' ); ?> <span>→</span></a>
	</div>
	<div class="category-grid">
		<?php foreach ( $hazels_categories as $hazels_category ) : ?>
			<?php
			$hazels_thumbnail_id = get_term_meta( $hazels_category->term_id, 'thumbnail_id', true );
			$hazels_image_url    = $hazels_thumbnail_id ? wp_get_attachment_image_url( $hazels_thumbnail_id, 'large' ) : wc_placeholder_img_src( 'large' );
			?>
			<a class="category-card" href="<?php echo esc_url( get_term_link( $hazels_category ) ); ?>">
				<img src="<?php echo esc_url( $hazels_image_url ); ?>" alt="<?php echo esc_attr( $hazels_category->name ); ?>" loading="lazy">
				<div><h3><?php echo esc_html( $hazels_category->name ); ?></h3><span>↗</span></div>
			</a>
		<?php endforeach; ?>
	</div>
</section>
