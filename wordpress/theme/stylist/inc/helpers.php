<?php
/**
 * Data helpers: prices, products, shop queries, navigation.
 *
 * @package Stylist
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Convert Latin digits (and the grouping comma) to Persian ones.
 *
 * @param string|int $value Value.
 * @return string
 */
function stylist_num( $value ) {
	return str_replace(
		array( '0', '1', '2', '3', '4', '5', '6', '7', '8', '9', ',' ),
		array( '۰', '۱', '۲', '۳', '۴', '۵', '۶', '۷', '۸', '۹', '٬' ),
		(string) $value
	);
}

/**
 * Format a Toman amount.
 *
 * @param float|int $amount Amount in Toman.
 * @return string
 */
function stylist_money( $amount ) {
	return stylist_num( number_format( (float) $amount, 0, '.', ',' ) ) . ' تومان';
}

/**
 * Discount percentage between price and compare-at price.
 *
 * @param int $price      Current price.
 * @param int $compare_at Original price.
 * @return int
 */
function stylist_discount_percent( $price, $compare_at ) {
	if ( ! $compare_at || $compare_at <= $price ) {
		return 0;
	}

	return (int) round( ( ( $compare_at - $price ) / $compare_at ) * 100 );
}

/**
 * Format an ISO date with Persian month names.
 *
 * @param string $iso ISO date.
 * @return string
 */
function stylist_date( $iso ) {
	$timestamp = strtotime( (string) $iso );

	if ( ! $timestamp ) {
		return '';
	}

	return stylist_num( date_i18n( 'j F Y', $timestamp ) );
}

/**
 * URL of a theme asset.
 *
 * @param string $path Relative path inside /assets.
 * @return string
 */
function stylist_asset( $path ) {
	return get_theme_file_uri( '/assets/' . ltrim( $path, '/' ) );
}

/**
 * Permalink of a page by slug, with a graceful fallback.
 *
 * @param string $slug Page slug.
 * @return string
 */
function stylist_page_url( $slug ) {
	$page = get_page_by_path( $slug );

	return $page ? get_permalink( $page ) : home_url( '/' . $slug . '/' );
}

/**
 * Shop archive URL with optional query args.
 *
 * @param array $query Query args.
 * @return string
 */
function stylist_shop_url( array $query = array() ) {
	$base = get_post_type_archive_link( 'product' );
	$base = $base ? $base : home_url( '/shop/' );

	return $query ? add_query_arg( $query, $base ) : $base;
}

/**
 * Department slugs and Persian labels, in display order.
 *
 * @return array<string,string>
 */
function stylist_departments() {
	return array(
		'women'       => 'زنانه',
		'men'         => 'مردانه',
		'shoes'       => 'کفش',
		'bags'        => 'کیف',
		'accessories' => 'اکسسوری',
	);
}

/**
 * Product type slugs and Persian labels.
 *
 * @return array<string,string>
 */
function stylist_product_types() {
	return array(
		'outerwear'   => 'کاپشن و پالتو',
		'clothing'    => 'پوشاک',
		'knitwear'    => 'بافت',
		'tailoring'   => 'خیاطی',
		'shoes'       => 'کفش',
		'bags'        => 'کیف',
		'accessories' => 'اکسسوری',
	);
}

/**
 * Sort options shown in the shop toolbar.
 *
 * @return array<string,string>
 */
function stylist_sort_options() {
	return array(
		'featured'   => 'پیشنهاد ما',
		'newest'     => 'جدیدترین',
		'price-asc'  => 'ارزان‌ترین',
		'price-desc' => 'گران‌ترین',
		'popular'    => 'محبوب‌ترین',
	);
}

/**
 * Main navigation links.
 *
 * @return array<int,array{label:string,url:string,sale?:bool}>
 */
function stylist_nav_links() {
	return array(
		array(
			'label' => 'جدیدترین‌ها',
			'url'   => stylist_shop_url( array( 'sort' => 'newest' ) ),
		),
		array(
			'label' => 'زنانه',
			'url'   => stylist_shop_url( array( 'department' => 'women' ) ),
		),
		array(
			'label' => 'مردانه',
			'url'   => stylist_shop_url( array( 'department' => 'men' ) ),
		),
		array(
			'label' => 'کفش',
			'url'   => stylist_shop_url( array( 'department' => 'shoes' ) ),
		),
		array(
			'label' => 'اکسسوری',
			'url'   => stylist_shop_url( array( 'department' => 'accessories' ) ),
		),
		array(
			'label' => 'کالکشن‌ها',
			'url'   => stylist_page_url( 'collections' ),
		),
		array(
			'label' => 'حراج',
			'url'   => stylist_shop_url( array( 'sale' => 1 ) ),
			'sale'  => true,
		),
	);
}

/**
 * Footer link columns.
 *
 * @return array<int,array{title:string,links:array<int,array{label:string,url:string}>}>
 */
function stylist_footer_columns() {
	return array(
		array(
			'title' => 'خرید',
			'links' => array(
				array(
					'label' => 'جدیدترین‌ها',
					'url'   => stylist_shop_url( array( 'sort' => 'newest' ) ),
				),
				array(
					'label' => 'زنانه',
					'url'   => stylist_shop_url( array( 'department' => 'women' ) ),
				),
				array(
					'label' => 'مردانه',
					'url'   => stylist_shop_url( array( 'department' => 'men' ) ),
				),
				array(
					'label' => 'کفش',
					'url'   => stylist_shop_url( array( 'department' => 'shoes' ) ),
				),
				array(
					'label' => 'اکسسوری',
					'url'   => stylist_shop_url( array( 'department' => 'accessories' ) ),
				),
				array(
					'label' => 'حراج',
					'url'   => stylist_shop_url( array( 'sale' => 1 ) ),
				),
			),
		),
		array(
			'title' => 'خدمات مشتریان',
			'links' => array(
				array(
					'label' => 'تماس با ما',
					'url'   => stylist_page_url( 'contact' ),
				),
				array(
					'label' => 'ارسال و تحویل',
					'url'   => stylist_page_url( 'shipping' ),
				),
				array(
					'label' => 'مرجوعی',
					'url'   => stylist_page_url( 'returns' ),
				),
				array(
					'label' => 'راهنمای سایز',
					'url'   => stylist_page_url( 'size-guide' ),
				),
				array(
					'label' => 'سوالات متداول',
					'url'   => stylist_page_url( 'faqs' ),
				),
			),
		),
		array(
			'title' => 'دربارهٔ ما',
			'links' => array(
				array(
					'label' => 'داستان ما',
					'url'   => stylist_page_url( 'our-story' ),
				),
				array(
					'label' => 'کالکشن‌ها',
					'url'   => stylist_page_url( 'collections' ),
				),
				array(
					'label' => 'حریم خصوصی',
					'url'   => stylist_page_url( 'privacy' ),
				),
				array(
					'label' => 'شرایط و قوانین',
					'url'   => stylist_page_url( 'terms' ),
				),
			),
		),
	);
}

/**
 * Social links.
 *
 * @return array<int,array{label:string,href:string}>
 */
function stylist_social_links() {
	return array(
		array(
			'label' => 'اینستاگرام',
			'href'  => 'https://instagram.com',
		),
		array(
			'label' => 'پینترست',
			'href'  => 'https://pinterest.com',
		),
		array(
			'label' => 'تیک‌تاک',
			'href'  => 'https://tiktok.com',
		),
	);
}

/**
 * Resolve a stored image reference (attachment ID, file name or absolute URL).
 *
 * @param mixed  $value Image reference.
 * @param string $size  Image size for attachments.
 * @return string
 */
function stylist_image_url( $value, $size = 'large' ) {
	if ( is_numeric( $value ) ) {
		$url = wp_get_attachment_image_url( (int) $value, $size );
		if ( $url ) {
			return $url;
		}
	}

	if ( is_string( $value ) && '' !== $value ) {
		if ( 0 === strpos( $value, 'http' ) ) {
			return $value;
		}

		return stylist_asset( 'images/' . ltrim( $value, '/' ) );
	}

	return stylist_asset( 'images/hero.jpg' );
}

/**
 * Read a product meta value.
 *
 * @param int    $post_id Product ID.
 * @param string $key     Meta key without prefix.
 * @param mixed  $default Fallback.
 * @return mixed
 */
function stylist_meta( $post_id, $key, $default = '' ) {
	$value = get_post_meta( $post_id, '_stylist_' . $key, true );

	if ( '' === $value || null === $value || array() === $value ) {
		return $default;
	}

	return $value;
}

/**
 * Build the product array used by every template.
 *
 * @param int|WP_Post|null $post Product.
 * @return array|null
 */
function stylist_product( $post = null ) {
	$post = get_post( $post );

	if ( ! $post || 'product' !== $post->post_type ) {
		return null;
	}

	$id      = $post->ID;
	$price   = (int) stylist_meta( $id, 'price', 0 );
	$compare = (int) stylist_meta( $id, 'compare_at', 0 );

	$departments = wp_get_post_terms( $id, 'department', array( 'fields' => 'slugs' ) );
	$types       = wp_get_post_terms( $id, 'product_type', array( 'fields' => 'slugs' ) );
	$collections = wp_get_post_terms( $id, 'collection', array( 'fields' => 'slugs' ) );

	$department_labels = stylist_departments();
	$type_labels       = stylist_product_types();

	$images = stylist_meta( $id, 'images', array() );
	$images = is_array( $images ) ? array_values( array_filter( $images ) ) : array();

	if ( ! $images && has_post_thumbnail( $id ) ) {
		$images = array( get_post_thumbnail_id( $id ) );
	}

	$colors = stylist_meta( $id, 'colors', array() );
	$colors = is_array( $colors ) ? $colors : array();

	$sizes = wp_get_post_terms( $id, 'size', array( 'fields' => 'names' ) );
	$sizes = is_wp_error( $sizes ) ? array() : $sizes;

	$details = stylist_meta( $id, 'details', array() );
	$details = is_array( $details ) ? $details : array();

	return array(
		'id'               => $id,
		'slug'             => $post->post_name,
		'name'             => get_the_title( $post ),
		'url'              => get_permalink( $post ),
		'department'       => $departments && ! is_wp_error( $departments ) ? $departments[0] : '',
		'department_label' => $departments && ! is_wp_error( $departments ) && isset( $department_labels[ $departments[0] ] ) ? $department_labels[ $departments[0] ] : '',
		'type'             => $types && ! is_wp_error( $types ) ? $types[0] : '',
		'type_label'       => $types && ! is_wp_error( $types ) && isset( $type_labels[ $types[0] ] ) ? $type_labels[ $types[0] ] : '',
		'price'            => $price,
		'compare_at'       => $compare,
		'discount'         => stylist_discount_percent( $price, $compare ),
		'images'           => $images,
		'colors'           => $colors,
		'sizes'            => $sizes,
		'description'      => apply_filters( 'the_content', $post->post_content ),
		'excerpt'          => get_the_excerpt( $post ),
		'details'          => $details,
		'is_new'           => (bool) stylist_meta( $id, 'is_new', false ),
		'bestseller'       => (bool) stylist_meta( $id, 'bestseller', false ),
		'in_stock'         => '0' !== (string) stylist_meta( $id, 'in_stock', '1' ),
		'popularity'       => (int) stylist_meta( $id, 'popularity', 0 ),
		'released_at'      => (string) stylist_meta( $id, 'released_at', '' ),
		'collections'      => $collections && ! is_wp_error( $collections ) ? $collections : array(),
	);
}

/**
 * Image URL for a product at a given index.
 *
 * @param array $product Product array.
 * @param int   $index   Image index.
 * @param string $size   Size for attachments.
 * @return string
 */
function stylist_product_image( $product, $index = 0, $size = 'large' ) {
	$images = isset( $product['images'] ) ? $product['images'] : array();

	if ( isset( $images[ $index ] ) ) {
		return stylist_image_url( $images[ $index ], $size );
	}

	if ( isset( $images[0] ) ) {
		return stylist_image_url( $images[0], $size );
	}

	return stylist_asset( 'images/hero.jpg' );
}

/**
 * Query products.
 *
 * @param array $args Extra WP_Query args.
 * @return WP_Query
 */
function stylist_query_products( array $args = array() ) {
	return new WP_Query(
		wp_parse_args(
			$args,
			array(
				'post_type'      => 'product',
				'posts_per_page' => 8,
				'post_status'    => 'publish',
				'no_found_rows'  => true,
			)
		)
	);
}

/**
 * Products related to a given product (same department or type first).
 *
 * @param array $product Product array.
 * @param int   $limit   How many.
 * @return array<int,array>
 */
function stylist_related_products( $product, $limit = 4 ) {
	$query = new WP_Query(
		array(
			'post_type'      => 'product',
			'posts_per_page' => $limit,
			'post__not_in'   => array( $product['id'] ),
			'post_status'    => 'publish',
			'no_found_rows'  => true,
			'tax_query'      => array(
				'relation' => 'OR',
				array(
					'taxonomy' => 'department',
					'field'    => 'slug',
					'terms'    => $product['department'] ? array( $product['department'] ) : array( 'none' ),
				),
				array(
					'taxonomy' => 'product_type',
					'field'    => 'slug',
					'terms'    => $product['type'] ? array( $product['type'] ) : array( 'none' ),
				),
			),
		)
	);

	$products = array();

	foreach ( $query->posts as $post ) {
		$item = stylist_product( $post );
		if ( $item ) {
			$products[] = $item;
		}
	}

	return $products;
}

/**
 * Products in a collection.
 *
 * @param string $slug  Collection slug.
 * @param int    $limit Limit.
 * @return array<int,array>
 */
function stylist_collection_products( $slug, $limit = 12 ) {
	$query = stylist_query_products(
		array(
			'posts_per_page' => $limit,
			'tax_query'      => array(
				array(
					'taxonomy' => 'collection',
					'field'    => 'slug',
					'terms'    => $slug,
				),
			),
		)
	);

	$products = array();

	foreach ( $query->posts as $post ) {
		$item = stylist_product( $post );
		if ( $item ) {
			$products[] = $item;
		}
	}

	return $products;
}

/**
 * Collections (taxonomy terms) in display order.
 *
 * @return array<int,WP_Term>
 */
function stylist_collections() {
	$terms = get_terms(
		array(
			'taxonomy'   => 'collection',
			'hide_empty' => false,
			'orderby'    => 'meta_value_num',
			'meta_key'   => '_stylist_order',
			'order'      => 'ASC',
		)
	);

	if ( is_wp_error( $terms ) ) {
		return array();
	}

	if ( ! $terms ) {
		$terms = get_terms(
			array(
				'taxonomy'   => 'collection',
				'hide_empty' => false,
				'orderby'    => 'name',
			)
		);
	}

	return is_wp_error( $terms ) ? array() : $terms;
}

/**
 * Normalised shop filters from the query string.
 *
 * @return array
 */
function stylist_shop_state() {
	$get = wp_unslash( $_GET ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- read-only filters.

	$sizes  = isset( $get['size'] ) ? (array) $get['size'] : array();
	$colors = isset( $get['color'] ) ? (array) $get['color'] : array();

	return array(
		'department' => isset( $get['department'] ) ? sanitize_title( $get['department'] ) : '',
		'sizes'      => array_map( 'sanitize_title', array_filter( $sizes ) ),
		'colors'     => array_map( 'sanitize_title', array_filter( $colors ) ),
		'min'        => isset( $get['min'] ) ? max( 0, (int) $get['min'] ) : 0,
		'max'        => isset( $get['max'] ) ? max( 0, (int) $get['max'] ) : 0,
		'sale'       => ! empty( $get['sale'] ),
		'sort'       => isset( $get['sort'] ) ? sanitize_text_field( $get['sort'] ) : 'featured',
		'search'     => isset( $get['s'] ) ? sanitize_text_field( $get['s'] ) : '',
		'paged'      => isset( $get['paged'] ) ? max( 1, (int) $get['paged'] ) : 1,
	);
}

/**
 * Build the shop WP_Query from the current filters.
 *
 * @param array $state Shop state.
 * @return WP_Query
 */
function stylist_shop_query( array $state ) {
	$args = array(
		'post_type'      => 'product',
		'post_status'    => 'publish',
		'posts_per_page' => 12,
		'paged'          => $state['paged'],
		'tax_query'      => array( 'relation' => 'AND' ),
		'meta_query'     => array( 'relation' => 'AND' ),
	);

	if ( $state['department'] ) {
		$args['tax_query'][] = array(
			'taxonomy' => 'department',
			'field'    => 'slug',
			'terms'    => $state['department'],
		);
	}

	if ( $state['sizes'] ) {
		$args['tax_query'][] = array(
			'taxonomy' => 'size',
			'field'    => 'slug',
			'terms'    => $state['sizes'],
		);
	}

	if ( $state['colors'] ) {
		$args['tax_query'][] = array(
			'taxonomy' => 'color',
			'field'    => 'slug',
			'terms'    => $state['colors'],
		);
	}

	if ( $state['sale'] ) {
		$args['meta_query'][] = array(
			'key'     => '_stylist_compare_at',
			'value'   => 0,
			'compare' => '>',
			'type'    => 'NUMERIC',
		);
	}

	if ( $state['min'] || $state['max'] ) {
		$range = array(
			'key'  => '_stylist_price',
			'type' => 'NUMERIC',
		);

		if ( $state['min'] && $state['max'] ) {
			$range['value']   = array( $state['min'], $state['max'] );
			$range['compare'] = 'BETWEEN';
		} elseif ( $state['min'] ) {
			$range['value']   = $state['min'];
			$range['compare'] = '>=';
		} else {
			$range['value']   = $state['max'];
			$range['compare'] = '<=';
		}

		$args['meta_query'][] = $range;
	}

	if ( $state['search'] ) {
		$args['s'] = $state['search'];
	}

	switch ( $state['sort'] ) {
		case 'newest':
			$args['orderby'] = 'date';
			$args['order']   = 'DESC';
			break;
		case 'price-asc':
			$args['meta_key'] = '_stylist_price'; // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key
			$args['orderby']  = 'meta_value_num';
			$args['order']    = 'ASC';
			break;
		case 'price-desc':
			$args['meta_key'] = '_stylist_price'; // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key
			$args['orderby']  = 'meta_value_num';
			$args['order']    = 'DESC';
			break;
		case 'popular':
			$args['meta_key'] = '_stylist_popularity'; // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key
			$args['orderby']  = 'meta_value_num';
			$args['order']    = 'DESC';
			break;
		default:
			$args['orderby'] = array(
				'menu_order' => 'ASC',
				'date'       => 'DESC',
			);
			break;
	}

	return new WP_Query( $args );
}

/**
 * Lowest and highest product price.
 *
 * @return array{min:int,max:int}
 */
function stylist_price_bounds() {
	global $wpdb;

	$row = $wpdb->get_row(
		"SELECT MIN(CAST(pm.meta_value AS UNSIGNED)) AS min_price, MAX(CAST(pm.meta_value AS UNSIGNED)) AS max_price
		 FROM {$wpdb->postmeta} pm
		 INNER JOIN {$wpdb->posts} p ON p.ID = pm.post_id
		 WHERE pm.meta_key = '_stylist_price' AND p.post_type = 'product' AND p.post_status = 'publish'"
	);

	$min = $row && $row->min_price ? (int) $row->min_price : 0;
	$max = $row && $row->max_price ? (int) $row->max_price : 10000000;

	return array(
		'min' => $min,
		'max' => $max,
	);
}

/**
 * Size terms available for filtering.
 *
 * @return array<int,WP_Term>
 */
function stylist_size_terms() {
	$terms = get_terms(
		array(
			'taxonomy'   => 'size',
			'hide_empty' => true,
			'orderby'    => 'meta_value_num',
			'meta_key'   => '_stylist_order',
			'order'      => 'ASC',
		)
	);

	return is_wp_error( $terms ) ? array() : $terms;
}

/**
 * Colour terms available for filtering, with their hex value.
 *
 * @return array<int,array{slug:string,name:string,hex:string}>
 */
function stylist_color_terms() {
	$terms = get_terms(
		array(
			'taxonomy'   => 'color',
			'hide_empty' => true,
			'orderby'    => 'name',
		)
	);

	if ( is_wp_error( $terms ) ) {
		return array();
	}

	$colors = array();

	foreach ( $terms as $term ) {
		$colors[] = array(
			'slug' => $term->slug,
			'name' => $term->name,
			'hex'  => (string) get_term_meta( $term->term_id, '_stylist_hex', true ),
		);
	}

	return $colors;
}

/**
 * Is the given URL the current one (for nav highlighting)?
 *
 * @param string $url URL.
 * @return bool
 */
function stylist_is_current_url( $url ) {
	$current = home_url( add_query_arg( array() ) );
	$path    = wp_parse_url( $url, PHP_URL_PATH );
	$current_path = wp_parse_url( $current, PHP_URL_PATH );

	return $path && $current_path && untrailingslashit( $path ) === untrailingslashit( $current_path );
}
