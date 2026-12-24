<?php
/**
 * Promo banners.
 *
 * @package Stylist
 */
?>
<section aria-label="پیشنهادهای فعال" class="bg-ivory pb-16 lg:pb-24">
	<div class="shell grid gap-3 lg:grid-cols-2 lg:gap-4">
		<a href="<?php echo esc_url( stylist_shop_url( array( 'sale' => 1 ) ) ); ?>" class="group flex items-center gap-5 bg-navy px-6 py-7 text-ivory transition-colors duration-500 hover:bg-navy2 sm:px-9 sm:py-9">
			<span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-full border border-ivory/25 text-gold transition-transform duration-500 group-hover:-rotate-12">
				<?php stylist_the_icon( 'star', 20 ); ?>
			</span>
			<span>
				<span class="block text-[9px] font-medium uppercase tracking-luxe text-ivory/55">پیشنهاد محدود</span>
				<span class="mt-1.5 block font-display text-xl font-extrabold uppercase leading-none tracking-tight sm:text-2xl">
					تا <span class="text-gold">۵۰٪ تخفیف</span>
				</span>
			</span>
		</a>

		<a href="<?php echo esc_url( stylist_page_url( 'shipping' ) ); ?>" class="group flex items-center gap-5 bg-sand/60 px-6 py-7 text-ink transition-colors duration-500 hover:bg-sand sm:px-9 sm:py-9">
			<span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-full border border-ink/20 transition-transform duration-500 group-hover:rotate-12">
				<?php stylist_the_icon( 'truck', 20 ); ?>
			</span>
			<span>
				<span class="block text-[9px] font-medium uppercase tracking-luxe text-ink/50">ارسال رایگان</span>
				<span class="mt-1.5 block font-display text-xl font-extrabold uppercase leading-none tracking-tight sm:text-2xl">به سراسر جهان</span>
				<span class="mt-1 block text-[10px] uppercase tracking-wide3 text-ink/50">برای سفارش‌های بالای ۲ میلیون تومان</span>
			</span>
		</a>
	</div>
</section>
