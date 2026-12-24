<?php
/**
 * Custom post types and taxonomies.
 *
 * @package Stylist
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register the product and order post types.
 */
function stylist_register_post_types() {
	register_post_type(
		'product',
		array(
			'labels'        => array(
				'name'               => 'محصولات',
				'singular_name'      => 'محصول',
				'add_new'            => 'افزودن محصول',
				'add_new_item'       => 'افزودن محصول تازه',
				'edit_item'          => 'ویرایش محصول',
				'new_item'           => 'محصول تازه',
				'view_item'          => 'مشاهدهٔ محصول',
				'search_items'       => 'جست‌وجوی محصولات',
				'not_found'          => 'محصولی پیدا نشد',
				'not_found_in_trash' => 'محصولی در زباله‌دان نیست',
				'all_items'          => 'همهٔ محصولات',
			),
			'public'        => true,
			'has_archive'   => 'shop',
			'rewrite'       => array(
				'slug'       => 'product',
				'with_front' => false,
			),
			'menu_icon'     => 'dashicons-tag',
			'menu_position' => 20,
			'supports'      => array( 'title', 'editor', 'excerpt', 'thumbnail', 'page-attributes' ),
			'show_in_rest'  => true,
		)
	);

	register_post_type(
		'stylist_order',
		array(
			'labels'       => array(
				'name'          => 'سفارش‌ها',
				'singular_name' => 'سفارش',
				'edit_item'     => 'مشاهدهٔ سفارش',
				'view_item'     => 'مشاهدهٔ سفارش',
				'all_items'     => 'همهٔ سفارش‌ها',
				'search_items'  => 'جست‌وجوی سفارش‌ها',
				'not_found'     => 'سفارشی ثبت نشده',
			),
			'public'       => false,
			'show_ui'      => true,
			'show_in_menu' => true,
			'menu_icon'    => 'dashicons-clipboard',
			'supports'     => array( 'title' ),
			'capabilities' => array( 'create_posts' => 'do_not_allow' ),
			'map_meta_cap' => true,
		)
	);
}
add_action( 'init', 'stylist_register_post_types' );

/**
 * Register taxonomies used for filtering.
 */
function stylist_register_taxonomies() {
	register_taxonomy(
		'department',
		array( 'product' ),
		array(
			'labels'            => array(
				'name'          => 'بخش‌ها',
				'singular_name' => 'بخش',
				'add_new_item'  => 'افزودن بخش',
			),
			'public'            => true,
			'hierarchical'      => false,
			'show_admin_column' => true,
			'show_in_rest'      => true,
			'rewrite'           => array( 'slug' => 'department' ),
		)
	);

	register_taxonomy(
		'collection',
		array( 'product' ),
		array(
			'labels'            => array(
				'name'          => 'کالکشن‌ها',
				'singular_name' => 'کالکشن',
				'add_new_item'  => 'افزودن کالکشن',
			),
			'public'            => true,
			'hierarchical'      => true,
			'show_admin_column' => true,
			'show_in_rest'      => true,
			'rewrite'           => array( 'slug' => 'collection' ),
		)
	);

	register_taxonomy(
		'product_type',
		array( 'product' ),
		array(
			'labels'            => array(
				'name'          => 'دسته‌بندی نوع',
				'singular_name' => 'نوع',
			),
			'public'            => false,
			'show_ui'           => true,
			'show_admin_column' => true,
			'hierarchical'      => false,
			'show_in_rest'      => true,
		)
	);

	register_taxonomy(
		'size',
		array( 'product' ),
		array(
			'labels'            => array(
				'name'          => 'سایزها',
				'singular_name' => 'سایز',
			),
			'public'            => false,
			'show_ui'           => true,
			'show_admin_column' => true,
			'hierarchical'      => false,
			'show_in_rest'      => true,
		)
	);

	register_taxonomy(
		'color',
		array( 'product' ),
		array(
			'labels'            => array(
				'name'          => 'رنگ‌ها',
				'singular_name' => 'رنگ',
			),
			'public'            => false,
			'show_ui'           => true,
			'show_admin_column' => true,
			'hierarchical'      => false,
			'show_in_rest'      => true,
		)
	);
}
add_action( 'init', 'stylist_register_taxonomies', 5 );

/**
 * Register product meta so it is available through the REST API and saved properly.
 */
function stylist_register_meta() {
	$fields = array(
		'price'       => 'integer',
		'compare_at'  => 'integer',
		'popularity'  => 'integer',
		'in_stock'    => 'boolean',
		'is_new'      => 'boolean',
		'bestseller'  => 'boolean',
		'released_at' => 'string',
		'images'      => 'array',
		'colors'      => 'array',
		'details'     => 'array',
	);

	foreach ( $fields as $key => $type ) {
		register_post_meta(
			'product',
			'_stylist_' . $key,
			array(
				'type'          => $type,
				'single'        => true,
				'show_in_rest'  => false,
				'auth_callback' => function () {
					return current_user_can( 'edit_posts' );
				},
			)
		);
	}
}
add_action( 'init', 'stylist_register_meta', 6 );
