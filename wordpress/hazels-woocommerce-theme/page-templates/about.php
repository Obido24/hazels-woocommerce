<?php
/**
 * Template Name: Hazel's About Page
 *
 * @package Hazels
 */

get_header();

while ( have_posts() ) :
	the_post();
	$hazels_intro = has_excerpt() ? get_the_excerpt() : __( "Hazel's Treats & Confectioneries is a Gwarinpa bakery bringing honest ingredients, memorable flavour and beautiful presentation to everyday meals and special occasions.", 'hazels' );
	$hazels_hero  = has_post_thumbnail() ? get_the_post_thumbnail_url( get_the_ID(), 'hazels-feature' ) : hazels_theme_image( 'about_hero_image', 'hazels-bakery-rack.png' );
	?>
	<main id="primary" class="site-main hazels-about">
		<section class="page-hero about-hero section-shell">
			<div><span class="eyebrow"><?php esc_html_e( 'Our story', 'hazels' ); ?></span><h1><?php esc_html_e( 'Made with care.', 'hazels' ); ?><br><em><?php esc_html_e( 'Served with joy.', 'hazels' ); ?></em></h1><p><?php echo esc_html( $hazels_intro ); ?></p></div>
			<div class="page-hero-image"><img src="<?php echo esc_url( $hazels_hero ); ?>" alt=""><span class="image-label"><?php esc_html_e( 'From our kitchen in Abuja', 'hazels' ); ?></span></div>
		</section>

		<section class="story-grid section section-shell">
			<div><span class="eyebrow"><?php esc_html_e( 'More than a bakery', 'hazels' ); ?></span><h2><?php esc_html_e( 'Food that feels', 'hazels' ); ?><br><em><?php esc_html_e( 'like home.', 'hazels' ); ?></em></h2></div>
			<div class="entry-content">
				<?php if ( trim( get_the_content() ) ) : ?><?php the_content(); ?><?php else : ?>
					<p class="lead"><?php esc_html_e( "Founded by Ngozi Nancy Otokina, Hazel's began with a simple belief: the food we share should be fresh, natural and full of delight.", 'hazels' ); ?></p>
					<p><?php esc_html_e( 'Today, our menu brings together soft commercial breads, special loaves, cakes, pastries, ready-to-eat snacks, African small chops, smoothies and fresh juices—all prepared for the rhythms and celebrations of our Abuja community.', 'hazels' ); ?></p>
				<?php endif; ?>
			</div>
		</section>

		<section class="values-section section-shell">
			<div class="section-heading centered"><span class="eyebrow light"><?php esc_html_e( 'What guides us', 'hazels' ); ?></span><h2><?php esc_html_e( 'Simple values.', 'hazels' ); ?><br><em><?php esc_html_e( 'Remarkable treats.', 'hazels' ); ?></em></h2></div>
			<div class="values-grid">
				<article><span>01</span><h3><?php esc_html_e( 'Freshness first', 'hazels' ); ?></h3><p><?php esc_html_e( 'Small-batch preparation and thoughtful delivery keep every order at its best.', 'hazels' ); ?></p></article>
				<article><span>02</span><h3><?php esc_html_e( 'Naturally delicious', 'hazels' ); ?></h3><p><?php esc_html_e( 'Our recipes are 100% natural and additive-free, with flavour doing the talking.', 'hazels' ); ?></p></article>
				<article><span>03</span><h3><?php esc_html_e( 'Made beautifully', 'hazels' ); ?></h3><p><?php esc_html_e( 'Every cake, box and bottle should look as wonderful as it tastes.', 'hazels' ); ?></p></article>
				<article><span>04</span><h3><?php esc_html_e( 'For every table', 'hazels' ); ?></h3><p><?php esc_html_e( 'Wide-ranging choices for breakfasts, busy days, gatherings and milestones.', 'hazels' ); ?></p></article>
			</div>
		</section>

		<section class="founder section section-shell">
			<div class="founder-visual"><img src="<?php echo esc_url( hazels_theme_image( 'about_founder_image', 'hazels-coconut-bread-buns-02.png' ) ); ?>" alt=""><span><?php esc_html_e( "Hazel's bakery imagery", 'hazels' ); ?></span></div>
			<div><span class="eyebrow"><?php esc_html_e( 'Meet the founder', 'hazels' ); ?></span><h2><?php hazels_styled_heading( hazels_get_option( 'about_founder_name', 'Ngozi Nancy|Otokina' ) ); ?></h2><p><?php echo esc_html( hazels_get_option( 'about_founder_text', "Behind Hazel's is a passion for feeding people well and making every order feel personal." ) ); ?></p><a class="button button-primary" href="<?php echo esc_url( hazels_page_url( 'contact' ) ); ?>"><?php esc_html_e( 'Say hello', 'hazels' ); ?> <span>↗</span></a></div>
		</section>

		<section class="section-shell mini-cta"><div><span class="eyebrow light"><?php esc_html_e( 'Taste the difference', 'hazels' ); ?></span><h2><?php esc_html_e( 'Ready for something fresh?', 'hazels' ); ?></h2></div><div class="button-row"><a class="button button-white" href="<?php echo esc_url( function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'shop' ) : home_url( '/shop/' ) ); ?>"><?php esc_html_e( 'Browse the menu', 'hazels' ); ?> <span>↗</span></a><a class="button button-outline-white" href="<?php echo esc_url( hazels_order_journey_url() ); ?>"><?php esc_html_e( 'Order on WhatsApp', 'hazels' ); ?></a></div></section>
	</main>
	<?php
endwhile;

get_footer();
