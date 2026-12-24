<?php
/**
 * Hero: one wide editorial image with the campaign copy over it.
 *
 * @package Stylist
 */
?>
<section aria-label="کمپین کالکشن جدید" data-hero class="relative isolate overflow-hidden bg-espresso">
	<div class="relative h-[72vh] min-h-[460px] w-full sm:h-[78vh] lg:h-[86vh] lg:min-h-[600px]">
		<img
			data-hero-image
			src="<?php echo esc_url( stylist_asset( 'images/hero.jpg' ) ); ?>"
			alt="دو مدل با پوشاک کرم و زغالی از کالکشن جدید استایلیست"
			class="absolute inset-0 h-full w-full animate-slowZoom object-cover object-[50%_35%] transition-transform duration-700 ease-luxe"
		/>

		<div class="absolute inset-0 bg-gradient-to-l from-espresso via-espresso/70 to-espresso/15"></div>
		<div class="absolute inset-0 bg-gradient-to-t from-espresso/85 via-transparent to-espresso/25"></div>

		<div class="relative z-10 flex h-full items-center">
			<div class="shell">
				<div class="max-w-2xl text-cream">
					<p class="animate-fadeUp text-[11px] font-medium tracking-luxe text-cream/70 sm:text-[12px]" style="animation-delay:80ms">
						کالکشن جدید — پاییز و زمستان
					</p>

					<h1 class="display-hero mt-5 animate-fadeUp text-[clamp(2.6rem,6.6vw,5.4rem)]" style="animation-delay:180ms">
						<span class="block">تایم‌لس،</span>
						<span class="block text-cream/85">به رنگ طبیعت</span>
					</h1>

					<p class="mt-6 max-w-md animate-fadeUp text-[14px] leading-[2] text-cream/75 sm:text-[15px]" style="animation-delay:300ms">
						پایه‌های ضروری برای کمدی مدرن. پارچه‌های پریمیوم، برش‌های دقیق و طراحی‌هایی که سال‌ها
						می‌مانند.
					</p>

					<div class="mt-9 flex flex-wrap items-center gap-4 animate-fadeUp" style="animation-delay:420ms">
						<a href="<?php echo esc_url( stylist_shop_url() ); ?>" class="btn group bg-cream text-espresso hover:bg-brass">
							خرید کنید
							<?php stylist_the_icon( 'arrow-left', 16, 'transition-transform duration-300 group-hover:-translate-x-1' ); ?>
						</a>
						<a href="<?php echo esc_url( stylist_page_url( 'collections' ) ); ?>" class="btn border border-cream/40 text-cream hover:border-cream hover:bg-cream/10">
							کالکشن‌ها
						</a>
					</div>
				</div>
			</div>
		</div>

		<span aria-hidden class="vertical-caption absolute bottom-8 left-6 z-10 hidden text-[10px] tracking-luxe text-cream/45 lg:block">
			اسکرول کنید
		</span>
	</div>
</section>
