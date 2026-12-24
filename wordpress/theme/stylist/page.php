<?php
/**
 * Generic page template.
 *
 * Renders the informational pages (returns, shipping, faqs, privacy, terms,
 * contact, our-story, size-guide) with an editorial intro column, a list of the
 * other help pages and the page content — mirroring src/pages/InfoPage.tsx.
 *
 * @package Stylist
 */

if ( ! function_exists( 'stylist_info_pages' ) ) {
	require_once get_template_directory() . '/inc/info-pages.php';
}

get_header();

$stylist_info_pages = stylist_info_pages();

// Eyebrow and intro copy, ported from the React page.
$stylist_info_meta = array(
	'our-story'  => array(
		'eyebrow' => 'دربارهٔ استایلیست',
		'intro'   => 'استایلیست در سال ۲۰۱۴ با یک رَک لباس در استودیویی در کپنهاگ آغاز شد و با یک ایدهٔ سرسختانه: اینکه کمد لباس باید آهسته ساخته شود، از قطعه‌هایی که ارزش تعمیر دارند.',
	),
	'contact'    => array(
		'eyebrow' => 'پشتیبانی مشتریان',
		'intro'   => 'تیم پشتیبانی مشتریان ما ظرف یک روز کاری پاسخ می‌دهد. برای راهنمایی سایز، تعمیر یا پرسشی دربارهٔ سفارش، برای ما بنویسید — یک انسان هر پیام را می‌خواند.',
	),
	'shipping'   => array(
		'eyebrow' => 'تحویل',
		'intro'   => 'سفارش‌ها از کپنهاگ ظرف ۲۴ ساعت، دوشنبه تا جمعه ارسال می‌شوند.',
	),
	'returns'    => array(
		'eyebrow' => 'مرجوعی تا ۳۰ روز',
		'intro'   => 'اگر قطعه‌ای مناسب نبود، ظرف ۳۰ روز آن را بازگردانید — استفاده‌نشده و با برچسب‌های متصل.',
	),
	'size-guide' => array(
		'eyebrow' => 'تن‌خور',
		'intro'   => 'پوشاک ما با فرمی راحت و امروزی برش می‌خورد. اگر میان دو سایز هستید و تن‌خور نزدیک‌تری می‌پسندید، سایز کوچک‌تر را انتخاب کنید.',
	),
	'faqs'       => array(
		'eyebrow' => 'راهنما',
		'intro'   => 'پرسش‌هایی که تیم پشتیبانی مشتریان ما بیشتر از همه پاسخ می‌دهد.',
	),
	'privacy'    => array(
		'eyebrow' => 'حقوقی',
		'intro'   => 'این فروشگاه آزمایشی هیچ اطلاعات شخصی را به سرور ارسال نمی‌کند. سبد خرید، علاقه‌مندی‌ها و سفارش‌های آزمایشی فقط در مرورگر شما ذخیره می‌شوند.',
	),
	'terms'      => array(
		'eyebrow' => 'حقوقی',
		'intro'   => 'خلاصهٔ کوتاه: این یک فروشگاه نمایشی است، نه یک فروشگاه واقعی.',
	),
);
?>

<div class="bg-ivory">
	<div class="shell grid gap-12 py-12 lg:grid-cols-[1fr_2fr] lg:gap-20 lg:py-20">
		<?php
		while ( have_posts() ) :
			the_post();

			$stylist_slug = get_post_field( 'post_name', get_the_ID() );
			$stylist_meta = isset( $stylist_info_meta[ $stylist_slug ] )
				? $stylist_info_meta[ $stylist_slug ]
				: array(
					'eyebrow' => 'استایلیست',
					'intro'   => '',
				);

			$stylist_intro = $stylist_meta['intro'] ? $stylist_meta['intro'] : get_the_excerpt();

			$stylist_content = apply_filters( 'the_content', get_the_content() );

			// Fall back to the bundled copy when the page body is empty.
			if ( '' === trim( wp_strip_all_tags( $stylist_content ) ) && isset( $stylist_info_pages[ $stylist_slug ] ) ) {
				$stylist_content = $stylist_info_pages[ $stylist_slug ]['content'];
			}

			// The contact page keeps the demo message form; nothing is stored or emailed.
			$stylist_contact_sent = false;

			if ( 'contact' === $stylist_slug && isset( $_POST['stylist_contact_nonce'] ) ) {
				$stylist_contact_sent = (bool) wp_verify_nonce(
					sanitize_text_field( wp_unslash( $_POST['stylist_contact_nonce'] ) ),
					'stylist_contact_demo'
				);
			}
			?>
			<div>
				<p class="eyebrow"><?php echo esc_html( $stylist_meta['eyebrow'] ); ?></p>
				<h1 class="mt-3 font-serif text-[clamp(2rem,4vw,3rem)] font-medium leading-none"><?php echo esc_html( get_the_title() ); ?></h1>
				<?php if ( $stylist_intro ) : ?>
					<p class="mt-4 max-w-sm text-sm leading-relaxed text-ink/55"><?php echo esc_html( $stylist_intro ); ?></p>
				<?php endif; ?>

				<?php if ( $stylist_info_pages ) : ?>
					<nav aria-label="صفحات راهنما" class="mt-8 border-t border-line pt-5">
						<ul class="space-y-2">
							<?php foreach ( $stylist_info_pages as $stylist_info_slug => $stylist_info_page ) : ?>
								<?php $stylist_is_current = $stylist_info_slug === $stylist_slug; ?>
								<li>
									<a
										href="<?php echo esc_url( stylist_page_url( $stylist_info_slug ) ); ?>"
										<?php if ( $stylist_is_current ) : ?>aria-current="page"<?php endif; ?>
										class="block text-[11px] uppercase tracking-wide2 transition-colors <?php echo esc_attr( $stylist_is_current ? 'text-ink' : 'text-ink/40 hover:text-ink' ); ?>"
									><?php echo esc_html( $stylist_info_page['title'] ); ?></a>
								</li>
							<?php endforeach; ?>
						</ul>
					</nav>
				<?php endif; ?>
			</div>

			<div>
				<div class="space-y-8 border-t border-line pt-8 text-ink/60">
					<?php echo wp_kses_post( $stylist_content ); ?>
				</div>

				<?php if ( 'contact' === $stylist_slug ) : ?>
					<form method="post" action="<?php echo esc_url( get_permalink() ); ?>#stylist-contact" id="stylist-contact" class="mt-10 border border-line p-6">
						<?php wp_nonce_field( 'stylist_contact_demo', 'stylist_contact_nonce' ); ?>
						<h2 class="text-[11px] font-semibold uppercase tracking-luxe">ارسال پیام</h2>
						<label class="mt-4 block">
							<span class="mb-2 block text-[10px] font-semibold uppercase tracking-wide2 text-ink/45">پیام</span>
							<textarea
								name="stylist_contact_message"
								rows="4"
								required
								placeholder="چطور می‌توانیم کمک کنیم؟"
								class="w-full border border-line bg-ivory px-3 py-2 text-sm outline-none focus:border-ink"
							></textarea>
						</label>
						<button type="submit" class="btn-dark mt-4">
							ارسال پیام
							<?php stylist_the_icon( 'arrow-left', 15 ); ?>
						</button>
						<?php if ( $stylist_contact_sent ) : ?>
							<p class="mt-3 text-[11px] text-ink/55">
								ممنون — در یک فروشگاه واقعی این پیام به استودیو می‌رسید. نسخهٔ آزمایشی ایمیلی ارسال نمی‌کند.
							</p>
						<?php endif; ?>
					</form>
				<?php endif; ?>

				<a href="<?php echo esc_url( stylist_shop_url() ); ?>" class="link-arrow group mt-10 inline-flex">
					ادامهٔ خرید
					<?php stylist_the_icon( 'arrow-left', 14, 'transition-transform duration-300 group-hover:-translate-x-1' ); ?>
				</a>
			</div>
		<?php endwhile; ?>
	</div>
</div>

<?php
get_footer();
