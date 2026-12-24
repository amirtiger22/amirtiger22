<?php
/**
 * Checkout: validation, order placement and confirmation lookup.
 *
 * @package Stylist
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Checkout state shared with the template.
 *
 * @return array
 */
function &stylist_checkout_state() {
	if ( ! isset( $GLOBALS['stylist_checkout'] ) ) {
		$GLOBALS['stylist_checkout'] = array(
			'errors' => array(),
			'values' => array(),
			'order'  => null,
		);
	}

	return $GLOBALS['stylist_checkout'];
}

/**
 * Field definitions used by the checkout form.
 *
 * @return array<string,array{label:string,required:bool}>
 */
function stylist_checkout_fields() {
	return array(
		'first_name' => array(
			'label'    => 'نام',
			'required' => true,
		),
		'last_name'  => array(
			'label'    => 'نام خانوادگی',
			'required' => true,
		),
		'phone'      => array(
			'label'    => 'شمارهٔ موبایل',
			'required' => true,
		),
		'email'      => array(
			'label'    => 'ایمیل',
			'required' => false,
		),
		'province'   => array(
			'label'    => 'استان',
			'required' => true,
		),
		'city'       => array(
			'label'    => 'شهر',
			'required' => true,
		),
		'address'    => array(
			'label'    => 'نشانی',
			'required' => true,
		),
		'postal'     => array(
			'label'    => 'کد پستی',
			'required' => true,
		),
		'note'       => array(
			'label'    => 'یادداشت',
			'required' => false,
		),
	);
}

/**
 * Sanitise the submitted checkout values.
 *
 * @return array
 */
function stylist_checkout_values() {
	$values = array();

	foreach ( array_keys( stylist_checkout_fields() ) as $key ) {
		$raw = isset( $_POST[ $key ] ) ? wp_unslash( $_POST[ $key ] ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Missing

		if ( 'email' === $key ) {
			$values[ $key ] = sanitize_email( $raw );
		} elseif ( 'note' === $key || 'address' === $key ) {
			$values[ $key ] = sanitize_textarea_field( $raw );
		} else {
			$values[ $key ] = sanitize_text_field( $raw );
		}
	}

	return $values;
}

/**
 * Validate the submitted values.
 *
 * @param array $values Values.
 * @return array<string,string> Field => message.
 */
function stylist_checkout_validate( array $values ) {
	$errors = array();

	foreach ( stylist_checkout_fields() as $key => $field ) {
		if ( $field['required'] && '' === trim( (string) $values[ $key ] ) ) {
			$errors[ $key ] = sprintf( 'لطفاً %s را وارد کنید.', $field['label'] );
		}
	}

	if ( empty( $errors['phone'] ) && ! preg_match( '/^0?9\d{9}$/', preg_replace( '/\D/', '', $values['phone'] ) ) ) {
		$errors['phone'] = 'شمارهٔ موبایل معتبر نیست.';
	}

	if ( empty( $errors['postal'] ) && ! preg_match( '/^\d{10}$/', preg_replace( '/\D/', '', $values['postal'] ) ) ) {
		$errors['postal'] = 'کد پستی باید ۱۰ رقم باشد.';
	}

	if ( ! empty( $values['email'] ) && ! is_email( $values['email'] ) ) {
		$errors['email'] = 'ایمیل معتبر نیست.';
	}

	return $errors;
}

/**
 * Handle the checkout POST before the template renders.
 */
function stylist_handle_checkout() {
	if ( empty( $_POST['stylist_place_order'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Missing
		return;
	}

	$state = &stylist_checkout_state();

	if ( ! isset( $_POST['stylist_checkout_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['stylist_checkout_nonce'] ) ), 'stylist_checkout' ) ) {
		$state['errors']['nonce'] = 'نشست شما منقضی شده است. صفحه را تازه کنید و دوباره تلاش کنید.';
		return;
	}

	$values = stylist_checkout_values();
	$errors = stylist_checkout_validate( $values );
	$totals = stylist_cart_totals();

	$state['values'] = $values;

	if ( empty( $totals['items'] ) ) {
		$state['errors']['cart'] = 'سبد خرید خالی است.';
		return;
	}

	if ( $errors ) {
		$state['errors'] = $errors;
		return;
	}

	$order_id = stylist_create_order( $values, $totals );

	if ( ! $order_id ) {
		$state['errors']['order'] = 'ثبت سفارش انجام نشد. لطفاً دوباره تلاش کنید.';
		return;
	}

	stylist_remember_customer( $values );
	stylist_cart_clear();

	$redirect = add_query_arg(
		array(
			'order' => $order_id,
			'key'   => wp_hash( 'stylist_order_' . $order_id ),
		),
		stylist_page_url( 'checkout' )
	);

	wp_safe_redirect( $redirect );
	exit;
}
add_action( 'template_redirect', 'stylist_handle_checkout', 5 );

/**
 * Confirmed order for the current request, if the key matches.
 *
 * @return array|null
 */
function stylist_checkout_confirmation() {
	if ( empty( $_GET['order'] ) || empty( $_GET['key'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		return null;
	}

	$order_id = (int) $_GET['order']; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
	$key      = sanitize_text_field( wp_unslash( $_GET['key'] ) ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended

	if ( ! hash_equals( wp_hash( 'stylist_order_' . $order_id ), $key ) ) {
		return null;
	}

	return stylist_order_data( $order_id );
}
