<?php
/**
 * Brand story block.
 *
 * @package Stylist
 */

$stats = array(
	array(
		'value' => '۲۰۱۴',
		'label' => 'سال بنیان‌گذاری',
	),
	array(
		'value' => '۴۰+',
		'label' => 'کشور',
	),
	array(
		'value' => '۱۰۰٪',
		'label' => 'الیاف قابل ردیابی',
	),
);
?>
<section aria-labelledby="story-heading" class="bg-ivory pb-16 lg:pb-24">
	<div class="shell grid items-center gap-12 lg:grid-cols-2 lg:gap-20">
		<div class="reveal relative">
			<div class="overflow-hidden bg-mist">
				<img
					src="<?php echo esc_url( stylist_asset( 'images/story-main.jpg' ) ); ?>"
					alt="کارگاه خیاطی استایلیست"
					loading="lazy"
					class="aspect-[4/5] w-full object-cover"
				/>
			</div>
			<div class="absolute -bottom-8 -end-4 hidden w-[42%] overflow-hidden border-[10px] border-ivory bg-mist sm:block lg:-end-10">
				<img
					src="<?php echo esc_url( stylist_asset( 'images/story-detail.jpg' ) ); ?>"
					alt="نمای نزدیک از دوخت پالتوی پشمی و یک دکمهٔ شاخی"
					loading="lazy"
					class="aspect-square w-full object-cover"
				/>
			</div>
		</div>

		<div class="reveal">
			<p class="eyebrow">داستان ما</p>
			<h2 id="story-heading" class="serif-title mt-4 max-w-md">مد، چیزی فراتر از پوشیدن است.</h2>
			<p class="mt-6 max-w-md text-[15px] leading-[1.75] text-ink/65">
				در استایلیست معتقدیم استایل شخصی بازتاب فردیت است. ما پوشاک، کفش و اکسسوری مدرن را با
				دقت گزینش می‌کنیم تا به شما کمک کنیم با اعتمادبه‌نفس خودتان را بیان کنید.
			</p>

			<dl class="mt-10 grid max-w-md grid-cols-3 gap-4 border-t border-line pt-6">
				<?php foreach ( $stats as $stat ) : ?>
					<div>
						<dt class="font-display text-xl font-bold tracking-tight"><?php echo esc_html( $stat['value'] ); ?></dt>
						<dd class="mt-1 text-[10px] uppercase tracking-wide2 text-ink/45"><?php echo esc_html( $stat['label'] ); ?></dd>
					</div>
				<?php endforeach; ?>
			</dl>

			<a href="<?php echo esc_url( stylist_page_url( 'our-story' ) ); ?>" class="group mt-9 inline-flex items-center gap-3 border-b border-ink/20 pb-1.5 text-[11px] font-medium uppercase tracking-wide2 transition-colors hover:border-gold hover:text-taupe">
				داستان ما را کشف کنید
				<?php stylist_the_icon( 'arrow-left', 14, 'transition-transform duration-300 group-hover:-translate-x-1' ); ?>
			</a>
		</div>
	</div>
</section>
