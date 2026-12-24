<?php
/**
 * Site footer.
 *
 * @package Stylist
 */
?>
</main>

<footer class="bg-navy text-ivory">
	<div class="shell py-14 lg:py-20">
		<div class="grid gap-12 lg:grid-cols-[1.4fr_2fr]">
			<div class="max-w-sm">
				<div class="flex items-center gap-2">
					<span aria-hidden class="block h-2 w-2 bg-gold"></span>
					<span class="font-display text-[19px] font-black uppercase leading-none tracking-[0.34em]">Stylist</span>
				</div>
				<p class="mt-6 text-sm leading-relaxed text-ivory/60">
					خانهٔ مدی مدرن که بر طراحیِ سنجیده، پارچه‌های طبیعی و قطعه‌هایی بنا شده که برای سال‌ها
					پوشیده می‌شوند — نه فقط برای یک فصل.
				</p>

				<div class="mt-8 flex items-center gap-5">
					<?php foreach ( stylist_social_links() as $social ) : ?>
						<a href="<?php echo esc_url( $social['href'] ); ?>" target="_blank" rel="noreferrer noopener" class="text-[10px] tracking-wide2 text-ivory/70 transition-colors hover:text-gold"><?php echo esc_html( $social['label'] ); ?></a>
					<?php endforeach; ?>
					<a href="https://instagram.com" target="_blank" rel="noreferrer noopener" aria-label="اینستاگرام" class="text-ivory/50 transition-colors hover:text-gold">
						<?php stylist_the_icon( 'instagram', 16 ); ?>
					</a>
					<a href="https://youtube.com" target="_blank" rel="noreferrer noopener" aria-label="یوتیوب" class="text-ivory/50 transition-colors hover:text-gold">
						<?php stylist_the_icon( 'youtube', 16 ); ?>
					</a>
				</div>
			</div>

			<div class="grid grid-cols-2 gap-8 sm:grid-cols-3">
				<?php foreach ( stylist_footer_columns() as $column ) : ?>
					<div>
						<h3 class="text-[10px] font-semibold tracking-luxe text-ivory/45"><?php echo esc_html( $column['title'] ); ?></h3>
						<ul class="mt-4 space-y-2.5">
							<?php foreach ( $column['links'] as $link ) : ?>
								<li>
									<a href="<?php echo esc_url( $link['url'] ); ?>" class="text-[13px] text-ivory/75 transition-colors hover:text-gold"><?php echo esc_html( $link['label'] ); ?></a>
								</li>
							<?php endforeach; ?>
						</ul>
					</div>
				<?php endforeach; ?>
			</div>
		</div>

		<div class="mt-14 flex flex-col gap-6 border-t border-ivory/10 pt-8 sm:flex-row sm:items-center sm:justify-between">
			<a href="<?php echo esc_url( home_url( '/#newsletter' ) ); ?>" class="group inline-flex items-center gap-3 text-[11px] tracking-wide2 text-ivory/75 transition-colors hover:text-gold">
				عضویت در خبرنامه
				<?php stylist_the_icon( 'arrow-left', 14, 'transition-transform duration-300 group-hover:-translate-x-1' ); ?>
			</a>
			<div class="flex items-center gap-2" aria-label="روش‌های پرداخت پذیرفته‌شده">
				<?php foreach ( array( 'VISA', 'MC', 'AMEX', 'PAY' ) as $method ) : ?>
					<span class="border border-ivory/20 px-2 py-1 text-[9px] font-semibold uppercase tracking-wide2 text-ivory/60"><?php echo esc_html( $method ); ?></span>
				<?php endforeach; ?>
			</div>
		</div>

		<div class="mt-8 flex flex-col gap-2 text-[10px] tracking-wide2 text-ivory/35 sm:flex-row sm:justify-between">
			<p>© <?php echo esc_html( stylist_num( gmdate( 'Y' ) ) ); ?> استایلیست. تمامی حقوق محفوظ است.</p>
			<p>طراحی در کپنهاگ · ارسال به سراسر جهان</p>
		</div>
	</div>
</footer>

<div data-toast class="pointer-events-none fixed inset-x-0 bottom-6 z-50 flex justify-center px-4 opacity-0 transition-opacity duration-300"></div>

<?php wp_footer(); ?>
</body>
</html>
