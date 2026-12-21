<?php
/**
 * Illustrated states: empty cart, empty drawer, no dishes, no orders, empty menu,
 * 404, login required, cart issues and order confirmed.
 *
 * @package afa
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Whether any dish is published.
 */
function afa_menu_has_products() {
	if ( ! function_exists( 'wc_get_page_permalink' ) ) {
		return false;
	}
	$counts = wp_count_posts( 'product' );
	return $counts && (int) $counts->publish > 0;
}

/**
 * A few categories to jump to from a state.
 */
function afa_empty_chips() {
	if ( ! taxonomy_exists( 'product_cat' ) ) {
		return array();
	}
	$terms = get_terms(
		array(
			'taxonomy'   => 'product_cat',
			'hide_empty' => true,
			'number'     => 5,
			'exclude'    => array( (int) get_option( 'default_product_cat' ) ),
		)
	);
	return is_wp_error( $terms ) ? array() : $terms;
}

/**
 * Copy, buttons and artwork for each state.
 */
function afa_empty_state_content( $type, $vars = array() ) {
	$has_wc = function_exists( 'wc_get_page_permalink' );
	$shop   = $has_wc ? wc_get_page_permalink( 'shop' ) : home_url( '/' );
	$home   = home_url( '/' );

	$all = array(
		'cart'       => array(
			'title' => __( 'Your cart is hungry', 'afa' ),
			'text'  => __( 'Nothing here yet. Pick something hot from the menu and we’ll start cooking.', 'afa' ),
			'cta'   => __( 'Browse the menu', 'afa' ),
			'url'   => $shop,
			'art'   => 'plus',
			'chips' => true,
		),
		'drawer'     => array(
			'title'   => __( 'Nothing in your cart yet', 'afa' ),
			'text'    => __( 'Add a dish and it will show up here.', 'afa' ),
			'cta'     => __( 'See the menu', 'afa' ),
			'url'     => $shop,
			'art'     => 'plus',
			'compact' => true,
			'close'   => true,
		),
		'products'   => array(
			'title' => __( 'No dishes in this corner', 'afa' ),
			'text'  => __( 'We couldn’t find anything here. Try another category, or see everything we’re cooking.', 'afa' ),
			'cta'   => __( 'See the full menu', 'afa' ),
			'url'   => $shop,
			'art'   => 'search',
			'chips' => true,
		),
		'search'     => array(
			/* translators: %s: search words */
			'title' => sprintf( __( 'No dishes match “%s”', 'afa' ), isset( $vars['query'] ) ? $vars['query'] : '' ),
			'text'  => __( 'Check the spelling, or browse the full menu to see what’s hot today.', 'afa' ),
			'cta'   => __( 'See the full menu', 'afa' ),
			'url'   => $shop,
			'art'   => 'search',
			'chips' => true,
		),
		'orders'     => array(
			'title' => __( 'No orders yet', 'afa' ),
			'text'  => __( 'Your first order is only a few taps away. Jollof is a very good place to start.', 'afa' ),
			'cta'   => __( 'Start an order', 'afa' ),
			'url'   => $shop,
			'art'   => 'receipt',
		),
		'soon'       => array(
			'title' => __( 'The menu is on its way', 'afa' ),
			'text'  => __( 'The kitchen is getting the dishes ready. Check back very soon.', 'afa' ),
			'cta'   => '',
			'url'   => '',
			'art'   => 'clock',
		),
		'owner'      => array(
			'title' => __( 'Your menu is empty', 'afa' ),
			'text'  => __( 'Add your first dish in WooCommerce and it appears here for customers.', 'afa' ),
			'cta'   => __( 'Add a dish', 'afa' ),
			'url'   => admin_url( 'post-new.php?post_type=product' ),
			'art'   => 'plus',
		),
		'lost'       => array(
			'title' => __( 'This plate went missing', 'afa' ),
			'text'  => __( 'We can’t find that page. The link may be old, but the food is always fresh.', 'afa' ),
			'cta'   => $has_wc ? __( 'See the menu', 'afa' ) : __( 'Go home', 'afa' ),
			'url'   => $has_wc ? $shop : $home,
			'cta2'  => $has_wc ? __( 'Go home', 'afa' ) : '',
			'url2'  => $has_wc ? $home : '',
			'art'   => 'question',
		),
		'login'      => array(
			'title' => __( 'Log in to check out', 'afa' ),
			'text'  => __( 'You need an account to place an order here. It only takes a minute.', 'afa' ),
			'cta'   => __( 'Log in or register', 'afa' ),
			'url'   => $has_wc ? wc_get_page_permalink( 'myaccount' ) : $home,
			'art'   => 'lock',
		),
		'cart-issue' => array(
			'title' => __( 'A few things need a look', 'afa' ),
			'text'  => __( 'Something in your cart needs fixing before you can check out. It’s quick to sort out.', 'afa' ),
			'cta'   => __( 'Back to your cart', 'afa' ),
			'url'   => function_exists( 'wc_get_cart_url' ) ? wc_get_cart_url() : $home,
			'art'   => 'alert',
		),
		'thanks'     => array(
			'title' => __( 'Order placed. Thank you!', 'afa' ),
			'text'  => __( 'The kitchen has your order and is on it. A confirmation email is on its way.', 'afa' ),
			'cta'   => __( 'Back to the menu', 'afa' ),
			'url'   => $shop,
			'art'   => 'done',
		),
	);

	$c = isset( $all[ $type ] ) ? $all[ $type ] : $all['cart'];

	foreach ( array( 'title', 'text', 'cta', 'url', 'cta2', 'url2' ) as $key ) {
		if ( isset( $vars[ $key ] ) ) {
			$c[ $key ] = $vars[ $key ];
		}
	}

	return $c;
}

/**
 * Decorative illustration: a brand-blue bowl with a small accent per state.
 */
function afa_empty_art( $accent = 'plus' ) {
	$badge = '<circle cx="266" cy="58" r="23" fill="%s"/>';

	$accents = array(
		'plus'     => sprintf( $badge, '#FFB81F' ) . '<path d="M266 46v24M254 58h24" stroke="#071544" stroke-width="6" stroke-linecap="round"/>',
		'search'   => '<circle cx="260" cy="60" r="20" fill="#fff" fill-opacity=".7" stroke="#FFB81F" stroke-width="8"/><path d="M275 75l19 19" stroke="#FFB81F" stroke-width="9" stroke-linecap="round"/>',
		'clock'    => '<circle cx="266" cy="58" r="23" fill="#fff" stroke="#FFB81F" stroke-width="7"/><path d="M266 44v15l10 6" fill="none" stroke="#071544" stroke-width="5" stroke-linecap="round" stroke-linejoin="round"/>',
		'question' => sprintf( $badge, '#FFB81F' ) . '<path d="M257 54c0-8 6-11 10-11 6 0 10 4 10 9 0 6-8 7-9 14" fill="none" stroke="#071544" stroke-width="5.5" stroke-linecap="round" stroke-linejoin="round"/><circle cx="268" cy="74" r="3.3" fill="#071544"/>',
		'lock'     => sprintf( $badge, '#FFB81F' ) . '<rect x="255" y="57" width="22" height="16" rx="3" fill="#071544"/><path d="M259 57v-5a7 7 0 0 1 14 0v5" fill="none" stroke="#071544" stroke-width="4.5" stroke-linecap="round"/>',
		'alert'    => sprintf( $badge, '#D7301F' ) . '<path d="M266 46v14" stroke="#fff" stroke-width="6" stroke-linecap="round"/><circle cx="266" cy="70" r="3.5" fill="#fff"/>',
		'done'     => sprintf( $badge, '#2FA05A' ) . '<path d="M255 59l8 8 14-16" fill="none" stroke="#fff" stroke-width="6" stroke-linecap="round" stroke-linejoin="round"/>',
		'receipt'  => '',
	);

	$full   = ( 'done' === $accent );
	$behind = '';
	if ( 'receipt' === $accent ) {
		$behind = '<g transform="rotate(-7 90 70)"><path d="M54 22H132V120L123 113L114 120L105 113L96 120L87 113L78 120L69 113L60 120L54 115Z" fill="#fff" stroke="#0445B8" stroke-width="5" stroke-linejoin="round"/><path d="M68 44h50M68 62h38M68 80h46" stroke="#CFDCFF" stroke-width="6" stroke-linecap="round"/></g>';
	}

	$star = 'M0-9L2.4-2.4 9 0 2.4 2.4 0 9-2.4 2.4-9 0-2.4-2.4Z';

	$svg  = '<svg viewBox="0 0 320 240" xmlns="http://www.w3.org/2000/svg" focusable="false" aria-hidden="true">';
	$svg .= $behind;
	$svg .= '<ellipse cx="160" cy="217" rx="102" ry="11" fill="#EAD3A6"/>';
	$svg .= '<g class="afa-steam" fill="none" stroke="#0445B8" stroke-width="6" stroke-linecap="round" opacity=".42"><path d="M126 94c-11-13 11-21 0-36"/><path d="M160 88c-11-13 11-21 0-36"/><path d="M194 94c-11-13 11-21 0-36"/></g>';
	$svg .= '<path d="M58 118H262C262 178 224 208 160 208C96 208 58 178 58 118Z" fill="#0445B8"/>';
	$svg .= '<path d="M72 152C102 180 218 180 248 152" fill="none" stroke="#fff" stroke-width="6" stroke-linecap="round"/>';
	$svg .= '<ellipse cx="160" cy="118" rx="102" ry="26" fill="#fff" stroke="#0445B8" stroke-width="6"/>';
	$svg .= '<ellipse cx="160" cy="119" rx="86" ry="17" fill="#DCE7FF"/>';

	if ( $full ) {
		$svg .= '<path d="M76 120C82 82 238 82 244 120C224 138 96 138 76 120Z" fill="#E8742A"/>';
		$svg .= '<g fill="#F7A23B"><circle cx="110" cy="108" r="4"/><circle cx="142" cy="100" r="4"/><circle cx="176" cy="104" r="4"/><circle cx="206" cy="102" r="4"/><circle cx="228" cy="114" r="4"/><circle cx="124" cy="122" r="4"/><circle cx="190" cy="120" r="4"/></g>';
		$svg .= '<ellipse cx="132" cy="97" rx="15" ry="8" transform="rotate(-16 132 97)" fill="#FFB81F"/><ellipse cx="158" cy="93" rx="15" ry="8" transform="rotate(-8 158 93)" fill="#FFC94D"/>';
	}

	$svg .= '<path d="M222 54L186 120" stroke="#D9A15B" stroke-width="6" stroke-linecap="round"/>';

	if ( $full ) {
		$svg .= '<path d="M62 122C84 150 236 150 258 122" fill="none" stroke="#fff" stroke-width="8" stroke-linecap="round"/>';
	}
	if ( 'receipt' !== $accent ) {
		$svg .= '<ellipse cx="62" cy="88" rx="7" ry="19" transform="rotate(32 62 88)" fill="#D7301F"/><path d="M71 71q5-7 11-5" fill="none" stroke="#2FA05A" stroke-width="4" stroke-linecap="round"/>';
	}

	$svg .= '<g transform="translate(34 138) scale(1.3)"><path class="afa-twinkle" d="' . $star . '" fill="#FFB81F"/></g>';
	$svg .= '<g transform="translate(290 160) scale(1.1)"><path class="afa-twinkle" d="' . $star . '" fill="#FFB81F"/></g>';
	$svg .= '<g transform="translate(96 42)"><path class="afa-twinkle" d="' . $star . '" fill="#FFB81F"/></g>';

	if ( ! empty( $accents[ $accent ] ) ) {
		$svg .= '<g class="afa-bob">' . $accents[ $accent ] . '</g>';
	}
	$svg .= '</svg>';

	return $svg;
}

/**
 * Render a state. $vars can override title/text/buttons, or set 'tag' => 'h1'.
 */
function afa_empty_state( $type, $vars = array() ) {
	$c       = afa_empty_state_content( $type, $vars );
	$compact = ! empty( $c['compact'] );
	$tag     = ! empty( $vars['tag'] ) ? $vars['tag'] : ( $compact ? 'h3' : 'h2' );
	$tag     = in_array( $tag, array( 'h1', 'h2', 'h3' ), true ) ? $tag : 'h2';
	$chips   = ! empty( $c['chips'] ) ? afa_empty_chips() : array();
	$btn     = $compact ? '' : ' afa-btn--lg';

	ob_start();
	?>
	<div class="afa-empty-state afa-empty-state--<?php echo esc_attr( $type ); ?><?php echo $compact ? ' afa-empty-state--compact' : ''; ?>">
		<div class="afa-empty-state__art" aria-hidden="true"><?php echo afa_empty_art( $c['art'] ); // phpcs:ignore WordPress.Security.EscapeOutput ?></div>
		<<?php echo esc_html( $tag ); ?>><?php echo esc_html( $c['title'] ); ?></<?php echo esc_html( $tag ); ?>>
		<p><?php echo esc_html( $c['text'] ); ?></p>
		<?php if ( ! empty( $c['url'] ) && ! empty( $c['cta'] ) ) : ?>
			<div class="afa-empty-state__actions">
				<a class="afa-btn afa-btn--primary<?php echo esc_attr( $btn ); ?>" href="<?php echo esc_url( $c['url'] ); ?>"<?php echo ! empty( $c['close'] ) ? ' data-afa-close' : ''; ?>><?php echo esc_html( $c['cta'] ); ?></a>
				<?php if ( ! empty( $c['url2'] ) && ! empty( $c['cta2'] ) ) : ?>
					<a class="afa-btn afa-btn--ghost<?php echo esc_attr( $btn ); ?>" href="<?php echo esc_url( $c['url2'] ); ?>"><?php echo esc_html( $c['cta2'] ); ?></a>
				<?php endif; ?>
			</div>
		<?php endif; ?>
		<?php if ( $chips ) : ?>
			<div class="afa-empty-state__chips">
				<?php foreach ( $chips as $chip ) : ?>
					<a href="<?php echo esc_url( get_term_link( $chip ) ); ?>"><?php echo esc_html( $chip->name ); ?></a>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>
	</div>
	<?php
	return ob_get_clean();
}

/**
 * Order-confirmed message that reflects what the customer chose.
 */
function afa_thanks_text( $order ) {
	$type = $order->get_meta( '_afa_order_type' );
	$time = $order->get_meta( '_afa_ready_time' );

	if ( 'delivery' === $type ) {
		$text = __( 'The kitchen is on it, and your food is heading to your door.', 'afa' );
	} elseif ( 'pickup' === $type ) {
		/* translators: %s: restaurant address */
		$text = sprintf( __( 'The kitchen is on it. Pick up your food at %s.', 'afa' ), afa_inline( afa_mod( 'afa_address' ) ) );
	} else {
		$text = __( 'The kitchen has your order and is on it.', 'afa' );
	}

	if ( $time ) {
		/* translators: %s: requested time, e.g. "Today at 7:15 PM" */
		$text .= ' ' . sprintf( __( 'Requested time: %s.', 'afa' ), $time );
	}

	return $text . ' ' . __( 'A confirmation email is on its way.', 'afa' );
}

/* -------------------------------------------------------------------------
 * Hooks
 * ---------------------------------------------------------------------- */

// The cart page draws its own empty state (see woocommerce/cart/cart-empty.php).
add_action(
	'init',
	function () {
		remove_action( 'woocommerce_cart_is_empty', 'wc_empty_cart_message', 10 );
	}
);

// Empty cart drawer.
add_action(
	'woocommerce_after_mini_cart',
	function () {
		if ( function_exists( 'WC' ) && WC()->cart && WC()->cart->is_empty() ) {
			echo afa_empty_state( 'drawer' ); // phpcs:ignore WordPress.Security.EscapeOutput
		}
	}
);

// My account > Orders with no orders.
add_action(
	'woocommerce_before_account_orders',
	function ( $has_orders ) {
		if ( ! $has_orders ) {
			echo afa_empty_state( 'orders' ); // phpcs:ignore WordPress.Security.EscapeOutput
		}
	}
);

// Order confirmed.
add_action(
	'woocommerce_before_thankyou',
	function ( $order_id ) {
		$order = wc_get_order( $order_id );
		if ( ! $order || $order->has_status( 'failed' ) ) {
			return;
		}
		echo afa_empty_state( 'thanks', array( 'text' => afa_thanks_text( $order ) ) ); // phpcs:ignore WordPress.Security.EscapeOutput
	}
);
