<?php
/**
 * All collections (/collections/).
 *
 * @package Stylist
 */

get_header();

$collections = stylist_collections();
?>
<section class="border-b border-line bg-mist/40 py-12 lg:py-16">
	<div class="shell">
		<p class="eyebrow">کالکشن‌ها</p>
		<h1 class="serif-title mt-3 max-w-2xl">مجموعه‌هایی که یک فصل را تعریف می‌کنند.</h1>
		<p class="mt-4 max-w-xl text-[14px] leading-[1.9] text-ink/60">
			هر کالکشن یک ایدهٔ ساده است: چند قطعهٔ درست، در رنگ‌هایی که با هم حرف می‌زنند و برش‌هایی که
			سال‌ها می‌مانند.
		</p>
	</div>
</section>

<section class="bg-ivory py-12 lg:py-16">
	<div class="shell">
		<?php if ( $collections ) : ?>
			<div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
				<?php foreach ( $collections as $collection ) : ?>
					<?php
					$image = get_term_meta( $collection->term_id, '_stylist_image', true );
					$count = (int) $collection->count;
					?>
					<a href="<?php echo esc_url( get_term_link( $collection ) ); ?>" class="group flex flex-col overflow-hidden border border-line bg-ivory transition-colors hover:border-ink/30">
						<span class="relative block aspect-[4/5] overflow-hidden bg-mist">
							<img
								src="<?php echo esc_url( stylist_image_url( $image ) ); ?>"
								alt="<?php echo esc_attr( $collection->name ); ?>"
								loading="lazy"
								class="h-full w-full object-cover transition-transform duration-[900ms] ease-luxe group-hover:scale-[1.04]"
							/>
							<span aria-hidden class="absolute inset-0 bg-gradient-to-t from-navy/60 via-transparent to-transparent"></span>
						</span>
						<span class="flex flex-1 flex-col p-5">
							<span class="font-serif text-xl font-medium leading-tight"><?php echo esc_html( $collection->name ); ?></span>
							<?php if ( $collection->description ) : ?>
								<span class="mt-2 text-[12px] leading-relaxed text-ink/55"><?php echo esc_html( $collection->description ); ?></span>
							<?php endif; ?>
							<span class="mt-4 inline-flex items-center gap-2 text-[10px] font-medium uppercase tracking-wide2 text-ink">
								<?php echo esc_html( stylist_num( $count ) ); ?> قطعه
								<?php stylist_the_icon( 'arrow-left', 13, 'transition-transform duration-300 group-hover:-translate-x-1' ); ?>
							</span>
						</span>
					</a>
				<?php endforeach; ?>
			</div>
		<?php else : ?>
			<p class="py-16 text-center text-[14px] text-ink/55">
				کالکشن‌ها در حال بازچینش هستند. به‌زودی برمی‌گردند.
			</p>
		<?php endif; ?>
	</div>
</section>

<?php
get_footer();
