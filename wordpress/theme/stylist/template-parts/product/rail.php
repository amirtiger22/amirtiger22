<?php
/**
 * Product rail (horizontal scroll on mobile, grid on desktop).
 *
 * @package Stylist
 *
 * @var array $args products, columns.
 */

$products = isset( $args['products'] ) ? $args['products'] : array();

if ( ! $products ) {
	return;
}
?>
<div class="no-scrollbar -mx-5 flex snap-x snap-mandatory gap-4 overflow-x-auto px-5 pb-2 sm:mx-0 sm:grid sm:grid-cols-2 sm:gap-x-5 sm:gap-y-9 sm:overflow-visible sm:px-0 md:grid-cols-3 lg:grid-cols-4 lg:gap-x-6">
	<?php foreach ( $products as $product ) : ?>
		<div class="w-[62%] shrink-0 snap-start sm:w-auto">
			<?php
			get_template_part(
				'template-parts/product/card',
				null,
				array(
					'product' => $product,
					'compact' => true,
				)
			);
			?>
		</div>
	<?php endforeach; ?>
</div>
