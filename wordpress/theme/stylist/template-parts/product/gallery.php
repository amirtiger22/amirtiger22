<?php
/**
 * Product gallery: one main image plus a thumbnail switcher.
 *
 * The theme JS swaps the main image when a `data-gallery-thumb` button is
 * clicked, using its `data-src` value.
 *
 * @package Stylist
 *
 * @var array $args Template args: product.
 */

$product = isset( $args['product'] ) ? $args['product'] : null;

if ( ! $product ) {
	return;
}

$images = isset( $product['images'] ) && is_array( $product['images'] ) ? array_values( array_filter( $product['images'] ) ) : array();
$count  = max( 1, count( $images ) );
?>
<div class="product-gallery" data-gallery>
	<div class="card-media relative aspect-[4/5]">
		<img
			data-gallery-main
			src="<?php echo esc_url( stylist_product_image( $product, 0, 'large' ) ); ?>"
			alt="<?php echo esc_attr( $product['name'] . ' — نمای ' . stylist_num( 1 ) ); ?>"
			class="h-full w-full object-cover"
		/>

		<?php if ( $product['is_new'] || $product['discount'] > 0 ) : ?>
			<div class="pointer-events-none absolute start-4 top-4 flex flex-col items-start gap-1.5">
				<?php if ( $product['is_new'] ) : ?>
					<span class="bg-ink px-2.5 py-1 text-[9px] font-semibold uppercase tracking-wide2 text-ivory">جدید</span>
				<?php endif; ?>
				<?php if ( $product['discount'] > 0 ) : ?>
					<span class="bg-coral px-2.5 py-1 text-[9px] font-semibold uppercase tracking-wide2 text-ivory"><?php echo esc_html( stylist_num( $product['discount'] ) ); ?>٪ تخفیف</span>
				<?php endif; ?>
			</div>
		<?php endif; ?>
	</div>

	<?php if ( $count > 1 ) : ?>
		<div class="mt-3 grid grid-cols-3 gap-3">
			<?php for ( $index = 0; $index < $count; $index++ ) : ?>
				<?php $is_active = 0 === $index; ?>
				<button
					type="button"
					data-gallery-thumb
					data-src="<?php echo esc_url( stylist_product_image( $product, $index, 'large' ) ); ?>"
					data-active="<?php echo esc_attr( $is_active ? 'true' : 'false' ); ?>"
					aria-label="<?php echo esc_attr( 'نمایش تصویر ' . stylist_num( $index + 1 ) ); ?>"
					aria-pressed="<?php echo esc_attr( $is_active ? 'true' : 'false' ); ?>"
					class="overflow-hidden border bg-mist transition-all <?php echo $is_active ? 'border-ink' : 'border-transparent hover:border-ink/30'; ?>"
				>
					<img
						src="<?php echo esc_url( stylist_product_image( $product, $index, 'stylist-card' ) ); ?>"
						alt=""
						loading="lazy"
						decoding="async"
						class="aspect-square w-full object-cover"
					/>
				</button>
			<?php endfor; ?>
		</div>
	<?php endif; ?>
</div>
