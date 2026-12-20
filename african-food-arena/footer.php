<?php
/**
 * Site footer, with the slide-out cart.
 *
 * @package afa
 */

$social = array(
	'Instagram' => afa_mod( 'afa_instagram' ),
	'Facebook'  => afa_mod( 'afa_facebook' ),
	'TikTok'    => afa_mod( 'afa_tiktok' ),
);
?>
<footer class="afa-footer">
	<div class="afa-wrap afa-footer__grid">
		<div class="afa-footer__brand">
			<img src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/badge.png' ); ?>" alt="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?>" width="96" height="96" loading="lazy">
			<p><?php echo esc_html( afa_mod( 'afa_footer_text' ) ); ?></p>
		</div>

		<div class="afa-footer__col">
			<h2><?php esc_html_e( 'Visit', 'afa' ); ?></h2>
			<p><?php echo nl2br( esc_html( afa_mod( 'afa_address' ) ) ); ?></p>
			<p><?php echo esc_html( afa_mod( 'afa_hours_text' ) ); ?></p>
			<?php if ( afa_mod( 'afa_phone' ) ) : ?>
				<p><a href="<?php echo esc_attr( afa_phone_href() ); ?>"><?php echo esc_html( afa_mod( 'afa_phone' ) ); ?></a></p>
			<?php endif; ?>
		</div>

		<div class="afa-footer__col">
			<h2><?php esc_html_e( 'Explore', 'afa' ); ?></h2>
			<?php
			wp_nav_menu(
				array(
					'theme_location' => 'footer',
					'container'      => false,
					'menu_class'     => 'afa-footer__menu',
					'fallback_cb'    => 'afa_fallback_menu',
					'depth'          => 1,
				)
			);
			?>
			<ul class="afa-footer__social">
				<?php foreach ( $social as $label => $url ) : ?>
					<?php if ( $url ) : ?>
						<li><a href="<?php echo esc_url( $url ); ?>" rel="noopener" target="_blank"><?php echo esc_html( $label ); ?></a></li>
					<?php endif; ?>
				<?php endforeach; ?>
			</ul>
		</div>
	</div>
	<div class="afa-wrap afa-footer__legal">
		<p>&copy; <?php echo esc_html( gmdate( 'Y' ) ); ?> <?php echo esc_html( get_bloginfo( 'name' ) ); ?></p>
	</div>
</footer>

<?php if ( function_exists( 'woocommerce_mini_cart' ) ) : ?>
	<div class="afa-drawer" id="afa-drawer" aria-hidden="true">
		<div class="afa-drawer__scrim" data-afa-close></div>
		<aside class="afa-drawer__panel" role="dialog" aria-modal="true" aria-labelledby="afa-drawer-title">
			<header class="afa-drawer__head">
				<h2 id="afa-drawer-title"><?php esc_html_e( 'Your cart', 'afa' ); ?></h2>
				<button type="button" class="afa-drawer__x" data-afa-close aria-label="<?php esc_attr_e( 'Close cart', 'afa' ); ?>"><?php echo afa_icon( 'x' ); // phpcs:ignore WordPress.Security.EscapeOutput ?></button>
			</header>
			<div class="widget_shopping_cart_content"><?php woocommerce_mini_cart(); ?></div>
		</aside>
	</div>
<?php endif; ?>

<?php wp_footer(); ?>
</body>
</html>
