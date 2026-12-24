export type NavLink = { label: string; to: string };

export const NAV_LINKS: NavLink[] = [
  { label: 'جدیدترین‌ها', to: '/shop?sort=newest' },
  { label: 'زنانه', to: '/shop?department=women' },
  { label: 'مردانه', to: '/shop?department=men' },
  { label: 'کفش', to: '/shop?department=shoes' },
  { label: 'اکسسوری', to: '/shop?department=accessories' },
  { label: 'کالکشن‌ها', to: '/collections' },
  { label: 'حراج', to: '/shop?sale=1' },
];

export type CategoryTile = {
  label: string;
  to: string;
  image: string;
  caption: string;
};

export const CATEGORY_TILES: CategoryTile[] = [
  { label: 'زنانه', to: '/shop?department=women', image: '/images/cat-women.jpg', caption: 'خیاطی، بافت و پالتو' },
  { label: 'مردانه', to: '/shop?department=men', image: '/images/cat-men.jpg', caption: 'کلاسیک‌های مدرن' },
  { label: 'کفش', to: '/shop?department=shoes', image: '/images/cat-shoes.jpg', caption: 'چرم، برای سال‌ها' },
  { label: 'کیف', to: '/shop?department=bags', image: '/images/cat-bags.jpg', caption: 'ساختارمند و روزمره' },
  { label: 'اکسسوری', to: '/shop?department=accessories', image: '/images/cat-accessories.jpg', caption: 'جزئیاتِ تمام‌کننده' },
  { label: 'جدیدترین‌ها', to: '/shop?sort=newest', image: '/images/campaign.jpg', caption: 'دراپ این هفته' },
];

export type Collection = {
  slug: string;
  title: string;
  description: string;
  image: string;
};

export const COLLECTIONS: Collection[] = [
  {
    slug: 'the-minimal-collection',
    title: 'کالکشن مینیمال',
    description: 'فرم‌های آرام، پارچه‌های سنجیده. قطعه‌هایی که هر چیز دیگری را ساده‌تر می‌کنند.',
    image: '/images/col-minimal.jpg',
  },
  {
    slug: 'urban-essentials',
    title: 'ضروری‌های شهری',
    description: 'خیاطیِ غیررسمی و پنبهٔ سنگین برای شهر، بعد از ساعت کاری.',
    image: '/images/col-urban.jpg',
  },
  {
    slug: 'timeless-classics',
    title: 'کلاسیک‌های ماندگار',
    description: 'پوشاک بیرونی و خیاطیِ سرمایه‌ای، ساخته‌شده برای ماندن پس از فصل.',
    image: '/images/col-timeless.jpg',
  },
  {
    slug: 'winter-edit',
    title: 'ادیت زمستان',
    description: 'کشمیر، پشم دوسر و لایه‌هایی که تا پایان زمستان همراه شما هستند.',
    image: '/images/col-winter.jpg',
  },
  {
    slug: 'modern-streetwear',
    title: 'استریت‌ویر مدرن',
    description: 'فرم‌های راحت، پالت‌های تکرنگ، بدون هیاهو.',
    image: '/images/look-3.jpg',
  },
];

export const SERVICE_ITEMS = [
  { label: 'پرطرفدارها', caption: 'همین حالا محبوب', to: '/shop?sort=popular', icon: 'flame' as const },
  { label: 'پرفروش‌ها', caption: 'انتخاب‌های برتر', to: '/shop?sort=popular', icon: 'star' as const },
  { label: 'جدیدترین‌ها', caption: 'استایل‌های تازه', to: '/shop?sort=newest', icon: 'package' as const },
  { label: 'ارسال سریع', caption: 'به سراسر کشور', to: '/info/shipping', icon: 'truck' as const },
];

export const TRUST_ITEMS = [
  { title: 'پرداخت امن', caption: 'صددرصد محافظت‌شده', icon: 'shield' as const },
  { title: 'پشتیبانی ۲۴ ساعته', caption: 'همیشه در دسترس', icon: 'headset' as const },
  { title: 'مرجوعی آسان', caption: '۳۰ روز فرصت بازگشت', icon: 'refresh' as const },
  { title: 'کیفیت پریمیوم', caption: 'بهترین کیفیت', icon: 'badge' as const },
];

export const FOOTER_COLUMNS = [
  {
    title: 'خرید',
    links: [
      { label: 'جدیدترین‌ها', to: '/shop?sort=newest' },
      { label: 'زنانه', to: '/shop?department=women' },
      { label: 'مردانه', to: '/shop?department=men' },
      { label: 'کفش', to: '/shop?department=shoes' },
      { label: 'اکسسوری', to: '/shop?department=accessories' },
      { label: 'حراج', to: '/shop?sale=1' },
    ],
  },
  {
    title: 'خدمات مشتریان',
    links: [
      { label: 'تماس با ما', to: '/info/contact' },
      { label: 'ارسال و تحویل', to: '/info/shipping' },
      { label: 'مرجوعی', to: '/info/returns' },
      { label: 'راهنمای سایز', to: '/info/size-guide' },
      { label: 'سوالات متداول', to: '/info/faqs' },
    ],
  },
  {
    title: 'دربارهٔ ما',
    links: [
      { label: 'داستان ما', to: '/info/our-story' },
      { label: 'کالکشن‌ها', to: '/collections' },
      { label: 'حریم خصوصی', to: '/info/privacy' },
      { label: 'شرایط و قوانین', to: '/info/terms' },
    ],
  },
];

export const SOCIAL_LINKS = [
  { label: 'اینستاگرام', href: 'https://instagram.com' },
  { label: 'پینترست', href: 'https://pinterest.com' },
  { label: 'تیک‌تاک', href: 'https://tiktok.com' },
];
