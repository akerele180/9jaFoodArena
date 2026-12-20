<?php
/**
 * Store details: hours, contact info, time slots.
 *
 * @package afa
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Default values for every Customizer setting.
 */
function afa_defaults() {
	return array(
		'afa_hero_title'    => 'Hot Nigerian food, ready when you are.',
		'afa_hero_text'     => 'Jollof, suya, soups and more. Order online for pickup or delivery.',
		'afa_hero_image'    => 0,
		'afa_hero_cta'      => 'Order now',
		'afa_phone'         => '(555) 010-0199',
		'afa_address'       => "123 Main Street\nYour City, ST 00000",
		'afa_hours_text'    => 'Open daily, 10 AM to 10 PM',
		'afa_open_time'     => '10:00',
		'afa_close_time'    => '22:00',
		'afa_prep_minutes'  => 25,
		'afa_delivery_area' => 'We deliver within 5 miles of the restaurant.',
		'afa_delivery_note' => 'The delivery fee appears at checkout once you enter your address.',
		'afa_footer_text'   => 'Fresh Nigerian cooking, made to order.',
		'afa_instagram'     => '',
		'afa_facebook'      => '',
		'afa_tiktok'        => '',
	);
}

/**
 * Read a theme setting with its default.
 */
function afa_mod( $key ) {
	$defaults = afa_defaults();
	$default  = isset( $defaults[ $key ] ) ? $defaults[ $key ] : '';
	return get_theme_mod( $key, $default );
}

/**
 * Collapse a multi-line value into one line.
 */
function afa_inline( $text ) {
	return trim( preg_replace( '/\s*\R\s*/', ', ', (string) $text ) );
}

function afa_phone_href() {
	return 'tel:' . preg_replace( '/[^0-9+]/', '', (string) afa_mod( 'afa_phone' ) );
}

/**
 * Today's open/close times in the site timezone.
 *
 * @return array|null
 */
function afa_hours_context() {
	$tz    = wp_timezone();
	$now   = new DateTimeImmutable( 'now', $tz );
	$today = $now->format( 'Y-m-d' );
	$open  = DateTimeImmutable::createFromFormat( 'Y-m-d H:i', $today . ' ' . afa_mod( 'afa_open_time' ), $tz );
	$close = DateTimeImmutable::createFromFormat( 'Y-m-d H:i', $today . ' ' . afa_mod( 'afa_close_time' ), $tz );

	if ( ! $open || ! $close || $close <= $open ) {
		return null;
	}

	return array(
		'now'   => $now,
		'open'  => $open,
		'close' => $close,
	);
}

/**
 * Open/closed status for the top bar.
 *
 * @return array{open:bool,label:string}|null
 */
function afa_status() {
	$ctx = afa_hours_context();
	if ( ! $ctx ) {
		return null;
	}

	$fmt = 'g:i A';
	if ( $ctx['now'] >= $ctx['open'] && $ctx['now'] < $ctx['close'] ) {
		/* translators: %s: closing time */
		return array(
			'open'  => true,
			'label' => sprintf( __( 'Open now, until %s', 'afa' ), $ctx['close']->format( $fmt ) ),
		);
	}
	if ( $ctx['now'] < $ctx['open'] ) {
		/* translators: %s: opening time */
		return array(
			'open'  => false,
			'label' => sprintf( __( 'Closed, opens at %s', 'afa' ), $ctx['open']->format( $fmt ) ),
		);
	}
	return array(
		'open'  => false,
		'label' => __( 'Closed for today', 'afa' ),
	);
}

/**
 * Choices for the "When do you want it?" checkout field.
 *
 * @return array<string,string>
 */
function afa_time_slot_options() {
	$ctx = afa_hours_context();
	if ( ! $ctx ) {
		$label = __( 'As soon as possible', 'afa' );
		return array( $label => $label );
	}

	$prep    = max( 10, (int) afa_mod( 'afa_prep_minutes' ) );
	$options = array();
	$is_open = $ctx['now'] >= $ctx['open'] && $ctx['now'] < $ctx['close'];

	if ( $is_open ) {
		/* translators: %d: minutes */
		$asap             = sprintf( __( 'As soon as possible (about %d min)', 'afa' ), $prep );
		$options[ $asap ] = $asap;
	}

	$start = $ctx['now'] < $ctx['open'] ? $ctx['open'] : $ctx['now'];
	$ts    = (int) ( ceil( ( $start->getTimestamp() + $prep * 60 ) / 900 ) * 900 );
	$end   = $ctx['close']->getTimestamp();
	$count = 0;

	for ( $t = $ts; $t <= $end && $count < 48; $t += 900, $count++ ) {
		/* translators: %s: time of day */
		$label             = sprintf( __( 'Today at %s', 'afa' ), wp_date( 'g:i A', $t ) );
		$options[ $label ] = $label;
	}

	if ( empty( $options ) ) {
		/* translators: %s: opening time */
		$label             = sprintf( __( 'Tomorrow, once we open at %s', 'afa' ), $ctx['open']->format( 'g:i A' ) );
		$options[ $label ] = $label;
	}

	return $options;
}

/**
 * Hero image URL (Customizer photo, or the bundled illustration).
 *
 * @return array{url:string,is_art:bool}
 */
function afa_hero_image() {
	$id = (int) afa_mod( 'afa_hero_image' );
	if ( $id ) {
		$url = wp_get_attachment_image_url( $id, 'large' );
		if ( $url ) {
			return array(
				'url'    => $url,
				'is_art' => false,
			);
		}
	}
	return array(
		'url'    => get_template_directory_uri() . '/assets/images/hero-art.png',
		'is_art' => true,
	);
}
