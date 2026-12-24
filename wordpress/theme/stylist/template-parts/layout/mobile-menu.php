<?php
/**
 * Mobile navigation panel.
 *
 * @package Stylist
 */
?>
<div data-mobile-menu class="fixed inset-0 z-50 hidden">
	<div data-close-menu class="absolute inset-0 bg-espresso/40 backdrop-blur-sm"></div>

	<aside class="absolute inset-y-0 start-0 flex w-[86%] max-w-sm flex-col bg-ivory shadow-2xl">
		<div class="flex h-16 items-center justify-between border-b border-line px-5">
			<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="flex items-center gap-2">
				<span aria-hidden class="block h-2 w-2 bg-gold"></span>
				<span class="font-display text-[17px] font-black uppercase leading-none tracking-[0.3em]">Stylist</span>
			</a>
			<button type="button" data-close-menu aria-label="بستن منو" class="flex h-10 w-10 items-center justify-center text-ink">
				<?php stylist_the_icon( 'x', 20 ); ?>
			</button>
		</div>

		<nav aria-label="منوی موبایل" class="flex-1 overflow-y-auto px-5 py-6">
			<ul class="space-y-1">
				<?php foreach ( stylist_nav_links() as $link ) : ?>
					<li>
						<a href="<?php echo esc_url( $link['url'] ); ?>" class="block border-b border-line py-3.5 font-display text-[15px] font-semibold tracking-wide3 <?php echo ! empty( $link['sale'] ) ? 'text-coral' : 'text-ink'; ?>">
							<?php echo esc_html( $link['label'] ); ?>
						</a>
					</li>
				<?php endforeach; ?>
			</ul>

			<ul class="mt-8 space-y-2 text-[13px] text-ink/70">
				<li><a href="<?php echo esc_url( stylist_page_url( 'account' ) ); ?>" class="flex items-center gap-3 py-1.5"><?php stylist_the_icon( 'user', 17 ); ?> حساب من</a></li>
				<li><a href="<?php echo esc_url( stylist_page_url( 'wishlist' ) ); ?>" class="flex items-center gap-3 py-1.5"><?php stylist_the_icon( 'heart', 17 ); ?> علاقه‌مندی‌ها</a></li>
				<li><a href="<?php echo esc_url( stylist_page_url( 'cart' ) ); ?>" class="flex items-center gap-3 py-1.5"><?php stylist_the_icon( 'bag', 17 ); ?> سبد خرید</a></li>
			</ul>
		</nav>
	</aside>
</div>
