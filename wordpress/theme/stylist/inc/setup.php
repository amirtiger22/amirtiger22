<?php
/**
 * Theme setup: supports, menus, image sizes, rewrites.
 *
 * @package Stylist
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register theme features.
 */
function stylist_setup() {
	load_theme_textdomain( 'stylist', get_template_directory() . '/languages' );

	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'html5', array( 'search-form', 'gallery', 'caption', 'style', 'script' ) );
	add_theme_support( 'responsive-embeds' );

	add_image_size( 'stylist-card', 720, 900, true );
	add_image_size( 'stylist-hero', 2000, 1100, true );

	register_nav_menus(
		array(
			'primary' => 'منوی اصلی',
			'footer'  => 'منوی پایین صفحه',
		)
	);
}
add_action( 'after_setup_theme', 'stylist_setup' );

/**
 * Flush rewrite rules once the theme is activated so /shop/ and /product/ work.
 */
function stylist_flush_rewrites() {
	stylist_register_post_types();
	stylist_register_taxonomies();
	flush_rewrite_rules();
}
add_action( 'after_switch_theme', 'stylist_flush_rewrites' );

/**
 * Use the theme's front page template when no static page is set.
 */
function stylist_front_page_template( $template ) {
	if ( is_front_page() ) {
		$custom = locate_template( 'front-page.php' );
		if ( $custom ) {
			return $custom;
		}
	}
	return $template;
}
add_filter( 'template_include', 'stylist_front_page_template', 20 );

/**
 * Body classes that mirror the app's base typography.
 *
 * @param array $classes Existing classes.
 * @return array
 */
function stylist_body_class( $classes ) {
	$classes[] = 'bg-ivory';
	$classes[] = 'text-ink';
	$classes[] = 'font-sans';
	$classes[] = 'antialiased';
	return $classes;
}
add_filter( 'body_class', 'stylist_body_class' );
