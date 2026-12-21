<?php
/**
 * No dishes found.
 *
 * Overrides woocommerce/templates/loop/no-products-found.php
 *
 * @package afa
 * @version 7.8.0
 */

defined( 'ABSPATH' ) || exit;

if ( ! afa_menu_has_products() ) {
	$type = current_user_can( 'manage_woocommerce' ) ? 'owner' : 'soon';
} elseif ( is_search() ) {
	$type = 'search';
} else {
	$type = 'products';
}

echo afa_empty_state( $type, array( 'query' => get_search_query() ) ); // phpcs:ignore WordPress.Security.EscapeOutput
