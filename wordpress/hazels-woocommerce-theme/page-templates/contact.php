<?php
/**
 * Template Name: Hazel's Contact Page
 *
 * @package Hazels
 */

get_header();

while ( have_posts() ) :
	the_post();
	?>
	<main id="primary" class="site-main hazels-contact">
		<section class="contact-hero section-shell">
			<div>
				<span class="eyebrow"><?php esc_html_e( "Let's make something delicious", 'hazels' ); ?></span>
				<h1><?php esc_html_e( "We'd love to", 'hazels' ); ?><br><em><?php esc_html_e( 'hear from you.', 'hazels' ); ?></em></h1>
				<p><?php echo esc_html( has_excerpt() ? get_the_excerpt() : __( 'Questions, custom cake ideas or a large event order? Send us a note or reach us directly on WhatsApp.', 'hazels' ) ); ?></p>
				<div class="contact-cards">
					<a href="tel:<?php echo esc_attr( preg_replace( '/[^0-9+]/', '', hazels_get_option( 'phone', '+234 803 776 3989' ) ) ); ?>"><span><?php esc_html_e( 'Call us', 'hazels' ); ?></span><strong><?php echo esc_html( hazels_get_option( 'phone', '+234 803 776 3989' ) ); ?></strong></a>
					<a class="whatsapp-card" href="<?php echo esc_url( hazels_whatsapp_url() ); ?>" target="_blank" rel="noopener noreferrer"><span><?php esc_html_e( 'WhatsApp', 'hazels' ); ?></span><strong><?php esc_html_e( "Chat with Hazel's", 'hazels' ); ?> →</strong></a>
					<a href="mailto:<?php echo esc_attr( hazels_get_option( 'email', 'hazelsconfectionery@gmail.com' ) ); ?>"><span><?php esc_html_e( 'Email', 'hazels' ); ?></span><strong><?php echo esc_html( hazels_get_option( 'email', 'hazelsconfectionery@gmail.com' ) ); ?></strong></a>
					<div><span><?php esc_html_e( 'Visit us', 'hazels' ); ?></span><strong><?php echo esc_html( hazels_get_option( 'address', "Hazel's Bakery, 74, 1st Avenue, Gwarinpa, FCT, Abuja" ) ); ?></strong></div>
				</div>
			</div>
			<div class="contact-form-wrap">
				<span class="form-kicker"><?php esc_html_e( 'Send an enquiry', 'hazels' ); ?></span>
				<form id="contact-form" data-whatsapp-form>
					<div class="field-row"><label><?php esc_html_e( 'First name', 'hazels' ); ?><input name="first_name" type="text" autocomplete="given-name" required></label><label><?php esc_html_e( 'Last name', 'hazels' ); ?><input name="last_name" type="text" autocomplete="family-name"></label></div>
					<label><?php esc_html_e( 'Email address', 'hazels' ); ?><input name="email" type="email" autocomplete="email" required></label>
					<label><?php esc_html_e( 'What can we help with?', 'hazels' ); ?><select name="enquiry_type" required><option value=""><?php esc_html_e( 'Select an enquiry type', 'hazels' ); ?></option><option><?php esc_html_e( 'Product question', 'hazels' ); ?></option><option><?php esc_html_e( 'Celebration cake', 'hazels' ); ?></option><option><?php esc_html_e( 'Event / bulk order', 'hazels' ); ?></option><option><?php esc_html_e( 'Delivery question', 'hazels' ); ?></option></select></label>
					<label><?php esc_html_e( 'Message', 'hazels' ); ?><textarea name="message" rows="5" required></textarea></label>
					<button class="button button-primary" type="submit"><?php esc_html_e( 'Continue on WhatsApp', 'hazels' ); ?> <span>↗</span></button>
				</form>
			</div>
		</section>
		<section class="contact-bottom section-shell">
			<a class="map-placeholder" href="<?php echo esc_url( hazels_get_option( 'map_url', 'https://maps.google.com/?q=Hazels+Bakery+74+1st+Avenue+Gwarinpa+FCT+Abuja' ) ); ?>" target="_blank" rel="noopener noreferrer"><div><span><?php esc_html_e( "Hazel's Gwarinpa location", 'hazels' ); ?></span><strong><?php echo esc_html( hazels_get_option( 'address', "Hazel's Bakery, 74, 1st Avenue, Gwarinpa, FCT, Abuja" ) ); ?></strong><span><?php esc_html_e( 'Open in Google Maps', 'hazels' ); ?> ↗</span></div></a>
			<div class="hours"><span class="eyebrow"><?php esc_html_e( 'Stay connected', 'hazels' ); ?></span><h2><?php esc_html_e( 'Fresh updates,', 'hazels' ); ?><br><em><?php esc_html_e( 'daily delights.', 'hazels' ); ?></em></h2><p><?php esc_html_e( 'Follow the kitchen, see new creations and send us a direct message.', 'hazels' ); ?></p><a href="<?php echo esc_url( hazels_get_option( 'instagram_url' ) ); ?>" target="_blank" rel="noopener noreferrer"><?php esc_html_e( 'Instagram', 'hazels' ); ?></a><a href="<?php echo esc_url( hazels_get_option( 'tiktok_url' ) ); ?>" target="_blank" rel="noopener noreferrer"><?php esc_html_e( 'TikTok', 'hazels' ); ?></a></div>
		</section>
	</main>
	<?php
endwhile;

get_footer();
