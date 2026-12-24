<?php
/**
 * Cookie-based cart (no login required).
 *
 * @package Stylist
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'STYLIST_CART_COOKIE', 'stylist_cart' );
define( 'STYLIST_COUPON_COOKIE', 'stylist_coupon' );
define( 'STYLIST_CUSTOMER_COOKIE', 'stylist_customer' );
define( 'STYLIST_FREE_SHIPPING', 2000000 );
define( 'STYLIST_SHIPPING_COST', 80000 );

/**
 * Available promo codes.
 *
 * @return array<string,int>
 */
function stylist_coupons() {
	return array(
		'STYLIST10' => 10,
		'WELCOME15' => 15,
	);
}

/**
 * Stable key for a cart row.
 *
 * @param array $row Cart row.
 * @return string
 */
function stylist_cart_key( array $row ) {
	return $row['id'] . '|' . $row['size'] . '|' . $row['color'];
}

/**
 * Read cart rows from the cookie.
 *
 * @return array<int,array{id:int,size:string,color:string,qty:int}>
 */
function stylist_cart_read() {
	if ( empty( $_COOKIE[ STYLIST_CART_COOKIE ] ) ) {
		return array();
	}

	$raw = json_decode( wp_unslash( $_COOKIE[ STYLIST_CART_COOKIE ] ), true );

	if ( ! is_array( $raw ) ) {
		return array();
	}

	$items = array();

	foreach ( $raw as $row ) {
		if ( ! isset( $row['id'] ) ) {
			continue;
		}

		$items[] = array(
			'id'    => (int) $row['id'],
			'size'  => isset( $row['size'] ) ? sanitize_text_field( $row['size'] ) : '',
			'color' => isset( $row['color'] ) ? sanitize_text_field( $row['color'] ) : '',
			'qty'   => isset( $row['qty'] ) ? max( 1, (int) $row['qty'] ) : 1,
		);
	}

	return $items;
}

/**
 * Persist cart rows to the cookie.
 *
 * @param array $items Cart rows.
 */
function stylist_cart_write( array $items ) {
	$value = wp_json_encode( array_values( $items ) );

	$_COOKIE[ STYLIST_CART_COOKIE ] = $value;

	if ( ! headers_sent() ) {
		setcookie(
			STYLIST_CART_COOKIE,
			$value,
			time() + 30 * DAY_IN_SECONDS,
			'/',
			COOKIE_DOMAIN,
			is_ssl(),
			false
		);
	}
}

/**
 * Cart rows resolved with product data.
 *
 * @return array<string,array>
 */
function stylist_cart_items() {
	$items = array();

	foreach ( stylist_cart_read() as $row ) {
		$product = stylist_product( $row['id'] );

		if ( ! $product ) {
			continue;
		}

		$key = stylist_cart_key( $row );

		$items[ $key ] = array(
			'key'        => $key,
			'product'    => $product,
			'size'       => $row['size'],
			'color'      => $row['color'],
			'qty'        => $row['qty'],
			'line_total' => $product['price'] * $row['qty'],
		);
	}

	return $items;
}

/**
 * Total number of pieces in the cart.
 *
 * @return int
 */
function stylist_cart_count() {
	$count = 0;

	foreach ( stylist_cart_read() as $row ) {
		$count += $row['qty'];
	}

	return $count;
}

/**
 * Current promo code.
 *
 * @return string
 */
function stylist_coupon_read() {
	return isset( $_COOKIE[ STYLIST_COUPON_COOKIE ] ) ? sanitize_text_field( wp_unslash( $_COOKIE[ STYLIST_COUPON_COOKIE ] ) ) : '';
}

/**
 * Cart totals, discounts and shipping.
 *
 * @return array
 */
function stylist_cart_totals() {
	$items    = stylist_cart_items();
	$subtotal = 0;
	$count    = 0;

	foreach ( $items as $item ) {
		$subtotal += $item['line_total'];
		$count    += $item['qty'];
	}

	$coupons  = stylist_coupons();
	$coupon   = stylist_coupon_read();
	$percent  = ( $coupon && isset( $coupons[ $coupon ] ) ) ? (int) $coupons[ $coupon ] : 0;
	$discount = (int) round( $subtotal * $percent / 100 );
	$shipping = ( 0 === $subtotal || $subtotal >= STYLIST_FREE_SHIPPING ) ? 0 : STYLIST_SHIPPING_COST;

	return array(
		'items'              => $items,
		'count'              => $count,
		'subtotal'           => $subtotal,
		'coupon'             => $percent ? $coupon : '',
		'coupon_percent'     => $percent,
		'discount'           => $discount,
		'shipping'           => $shipping,
		'total'              => max( 0, $subtotal - $discount ) + $shipping,
		'remaining_for_free' => max( 0, STYLIST_FREE_SHIPPING - $subtotal ),
		'progress'           => $subtotal ? min( 100, (int) round( $subtotal / STYLIST_FREE_SHIPPING * 100 ) ) : 0,
		'free_shipping_at'   => STYLIST_FREE_SHIPPING,
	);
}

/**
 * Add a product to the cart (merges identical variants).
 *
 * @param int    $product_id Product ID.
 * @param string $size       Size label.
 * @param string $color      Colour name.
 * @param int    $qty        Quantity.
 */
function stylist_cart_add( $product_id, $size, $color, $qty = 1 ) {
	$rows = stylist_cart_read();
	$key  = (int) $product_id . '|' . $size . '|' . $color;

	foreach ( $rows as $index => $row ) {
		if ( stylist_cart_key( $row ) === $key ) {
			$rows[ $index ]['qty'] = min( 20, $row['qty'] + max( 1, (int) $qty ) );
			stylist_cart_write( $rows );
			return;
		}
	}

	$rows[] = array(
		'id'    => (int) $product_id,
		'size'  => $size,
		'color' => $color,
		'qty'   => max( 1, (int) $qty ),
	);

	stylist_cart_write( $rows );
}

/**
 * Update a row's quantity (0 removes it).
 *
 * @param string $key Cart row key.
 * @param int    $qty New quantity.
 */
function stylist_cart_update( $key, $qty ) {
	$rows = stylist_cart_read();

	foreach ( $rows as $index => $row ) {
		if ( stylist_cart_key( $row ) !== $key ) {
			continue;
		}

		$qty = (int) $qty;

		if ( $qty < 1 ) {
			unset( $rows[ $index ] );
		} else {
			$rows[ $index ]['qty'] = min( 20, $qty );
		}
	}

	stylist_cart_write( array_values( $rows ) );
}

/**
 * Remove a row.
 *
 * @param string $key Cart row key.
 */
function stylist_cart_remove( $key ) {
	stylist_cart_update( $key, 0 );
}

/**
 * Empty the cart and any promo code.
 */
function stylist_cart_clear() {
	stylist_cart_write( array() );

	if ( ! headers_sent() ) {
		setcookie( STYLIST_COUPON_COOKIE, '', time() - HOUR_IN_SECONDS, '/', COOKIE_DOMAIN, is_ssl(), false );
	}

	unset( $_COOKIE[ STYLIST_COUPON_COOKIE ] );
}

/**
 * Apply a promo code.
 *
 * @param string $code Code.
 * @return bool Whether the code exists.
 */
function stylist_coupon_apply( $code ) {
	$code = strtoupper( trim( (string) $code ) );

	if ( ! isset( stylist_coupons()[ $code ] ) ) {
		return false;
	}

	if ( ! headers_sent() ) {
		setcookie( STYLIST_COUPON_COOKIE, $code, time() + 7 * DAY_IN_SECONDS, '/', COOKIE_DOMAIN, is_ssl(), false );
	}

	$_COOKIE[ STYLIST_COUPON_COOKIE ] = $code;

	return true;
}

/**
 * Remove the promo code.
 */
function stylist_coupon_remove() {
	if ( ! headers_sent() ) {
		setcookie( STYLIST_COUPON_COOKIE, '', time() - HOUR_IN_SECONDS, '/', COOKIE_DOMAIN, is_ssl(), false );
	}

	unset( $_COOKIE[ STYLIST_COUPON_COOKIE ] );
}

/**
 * Handle cart mutations before any output (post/redirect/get).
 */
function stylist_handle_cart_actions() {
	if ( empty( $_REQUEST['stylist_action'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		return;
	}

	$action = sanitize_key( wp_unslash( $_REQUEST['stylist_action'] ) ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended
	$nonce  = isset( $_REQUEST['stylist_nonce'] ) ? sanitize_text_field( wp_unslash( $_REQUEST['stylist_nonce'] ) ) : '';

	if ( ! wp_verify_nonce( $nonce, 'stylist_cart' ) ) {
		wp_safe_redirect( home_url( '/' ) );
		exit;
	}

	$redirect = isset( $_REQUEST['redirect'] ) ? wp_validate_redirect( wp_unslash( $_REQUEST['redirect'] ), '' ) : '';
	$redirect = $redirect ? $redirect : ( wp_get_referer() ? wp_get_referer() : home_url( '/' ) );

	switch ( $action ) {
		case 'add':
			$product_id = isset( $_REQUEST['product'] ) ? (int) $_REQUEST['product'] : 0;
			$size       = isset( $_REQUEST['size'] ) ? sanitize_text_field( wp_unslash( $_REQUEST['size'] ) ) : '';
			$color      = isset( $_REQUEST['color'] ) ? sanitize_text_field( wp_unslash( $_REQUEST['color'] ) ) : '';
			$qty        = isset( $_REQUEST['qty'] ) ? (int) $_REQUEST['qty'] : 1;

			$product = $product_id ? stylist_product( $product_id ) : null;

			if ( $product && $product['sizes'] && '' === $size ) {
				// The design blocks adding a sized product without choosing a size.
				$redirect = add_query_arg( 'size_error', $product_id, $redirect );
			} elseif ( $product ) {
				$color = '' !== $color ? $color : ( ! empty( $product['colors'][0]['name'] ) ? $product['colors'][0]['name'] : '' );
				stylist_cart_add( $product_id, $size, $color, $qty );
				$redirect = add_query_arg( 'added', $product_id, $redirect );
			}
			break;

		case 'update':
			$key = isset( $_REQUEST['key'] ) ? sanitize_text_field( wp_unslash( $_REQUEST['key'] ) ) : '';
			$qty = isset( $_REQUEST['qty'] ) ? (int) $_REQUEST['qty'] : 1;

			if ( $key ) {
				stylist_cart_update( $key, $qty );
			}
			break;

		case 'remove':
			$key = isset( $_REQUEST['key'] ) ? sanitize_text_field( wp_unslash( $_REQUEST['key'] ) ) : '';

			if ( $key ) {
				stylist_cart_remove( $key );
			}
			break;

		case 'coupon':
			$code = isset( $_REQUEST['code'] ) ? sanitize_text_field( wp_unslash( $_REQUEST['code'] ) ) : '';

			if ( ! stylist_coupon_apply( $code ) ) {
				$redirect = add_query_arg( 'coupon_error', '1', $redirect );
			}
			break;

		case 'coupon-remove':
			stylist_coupon_remove();
			break;
	}

	wp_safe_redirect( $redirect );
	exit;
}
add_action( 'init', 'stylist_handle_cart_actions', 20 );

/**
 * Nonce field for cart forms.
 */
function stylist_cart_nonce_field() {
	printf(
		'<input type="hidden" name="stylist_nonce" value="%s" />',
		esc_attr( wp_create_nonce( 'stylist_cart' ) )
	);
}
