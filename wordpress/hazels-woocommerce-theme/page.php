<?php
/**
 * Default page template.
 *
 * @package Hazels
 */

get_header();
?>
<main id="primary" class="site-main section section-shell">
	<?php while ( have_posts() ) : the_post(); ?>
		<?php get_template_part( 'template-parts/content/content', 'page' ); ?>
	<?php endwhile; ?>
</main>
<?php
get_footer();
