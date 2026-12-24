export type Department = 'women' | 'men' | 'shoes' | 'bags' | 'accessories';

export type ProductType =
  | 'Outerwear'
  | 'Clothing'
  | 'Knitwear'
  | 'Tailoring'
  | 'Shoes'
  | 'Bags'
  | 'Accessories';

export type ColorOption = { name: string; hex: string };

export type Product = {
  id: string;
  slug: string;
  name: string;
  department: Department;
  type: ProductType;
  price: number;
  compareAt?: number;
  images: string[];
  colors: ColorOption[];
  sizes: string[];
  description: string;
  details: string[];
  isNew?: boolean;
  bestseller?: boolean;
  inStock: boolean;
  popularity: number;
  releasedAt: string;
  collections: string[];
};

const CLOTHING_SIZES = ['XS', 'S', 'M', 'L', 'XL'];
const SHOE_SIZES = ['39', '40', '41', '42', '43', '44'];
const ONE_SIZE = ['فری‌سایز'];

const DEPT_EDITORIAL: Record<Department, string> = {
  women: '/images/cat-women.jpg',
  men: '/images/cat-men.jpg',
  shoes: '/images/cat-shoes.jpg',
  bags: '/images/cat-bags.jpg',
  accessories: '/images/cat-accessories.jpg',
};

const gallery = (primary: string, department: Department) => [
  primary,
  DEPT_EDITORIAL[department],
  '/images/story-detail.jpg',
];

const CAMEL = { name: 'شتری', hex: '#a97c50' };
const CHARCOAL = { name: 'زغالی', hex: '#3a3a3a' };
const IVORY = { name: 'استخوانی', hex: '#efe9dd' };
const BLACK = { name: 'مشکی', hex: '#1c1c1c' };
const NAVY = { name: 'سرمه‌ای', hex: '#252f45' };
const TAN = { name: 'عسلی', hex: '#b18962' };
const COGNAC = { name: 'کنیاک', hex: '#8a5a33' };
const OAT = { name: 'شیری', hex: '#d3c4ad' };
const SAND = { name: 'شنی', hex: '#cfc2ae' };
const SKY = { name: 'آبی آسمانی', hex: '#b9c7d2' };

export const products: Product[] = [
  {
    id: 'p01',
    slug: 'brown-wool-coat',
    name: 'پالتو پشمی قهوه‌ای',
    department: 'women',
    type: 'Outerwear',
    price: 5670000,
    compareAt: 7200000,
    images: gallery('/images/prod-01.jpg', 'women'),
    colors: [
      { name: 'شتری', hex: '#8a6242' },
      CHARCOAL,
      IVORY,
    ],
    sizes: CLOTHING_SIZES,
    description:
      'پالتویی با ساختار نرم از پشم دوسر ایتالیایی. شانه‌های افتاده و خطی بلند و راحت، آن را به قطعهٔ آرام و مرکزی کمد زمستانی تبدیل می‌کند.',
    details: [
      '۸۰٪ پشم بکر، ۲۰٪ کشمیر',
      'ساختار دوسر و بدون آستر',
      'دکمه‌های شاخ، جیب‌های Welt عمیق',
      'فقط خشک‌شویی — ساخت پرتغال',
    ],
    isNew: true,
    inStock: true,
    popularity: 88,
    releasedAt: '2026-11-28',
    collections: ['timeless-classics', 'winter-edit'],
  },
  {
    id: 'p02',
    slug: 'plaid-wool-blazer',
    name: 'بلیزر پشمی چهارخانه',
    department: 'women',
    type: 'Tailoring',
    price: 6450000,
    images: gallery('/images/prod-02.jpg', 'women'),
    colors: [NAVY, CHARCOAL],
    sizes: CLOTHING_SIZES,
    description:
      'بلیزری تک‌دکمه با پدینگ نرم و خطی بلندتر که تیزی خیاطی را با راحتی متعادل می‌کند. باز روی بافت بپوشید یا بسته مثل یک کت.',
    details: [
      '۹۸٪ پشم، ۲٪ الاستان',
      'ساختار نیمه‌کانواس',
      'آستر کوپرو، بستن دو دکمه',
      'فقط خشک‌شویی',
    ],
    bestseller: true,
    inStock: true,
    popularity: 95,
    releasedAt: '2026-10-22',
    collections: ['timeless-classics', 'the-minimal-collection'],
  },
  {
    id: 'p03',
    slug: 'alpaca-knit-poncho',
    name: 'پونچو بافت آلپاکا',
    department: 'women',
    type: 'Knitwear',
    price: 3300000,
    images: gallery('/images/prod-03.jpg', 'women'),
    colors: [OAT, { name: 'کرم', hex: '#e9e1d2' }],
    sizes: ONE_SIZE,
    description:
      'پونچوی آلپاکای برس‌خورده با بافت باز و ریزش سخاوتمندانه. یک سایز، روی هر چیزی از پیراهن تا کاپشن چرم.',
    details: [
      '۷۰٪ آلپاکا، ۳۰٪ پشم مرینو',
      'بافت سبدی باز، لبهٔ پرداخت‌شده با دست',
      'شست‌وشوی دستی با آب سرد، خشک کردن خوابیده',
      'ساخت پرو',
    ],
    isNew: true,
    inStock: true,
    popularity: 84,
    releasedAt: '2026-11-21',
    collections: ['winter-edit'],
  },
  {
    id: 'p04',
    slug: 'cotton-crew-sweater',
    name: 'پلیور یقه‌گرد پنبه‌ای',
    department: 'women',
    type: 'Knitwear',
    price: 2850000,
    images: gallery('/images/prod-04.jpg', 'women'),
    colors: [{ name: 'سفید', hex: '#f5f2ea' }, OAT],
    sizes: CLOTHING_SIZES,
    description:
      'پلیوری تمیز و نازک از پنبهٔ آلی فشرده. به‌قدری محکم که فرمش را نگه دارد و به‌قدری سبک که زیر پالتو لایه شود.',
    details: [
      '۱۰۰٪ پنبهٔ آلی فشرده',
      'بافت ریز ۱۴ گیج',
      'یقه و سرآستین کشباف',
      'شست‌وشوی ماشینی با آب سرد، خشک کردن خوابیده',
    ],
    inStock: true,
    popularity: 74,
    releasedAt: '2026-09-14',
    collections: ['the-minimal-collection', 'winter-edit'],
  },
  {
    id: 'p05',
    slug: 'light-blue-trench-coat',
    name: 'بارانی آبی روشن',
    department: 'women',
    type: 'Outerwear',
    price: 7470000,
    images: gallery('/images/prod-05.jpg', 'women'),
    colors: [SKY, SAND],
    sizes: CLOTHING_SIZES,
    description:
      'روایتی مدرن از بارانی، در گاباردین پنبهٔ ضدآب. یقه‌های تمیز، کمربند هم‌جنس و دامنی که کمی پایین‌تر از زانو می‌افتد.',
    details: [
      '۱۰۰٪ گاباردین پنبه، پرداخت ضدآب',
      'کمربند هم‌جنس، پاپیون طوفان، جیب‌های Welt',
      'کمربند جداشدنی، دریچهٔ پشت',
      'فقط خشک‌شویی',
    ],
    isNew: true,
    inStock: true,
    popularity: 90,
    releasedAt: '2026-11-30',
    collections: ['the-minimal-collection'],
  },
  {
    id: 'p06',
    slug: 'burgundy-wool-coat',
    name: 'پالتو پشمی زرشکی',
    department: 'women',
    type: 'Outerwear',
    price: 6750000,
    compareAt: 8400000,
    images: gallery('/images/prod-06.jpg', 'women'),
    colors: [{ name: 'زرشکی', hex: '#5d2433' }, CAMEL],
    sizes: CLOTHING_SIZES,
    description:
      'پالتوی تک‌دکمه از ملتون پشمی متراکم، با برشی بلند و باریک. رنگی که کمدی کاملاً نوترال را زنده می‌کند.',
    details: [
      '۹۰٪ پشم، ۱۰٪ کشمیر ملتون',
      'آستر کامل، یقهٔ نوک‌تیز',
      'بستن سه دکمه، جیب‌های Welt',
      'فقط خشک‌شویی',
    ],
    inStock: true,
    popularity: 82,
    releasedAt: '2026-10-02',
    collections: ['winter-edit', 'timeless-classics'],
  },
  {
    id: 'p07',
    slug: 'pinstripe-wide-leg-trousers',
    name: 'شلوار دم‌پا گشاد راژه',
    department: 'women',
    type: 'Clothing',
    price: 2940000,
    images: gallery('/images/prod-07.jpg', 'women'),
    colors: [{ name: 'راژه', hex: '#2c2c34' }, BLACK],
    sizes: CLOTHING_SIZES,
    description:
      'شلوار کمر‌بلند با دم‌پای گشاد و خط اتوی مرکزی. به‌قدری رسمی برای محل کار و به‌قدری راحت برای آخر هفته.',
    details: [
      '۶۸٪ پشم، ۳۰٪ ویسکوز، ۲٪ الاستان',
      'کمر بلند، دم‌پای گشاد، جیب‌های کناری',
      'بستن با قلاب و دکمه',
      'فقط خشک‌شویی',
    ],
    inStock: true,
    popularity: 71,
    releasedAt: '2026-08-19',
    collections: ['urban-essentials', 'the-minimal-collection'],
  },
  {
    id: 'p08',
    slug: 'oversized-linen-shirt',
    name: 'پیراهن کتان اورسایز',
    department: 'women',
    type: 'Clothing',
    price: 2070000,
    images: gallery('/images/prod-08.jpg', 'women'),
    colors: [IVORY, SAND],
    sizes: CLOTHING_SIZES,
    description:
      'کتان اروپایی شسته‌شده با شانهٔ افتاده و دامن بلند. مثل پیراهن می‌نشیند، مثل یک ژاکت سبک کار می‌کند.',
    details: [
      '۱۰۰٪ کتان اروپایی شسته‌شده',
      'شانهٔ افتاده، دامن منحنی',
      'دکمه‌های صدفی',
      'شست‌وشوی ماشینی با آب سرد، خشک کردن روی بند',
    ],
    inStock: true,
    popularity: 66,
    releasedAt: '2026-06-30',
    collections: ['the-minimal-collection'],
  },
  {
    id: 'p09',
    slug: 'brown-leather-jacket',
    name: 'کاپشن چرم قهوه‌ای',
    department: 'men',
    type: 'Outerwear',
    price: 7470000,
    images: gallery('/images/prod-09.jpg', 'men'),
    colors: [COGNAC, { name: 'قهوه‌ای تیره', hex: '#4a3a2e' }],
    sizes: CLOTHING_SIZES,
    description:
      'کاپشن بلوزونی ساده از پوست نرم بره. خطوط تمیز، یراق هم‌رنگ و فیتی نزدیک به بدن، بدون اینکه تنگ باشد.',
    details: [
      '۱۰۰٪ چرم بره',
      'یراق YKK هم‌رنگ',
      'آستر ویسکوز لایه‌دوزی',
      'فقط شست‌وشو در خشک‌شویی تخصصی چرم',
    ],
    bestseller: true,
    inStock: true,
    popularity: 98,
    releasedAt: '2026-10-11',
    collections: ['urban-essentials', 'timeless-classics'],
  },
  {
    id: 'p10',
    slug: 'olive-utility-jacket',
    name: 'کاپشن یوتیلیتی زیتونی',
    department: 'men',
    type: 'Outerwear',
    price: 5370000,
    images: gallery('/images/prod-10.jpg', 'men'),
    colors: [{ name: 'زیتونی', hex: '#5c5c44' }, SAND],
    sizes: CLOTHING_SIZES,
    description:
      'کاپشن فیلد چهار‌جیبه از توییل پنبهٔ شسته. از همان اولین بار نرم است و جای کافی برای لایهٔ بافت زیرش دارد.',
    details: [
      '۱۰۰٪ توییل پنبه با شست‌وشوی نهایی',
      'چهار جیب وصله‌ای، دکمه‌های کوروزو',
      'کمر با بند تنظیم',
      'شست‌وشوی ماشینی با آب سرد',
    ],
    inStock: true,
    popularity: 78,
    releasedAt: '2026-09-05',
    collections: ['urban-essentials'],
  },
  {
    id: 'p11',
    slug: 'blue-oxford-shirt',
    name: 'پیراهن آکسفورد آبی',
    department: 'men',
    type: 'Clothing',
    price: 2370000,
    images: gallery('/images/prod-11.jpg', 'men'),
    colors: [SKY, { name: 'سفید', hex: '#f7f5f0' }],
    sizes: CLOTHING_SIZES,
    description:
      'آکسفورد امضای ما از پنبهٔ الیاف‌بلند. یقهٔ دکمه‌دار نرم، یک جیب سینه و فیت رگولار تمیز.',
    details: [
      '۱۰۰٪ آکسفورد پنبهٔ الیاف‌بلند',
      'یقهٔ دکمه‌دار، یک جیب',
      'فیت رگولار، پلیسهٔ پشت',
      'شست‌وشوی ماشینی با آب سرد',
    ],
    inStock: true,
    popularity: 72,
    releasedAt: '2026-07-08',
    collections: ['the-minimal-collection'],
  },
  {
    id: 'p12',
    slug: 'denim-trucker-jacket',
    name: 'کاپشن جین تراکر',
    department: 'men',
    type: 'Outerwear',
    price: 3870000,
    images: gallery('/images/prod-12.jpg', 'men'),
    colors: [{ name: 'نیلی', hex: '#3d4f66' }, { name: 'اکرو', hex: '#e3dbc9' }],
    sizes: CLOTHING_SIZES,
    description:
      'تراکر کلاسیک از جین ژاپنی سخت، با برشی کمی باکس‌شکل. دقیقاً همان‌جایی رنگ می‌بازد که آن را تا می‌زنید.',
    details: [
      '۱۰۰٪ جین سلودج ژاپنی',
      'جیب‌های فلاف سینه، تنظیم‌کنندهٔ کناری',
      'پرچ مسی، دوخت هم‌رنگ',
      'شست‌وشوی ماشینی با آب سرد، پشت‌ورو',
    ],
    isNew: true,
    inStock: true,
    popularity: 87,
    releasedAt: '2026-11-18',
    collections: ['urban-essentials', 'modern-streetwear'],
  },
  {
    id: 'p13',
    slug: 'black-leather-biker-jacket',
    name: 'کاپشن چرم بایکر مشکی',
    department: 'men',
    type: 'Outerwear',
    price: 7950000,
    images: gallery('/images/prod-13.jpg', 'men'),
    colors: [BLACK],
    sizes: CLOTHING_SIZES,
    description:
      'بایکر نامتقارن از برهٔ سنگین، با درزهای نرم‌شده. به‌قدری تیز که روی خیاطی بپوشید و به‌قدری ساده که با تی‌شرت جفت شود.',
    details: [
      '۱۰۰٪ چرم برهٔ سنگین',
      'زیپ نامتقارن، یقهٔ دکمه‌ای',
      'آستر لایه‌دوزی، دو جیب زیپ‌دار',
      'فقط شست‌وشو در خشک‌شویی تخصصی چرم',
    ],
    bestseller: true,
    inStock: true,
    popularity: 97,
    releasedAt: '2026-11-02',
    collections: ['timeless-classics', 'modern-streetwear'],
  },
  {
    id: 'p14',
    slug: 'leather-loafers',
    name: 'لوفر چرم',
    department: 'shoes',
    type: 'Shoes',
    price: 4650000,
    compareAt: 5700000,
    images: gallery('/images/prod-14.jpg', 'shoes'),
    colors: [TAN, BLACK],
    sizes: SHOE_SIZES,
    description:
      'لوفری نرم و بی‌آستر روی زیرهٔ چرم باریک. سبک، منعطف و آرام‌شیک، هم با خیاطی و هم با جین.',
    details: [
      'رویهٔ چرم گوسالهٔ ایتالیایی',
      'بدون آستر، پیشانی دست‌دوز',
      'زیرهٔ چرم با لایهٔ لاستیک',
      'بعد از هر بار پوشیدن برس بزنید',
    ],
    bestseller: true,
    inStock: true,
    popularity: 96,
    releasedAt: '2026-10-16',
    collections: ['the-minimal-collection', 'timeless-classics'],
  },
  {
    id: 'p15',
    slug: 'leather-court-sneakers',
    name: 'کتانی چرم کورت',
    department: 'shoes',
    type: 'Shoes',
    price: 3750000,
    images: gallery('/images/prod-15.jpg', 'shoes'),
    colors: [{ name: 'سفید', hex: '#f4f2ec' }, BLACK],
    sizes: SHOE_SIZES,
    description:
      'سیلوئت تمیز کورت از چرم گوسالهٔ تمام‌دانه. دوخت هم‌رنگ، زیرهٔ کاپ‌سول باریک و هیچ چیز دیگر.',
    details: [
      'رویهٔ چرم گوسالهٔ تمام‌دانه',
      'زیرهٔ کاپ‌سول لاستیک طبیعی',
      'آستر و کفی چرم گوساله',
      'با پارچهٔ نرم پاک کنید',
    ],
    isNew: true,
    inStock: true,
    popularity: 93,
    releasedAt: '2026-11-25',
    collections: ['the-minimal-collection', 'urban-essentials'],
  },
  {
    id: 'p16',
    slug: 'suede-trainers',
    name: 'کتانی جیر',
    department: 'shoes',
    type: 'Shoes',
    price: 4050000,
    images: gallery('/images/prod-16.jpg', 'shoes'),
    colors: [{ name: 'طوسی', hex: '#8f8f8d' }, SAND],
    sizes: SHOE_SIZES,
    description:
      'فرم رترو‌رانینگ از جیر برس‌خورده و مش. زیرهٔ میانی بالشتک‌دار که یک روز طولانی شهری را راحت می‌کند.',
    details: [
      'رویهٔ جیر برس‌خورده و مش',
      'زیرهٔ میانی EVA بالشتک‌دار',
      'آستر نساجی، کفی جداشدنی',
      'فقط لکه‌زدایی موضعی',
    ],
    inStock: true,
    popularity: 76,
    releasedAt: '2026-08-24',
    collections: ['urban-essentials', 'modern-streetwear'],
  },
  {
    id: 'p17',
    slug: 'structured-top-handle-bag',
    name: 'کیف دسته‌دار ساختارمند',
    department: 'bags',
    type: 'Bags',
    price: 4470000,
    images: gallery('/images/prod-17.jpg', 'bags'),
    colors: [BLACK, { name: 'خاکی', hex: '#a4907a' }],
    sizes: ONE_SIZE,
    description:
      'کیف دسته‌دار جمع‌وجمع با خطی معماری‌وار و تمیز. جای گوشی، جاکارتی، کلید و یک دفترچهٔ کوچک را دارد.',
    details: [
      'چرم گوسالهٔ ایتالیایی صاف',
      'یراق طلایی مات',
      'آستر جیر، جیب داخلی',
      'بند شانه جداشدنی',
    ],
    isNew: true,
    inStock: true,
    popularity: 92,
    releasedAt: '2026-11-30',
    collections: ['the-minimal-collection', 'timeless-classics'],
  },
  {
    id: 'p18',
    slug: 'woven-leather-tote',
    name: 'توت‌بگ چرم بافت',
    department: 'bags',
    type: 'Bags',
    price: 5550000,
    images: gallery('/images/prod-18.jpg', 'bags'),
    colors: [TAN, COGNAC],
    sizes: ONE_SIZE,
    description:
      'نوارهای چرم دباغی‌شدهٔ گیاهی که با دست بافته شده‌اند، با بدنهٔ نرم و بی‌آستر. به‌قدری بزرگ که لپ‌تاپ و یک جفت کفش دیگر جا شود.',
    details: [
      'چرم دباغی گیاهی دست‌بافت',
      'بدون آستر، ساختار نرم',
      'بستن مغناطیسی، جیب داخلی',
      'ساخت اسپانیا',
    ],
    bestseller: true,
    inStock: true,
    popularity: 89,
    releasedAt: '2026-09-30',
    collections: ['urban-essentials'],
  },
  {
    id: 'p19',
    slug: 'leather-messenger-bag',
    name: 'کیف چرم مسنجر',
    department: 'bags',
    type: 'Bags',
    price: 5850000,
    images: gallery('/images/prod-19.jpg', 'bags'),
    colors: [COGNAC, BLACK],
    sizes: ONE_SIZE,
    description:
      'مسنجر تخت و ضربدری از چرم دباغی گیاهی که با هر سفر پتینه می‌گیرد. لپ‌تاپ ۱۳ اینچ جا می‌شود.',
    details: [
      'چرم تمام‌دانهٔ دباغی گیاهی',
      'قلاب برنجی توپر',
      'آستر توییل پنبه، جیب لپ‌تاپ',
      'بند چرم تنظیم‌شدنی',
    ],
    inStock: true,
    popularity: 68,
    releasedAt: '2026-05-26',
    collections: ['timeless-classics'],
  },
  {
    id: 'p20',
    slug: 'canvas-backpack',
    name: 'کوله‌پشتی کتان',
    department: 'bags',
    type: 'Bags',
    price: 2850000,
    images: gallery('/images/prod-20.jpg', 'bags'),
    colors: [{ name: 'سرمه‌ای', hex: '#26324a' }, BLACK],
    sizes: ONE_SIZE,
    description:
      'کولهٔ روزمرهٔ ساده از کتان سنگین با تزئینات چرم و جیب بالشتک‌دار لپ‌تاپ. برای مسیر خانه تا محل کار، نه کوه.',
    details: [
      'کتان وکس‌خوردهٔ ۱۸ اونس',
      'تزئینات چرم، یراق برنجی',
      'جیب بالشتک‌دار لپ‌تاپ ۱۵ اینچ',
      'فقط لکه‌زدایی موضعی',
    ],
    inStock: true,
    popularity: 63,
    releasedAt: '2026-04-12',
    collections: ['urban-essentials', 'modern-streetwear'],
  },
  {
    id: 'p21',
    slug: 'round-acetate-sunglasses',
    name: 'عینک آفتابی گرد استات',
    department: 'accessories',
    type: 'Accessories',
    price: 2670000,
    images: gallery('/images/prod-21.jpg', 'accessories'),
    colors: [BLACK, { name: 'لاک‌پشتی', hex: '#6b4a2a' }],
    sizes: ONE_SIZE,
    description:
      'فریم گرد که با دست از استات ایتالیایی پولیش شده، با لنزهای کتگوری ۳ و پل سوراخ‌کلیدی راحت.',
    details: [
      'استات ماتزوکلی ایتالیایی',
      'لنز CR-39 کتگوری ۳، محافظت ۱۰۰٪ UV',
      'پرداخت پولیش دستی',
      'همراه با کیف چرم',
    ],
    isNew: true,
    inStock: true,
    popularity: 79,
    releasedAt: '2026-11-08',
    collections: ['the-minimal-collection'],
  },
  {
    id: 'p22',
    slug: 'leather-strap-watch',
    name: 'ساعت بند چرم',
    department: 'accessories',
    type: 'Accessories',
    price: 4350000,
    images: gallery('/images/prod-22.jpg', 'accessories'),
    colors: [TAN, BLACK],
    sizes: ONE_SIZE,
    description:
      'کیس باریک ۳۸ میلی‌متری روی بند چرم ایتالیایی. موتور مکانیکی، صفحهٔ مینیمال و بدون جزئیات اضافه.',
    details: [
      'کیس ۳۸ میلی‌متری استیل مات',
      'موتور کوارتز سوئیسی',
      'بند چرم گوسالهٔ ایتالیایی',
      'مقاوم در برابر آب تا ۵ ATM',
    ],
    inStock: true,
    popularity: 75,
    releasedAt: '2026-06-18',
    collections: ['timeless-classics'],
  },
  {
    id: 'p23',
    slug: 'minimalist-watch',
    name: 'ساعت مینیمال',
    department: 'accessories',
    type: 'Accessories',
    price: 3600000,
    compareAt: 4500000,
    images: gallery('/images/prod-23.jpg', 'accessories'),
    colors: [{ name: 'سفید', hex: '#f2efe9' }, BLACK],
    sizes: ONE_SIZE,
    description:
      'صفحهٔ سفید خالص با کیس استیل مات و بند سیلیکون نرم. به‌قدری سبک که فراموشش کنید و به‌قدری تیز که دیده شود.',
    details: [
      'کیس ۴۰ میلی‌متری استیل مات',
      'موتور کوارتز ژاپنی',
      'بند سیلیکون نرم',
      'مقاوم در برابر آب تا ۳ ATM',
    ],
    inStock: true,
    popularity: 70,
    releasedAt: '2026-03-18',
    collections: ['the-minimal-collection'],
  },
];

export { formatPrice } from '../lib/format';

export const discountPercent = (price: number, compareAt?: number) =>
  compareAt ? Math.round(((compareAt - price) / compareAt) * 100) : 0;

export const getProduct = (slug: string) => products.find((p) => p.slug === slug);

export const getProductById = (id: string) => products.find((p) => p.id === id);

export const newArrivals = [...products]
  .sort((a, b) => +new Date(b.releasedAt) - +new Date(a.releasedAt))
  .slice(0, 8);

export const bestSellers = [...products].sort((a, b) => b.popularity - a.popularity).slice(0, 4);

export const saleProducts = products
  .filter((p) => p.compareAt)
  .sort((a, b) => discountPercent(b.price, b.compareAt) - discountPercent(a.price, a.compareAt))
  .slice(0, 4);

export const relatedProducts = (product: Product, limit = 4) =>
  products
    .filter((p) => p.id !== product.id)
    .sort((a, b) => {
      const score = (p: Product) =>
        (p.department === product.department ? 2 : 0) + (p.type === product.type ? 1 : 0);
      return score(b) - score(a) || b.popularity - a.popularity;
    })
    .slice(0, limit);

export const collectionProducts = (slug: string) => products.filter((p) => p.collections.includes(slug));

export const allColors = Array.from(
  products
    .flatMap((p) => p.colors)
    .reduce((map, color) => map.set(color.name, color), new Map<string, ColorOption>())
    .values(),
);

export const priceBounds = {
  min: Math.min(...products.map((p) => p.price)),
  max: Math.max(...products.map((p) => p.price)),
};
