<?php
/**
 * Category tiles.
 *
 * @package Stylist
 */

$tiles = array(
	array(
		'label'   => 'زنانه',
		'caption' => 'خیاطی، بافت و پالتو',
		'url'     => stylist_shop_url( array( 'department' => 'women' ) ),
		'image'   => 'cat-women.jpg',
	),
	array(
		'label'   => 'مردانه',
		'caption' => 'کلاسیک‌های مدرن',
		'url'     => stylist_shop_url( array( 'department' => 'men' ) ),
		'image'   => 'cat-men.jpg',
	),
	array(
		'label'   => 'کفش',
		'caption' => 'چرم، برای سال‌ها',
		'url'     => stylist_shop_url( array( 'department' => 'shoes' ) ),
		'image'   => 'cat-shoes.jpg',
	),
	array(
		'label'   => 'کیف',
		'caption' => 'ساختارمند و روزمره',
		'url'     => stylist_shop_url( array( 'department' => 'bags' ) ),
		'image'   => 'cat-bags.jpg',
	),
	array(
		'label'   => 'اکسسوری',
		'caption' => 'جزئیاتِ تمام‌کننده',
		'url'     => stylist_shop_url( array( 'department' => 'accessories' ) ),
		'image'   => 'cat-accessories.jpg',
	),
	array(
		'label'   => 'جدیدترین‌ها',
		'caption' => 'دراپ این هفته',
		'url'     => stylist_shop_url( array( 'sort' => 'newest' ) ),
		'image'   => 'campaign.jpg',
	),
);
?>
<section aria-labelledby="categories-heading" class="bg-ivory pb-16 lg:pb-24">
	<div class="shell">
		<div class="reveal">
			<?php
			get_template_part(
				'template-parts/home/section-header',
				null,
				array(
					'eyebrow'    => 'خرید بر اساس دسته',
					'id'         => 'categories-heading',
					'title'      => 'هر روز، یک انتخاب.',
					'link_label' => 'همهٔ محصولات',
					'link_url'   => stylist_shop_url(),
				)
			);
			?>
		</div>

		<div class="mt-8 grid grid-cols-2 gap-3 lg:mt-10 lg:grid-cols-3 lg:gap-4">
			<?php foreach ( $tiles as $tile ) : ?>
				<a href="<?php echo esc_url( $tile['url'] ); ?>" class="group relative block aspect-[4/5] overflow-hidden bg-mist">
					<img
						src="<?php echo esc_url( stylist_asset( 'images/' . $tile['image'] ) ); ?>"
						alt="<?php echo esc_attr( $tile['label'] ); ?>"
						loading="lazy"
						class="h-full w-full object-cover transition-transform duration-[900ms] ease-luxe group-hover:scale-[1.05]"
					/>
					<span aria-hidden class="absolute inset-0 bg-gradient-to-t from-navy/70 via-navy/10 to-transparent opacity-80 transition-opacity duration-500 group-hover:opacity-95"></span>
					<span class="absolute inset-x-0 bottom-0 flex items-end justify-between gap-3 p-4 sm:p-5">
						<span>
							<span class="block font-display text-lg font-extrabold uppercase leading-none tracking-tight text-ivory sm:text-xl"><?php echo esc_html( $tile['label'] ); ?></span>
							<span class="mt-1.5 hidden text-[10px] uppercase tracking-wide2 text-ivory/70 sm:block"><?php echo esc_html( $tile['caption'] ); ?></span>
						</span>
						<span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full border border-ivory/40 text-ivory transition-all duration-300 group-hover:border-gold group-hover:bg-gold group-hover:text-navy">
							<?php stylist_the_icon( 'arrow-left', 15 ); ?>
						</span>
					</span>
				</a>
			<?php endforeach; ?>
		</div>
	</div>
</section>
