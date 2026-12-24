<?php
/**
 * Sale rail.
 *
 * @package Stylist
 */

$query    = stylist_query_products(
	array(
		'posts_per_page' => 8,
		'meta_query'     => array(
			array(
				'key'     => '_stylist_compare_at',
				'value'   => 0,
				'compare' => '>',
				'type'    => 'NUMERIC',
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

if ( ! $products ) {
	return;
}
?>
<section class="bg-mist/70 py-16 lg:py-24" aria-labelledby="sale-heading">
	<div class="shell">
		<div class="reveal flex flex-wrap items-end justify-between gap-4">
			<div>
				<p class="eyebrow text-coral">پیشنهادهای ویژه</p>
				<h2 id="sale-heading" class="section-title mt-2">
					قطعه‌های منتخب. <span class="text-ink/45">قیمت‌های ویژه.</span>
				</h2>
			</div>
			<p class="max-w-xs text-[11px] leading-relaxed text-ink/50">
				آخرین تخفیف‌ها روی رنگ‌های آرشیوی و سایزهای باقی‌مانده. وقتی تمام شوند، دیگر برنمی‌گردند.
			</p>
		</div>

		<div class="mt-8 lg:mt-10">
			<?php get_template_part( 'template-parts/product/rail', null, array( 'products' => $products ) ); ?>
		</div>
	</div>
</section>
