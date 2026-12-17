<?php
/**
 * Fallback template.
 *
 * @package Hazels
 */

get_header();
?>
<main id="primary" class="site-main section section-shell">
	<?php if ( have_posts() ) : ?>
		<div class="archive-grid">
			<?php while ( have_posts() ) : the_post(); ?>
				<?php get_template_part( 'template-parts/content/content' ); ?>
			<?php endwhile; ?>
		</div>
		<?php the_posts_pagination(); ?>
	<?php else : ?>
		<?php get_template_part( 'template-parts/content/content', 'none' ); ?>
	<?php endif; ?>
</main>
<?php
get_footer();
