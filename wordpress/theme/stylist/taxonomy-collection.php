<?php
/**
 * Single collection (/collection/{slug}/).
 *
 * @package Stylist
 */

get_header();

$term = get_queried_object();

if ( ! $term instanceof WP_Term ) {
	get_footer();
	return;
}

$image    = get_term_meta( $term->term_id, '_stylist_image', true );
$products = stylist_collection_products( $term->slug, 24 );
?>
<section class="relative isolate overflow-hidden bg-navy">
	<div class="absolute inset-0">
		<img src="<?php echo esc_url( stylist_image_url( $image ) ); ?>" alt="<?php echo esc_attr( $term->name ); ?>" class="h-full w-full object-cover" />
	</div>
	<div aria-hidden class="absolute inset-0 bg-gradient-to-l from-navy/90 via-navy/60 to-navy/25"></div>

	<div class="shell relative py-20 lg:py-28">
		<nav aria-label="مسیر" class="flex items-center gap-2 text-[10px] tracking-wide2 text-ivory/55">
			<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="transition-colors hover:text-gold">خانه</a>
			<span aria-hidden>/</span>
			<a href="<?php echo esc_url( stylist_page_url( 'collections' ) ); ?>" class="transition-colors hover:text-gold">کالکشن‌ها</a>
		</nav>

		<h1 class="mt-5 max-w-2xl font-serif text-[clamp(2rem,4.6vw,3.4rem)] font-medium leading-tight text-ivory"><?php echo esc_html( $term->name ); ?></h1>

		<?php if ( $term->description ) : ?>
			<p class="mt-4 max-w-xl text-[14px] leading-[1.9] text-ivory/70"><?php echo esc_html( $term->description ); ?></p>
		<?php endif; ?>

		<p class="mt-6 text-[10px] uppercase tracking-luxe text-ivory/45"><?php echo esc_html( stylist_num( count( $products ) ) ); ?> قطعه</p>
	</div>
</section>

<section class="bg-ivory py-12 lg:py-16">
	<div class="shell">
		<?php if ( $products ) : ?>
			<div class="grid grid-cols-2 gap-x-4 gap-y-9 sm:gap-x-5 md:grid-cols-3 lg:grid-cols-4 lg:gap-x-6 lg:gap-y-12">
				<?php foreach ( $products as $product ) : ?>
					<?php
					get_template_part(
						'template-parts/product/card',
						null,
						array( 'product' => $product )
					);
					?>
				<?php endforeach; ?>
			</div>
		<?php else : ?>
			<div class="mx-auto max-w-md py-20 text-center">
				<p class="font-serif text-2xl font-medium">این کالکشن در حال بازپرسازی است.</p>
				<p class="mt-3 text-[13px] leading-relaxed text-ink/55">
					قطعه‌های این مجموعه تمام شده‌اند. تا رسیدنشان، بقیهٔ فروشگاه را ببینید.
				</p>
				<a href="<?php echo esc_url( stylist_shop_url() ); ?>" class="btn-dark mt-8">مشاهدهٔ همهٔ محصولات</a>
			</div>
		<?php endif; ?>

		<div class="mt-14 text-center">
			<a href="<?php echo esc_url( stylist_page_url( 'collections' ) ); ?>" class="link-arrow">
				همهٔ کالکشن‌ها
				<?php stylist_the_icon( 'arrow-left', 14 ); ?>
			</a>
		</div>
	</div>
</section>

<?php
get_footer();
