<?php
/**
 * New arrivals rail.
 *
 * @package Stylist
 */

$query    = stylist_query_products(
	array(
		'posts_per_page' => 8,
		'orderby'        => 'date',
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
<section class="bg-ivory pb-16 lg:pb-24" aria-labelledby="new-arrivals-heading">
	<div class="shell">
		<div class="reveal">
			<?php
			get_template_part(
				'template-parts/home/section-header',
				null,
				array(
					'eyebrow'    => 'تازه رسیده',
					'id'         => 'new-arrivals-heading',
					'title'      => 'فصل تازه، استایل تازه.',
					'link_label' => 'مشاهدهٔ همه',
					'link_url'   => stylist_shop_url( array( 'sort' => 'newest' ) ),
				)
			);
			?>
		</div>
		<div class="mt-7 lg:mt-9">
			<?php get_template_part( 'template-parts/product/rail', null, array( 'products' => $products ) ); ?>
		</div>
	</div>
</section>
