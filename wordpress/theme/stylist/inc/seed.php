<?php
/**
 * Demo catalogue importer (admin screen + WP-CLI command).
 *
 * @package Stylist
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Path of the bundled catalogue data.
 *
 * @return string
 */
function stylist_catalogue_path() {
	return get_template_directory() . '/data/catalogue.json';
}

/**
 * Create a term if it does not exist yet.
 *
 * @param string $taxonomy Taxonomy.
 * @param string $name     Term name.
 * @param string $slug     Term slug.
 * @param array  $meta     Term meta to store.
 * @return int Term ID.
 */
function stylist_ensure_term( $taxonomy, $name, $slug, array $meta = array() ) {
	$existing = get_term_by( 'slug', $slug, $taxonomy );

	if ( $existing ) {
		$term_id = (int) $existing->term_id;
	} else {
		$created = wp_insert_term( $name, $taxonomy, array( 'slug' => $slug ) );

		if ( is_wp_error( $created ) ) {
			return 0;
		}

		$term_id = (int) $created['term_id'];
	}

	foreach ( $meta as $key => $value ) {
		update_term_meta( $term_id, $key, $value );
	}

	return $term_id;
}

/**
 * Create the storefront pages if they are missing.
 *
 * @return int Number of pages created.
 */
function stylist_ensure_pages() {
	$pages = array(
		'cart'        => 'سبد خرید',
		'checkout'    => 'تکمیل خرید',
		'wishlist'    => 'علاقه‌مندی‌ها',
		'account'     => 'حساب من',
		'collections' => 'کالکشن‌ها',
	);

	$info = function_exists( 'stylist_info_pages' ) ? stylist_info_pages() : array();

	foreach ( $info as $slug => $page ) {
		$pages[ $slug ] = $page['title'];
	}

	$created = 0;

	foreach ( $pages as $slug => $title ) {
		if ( get_page_by_path( $slug ) ) {
			continue;
		}

		$content = isset( $info[ $slug ]['content'] ) ? $info[ $slug ]['content'] : '';

		wp_insert_post(
			array(
				'post_type'    => 'page',
				'post_status'  => 'publish',
				'post_title'   => $title,
				'post_name'    => $slug,
				'post_content' => $content,
			)
		);

		$created++;
	}

	return $created;
}

/**
 * Import the bundled catalogue, collections, colours, sizes and pages.
 *
 * @param bool $force Update existing products instead of skipping them.
 * @return array|WP_Error
 */
function stylist_seed_catalogue( $force = false ) {
	$path = stylist_catalogue_path();

	if ( ! file_exists( $path ) ) {
		return new WP_Error( 'stylist_missing_data', 'فایل دادهٔ نمونه پیدا نشد: ' . $path );
	}

	$data = json_decode( (string) file_get_contents( $path ), true ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents

	if ( ! is_array( $data ) ) {
		return new WP_Error( 'stylist_bad_data', 'فایل دادهٔ نمونه خوانده نشد.' );
	}

	$colors = array();

	foreach ( (array) ( isset( $data['colors'] ) ? $data['colors'] : array() ) as $color ) {
		stylist_ensure_term( 'color', $color['name'], $color['slug'], array( '_stylist_hex' => $color['hex'] ) );
		$colors[ $color['slug'] ] = $color;
	}

	foreach ( (array) ( isset( $data['sizes'] ) ? $data['sizes'] : array() ) as $size ) {
		stylist_ensure_term( 'size', $size['name'], $size['slug'], array( '_stylist_order' => (int) $size['order'] ) );
	}

	foreach ( (array) ( isset( $data['collections'] ) ? $data['collections'] : array() ) as $collection ) {
		$term_id = stylist_ensure_term(
			'collection',
			$collection['name'],
			$collection['slug'],
			array( '_stylist_order' => (int) $collection['order'] )
		);

		if ( $term_id && ! empty( $collection['description'] ) ) {
			wp_update_term(
				$term_id,
				'collection',
				array( 'description' => $collection['description'] )
			);
		}

		if ( $term_id && ! empty( $collection['image'] ) ) {
			update_term_meta( $term_id, '_stylist_image', $collection['image'] );
		}
	}

	$departments = stylist_departments();
	foreach ( $departments as $slug => $label ) {
		stylist_ensure_term( 'department', $label, $slug );
	}

	$types = stylist_product_types();
	foreach ( $types as $slug => $label ) {
		stylist_ensure_term( 'product_type', $label, $slug );
	}

	$product_count = 0;

	foreach ( (array) ( isset( $data['products'] ) ? $data['products'] : array() ) as $item ) {
		$existing = get_page_by_path( $item['slug'], OBJECT, 'product' );

		if ( $existing && ! $force ) {
			continue;
		}

		$post_args = array(
			'post_type'    => 'product',
			'post_status'  => 'publish',
			'post_title'   => $item['name'],
			'post_name'    => $item['slug'],
			'post_content' => isset( $item['description'] ) ? $item['description'] : '',
			'post_excerpt' => isset( $item['description'] ) ? wp_trim_words( wp_strip_all_tags( $item['description'] ), 28 ) : '',
		);

		if ( $existing ) {
			$post_args['ID'] = $existing->ID;
			$product_id      = wp_insert_post( $post_args );
		} else {
			$product_id = wp_insert_post( $post_args );
		}

		if ( is_wp_error( $product_id ) || ! $product_id ) {
			continue;
		}

		$product_colors = array();

		foreach ( (array) ( isset( $item['color_slugs'] ) ? $item['color_slugs'] : array() ) as $slug ) {
			if ( isset( $colors[ $slug ] ) ) {
				$product_colors[] = array(
					'name' => $colors[ $slug ]['name'],
					'hex'  => $colors[ $slug ]['hex'],
				);
			}
		}

		update_post_meta( $product_id, '_stylist_price', (int) $item['price'] );
		update_post_meta( $product_id, '_stylist_compare_at', (int) ( isset( $item['compare_at'] ) ? $item['compare_at'] : 0 ) );
		update_post_meta( $product_id, '_stylist_popularity', (int) ( isset( $item['popularity'] ) ? $item['popularity'] : 0 ) );
		update_post_meta( $product_id, '_stylist_in_stock', ! empty( $item['in_stock'] ) );
		update_post_meta( $product_id, '_stylist_is_new', ! empty( $item['is_new'] ) );
		update_post_meta( $product_id, '_stylist_bestseller', ! empty( $item['bestseller'] ) );
		update_post_meta( $product_id, '_stylist_released_at', isset( $item['released_at'] ) ? $item['released_at'] : '' );
		update_post_meta( $product_id, '_stylist_images', array_values( (array) ( isset( $item['images'] ) ? $item['images'] : array() ) ) );
		update_post_meta( $product_id, '_stylist_colors', $product_colors );
		update_post_meta( $product_id, '_stylist_details', array_values( (array) ( isset( $item['details'] ) ? $item['details'] : array() ) ) );

		wp_set_object_terms( $product_id, array( $item['department'] ), 'department' );
		wp_set_object_terms( $product_id, array( $item['type'] ), 'product_type' );
		wp_set_object_terms( $product_id, array_values( (array) ( isset( $item['size_slugs'] ) ? $item['size_slugs'] : array() ) ), 'size' );
		wp_set_object_terms( $product_id, array_values( (array) ( isset( $item['color_slugs'] ) ? $item['color_slugs'] : array() ) ), 'color' );
		wp_set_object_terms( $product_id, array_values( (array) ( isset( $item['collections'] ) ? $item['collections'] : array() ) ), 'collection' );

		$product_count++;
	}

	$page_count = stylist_ensure_pages();

	update_option( 'permalink_structure', '/%postname%/' );
	flush_rewrite_rules();

	return array(
		'products'    => $product_count,
		'pages'       => $page_count,
		'collections' => count( (array) ( isset( $data['collections'] ) ? $data['collections'] : array() ) ),
	);
}

/**
 * Register the tools screen.
 */
function stylist_seed_menu() {
	add_management_page(
		'دادهٔ نمونهٔ استایلیست',
		'استایلیست: دادهٔ نمونه',
		'manage_options',
		'stylist-seed',
		'stylist_seed_page'
	);
}
add_action( 'admin_menu', 'stylist_seed_menu' );

/**
 * Render the tools screen.
 */
function stylist_seed_page() {
	$seeded = isset( $_GET['seeded'] ) ? sanitize_text_field( wp_unslash( $_GET['seeded'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
	?>
	<div class="wrap">
		<h1>دادهٔ نمونهٔ استایلیست</h1>

		<?php if ( 'done' === $seeded ) : ?>
			<div class="notice notice-success"><p>کاتالوگ نمونه وارد شد.</p></div>
		<?php elseif ( 'error' === $seeded ) : ?>
			<div class="notice notice-error"><p>ورود داده انجام نشد. فایل data/catalogue.json را بررسی کنید.</p></div>
		<?php endif; ?>

		<p>این ابزار محصولات، کالکشن‌ها، رنگ‌ها، سایزها و صفحه‌های فروشگاه را از فایل <code>data/catalogue.json</code> می‌سازد. محصولات موجود دست‌نخورده می‌مانند.</p>

		<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
			<input type="hidden" name="action" value="stylist_seed" />
			<?php wp_nonce_field( 'stylist_seed' ); ?>
			<?php submit_button( 'ورود دادهٔ نمونه' ); ?>
		</form>
	</div>
	<?php
}

/**
 * Handle the tools screen submission.
 */
function stylist_handle_seed_post() {
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( 'دسترسی ندارید.' );
	}

	check_admin_referer( 'stylist_seed' );

	$result = stylist_seed_catalogue();

	wp_safe_redirect(
		add_query_arg(
			'seeded',
			is_wp_error( $result ) ? 'error' : 'done',
			admin_url( 'tools.php?page=stylist-seed' )
		)
	);
	exit;
}
add_action( 'admin_post_stylist_seed', 'stylist_handle_seed_post' );

if ( defined( 'WP_CLI' ) && WP_CLI ) {
	WP_CLI::add_command(
		'stylist seed',
		function () {
			$result = stylist_seed_catalogue( true );

			if ( is_wp_error( $result ) ) {
				WP_CLI::error( $result->get_error_message() );
			}

			WP_CLI::success( sprintf( 'محصولات: %d، صفحه‌ها: %d', $result['products'], $result['pages'] ) );
		}
	);
}
