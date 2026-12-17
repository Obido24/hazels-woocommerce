<?php
/**
 * Search results.
 *
 * WooCommerce product results retain product objects and can be refined in
 * Stage 3 without introducing a second search system.
 *
 * @package Hazels
 */

get_header();
$hazels_product_search = class_exists( 'WooCommerce' ) && 'product' === get_query_var( 'post_type' );
?>
<main id="primary" class="site-main section section-shell">
	<header class="archive-header">
		<span class="eyebrow"><?php esc_html_e( 'Search', 'hazels' ); ?></span>
		<h1><?php printf( esc_html__( 'Results for “%s”', 'hazels' ), esc_html( get_search_query() ) ); ?></h1>
	</header>
	<?php if ( have_posts() ) : ?>
		<?php if ( $hazels_product_search ) : ?>
			<?php woocommerce_product_loop_start(); ?>
				<?php while ( have_posts() ) : the_post(); ?>
					<?php wc_get_template_part( 'content', 'product' ); ?>
				<?php endwhile; ?>
			<?php woocommerce_product_loop_end(); ?>
		<?php else : ?>
			<div class="archive-grid">
				<?php while ( have_posts() ) : the_post(); ?>
					<?php get_template_part( 'template-parts/content/content' ); ?>
				<?php endwhile; ?>
			</div>
		<?php endif; ?>
		<?php the_posts_pagination(); ?>
	<?php else : ?>
		<?php get_template_part( 'template-parts/content/content', 'none' ); ?>
	<?php endif; ?>
</main>
<?php
get_footer();
