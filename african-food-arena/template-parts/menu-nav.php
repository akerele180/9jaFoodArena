<?php
/**
 * Category pills above the menu grid.
 *
 * @package afa
 */

$terms = get_terms(
	array(
		'taxonomy'   => 'product_cat',
		'hide_empty' => true,
		'exclude'    => array( (int) get_option( 'default_product_cat' ) ),
	)
);

if ( is_wp_error( $terms ) || empty( $terms ) ) {
	return;
}

$current = is_tax( 'product_cat' ) ? get_queried_object_id() : 0;
?>
<nav class="afa-pills" aria-label="<?php esc_attr_e( 'Menu categories', 'afa' ); ?>">
	<a href="<?php echo esc_url( wc_get_page_permalink( 'shop' ) ); ?>" class="<?php echo $current ? '' : 'is-current'; ?>" <?php echo $current ? '' : 'aria-current="page"'; ?>><?php esc_html_e( 'All', 'afa' ); ?></a>
	<?php foreach ( $terms as $term ) : ?>
		<a href="<?php echo esc_url( get_term_link( $term ) ); ?>" class="<?php echo (int) $term->term_id === $current ? 'is-current' : ''; ?>" <?php echo (int) $term->term_id === $current ? 'aria-current="page"' : ''; ?>><?php echo esc_html( $term->name ); ?></a>
	<?php endforeach; ?>
</nav>
