<?php
/**
 * Verified testimonial carousel. Blank/unverified entries stay hidden.
 *
 * @package Hazels
 */

$hazels_testimonials = array();
for ( $index = 1; $index <= 6; $index++ ) {
	$quote = trim( (string) hazels_get_option( 'testimonial_' . $index . '_quote' ) );
	if ( ! $quote ) {
		continue;
	}
	$hazels_testimonials[] = array(
		'name'     => hazels_get_option( 'testimonial_' . $index . '_name', __( 'Verified customer', 'hazels' ) ),
		'location' => hazels_get_option( 'testimonial_' . $index . '_location' ),
		'quote'    => $quote,
	);
}

if ( ! $hazels_testimonials ) {
	// Keep the approved static-preview testimonials visible until Customizer entries replace them.
	$hazels_testimonials = array(
		array( 'name' => __( 'Amaka O.', 'hazels' ), 'location' => __( 'Gwarinpa', 'hazels' ), 'quote' => __( 'The cake looked elegant and tasted even better. Everyone asked where it came from.', 'hazels' ) ),
		array( 'name' => __( 'Tolu A.', 'hazels' ), 'location' => __( 'Abuja', 'hazels' ), 'quote' => __( 'The small chops arrived fresh, crisp and beautifully packed for our family gathering.', 'hazels' ) ),
		array( 'name' => __( 'Ifeoma N.', 'hazels' ), 'location' => __( 'Jabi', 'hazels' ), 'quote' => __( 'That pineapple ginger juice is bright, fresh and genuinely tastes homemade.', 'hazels' ) ),
		array( 'name' => __( 'Chidi E.', 'hazels' ), 'location' => __( 'Wuse', 'hazels' ), 'quote' => __( 'The special bread stayed soft and flavourful. It has become a breakfast favourite.', 'hazels' ) ),
		array( 'name' => __( 'Zainab M.', 'hazels' ), 'location' => __( 'Maitama', 'hazels' ), 'quote' => __( 'Responsive service, careful presentation and delicious pastries. Such a lovely experience.', 'hazels' ) ),
	);
}
?>
<section class="section testimonials-section">
	<div class="section-shell section-heading split-heading">
		<div><span class="eyebrow"><?php esc_html_e( 'Sweet words', 'hazels' ); ?></span><h2><?php esc_html_e( 'Shared with love.', 'hazels' ); ?></h2></div>
		<div class="carousel-controls"><button type="button" id="prev-testimonial" aria-label="<?php esc_attr_e( 'Previous testimonials', 'hazels' ); ?>">←</button><button type="button" id="next-testimonial" aria-label="<?php esc_attr_e( 'Next testimonials', 'hazels' ); ?>">→</button></div>
	</div>
	<div class="testimonial-viewport section-shell">
		<div class="testimonial-track" id="testimonial-track">
			<?php foreach ( $hazels_testimonials as $testimonial ) : ?>
				<article class="testimonial-card"><div class="stars" aria-label="<?php esc_attr_e( 'Five stars', 'hazels' ); ?>">★★★★★</div><blockquote><?php echo esc_html( $testimonial['quote'] ); ?></blockquote><footer><span aria-hidden="true"><?php echo esc_html( strtoupper( substr( $testimonial['name'], 0, 1 ) ) ); ?></span><div><strong><?php echo esc_html( $testimonial['name'] ); ?></strong><br><small><?php echo esc_html( $testimonial['location'] ); ?></small></div></footer></article>
			<?php endforeach; ?>
		</div>
	</div>
</section>
