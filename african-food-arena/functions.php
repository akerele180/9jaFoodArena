<?php
/**
 * African Food Arena theme functions.
 *
 * @package afa
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'AFA_VERSION', '1.0.0' );

require_once get_template_directory() . '/inc/store.php';
require_once get_template_directory() . '/inc/customizer.php';
require_once get_template_directory() . '/inc/woocommerce.php';
require_once get_template_directory() . '/inc/empty-states.php';
require_once get_template_directory() . '/inc/cart-ajax.php';

/**
 * Theme setup.
 */
function afa_setup() {
	load_theme_textdomain( 'afa', get_template_directory() . '/languages' );

	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'html5', array( 'search-form', 'gallery', 'caption', 'style', 'script' ) );
	add_theme_support(
		'custom-logo',
		array(
			'height'      => 120,
			'width'       => 320,
			'flex-width'  => true,
			'flex-height' => true,
		)
	);

	register_nav_menus(
		array(
			'primary' => __( 'Primary menu', 'afa' ),
			'footer'  => __( 'Footer menu', 'afa' ),
		)
	);
}
add_action( 'after_setup_theme', 'afa_setup' );

/**
 * Remember the customer's Pickup/Delivery choice before the page paints,
 * so the toggle never flashes the wrong state.
 */
function afa_head_script() {
	?>
	<script>
	(function(){var t='pickup';try{if(localStorage.getItem('afa_order_type')==='delivery'){t='delivery';}}catch(e){}document.documentElement.classList.add('afa-type-'+t,'afa-js');})();
	</script>
	<?php
	if ( ! has_site_icon() ) {
		$uri = get_template_directory_uri() . '/assets/images/';
		echo '<link rel="icon" type="image/png" sizes="32x32" href="' . esc_url( $uri . 'favicon-32.png' ) . '">' . "\n";
		echo '<link rel="icon" type="image/png" sizes="192x192" href="' . esc_url( $uri . 'favicon-192.png' ) . '">' . "\n";
		echo '<link rel="apple-touch-icon" href="' . esc_url( $uri . 'favicon-180.png' ) . '">' . "\n";
	}
}
add_action( 'wp_head', 'afa_head_script', 1 );

/**
 * Scripts and styles.
 */
function afa_assets() {
	$dir = get_template_directory();
	$uri = get_template_directory_uri();

	wp_enqueue_style(
		'afa-fonts',
		'https://fonts.googleapis.com/css2?family=Baloo+2:wght@600;700;800&family=Figtree:wght@400;500;600;700&display=swap',
		array(),
		null
	);
	wp_enqueue_style( 'afa-main', $uri . '/assets/css/main.css', array( 'afa-fonts' ), filemtime( $dir . '/assets/css/main.css' ) );

	wp_enqueue_script( 'afa-main', $uri . '/assets/js/main.js', array(), filemtime( $dir . '/assets/js/main.js' ), true );
}
add_action( 'wp_enqueue_scripts', 'afa_assets' );

/**
 * Primary menu fallback until the owner builds a menu in Appearance > Menus.
 */
function afa_fallback_menu() {
	echo '<ul class="afa-menu">';
	echo '<li><a href="' . esc_url( home_url( '/' ) ) . '">' . esc_html__( 'Home', 'afa' ) . '</a></li>';
	if ( function_exists( 'wc_get_page_permalink' ) ) {
		echo '<li><a href="' . esc_url( wc_get_page_permalink( 'shop' ) ) . '">' . esc_html__( 'Menu', 'afa' ) . '</a></li>';
		echo '<li><a href="' . esc_url( wc_get_page_permalink( 'myaccount' ) ) . '">' . esc_html__( 'My account', 'afa' ) . '</a></li>';
	}
	echo '</ul>';
}

/**
 * Inline SVG icons.
 */
function afa_icon( $name ) {
	$icons = array(
		'bag' => '<svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M6 7h12l1 13H5L6 7z"/><path d="M9 7a3 3 0 0 1 6 0"/></svg>',
		'x'   => '<svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" aria-hidden="true" focusable="false"><path d="M6 6l12 12M18 6L6 18"/></svg>',
	);
	return isset( $icons[ $name ] ) ? $icons[ $name ] : '';
}

/**
 * Logo markup: Customizer logo first, bundled logo as fallback.
 */
function afa_logo() {
	if ( has_custom_logo() ) {
		the_custom_logo();
		return;
	}
	printf(
		'<a class="custom-logo-link" href="%1$s" rel="home"><img class="custom-logo" src="%2$s" alt="%3$s" width="164" height="80"></a>',
		esc_url( home_url( '/' ) ),
		esc_url( get_template_directory_uri() . '/assets/images/logo.png' ),
		esc_attr( get_bloginfo( 'name' ) )
	);
}
