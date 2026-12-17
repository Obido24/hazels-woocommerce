<?php
/**
 * Page content.
 *
 * @package Hazels
 */
?>
<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
	<header class="entry-header"><span class="eyebrow"><?php esc_html_e( "Hazel's Treats", 'hazels' ); ?></span><?php the_title( '<h1>', '</h1>' ); ?></header>
	<div class="entry-content"><?php the_content(); ?><?php wp_link_pages(); ?></div>
</article>
