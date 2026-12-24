<?php
/**
 * Not-found (404) template.
 *
 * Mirrors src/pages/NotFound.tsx: oversized 404, Persian copy, links back home
 * and to the shop, plus a four-piece product rail when the catalogue has items.
 *
 * @package Stylist
 */

get_header();

$stylist_products = array();
$stylist_query    = stylist_query_products( array( 'posts_per_page' => 4 ) );

foreach ( $stylist_query->posts as $stylist_post ) {
	$stylist_item = stylist_product( $stylist_post );

	if ( $stylist_item ) {
		$stylist_products[] = $stylist_item;
	}
}
?>

<div class="bg-ivory">
	<div class="shell flex min-h-[60vh] flex-col items-center justify-center py-20 text-center">
		<p class="eyebrow">خطای ۴۰۴</p>
		<p aria-hidden="true" class="mt-6 font-display text-[clamp(4.5rem,16vw,10rem)] font-black leading-none tracking-tight text-ink/10">۴۰۴</p>
		<h1 class="mt-2 font-serif text-[clamp(2rem,5vw,3.2rem)] font-medium leading-none">صفحه پیدا نشد.</h1>
		<p class="mt-5 max-w-sm text-sm leading-relaxed text-ink/55">
			این صفحه به آرشیو منتقل شده است. بگذارید شما را به جایی برگردانیم که چیزی برای پوشیدن پیدا کنید.
		</p>
		<div class="mt-8 flex flex-wrap items-center justify-center gap-3">
			<a href="<?php echo esc_url( stylist_shop_url() ); ?>" class="btn-dark">
				دیدن کالکشن
				<?php stylist_the_icon( 'arrow-left', 15 ); ?>
			</a>
			<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="btn-outline">
				بازگشت به خانه
			</a>
		</div>
	</div>
</div>

<?php if ( $stylist_products ) : ?>
	<section aria-labelledby="notfound-rail-heading" class="bg-ivory pb-20">
		<div class="shell">
			<div class="flex flex-wrap items-end justify-between gap-4 border-t border-line pt-10">
				<div>
					<p class="eyebrow">پیشنهاد ما</p>
					<h2 id="notfound-rail-heading" class="section-title mt-2">شاید این‌ها را بپسندید</h2>
				</div>
				<a href="<?php echo esc_url( stylist_shop_url() ); ?>" class="link-arrow group pb-1">
					همهٔ محصولات
					<?php stylist_the_icon( 'arrow-left', 14, 'transition-transform duration-300 group-hover:-translate-x-1' ); ?>
				</a>
			</div>

			<div class="mt-8">
				<?php
				get_template_part(
					'template-parts/product/rail',
					null,
					array( 'products' => $stylist_products )
				);
				?>
			</div>
		</div>
	</section>
<?php endif; ?>

<?php
get_footer();
