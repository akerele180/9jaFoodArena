<?php
/**
 * WooCommerce integration: take-out ordering, pickup/delivery, checkout.
 *
 * @package afa
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/* -------------------------------------------------------------------------
 * Theme support and defaults
 * ---------------------------------------------------------------------- */

function afa_wc_setup() {
	add_theme_support(
		'woocommerce',
		array(
			'thumbnail_image_width' => 720,
			'single_image_width'    => 1000,
			'product_grid'          => array(
				'default_columns' => 4,
				'min_columns'     => 2,
				'max_columns'     => 4,
				'default_rows'    => 4,
				'min_rows'        => 1,
			),
		)
	);
	add_theme_support( 'wc-product-gallery-lightbox' );
}
add_action( 'after_setup_theme', 'afa_wc_setup' );

// The theme styles WooCommerce itself; skip the plugin's default stylesheets.
add_filter(
	'woocommerce_enqueue_styles',
	function ( $styles ) {
		unset( $styles['woocommerce-general'], $styles['woocommerce-layout'], $styles['woocommerce-smallscreen'] );
		return $styles;
	}
);

// Branded placeholder for dishes without a photo.
add_filter(
	'woocommerce_placeholder_img_src',
	function () {
		return get_template_directory_uri() . '/assets/images/placeholder.png';
	}
);

add_filter( 'loop_shop_per_page', function () { return 24; } ); // phpcs:ignore
add_filter( 'loop_shop_columns', function () { return 4; } ); // phpcs:ignore

// Always use AJAX add-to-cart on menu pages.
add_filter( 'pre_option_woocommerce_enable_ajax_add_to_cart', function () { return 'yes'; } ); // phpcs:ignore

// Delivery goes to the billing address. There is no separate shipping form.
add_filter( 'pre_option_woocommerce_ship_to_destination', function () { return 'billing_only'; } ); // phpcs:ignore

add_filter(
	'woocommerce_output_related_products_args',
	function ( $args ) {
		$args['posts_per_page'] = 4;
		$args['columns']        = 4;
		return $args;
	}
);

add_action(
	'init',
	function () {
		remove_action( 'woocommerce_before_shop_loop', 'woocommerce_result_count', 20 );
		remove_action( 'woocommerce_before_shop_loop', 'woocommerce_catalog_ordering', 30 );
		remove_action( 'woocommerce_single_product_summary', 'woocommerce_template_single_meta', 40 );
	}
);

add_filter(
	'woocommerce_product_tabs',
	function ( $tabs ) {
		unset( $tabs['additional_information'] );
		return $tabs;
	}
);

add_filter( 'woocommerce_show_page_title', '__return_false' );

/* -------------------------------------------------------------------------
 * Customer sign-up: email + a password they choose, logged in straight away.
 * Guests can still check out without an account; creating one is optional.
 * Controlled by Appearance > Customize > Customer accounts.
 * ---------------------------------------------------------------------- */

function afa_allow_signup() {
	return (bool) get_theme_mod( 'afa_allow_signup', true );
}

foreach (
	array(
		'woocommerce_enable_myaccount_registration' => 'yes',
		'woocommerce_registration_generate_password' => 'no',
		'woocommerce_registration_generate_username' => 'yes',
		// Checkout: guests can order without an account, and can optionally create one.
		'woocommerce_enable_guest_checkout'           => 'yes',
		'woocommerce_enable_signup_and_login_from_checkout' => 'yes',
		'woocommerce_enable_checkout_login_reminder'  => 'yes',
	) as $afa_option => $afa_value
) {
	add_filter(
		'pre_option_' . $afa_option,
		function ( $pre ) use ( $afa_value ) {
			// Leave the WooCommerce settings screen showing the real saved values.
			if ( ( is_admin() && ! wp_doing_ajax() ) || ! afa_allow_signup() ) {
				return $pre;
			}
			return $afa_value;
		}
	);
}
unset( $afa_option, $afa_value );

// "Medium" is a strong enough password for a food order account.
add_filter( 'woocommerce_min_password_strength', function () { return 2; } ); // phpcs:ignore

/* -------------------------------------------------------------------------
 * Wording
 * ---------------------------------------------------------------------- */

add_filter(
	'woocommerce_product_add_to_cart_text',
	function ( $text, $product ) {
		if ( ! $product->is_in_stock() ) {
			return __( 'Sold out', 'afa' );
		}
		if ( $product->is_type( 'simple' ) && $product->is_purchasable() ) {
			return __( 'Add', 'afa' );
		}
		if ( $product->is_type( 'variable' ) ) {
			return __( 'Choose', 'afa' );
		}
		return $text;
	},
	10,
	2
);

add_filter(
	'woocommerce_shipping_package_name',
	function () {
		return __( 'Pickup or delivery', 'afa' );
	}
);

add_filter(
	'gettext',
	function ( $translated, $text, $domain ) {
		if ( 'woocommerce' !== $domain ) {
			return $translated;
		}
		static $map = null;
		if ( null === $map ) {
			$map = array(
				'Billing details'                  => __( 'Your details', 'afa' ),
				'Billing &amp; Shipping'           => __( 'Your details', 'afa' ),
				'Billing & Shipping'               => __( 'Your details', 'afa' ),
				'Return to shop'                   => __( 'Browse the menu', 'afa' ),
				'No products in the cart.'         => __( 'Your cart is empty.', 'afa' ),
				'Your cart is currently empty.'    => __( 'Your cart is empty. Add something tasty from the menu.', 'afa' ),
				'Related products'                 => __( 'You might also like', 'afa' ),
				'Proceed to checkout'              => __( 'Go to checkout', 'afa' ),
				'Create an account?'               => __( 'Create an account with these details', 'afa' ),
				'Create account password'          => __( 'Choose a password', 'afa' ),
				'%s is a required field.'          => __( '%s is needed to place your order.', 'afa' ),
				'%s is not a valid postcode / ZIP.' => __( '%s doesn’t look right. Try a 5-digit ZIP, like 75001.', 'afa' ),
				'%s is not a valid phone number.'  => __( '%s doesn’t look right. Try a number like 555-123-4567.', 'afa' ),
				'%s is not a valid email address.' => __( '%s doesn’t look right. Try something like name@example.com.', 'afa' ),
			);
		}
		return isset( $map[ $text ] ) ? $map[ $text ] : $translated;
	},
	10,
	3
);

// Error messages name the field ("Phone"), not "Billing Phone".
add_filter(
	'gettext_with_context',
	function ( $translated, $text, $context, $domain ) {
		if ( 'woocommerce' === $domain && 'checkout-validation' === $context && in_array( $text, array( 'Billing %s', 'Shipping %s' ), true ) ) {
			return '%s';
		}
		return $translated;
	},
	10,
	4
);

/* -------------------------------------------------------------------------
 * Cart count and mini cart (updated live through WooCommerce fragments)
 * ---------------------------------------------------------------------- */

function afa_cart_count_html() {
	$count = ( function_exists( 'WC' ) && WC()->cart ) ? WC()->cart->get_cart_contents_count() : 0;
	return '<span class="afa-cart-count" data-count="' . esc_attr( $count ) . '">' . esc_html( $count ) . '</span>';
}

add_filter(
	'woocommerce_add_to_cart_fragments',
	function ( $fragments ) {
		$fragments['span.afa-cart-count'] = afa_cart_count_html();
		return $fragments;
	}
);

/* -------------------------------------------------------------------------
 * Checkout: pickup or delivery
 * ---------------------------------------------------------------------- */

/**
 * The order type the customer picked (pickup or delivery).
 */
function afa_posted_order_type() {
	// phpcs:ignore WordPress.Security.NonceVerification.Missing -- WooCommerce verifies its nonce before checkout processing.
	if ( isset( $_POST['afa_order_type'] ) ) {
		// phpcs:ignore WordPress.Security.NonceVerification.Missing
		return 'delivery' === sanitize_key( wp_unslash( $_POST['afa_order_type'] ) ) ? 'delivery' : 'pickup';
	}
	return '';
}

/**
 * When the phone number is required: 'always', 'delivery' (default) or 'never'.
 * Set in Appearance > Customize > Restaurant details.
 */
function afa_phone_rule() {
	$rule = get_theme_mod( 'afa_phone_rule', 'delivery' );
	return in_array( $rule, array( 'always', 'delivery', 'never' ), true ) ? $rule : 'delivery';
}

function afa_phone_required( $type ) {
	$rule = afa_phone_rule();
	if ( 'always' === $rule ) {
		return true;
	}
	if ( 'never' === $rule ) {
		return false;
	}
	return 'delivery' === $type;
}

/**
 * Whether a list of chosen shipping rate IDs includes local pickup.
 */
function afa_is_pickup_rate( $rates ) {
	foreach ( (array) $rates as $rate ) {
		if ( 0 === strpos( (string) $rate, 'local_pickup' ) || 0 === strpos( (string) $rate, 'pickup_location' ) ) {
			return true;
		}
	}
	return false;
}

// Choice cards above the customer details.
add_action(
	'woocommerce_checkout_before_customer_details',
	function () {
		?>
		<fieldset class="afa-type">
			<legend><?php esc_html_e( 'How do you want your food?', 'afa' ); ?></legend>
			<div class="afa-type__options">
				<label class="afa-type__opt">
					<input type="radio" name="afa_order_type" value="pickup" checked>
					<span class="afa-type__label">
						<strong><?php esc_html_e( 'Pickup', 'afa' ); ?></strong>
						<small><?php esc_html_e( 'Collect it at the restaurant', 'afa' ); ?></small>
					</span>
				</label>
				<label class="afa-type__opt">
					<input type="radio" name="afa_order_type" value="delivery">
					<span class="afa-type__label">
						<strong><?php esc_html_e( 'Delivery', 'afa' ); ?></strong>
						<small><?php esc_html_e( 'Brought to your door', 'afa' ); ?></small>
					</span>
				</label>
			</div>
			<p class="afa-type__note" data-afa-type-note role="status" hidden></p>
		</fieldset>
		<?php
	}
);

add_filter(
	'woocommerce_checkout_fields',
	function ( $fields ) {
		unset( $fields['billing']['billing_company'] );

		// Address is only needed for delivery.
		if ( 'pickup' === afa_posted_order_type() ) {
			foreach ( array( 'billing_address_1', 'billing_city', 'billing_state', 'billing_postcode' ) as $key ) {
				if ( isset( $fields['billing'][ $key ] ) ) {
					$fields['billing'][ $key ]['required'] = false;
				}
			}
		}

		if ( isset( $fields['billing']['billing_phone'] ) ) {
			$fields['billing']['billing_phone']['required']     = afa_phone_required( afa_posted_order_type() ? afa_posted_order_type() : 'pickup' );
			$fields['billing']['billing_phone']['placeholder']  = '555-123-4567';
			$fields['billing']['billing_phone']['autocomplete'] = 'tel';
			$fields['billing']['billing_phone']['type']         = 'tel';
		}
		if ( isset( $fields['billing']['billing_email'] ) ) {
			$fields['billing']['billing_email']['placeholder'] = 'name@example.com';
		}
		if ( isset( $fields['billing']['billing_postcode'] ) ) {
			$fields['billing']['billing_postcode']['placeholder']       = '75001';
			$fields['billing']['billing_postcode']['custom_attributes'] = array(
				'inputmode' => 'numeric',
				'maxlength' => '10',
			);
		}

		$fields['order']['order_comments']['label']       = __( 'Notes for the kitchen', 'afa' );
		$fields['order']['order_comments']['placeholder'] = __( 'Allergies, spice level, gate code', 'afa' );

		$fields['order']['afa_ready_time'] = array(
			'type'     => 'select',
			'label'    => __( 'When do you want it?', 'afa' ),
			'required' => true,
			'class'    => array( 'form-row-wide' ),
			'priority' => 5,
			'options'  => afa_time_slot_options(),
		);

		return $fields;
	},
	PHP_INT_MAX
);

// The Phone label always follows the same rule as the order check below,
// even if another plugin tries to change it.
add_filter(
	'woocommerce_form_field_args',
	function ( $args, $key ) {
		if ( 'billing_phone' === $key ) {
			$type             = afa_posted_order_type() ? afa_posted_order_type() : 'pickup';
			$args['required'] = afa_phone_required( $type );
		}
		return $args;
	},
	PHP_INT_MAX,
	2
);

// The final word on the phone number, whatever else has added or removed the requirement.
add_action(
	'woocommerce_after_checkout_validation',
	function ( $data, $errors ) {
		$type  = afa_posted_order_type() ? afa_posted_order_type() : 'pickup';
		$phone = isset( $data['billing_phone'] ) ? trim( (string) $data['billing_phone'] ) : '';

		// Pickup hides the address fields, so an error about them must never block an order.
		if ( 'pickup' === $type ) {
			foreach ( array( 'billing_address_1', 'billing_address_2', 'billing_city', 'billing_state', 'billing_postcode' ) as $address_key ) {
				if ( '' === trim( isset( $data[ $address_key ] ) ? (string) $data[ $address_key ] : '' ) ) {
					$errors->remove( $address_key . '_required' );
					$errors->remove( $address_key . '_validation' );
				}
			}
		}

		if ( ! afa_phone_required( $type ) ) {
			if ( '' === $phone ) {
				$errors->remove( 'billing_phone_required' );
				$errors->remove( 'billing_phone_validation' );
			}
		} elseif ( '' === $phone && ! $errors->get_error_message( 'billing_phone_required' ) ) {
			$errors->add(
				'billing_phone_required',
				/* translators: %s: field name */
				sprintf( __( '%s is a required field.', 'woocommerce' ), '<strong>' . esc_html__( 'Phone', 'woocommerce' ) . '</strong>' ),
				array( 'id' => 'billing_phone' )
			);
		}
	},
	20,
	2
);

// Tell the checkout script which rule applies.
add_action(
	'wp_enqueue_scripts',
	function () {
		if ( function_exists( 'is_checkout' ) && is_checkout() ) {
			wp_localize_script( 'afa-main', 'afaCheckout', array( 'phone' => afa_phone_rule() ) );
		}
	},
	20
);

// A short, friendly introduction above the optional "Create an account" box.
add_action(
	'woocommerce_after_checkout_billing_form',
	function ( $checkout ) {
		if ( is_user_logged_in() || ! $checkout->is_registration_enabled() ) {
			return;
		}
		echo '<p class="afa-account-hint">' . esc_html__( 'No account needed. Create one if you’d like to track your orders and check out faster next time.', 'afa' ) . '</p>';
	}
);

// The pickup/delivery choice must match the shipping method.
add_action(
	'woocommerce_after_checkout_validation',
	function ( $data, $errors ) {
		if ( ! WC()->cart || ! WC()->cart->needs_shipping() ) {
			return;
		}
		$type   = afa_posted_order_type();
		$pickup = afa_is_pickup_rate( isset( $data['shipping_method'] ) ? $data['shipping_method'] : array() );

		if ( 'delivery' === $type && $pickup ) {
			$errors->add( 'afa_delivery', __( 'Delivery isn’t available for that address. Choose pickup, or try a different address.', 'afa' ), array( 'id' => 'afa_order_type' ) );
		}
		if ( 'pickup' === $type && ! $pickup ) {
			$errors->add( 'afa_pickup', __( 'Pickup isn’t available right now. Please switch to delivery or contact us.', 'afa' ), array( 'id' => 'afa_order_type' ) );
		}
	},
	10,
	2
);

/* -------------------------------------------------------------------------
 * Save and show the order type and requested time
 * ---------------------------------------------------------------------- */

add_action(
	'woocommerce_checkout_create_order',
	function ( $order, $data ) {
		$type = afa_posted_order_type();
		if ( $type ) {
			$order->update_meta_data( '_afa_order_type', $type );
		}
		if ( ! empty( $data['afa_ready_time'] ) ) {
			$order->update_meta_data( '_afa_ready_time', sanitize_text_field( $data['afa_ready_time'] ) );
		}
	},
	10,
	2
);

add_action(
	'woocommerce_admin_order_data_after_billing_address',
	function ( $order ) {
		$type = $order->get_meta( '_afa_order_type' );
		$time = $order->get_meta( '_afa_ready_time' );
		if ( $type ) {
			echo '<p><strong>' . esc_html__( 'Order type:', 'afa' ) . '</strong><br>' . esc_html( ucfirst( $type ) ) . '</p>';
		}
		if ( $time ) {
			echo '<p><strong>' . esc_html__( 'Requested time:', 'afa' ) . '</strong><br>' . esc_html( $time ) . '</p>';
		}
	}
);

add_filter(
	'woocommerce_email_order_meta_fields',
	function ( $fields, $sent_to_admin, $order ) {
		$type = $order->get_meta( '_afa_order_type' );
		$time = $order->get_meta( '_afa_ready_time' );
		if ( $type ) {
			$fields['afa_order_type'] = array(
				'label' => __( 'Order type', 'afa' ),
				'value' => ucfirst( $type ),
			);
		}
		if ( $time ) {
			$fields['afa_ready_time'] = array(
				'label' => __( 'Requested time', 'afa' ),
				'value' => $time,
			);
		}
		return $fields;
	},
	10,
	3
);

add_action(
	'woocommerce_order_details_after_order_table',
	function ( $order ) {
		$type = $order->get_meta( '_afa_order_type' );
		$time = $order->get_meta( '_afa_ready_time' );
		if ( ! $type && ! $time ) {
			return;
		}
		echo '<ul class="afa-order-facts">';
		if ( $type ) {
			echo '<li><strong>' . esc_html__( 'Order type', 'afa' ) . '</strong> ' . esc_html( ucfirst( $type ) ) . '</li>';
		}
		if ( $time ) {
			echo '<li><strong>' . esc_html__( 'Requested time', 'afa' ) . '</strong> ' . esc_html( $time ) . '</li>';
		}
		echo '</ul>';
	}
);

/* -------------------------------------------------------------------------
 * Single product: link back to the menu
 * ---------------------------------------------------------------------- */

add_action(
	'woocommerce_before_single_product',
	function () {
		echo '<a class="afa-back" href="' . esc_url( wc_get_page_permalink( 'shop' ) ) . '">' . esc_html__( 'Back to the menu', 'afa' ) . '</a>';
	},
	5
);

/* -------------------------------------------------------------------------
 * Cart and Checkout pages must use the classic shortcodes
 * (the theme's pickup/delivery checkout depends on them).
 * ---------------------------------------------------------------------- */

function afa_use_classic_pages() {
	if ( ! function_exists( 'wc_get_page_id' ) ) {
		return;
	}
	$map = array(
		'cart'     => '[woocommerce_cart]',
		'checkout' => '[woocommerce_checkout]',
	);
	foreach ( $map as $page => $shortcode ) {
		$id = wc_get_page_id( $page );
		if ( $id > 0 ) {
			$post = get_post( $id );
			if ( $post && false === strpos( $post->post_content, $shortcode ) ) {
				wp_update_post(
					array(
						'ID'           => $id,
						'post_content' => $shortcode,
					)
				);
			}
		}
	}
}
add_action( 'after_switch_theme', 'afa_use_classic_pages' );

function afa_pages_need_fix() {
	if ( ! function_exists( 'wc_get_page_id' ) ) {
		return false;
	}
	foreach ( array( 'cart' => '[woocommerce_cart]', 'checkout' => '[woocommerce_checkout]' ) as $page => $shortcode ) {
		$id   = wc_get_page_id( $page );
		$post = $id > 0 ? get_post( $id ) : null;
		if ( $post && false === strpos( $post->post_content, $shortcode ) ) {
			return true;
		}
	}
	return false;
}

add_action(
	'admin_post_afa_fix_pages',
	function () {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( esc_html__( 'You do not have permission to do this.', 'afa' ) );
		}
		check_admin_referer( 'afa_fix_pages' );
		afa_use_classic_pages();
		wp_safe_redirect( admin_url( 'themes.php?afa_fixed=1' ) );
		exit;
	}
);

add_action(
	'admin_notices',
	function () {
		if ( ! current_user_can( 'manage_options' ) ) {
			return;
		}
		if ( ! class_exists( 'WooCommerce' ) ) {
			echo '<div class="notice notice-warning"><p><strong>African Food Arena</strong>: ' . esc_html__( 'Install and activate WooCommerce to turn on the menu, cart and checkout.', 'afa' ) . '</p></div>';
			return;
		}
		if ( isset( $_GET['afa_fixed'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
			echo '<div class="notice notice-success is-dismissible"><p>' . esc_html__( 'Cart and Checkout pages now use the classic layout.', 'afa' ) . '</p></div>';
			return;
		}
		if ( afa_pages_need_fix() ) {
			$url = wp_nonce_url( admin_url( 'admin-post.php?action=afa_fix_pages' ), 'afa_fix_pages' );
			echo '<div class="notice notice-warning"><p><strong>African Food Arena</strong>: ' . esc_html__( 'Your Cart and Checkout pages use the block layout. The pickup and delivery options need the classic layout.', 'afa' ) . ' <a class="button button-primary" href="' . esc_url( $url ) . '">' . esc_html__( 'Switch them now', 'afa' ) . '</a></p></div>';
		}
	}
);
