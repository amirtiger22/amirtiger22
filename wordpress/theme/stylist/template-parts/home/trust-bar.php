<?php
/**
 * Trust bar.
 *
 * @package Stylist
 */

$items = array(
	array(
		'title'   => 'پرداخت امن',
		'caption' => 'صددرصد محافظت‌شده',
		'icon'    => 'shield',
	),
	array(
		'title'   => 'پشتیبانی ۲۴ ساعته',
		'caption' => 'همیشه در دسترس',
		'icon'    => 'headset',
	),
	array(
		'title'   => 'مرجوعی آسان',
		'caption' => '۳۰ روز فرصت بازگشت',
		'icon'    => 'refresh',
	),
	array(
		'title'   => 'کیفیت پریمیوم',
		'caption' => 'بهترین کیفیت',
		'icon'    => 'badge',
	),
);
?>
<section aria-label="تعهدهای ما" class="border-t border-line bg-ivory">
	<div class="shell grid grid-cols-2 divide-line lg:grid-cols-4 lg:divide-x">
		<?php foreach ( $items as $index => $item ) : ?>
			<div class="flex items-center gap-3 py-6 lg:justify-center lg:px-6 <?php echo 0 === $index % 2 ? 'border-e border-line lg:border-e-0' : ''; ?> <?php echo $index < 2 ? 'border-b border-line lg:border-b-0' : ''; ?>">
				<?php stylist_the_icon( $item['icon'], 22, 'shrink-0 text-ink' ); ?>
				<div>
					<p class="text-[10px] font-semibold uppercase tracking-wide3 sm:text-[11px]"><?php echo esc_html( $item['title'] ); ?></p>
					<p class="mt-0.5 text-[10px] text-ink/45"><?php echo esc_html( $item['caption'] ); ?></p>
				</div>
			</div>
		<?php endforeach; ?>
	</div>
</section>
