<?php
/**
 * Site footer.
 *
 * @package Hazels
 */
?>
<footer class="site-footer">
	<div class="footer-grid section-shell">
		<div class="footer-brand">
			<?php hazels_logo(); ?>
			<p><?php echo esc_html( hazels_get_option( 'footer_description', 'Fresh, natural bakery, confectionery, savoury foods and vibrant drinks—beautifully made in Gwarinpa, Abuja.' ) ); ?></p>
		</div>
		<details class="footer-col" open>
			<summary><h3><?php esc_html_e( 'Explore', 'hazels' ); ?></h3></summary>
			<div class="footer-links"><?php wp_nav_menu( array( 'theme_location' => 'footer-explore', 'container' => false, 'fallback_cb' => 'hazels_footer_explore_fallback', 'depth' => 1 ) ); ?></div>
		</details>
		<details class="footer-col" open>
			<summary><h3><?php esc_html_e( 'Shop categories', 'hazels' ); ?></h3></summary>
			<div class="footer-links"><?php wp_nav_menu( array( 'theme_location' => 'footer-shopping', 'container' => false, 'fallback_cb' => 'hazels_footer_categories_fallback', 'depth' => 1 ) ); ?></div>
		</details>
		<details class="footer-col footer-contact" open>
			<summary><h3><?php esc_html_e( 'Visit & contact', 'hazels' ); ?></h3></summary>
			<div class="footer-links">
				<?php
				$hazels_phone          = hazels_get_option( 'phone', '+234 803 776 3989' );
				$hazels_email          = hazels_get_option( 'email', 'hazelsconfectionery@gmail.com' );
				$hazels_alternate_email = hazels_get_option( 'alternate_email', 'ladygoldagba@yahoo.com' );
				$hazels_instagram      = hazels_get_option( 'instagram_url', 'https://www.instagram.com/bakeryandpastriesbyhazel' );
				$hazels_tiktok         = hazels_get_option( 'tiktok_url', 'https://www.tiktok.com/@hazelbakes' );
				?>
				<p><?php echo nl2br( esc_html( hazels_get_option( 'address', "Hazel's Bakery, 74, 1st Avenue, Gwarinpa, FCT, Abuja" ) ) ); ?></p>
				<a class="footer-phone" href="tel:<?php echo esc_attr( preg_replace( '/[^0-9+]/', '', $hazels_phone ) ); ?>" aria-label="<?php esc_attr_e( "Call Hazel's", 'hazels' ); ?>"><?php echo esc_html( $hazels_phone ); ?></a>
				<div class="footer-socials" aria-label="<?php esc_attr_e( "Hazel's social and contact links", 'hazels' ); ?>">
					<a href="<?php echo esc_url( hazels_whatsapp_url() ); ?>" target="_blank" rel="noopener noreferrer" aria-label="<?php esc_attr_e( "Chat with Hazel's on WhatsApp", 'hazels' ); ?>"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M20.5 11.7a8.5 8.5 0 0 1-12.6 7.5L3.5 20.5l1.3-4.2a8.5 8.5 0 1 1 15.7-4.6Z"/><path d="M8.2 7.7c.3-.6.6-.6.9-.6h.5c.2 0 .4.1.5.4l.9 2c.1.3.1.5-.1.7l-.7.9c-.2.2-.1.4 0 .6.7 1.2 1.7 2.2 3 2.8.3.1.5.1.7-.1l.9-1.1c.2-.2.4-.3.7-.2l2 .9c.3.1.4.3.4.5 0 .3-.2 1.6-.8 2.2-.6.6-1.5.9-2.4.7-1.1-.2-2.5-.7-4.2-2.1-2-1.7-3.3-3.8-3.7-4.9-.4-1.1 0-2.1.4-2.7Z"/></svg></a>
					<a href="mailto:<?php echo esc_attr( antispambot( $hazels_email ) ); ?>" aria-label="<?php esc_attr_e( "Email Hazel's", 'hazels' ); ?>"><svg viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="m4 7 8 6 8-6"/></svg></a>
					<?php if ( $hazels_instagram ) : ?><a href="<?php echo esc_url( $hazels_instagram ); ?>" target="_blank" rel="noopener noreferrer" aria-label="<?php esc_attr_e( "Hazel's on Instagram", 'hazels' ); ?>"><svg viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="3" width="18" height="18" rx="5"/><circle cx="12" cy="12" r="4"/><circle class="icon-fill" cx="17.4" cy="6.7" r="1"/></svg></a><?php endif; ?>
					<?php if ( $hazels_tiktok ) : ?><a href="<?php echo esc_url( $hazels_tiktok ); ?>" target="_blank" rel="noopener noreferrer" aria-label="<?php esc_attr_e( "Hazel's on TikTok", 'hazels' ); ?>"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M14.5 4v10.1a4.3 4.3 0 1 1-3.6-4.2v3a1.5 1.5 0 1 0 .6 1.2V4h3Z"/><path d="M14.5 4c.5 2.6 2 4.1 4.5 4.5v3c-2-.2-3.4-.9-4.5-2"/></svg></a><?php endif; ?>
				</div>
				<?php if ( $hazels_alternate_email ) : ?><a class="footer-alt-email" href="mailto:<?php echo esc_attr( antispambot( $hazels_alternate_email ) ); ?>"><?php esc_html_e( 'Alternative email:', 'hazels' ); ?> <?php echo esc_html( antispambot( $hazels_alternate_email ) ); ?></a><?php endif; ?>
			</div>
		</details>
	</div>
	<div class="footer-policies section-shell"><?php hazels_footer_policy_links(); ?></div>
	<div class="footer-bottom section-shell">
		<span>&copy; <?php echo esc_html( wp_date( 'Y' ) ); ?> <?php esc_html_e( "Hazel's Treats & Confectioneries Ltd. | Made by", 'hazels' ); ?> <a class="midr-credit" href="https://www.midrtech.com/" target="_blank" rel="noopener noreferrer">MIDR</a></span>
		<span><?php echo esc_html( hazels_get_option( 'footer_message', 'FCT delivery • Pickup at Hazel’s Bakery, Gwarinpa.' ) ); ?></span>
	</div>
</footer>
<button class="back-to-top" id="back-to-top" type="button" aria-label="<?php esc_attr_e( 'Back to top', 'hazels' ); ?>"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="m6 14 6-6 6 6"/></svg></button>
<?php wp_footer(); ?>
</body>
</html>
