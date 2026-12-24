<?php
/**
 * Service strip.
 *
 * @package Stylist
 */

$items = array(
	array(
		'label'   => 'پرطرفدارها',
		'caption' => 'همین حالا محبوب',
		'url'     => stylist_shop_url( array( 'sort' => 'popular' ) ),
		'icon'    => 'flame',
	),
	array(
		'label'   => 'پرفروش‌ها',
		'caption' => 'انتخاب‌های برتر',
		'url'     => stylist_shop_url( array( 'sort' => 'popular' ) ),
		'icon'    => 'star',
	),
	array(
		'label'   => 'جدیدترین‌ها',
		'caption' => 'استایل‌های تازه',
		'url'     => stylist_shop_url( array( 'sort' => 'newest' ) ),
		'icon'    => 'package',
	),
	array(
		'label'   => 'ارسال سریع',
		'caption' => 'به سراسر کشور',
		'url'     => stylist_page_url( 'shipping' ),
		'icon'    => 'truck',
	),
);
?>
<section aria-label="خدمات فروشگاه" class="border-y border-line bg-ivory">
	<div class="shell grid grid-cols-2 lg:grid-cols-4">
		<?php foreach ( $items as $index => $item ) : ?>
			<a
				href="<?php echo esc_url( $item['url'] ); ?>"
				class="group flex items-center gap-3 border-line py-5 pe-3 transition-colors hover:bg-mist/60 sm:gap-4 sm:py-6 lg:border-b-0 lg:border-e lg:px-6 lg:last:border-e-0 <?php echo 0 === $index % 2 ? 'border-e' : ''; ?> <?php echo $index < 2 ? 'border-b' : ''; ?>"
			>
				<?php stylist_the_icon( $item['icon'], 22, 'shrink-0 text-ink transition-colors duration-300 group-hover:text-gold' ); ?>
				<span class="min-w-0">
					<span class="block truncate text-[10px] font-semibold uppercase tracking-wide3 sm:text-[11px]"><?php echo esc_html( $item['label'] ); ?></span>
					<span class="mt-0.5 block truncate text-[10px] text-ink/45"><?php echo esc_html( $item['caption'] ); ?></span>
				</span>
			</a>
		<?php endforeach; ?>
	</div>
</section>
