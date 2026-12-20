<?php
/**
 * 404 page.
 *
 * @package afa
 */

get_header();
?>
<main id="main" class="afa-main">
	<div class="afa-wrap afa-wrap--narrow afa-notfound">
		<header class="afa-pagehead">
			<h1><?php esc_html_e( 'We can’t find that page', 'afa' ); ?></h1>
			<p><?php esc_html_e( 'The link may be old, but the food is fresh. Head to the menu to order.', 'afa' ); ?></p>
		</header>
		<p>
			<?php if ( function_exists( 'wc_get_page_permalink' ) ) : ?>
				<a class="afa-btn afa-btn--primary" href="<?php echo esc_url( wc_get_page_permalink( 'shop' ) ); ?>"><?php esc_html_e( 'See the menu', 'afa' ); ?></a>
			<?php endif; ?>
			<a class="afa-btn afa-btn--ghost" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Go home', 'afa' ); ?></a>
		</p>
	</div>
</main>
<?php
get_footer();
