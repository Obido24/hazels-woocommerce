<?php
/**
 * Generic content card.
 *
 * @package Hazels
 */
?>
<article id="post-<?php the_ID(); ?>" <?php post_class( 'content-card' ); ?>>
	<?php if ( has_post_thumbnail() ) : ?>
		<a class="content-card-image" href="<?php the_permalink(); ?>"><?php the_post_thumbnail( 'large' ); ?></a>
	<?php endif; ?>
	<div class="content-card-copy">
		<?php the_title( '<h2><a href="' . esc_url( get_permalink() ) . '">', '</a></h2>' ); ?>
		<?php the_excerpt(); ?>
	</div>
</article>
