<?php
/**
 * Approved front page architecture.
 *
 * @package Hazels
 */

get_header();
?>
<main id="primary" class="site-main hazels-front-page">
	<?php get_template_part( 'template-parts/front-page/hero' ); ?>
	<?php get_template_part( 'template-parts/front-page/product-categories' ); ?>
	<?php get_template_part( 'template-parts/front-page/why-hazels' ); ?>
	<?php get_template_part( 'template-parts/front-page/featured-products' ); ?>
	<?php get_template_part( 'template-parts/front-page/occasion' ); ?>
	<?php get_template_part( 'template-parts/front-page/testimonials' ); ?>
	<?php get_template_part( 'template-parts/front-page/final-cta' ); ?>
</main>
<?php
get_footer();
