<?php
/**
 * Site header.
 *
 * @package Stylist
 */

$stylist_cart = stylist_cart_totals();
$stylist_current = home_url( add_query_arg( array() ) );
?>
<!doctype html>
<html <?php language_attributes(); ?> dir="rtl">
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>" />
	<meta name="viewport" content="width=device-width, initial-scale=1" />
	<link rel="profile" href="https://gmpg.org/xfn/11" />
	<?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<a class="sr-only focus:not-sr-only focus:absolute focus:z-50 focus:bg-ink focus:p-3 focus:text-ivory" href="#main">رفتن به محتوا</a>

<div class="bg-navy text-ivory">
	<div class="shell flex h-9 items-center justify-center gap-3 text-[10px] font-medium tracking-luxe sm:text-[11px]">
		<span>ارسال رایگان برای سفارش‌های بالای ۲ میلیون تومان</span>
		<span aria-hidden class="hidden h-3 w-px bg-ivory/30 sm:block"></span>
		<span class="hidden sm:inline">کالکشن جدید — همین حالا</span>
	</div>
</div>

<header id="site-header" class="sticky top-0 z-40 border-b border-transparent bg-ivory transition-colors duration-500 ease-luxe">
	<div class="shell flex h-16 items-center justify-between gap-4 lg:h-[76px]">
		<div class="flex items-center gap-3 lg:gap-0">
			<button type="button" data-open-menu aria-label="باز کردن منو" aria-expanded="false" class="-ms-2 flex h-10 w-10 items-center justify-center text-ink transition-colors hover:text-taupe lg:hidden">
				<?php stylist_the_icon( 'menu', 20 ); ?>
			</button>
			<a href="<?php echo esc_url( home_url( '/' ) ); ?>" aria-label="استایلیست — صفحهٔ اصلی" class="flex items-center gap-2">
				<span aria-hidden class="block h-2 w-2 bg-gold"></span>
				<span class="font-display text-[17px] font-black uppercase leading-none tracking-[0.3em] sm:text-[19px]">Stylist</span>
			</a>
		</div>

		<nav aria-label="منوی اصلی" class="hidden items-center gap-7 lg:flex xl:gap-9">
			<?php foreach ( stylist_nav_links() as $link ) : ?>
				<a
					href="<?php echo esc_url( $link['url'] ); ?>"
					data-active="<?php echo esc_attr( stylist_is_current_url( $link['url'] ) ? 'true' : 'false' ); ?>"
					class="nav-link <?php echo ! empty( $link['sale'] ) ? 'text-coral' : ''; ?>"
				><?php echo esc_html( $link['label'] ); ?></a>
			<?php endforeach; ?>
		</nav>

		<div class="flex items-center gap-0.5 sm:gap-1">
			<button type="button" data-open-search aria-label="جست‌وجوی محصولات" class="flex h-10 w-10 items-center justify-center text-ink transition-colors hover:text-taupe">
				<?php stylist_the_icon( 'search', 19 ); ?>
			</button>
			<a href="<?php echo esc_url( stylist_page_url( 'account' ) ); ?>" aria-label="حساب من" class="hidden h-10 w-10 items-center justify-center text-ink transition-colors hover:text-taupe sm:flex">
				<?php stylist_the_icon( 'user', 19 ); ?>
			</a>
			<a href="<?php echo esc_url( stylist_page_url( 'wishlist' ) ); ?>" aria-label="علاقه‌مندی‌ها" data-wishlist-link class="relative flex h-10 w-10 items-center justify-center text-ink transition-colors hover:text-taupe">
				<?php stylist_the_icon( 'heart', 19 ); ?>
				<span data-wishlist-count class="absolute end-1 top-1 hidden h-4 min-w-4 items-center justify-center rounded-full bg-ink px-1 text-[10px] font-semibold text-ivory">۰</span>
			</a>
			<button type="button" data-open-cart aria-label="سبد خرید" class="relative flex h-10 w-10 items-center justify-center text-ink transition-colors hover:text-taupe">
				<?php stylist_the_icon( 'bag', 19 ); ?>
				<span data-cart-count class="absolute end-0.5 top-1 <?php echo $stylist_cart['count'] ? 'flex' : 'hidden'; ?> h-4 min-w-4 items-center justify-center rounded-full bg-coral px-1 text-[10px] font-semibold text-ivory"><?php echo esc_html( stylist_num( $stylist_cart['count'] ) ); ?></span>
			</button>
		</div>
	</div>
</header>

<?php
get_template_part( 'template-parts/layout/mobile-menu' );
get_template_part( 'template-parts/layout/search-overlay' );
get_template_part( 'template-parts/layout/cart-drawer' );
?>

<main id="main">
