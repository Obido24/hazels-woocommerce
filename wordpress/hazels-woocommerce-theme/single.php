<?php
/**
 * Non-product single post template. WooCommerce owns product singles.
 *
 * @package Hazels
 */

get_header();
?>
<main id="primary" class="site-main section section-shell">
	<?php while ( have_posts() ) : the_post(); ?>
		<?php get_template_part( 'template-parts/content/content' ); ?>
		<?php the_post_navigation(); ?>
		<?php if ( comments_open() || get_comments_number() ) { comments_template(); } ?>
	<?php endwhile; ?>
</main>
<?php
get_footer();
