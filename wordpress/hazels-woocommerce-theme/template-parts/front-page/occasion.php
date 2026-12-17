<?php
/**
 * Occasion promotion.
 *
 * @package Hazels
 */
?>
<section class="occasion-band section-shell">
	<div class="occasion-content reveal">
		<span class="eyebrow light"><?php esc_html_e( 'Made for every occasion', 'hazels' ); ?></span>
		<h2><?php esc_html_e( 'From Monday mornings', 'hazels' ); ?><br><?php esc_html_e( 'to milestone moments.', 'hazels' ); ?></h2>
		<p><?php esc_html_e( "Breakfast at home, office sharing boxes, birthdays and celebrations—tell us the moment and we'll make it delicious.", 'hazels' ); ?></p>
		<a class="button button-white" href="<?php echo esc_url( home_url( '/contact/' ) ); ?>"><?php esc_html_e( 'Plan your order', 'hazels' ); ?> <span>↗</span></a>
	</div>
	<div class="occasion-images">
		<img src="<?php echo esc_url( hazels_theme_image( 'home_occasion_image_one', 'illustrative-donuts.png' ) ); ?>" alt="">
		<img src="<?php echo esc_url( hazels_theme_image( 'home_occasion_image_two', 'illustrative-small-chops.png' ) ); ?>" alt="">
	</div>
</section>
