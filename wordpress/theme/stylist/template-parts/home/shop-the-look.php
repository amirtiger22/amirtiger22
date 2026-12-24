<?php
/**
 * Shop-the-look strip.
 *
 * @package Stylist
 */

$looks = array(
	array(
		'image' => 'look-1.jpg',
		'label' => 'مشکی روزمره',
		'url'   => stylist_shop_url( array( 'department' => 'men' ) ),
	),
	array(
		'image' => 'look-2.jpg',
		'label' => 'کرم روی کرم',
		'url'   => stylist_shop_url( array( 'department' => 'women' ) ),
	),
	array(
		'image' => 'look-3.jpg',
		'label' => 'خیاطی تک‌رنگ',
		'url'   => home_url( '/collection/timeless-classics/' ),
	),
	array(
		'image' => 'cat-women.jpg',
		'label' => 'پالتوی بلند',
		'url'   => home_url( '/product/brown-wool-coat/' ),
	),
);
?>
<section class="bg-ivory pb-16 lg:pb-24" aria-labelledby="look-heading">
	<div class="shell">
		<div class="flex items-center gap-5">
			<h2 id="look-heading" class="font-display text-lg font-extrabold uppercase tracking-tight sm:text-xl">خرید استایل</h2>
			<span aria-hidden class="h-px flex-1 bg-line"></span>
			<a href="<?php echo esc_url( stylist_page_url( 'collections' ) ); ?>" class="link-arrow group shrink-0">
				مشاهدهٔ بیشتر
				<?php stylist_the_icon( 'arrow-left', 14, 'transition-transform duration-300 group-hover:-translate-x-1' ); ?>
			</a>
		</div>

		<div class="mt-6 grid grid-cols-2 gap-3 lg:grid-cols-4 lg:gap-4">
			<?php foreach ( $looks as $look ) : ?>
				<a href="<?php echo esc_url( $look['url'] ); ?>" class="group relative block overflow-hidden bg-mist">
					<img
						src="<?php echo esc_url( stylist_asset( 'images/' . $look['image'] ) ); ?>"
						alt="<?php echo esc_attr( $look['label'] ); ?>"
						loading="lazy"
						class="aspect-[4/5] w-full object-cover transition-transform duration-[900ms] ease-luxe group-hover:scale-[1.05]"
					/>
					<span aria-hidden class="absolute inset-0 bg-navy/0 transition-colors duration-500 group-hover:bg-navy/25"></span>
					<span class="absolute inset-x-0 bottom-0 translate-y-2 p-3 opacity-0 transition-all duration-500 ease-luxe group-hover:translate-y-0 group-hover:opacity-100">
						<span class="inline-flex items-center gap-2 bg-ivory/95 px-3 py-2 text-[10px] font-medium uppercase tracking-wide2 text-ink">
							خرید استایل
							<?php stylist_the_icon( 'arrow-left', 12 ); ?>
						</span>
					</span>
					<span class="sr-only"><?php echo esc_html( $look['label'] ); ?></span>
				</a>
			<?php endforeach; ?>
		</div>
	</div>
</section>
