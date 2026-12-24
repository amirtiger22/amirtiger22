<?php
/**
 * Checkout page (/checkout/).
 *
 * Adapted from src/pages/Checkout.tsx: a single server-validated form (shipping
 * details, address, note, demo payment method), the order summary rail, the
 * empty-bag state and the order confirmation view that replaces the form once
 * stylist_checkout_confirmation() returns an order.
 *
 * @package Stylist
 */

get_header();

$totals       = stylist_cart_totals();
$confirmation = stylist_checkout_confirmation();
$state        = &stylist_checkout_state();
$errors       = isset( $state['errors'] ) ? $state['errors'] : array();
$values       = isset( $state['values'] ) ? $state['values'] : array();

/**
 * Submitted value for a checkout field.
 *
 * @param string $key Field name.
 * @return string
 */
$value = static function ( $key ) use ( $values ) {
	return isset( $values[ $key ] ) ? (string) $values[ $key ] : '';
};

/**
 * Validation message for a checkout field.
 *
 * @param string $key Field name.
 * @return string
 */
$error = static function ( $key ) use ( $errors ) {
	return isset( $errors[ $key ] ) ? (string) $errors[ $key ] : '';
};

/**
 * Input classes, coral border when the field failed validation.
 *
 * @param string $key Field name.
 * @return string
 */
$field_class = static function ( $key ) use ( $errors ) {
	return isset( $errors[ $key ] )
		? 'h-11 w-full border border-coral bg-ivory px-3 text-sm text-ink outline-none transition-colors'
		: 'h-11 w-full border border-line bg-ivory px-3 text-sm text-ink outline-none transition-colors focus:border-ink';
};
?>
<div class="bg-ivory">
	<?php if ( $confirmation ) : ?>
		<?php
		$customer      = isset( $confirmation['customer'] ) && is_array( $confirmation['customer'] ) ? $confirmation['customer'] : array();
		$first_name    = isset( $customer['first_name'] ) ? (string) $customer['first_name'] : '';
		$last_name     = isset( $customer['last_name'] ) ? (string) $customer['last_name'] : '';
		$order_items   = isset( $confirmation['items'] ) && is_array( $confirmation['items'] ) ? $confirmation['items'] : array();
		$order_number  = isset( $confirmation['number'] ) ? (string) $confirmation['number'] : '';
		$order_email   = isset( $confirmation['email'] ) ? (string) $confirmation['email'] : ( isset( $customer['email'] ) ? (string) $customer['email'] : '' );
		$order_coupon  = isset( $confirmation['coupon'] ) ? (string) $confirmation['coupon'] : '';
		$status_labels = stylist_order_statuses();
		$status_label  = isset( $confirmation['status'], $status_labels[ $confirmation['status'] ] ) ? $status_labels[ $confirmation['status'] ] : '';
		?>
		<div class="shell max-w-2xl py-16 lg:py-24">
			<div class="text-center">
				<span class="mx-auto flex h-14 w-14 items-center justify-center rounded-full bg-ink text-ivory">
					<?php stylist_the_icon( 'check', 24 ); ?>
				</span>
				<p class="eyebrow mt-6">سفارش ثبت شد</p>
				<h1 class="mt-4 font-serif text-[clamp(2rem,5vw,3.4rem)] font-medium leading-none">
					سپاس از شما، <?php echo esc_html( $first_name ? $first_name : 'دوست عزیز' ); ?>.
				</h1>
				<p class="mx-auto mt-4 max-w-md text-sm leading-relaxed text-ink/55">
					سفارش <span class="text-ink"><?php echo esc_html( $order_number ); ?></span> ثبت شد و ظرف ۲۴ ساعت ارسال می‌شود.
					<?php if ( $order_email ) : ?>
						رسید سفارش برای <?php echo esc_html( $order_email ); ?> آماده شده است.
					<?php endif; ?>
				</p>
			</div>

			<div class="mt-8 border border-line p-6 text-start">
				<div class="flex items-center justify-between gap-3 border-b border-line pb-3">
					<h2 class="text-[11px] font-semibold uppercase tracking-luxe">جزئیات سفارش</h2>
					<?php if ( $status_label ) : ?>
						<span class="bg-sand px-2 py-1 text-[10px] tracking-wide2 text-ink/70"><?php echo esc_html( $status_label ); ?></span>
					<?php endif; ?>
				</div>

				<ul class="divide-y divide-line">
					<?php foreach ( $order_items as $order_item ) : ?>
						<li class="flex items-center gap-4 py-3">
							<div class="min-w-0 flex-1">
								<p class="text-[12px] font-semibold uppercase tracking-wide3"><?php echo esc_html( $order_item['name'] ); ?></p>
								<p class="text-[11px] text-ink/45">
									<?php echo esc_html( $order_item['color'] ); ?> · <?php echo esc_html( $order_item['size'] ); ?> · تعداد <?php echo esc_html( stylist_num( $order_item['qty'] ) ); ?>
								</p>
							</div>
							<span class="shrink-0 text-[13px]"><?php echo esc_html( stylist_money( $order_item['line_total'] ) ); ?></span>
						</li>
					<?php endforeach; ?>
				</ul>

				<dl class="mt-4 space-y-2.5 border-t border-line pt-4 text-[13px]">
					<div class="flex justify-between">
						<dt class="text-ink/55">جمع کل</dt>
						<dd><?php echo esc_html( stylist_money( $confirmation['subtotal'] ) ); ?></dd>
					</div>
					<?php if ( ! empty( $confirmation['discount'] ) ) : ?>
						<div class="flex justify-between text-coral">
							<dt>تخفیف<?php echo $order_coupon ? ' (' . esc_html( $order_coupon ) . ')' : ''; ?></dt>
							<dd>−<?php echo esc_html( stylist_money( $confirmation['discount'] ) ); ?></dd>
						</div>
					<?php endif; ?>
					<div class="flex justify-between">
						<dt class="text-ink/55">هزینهٔ ارسال</dt>
						<dd>
							<?php if ( empty( $confirmation['shipping'] ) ) : ?>
								رایگان
							<?php else : ?>
								<?php echo esc_html( stylist_money( $confirmation['shipping'] ) ); ?>
							<?php endif; ?>
						</dd>
					</div>
					<div class="flex justify-between border-t border-line pt-3">
						<dt class="font-display text-[12px] font-semibold uppercase tracking-wide2">مبلغ کل</dt>
						<dd class="font-display text-base font-semibold"><?php echo esc_html( stylist_money( $confirmation['total'] ) ); ?></dd>
					</div>
				</dl>
			</div>

			<div class="mt-6 border border-line p-6 text-start">
				<h2 class="flex items-center gap-2 text-[11px] font-semibold uppercase tracking-luxe">
					<?php stylist_the_icon( 'truck', 14, 'text-gold' ); ?>
					نشانی ارسال
				</h2>
				<p class="mt-3 text-sm leading-relaxed text-ink/70">
					<?php echo esc_html( trim( $first_name . ' ' . $last_name ) ); ?>
					<br />
					<?php echo esc_html( isset( $customer['province'] ) ? $customer['province'] : '' ); ?>،
					<?php echo esc_html( isset( $customer['city'] ) ? $customer['city'] : '' ); ?>
					<br />
					<?php echo esc_html( isset( $customer['address'] ) ? $customer['address'] : '' ); ?>
					<br />
					کد پستی: <?php echo esc_html( stylist_num( isset( $customer['postal'] ) ? $customer['postal'] : '' ) ); ?>
					<?php if ( ! empty( $customer['phone'] ) ) : ?>
						<br />
						تلفن: <?php echo esc_html( stylist_num( $customer['phone'] ) ); ?>
					<?php endif; ?>
				</p>
			</div>

			<div class="mt-8 flex flex-wrap justify-center gap-3">
				<a href="<?php echo esc_url( stylist_page_url( 'account' ) ); ?>" class="btn-outline">مشاهدهٔ سفارش‌های من</a>
				<a href="<?php echo esc_url( stylist_shop_url() ); ?>" class="btn-dark">
					ادامهٔ خرید
					<?php stylist_the_icon( 'arrow-left', 15 ); ?>
				</a>
			</div>

			<p class="mt-8 text-center text-[10px] uppercase tracking-wide2 text-ink/35">
				فروشگاه آزمایشی — هیچ پرداختی انجام نشده و هیچ سفارشی ارسال نشده است.
			</p>
		</div>
	<?php elseif ( empty( $totals['items'] ) ) : ?>
		<div class="shell flex min-h-[55vh] flex-col items-center justify-center py-20 text-center">
			<h1 class="font-serif text-[clamp(2rem,5vw,3.2rem)] font-medium">هنوز چیزی برای تکمیل خرید نیست.</h1>
			<p class="mt-4 max-w-sm text-sm text-ink/55">یک قطعه به سبد خرید اضافه کنید و بازگردید.</p>
			<a href="<?php echo esc_url( stylist_shop_url() ); ?>" class="btn-dark mt-7">
				خرید از کالکشن
				<?php stylist_the_icon( 'arrow-left', 15 ); ?>
			</a>
		</div>
	<?php else : ?>
		<div class="shell py-10 lg:py-14">
			<div class="flex flex-wrap items-center justify-between gap-4 border-b border-line pb-5">
				<div>
					<p class="eyebrow">تکمیل خرید</p>
					<h1 class="mt-2 font-display text-2xl font-extrabold uppercase tracking-tight">تکمیل خرید امن</h1>
				</div>
				<a href="<?php echo esc_url( stylist_page_url( 'cart' ) ); ?>" class="link-arrow">
					<?php stylist_the_icon( 'arrow-right', 14 ); ?>
					بازگشت به سبد
				</a>
			</div>

			<div class="mt-4 flex items-center gap-2 bg-sand/50 px-4 py-3 text-[11px] text-ink/60">
				<?php stylist_the_icon( 'lock', 13, 'shrink-0 text-gold' ); ?>
				پرداخت آزمایشی — هیچ پرداختی انجام نمی‌شود و اطلاعات کارت ذخیره نمی‌گردد.
			</div>

			<div class="mt-8 grid gap-12 lg:grid-cols-[1.6fr_1fr] lg:gap-16">
				<div>
					<?php if ( $error( 'nonce' ) || $error( 'cart' ) || $error( 'order' ) ) : ?>
						<div class="mb-5 space-y-1 border border-coral/40 bg-coral/5 p-4 text-[12px] leading-relaxed text-coral">
							<?php foreach ( array( 'nonce', 'cart', 'order' ) as $state_key ) : ?>
								<?php if ( $error( $state_key ) ) : ?>
									<p><?php echo esc_html( $error( $state_key ) ); ?></p>
								<?php endif; ?>
							<?php endforeach; ?>
						</div>
					<?php endif; ?>

					<form method="post" action="" novalidate class="space-y-6">
						<?php wp_nonce_field( 'stylist_checkout', 'stylist_checkout_nonce' ); ?>

						<section class="border border-line p-6">
							<h2 class="text-[11px] font-semibold uppercase tracking-luxe">اطلاعات ارسال</h2>
							<div class="mt-5 grid gap-5 sm:grid-cols-2">
								<label class="block">
									<span class="mb-2 block text-[10px] font-semibold uppercase tracking-wide2 text-ink/50">نام</span>
									<input
										type="text"
										name="first_name"
										value="<?php echo esc_attr( $value( 'first_name' ) ); ?>"
										autocomplete="given-name"
										class="<?php echo esc_attr( $field_class( 'first_name' ) ); ?>"
									/>
									<?php if ( $error( 'first_name' ) ) : ?>
										<p class="mt-1.5 text-[11px] text-coral"><?php echo esc_html( $error( 'first_name' ) ); ?></p>
									<?php endif; ?>
								</label>

								<label class="block">
									<span class="mb-2 block text-[10px] font-semibold uppercase tracking-wide2 text-ink/50">نام خانوادگی</span>
									<input
										type="text"
										name="last_name"
										value="<?php echo esc_attr( $value( 'last_name' ) ); ?>"
										autocomplete="family-name"
										class="<?php echo esc_attr( $field_class( 'last_name' ) ); ?>"
									/>
									<?php if ( $error( 'last_name' ) ) : ?>
										<p class="mt-1.5 text-[11px] text-coral"><?php echo esc_html( $error( 'last_name' ) ); ?></p>
									<?php endif; ?>
								</label>

								<label class="block">
									<span class="mb-2 block text-[10px] font-semibold uppercase tracking-wide2 text-ink/50">شمارهٔ موبایل</span>
									<input
										type="tel"
										name="phone"
										inputmode="numeric"
										value="<?php echo esc_attr( $value( 'phone' ) ); ?>"
										autocomplete="tel"
										placeholder="۰۹۱۲۳۴۵۶۷۸۹"
										class="<?php echo esc_attr( $field_class( 'phone' ) ); ?>"
									/>
									<?php if ( $error( 'phone' ) ) : ?>
										<p class="mt-1.5 text-[11px] text-coral"><?php echo esc_html( $error( 'phone' ) ); ?></p>
									<?php endif; ?>
								</label>

								<label class="block">
									<span class="mb-2 flex items-center justify-between text-[10px] font-semibold uppercase tracking-wide2 text-ink/50">
										ایمیل
										<span class="normal-case tracking-normal text-ink/30">اختیاری</span>
									</span>
									<input
										type="email"
										name="email"
										value="<?php echo esc_attr( $value( 'email' ) ); ?>"
										autocomplete="email"
										placeholder="you@example.com"
										class="<?php echo esc_attr( $field_class( 'email' ) ); ?>"
									/>
									<?php if ( $error( 'email' ) ) : ?>
										<p class="mt-1.5 text-[11px] text-coral"><?php echo esc_html( $error( 'email' ) ); ?></p>
									<?php endif; ?>
								</label>
							</div>
							<p class="mt-4 text-[11px] leading-relaxed text-ink/45">
								به‌روزرسانی سفارش را به این نشانی می‌فرستیم. هیچ پیام تبلیغاتی بدون رضایت شما ارسال نمی‌شود.
							</p>
						</section>

						<section class="border border-line p-6">
							<h2 class="text-[11px] font-semibold uppercase tracking-luxe">نشانی</h2>
							<div class="mt-5 grid gap-5 sm:grid-cols-2">
								<label class="block">
									<span class="mb-2 block text-[10px] font-semibold uppercase tracking-wide2 text-ink/50">استان</span>
									<input
										type="text"
										name="province"
										value="<?php echo esc_attr( $value( 'province' ) ); ?>"
										autocomplete="address-level1"
										placeholder="تهران"
										class="<?php echo esc_attr( $field_class( 'province' ) ); ?>"
									/>
									<?php if ( $error( 'province' ) ) : ?>
										<p class="mt-1.5 text-[11px] text-coral"><?php echo esc_html( $error( 'province' ) ); ?></p>
									<?php endif; ?>
								</label>

								<label class="block">
									<span class="mb-2 block text-[10px] font-semibold uppercase tracking-wide2 text-ink/50">شهر</span>
									<input
										type="text"
										name="city"
										value="<?php echo esc_attr( $value( 'city' ) ); ?>"
										autocomplete="address-level2"
										class="<?php echo esc_attr( $field_class( 'city' ) ); ?>"
									/>
									<?php if ( $error( 'city' ) ) : ?>
										<p class="mt-1.5 text-[11px] text-coral"><?php echo esc_html( $error( 'city' ) ); ?></p>
									<?php endif; ?>
								</label>

								<label class="block sm:col-span-2">
									<span class="mb-2 block text-[10px] font-semibold uppercase tracking-wide2 text-ink/50">نشانی</span>
									<textarea
										name="address"
										rows="3"
										autocomplete="street-address"
										placeholder="خیابان، کوچه، پلاک و واحد"
										class="min-h-[88px] w-full border bg-ivory px-3 py-2 text-sm text-ink outline-none transition-colors <?php echo $error( 'address' ) ? 'border-coral' : 'border-line focus:border-ink'; ?>"
									><?php echo esc_textarea( $value( 'address' ) ); ?></textarea>
									<?php if ( $error( 'address' ) ) : ?>
										<p class="mt-1.5 text-[11px] text-coral"><?php echo esc_html( $error( 'address' ) ); ?></p>
									<?php endif; ?>
								</label>

								<label class="block">
									<span class="mb-2 block text-[10px] font-semibold uppercase tracking-wide2 text-ink/50">کد پستی</span>
									<input
										type="text"
										name="postal"
										inputmode="numeric"
										value="<?php echo esc_attr( $value( 'postal' ) ); ?>"
										autocomplete="postal-code"
										placeholder="۱۰ رقم"
										class="<?php echo esc_attr( $field_class( 'postal' ) ); ?>"
									/>
									<?php if ( $error( 'postal' ) ) : ?>
										<p class="mt-1.5 text-[11px] text-coral"><?php echo esc_html( $error( 'postal' ) ); ?></p>
									<?php endif; ?>
								</label>
							</div>
						</section>

						<section class="border border-line p-6">
							<h2 class="text-[11px] font-semibold uppercase tracking-luxe">یادداشت</h2>
							<label class="mt-5 block">
								<span class="mb-2 flex items-center justify-between text-[10px] font-semibold uppercase tracking-wide2 text-ink/50">
									یادداشت سفارش
									<span class="normal-case tracking-normal text-ink/30">اختیاری</span>
								</span>
								<textarea
									name="note"
									rows="3"
									placeholder="مثلاً: پیش از ارسال تماس بگیرید."
									class="min-h-[88px] w-full border bg-ivory px-3 py-2 text-sm text-ink outline-none transition-colors <?php echo $error( 'note' ) ? 'border-coral' : 'border-line focus:border-ink'; ?>"
								><?php echo esc_textarea( $value( 'note' ) ); ?></textarea>
								<?php if ( $error( 'note' ) ) : ?>
									<p class="mt-1.5 text-[11px] text-coral"><?php echo esc_html( $error( 'note' ) ); ?></p>
								<?php endif; ?>
							</label>
						</section>

						<section class="border border-line p-6">
							<h2 class="text-[11px] font-semibold uppercase tracking-luxe">روش پرداخت</h2>
							<fieldset class="mt-5 space-y-3">
								<legend class="sr-only">روش پرداخت</legend>

								<label class="flex cursor-pointer items-start gap-3 border border-line p-4 transition-colors hover:border-ink">
									<input type="radio" name="payment" value="cod" checked class="mt-1 h-3.5 w-3.5 accent-ink" />
									<span class="min-w-0">
										<span class="flex items-center gap-2 text-[12px] font-semibold tracking-wide2">
											<?php stylist_the_icon( 'truck', 15, 'text-gold' ); ?>
											پرداخت در محل
										</span>
										<span class="mt-1 block text-[11px] leading-relaxed text-ink/45">
											مبلغ سفارش را هنگام تحویل، نقدی یا با کارت‌خوان پیک پرداخت می‌کنید.
										</span>
									</span>
								</label>

								<label class="flex cursor-pointer items-start gap-3 border border-line p-4 transition-colors hover:border-ink">
									<input type="radio" name="payment" value="card" class="mt-1 h-3.5 w-3.5 accent-ink" />
									<span class="min-w-0">
										<span class="flex items-center gap-2 text-[12px] font-semibold tracking-wide2">
											<?php stylist_the_icon( 'card', 15, 'text-gold' ); ?>
											کارت بانکی
										</span>
										<span class="mt-1 block text-[11px] leading-relaxed text-ink/45">
											درگاه آزمایشی است؛ هیچ مبلغی کسر نمی‌شود و اطلاعات کارت هرگز ذخیره یا ارسال نمی‌شود.
										</span>
									</span>
								</label>
							</fieldset>

							<div class="mt-4 flex items-start gap-2 border border-line/70 bg-sand/40 p-3 text-[11px] leading-relaxed text-ink/60">
								<?php stylist_the_icon( 'shield', 14, 'mt-0.5 shrink-0 text-gold' ); ?>
								<p>
									این یک پرداخت آزمایشی است؛ هیچ پرداخت واقعی انجام نمی‌شود، هیچ مبلغی کسر نمی‌شود و
									اطلاعات کارت بانکی دریافت یا ذخیره نمی‌گردد.
								</p>
							</div>
						</section>

						<div class="flex flex-col gap-3 pt-2 sm:flex-row sm:items-center">
							<input
								type="submit"
								name="stylist_place_order"
								value="ثبت سفارش"
								class="btn-dark w-full cursor-pointer sm:flex-1"
							/>
							<a href="<?php echo esc_url( stylist_page_url( 'cart' ) ); ?>" class="btn-outline w-full justify-center sm:w-auto">
								بازگشت به سبد
							</a>
						</div>
						<p class="text-center text-[10px] uppercase tracking-wide2 text-ink/35">
							مرجوعی رایگان تا ۳۰ روز · ارسال بیمه‌شده
						</p>
					</form>
				</div>

				<aside class="lg:sticky lg:top-24 lg:self-start">
					<div class="border border-line p-6">
						<h2 class="text-[11px] font-semibold uppercase tracking-luxe">سفارش شما</h2>
						<ul class="mt-4 divide-y divide-line">
							<?php foreach ( $totals['items'] as $item ) : ?>
								<?php $product = $item['product']; ?>
								<li class="flex gap-3 py-3">
									<img
										src="<?php echo esc_url( stylist_product_image( $product, 0, 'medium' ) ); ?>"
										alt=""
										loading="lazy"
										decoding="async"
										class="h-20 w-16 bg-mist object-cover"
									/>
									<div class="min-w-0 flex-1">
										<p class="truncate text-[11px] font-semibold uppercase tracking-wide3"><?php echo esc_html( $product['name'] ); ?></p>
										<p class="mt-1 text-[10px] uppercase tracking-wide3 text-ink/45">
											<?php echo esc_html( $item['color'] ); ?> · <?php echo esc_html( $item['size'] ); ?> · تعداد <?php echo esc_html( stylist_num( $item['qty'] ) ); ?>
										</p>
									</div>
									<span class="shrink-0 text-[12px]"><?php echo esc_html( stylist_money( $item['line_total'] ) ); ?></span>
								</li>
							<?php endforeach; ?>
						</ul>

						<dl class="mt-4 space-y-2.5 border-t border-line pt-4 text-[13px]">
							<div class="flex justify-between">
								<dt class="text-ink/55">جمع کل</dt>
								<dd><?php echo esc_html( stylist_money( $totals['subtotal'] ) ); ?></dd>
							</div>
							<?php if ( $totals['coupon'] ) : ?>
								<div class="flex justify-between text-coral">
									<dt>تخفیف (<?php echo esc_html( $totals['coupon'] ); ?>)</dt>
									<dd>−<?php echo esc_html( stylist_money( $totals['discount'] ) ); ?></dd>
								</div>
							<?php endif; ?>
							<div class="flex justify-between">
								<dt class="text-ink/55">هزینهٔ ارسال</dt>
								<dd>
									<?php if ( 0 === (int) $totals['shipping'] ) : ?>
										رایگان
									<?php else : ?>
										<?php echo esc_html( stylist_money( $totals['shipping'] ) ); ?>
									<?php endif; ?>
								</dd>
							</div>
							<div class="flex justify-between border-t border-line pt-3">
								<dt class="font-display text-[12px] font-semibold uppercase tracking-wide2">مبلغ کل</dt>
								<dd class="font-display text-base font-semibold"><?php echo esc_html( stylist_money( $totals['total'] ) ); ?></dd>
							</div>
						</dl>

						<?php if ( $totals['remaining_for_free'] > 0 ) : ?>
							<div class="mt-4 border-t border-line pt-4">
								<p class="text-[11px] tracking-wide3 text-ink/60">
									تا ارسال رایگان <span class="text-ink"><?php echo esc_html( stylist_money( $totals['remaining_for_free'] ) ); ?></span> باقی مانده
								</p>
								<div class="mt-2 h-px w-full bg-line">
									<div class="h-px bg-gold" style="width: <?php echo esc_attr( $totals['progress'] ); ?>%"></div>
								</div>
							</div>
						<?php else : ?>
							<p class="mt-4 border-t border-line pt-4 text-[11px] tracking-wide3 text-ink/60">
								ارسال رایگان فعال شد
							</p>
						<?php endif; ?>

						<p class="mt-4 flex items-center gap-2 text-[10px] uppercase tracking-wide3 text-ink/35">
							<?php stylist_the_icon( 'lock', 12 ); ?>
							پرداخت امن آزمایشی · بدون ذخیرهٔ اطلاعات کارت
						</p>
					</div>
				</aside>
			</div>
		</div>
	<?php endif; ?>
</div>
<?php
get_footer();
