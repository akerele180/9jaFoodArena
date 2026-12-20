<?php
/**
 * Wrapper for WooCommerce shop, category and product pages.
 *
 * @package afa
 */

get_header();

$is_archive = function_exists( 'is_shop' ) && ( is_shop() || is_product_taxonomy() );
?>
<main id="main" class="afa-main afa-shop">
	<div class="afa-wrap">
		<?php if ( $is_archive ) : ?>
			<header class="afa-pagehead">
				<h1><?php echo is_shop() ? esc_html__( 'The menu', 'afa' ) : esc_html( single_term_title( '', false ) ); ?></h1>
				<?php if ( is_product_taxonomy() && term_description() ) : ?>
					<div class="afa-pagehead__desc"><?php echo wp_kses_post( term_description() ); ?></div>
				<?php endif; ?>
			</header>
			<?php get_template_part( 'template-parts/menu-nav' ); ?>
		<?php endif; ?>

		<?php woocommerce_content(); ?>
	</div>
</main>
<?php
get_footer();
