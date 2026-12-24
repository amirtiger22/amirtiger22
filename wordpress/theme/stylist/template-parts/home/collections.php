<?php
/**
 * Collections mosaic.
 *
 * @package Stylist
 */

$collections = array_slice( stylist_collections(), 0, 4 );

if ( ! $collections ) {
	return;
}

$spans = array(
	'lg:col-span-7 aspect-[4/5] lg:aspect-[5/6]',
	'lg:col-span-5 aspect-[4/3]',
	'lg:col-span-5 aspect-[4/3]',
	'lg:col-span-7 aspect-[4/5] lg:aspect-[5/4]',
);
?>
<section class="bg-ivory pb-16 lg:pb-24" aria-labelledby="collections-heading">
	<div class="shell">
		<div class="reveal">
			<?php
			get_template_part(
				'template-parts/home/section-header',
				null,
				array(
					'eyebrow'    => 'کالکشن‌های منتخب',
					'id'         => 'collections-heading',
					'title'      => 'گزیده، نه گردآمده',
					'link_label' => 'همهٔ کالکشن‌ها',
					'link_url'   => stylist_page_url( 'collections' ),
				)
			);
			?>
		</div>

		<div class="mt-8 grid gap-3 lg:mt-10 lg:grid-cols-12 lg:gap-4">
			<?php foreach ( $collections as $index => $collection ) : ?>
				<?php
				$image = get_term_meta( $collection->term_id, '_stylist_image', true );
				$span  = isset( $spans[ $index ] ) ? $spans[ $index ] : 'lg:col-span-6 aspect-[4/3]';
				?>
				<a href="<?php echo esc_url( get_term_link( $collection ) ); ?>" class="group relative overflow-hidden bg-mist <?php echo esc_attr( $span ); ?>">
					<img
						src="<?php echo esc_url( stylist_image_url( $image ) ); ?>"
						alt="<?php echo esc_attr( $collection->name ); ?>"
						loading="lazy"
						class="h-full w-full object-cover transition-transform duration-[900ms] ease-luxe group-hover:scale-[1.04]"
					/>
					<span aria-hidden class="absolute inset-0 bg-gradient-to-t from-navy/80 via-navy/20 to-transparent"></span>
					<span class="absolute inset-x-0 bottom-0 p-5 sm:p-7">
						<span class="block font-display text-[10px] font-semibold uppercase tracking-luxe text-gold">
							کالکشن <?php echo esc_html( stylist_num( str_pad( (string) ( $index + 1 ), 2, '0', STR_PAD_LEFT ) ) ); ?>
						</span>
						<span class="mt-2 block font-serif text-2xl font-medium leading-tight text-ivory sm:text-3xl"><?php echo esc_html( $collection->name ); ?></span>
						<?php if ( $collection->description ) : ?>
							<span class="mt-2 hidden max-w-xs text-[12px] leading-relaxed text-ivory/65 sm:block"><?php echo esc_html( $collection->description ); ?></span>
						<?php endif; ?>
						<span class="mt-4 inline-flex items-center gap-2 text-[10px] font-medium uppercase tracking-wide2 text-ivory">
							مشاهدهٔ کالکشن
							<?php stylist_the_icon( 'arrow-left', 13, 'transition-transform duration-300 group-hover:-translate-x-1' ); ?>
						</span>
					</span>
				</a>
			<?php endforeach; ?>
		</div>
	</div>
</section>
