<?php
/**
 * Site header.
 *
 * @package afa
 */

$status = afa_status();
?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip-link screen-reader-text" href="#main"><?php esc_html_e( 'Skip to content', 'afa' ); ?></a>

<div class="afa-topbar">
	<div class="afa-wrap afa-topbar__inner">
		<div class="afa-mode" role="group" aria-label="<?php esc_attr_e( 'Order type', 'afa' ); ?>">
			<button type="button" data-afa-mode="pickup" aria-pressed="true"><?php esc_html_e( 'Pickup', 'afa' ); ?></button>
			<button type="button" data-afa-mode="delivery" aria-pressed="false"><?php esc_html_e( 'Delivery', 'afa' ); ?></button>
		</div>

		<p class="afa-topbar__note">
			<span class="afa-mode-note" data-mode="pickup">
				<?php
				/* translators: %s: restaurant address */
				printf( esc_html__( 'Pickup at %s', 'afa' ), esc_html( afa_inline( afa_mod( 'afa_address' ) ) ) );
				?>
			</span>
			<span class="afa-mode-note" data-mode="delivery"><?php echo esc_html( afa_inline( afa_mod( 'afa_delivery_area' ) ) ); ?></span>
		</p>

		<div class="afa-topbar__info">
			<?php if ( $status ) : ?>
				<span class="afa-status <?php echo $status['open'] ? 'is-open' : 'is-closed'; ?>"><?php echo esc_html( $status['label'] ); ?></span>
			<?php endif; ?>
			<?php if ( afa_mod( 'afa_phone' ) ) : ?>
				<a class="afa-topbar__phone" href="<?php echo esc_attr( afa_phone_href() ); ?>"><?php echo esc_html( afa_mod( 'afa_phone' ) ); ?></a>
			<?php endif; ?>
		</div>
	</div>
</div>

<header class="afa-header">
	<div class="afa-wrap afa-header__inner">
		<div class="afa-logo"><?php afa_logo(); ?></div>

		<nav class="afa-nav" id="afa-nav" aria-label="<?php esc_attr_e( 'Primary', 'afa' ); ?>">
			<?php
			wp_nav_menu(
				array(
					'theme_location' => 'primary',
					'container'      => false,
					'menu_class'     => 'afa-menu',
					'fallback_cb'    => 'afa_fallback_menu',
					'depth'          => 1,
				)
			);
			?>
		</nav>

		<?php if ( function_exists( 'wc_get_cart_url' ) ) : ?>
			<a class="afa-cartbtn" href="<?php echo esc_url( wc_get_cart_url() ); ?>" data-afa-cart>
				<?php echo afa_icon( 'bag' ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
				<span class="afa-cartbtn__label"><?php esc_html_e( 'Cart', 'afa' ); ?></span>
				<?php echo afa_cart_count_html(); // phpcs:ignore WordPress.Security.EscapeOutput ?>
			</a>
		<?php endif; ?>

		<button class="afa-navtoggle" type="button" aria-controls="afa-nav" aria-expanded="false" data-afa-navtoggle>
			<span class="screen-reader-text"><?php esc_html_e( 'Menu', 'afa' ); ?></span>
			<span class="afa-navtoggle__bars" aria-hidden="true"></span>
		</button>
	</div>
</header>
