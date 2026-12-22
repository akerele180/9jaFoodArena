<?php
/**
 * Customizer settings.
 *
 * @package afa
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function afa_sanitize_time( $value ) {
	return preg_match( '/^([01]\d|2[0-3]):[0-5]\d$/', (string) $value ) ? $value : '10:00';
}

function afa_sanitize_prep( $value ) {
	return max( 10, min( 120, absint( $value ) ) );
}

/**
 * Add a setting and its control in one call.
 */
function afa_add_control( $wp_customize, $id, $section, $type, $label, $sanitize = 'sanitize_text_field', $description = '' ) {
	$defaults = afa_defaults();
	$wp_customize->add_setting(
		$id,
		array(
			'default'           => isset( $defaults[ $id ] ) ? $defaults[ $id ] : '',
			'sanitize_callback' => $sanitize,
		)
	);
	$wp_customize->add_control(
		$id,
		array(
			'label'       => $label,
			'section'     => $section,
			'type'        => $type,
			'description' => $description,
		)
	);
}

function afa_customize_register( $wp_customize ) {
	$wp_customize->add_panel(
		'afa_panel',
		array(
			'title'    => __( 'African Food Arena', 'afa' ),
			'priority' => 30,
		)
	);

	// Homepage hero.
	$wp_customize->add_section(
		'afa_hero',
		array(
			'title' => __( 'Homepage hero', 'afa' ),
			'panel' => 'afa_panel',
		)
	);
	afa_add_control( $wp_customize, 'afa_hero_title', 'afa_hero', 'text', __( 'Headline', 'afa' ) );
	afa_add_control( $wp_customize, 'afa_hero_text', 'afa_hero', 'textarea', __( 'Short description', 'afa' ), 'sanitize_textarea_field' );
	afa_add_control( $wp_customize, 'afa_hero_cta', 'afa_hero', 'text', __( 'Button text', 'afa' ) );

	$wp_customize->add_setting(
		'afa_hero_image',
		array(
			'default'           => 0,
			'sanitize_callback' => 'absint',
		)
	);
	$wp_customize->add_control(
		new WP_Customize_Media_Control(
			$wp_customize,
			'afa_hero_image',
			array(
				'label'       => __( 'Hero photo', 'afa' ),
				'description' => __( 'Use a square photo of your best dish, at least 1000 x 1000 px. Without one, the logo illustration is shown.', 'afa' ),
				'section'     => 'afa_hero',
				'mime_type'   => 'image',
			)
		)
	);

	// Restaurant details.
	$wp_customize->add_section(
		'afa_store',
		array(
			'title' => __( 'Restaurant details', 'afa' ),
			'panel' => 'afa_panel',
		)
	);
	afa_add_control( $wp_customize, 'afa_phone', 'afa_store', 'text', __( 'Phone number', 'afa' ) );
	afa_add_control( $wp_customize, 'afa_address', 'afa_store', 'textarea', __( 'Pickup address', 'afa' ), 'sanitize_textarea_field' );
	afa_add_control( $wp_customize, 'afa_hours_text', 'afa_store', 'text', __( 'Hours (shown on the site)', 'afa' ) );
	afa_add_control( $wp_customize, 'afa_open_time', 'afa_store', 'text', __( 'Opening time (24-hour, HH:MM)', 'afa' ), 'afa_sanitize_time', __( 'Drives the "Open now" label and checkout time slots. Same hours every day, closing before midnight.', 'afa' ) );
	afa_add_control( $wp_customize, 'afa_close_time', 'afa_store', 'text', __( 'Closing time (24-hour, HH:MM)', 'afa' ), 'afa_sanitize_time' );
	afa_add_control( $wp_customize, 'afa_prep_minutes', 'afa_store', 'number', __( 'Usual preparation time (minutes)', 'afa' ), 'afa_sanitize_prep' );
	$wp_customize->add_setting(
		'afa_phone_rule',
		array(
			'default'           => 'delivery',
			'sanitize_callback' => function ( $value ) {
				return in_array( $value, array( 'always', 'delivery', 'never' ), true ) ? $value : 'delivery';
			},
		)
	);
	$wp_customize->add_control(
		'afa_phone_rule',
		array(
			'label'       => __( 'Phone number at checkout', 'afa' ),
			'description' => __( 'The checkout label and the order check both follow this.', 'afa' ),
			'section'     => 'afa_store',
			'type'        => 'select',
			'choices'     => array(
				'delivery' => __( 'Required for delivery, optional for pickup', 'afa' ),
				'always'   => __( 'Always required', 'afa' ),
				'never'    => __( 'Never required', 'afa' ),
			),
		)
	);
	afa_add_control( $wp_customize, 'afa_delivery_area', 'afa_store', 'textarea', __( 'Delivery area', 'afa' ), 'sanitize_textarea_field' );
	afa_add_control( $wp_customize, 'afa_delivery_note', 'afa_store', 'textarea', __( 'Delivery note', 'afa' ), 'sanitize_textarea_field' );

	// Customer accounts.
	$wp_customize->add_section(
		'afa_accounts',
		array(
			'title' => __( 'Customer accounts', 'afa' ),
			'panel' => 'afa_panel',
		)
	);
	$wp_customize->add_setting(
		'afa_allow_signup',
		array(
			'default'           => true,
			'sanitize_callback' => 'rest_sanitize_boolean',
		)
	);
	$wp_customize->add_control(
		'afa_allow_signup',
		array(
			'label'       => __( 'Let customers create an account', 'afa' ),
			'description' => __( 'Adds a "Create account" tab to the login page and an optional "Create an account" box at checkout. Customers choose their own password and are logged in straight away. Guests can always check out without an account. Turn off to follow the WooCommerce account settings instead.', 'afa' ),
			'section'     => 'afa_accounts',
			'type'        => 'checkbox',
		)
	);

	// Footer and social.
	$wp_customize->add_section(
		'afa_footer',
		array(
			'title' => __( 'Footer and social links', 'afa' ),
			'panel' => 'afa_panel',
		)
	);
	afa_add_control( $wp_customize, 'afa_footer_text', 'afa_footer', 'text', __( 'Footer tagline', 'afa' ) );
	afa_add_control( $wp_customize, 'afa_instagram', 'afa_footer', 'url', __( 'Instagram URL', 'afa' ), 'esc_url_raw' );
	afa_add_control( $wp_customize, 'afa_facebook', 'afa_footer', 'url', __( 'Facebook URL', 'afa' ), 'esc_url_raw' );
	afa_add_control( $wp_customize, 'afa_tiktok', 'afa_footer', 'url', __( 'TikTok URL', 'afa' ), 'esc_url_raw' );
}
add_action( 'customize_register', 'afa_customize_register' );
