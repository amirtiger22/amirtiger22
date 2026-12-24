<?php
/**
 * Product card.
 *
 * @package Stylist
 *
 * @var array $args Template args: product, eager, compact.
 */

$product = isset( $args['product'] ) ? $args['product'] : null;

if ( ! $product ) {
	return;
}

$eager   = ! empty( $args['eager'] );
$compact = ! empty( $args['compact'] );
$quick_size  = $product['sizes'] ? $product['sizes'][ (int) floor( count( $product['sizes'] ) / 2 ) ] : '';
$quick_color = ! empty( $product['colors'][0]['name'] ) ? $product['colors'][0]['name'] : '';
?>
<article class="group relative flex h-full flex-col" data-product-card data-product-id="<?php echo esc_attr( $product['id'] ); ?>">
	<div class="card-media aspect-[4/5] w-full">
		<a href="<?php echo esc_url( $product['url'] ); ?>" aria-label="مشاهدهٔ <?php echo esc_attr( $product['name'] ); ?>" class="block h-full w-full">
			<img
				src="<?php echo esc_url( stylist_product_image( $product, 0, 'stylist-card' ) ); ?>"
				alt="<?php echo esc_attr( $product['name'] ); ?>"
				loading="<?php echo $eager ? 'eager' : 'lazy'; ?>"
				decoding="async"
				class="h-full w-full object-cover"
			/>
		</a>

		<div class="pointer-events-none absolute start-3 top-3 flex flex-col items-start gap-1.5">
			<?php if ( $product['is_new'] ) : ?>
				<span class="bg-ink px-2 py-1 text-[9px] font-semibold tracking-wide2 text-ivory">جدید</span>
			<?php endif; ?>
			<?php if ( $product['discount'] > 0 ) : ?>
				<span class="bg-coral px-2 py-1 text-[9px] font-semibold tracking-wide2 text-ivory"><?php echo esc_html( stylist_num( $product['discount'] ) ); ?>٪ تخفیف</span>
			<?php elseif ( $product['bestseller'] ) : ?>
				<span class="bg-ivory/95 px-2 py-1 text-[9px] font-semibold tracking-wide2 text-ink">پرفروش</span>
			<?php endif; ?>
		</div>

		<button
			type="button"
			data-wishlist-toggle="<?php echo esc_attr( $product['id'] ); ?>"
			aria-label="افزودن <?php echo esc_attr( $product['name'] ); ?> به علاقه‌مندی‌ها"
			aria-pressed="false"
			class="absolute end-2.5 top-2.5 flex h-8 w-8 items-center justify-center bg-ivory/90 text-ink backdrop-blur-sm transition-all duration-300 hover:bg-ivory"
		>
			<?php stylist_the_icon( 'heart', 15, 'heart-icon' ); ?>
		</button>

		<form method="post" action="" class="absolute inset-x-0 bottom-0 translate-y-full transition-transform duration-400 ease-luxe group-hover:translate-y-0 focus-within:translate-y-0">
			<?php stylist_cart_nonce_field(); ?>
			<input type="hidden" name="stylist_action" value="add" />
			<input type="hidden" name="product" value="<?php echo esc_attr( $product['id'] ); ?>" />
			<input type="hidden" name="size" value="<?php echo esc_attr( $quick_size ); ?>" />
			<input type="hidden" name="color" value="<?php echo esc_attr( $quick_color ); ?>" />
			<input type="hidden" name="redirect" value="<?php echo esc_url( home_url( add_query_arg( array() ) ) ); ?>" />
			<button type="submit" class="flex h-11 w-full items-center justify-center gap-2 bg-ink/95 text-[10px] font-medium tracking-wide2 text-ivory">
				<?php stylist_the_icon( 'plus', 13 ); ?>
				افزودن سریع
			</button>
		</form>
	</div>

	<div class="flex flex-1 flex-col <?php echo $compact ? 'mt-2.5' : 'mt-3.5'; ?>">
		<div class="flex items-start justify-between gap-3 max-sm:block">
			<div class="min-w-0">
				<h3 class="font-display text-[11px] font-semibold leading-snug tracking-wide3 sm:truncate sm:text-[12px]">
					<a href="<?php echo esc_url( $product['url'] ); ?>" class="transition-colors hover:text-taupe"><?php echo esc_html( $product['name'] ); ?></a>
				</h3>
				<p class="mt-0.5 text-[10px] tracking-wide3 text-ink/40"><?php echo esc_html( $product['type_label'] ); ?></p>
			</div>
			<div class="shrink-0 text-end max-sm:mt-1 max-sm:text-start">
				<p class="text-[13px] <?php echo $product['discount'] > 0 ? 'text-coral' : 'text-ink/80'; ?>"><?php echo esc_html( stylist_money( $product['price'] ) ); ?></p>
				<?php if ( $product['compare_at'] ) : ?>
					<p class="text-[11px] text-ink/35 line-through"><?php echo esc_html( stylist_money( $product['compare_at'] ) ); ?></p>
				<?php endif; ?>
			</div>
		</div>

		<div class="mt-2.5 flex items-center gap-1.5" aria-label="رنگ‌های موجود">
			<?php foreach ( array_slice( $product['colors'], 0, 4 ) as $color ) : ?>
				<span title="<?php echo esc_attr( $color['name'] ); ?>" class="h-2.5 w-2.5 rounded-full ring-1 ring-inset ring-ink/15" style="background-color: <?php echo esc_attr( $color['hex'] ); ?>"></span>
			<?php endforeach; ?>
			<?php if ( count( $product['colors'] ) > 4 ) : ?>
				<span class="text-[9px] tracking-wide3 text-ink/40">+<?php echo esc_html( stylist_num( count( $product['colors'] ) - 4 ) ); ?></span>
			<?php endif; ?>
		</div>
	</div>
</article>
