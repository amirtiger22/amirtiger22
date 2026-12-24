<?php
/**
 * Orders: storage, lookup and admin-facing data.
 *
 * @package Stylist
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Order statuses.
 *
 * @return array<string,string>
 */
function stylist_order_statuses() {
	return array(
		'pending'   => 'در انتظار پرداخت',
		'paid'      => 'پرداخت‌شده',
		'shipped'   => 'ارسال‌شده',
		'delivered' => 'تحویل‌شده',
		'cancelled' => 'لغوشده',
	);
}

/**
 * Create an order from the cart.
 *
 * @param array $customer Customer details.
 * @param array $totals   Cart totals.
 * @return int Order ID.
 */
function stylist_create_order( array $customer, array $totals ) {
	$order_id = wp_insert_post(
		array(
			'post_type'   => 'stylist_order',
			'post_status' => 'publish',
			'post_title'  => 'در حال ثبت',
		),
		true
	);

	if ( is_wp_error( $order_id ) ) {
		return 0;
	}

	$number = 'STY-' . str_pad( (string) $order_id, 6, '0', STR_PAD_LEFT );

	wp_update_post(
		array(
			'ID'         => $order_id,
			'post_title' => $number,
		)
	);

	$items = array();

	foreach ( $totals['items'] as $item ) {
		$items[] = array(
			'product_id' => $item['product']['id'],
			'name'       => $item['product']['name'],
			'size'       => $item['size'],
			'color'      => $item['color'],
			'qty'        => $item['qty'],
			'price'      => $item['product']['price'],
			'line_total' => $item['line_total'],
		);
	}

	$meta = array(
		'number'      => $number,
		'customer'    => $customer,
		'items'       => $items,
		'subtotal'    => $totals['subtotal'],
		'discount'    => $totals['discount'],
		'shipping'    => $totals['shipping'],
		'total'       => $totals['total'],
		'coupon'      => $totals['coupon'],
		'status'      => 'pending',
		'created_at'  => current_time( 'mysql' ),
		'email'       => isset( $customer['email'] ) ? $customer['email'] : '',
	);

	foreach ( $meta as $key => $value ) {
		update_post_meta( $order_id, '_stylist_order_' . $key, $value );
	}

	return $order_id;
}

/**
 * Read an order.
 *
 * @param int $order_id Order ID.
 * @return array|null
 */
function stylist_order_data( $order_id ) {
	$post = get_post( $order_id );

	if ( ! $post || 'stylist_order' !== $post->post_type ) {
		return null;
	}

	$customer = get_post_meta( $order_id, '_stylist_order_customer', true );
	$items    = get_post_meta( $order_id, '_stylist_order_items', true );

	return array(
		'id'         => $order_id,
		'number'     => get_post_meta( $order_id, '_stylist_order_number', true ),
		'customer'   => is_array( $customer ) ? $customer : array(),
		'items'      => is_array( $items ) ? $items : array(),
		'subtotal'   => (int) get_post_meta( $order_id, '_stylist_order_subtotal', true ),
		'discount'   => (int) get_post_meta( $order_id, '_stylist_order_discount', true ),
		'shipping'   => (int) get_post_meta( $order_id, '_stylist_order_shipping', true ),
		'total'      => (int) get_post_meta( $order_id, '_stylist_order_total', true ),
		'coupon'     => (string) get_post_meta( $order_id, '_stylist_order_coupon', true ),
		'status'     => (string) get_post_meta( $order_id, '_stylist_order_status', true ),
		'created_at' => (string) get_post_meta( $order_id, '_stylist_order_created_at', true ),
		'email'      => (string) get_post_meta( $order_id, '_stylist_order_email', true ),
	);
}

/**
 * Orders belonging to an email address.
 *
 * @param string $email Email.
 * @param int    $limit Max rows.
 * @return array<int,array>
 */
function stylist_orders_for_email( $email, $limit = 20 ) {
	$email = sanitize_email( $email );

	if ( ! $email ) {
		return array();
	}

	$query = new WP_Query(
		array(
			'post_type'      => 'stylist_order',
			'posts_per_page' => $limit,
			'post_status'    => 'publish',
			'no_found_rows'  => true,
			'orderby'        => 'date',
			'order'          => 'DESC',
			'meta_query'     => array(
				array(
					'key'   => '_stylist_order_email',
					'value' => $email,
				),
			),
		)
	);

	$orders = array();

	foreach ( $query->posts as $post ) {
		$order = stylist_order_data( $post->ID );

		if ( $order ) {
			$orders[] = $order;
		}
	}

	return $orders;
}

/**
 * Remember the customer so the account page can list their orders.
 *
 * @param array $customer Customer details.
 */
function stylist_remember_customer( array $customer ) {
	$value = wp_json_encode(
		array(
			'email' => isset( $customer['email'] ) ? $customer['email'] : '',
			'name'  => trim( ( isset( $customer['first_name'] ) ? $customer['first_name'] : '' ) . ' ' . ( isset( $customer['last_name'] ) ? $customer['last_name'] : '' ) ),
		)
	);

	$_COOKIE[ STYLIST_CUSTOMER_COOKIE ] = $value;

	if ( ! headers_sent() ) {
		setcookie( STYLIST_CUSTOMER_COOKIE, $value, time() + 180 * DAY_IN_SECONDS, '/', COOKIE_DOMAIN, is_ssl(), false );
	}
}

/**
 * Currently remembered customer.
 *
 * @return array{email:string,name:string}
 */
function stylist_current_customer() {
	$empty = array(
		'email' => '',
		'name'  => '',
	);

	if ( empty( $_COOKIE[ STYLIST_CUSTOMER_COOKIE ] ) ) {
		return $empty;
	}

	$value = json_decode( wp_unslash( $_COOKIE[ STYLIST_CUSTOMER_COOKIE ] ), true );

	if ( ! is_array( $value ) ) {
		return $empty;
	}

	return array(
		'email' => isset( $value['email'] ) ? sanitize_email( $value['email'] ) : '',
		'name'  => isset( $value['name'] ) ? sanitize_text_field( $value['name'] ) : '',
	);
}
