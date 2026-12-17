<?php
/**
 * 404 template.
 *
 * @package Hazels
 */

get_header();
?>
<main id="primary" class="site-main section section-shell error-404">
	<span class="eyebrow">404</span>
	<h1><?php esc_html_e( 'This treat has wandered off.', 'hazels' ); ?></h1>
	<p><?php esc_html_e( 'Try a search or return to the shop.', 'hazels' ); ?></p>
	<?php get_search_form(); ?>
	<a class="button button-primary" href="<?php echo esc_url( function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'shop' ) : home_url( '/' ) ); ?>"><?php esc_html_e( 'Visit the shop', 'hazels' ); ?></a>
</main>
<?php
get_footer();
