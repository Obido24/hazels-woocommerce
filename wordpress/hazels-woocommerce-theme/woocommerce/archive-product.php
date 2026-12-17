<?php
/**
 * Product archive and product-category presentation.
 *
 * Commerce queries, ordering and pagination remain owned by WooCommerce.
 *
 * @package Hazels
 */

defined( 'ABSPATH' ) || exit;

get_header( 'shop' );

$hazels_categories = get_terms(
	array(
		'taxonomy'   => 'product_cat',
		'hide_empty' => true,
	)
);
$hazels_current_term = is_product_category() ? get_queried_object_id() : 0;
?>
<main id="primary" class="site-main hazels-commerce hazels-shop">
	<section class="shop-hero">
		<div class="section-shell">
			<span class="eyebrow"><?php echo is_product_category() ? esc_html__( 'Shop the category', 'hazels' ) : esc_html__( "The Hazel's menu", 'hazels' ); ?></span>
			<?php if ( is_shop() ) : ?><h1><?php esc_html_e( 'Find your next', 'hazels' ); ?><br><em><?php esc_html_e( 'delicious favourite.', 'hazels' ); ?></em></h1><?php else : ?><h1><?php woocommerce_page_title(); ?></h1><?php endif; ?>
			<?php if ( is_shop() ) : ?>
				<p><?php esc_html_e( 'Fresh bakery, confectionery, savoury bites and drinks—made in Gwarinpa and ready for your table.', 'hazels' ); ?></p>
			<?php else : ?>
				<?php do_action( 'woocommerce_archive_description' ); ?>
			<?php endif; ?>
		</div>
	</section>

	<section class="shop-layout section-shell section">
		<aside class="shop-sidebar" id="shop-sidebar">
			<div class="sidebar-head"><h2><?php esc_html_e( 'Shop by category', 'hazels' ); ?></h2><button id="close-filters" type="button" aria-label="<?php esc_attr_e( 'Close filters', 'hazels' ); ?>">×</button></div>
			<nav class="category-filters" aria-label="<?php esc_attr_e( 'Product categories', 'hazels' ); ?>">
				<a class="<?php echo is_shop() ? 'active' : ''; ?>" href="<?php echo esc_url( wc_get_page_permalink( 'shop' ) ); ?>"><span><?php esc_html_e( 'All products', 'hazels' ); ?></span></a>
				<?php if ( ! is_wp_error( $hazels_categories ) ) : ?>
					<?php foreach ( $hazels_categories as $hazels_category ) : ?>
						<a class="<?php echo $hazels_current_term === $hazels_category->term_id ? 'active' : ''; ?>" href="<?php echo esc_url( get_term_link( $hazels_category ) ); ?>"><span><?php echo esc_html( $hazels_category->name ); ?></span><span><?php echo esc_html( $hazels_category->count ); ?></span></a>
					<?php endforeach; ?>
				<?php endif; ?>
			</nav>
			<hr>
			<h3><?php esc_html_e( 'Need a custom order?', 'hazels' ); ?></h3>
			<p><?php esc_html_e( 'Talk to us about cakes, party trays and occasion boxes.', 'hazels' ); ?></p>
			<a class="text-link" href="<?php echo esc_url( hazels_whatsapp_url() ); ?>" target="_blank" rel="noopener noreferrer"><?php esc_html_e( 'Chat on WhatsApp', 'hazels' ); ?> →</a>
		</aside>

		<div class="shop-main">
			<?php do_action( 'woocommerce_before_main_content' ); ?>
			<?php if ( woocommerce_product_loop() ) : ?>
				<?php do_action( 'woocommerce_before_shop_loop' ); ?>
				<div class="shop-toolbar">
					<p><strong><?php echo esc_html( wc_get_loop_prop( 'total' ) ); ?></strong> <?php esc_html_e( 'freshly made products', 'hazels' ); ?></p>
					<div><button class="filter-toggle" id="filter-toggle" type="button" aria-controls="shop-sidebar" aria-expanded="false">☰ <?php esc_html_e( 'Categories', 'hazels' ); ?></button><?php woocommerce_catalog_ordering(); ?></div>
				</div>
				<?php woocommerce_product_loop_start(); ?>
					<?php while ( have_posts() ) : the_post(); ?>
						<?php wc_get_template_part( 'content', 'product' ); ?>
					<?php endwhile; ?>
				<?php woocommerce_product_loop_end(); ?>
				<?php do_action( 'woocommerce_after_shop_loop' ); ?>
				<?php woocommerce_pagination(); ?>
			<?php else : ?>
				<?php do_action( 'woocommerce_no_products_found' ); ?>
			<?php endif; ?>
			<?php do_action( 'woocommerce_after_main_content' ); ?>
		</div>
	</section>
</main>
<?php
get_footer( 'shop' );
