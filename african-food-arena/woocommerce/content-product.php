<?php
/**
 * A dish in the menu grid.
 *
 * Overrides woocommerce/templates/content-product.php
 *
 * @package afa
 * @version 9.4.0
 */

defined( 'ABSPATH' ) || exit;

global $product;

if ( empty( $product ) || ! $product->is_visible() ) {
	return;
}

$excerpt = wp_trim_words( wp_strip_all_tags( $product->get_short_description() ), 16, '…' );
?>
<li <?php wc_product_class( 'afa-dish', $product ); ?>>
	<div class="afa-dish__figure">
		<?php woocommerce_show_product_loop_sale_flash(); ?>
		<a class="afa-dish__media" href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true">
			<?php echo woocommerce_get_product_thumbnail( 'woocommerce_thumbnail' ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
		</a>
	</div>
	<div class="afa-dish__body">
		<h3 class="afa-dish__title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
		<?php if ( $excerpt ) : ?>
			<p class="afa-dish__desc"><?php echo esc_html( $excerpt ); ?></p>
		<?php endif; ?>
		<div class="afa-dish__foot">
			<span class="afa-dish__price"><?php echo wp_kses_post( $product->get_price_html() ); ?></span>
			<?php
			if ( afa_is_quick_buy( $product ) ) {
				echo afa_buy_control( $product, 'loop' ); // phpcs:ignore WordPress.Security.EscapeOutput
			} else {
				woocommerce_template_loop_add_to_cart();
			}
			?>
		</div>
	</div>
</li>
