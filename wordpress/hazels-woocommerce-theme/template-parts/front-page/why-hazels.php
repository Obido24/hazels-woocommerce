<?php
/**
 * Hazel's difference section.
 *
 * @package Hazels
 */
?>
<section class="section section-shell why-wrap">
	<div class="why-image reveal">
		<img src="<?php echo esc_url( hazels_theme_image( 'home_why_image', 'hazels-bakery-rack.png' ) ); ?>" alt="">
		<div class="quality-seal"><strong>100%</strong><span><?php esc_html_e( 'natural & additive-free', 'hazels' ); ?></span></div>
	</div>
	<div class="why-copy reveal delay-1">
		<span class="eyebrow light"><?php esc_html_e( "The Hazel's difference", 'hazels' ); ?></span>
		<h2><?php hazels_styled_heading( hazels_get_option( 'home_why_title', 'Good food begins with|honest ingredients.' ) ); ?></h2>
		<p><?php echo esc_html( hazels_get_option( 'home_why_text', 'We make every loaf, cake and savoury bite with care—never cutting corners on freshness, flavour or presentation.' ) ); ?></p>
		<div class="benefit-list">
			<article><span>01</span><div><h3><?php esc_html_e( 'Freshly made', 'hazels' ); ?></h3><p><?php esc_html_e( 'Prepared in small batches for flavour you can taste.', 'hazels' ); ?></p></div></article>
			<article><span>02</span><div><h3><?php esc_html_e( 'Quality ingredients', 'hazels' ); ?></h3><p><?php esc_html_e( 'Natural, additive-free recipes made with ingredients we trust.', 'hazels' ); ?></p></div></article>
			<article><span>03</span><div><h3><?php esc_html_e( 'Made for your moment', 'hazels' ); ?></h3><p><?php esc_html_e( "Everyday favourites and centrepieces for life's celebrations.", 'hazels' ); ?></p></div></article>
		</div>
		<a class="button button-white" href="<?php echo esc_url( hazels_page_url( 'about-us' ) ); ?>"><?php esc_html_e( 'Our story', 'hazels' ); ?> <span>↗</span></a>
	</div>
</section>
