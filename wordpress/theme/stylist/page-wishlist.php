<?php
/**
 * Wishlist page (/wishlist/).
 *
 * The saved pieces live in localStorage, so every product is rendered inside
 * [data-wishlist-grid] and the theme JS reveals only the cards whose ID appears
 * in the "stylist:wishlist" key. Each card wrapper carries data-wishlist-item
 * with the product ID, and [data-wishlist-empty] is the empty state.
 *
 * @package Stylist
 */

get_header();

$stylist_products = array();
$stylist_query    = stylist_query_products( array( 'posts_per_page' => -1 ) );

foreach ( $stylist_query->posts as $stylist_post ) {
	$stylist_item = stylist_product( $stylist_post );

	if ( $stylist_item ) {
		$stylist_products[] = $stylist_item;
	}
}
?>

<div class="bg-ivory" data-wishlist-page>
	<div class="shell py-10 lg:py-16">
		<div class="flex flex-wrap items-end justify-between gap-4 border-b border-line pb-6">
			<div>
				<p class="eyebrow">قطعه‌های ذخیره‌شده</p>
				<h1 class="mt-3 font-display text-[clamp(1.8rem,3.4vw,2.6rem)] font-extrabold uppercase leading-none tracking-tight">
					علاقه‌مندی‌ها
					<span class="text-ink/35" data-wishlist-total></span>
				</h1>
			</div>
			<a href="<?php echo esc_url( stylist_shop_url() ); ?>" class="link-arrow group">
				ادامهٔ خرید
				<?php stylist_the_icon( 'arrow-left', 14, 'transition-transform duration-300 group-hover:-translate-x-1' ); ?>
			</a>
		</div>

		<div data-wishlist-empty class="hidden">
			<div class="flex flex-col items-center justify-center py-24 text-center">
				<p class="font-serif text-2xl">هنوز چیزی ذخیره نکرده‌اید.</p>
				<p class="mt-3 max-w-sm text-sm leading-relaxed text-ink/55">
					روی قلب هر قطعه بزنید تا زمان تصمیم‌گیری، همین‌جا بماند.
				</p>
				<a href="<?php echo esc_url( stylist_shop_url() ); ?>" class="btn-dark mt-7">
					دیدن کالکشن
					<?php stylist_the_icon( 'arrow-left', 15 ); ?>
				</a>
			</div>
		</div>

		<div data-wishlist-grid class="mt-8 grid grid-cols-2 gap-x-4 gap-y-8 md:grid-cols-3 lg:gap-x-6">
			<?php foreach ( $stylist_products as $stylist_product_item ) : ?>
				<div data-wishlist-item="<?php echo esc_attr( $stylist_product_item['id'] ); ?>" class="hidden">
					<?php
					get_template_part(
						'template-parts/product/card',
						null,
						array( 'product' => $stylist_product_item )
					);
					?>
				</div>
			<?php endforeach; ?>
		</div>

		<div class="mt-14 flex flex-col gap-3 border-t border-line pt-6 text-[10px] uppercase tracking-wide2 text-ink/40 sm:flex-row sm:items-center sm:justify-between">
			<p>علاقه‌مندی‌ها فقط در همین مرورگر ذخیره می‌شوند.</p>
			<a href="<?php echo esc_url( stylist_page_url( 'account' ) ); ?>" class="underline underline-offset-4 transition-colors hover:text-ink">
				حساب من
			</a>
		</div>
	</div>
</div>

<?php
get_footer();
