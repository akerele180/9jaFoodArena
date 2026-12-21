<?php
/**
 * Cart errors shown on the checkout page.
 *
 * Overrides woocommerce/templates/checkout/cart-errors.php
 *
 * @package afa
 * @version 3.5.0
 */

defined( 'ABSPATH' ) || exit;

do_action( 'woocommerce_cart_has_errors' );

echo afa_empty_state( 'cart-issue' ); // phpcs:ignore WordPress.Security.EscapeOutput
