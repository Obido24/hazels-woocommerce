<?php
/**
 * Empty result state.
 *
 * @package Hazels
 */
?>
<section class="no-results">
	<h2><?php esc_html_e( 'Nothing found', 'hazels' ); ?></h2>
	<p><?php esc_html_e( 'Try another search or browse the shop.', 'hazels' ); ?></p>
	<?php get_search_form(); ?>
</section>
