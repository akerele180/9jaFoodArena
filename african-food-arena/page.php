<?php
/**
 * Pages. Cart, checkout and account pages get the wide layout.
 *
 * @package afa
 */

$wide = function_exists( 'is_cart' ) && ( is_cart() || is_checkout() || is_account_page() );

$auth      = function_exists( 'is_account_page' ) && is_account_page() && ! is_user_logged_in() && ! is_wc_endpoint_url();
$confirmed = function_exists( 'is_wc_endpoint_url' ) && is_wc_endpoint_url( 'order-received' );

get_header();
?>
<main id="main" class="afa-main">
	<div class="afa-wrap <?php echo $wide ? '' : 'afa-wrap--narrow'; ?>">
		<?php while ( have_posts() ) : the_post(); ?>
			<article <?php post_class(); ?>>
				<?php if ( ! $auth ) : ?>
				<header class="afa-pagehead">
					<h1><?php echo $confirmed ? esc_html__( 'Order confirmed', 'afa' ) : esc_html( get_the_title() ); ?></h1>
				</header>
				<?php endif; ?>
				<div class="afa-content"><?php the_content(); ?></div>
			</article>
		<?php endwhile; ?>
	</div>
</main>
<?php
get_footer();
