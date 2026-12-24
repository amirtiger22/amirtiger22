<?php
/**
 * Product archive — the shop page.
 *
 * Mirrors src/pages/Shop.tsx: one GET form carries every filter so they combine
 * in the URL, the toolbar holds the result count and the sort select, and the
 * product grid is paginated twelve at a time.
 *
 * @package Stylist
 */

get_header();

$state        = stylist_shop_state();
$query        = stylist_shop_query( $state );
$bounds       = stylist_price_bounds();
$departments  = stylist_departments();
$sort_options = stylist_sort_options();

$archive_url = get_post_type_archive_link( 'product' );
$archive_url = $archive_url ? $archive_url : home_url( '/shop/' );

$department_label = ( '' !== $state['department'] && isset( $departments[ $state['department'] ] ) ) ? $departments[ $state['department'] ] : '';

if ( $state['sale'] ) {
	$heading = 'حراج';
} elseif ( '' !== $state['search'] ) {
	$heading = '«' . $state['search'] . '»';
} elseif ( '' !== $department_label ) {
	$heading = $department_label;
} else {
	$heading = 'همهٔ محصولات';
}

$total = (int) $query->found_posts;

/*
 * Filters that survive a link click. The department is not part of it because the
 * department chips set it themselves.
 */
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

$active_count = ( '' !== $state['department'] ? 1 : 0 )
	+ count( $state['sizes'] )
	+ count( $state['colors'] )
	+ ( $state['sale'] ? 1 : 0 )
	+ ( ( ( $state['min'] && $state['min'] > $bounds['min'] ) || ( $state['max'] && $state['max'] < $bounds['max'] ) ) ? 1 : 0 )
	+ ( '' !== $state['search'] ? 1 : 0 );

$size_names = array();
foreach ( stylist_size_terms() as $size_term ) {
	$size_names[ $size_term->slug ] = $size_term->name;
}

$color_names = array();
foreach ( stylist_color_terms() as $color_term ) {
	$color_names[ $color_term['slug'] ] = $color_term['name'];
}
?>
<div class="bg-ivory">
	<div class="border-b border-line">
		<div class="shell py-9 lg:py-14">
			<nav aria-label="مسیر صفحه" class="text-[10px] uppercase tracking-wide3 text-ink/40">
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="transition-colors hover:text-ink">خانه</a>
				<span class="mx-2">/</span>
				<span class="text-ink/70"><?php echo esc_html( $state['sale'] ? 'حراج' : ( '' !== $department_label ? $department_label : 'همهٔ محصولات' ) ); ?></span>
			</nav>

			<div class="mt-4 flex flex-wrap items-end justify-between gap-4">
				<div>
					<p class="eyebrow">فروشگاه</p>
					<h1 class="mt-2 font-display text-[clamp(2rem,4vw,3.2rem)] font-extrabold uppercase leading-none tracking-tight"><?php echo esc_html( $heading ); ?></h1>
					<p class="mt-3 max-w-md text-[13px] leading-relaxed text-ink/55">
						<?php echo esc_html( $state['sale'] ? 'تخفیف‌های پایانی روی رنگ‌های آرشیوی و آخرین سایزها.' : 'قطعه‌هایی سنجیده از الیاف طبیعی — دوخته‌شده برای سال‌ها، نه یک فصل.' ); ?>
					</p>
				</div>
			</div>
		</div>
	</div>

	<div class="shell grid gap-10 py-8 lg:grid-cols-[240px_1fr] lg:gap-12 lg:py-12">
		<form id="shop-filters-form" method="get" action="<?php echo esc_url( $archive_url ); ?>" class="contents lg:block">
			<?php if ( '' !== $state['search'] ) : ?>
				<input type="hidden" name="s" value="<?php echo esc_attr( $state['search'] ); ?>" />
			<?php endif; ?>

			<?php
			get_template_part(
				'template-parts/shop/filters',
				null,
				array(
					'state'        => $state,
					'bounds'       => $bounds,
					'active_count' => $active_count,
				)
			);
			?>
		</form>

		<div>
			<div class="mb-6 flex flex-wrap items-center justify-between gap-3 border-b border-line pb-4">
				<div class="flex flex-wrap items-center gap-3">
					<button
						type="button"
						data-filter-toggle
						aria-expanded="false"
						aria-controls="shop-filters"
						class="inline-flex items-center gap-2 border border-line px-3 py-2 text-[10px] uppercase tracking-wide2 transition-colors hover:border-ink lg:hidden"
					>
						<?php stylist_the_icon( 'filter', 14 ); ?>
						فیلترها
						<?php if ( $active_count ) : ?>
							<span class="text-coral">(<?php echo esc_html( stylist_num( $active_count ) ); ?>)</span>
						<?php endif; ?>
					</button>

					<p class="text-[11px] uppercase tracking-wide3 text-ink/45"><?php echo esc_html( stylist_num( $total ) ); ?> محصول</p>
				</div>

				<div class="ms-auto flex items-center gap-2">
					<label for="shop-sort" class="hidden text-[10px] uppercase tracking-wide3 text-ink/45 sm:block">مرتب‌سازی بر اساس</label>
					<div class="relative">
						<select
							id="shop-sort"
							name="sort"
							form="shop-filters-form"
							data-auto-submit
							class="appearance-none border border-line bg-ivory py-2 ps-3 pe-8 text-[11px] uppercase tracking-wide3 outline-none transition-colors hover:border-ink focus:border-ink"
						>
							<?php foreach ( $sort_options as $sort_slug => $sort_label ) : ?>
								<option value="<?php echo esc_attr( $sort_slug ); ?>" <?php selected( $state['sort'], $sort_slug ); ?>><?php echo esc_html( $sort_label ); ?></option>
							<?php endforeach; ?>
						</select>
						<?php stylist_the_icon( 'chevron-down', 13, 'pointer-events-none absolute end-2.5 top-1/2 -translate-y-1/2 text-ink/50' ); ?>
					</div>

					<button type="submit" form="shop-filters-form" class="border border-line px-3 py-2 text-[10px] uppercase tracking-wide2 transition-colors hover:border-ink lg:hidden">اعمال</button>
				</div>
			</div>

			<?php if ( '' !== $state['search'] || $state['sizes'] || $state['colors'] ) : ?>
				<div class="mb-5 flex flex-wrap items-center gap-2">
					<?php if ( '' !== $state['search'] ) : ?>
						<?php
						$remove_args = $preserved;
						unset( $remove_args['s'] );
						?>
						<a href="<?php echo esc_url( stylist_shop_url( $remove_args ) ); ?>" class="chip border-ink bg-ink text-ivory">
							«<?php echo esc_html( $state['search'] ); ?>»
							<?php stylist_the_icon( 'x', 11 ); ?>
						</a>
					<?php endif; ?>

					<?php foreach ( $state['sizes'] as $size_slug ) : ?>
						<?php
						$remove_args         = $preserved;
						$remaining_sizes     = array_values( array_diff( $state['sizes'], array( $size_slug ) ) );
						$remove_args['size'] = $remaining_sizes;

						if ( ! $remaining_sizes ) {
							unset( $remove_args['size'] );
						}
						?>
						<a href="<?php echo esc_url( stylist_shop_url( $remove_args ) ); ?>" class="chip border-ink bg-ink text-ivory">
							سایز <?php echo esc_html( stylist_num( isset( $size_names[ $size_slug ] ) ? $size_names[ $size_slug ] : $size_slug ) ); ?>
							<?php stylist_the_icon( 'x', 11 ); ?>
						</a>
					<?php endforeach; ?>

					<?php foreach ( $state['colors'] as $color_slug ) : ?>
						<?php
						$remove_args          = $preserved;
						$remaining_colors     = array_values( array_diff( $state['colors'], array( $color_slug ) ) );
						$remove_args['color'] = $remaining_colors;

						if ( ! $remaining_colors ) {
							unset( $remove_args['color'] );
						}
						?>
						<a href="<?php echo esc_url( stylist_shop_url( $remove_args ) ); ?>" class="chip border-ink bg-ink text-ivory">
							<?php echo esc_html( isset( $color_names[ $color_slug ] ) ? $color_names[ $color_slug ] : $color_slug ); ?>
							<?php stylist_the_icon( 'x', 11 ); ?>
						</a>
					<?php endforeach; ?>
				</div>
			<?php endif; ?>

			<?php if ( $query->have_posts() ) : ?>
				<div class="grid grid-cols-2 gap-x-4 gap-y-9 sm:gap-x-5 md:grid-cols-3 lg:gap-x-6 lg:gap-y-12">
					<?php
					while ( $query->have_posts() ) :
						$query->the_post();

						$product = stylist_product( get_the_ID() );

						if ( $product ) {
							get_template_part( 'template-parts/product/card', null, array( 'product' => $product ) );
						}
					endwhile;

					wp_reset_postdata();
					?>
				</div>
			<?php else : ?>
				<div class="border border-line px-6 py-20 text-center">
					<p class="font-serif text-2xl">هیچ محصولی با این فیلترها پیدا نشد</p>
					<p class="mx-auto mt-3 max-w-sm text-sm text-ink/55">محدودهٔ قیمت را بازتر کنید یا یکی از سایزها را بردارید — کالکشن عمداً کوچک است.</p>
					<a href="<?php echo esc_url( stylist_shop_url() ); ?>" class="btn-dark mt-6">پاک کردن فیلترها</a>
				</div>
			<?php endif; ?>

			<?php if ( $query->max_num_pages > 1 ) : ?>
				<nav class="mt-14 flex justify-center gap-2" aria-label="صفحه‌بندی محصولات">
					<?php
					$page_links = paginate_links(
						array(
							'total'     => $query->max_num_pages,
							'current'   => $state['paged'],
							'base'      => str_replace( 999999999, '%#%', esc_url( add_query_arg( 'paged', 999999999 ) ) ),
							'format'    => '',
							'type'      => 'array',
							'prev_text' => 'قبلی',
							'next_text' => 'بعدی',
						)
					);

					foreach ( (array) $page_links as $page_link ) {
						$page_link = str_replace( 'page-numbers current', 'flex h-9 min-w-9 items-center justify-center border border-ink bg-ink px-2 text-[11px] text-ivory', $page_link );
						$page_link = str_replace( 'page-numbers dots', 'flex h-9 items-center justify-center px-1 text-[11px] text-ink/40', $page_link );
						$page_link = str_replace( 'page-numbers', 'flex h-9 min-w-9 items-center justify-center border border-line px-2 text-[11px] tracking-wide3 text-ink transition-colors hover:border-ink', $page_link );

						echo wp_kses_post( $page_link );
					}
					?>
				</nav>
			<?php endif; ?>
		</div>
	</div>
</div>
<?php
get_footer();
