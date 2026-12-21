<?php
/**
 * Homepage.
 *
 * @package afa
 */

$has_wc   = function_exists( 'wc_get_page_permalink' );
$shop_url = $has_wc ? wc_get_page_permalink( 'shop' ) : home_url( '/' );
$hero     = afa_hero_image();

$cats = array();
if ( $has_wc ) {
	$cats = get_terms(
		array(
			'taxonomy'   => 'product_cat',
			'hide_empty' => true,
			'number'     => 8,
			'exclude'    => array( (int) get_option( 'default_product_cat' ) ),
		)
	);
	if ( is_wp_error( $cats ) ) {
		$cats = array();
	}
}

get_header();
?>
<main id="main" class="afa-main afa-home">

	<section class="afa-hero">
		<div class="afa-wrap afa-hero__inner">
			<div class="afa-hero__copy">
				<h1><?php echo esc_html( afa_mod( 'afa_hero_title' ) ); ?></h1>
				<p><?php echo esc_html( afa_mod( 'afa_hero_text' ) ); ?></p>
				<div class="afa-hero__actions">
					<a class="afa-btn afa-btn--primary afa-btn--lg" href="<?php echo esc_url( $shop_url ); ?>"><?php echo esc_html( afa_mod( 'afa_hero_cta' ) ); ?></a>
					<a class="afa-btn afa-btn--light afa-btn--lg" href="#how-it-works"><?php esc_html_e( 'How ordering works', 'afa' ); ?></a>
				</div>
			</div>
			<div class="afa-hero__media <?php echo $hero['is_art'] ? 'is-art' : ''; ?>">
				<img src="<?php echo esc_url( $hero['url'] ); ?>" alt="<?php esc_attr_e( 'A plate of jollof rice, grilled suya and hot pepper soup', 'afa' ); ?>" width="720" height="720" fetchpriority="high">
			</div>
		</div>
	</section>

	<?php if ( ! $has_wc ) : ?>
		<section class="afa-section">
			<div class="afa-wrap">
				<p class="afa-empty"><?php esc_html_e( 'The menu appears here once WooCommerce is installed and activated.', 'afa' ); ?></p>
			</div>
		</section>
	<?php else : ?>

		<?php if ( $cats ) : ?>
			<section class="afa-section afa-section--tight" aria-labelledby="afa-cats-title">
				<div class="afa-wrap">
					<h2 id="afa-cats-title" class="afa-h2"><?php esc_html_e( 'What are you hungry for?', 'afa' ); ?></h2>
					<div class="afa-cats">
						<?php foreach ( $cats as $cat ) : ?>
							<?php
							$thumb_id = (int) get_term_meta( $cat->term_id, 'thumbnail_id', true );
							$img      = $thumb_id ? wp_get_attachment_image( $thumb_id, 'thumbnail', false, array( 'loading' => 'lazy' ) ) : '';
							?>
							<a class="afa-cat" href="<?php echo esc_url( get_term_link( $cat ) ); ?>">
								<span class="afa-cat__img">
									<?php echo $img ? $img : '<span class="afa-cat__initial" aria-hidden="true">' . esc_html( mb_substr( $cat->name, 0, 1 ) ) . '</span>'; // phpcs:ignore WordPress.Security.EscapeOutput ?>
								</span>
								<span class="afa-cat__name"><?php echo esc_html( $cat->name ); ?></span>
							</a>
						<?php endforeach; ?>
					</div>
				</div>
			</section>
		<?php endif; ?>

		<?php if ( afa_menu_has_products() ) : ?>
		<section class="afa-section" aria-labelledby="afa-popular-title">
			<div class="afa-wrap">
				<div class="afa-section__head">
					<h2 id="afa-popular-title" class="afa-h2"><?php esc_html_e( 'Popular right now', 'afa' ); ?></h2>
					<a class="afa-link" href="<?php echo esc_url( $shop_url ); ?>"><?php esc_html_e( 'See the full menu', 'afa' ); ?></a>
				</div>
				<?php
				if ( function_exists( 'wc_get_featured_product_ids' ) && wc_get_featured_product_ids() ) {
					echo do_shortcode( '[products limit="8" columns="4" visibility="featured"]' );
				} else {
					echo do_shortcode( '[products limit="8" columns="4" orderby="popularity"]' );
				}
				?>
			</div>
		</section>
		<?php else : ?>
			<section class="afa-section">
				<div class="afa-wrap">
					<?php echo afa_empty_state( current_user_can( 'manage_woocommerce' ) ? 'owner' : 'soon' ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
				</div>
			</section>
		<?php endif; ?>

	<?php endif; ?>

	<section class="afa-section afa-section--warm" id="how-it-works" aria-labelledby="afa-how-title">
		<div class="afa-wrap">
			<h2 id="afa-how-title" class="afa-h2"><?php esc_html_e( 'How ordering works', 'afa' ); ?></h2>
			<ol class="afa-steps">
				<li>
					<h3><?php esc_html_e( 'Pick your food', 'afa' ); ?></h3>
					<p><?php esc_html_e( 'Browse the menu and add what you like to your cart.', 'afa' ); ?></p>
				</li>
				<li>
					<h3><?php esc_html_e( 'Check out online', 'afa' ); ?></h3>
					<p><?php esc_html_e( 'Choose pickup or delivery, pick a time, and pay securely.', 'afa' ); ?></p>
				</li>
				<li>
					<h3><?php esc_html_e( 'Eat it hot', 'afa' ); ?></h3>
					<p><?php esc_html_e( 'We cook your order fresh. Collect it, or we bring it to you.', 'afa' ); ?></p>
				</li>
			</ol>
		</div>
	</section>

	<section class="afa-visit" aria-labelledby="afa-visit-title">
		<div class="afa-wrap">
			<h2 id="afa-visit-title" class="afa-h2"><?php esc_html_e( 'Pickup and delivery', 'afa' ); ?></h2>
			<div class="afa-visit__grid">
				<div>
					<h3><?php esc_html_e( 'Pickup', 'afa' ); ?></h3>
					<p><?php echo nl2br( esc_html( afa_mod( 'afa_address' ) ) ); ?></p>
					<p><?php echo esc_html( afa_mod( 'afa_hours_text' ) ); ?></p>
					<?php if ( afa_mod( 'afa_phone' ) ) : ?>
						<p><a href="<?php echo esc_attr( afa_phone_href() ); ?>"><?php echo esc_html( afa_mod( 'afa_phone' ) ); ?></a></p>
					<?php endif; ?>
				</div>
				<div>
					<h3><?php esc_html_e( 'Delivery', 'afa' ); ?></h3>
					<p><?php echo nl2br( esc_html( afa_mod( 'afa_delivery_area' ) ) ); ?></p>
					<p><?php echo nl2br( esc_html( afa_mod( 'afa_delivery_note' ) ) ); ?></p>
				</div>
			</div>
		</div>
	</section>

</main>
<?php
get_footer();
