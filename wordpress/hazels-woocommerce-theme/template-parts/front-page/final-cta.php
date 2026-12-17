<?php
/**
 * Final homepage call to action.
 *
 * @package Hazels
 */

$hazels_shop = function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'shop' ) : home_url( '/shop/' );
?>
<section class="section-shell final-cta">
	<div class="cta-copy"><span class="eyebrow light"><?php esc_html_e( 'Something delicious is waiting', 'hazels' ); ?></span><h2><?php hazels_styled_heading( hazels_get_option( 'home_final_title', 'Freshly made. Beautifully served.|Made for you.' ) ); ?></h2><div class="button-row"><a class="button button-white" href="<?php echo esc_url( $hazels_shop ); ?>"><?php esc_html_e( 'Shop now', 'hazels' ); ?> <span>↗</span></a><a class="button button-outline-white" href="<?php echo esc_url( hazels_order_journey_url() ); ?>"><?php esc_html_e( 'Order on WhatsApp', 'hazels' ); ?></a></div></div>
	<img src="<?php echo esc_url( hazels_theme_image( 'home_final_image', 'hazels-cheese-roll.png' ) ); ?>" alt="">
</section>
