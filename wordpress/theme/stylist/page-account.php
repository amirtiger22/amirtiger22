<?php
/**
 * Account page (/account/).
 *
 * Mirrors src/pages/Account.tsx: a hero with the remembered customer, the
 * order history with expandable item lists and the account details block.
 * Orders are tied to the email remembered at checkout.
 *
 * @package Stylist
 */

get_header();

$stylist_customer    = stylist_current_customer();
$stylist_orders      = $stylist_customer['email'] ? stylist_orders_for_email( $stylist_customer['email'] ) : array();
$stylist_statuses    = stylist_order_statuses();
$stylist_name        = $stylist_customer['name'] ? $stylist_customer['name'] : 'مهمان';
$stylist_order_count = count( $stylist_orders );
$stylist_is_admin    = current_user_can( 'manage_options' );
?>

<div class="bg-ivory">
	<div class="shell py-10 lg:py-16">
		<header class="border-b border-line pb-6">
			<p class="eyebrow">حساب کاربری</p>
			<h1 class="mt-3 font-display text-[clamp(1.8rem,3.4vw,2.6rem)] font-extrabold uppercase leading-none tracking-tight">
				حساب من
			</h1>
			<p class="mt-3 max-w-lg text-[12px] leading-relaxed text-ink/50">
				این بخش آزمایشی است. سفارش‌هایی که در این مرورگر ثبت می‌کنید اینجا نمایش داده می‌شوند؛ هیچ اطلاعات
				شخصی به سروری ارسال نمی‌شود.
			</p>

			<div class="mt-6 flex flex-wrap items-center gap-x-6 gap-y-2 border border-line bg-mist/40 px-5 py-4">
				<div>
					<p class="text-[10px] font-semibold uppercase tracking-wide2 text-ink/45">خوش آمدید</p>
					<p class="mt-1 font-serif text-xl"><?php echo esc_html( $stylist_name ); ?></p>
				</div>
				<div class="min-w-0">
					<p class="text-[10px] font-semibold uppercase tracking-wide2 text-ink/45">ایمیل</p>
					<p class="mt-1 truncate text-[13px] text-ink/60">
						<?php if ( $stylist_customer['email'] ) : ?>
							<?php echo esc_html( $stylist_customer['email'] ); ?>
						<?php else : ?>
							هنوز خریدی با ایمیل ثبت نشده است
						<?php endif; ?>
					</p>
				</div>
			</div>
		</header>

		<div class="grid gap-10 pt-8 lg:grid-cols-[220px_1fr] lg:gap-16">
			<nav aria-label="بخش‌های حساب">
				<ul class="flex gap-2 overflow-x-auto lg:flex-col lg:gap-0">
					<li class="shrink-0">
						<a href="#orders" class="block w-full border-b border-line px-1 py-3 text-start text-[11px] uppercase tracking-wide2 text-ink transition-colors hover:text-ink">
							سفارش‌های من
							<?php if ( $stylist_order_count ) : ?>
								<span class="ms-1 text-gold">(<?php echo esc_html( stylist_num( $stylist_order_count ) ); ?>)</span>
							<?php endif; ?>
						</a>
					</li>
					<li class="shrink-0">
						<a href="#details" class="block w-full border-b border-line px-1 py-3 text-start text-[11px] uppercase tracking-wide2 text-ink/40 transition-colors hover:text-ink">
							اطلاعات حساب
						</a>
					</li>
					<li class="shrink-0">
						<a href="<?php echo esc_url( stylist_page_url( 'wishlist' ) ); ?>" class="block w-full border-b border-line px-1 py-3 text-start text-[11px] uppercase tracking-wide2 text-ink/40 transition-colors hover:text-ink">
							علاقه‌مندی‌ها
						</a>
					</li>
				</ul>
			</nav>

			<div>
				<section id="orders" aria-labelledby="account-orders-heading" class="scroll-mt-24">
					<h2 id="account-orders-heading" class="font-serif text-3xl">سفارش‌های من</h2>

					<?php if ( ! $stylist_orders ) : ?>
						<div class="mt-6 border border-line p-8 text-center">
							<?php stylist_the_icon( 'package', 22, 'mx-auto text-ink/30' ); ?>
							<p class="mt-4 text-sm text-ink/55">
								هنوز سفارشی ثبت نکرده‌اید. اولین سفارش شما اینجا نمایش داده می‌شود.
							</p>
							<a href="<?php echo esc_url( stylist_shop_url() ); ?>" class="btn-dark mt-6">
								خرید از کالکشن
								<?php stylist_the_icon( 'arrow-left', 15 ); ?>
							</a>
						</div>
					<?php else : ?>
						<ul class="mt-6 space-y-4">
							<?php
							foreach ( $stylist_orders as $stylist_order ) :
								$stylist_status = isset( $stylist_statuses[ $stylist_order['status'] ] )
									? $stylist_statuses[ $stylist_order['status'] ]
									: $stylist_order['status'];

								$stylist_qty = 0;

								foreach ( $stylist_order['items'] as $stylist_line ) {
									$stylist_qty += isset( $stylist_line['qty'] ) ? (int) $stylist_line['qty'] : 0;
								}
								?>
								<li class="border border-line">
									<details class="group">
										<summary class="flex cursor-pointer list-none flex-wrap items-center justify-between gap-3 border-b border-line bg-mist/50 px-5 py-3">
											<div>
												<p class="text-[11px] font-semibold uppercase tracking-wide2"><?php echo esc_html( $stylist_order['number'] ); ?></p>
												<p class="mt-0.5 text-[10px] uppercase tracking-wide3 text-ink/45">
													<?php echo esc_html( stylist_date( $stylist_order['created_at'] ) ); ?> ·
													<?php echo esc_html( stylist_num( $stylist_qty ) ); ?> کالا
												</p>
											</div>
											<div class="flex items-center gap-4 text-end">
												<div>
													<p class="text-[13px]"><?php echo esc_html( stylist_money( $stylist_order['total'] ) ); ?></p>
													<p class="text-[10px] uppercase tracking-wide3 text-green-700"><?php echo esc_html( $stylist_status ); ?></p>
												</div>
												<?php stylist_the_icon( 'chevron-down', 15, 'shrink-0 text-ink/40 transition-transform duration-300 group-open:rotate-180' ); ?>
											</div>
										</summary>

										<ul class="divide-y divide-line px-5">
											<?php foreach ( $stylist_order['items'] as $stylist_line ) : ?>
												<li class="flex items-center justify-between gap-4 py-3">
													<div class="min-w-0 flex-1">
														<p class="truncate text-[12px] font-semibold uppercase tracking-wide3"><?php echo esc_html( $stylist_line['name'] ); ?></p>
														<p class="text-[10px] tracking-wide3 text-ink/45">
															<?php echo esc_html( isset( $stylist_line['color'] ) ? $stylist_line['color'] : '' ); ?> ·
															<?php echo esc_html( isset( $stylist_line['size'] ) ? $stylist_line['size'] : '' ); ?> ·
															تعداد <?php echo esc_html( stylist_num( isset( $stylist_line['qty'] ) ? $stylist_line['qty'] : 0 ) ); ?>
														</p>
													</div>
													<span class="shrink-0 text-[12px] text-ink/60"><?php echo esc_html( stylist_money( isset( $stylist_line['line_total'] ) ? $stylist_line['line_total'] : 0 ) ); ?></span>
												</li>
											<?php endforeach; ?>
										</ul>

										<dl class="mt-4 space-y-1.5 border-t border-line px-5 pb-4 pt-3 text-[12px] text-ink/60">
											<div class="flex items-center justify-between gap-3">
												<dt>جمع کالاها</dt>
												<dd><?php echo esc_html( stylist_money( $stylist_order['subtotal'] ) ); ?></dd>
											</div>
											<?php if ( ! empty( $stylist_order['discount'] ) ) : ?>
												<div class="flex items-center justify-between gap-3 text-coral">
													<dt>
														تخفیف
														<?php if ( ! empty( $stylist_order['coupon'] ) ) : ?>
															(<?php echo esc_html( $stylist_order['coupon'] ); ?>)
														<?php endif; ?>
													</dt>
													<dd><?php echo esc_html( stylist_money( $stylist_order['discount'] ) ); ?></dd>
												</div>
											<?php endif; ?>
											<div class="flex items-center justify-between gap-3">
												<dt>هزینهٔ ارسال</dt>
												<dd><?php echo esc_html( $stylist_order['shipping'] ? stylist_money( $stylist_order['shipping'] ) : 'رایگان' ); ?></dd>
											</div>
											<div class="flex items-center justify-between gap-3 pt-1.5 text-[13px] text-ink">
												<dt>مبلغ نهایی</dt>
												<dd><?php echo esc_html( stylist_money( $stylist_order['total'] ) ); ?></dd>
											</div>
										</dl>
									</details>
								</li>
							<?php endforeach; ?>
						</ul>
					<?php endif; ?>
				</section>

				<section id="details" aria-labelledby="account-details-heading" class="mt-14 scroll-mt-24 border-t border-line pt-8">
					<h2 id="account-details-heading" class="font-serif text-3xl">اطلاعات حساب</h2>

					<dl class="mt-6 grid max-w-md gap-3">
						<div class="border border-line p-4">
							<dt class="text-[10px] font-semibold uppercase tracking-wide2 text-ink/45">نام و نام خانوادگی</dt>
							<dd class="mt-1 text-sm"><?php echo esc_html( $stylist_customer['name'] ? $stylist_customer['name'] : '—' ); ?></dd>
						</div>
						<div class="border border-line p-4">
							<dt class="text-[10px] font-semibold uppercase tracking-wide2 text-ink/45">ایمیل</dt>
							<dd class="mt-1 truncate text-sm"><?php echo esc_html( $stylist_customer['email'] ? $stylist_customer['email'] : '—' ); ?></dd>
						</div>
					</dl>

					<p class="mt-5 max-w-md text-[12px] leading-relaxed text-ink/50">
						این حساب نمایشی است و ثبت‌نام یا رمز عبوری ندارد: سفارش‌ها به ایمیل و مرورگری که با آن
						خرید کرده‌اید گره خورده‌اند. برای دیدن سفارش‌های دیگر، با همان ایمیل یک خرید آزمایشی ثبت کنید.
					</p>

					<div class="mt-6 flex flex-wrap items-center gap-3">
						<a href="<?php echo esc_url( stylist_shop_url() ); ?>" class="btn-dark">
							شروع خرید
							<?php stylist_the_icon( 'arrow-left', 15 ); ?>
						</a>
						<a href="<?php echo esc_url( stylist_page_url( 'wishlist' ) ); ?>" class="btn-outline">
							علاقه‌مندی‌ها
						</a>
					</div>
				</section>

				<?php if ( $stylist_is_admin ) : ?>
					<section aria-labelledby="account-admin-heading" class="mt-14 border border-line bg-mist/40 p-6">
						<p class="eyebrow">مدیریت فروشگاه</p>
						<h2 id="account-admin-heading" class="mt-2 font-serif text-2xl">ابزارهای مدیر</h2>
						<p class="mt-2 max-w-md text-[12px] leading-relaxed text-ink/50">
							محصولات، سفارش‌ها و داده‌های نمونه از پیشخوان وردپرس مدیریت می‌شوند.
						</p>

						<ul class="mt-5 grid gap-3 sm:grid-cols-3">
							<li>
								<a href="<?php echo esc_url( admin_url( 'edit.php?post_type=product' ) ); ?>" class="block h-full border border-line bg-ivory p-4 text-[11px] uppercase tracking-wide2 transition-colors hover:border-ink hover:bg-ink hover:text-ivory">
									محصولات
									<span class="mt-1 block text-[10px] normal-case tracking-wide3 opacity-60">افزودن و ویرایش قطعه‌ها</span>
								</a>
							</li>
							<li>
								<a href="<?php echo esc_url( admin_url( 'edit.php?post_type=stylist_order' ) ); ?>" class="block h-full border border-line bg-ivory p-4 text-[11px] uppercase tracking-wide2 transition-colors hover:border-ink hover:bg-ink hover:text-ivory">
									سفارش‌ها
									<span class="mt-1 block text-[10px] normal-case tracking-wide3 opacity-60">پیگیری و تغییر وضعیت</span>
								</a>
							</li>
							<li>
								<a href="<?php echo esc_url( admin_url( 'tools.php?page=stylist-seed' ) ); ?>" class="block h-full border border-line bg-ivory p-4 text-[11px] uppercase tracking-wide2 transition-colors hover:border-ink hover:bg-ink hover:text-ivory">
									تنظیمات فروشگاه
									<span class="mt-1 block text-[10px] normal-case tracking-wide3 opacity-60">بارگذاری دادهٔ نمونه</span>
								</a>
							</li>
						</ul>
					</section>
				<?php endif; ?>

				<div class="mt-14 border-t border-line pt-6 text-[10px] uppercase tracking-wide2 text-ink/40">
					<a href="<?php echo esc_url( wp_login_url( stylist_page_url( 'account' ) ) ); ?>" class="underline underline-offset-4 transition-colors hover:text-ink">
						ورود مدیر
					</a>
				</div>
			</div>
		</div>
	</div>
</div>

<?php
get_footer();
