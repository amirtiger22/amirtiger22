<?php
/**
 * Single product template.
 *
 * Port of src/pages/ProductDetail.tsx: breadcrumb, two-column layout with the
 * gallery on one side and the purchase panel on the other, trust list, native
 * <details> accordions and a related-products grid.
 *
 * @package Stylist
 */

$product = stylist_product( get_the_ID() );

get_header();

if ( ! $product ) :
	?>
	<div class="bg-ivory">
		<div class="shell py-24 text-center">
			<p class="eyebrow"><?php echo esc_html( stylist_num( 404 ) ); ?></p>
			<h1 class="section-title mt-3">محصول مورد نظر پیدا نشد.</h1>
			<a href="<?php echo esc_url( stylist_shop_url() ); ?>" class="btn-dark mt-8">بازگشت به فروشگاه</a>
		</div>
	</div>
	<?php
	get_footer();
	return;
endif;

$stylist_colors      = ! empty( $product['colors'] ) && is_array( $product['colors'] ) ? $product['colors'] : array();
$stylist_sizes       = ! empty( $product['sizes'] ) && is_array( $product['sizes'] ) ? $product['sizes'] : array();
$stylist_related     = stylist_related_products( $product, 4 );
$stylist_department  = stylist_shop_url( $product['department'] ? array( 'department' => $product['department'] ) : array() );
$stylist_redirect    = home_url( add_query_arg( array() ) );
$stylist_size_error  = isset( $_GET['size_error'] ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- read-only flag.
$stylist_description = $product['description'] ? $product['description'] : ( $product['excerpt'] ? '<p>' . esc_html( $product['excerpt'] ) . '</p>' : '' );

$stylist_accordions = array(
	array(
		'title' => 'جزئیات و ترکیب',
		'body'  => 'هر قطعه در تعداد محدود و از الیاف طبیعی قابل‌ردیابی برش خورده است. ترکیب کامل، محل تولید و دستور نگهداری در همین صفحه آمده است — اگر به اندازه‌ها نیاز دارید، راهنمای سایز جدول کامل را در اختیارتان می‌گذارد.',
	),
	array(
		'title' => 'ارسال و مرجوعی',
		'body'  => 'ارسال رایگان برای سفارش‌های بالای ۲ میلیون تومان، با تحویل تا ۲۴ ساعت. مرجوعی تا ۳۰ روز رایگان است، به شرط استفاده‌نشدن و همراه با برچسب‌ها.',
	),
	array(
		'title' => 'نگهداری و تعمیر',
		'body'  => 'بافت‌ها را تاشده نگه دارید، هرگز آویزان نکنید. تعمیر پوشاک بیرونی و محصولات چرمی برای تمام عمر قطعه انجام می‌شود — با استودیو در تماس باشید تا هماهنگ کنیم.',
	),
);
?>
<div class="bg-ivory">
	<div class="shell pt-6">
		<nav aria-label="مسیر صفحه" class="text-[10px] uppercase tracking-wide3 text-ink/40">
			<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="transition-colors hover:text-ink">خانه</a>
			<span class="mx-2">/</span>
			<a href="<?php echo esc_url( $stylist_department ); ?>" class="transition-colors hover:text-ink"><?php echo esc_html( $product['department_label'] ? $product['department_label'] : 'فروشگاه' ); ?></a>
			<span class="mx-2">/</span>
			<span class="text-ink/70"><?php echo esc_html( $product['name'] ); ?></span>
		</nav>
	</div>

	<div class="shell grid gap-10 pb-16 pt-6 lg:grid lg:grid-cols-2 lg:gap-16 lg:pb-24 lg:pt-8">
		<div>
			<?php
			get_template_part(
				'template-parts/product/gallery',
				null,
				array( 'product' => $product )
			);
			?>
		</div>

		<div class="lg:sticky lg:top-24 lg:self-start">
			<?php if ( $product['type_label'] ) : ?>
				<p class="eyebrow"><?php echo esc_html( $product['type_label'] ); ?></p>
			<?php endif; ?>

			<h1 class="mt-3 font-display text-[clamp(1.7rem,3vw,2.6rem)] font-extrabold uppercase leading-[1.05] tracking-tight"><?php echo esc_html( $product['name'] ); ?></h1>

			<div class="mt-4 flex flex-wrap items-center gap-3">
				<span class="text-lg <?php echo $product['discount'] > 0 ? 'text-coral' : ''; ?>"><?php echo esc_html( stylist_money( $product['price'] ) ); ?></span>
				<?php if ( $product['compare_at'] ) : ?>
					<span class="text-sm text-ink/35 line-through"><?php echo esc_html( stylist_money( $product['compare_at'] ) ); ?></span>
				<?php endif; ?>
				<span class="flex items-center gap-1.5 text-[10px] uppercase tracking-wide3 text-ink/45">
					<span aria-hidden="true" class="h-1.5 w-1.5 rounded-full <?php echo $product['in_stock'] ? 'bg-green-600' : 'bg-coral'; ?>"></span>
					<?php echo $product['in_stock'] ? 'موجود' : 'ناموجود'; ?>
				</span>
			</div>

			<form method="post" action="" class="mt-7">
				<?php stylist_cart_nonce_field(); ?>
				<input type="hidden" name="stylist_action" value="add" />
				<input type="hidden" name="product" value="<?php echo esc_attr( $product['id'] ); ?>" />
				<input type="hidden" name="redirect" value="<?php echo esc_url( $stylist_redirect ); ?>" />

				<?php if ( $stylist_colors ) : ?>
					<div>
						<div class="flex items-center justify-between">
							<p class="text-[10px] font-semibold uppercase tracking-wide2 text-ink/50">رنگ</p>
						</div>
						<div class="mt-3 flex flex-wrap gap-2.5">
							<?php foreach ( $stylist_colors as $index => $color ) : ?>
								<?php $hex = ! empty( $color['hex'] ) ? $color['hex'] : '#222222'; ?>
								<label class="flex cursor-pointer items-center gap-2 border border-line bg-white px-2.5 py-1.5 transition-colors hover:border-ink/50 focus-within:ring-1 focus-within:ring-ink">
									<input
										type="radio"
										name="color"
										value="<?php echo esc_attr( $color['name'] ); ?>"
										class="peer sr-only"
										<?php checked( 0, $index ); ?>
									/>
									<span aria-hidden="true" class="h-4 w-4 shrink-0 rounded-full ring-1 ring-inset ring-ink/15 peer-checked:ring-2 peer-checked:ring-ink" style="background-color: <?php echo esc_attr( $hex ); ?>"></span>
									<span class="text-[11px] tracking-wide3 text-ink/60 peer-checked:text-ink"><?php echo esc_html( $color['name'] ); ?></span>
								</label>
							<?php endforeach; ?>
						</div>
					</div>
				<?php endif; ?>

				<?php if ( $stylist_sizes ) : ?>
					<div class="mt-7">
						<div class="flex items-center justify-between">
							<p class="text-[10px] font-semibold uppercase tracking-wide2 text-ink/50">سایز</p>
							<a href="<?php echo esc_url( stylist_page_url( 'size-guide' ) ); ?>" class="text-[10px] uppercase tracking-wide3 text-ink/45 underline underline-offset-4 hover:text-ink">راهنمای سایز</a>
						</div>
						<div class="mt-3 flex flex-wrap gap-2">
							<?php foreach ( $stylist_sizes as $size ) : ?>
								<label class="cursor-pointer">
									<input type="radio" name="size" value="<?php echo esc_attr( $size ); ?>" class="peer sr-only" required />
									<span class="flex min-w-11 items-center justify-center border border-line px-3 py-2.5 text-[11px] uppercase tracking-wide3 text-ink/70 transition-colors hover:border-ink/50 peer-checked:border-ink peer-checked:bg-ink peer-checked:text-ivory"><?php echo esc_html( stylist_num( $size ) ); ?></span>
								</label>
							<?php endforeach; ?>
						</div>
						<?php if ( $stylist_size_error ) : ?>
							<p class="mt-2 text-[11px] text-coral">لطفاً یک سایز انتخاب کنید.</p>
						<?php endif; ?>
					</div>
				<?php endif; ?>

				<div class="mt-7 flex flex-col gap-2 sm:flex-row">
					<div class="flex h-12 items-center justify-between border border-ink/20 px-1 sm:w-32" data-qty>
						<button type="button" data-qty-step="-1" data-qty-target="#qty" aria-label="کاهش تعداد" class="flex h-10 w-9 items-center justify-center text-ink/60 hover:text-ink">
							<?php stylist_the_icon( 'minus', 14 ); ?>
						</button>
						<input
							type="text"
							id="qty"
							name="qty"
							value="1"
							inputmode="numeric"
							readonly
							aria-label="تعداد"
							class="w-10 border-0 bg-transparent p-0 text-center text-sm text-ink focus:outline-none"
						/>
						<button type="button" data-qty-step="1" data-qty-target="#qty" aria-label="افزایش تعداد" class="flex h-10 w-9 items-center justify-center text-ink/60 hover:text-ink">
							<?php stylist_the_icon( 'plus', 14 ); ?>
						</button>
					</div>

					<button type="submit" class="btn-dark h-12 flex-1 justify-center" <?php disabled( ! $product['in_stock'] ); ?>>
						<?php echo $product['in_stock'] ? 'افزودن به سبد' : 'ناموجود'; ?>
					</button>

					<button
						type="button"
						data-wishlist-toggle="<?php echo esc_attr( $product['id'] ); ?>"
						aria-label="افزودن <?php echo esc_attr( $product['name'] ); ?> به علاقه‌مندی‌ها"
						aria-pressed="false"
						class="flex h-12 w-12 shrink-0 items-center justify-center border border-ink/20 transition-colors hover:border-ink"
					>
						<?php stylist_the_icon( 'heart', 17, 'heart-icon' ); ?>
					</button>
				</div>
			</form>

			<ul class="mt-7 grid gap-2.5 border-y border-line py-5 text-[11px] text-ink/60 sm:grid-cols-2">
				<li class="flex items-center gap-2">
					<?php stylist_the_icon( 'truck', 15 ); ?>
					ارسال رایگان بالای ۲ میلیون تومان
				</li>
				<li class="flex items-center gap-2">
					<?php stylist_the_icon( 'refresh', 15 ); ?>
					مرجوعی تا ۳۰ روز
				</li>
				<li class="flex items-center gap-2">
					<?php stylist_the_icon( 'shield', 15 ); ?>
					پرداخت امن
				</li>
				<li class="flex items-center gap-2">
					<span aria-hidden="true" class="text-gold">◆</span>
					تولید در تعداد محدود
				</li>
			</ul>

			<div class="mt-2">
				<details class="group border-b border-line" open>
					<summary class="flex cursor-pointer list-none items-center justify-between py-4 text-start text-[11px] font-semibold uppercase tracking-wide2">
						توضیحات
						<span class="transition-transform duration-300 group-open:rotate-180"><?php stylist_the_icon( 'chevron-down', 15 ); ?></span>
					</summary>
					<div class="pb-5">
						<div class="text-[13px] leading-relaxed text-ink/60"><?php echo wp_kses_post( $stylist_description ? $stylist_description : 'توضیحی برای این قطعه ثبت نشده است.' ); ?></div>
					</div>
				</details>

				<?php foreach ( $stylist_accordions as $index => $accordion ) : ?>
					<details class="group border-b border-line">
						<summary class="flex cursor-pointer list-none items-center justify-between py-4 text-start text-[11px] font-semibold uppercase tracking-wide2">
							<?php echo esc_html( $accordion['title'] ); ?>
							<span class="transition-transform duration-300 group-open:rotate-180"><?php stylist_the_icon( 'chevron-down', 15 ); ?></span>
						</summary>
						<div class="pb-5">
							<p class="text-[13px] leading-relaxed text-ink/60"><?php echo esc_html( $accordion['body'] ); ?></p>
							<?php if ( 0 === $index && ! empty( $product['details'] ) ) : ?>
								<ul class="mt-3 space-y-1.5">
									<?php foreach ( $product['details'] as $detail ) : ?>
										<li class="flex gap-2 text-[12px] text-ink/60">
											<span aria-hidden="true" class="text-gold">—</span>
											<?php echo esc_html( $detail ); ?>
										</li>
									<?php endforeach; ?>
								</ul>
							<?php endif; ?>
						</div>
					</details>
				<?php endforeach; ?>
			</div>
		</div>
	</div>

	<?php if ( $stylist_related ) : ?>
		<section class="border-t border-line py-16 lg:py-20" aria-labelledby="related-heading">
			<div class="shell">
				<div class="flex flex-wrap items-end justify-between gap-4">
					<h2 id="related-heading" class="section-title">شاید این‌ها را هم دوست داشته باشید</h2>
					<a href="<?php echo esc_url( $stylist_department ); ?>" class="link-arrow group pb-1">
						فروشگاه <?php echo esc_html( $product['department_label'] ? $product['department_label'] : 'استایلیست' ); ?>
						<?php stylist_the_icon( 'arrow-left', 14, 'transition-transform duration-300 group-hover:-translate-x-1' ); ?>
					</a>
				</div>
				<div class="mt-8 grid grid-cols-2 gap-x-4 gap-y-9 sm:gap-x-5 md:grid-cols-3 lg:grid-cols-4 lg:gap-x-6 lg:gap-y-12">
					<?php foreach ( $stylist_related as $stylist_item ) : ?>
						<?php
						get_template_part(
							'template-parts/product/card',
							null,
							array( 'product' => $stylist_item )
						);
						?>
					<?php endforeach; ?>
				</div>
			</div>
		</section>
	<?php endif; ?>
</div>
<?php
get_footer();
