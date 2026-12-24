<?php
/**
 * Admin: product fields, order screens.
 *
 * @package Stylist
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register the product details meta box.
 */
function stylist_add_product_metabox() {
	add_meta_box(
		'stylist-product-details',
		'جزئیات محصول (استایلیست)',
		'stylist_render_product_metabox',
		'product',
		'normal',
		'high'
	);
}
add_action( 'add_meta_boxes', 'stylist_add_product_metabox' );

/**
 * Render the product details meta box.
 *
 * @param WP_Post $post Product.
 */
function stylist_render_product_metabox( $post ) {
	wp_nonce_field( 'stylist_save_product', 'stylist_product_nonce' );

	$price      = stylist_meta( $post->ID, 'price', '' );
	$compare    = stylist_meta( $post->ID, 'compare_at', '' );
	$popularity = stylist_meta( $post->ID, 'popularity', '' );
	$released   = stylist_meta( $post->ID, 'released_at', '' );
	$in_stock   = '0' !== (string) stylist_meta( $post->ID, 'in_stock', '1' );
	$is_new     = (bool) stylist_meta( $post->ID, 'is_new', false );
	$bestseller = (bool) stylist_meta( $post->ID, 'bestseller', false );

	$images = stylist_meta( $post->ID, 'images', array() );
	$images = is_array( $images ) ? implode( "\n", $images ) : '';

	$colors = stylist_meta( $post->ID, 'colors', array() );
	$colors = is_array( $colors ) ? implode( "\n", array_map( 'stylist_color_to_line', $colors ) ) : '';

	$details = stylist_meta( $post->ID, 'details', array() );
	$details = is_array( $details ) ? implode( "\n", $details ) : '';
	?>
	<div class="stylist-metabox">
		<style>
			.stylist-metabox .grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(180px,1fr));gap:16px;margin-bottom:16px}
			.stylist-metabox label{display:block;font-weight:600;margin-bottom:4px}
			.stylist-metabox input[type=text],.stylist-metabox input[type=number],.stylist-metabox input[type=date],.stylist-metabox textarea{width:100%}
			.stylist-metabox .hint{color:#646970;font-size:12px;margin-top:4px}
			.stylist-metabox fieldset{margin-bottom:16px}
		</style>

		<div class="grid">
			<p>
				<label for="stylist-price">قیمت (تومان)</label>
				<input type="number" min="0" step="1000" id="stylist-price" name="stylist_price" value="<?php echo esc_attr( $price ); ?>" />
			</p>
			<p>
				<label for="stylist-compare">قیمت پیش از تخفیف (تومان)</label>
				<input type="number" min="0" step="1000" id="stylist-compare" name="stylist_compare_at" value="<?php echo esc_attr( $compare ); ?>" />
				<span class="hint">خالی یا صفر یعنی بدون تخفیف.</span>
			</p>
			<p>
				<label for="stylist-popularity">امتیاز محبوبیت</label>
				<input type="number" min="0" max="100" id="stylist-popularity" name="stylist_popularity" value="<?php echo esc_attr( $popularity ); ?>" />
			</p>
			<p>
				<label for="stylist-released">تاریخ انتشار</label>
				<input type="date" id="stylist-released" name="stylist_released_at" value="<?php echo esc_attr( $released ); ?>" />
			</p>
		</div>

		<fieldset>
			<label><input type="checkbox" name="stylist_in_stock" value="1" <?php checked( $in_stock ); ?> /> موجود در انبار</label>
			<label><input type="checkbox" name="stylist_is_new" value="1" <?php checked( $is_new ); ?> /> نمایش برچسب «جدید»</label>
			<label><input type="checkbox" name="stylist_bestseller" value="1" <?php checked( $bestseller ); ?> /> نمایش برچسب «پرفروش»</label>
		</fieldset>

		<p>
			<label for="stylist-images">تصاویر گالری</label>
			<textarea id="stylist-images" name="stylist_images" rows="3" placeholder="prod-01.jpg"><?php echo esc_textarea( $images ); ?></textarea>
			<span class="hint">هر خط یک تصویر: شناسهٔ فایل در کتابخانهٔ رسانه، یا نام فایل داخل assets/images قالب. تصویر شاخص هم اگر خالی باشد استفاده می‌شود.</span>
		</p>

		<p>
			<label for="stylist-colors">رنگ‌ها</label>
			<textarea id="stylist-colors" name="stylist_colors" rows="3" placeholder="شتری|#a97c50"><?php echo esc_textarea( $colors ); ?></textarea>
			<span class="hint">هر خط: نام رنگ | کد رنگ. برای فیلتر رنگ‌ها، همان رنگ را در ستون «رنگ‌ها» هم انتخاب کنید.</span>
		</p>

		<p>
			<label for="stylist-details">جزئیات و ویژگی‌ها</label>
			<textarea id="stylist-details" name="stylist_details" rows="4" placeholder="۱۰۰٪ پشم مرینوس"><?php echo esc_textarea( $details ); ?></textarea>
			<span class="hint">هر خط یک ویژگی.</span>
		</p>
	</div>
	<?php
}

/**
 * Serialise a colour array to the admin textarea format.
 *
 * @param array $color Colour array.
 * @return string
 */
function stylist_color_to_line( $color ) {
	$name = is_array( $color ) && isset( $color['name'] ) ? $color['name'] : '';
	$hex  = is_array( $color ) && isset( $color['hex'] ) ? $color['hex'] : '';

	return $name . '|' . $hex;
}

/**
 * Save product fields.
 *
 * @param int $post_id Product ID.
 */
function stylist_save_product_meta( $post_id ) {
	if ( ! isset( $_POST['stylist_product_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['stylist_product_nonce'] ) ), 'stylist_save_product' ) ) {
		return;
	}

	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}

	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}

	$numbers = array(
		'price'      => 'stylist_price',
		'compare_at' => 'stylist_compare_at',
		'popularity' => 'stylist_popularity',
	);

	foreach ( $numbers as $key => $field ) {
		$value = isset( $_POST[ $field ] ) ? (int) $_POST[ $field ] : 0;
		update_post_meta( $post_id, '_stylist_' . $key, max( 0, $value ) );
	}

	$released = isset( $_POST['stylist_released_at'] ) ? sanitize_text_field( wp_unslash( $_POST['stylist_released_at'] ) ) : '';
	update_post_meta( $post_id, '_stylist_released_at', $released );

	foreach ( array(
		'in_stock'   => 'stylist_in_stock',
		'is_new'     => 'stylist_is_new',
		'bestseller' => 'stylist_bestseller',
	) as $key => $field ) {
		update_post_meta( $post_id, '_stylist_' . $key, empty( $_POST[ $field ] ) ? false : true );
	}

	$images = isset( $_POST['stylist_images'] ) ? wp_unslash( $_POST['stylist_images'] ) : '';
	$images = array_values( array_filter( array_map( 'trim', explode( "\n", $images ) ) ) );
	update_post_meta( $post_id, '_stylist_images', $images );

	$colors_raw = isset( $_POST['stylist_colors'] ) ? wp_unslash( $_POST['stylist_colors'] ) : '';
	$colors     = array();

	foreach ( explode( "\n", $colors_raw ) as $line ) {
		$line = trim( $line );

		if ( '' === $line ) {
			continue;
		}

		$parts  = array_map( 'trim', explode( '|', $line ) );
		$colors[] = array(
			'name' => sanitize_text_field( $parts[0] ),
			'hex'  => isset( $parts[1] ) ? sanitize_hex_color( $parts[1] ) : '',
		);
	}

	update_post_meta( $post_id, '_stylist_colors', $colors );

	$details_raw = isset( $_POST['stylist_details'] ) ? wp_unslash( $_POST['stylist_details'] ) : '';
	$details     = array_values( array_filter( array_map( 'sanitize_text_field', array_map( 'trim', explode( "\n", $details_raw ) ) ) ) );
	update_post_meta( $post_id, '_stylist_details', $details );
}
add_action( 'save_post_product', 'stylist_save_product_meta' );

/**
 * Order list columns.
 *
 * @param array $columns Existing columns.
 * @return array
 */
function stylist_order_columns( $columns ) {
	return array(
		'cb'              => isset( $columns['cb'] ) ? $columns['cb'] : '',
		'title'           => 'شمارهٔ سفارش',
		'stylist_customer' => 'مشتری',
		'stylist_total'   => 'مبلغ',
		'stylist_status'  => 'وضعیت',
		'date'            => 'تاریخ',
	);
}
add_filter( 'manage_stylist_order_posts_columns', 'stylist_order_columns' );

/**
 * Render order list column values.
 *
 * @param string $column  Column key.
 * @param int    $post_id Order ID.
 */
function stylist_order_column_content( $column, $post_id ) {
	$order = stylist_order_data( $post_id );

	if ( ! $order ) {
		return;
	}

	if ( 'stylist_customer' === $column ) {
		$name = trim( ( isset( $order['customer']['first_name'] ) ? $order['customer']['first_name'] : '' ) . ' ' . ( isset( $order['customer']['last_name'] ) ? $order['customer']['last_name'] : '' ) );
		echo esc_html( $name );
		echo '<br /><span style="color:#646970">' . esc_html( isset( $order['customer']['phone'] ) ? $order['customer']['phone'] : '' ) . '</span>';
	}

	if ( 'stylist_total' === $column ) {
		echo esc_html( stylist_money( $order['total'] ) );
	}

	if ( 'stylist_status' === $column ) {
		$statuses = stylist_order_statuses();
		echo esc_html( isset( $statuses[ $order['status'] ] ) ? $statuses[ $order['status'] ] : $order['status'] );
	}
}
add_action( 'manage_stylist_order_posts_custom_column', 'stylist_order_column_content', 10, 2 );

/**
 * Order detail meta box.
 */
function stylist_add_order_metabox() {
	add_meta_box(
		'stylist-order-detail',
		'جزئیات سفارش',
		'stylist_render_order_metabox',
		'stylist_order',
		'normal',
		'high'
	);
}
add_action( 'add_meta_boxes', 'stylist_add_order_metabox' );

/**
 * Render the order meta box.
 *
 * @param WP_Post $post Order.
 */
function stylist_render_order_metabox( $post ) {
	$order = stylist_order_data( $post->ID );

	if ( ! $order ) {
		return;
	}

	wp_nonce_field( 'stylist_save_order', 'stylist_order_nonce' );

	$statuses = stylist_order_statuses();
	$customer = $order['customer'];
	?>
	<table class="widefat striped" style="margin-bottom:16px">
		<tbody>
			<tr><th style="width:180px">مشتری</th><td><?php echo esc_html( trim( ( isset( $customer['first_name'] ) ? $customer['first_name'] : '' ) . ' ' . ( isset( $customer['last_name'] ) ? $customer['last_name'] : '' ) ) ); ?></td></tr>
			<tr><th>موبایل</th><td><?php echo esc_html( isset( $customer['phone'] ) ? $customer['phone'] : '' ); ?></td></tr>
			<tr><th>ایمیل</th><td><?php echo esc_html( isset( $customer['email'] ) ? $customer['email'] : '' ); ?></td></tr>
			<tr><th>نشانی</th><td><?php echo esc_html( trim( ( isset( $customer['province'] ) ? $customer['province'] . '، ' : '' ) . ( isset( $customer['city'] ) ? $customer['city'] . '، ' : '' ) . ( isset( $customer['address'] ) ? $customer['address'] : '' ) ) ); ?></td></tr>
			<tr><th>کد پستی</th><td><?php echo esc_html( isset( $customer['postal'] ) ? $customer['postal'] : '' ); ?></td></tr>
			<?php if ( ! empty( $customer['note'] ) ) : ?>
				<tr><th>یادداشت</th><td><?php echo esc_html( $customer['note'] ); ?></td></tr>
			<?php endif; ?>
		</tbody>
	</table>

	<table class="widefat striped" style="margin-bottom:16px">
		<thead>
			<tr><th>محصول</th><th>سایز</th><th>رنگ</th><th>تعداد</th><th>جمع</th></tr>
		</thead>
		<tbody>
			<?php foreach ( $order['items'] as $item ) : ?>
				<tr>
					<td><?php echo esc_html( $item['name'] ); ?></td>
					<td><?php echo esc_html( $item['size'] ); ?></td>
					<td><?php echo esc_html( $item['color'] ); ?></td>
					<td><?php echo esc_html( stylist_num( $item['qty'] ) ); ?></td>
					<td><?php echo esc_html( stylist_money( $item['line_total'] ) ); ?></td>
				</tr>
			<?php endforeach; ?>
		</tbody>
	</table>

	<p><strong>جمع کالاها:</strong> <?php echo esc_html( stylist_money( $order['subtotal'] ) ); ?></p>
	<?php if ( $order['discount'] ) : ?>
		<p><strong>تخفیف<?php echo $order['coupon'] ? ' (' . esc_html( $order['coupon'] ) . ')' : ''; ?>:</strong> <?php echo esc_html( stylist_money( $order['discount'] ) ); ?></p>
	<?php endif; ?>
	<p><strong>هزینهٔ ارسال:</strong> <?php echo esc_html( $order['shipping'] ? stylist_money( $order['shipping'] ) : 'رایگان' ); ?></p>
	<p><strong>مبلغ نهایی:</strong> <?php echo esc_html( stylist_money( $order['total'] ) ); ?></p>

	<p>
		<label for="stylist-order-status"><strong>وضعیت سفارش</strong></label><br />
		<select name="stylist_order_status" id="stylist-order-status">
			<?php foreach ( $statuses as $value => $label ) : ?>
				<option value="<?php echo esc_attr( $value ); ?>" <?php selected( $order['status'], $value ); ?>><?php echo esc_html( $label ); ?></option>
			<?php endforeach; ?>
		</select>
	</p>
	<?php
}

/**
 * Persist the order status.
 *
 * @param int $post_id Order ID.
 */
function stylist_save_order_status( $post_id ) {
	if ( ! isset( $_POST['stylist_order_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['stylist_order_nonce'] ) ), 'stylist_save_order' ) ) {
		return;
	}

	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}

	$status = isset( $_POST['stylist_order_status'] ) ? sanitize_key( wp_unslash( $_POST['stylist_order_status'] ) ) : '';

	if ( $status && isset( stylist_order_statuses()[ $status ] ) ) {
		update_post_meta( $post_id, '_stylist_order_status', $status );
	}
}
add_action( 'save_post_stylist_order', 'stylist_save_order_status' );

/**
 * Show the order number instead of "Auto Draft" in the list.
 *
 * @param string $title Post title.
 * @param int    $id    Post ID.
 * @return string
 */
function stylist_order_title( $title, $id ) {
	if ( 'stylist_order' === get_post_type( $id ) && in_the_loop() === false && is_admin() ) {
		$number = get_post_meta( $id, '_stylist_order_number', true );
		if ( $number ) {
			return $number;
		}
	}

	return $title;
}
add_filter( 'the_title', 'stylist_order_title', 10, 2 );
