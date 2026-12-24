<?php
/**
 * Newsletter block (client-side validation, nothing is stored).
 *
 * @package Stylist
 */
?>
<section id="newsletter" aria-labelledby="newsletter-heading" class="scroll-mt-24 bg-ivory pb-16 lg:pb-24">
	<div class="shell">
		<div class="relative overflow-hidden bg-sand/50 px-6 py-14 text-center sm:px-12 lg:py-20">
			<span aria-hidden class="pointer-events-none absolute -end-16 -top-16 h-48 w-48 rounded-full border border-ink/10"></span>
			<span aria-hidden class="pointer-events-none absolute -bottom-20 -start-10 h-56 w-56 rounded-full border border-ink/10"></span>

			<p class="eyebrow">خبرنامه</p>
			<h2 id="newsletter-heading" class="serif-title mx-auto mt-4 max-w-lg">پیش از همه باخبر شوید.</h2>
			<p class="mx-auto mt-4 max-w-md text-[13px] leading-relaxed text-ink/60">
				جدیدترین‌ها، حراج‌های خصوصی و یادداشت‌های گاه‌به‌گاه استودیو. بدون هیاهو.
			</p>

			<form data-newsletter novalidate class="mx-auto mt-8 flex max-w-md flex-col gap-2 sm:flex-row">
				<label for="newsletter-email" class="sr-only">ایمیل شما</label>
				<input
					id="newsletter-email"
					name="email"
					type="email"
					placeholder="ایمیل شما"
					aria-describedby="newsletter-note"
					class="h-12 flex-1 border border-ink/15 bg-ivory px-4 text-sm outline-none transition-colors placeholder:text-ink/35 focus:border-ink"
				/>
				<button type="submit" class="btn-dark h-12 justify-center px-7">
					عضویت
					<?php stylist_the_icon( 'arrow-left', 15 ); ?>
				</button>
			</form>

			<div class="mt-3 min-h-5" aria-live="polite" data-newsletter-message></div>

			<p id="newsletter-note" class="mt-2 text-[10px] uppercase tracking-wide2 text-ink/35">
				فروشگاه نمایشی — ایمیلی ارسال نمی‌شود و هیچ نشانی ذخیره نمی‌گردد.
			</p>
		</div>
	</div>
</section>
