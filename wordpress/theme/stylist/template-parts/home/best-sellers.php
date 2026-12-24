<?php
/**
 * Best sellers.
 *
 * @package Stylist
 */

$query    = stylist_query_products(
	array(
		'posts_per_page' => 8,
		'meta_key'       => '_stylist_popularity', // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key
		'orderby'        => 'meta_value_num',
		'order'          => 'DESC',
	)
);
$products = array();

foreach ( $query->posts as $post ) {
	$item = stylist_product( $post );
	if ( $item ) {
		$products[] = $item;
	}
}

if ( ! $products ) {
	return;
}
?>
<section class="bg-ivory pb-16 lg:pb-24" aria-labelledby="best-sellers-heading">
	<div class="shell">
		<div class="reveal">
			<?php
			get_template_part(
				'template-parts/home/section-header',
				null,
				array(
					'eyebrow'    => 'پرطرفدارترین‌ها',
					'id'         => 'best-sellers-heading',
					'title'      => 'پرفروش‌ها',
					'link_label' => 'مشاهدهٔ همه',
					'link_url'   => stylist_shop_url( array( 'sort' => 'popular' ) ),
				)
			);
			?>
		</div>
		<div class="mt-8 lg:mt-10">
			<?php get_template_part( 'template-parts/product/rail', null, array( 'products' => $products ) ); ?>
		</div>
	</div>
</section>
