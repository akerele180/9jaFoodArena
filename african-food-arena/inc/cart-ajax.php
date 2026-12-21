<?php
/**
 * "Add" turns into a quantity stepper once a dish is in the cart.
 *
 * @package afa
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Simple, purchasable dishes use the Add -> stepper control.
 * Variable products keep WooCommerce's normal options form.
 */
function afa_is_quick_buy( $product ) {
	$ok = $product && $product->is_type( 'simple' ) && $product->is_purchasable() && $product->is_in_stock();
	return (bool) apply_filters( 'afa_is_quick_buy', $ok, $product );
}

/**
 * How many of this (simple) product are in the cart.
 */
function afa_cart_qty( $product ) {
	if ( ! function_exists( 'WC' ) || ! WC()->cart ) {
		return 0;
	}
	$id  = $product->get_id();
	$qty = 0;
	foreach ( WC()->cart->get_cart() as $item ) {
		if ( (int) $item['product_id'] === $id && empty( $item['variation_id'] ) ) {
			$qty += (int) $item['quantity'];
		}
	}
	return $qty;
}

/**
 * The control: an Add button, which becomes - 1 + once the dish is in the cart.
 */
function afa_buy_control( $product, $context = 'loop' ) {
	$qty = afa_cart_qty( $product );
	$max = $product->get_max_purchase_quantity();
	$add = 'single' === $context ? __( 'Add to cart', 'afa' ) : __( 'Add', 'afa' );

	ob_start();
	?>
	<div class="afa-buy afa-buy--<?php echo esc_attr( $context ); ?><?php echo $qty > 0 ? ' is-in-cart' : ''; ?>"
		data-product-id="<?php echo esc_attr( $product->get_id() ); ?>"
		data-name="<?php echo esc_attr( $product->get_name() ); ?>"
		data-qty="<?php echo esc_attr( $qty ); ?>"
		data-synced="<?php echo esc_attr( $qty ); ?>"
		data-max="<?php echo esc_attr( $max > 0 ? $max : '' ); ?>">
		<button type="button" class="button afa-buy__add" data-afa-add><?php echo esc_html( $add ); ?></button>
		<div class="afa-stepper" role="group" aria-label="<?php /* translators: %s: dish name */ echo esc_attr( sprintf( __( 'Quantity of %s in your cart', 'afa' ), $product->get_name() ) ); ?>">
			<button type="button" class="afa-stepper__btn" data-afa-step="-1" aria-label="<?php esc_attr_e( 'Decrease quantity', 'afa' ); ?>">&minus;</button>
			<span class="afa-stepper__qty" aria-live="polite"><?php echo esc_html( $qty ); ?></span>
			<button type="button" class="afa-stepper__btn" data-afa-step="1" aria-label="<?php esc_attr_e( 'Increase quantity', 'afa' ); ?>"<?php echo ( $max > 0 && $qty >= $max ) ? ' disabled' : ''; ?>>+</button>
		</div>
	</div>
	<?php
	return ob_get_clean();
}

/**
 * Set the quantity of a simple product in the cart (adds or removes as needed).
 */
function afa_ajax_cart_qty() {
	$nonce = isset( $_POST['nonce'] ) ? sanitize_text_field( wp_unslash( $_POST['nonce'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Missing
	if ( ! wp_verify_nonce( $nonce, 'afa_cart' ) ) {
		wp_send_json_error( array( 'message' => __( 'Please refresh the page and try again.', 'afa' ) ) );
	}

	if ( ! function_exists( 'WC' ) || ! WC()->cart ) {
		wp_send_json_error( array( 'message' => __( 'The cart isn’t available right now.', 'afa' ) ) );
	}

	$product_id = isset( $_POST['product_id'] ) ? absint( $_POST['product_id'] ) : 0; // phpcs:ignore WordPress.Security.NonceVerification.Missing
	$qty        = isset( $_POST['quantity'] ) ? absint( $_POST['quantity'] ) : 0; // phpcs:ignore WordPress.Security.NonceVerification.Missing
	$product    = $product_id ? wc_get_product( $product_id ) : false;

	if ( ! $product || ! $product->is_type( 'simple' ) ) {
		wp_send_json_error( array( 'message' => __( 'We couldn’t find that dish.', 'afa' ) ) );
	}

	$cart    = WC()->cart;
	$key     = '';
	$current = 0;
	foreach ( $cart->get_cart() as $item_key => $item ) {
		if ( (int) $item['product_id'] === $product_id && empty( $item['variation_id'] ) ) {
			$key     = $item_key;
			$current = (int) $item['quantity'];
			break;
		}
	}

	$message = '';
	$max     = $product->get_max_purchase_quantity();
	if ( $qty > 0 && $max > 0 && $qty > $max ) {
		$qty = $max;
		/* translators: %d: quantity */
		$message = sprintf( __( 'Only %d available.', 'afa' ), $max );
	}

	if ( 0 === $qty ) {
		if ( $key ) {
			$cart->remove_cart_item( $key );
		}
	} elseif ( $key ) {
		if ( $qty !== $current ) {
			$cart->set_quantity( $key, $qty, true );
		}
	} else {
		$added = $cart->add_to_cart( $product_id, $qty );
		if ( ! $added ) {
			$errors = wc_get_notices( 'error' );
			if ( $errors ) {
				$first   = reset( $errors );
				$message = wp_strip_all_tags( is_array( $first ) ? $first['notice'] : $first );
			}
		}
	}
	wc_clear_notices();

	ob_start();
	woocommerce_mini_cart();
	$mini = ob_get_clean();

	$fragments = apply_filters(
		'woocommerce_add_to_cart_fragments',
		array( 'div.widget_shopping_cart_content' => '<div class="widget_shopping_cart_content">' . $mini . '</div>' )
	);

	wp_send_json_success(
		array(
			'quantity'  => afa_cart_qty( $product ),
			'message'   => $message,
			'fragments' => $fragments,
			'cart_hash' => $cart->get_cart_hash(),
		)
	);
}
add_action( 'wc_ajax_afa_cart_qty', 'afa_ajax_cart_qty' );

/**
 * Give the script its endpoint and nonce.
 */
add_action(
	'wp_enqueue_scripts',
	function () {
		if ( ! class_exists( 'WooCommerce' ) || ! class_exists( 'WC_AJAX' ) ) {
			return;
		}
		wp_localize_script(
			'afa-main',
			'afaCart',
			array(
				'url'     => WC_AJAX::get_endpoint( 'afa_cart_qty' ),
				'nonce'   => wp_create_nonce( 'afa_cart' ),
				'cartUrl' => wc_get_cart_url(),
			)
		);
	},
	20
);
