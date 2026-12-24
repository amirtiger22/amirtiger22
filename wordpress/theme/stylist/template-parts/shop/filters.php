<?php
/**
 * Shop filter panel.
 *
 * Rendered inside the shop's single GET form: department chips, size and colour
 * checkboxes, a price range, the sale toggle and the reset link.
 *
 * @package Stylist
 *
 * @var array $args Template args: state, bounds, active_count.
 */

$state        = isset( $args['state'] ) ? $args['state'] : stylist_shop_state();
$bounds       = isset( $args['bounds'] ) ? $args['bounds'] : stylist_price_bounds();
$active_count = isset( $args['active_count'] ) ? (int) $args['active_count'] : 0;

$departments = stylist_departments();
$size_terms  = stylist_size_terms();
$color_terms = stylist_color_terms();

$min_value = $state['min'] ? $state['min'] : $bounds['min'];
$max_value = $state['max'] ? $state['max'] : $bounds['max'];

/* Keep the other filters when a chip links to a new department. */
$preserved = array();

if ( $state['sizes'] ) {
	$preserved['size'] = $state['sizes'];
}

if ( $state['colors'] ) {
	$preserved['color'] = $state['colors'];
}

if ( $state['min'] ) {
	$preserved['min'] = $state['min'];
}

if ( $state['max'] ) {
	$preserved['max'] = $state['max'];
}

if ( $state['sale'] ) {
	$preserved['sale'] = 1;
}

if ( '' !== $state['sort'] && 'featured' !== $state['sort'] ) {
	$preserved['sort'] = $state['sort'];
}

if ( '' !== $state['search'] ) {
	$preserved['s'] = $state['search'];
}
?>
<div id="shop-filters" data-filter-panel class="hidden lg:block">
	<div class="lg:sticky lg:top-24">
		<div class="mb-6 flex items-center justify-between">
			<h2 class="text-[11px] font-semibold uppercase tracking-luxe">فیلترها</h2>
			<?php if ( $active_count ) : ?>
				<a href="<?php echo esc_url( stylist_shop_url() ); ?>" class="text-[10px] uppercase tracking-wide3 text-ink/45 transition-colors hover:text-coral">
					پاک کردن (<?php echo esc_html( stylist_num( $active_count ) ); ?>)
				</a>
			<?php endif; ?>
		</div>

		<div class="space-y-8">
			<div>
				<h3 class="mb-3 text-[10px] font-semibold uppercase tracking-wide2 text-ink/45">دسته‌بندی</h3>
				<div class="flex flex-wrap gap-1.5">
					<a
						href="<?php echo esc_url( stylist_shop_url( $preserved ) ); ?>"
						class="chip <?php echo '' === $state['department'] ? 'border-ink bg-ink text-ivory' : ''; ?>"
						<?php if ( '' === $state['department'] ) : ?>
							aria-current="page"
						<?php endif; ?>
					>همه</a>
					<?php foreach ( $departments as $department_slug => $department_label ) : ?>
						<a
							href="<?php echo esc_url( stylist_shop_url( array_merge( $preserved, array( 'department' => $department_slug ) ) ) ); ?>"
							class="chip <?php echo $state['department'] === $department_slug ? 'border-ink bg-ink text-ivory' : ''; ?>"
							<?php if ( $state['department'] === $department_slug ) : ?>
								aria-current="page"
							<?php endif; ?>
						><?php echo esc_html( $department_label ); ?></a>
					<?php endforeach; ?>
				</div>
			</div>

			<?php if ( $size_terms ) : ?>
				<div>
					<h3 class="mb-3 text-[10px] font-semibold uppercase tracking-wide2 text-ink/45">سایز</h3>
					<div class="flex flex-wrap gap-1.5">
						<?php foreach ( $size_terms as $size_term ) : ?>
							<?php $size_checked = in_array( $size_term->slug, $state['sizes'], true ); ?>
							<label class="min-w-9 cursor-pointer border px-2.5 py-1.5 text-center text-[11px] uppercase tracking-wide3 transition-colors <?php echo $size_checked ? 'border-ink bg-ink text-ivory' : 'border-line text-ink/70 hover:border-ink/40'; ?>">
								<input type="checkbox" name="size[]" value="<?php echo esc_attr( $size_term->slug ); ?>" class="sr-only" <?php checked( $size_checked ); ?> />
								<?php echo esc_html( stylist_num( $size_term->name ) ); ?>
							</label>
						<?php endforeach; ?>
					</div>
				</div>
			<?php endif; ?>

			<?php if ( $color_terms ) : ?>
				<div>
					<h3 class="mb-3 text-[10px] font-semibold uppercase tracking-wide2 text-ink/45">رنگ</h3>
					<div class="flex flex-wrap gap-2">
						<?php foreach ( $color_terms as $color_term ) : ?>
							<?php $color_checked = in_array( $color_term['slug'], $state['colors'], true ); ?>
							<label class="cursor-pointer" title="<?php echo esc_attr( $color_term['name'] ); ?>">
								<input type="checkbox" name="color[]" value="<?php echo esc_attr( $color_term['slug'] ); ?>" class="sr-only" <?php checked( $color_checked ); ?> />
								<span
									class="block h-7 w-7 rounded-full ring-1 ring-inset ring-ink/15 transition-all <?php echo $color_checked ? 'outline outline-1 outline-offset-2 outline-ink' : ''; ?>"
									style="background-color: <?php echo esc_attr( $color_term['hex'] ); ?>"
								></span>
								<span class="sr-only"><?php echo esc_html( $color_term['name'] ); ?></span>
							</label>
						<?php endforeach; ?>
					</div>
				</div>
			<?php endif; ?>

			<div>
				<h3 class="mb-3 text-[10px] font-semibold uppercase tracking-wide2 text-ink/45">قیمت</h3>
				<div class="flex items-center gap-2">
					<label for="shop-min-price" class="sr-only">حداقل قیمت</label>
					<input
						id="shop-min-price"
						type="number"
						name="min"
						value="<?php echo esc_attr( $min_value ); ?>"
						min="<?php echo esc_attr( $bounds['min'] ); ?>"
						max="<?php echo esc_attr( $bounds['max'] ); ?>"
						step="10000"
						inputmode="numeric"
						placeholder="از"
						class="field h-10 px-3 text-[12px]"
					/>
					<span class="text-ink/35">—</span>
					<label for="shop-max-price" class="sr-only">حداکثر قیمت</label>
					<input
						id="shop-max-price"
						type="number"
						name="max"
						value="<?php echo esc_attr( $max_value ); ?>"
						min="<?php echo esc_attr( $bounds['min'] ); ?>"
						max="<?php echo esc_attr( $bounds['max'] ); ?>"
						step="10000"
						inputmode="numeric"
						placeholder="تا"
						class="field h-10 px-3 text-[12px]"
					/>
				</div>
				<div class="mt-2 flex justify-between text-[10px] uppercase tracking-wide3 text-ink/45">
					<span>از <?php echo esc_html( stylist_money( $bounds['min'] ) ); ?></span>
					<span>تا <?php echo esc_html( stylist_money( $bounds['max'] ) ); ?></span>
				</div>
			</div>

			<label class="chip cursor-pointer <?php echo $state['sale'] ? 'border-ink bg-ink text-ivory' : ''; ?>">
				<input type="checkbox" name="sale" value="1" class="sr-only" <?php checked( $state['sale'] ); ?> />
				فقط تخفیف‌دار
			</label>

			<div class="flex flex-col gap-3 border-t border-line pt-6">
				<button type="submit" class="btn-dark w-full">اعمال فیلترها</button>
				<a href="<?php echo esc_url( stylist_shop_url() ); ?>" class="link-arrow">پاک کردن فیلترها</a>
			</div>
		</div>
	</div>
</div>
