<?php
/**
 * Campaign banner with a scroll parallax image.
 *
 * @package Stylist
 */
?>
<section data-campaign aria-labelledby="campaign-heading" class="relative flex min-h-[520px] items-center overflow-hidden bg-navy py-24 lg:min-h-[620px]">
	<div data-campaign-image class="absolute inset-0 will-change-transform">
		<img
			src="<?php echo esc_url( stylist_asset( 'images/campaign.jpg' ) ); ?>"
			alt="زنی با پالتوی پشمی زغالی که در نور طلایی غروب روی تپه‌های شنی قدم می‌زند"
			loading="lazy"
			class="h-full w-full object-cover object-center"
		/>
	</div>
	<div aria-hidden class="absolute inset-0 bg-gradient-to-l from-navy/85 via-navy/45 to-navy/10"></div>
	<div aria-hidden class="absolute inset-0 bg-gradient-to-t from-navy/50 to-transparent"></div>

	<div class="shell relative">
		<div class="max-w-xl">
			<p class="text-[10px] font-medium uppercase tracking-luxe text-gold">کمپین</p>
			<h2 id="campaign-heading" class="mt-4 font-serif text-[clamp(2.2rem,5vw,4.1rem)] font-medium uppercase leading-[0.98] tracking-[-0.01em] text-ivory">
				هنرِ
				<span class="block italic">استایل هر روز</span>
			</h2>
			<p class="mt-6 max-w-sm text-sm leading-relaxed text-ivory/70">
				قطعه‌های ماندگاری را کشف کنید که برای همراهی هر روزهٔ کمد لباس شما طراحی شده‌اند.
			</p>
			<a href="<?php echo esc_url( stylist_shop_url() ); ?>" class="btn-light group mt-9">
				خرید کالکشن
				<?php stylist_the_icon( 'arrow-left', 15, 'transition-transform duration-300 group-hover:-translate-x-1' ); ?>
			</a>
		</div>
	</div>
</section>
