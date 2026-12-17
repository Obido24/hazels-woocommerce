# Hazel's WooCommerce Theme

Custom classic WordPress/WooCommerce theme implementing the approved `layout-preview` storefront with live WooCommerce data.

## Status

Version 1.2.6 completes the Stage 6.2.2 fidelity corrections: the approved 1200 px site grid now governs major theme shells, the Hazel's Difference feature is restrained, and single-product descriptions use the compact dynamic information pattern from `product.html`. The Stage 6.2 cart-to-WhatsApp architecture and 15-product WooCommerce catalogue remain unchanged.

Static and LocalWP runtime validation are recorded in `docs/STAGE-6.2.2-COMPLETION-REPORT.md`. Normal payment-gateway configuration remains outside this UI stage.

## Requirements

- WordPress 6.6 or newer
- PHP 8.1 or newer
- WooCommerce for store functionality

The theme loads without WooCommerce, but product, shop, cart, checkout and account experiences require WooCommerce.

## Installation

1. Copy this directory to `wp-content/themes/hazels-woocommerce-theme`.
2. Activate **Hazel's WooCommerce** under Appearance → Themes.
3. Install and activate WooCommerce.
4. Assign the Primary, Footer Explore and Footer Shop Categories menus.
5. Set the logo and business details through the Customizer.
6. Assign WooCommerce's Shop, Cart, Checkout and My Account pages.

Products are created and maintained in WooCommerce. The theme contains no prototype product database or simulated cart.
