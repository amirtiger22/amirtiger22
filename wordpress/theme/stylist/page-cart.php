<?php
/**
 * Shopping bag page (/cart/).
 *
 * Mirrors src/pages/Cart.tsx: line items with quantity steppers, order summary,
 * promo code form and the empty-bag state. Every mutation is a plain POST to
 * this URL handled by stylist_handle_cart_actions().
 *
 * @package Stylist
 */

get_header();

$totals   = stylist_cart_totals();
$redirect = home_url( add_query_arg( array() ) );
?>
<div class="bg-ivory">
	<?php if ( empty( $totals['items'] ) ) : ?>
		<div class="shell flex min-h-[58vh] flex-col items-center justify-center py-20 text-center">
			<p class="eyebrow">سبد خرید</p>
			<h1 class="mt-4 font-serif text-[clamp(2.2rem,5vw,3.6rem)] font-medium leading-none">
				سبد خرید شما خالی است.
			</h1>
			<p class="mt-5 max-w-sm text-sm leading-relaxed text-ink/55">
				هنوز چیزی اینجا نیست. با همان قطعه‌هایی شروع کنید که مشتریان ما دوباره برایشان برمی‌گردند — پوشاک
				بیرونی، بافت و چرم.
			</p>
			<a href="<?php echo esc_url( stylist_shop_url() ); ?>" class="btn-dark mt-8">
				خرید از کالکشن
				<?php stylist_the_icon( 'arrow-left', 15 ); ?>
			</a>
		</div>
	<?php else : ?>
		<div class="shell py-10 lg:py-16">
			<div class="flex flex-wrap items-end justify-between gap-4 border-b border-line pb-6">
				<div>
					<p class="eyebrow">سبد خرید</p>
					<h1 class="mt-3 font-display text-[clamp(1.8rem,3.4vw,2.6rem)] font-extrabold uppercase leading-none tracking-tight">
						سبد شما <span class="text-ink/35">(<?php echo esc_html( stylist_num( $totals['count'] ) ); ?>)</span>
					</h1>
				</div>
				<a href="<?php echo esc_url( stylist_shop_url() ); ?>" class="link-arrow">ادامهٔ خرید</a>
			</div>

			<div class="grid gap-12 pt-8 lg:grid-cols-[1fr_360px] lg:gap-16">
				<ul class="divide-y divide-line border-t border-line">
					<?php foreach ( $totals['items'] as $item ) : ?>
						<?php $product = $item['product']; ?>
						<li class="flex gap-4 py-6 sm:gap-6">
							<a href="<?php echo esc_url( $product['url'] ); ?>" class="shrink-0">
								<img
									src="<?php echo esc_url( stylist_product_image( $product, 0, 'medium' ) ); ?>"
									alt="<?php echo esc_attr( $product['name'] ); ?>"
									loading="lazy"
									decoding="async"
									class="h-36 w-28 bg-mist object-cover sm:h-44 sm:w-36"
								/>
							</a>

							<div class="flex min-w-0 flex-1 flex-col">
								<div class="flex items-start justify-between gap-3">
									<div>
										<a
											href="<?php echo esc_url( $product['url'] ); ?>"
											class="font-display text-[13px] font-semibold uppercase tracking-wide3 hover:text-taupe sm:text-sm"
										><?php echo esc_html( $product['name'] ); ?></a>
										<p class="mt-1.5 text-[11px] uppercase tracking-wide3 text-ink/50">
											<?php echo esc_html( $item['color'] ); ?> · سایز <?php echo esc_html( $item['size'] ); ?>
										</p>
										<p class="mt-1 text-[11px] text-ink/45"><?php echo esc_html( stylist_money( $product['price'] ) ); ?> هر عدد</p>
									</div>

									<form method="post" action="" class="shrink-0">
										<?php stylist_cart_nonce_field(); ?>
										<input type="hidden" name="stylist_action" value="remove" />
										<input type="hidden" name="key" value="<?php echo esc_attr( $item['key'] ); ?>" />
										<input type="hidden" name="redirect" value="<?php echo esc_url( $redirect ); ?>" />
										<button
											type="submit"
											aria-label="حذف <?php echo esc_attr( $product['name'] ); ?>"
											class="text-ink/40 transition-colors hover:text-coral"
										>
											<?php stylist_the_icon( 'x', 16 ); ?>
										</button>
									</form>
								</div>

								<div class="mt-auto flex items-end justify-between pt-4">
									<div class="flex items-center border border-line">
										<form method="post" action="">
											<?php stylist_cart_nonce_field(); ?>
											<input type="hidden" name="stylist_action" value="update" />
											<input type="hidden" name="key" value="<?php echo esc_attr( $item['key'] ); ?>" />
											<input type="hidden" name="qty" value="<?php echo esc_attr( max( 0, $item['qty'] - 1 ) ); ?>" />
											<input type="hidden" name="redirect" value="<?php echo esc_url( $redirect ); ?>" />
											<button
												type="submit"
												aria-label="کاهش تعداد"
												class="flex h-9 w-9 items-center justify-center text-ink/60 hover:text-ink"
											>
												<?php stylist_the_icon( 'minus', 13 ); ?>
											</button>
										</form>
										<span class="w-7 text-center text-xs"><?php echo esc_html( stylist_num( $item['qty'] ) ); ?></span>
										<form method="post" action="">
											<?php stylist_cart_nonce_field(); ?>
											<input type="hidden" name="stylist_action" value="update" />
											<input type="hidden" name="key" value="<?php echo esc_attr( $item['key'] ); ?>" />
											<input type="hidden" name="qty" value="<?php echo esc_attr( $item['qty'] + 1 ); ?>" />
											<input type="hidden" name="redirect" value="<?php echo esc_url( $redirect ); ?>" />
											<button
												type="submit"
												aria-label="افزایش تعداد"
												class="flex h-9 w-9 items-center justify-center text-ink/60 hover:text-ink"
											>
												<?php stylist_the_icon( 'plus', 13 ); ?>
											</button>
										</form>
									</div>
									<span class="text-sm sm:text-base"><?php echo esc_html( stylist_money( $item['line_total'] ) ); ?></span>
								</div>
							</div>
						</li>
					<?php endforeach; ?>
				</ul>

				<aside class="lg:sticky lg:top-24 lg:self-start">
					<div class="border border-line p-6">
						<h2 class="text-[11px] font-semibold uppercase tracking-luxe">خلاصهٔ سفارش</h2>

						<dl class="mt-5 space-y-3 text-[13px]">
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
							<div class="flex justify-between border-t border-line pt-3 text-base">
								<dt class="font-display text-[12px] font-semibold uppercase tracking-wide2">مبلغ کل</dt>
								<dd><?php echo esc_html( stylist_money( $totals['total'] ) ); ?></dd>
							</div>
						</dl>

						<div class="mt-5">
							<?php if ( $totals['coupon'] ) : ?>
								<p class="text-[10px] font-semibold uppercase tracking-wide2 text-ink/45">کد تخفیف</p>
								<form method="post" action="" class="mt-2">
									<?php stylist_cart_nonce_field(); ?>
									<input type="hidden" name="stylist_action" value="coupon-remove" />
									<input type="hidden" name="redirect" value="<?php echo esc_url( $redirect ); ?>" />
									<button
										type="submit"
										class="text-[10px] uppercase tracking-wide3 text-ink/45 underline underline-offset-4 hover:text-ink"
									>حذف <?php echo esc_html( $totals['coupon'] ); ?></button>
								</form>
							<?php else : ?>
								<label for="promo" class="text-[10px] font-semibold uppercase tracking-wide2 text-ink/45">کد تخفیف</label>
								<form method="post" action="" class="mt-2 flex gap-2">
									<?php stylist_cart_nonce_field(); ?>
									<input type="hidden" name="stylist_action" value="coupon" />
									<input type="hidden" name="redirect" value="<?php echo esc_url( $redirect ); ?>" />
									<input
										id="promo"
										name="code"
										type="text"
										placeholder="STYLIST10"
										autocomplete="off"
										class="h-10 min-w-0 flex-1 border border-line bg-ivory px-3 text-xs uppercase tracking-wide3 outline-none focus:border-ink"
									/>
									<button type="submit" class="btn-outline h-10 px-4">اعمال</button>
								</form>
							<?php endif; ?>

							<?php if ( isset( $_GET['coupon_error'] ) ) : // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- read-only flash flag. ?>
								<p class="mt-2 text-[11px] text-coral">کد تخفیف معتبر نیست.</p>
							<?php endif; ?>

							<p class="mt-2 text-[10px] text-ink/35">کدهای STYLIST10 یا WELCOME15 را امتحان کنید.</p>
						</div>

						<a href="<?php echo esc_url( stylist_page_url( 'checkout' ) ); ?>" class="btn-dark mt-6 w-full">
							ادامهٔ خرید
							<?php stylist_the_icon( 'arrow-left', 15 ); ?>
						</a>
						<p class="mt-3 text-center text-[10px] uppercase tracking-wide3 text-ink/35">مرجوعی رایگان تا ۳۰ روز</p>
					</div>
				</aside>
			</div>
		</div>
	<?php endif; ?>
</div>
<?php
get_footer();
