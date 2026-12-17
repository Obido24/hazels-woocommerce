<?php
/**
 * Owner-editable business details.
 *
 * @package Hazels
 */

function hazels_customize_register( $wp_customize ) {
	$wp_customize->add_section(
		'hazels_business',
		array(
			'title'       => __( "Hazel's business details", 'hazels' ),
			'description' => __( 'Shared contact and footer details. Product and order data remains in WooCommerce.', 'hazels' ),
			'priority'    => 35,
		)
	);

	$fields = array(
		'phone'           => array( __( 'Phone number', 'hazels' ), '+234 803 776 3989', 'sanitize_text_field' ),
		'whatsapp'        => array( __( 'WhatsApp number', 'hazels' ), '2348037763989', 'sanitize_text_field' ),
		'email'           => array( __( 'Primary email', 'hazels' ), 'hazelsconfectionery@gmail.com', 'sanitize_email' ),
		'alternate_email' => array( __( 'Alternative email', 'hazels' ), 'ladygoldagba@yahoo.com', 'sanitize_email' ),
		'address'         => array( __( 'Business address', 'hazels' ), "Hazel's Bakery, 74, 1st Avenue, Gwarinpa, FCT, Abuja", 'sanitize_textarea_field' ),
		'instagram_url'   => array( __( 'Instagram URL', 'hazels' ), 'https://www.instagram.com/bakeryandpastriesbyhazel', 'esc_url_raw' ),
		'tiktok_url'      => array( __( 'TikTok URL', 'hazels' ), 'https://www.tiktok.com/@hazelbakes', 'esc_url_raw' ),
		'map_url'         => array( __( 'Google Maps URL', 'hazels' ), 'https://maps.google.com/?q=Hazels+Bakery+74+1st+Avenue+Gwarinpa+FCT+Abuja', 'esc_url_raw' ),
		'announcement'    => array( __( 'Announcement text', 'hazels' ), '', 'sanitize_text_field' ),
		'delivery_message'=> array( __( 'Delivery message', 'hazels' ), 'Delivery across FCT • Pickup in Gwarinpa', 'sanitize_text_field' ),
		'footer_message'  => array( __( 'Footer message', 'hazels' ), 'FCT delivery • Pickup at Hazel’s Bakery, Gwarinpa.', 'sanitize_text_field' ),
		'footer_description' => array( __( 'Footer description', 'hazels' ), 'Fresh, natural bakery, confectionery, savoury foods and vibrant drinks—beautifully made in Gwarinpa, Abuja.', 'sanitize_textarea_field' ),
		'hero_title'      => array( __( 'Home hero title (use | before the accent line)', 'hazels' ), 'Joy, baked|beautifully.', 'sanitize_text_field' ),
		'hero_text'       => array( __( 'Home hero introduction', 'hazels' ), "From soft, golden breads to celebration cakes and vibrant fresh juices—every Hazel's order is made naturally, generously and just for you.", 'sanitize_textarea_field' ),
	);

	foreach ( $fields as $key => $field ) {
		$wp_customize->add_setting(
			'hazels_' . $key,
			array(
				'default'           => $field[1],
				'sanitize_callback' => $field[2],
			)
		);
		$wp_customize->add_control(
			'hazels_' . $key,
			array(
				'label'   => $field[0],
				'section' => 'hazels_business',
				'type'    => in_array( $key, array( 'address', 'hero_text', 'footer_description' ), true ) ? 'textarea' : 'text',
			)
		);
	}

	$wp_customize->add_section(
		'hazels_homepage',
		array(
			'title'       => __( "Hazel's homepage", 'hazels' ),
			'description' => __( 'Approved promotional copy and images. Product and category sections come from WooCommerce.', 'hazels' ),
			'priority'    => 36,
		)
	);

	$homepage_fields = array(
		'home_why_title'       => array( __( 'Difference section title', 'hazels' ), 'Good food begins with|honest ingredients.' ),
		'home_why_text'        => array( __( 'Difference section text', 'hazels' ), 'We make every loaf, cake and savoury bite with care—never cutting corners on freshness, flavour or presentation.' ),
		'home_occasion_title'  => array( __( 'Occasion section title', 'hazels' ), 'From Monday mornings to milestone moments.' ),
		'home_occasion_text'   => array( __( 'Occasion section text', 'hazels' ), "Breakfast at home, office sharing boxes, birthdays and celebrations—tell us the moment and we'll make it delicious." ),
		'home_final_title'     => array( __( 'Final call-to-action title', 'hazels' ), 'Freshly made. Beautifully served.|Made for you.' ),
	);

	foreach ( $homepage_fields as $key => $field ) {
		$wp_customize->add_setting(
			'hazels_' . $key,
			array(
				'default'           => $field[1],
				'sanitize_callback' => 'sanitize_textarea_field',
			)
		);
		$wp_customize->add_control(
			'hazels_' . $key,
			array(
				'label'   => $field[0],
				'section' => 'hazels_homepage',
				'type'    => 'textarea',
			)
		);
	}

	$homepage_images = array(
		'home_why_image'          => __( 'Difference section image', 'hazels' ),
		'home_occasion_image_one' => __( 'Occasion image one', 'hazels' ),
		'home_occasion_image_two' => __( 'Occasion image two', 'hazels' ),
		'home_final_image'        => __( 'Final call-to-action image', 'hazels' ),
	);

	foreach ( $homepage_images as $key => $label ) {
		$wp_customize->add_setting( 'hazels_' . $key, array( 'sanitize_callback' => 'esc_url_raw' ) );
		$wp_customize->add_control(
			new WP_Customize_Image_Control(
				$wp_customize,
				'hazels_' . $key,
				array(
					'label'   => $label,
					'section' => 'hazels_homepage',
				)
			)
		);
	}

	$wp_customize->add_section(
		'hazels_testimonials',
		array(
			'title'       => __( 'Verified testimonials', 'hazels' ),
			'description' => __( 'Only enter genuine, approved customer reviews. Blank reviews are not displayed.', 'hazels' ),
			'priority'    => 37,
		)
	);

	for ( $index = 1; $index <= 6; $index++ ) {
		foreach ( array( 'name', 'location', 'quote' ) as $part ) {
			$key  = 'testimonial_' . $index . '_' . $part;
			$type = 'quote' === $part ? 'textarea' : 'text';
			$wp_customize->add_setting( 'hazels_' . $key, array( 'sanitize_callback' => 'sanitize_textarea_field' ) );
			$wp_customize->add_control(
				'hazels_' . $key,
				array(
					'label'   => sprintf( __( 'Review %1$d: %2$s', 'hazels' ), $index, ucfirst( $part ) ),
					'section' => 'hazels_testimonials',
					'type'    => $type,
				)
			);
		}
	}

	$wp_customize->add_section(
		'hazels_about',
		array(
			'title'    => __( "Hazel's About page", 'hazels' ),
			'priority' => 38,
		)
	);
	$about_fields = array(
		'about_founder_name' => array( __( 'Founder name (use | before the accent line)', 'hazels' ), 'Ngozi Nancy|Otokina' ),
		'about_founder_text' => array( __( 'Founder introduction', 'hazels' ), "Behind Hazel's is a passion for feeding people well and making every order feel personal." ),
	);
	foreach ( $about_fields as $key => $field ) {
		$wp_customize->add_setting( 'hazels_' . $key, array( 'default' => $field[1], 'sanitize_callback' => 'sanitize_textarea_field' ) );
		$wp_customize->add_control( 'hazels_' . $key, array( 'label' => $field[0], 'section' => 'hazels_about', 'type' => 'textarea' ) );
	}
	foreach ( array( 'about_hero_image' => __( 'About hero image', 'hazels' ), 'about_founder_image' => __( 'Founder-section image', 'hazels' ) ) as $key => $label ) {
		$wp_customize->add_setting( 'hazels_' . $key, array( 'sanitize_callback' => 'esc_url_raw' ) );
		$wp_customize->add_control( new WP_Customize_Image_Control( $wp_customize, 'hazels_' . $key, array( 'label' => $label, 'section' => 'hazels_about' ) ) );
	}
}
add_action( 'customize_register', 'hazels_customize_register' );
