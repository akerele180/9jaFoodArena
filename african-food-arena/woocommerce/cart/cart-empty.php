<?php
/**
 * Empty cart.
 *
 * Overrides woocommerce/templates/cart/cart-empty.php
 *
 * @package afa
 * @version 7.0.1
 */

defined( 'ABSPATH' ) || exit;

wc_print_notices();

do_action( 'woocommerce_cart_is_empty' );

echo afa_empty_state( 'cart' ); // phpcs:ignore WordPress.Security.EscapeOutput
