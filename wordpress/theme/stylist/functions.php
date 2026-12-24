<?php
/**
 * Stylist theme bootstrap.
 *
 * @package Stylist
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'STYLIST_VERSION', '1.0.0' );

/*
 * When WordPress sits behind a TLS-terminating proxy (most managed hosts and
 * CDNs), PHP sees plain HTTP and WordPress would print http:// asset URLs on an
 * https:// page, which browsers block as mixed content. Trust the forwarded
 * protocol so is_ssl() reflects the visitor's real connection.
 */
if ( ! empty( $_SERVER['HTTP_X_FORWARDED_PROTO'] ) && 'https' === strtolower( sanitize_text_field( wp_unslash( $_SERVER['HTTP_X_FORWARDED_PROTO'] ) ) ) ) {
	$_SERVER['HTTPS'] = 'on';
}

require_once get_template_directory() . '/inc/icons.php';
require_once get_template_directory() . '/inc/info-pages.php';
require_once get_template_directory() . '/inc/helpers.php';
require_once get_template_directory() . '/inc/setup.php';
require_once get_template_directory() . '/inc/cpt.php';
require_once get_template_directory() . '/inc/cart.php';
require_once get_template_directory() . '/inc/orders.php';
require_once get_template_directory() . '/inc/checkout.php';
require_once get_template_directory() . '/inc/admin.php';
require_once get_template_directory() . '/inc/seed.php';

/**
 * Front-end assets.
 */
function stylist_assets() {
	$version = wp_get_theme()->get( 'Version' );

	wp_enqueue_style( 'stylist-fonts', get_theme_file_uri( '/assets/css/fonts.css' ), array(), $version );
	wp_enqueue_style( 'stylist-app', get_theme_file_uri( '/assets/css/app.css' ), array( 'stylist-fonts' ), $version );
	wp_enqueue_script( 'stylist-theme', get_theme_file_uri( '/assets/js/theme.js' ), array(), $version, true );

	wp_localize_script(
		'stylist-theme',
		'STYLIST',
		array(
			'homeUrl'   => home_url( '/' ),
			'shopUrl'   => stylist_shop_url(),
			'cartUrl'   => stylist_page_url( 'cart' ),
			'checkout'  => stylist_page_url( 'checkout' ),
			'wishlist'  => stylist_page_url( 'wishlist' ),
			'coupons'   => array_keys( stylist_coupons() ),
			'isRtl'     => true,
		)
	);
}
add_action( 'wp_enqueue_scripts', 'stylist_assets' );
