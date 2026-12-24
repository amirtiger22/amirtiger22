<?php
/**
 * Slide-over shopping bag panel.
 *
 * Included by header.php. The theme script toggles the overlay's `hidden` class:
 * [data-open-cart] buttons in the header open it, [data-close-cart] closes it.
 * After an add-to-bag redirect (?added=ID) the overlay also carries the
 * data-open-on-load attribute so it can be opened on load.
 *
 * @package Stylist
 */

$totals   = stylist_cart_totals();
$redirect = home_url( add_query_arg( array() ) );
?>
<div
	data-cart-drawer
	<?php if ( isset( $_GET['added'] ) ) : // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- read-only open flag. ?>
	data-open-on-load
	<?php endif; ?>
	class="fixed inset-0 z-[80] hidden"
>
	<div data-close-cart aria-hidden="true" class="absolute inset-0 bg-navy/40"></div>

	<aside
		role="dialog"
		aria-modal="true"
		aria-label="سبد خرید"
		class="absolute inset-y-0 start-0 flex w-full max-w-[430px] flex-col bg-ivory shadow-2xl"
	>
		<header class="flex items-center justify-between border-b border-line px-5 py-5 sm:px-6">
			<h2 class="font-display text-sm font-bold tracking-wide2">
				سبد خرید
				<?php if ( $totals['count'] > 0 ) : ?>
					<span class="text-ink/40">(<?php echo esc_html( stylist_num( $totals['count'] ) ); ?>)</span>
				<?php endif; ?>
			</h2>
			<button
				type="button"
				data-close-cart
				aria-label="بستن سبد خرید"
				class="flex h-9 w-9 items-center justify-center text-ink transition-colors hover:text-taupe"
			>
				<?php stylist_the_icon( 'x', 19 ); ?>
			</button>
		</header>

		<?php if ( ! empty( $totals['items'] ) ) : ?>
			<div class="border-b border-line px-5 py-4 sm:px-6">
				<p class="text-[11px] tracking-wide3 text-ink/60">
					<?php if ( $totals['remaining_for_free'] > 0 ) : ?>
						تا ارسال رایگان <span class="text-ink"><?php echo esc_html( stylist_money( $totals['remaining_for_free'] ) ); ?></span> باقی مانده
					<?php else : ?>
						<span class="text-ink">ارسال رایگان فعال شد</span>
					<?php endif; ?>
				</p>
				<div class="mt-2 h-px w-full bg-line">
					<div class="h-px bg-gold transition-all duration-700" style="width: <?php echo esc_attr( $totals['progress'] ); ?>%"></div>
				</div>
			</div>
		<?php endif; ?>

		<div class="flex-1 overflow-y-auto px-5 sm:px-6">
			<?php if ( empty( $totals['items'] ) ) : ?>
				<div class="flex h-full flex-col items-center justify-center gap-5 py-16 text-center">
					<p class="font-serif text-2xl">سبد خرید شما خالی است</p>
					<p class="max-w-[240px] text-sm text-ink/55">هر کمدی با یک انتخابِ سنجیده آغاز می‌شود.</p>
					<a href="<?php echo esc_url( stylist_shop_url() ); ?>" class="btn-dark mt-2">
						دیدن کالکشن
					</a>
				</div>
			<?php else : ?>
				<ul class="divide-y divide-line">
					<?php foreach ( $totals['items'] as $item ) : ?>
						<?php $product = $item['product']; ?>
						<li class="flex gap-4 py-5">
							<a href="<?php echo esc_url( $product['url'] ); ?>" class="shrink-0">
								<img
									src="<?php echo esc_url( stylist_product_image( $product, 0, 'medium' ) ); ?>"
									alt="<?php echo esc_attr( $product['name'] ); ?>"
									loading="lazy"
									decoding="async"
									class="h-28 w-[84px] bg-mist object-cover"
								/>
							</a>

							<div class="flex min-w-0 flex-1 flex-col">
								<div class="flex items-start justify-between gap-2">
									<div class="min-w-0">
										<a
											href="<?php echo esc_url( $product['url'] ); ?>"
											class="block truncate font-display text-[13px] font-semibold tracking-wide3 hover:text-taupe"
										><?php echo esc_html( $product['name'] ); ?></a>
										<p class="mt-1 text-[11px] tracking-wide3 text-ink/50">
											<?php echo esc_html( $item['color'] ); ?> · <?php echo esc_html( $item['size'] ); ?>
										</p>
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
											<?php stylist_the_icon( 'x', 15 ); ?>
										</button>
									</form>
								</div>

								<div class="mt-auto flex items-end justify-between pt-3">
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
												class="flex h-8 w-8 items-center justify-center text-ink/60 transition-colors hover:text-ink"
											>
												<?php stylist_the_icon( 'minus', 13 ); ?>
											</button>
										</form>
										<span class="w-6 text-center text-xs"><?php echo esc_html( stylist_num( $item['qty'] ) ); ?></span>
										<form method="post" action="">
											<?php stylist_cart_nonce_field(); ?>
											<input type="hidden" name="stylist_action" value="update" />
											<input type="hidden" name="key" value="<?php echo esc_attr( $item['key'] ); ?>" />
											<input type="hidden" name="qty" value="<?php echo esc_attr( $item['qty'] + 1 ); ?>" />
											<input type="hidden" name="redirect" value="<?php echo esc_url( $redirect ); ?>" />
											<button
												type="submit"
												aria-label="افزایش تعداد"
												class="flex h-8 w-8 items-center justify-center text-ink/60 transition-colors hover:text-ink"
											>
												<?php stylist_the_icon( 'plus', 13 ); ?>
											</button>
										</form>
									</div>
									<span class="text-sm"><?php echo esc_html( stylist_money( $item['line_total'] ) ); ?></span>
								</div>
							</div>
						</li>
					<?php endforeach; ?>
				</ul>
			<?php endif; ?>
		</div>

		<?php if ( ! empty( $totals['items'] ) ) : ?>
			<footer class="border-t border-line px-5 py-5 sm:px-6">
				<div class="flex items-baseline justify-between">
					<span class="text-[11px] tracking-wide2 text-ink/60">جمع کل</span>
					<span class="font-display text-lg font-semibold"><?php echo esc_html( stylist_money( $totals['subtotal'] ) ); ?></span>
				</div>
				<p class="mt-1 text-[11px] text-ink/45">ارسال و مالیات در مرحلهٔ تکمیل خرید محاسبه می‌شود.</p>
				<div class="mt-4 grid gap-2">
					<a href="<?php echo esc_url( stylist_page_url( 'checkout' ) ); ?>" class="btn-dark w-full">
						تکمیل خرید
					</a>
					<a href="<?php echo esc_url( stylist_page_url( 'cart' ) ); ?>" class="btn-outline w-full">
						مشاهدهٔ سبد خرید
					</a>
				</div>
			</footer>
		<?php endif; ?>
	</aside>
</div>
