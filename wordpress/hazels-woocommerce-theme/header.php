<?php
/**
 * Site header.
 *
 * @package Hazels
 */
?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<?php $hazels_announcement = hazels_get_option( 'announcement' ); ?>
<?php if ( $hazels_announcement ) : ?>
	<div class="site-announcement"><div class="section-shell"><?php echo esc_html( $hazels_announcement ); ?></div></div>
<?php endif; ?>
<header class="site-header" id="site-header">
	<div class="header-inner section-shell">
		<?php hazels_logo(); ?>
		<nav class="main-nav" id="main-nav" aria-label="<?php esc_attr_e( 'Primary navigation', 'hazels' ); ?>">
			<?php
			wp_nav_menu(
				array(
					'theme_location' => 'primary',
					'container'      => false,
					'fallback_cb'    => 'hazels_fallback_menu',
					'depth'          => 2,
				)
			);
			?>
		</nav>
		<div class="header-actions">
			<button class="icon-button search-button" type="button" aria-label="<?php esc_attr_e( 'Open search', 'hazels' ); ?>" aria-expanded="false" aria-controls="header-search">
				<svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="11" cy="11" r="6.5"/><path d="m16 16 4 4"/></svg>
			</button>
			<?php if ( function_exists( 'wc_get_page_permalink' ) ) : ?>
				<a class="icon-button account-link" href="<?php echo esc_url( wc_get_page_permalink( 'myaccount' ) ); ?>" aria-label="<?php esc_attr_e( 'My account', 'hazels' ); ?>">
					<svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="8" r="3.5"/><path d="M5.5 20a6.5 6.5 0 0 1 13 0"/></svg>
				</a>
			<?php endif; ?>
			<a class="icon-button cart-link" href="<?php echo esc_url( function_exists( 'wc_get_cart_url' ) ? wc_get_cart_url() : home_url( '/' ) ); ?>" aria-label="<?php esc_attr_e( 'View shopping cart', 'hazels' ); ?>">
				<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M6.5 8.5h11l1 11h-13l1-11Z"/><path d="M9 9V6.5a3 3 0 0 1 6 0V9"/></svg>
				<span class="cart-count" aria-hidden="true"><?php echo esc_html( hazels_cart_count() ); ?></span>
			</a>
			<a class="button button-primary header-order" href="<?php echo esc_url( hazels_order_journey_url() ); ?>"><?php esc_html_e( 'Order now', 'hazels' ); ?> <span>↗</span></a>
			<button class="menu-toggle" id="menu-toggle" type="button" aria-label="<?php esc_attr_e( 'Open menu', 'hazels' ); ?>" aria-expanded="false" aria-controls="main-nav"><span></span><span></span><span></span></button>
		</div>
	</div>
	<div class="header-search section-shell" id="header-search" hidden>
		<?php get_search_form(); ?>
	</div>
</header>
