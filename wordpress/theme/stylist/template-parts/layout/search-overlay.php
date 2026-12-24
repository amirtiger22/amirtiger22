<?php
/**
 * Search overlay — submits to the product archive.
 *
 * @package Stylist
 */
?>
<div data-search-overlay class="fixed inset-0 z-50 hidden bg-ivory/98 backdrop-blur-md">
	<div class="shell flex h-full flex-col">
		<div class="flex h-20 items-center justify-between border-b border-line">
			<p class="eyebrow">جست‌وجو</p>
			<button type="button" data-close-search aria-label="بستن جست‌وجو" class="flex h-10 w-10 items-center justify-center text-ink">
				<?php stylist_the_icon( 'x', 22 ); ?>
			</button>
		</div>

		<div class="py-10">
			<form method="get" action="<?php echo esc_url( get_post_type_archive_link( 'product' ) ); ?>" class="flex items-center gap-4 border-b border-ink/20 pb-4">
				<?php stylist_the_icon( 'search', 22, 'shrink-0 text-ink/40' ); ?>
				<label for="stylist-search" class="sr-only">جست‌وجوی محصولات</label>
				<input
					id="stylist-search"
					type="search"
					name="s"
					autocomplete="off"
					placeholder="نام محصول، دسته یا رنگ…"
					class="h-12 w-full border-0 bg-transparent text-lg text-ink outline-none placeholder:text-ink/30 focus:ring-0"
				/>
				<button type="submit" class="btn-dark h-11 shrink-0">جست‌وجو</button>
			</form>

			<div class="mt-8">
				<p class="eyebrow">دسته‌های پرطرفدار</p>
				<div class="mt-4 flex flex-wrap gap-2">
					<?php foreach ( stylist_departments() as $slug => $label ) : ?>
						<a href="<?php echo esc_url( stylist_shop_url( array( 'department' => $slug ) ) ); ?>" class="chip"><?php echo esc_html( $label ); ?></a>
					<?php endforeach; ?>
					<a href="<?php echo esc_url( stylist_shop_url( array( 'sort' => 'newest' ) ) ); ?>" class="chip">جدیدترین‌ها</a>
					<a href="<?php echo esc_url( stylist_shop_url( array( 'sale' => 1 ) ) ); ?>" class="chip">حراج</a>
				</div>
			</div>
		</div>
	</div>
</div>
