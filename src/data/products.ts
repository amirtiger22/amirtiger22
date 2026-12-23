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
const ONE_SIZE = ['One Size'];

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

const CAMEL = { name: 'Camel', hex: '#a97c50' };
const CHARCOAL = { name: 'Charcoal', hex: '#3a3a3a' };
const IVORY = { name: 'Ivory', hex: '#efe9dd' };
const BLACK = { name: 'Black', hex: '#1c1c1c' };
const NAVY = { name: 'Navy', hex: '#252f45' };
const TAN = { name: 'Tan', hex: '#b18962' };
const COGNAC = { name: 'Cognac', hex: '#8a5a33' };
const OAT = { name: 'Oat', hex: '#d3c4ad' };
const SAND = { name: 'Sand', hex: '#cfc2ae' };
const SKY = { name: 'Sky', hex: '#b9c7d2' };

export const products: Product[] = [
  {
    id: 'p01',
    slug: 'brown-wool-coat',
    name: 'Brown Wool Coat',
    department: 'women',
    type: 'Outerwear',
    price: 189,
    compareAt: 240,
    images: gallery('/images/prod-01.jpg', 'women'),
    colors: [
      { name: 'Camel', hex: '#8a6242' },
      CHARCOAL,
      IVORY,
    ],
    sizes: CLOTHING_SIZES,
    description:
      'A softly structured coat in double-faced Italian wool. Dropped shoulders and a long, relaxed line make it the quiet centrepiece of a winter wardrobe.',
    details: [
      '80% virgin wool, 20% cashmere',
      'Double-faced, unlined construction',
      'Horn buttons, deep welt pockets',
      'Dry clean only — made in Portugal',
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
    name: 'Plaid Wool Blazer',
    department: 'women',
    type: 'Tailoring',
    price: 215,
    images: gallery('/images/prod-02.jpg', 'women'),
    colors: [NAVY, CHARCOAL],
    sizes: CLOTHING_SIZES,
    description:
      'Single-breasted and softly padded, with a longer line that balances sharp tailoring against ease. Wear it open over knitwear or closed as a jacket.',
    details: [
      '98% wool, 2% elastane',
      'Half-canvassed construction',
      'Cupro lining, two-button front',
      'Dry clean only',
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
    name: 'Alpaca Knit Poncho',
    department: 'women',
    type: 'Knitwear',
    price: 110,
    images: gallery('/images/prod-03.jpg', 'women'),
    colors: [OAT, { name: 'Cream', hex: '#e9e1d2' }],
    sizes: ONE_SIZE,
    description:
      'A brushed alpaca poncho with an open weave and a generous drape. One size, worn over everything from shirting to a leather jacket.',
    details: [
      '70% alpaca, 30% merino wool',
      'Open basket weave, hand-finished hem',
      'Hand wash cold, dry flat',
      'Made in Peru',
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
    name: 'Cotton Crew Sweater',
    department: 'women',
    type: 'Knitwear',
    price: 95,
    images: gallery('/images/prod-04.jpg', 'women'),
    colors: [{ name: 'White', hex: '#f5f2ea' }, OAT],
    sizes: CLOTHING_SIZES,
    description:
      'A clean, fine-gauge crew in compact organic cotton. Substantial enough to hold its shape, light enough to layer under a coat.',
    details: [
      '100% organic compact cotton',
      'Fine 14-gauge knit',
      'Ribbed crew neck and cuffs',
      'Machine wash cold, dry flat',
    ],
    inStock: true,
    popularity: 74,
    releasedAt: '2026-09-14',
    collections: ['the-minimal-collection', 'winter-edit'],
  },
  {
    id: 'p05',
    slug: 'light-blue-trench-coat',
    name: 'Light Blue Trench Coat',
    department: 'women',
    type: 'Outerwear',
    price: 249,
    images: gallery('/images/prod-05.jpg', 'women'),
    colors: [SKY, SAND],
    sizes: CLOTHING_SIZES,
    description:
      'A modern take on the trench in water-repellent cotton gabardine. Clean lapels, a self belt and a hem that falls just below the knee.',
    details: [
      '100% cotton gabardine, water-repellent finish',
      'Self belt, storm flap, welt pockets',
      'Removable belt, back vent',
      'Dry clean only',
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
    name: 'Burgundy Wool Coat',
    department: 'women',
    type: 'Outerwear',
    price: 225,
    compareAt: 280,
    images: gallery('/images/prod-06.jpg', 'women'),
    colors: [{ name: 'Burgundy', hex: '#5d2433' }, CAMEL],
    sizes: CLOTHING_SIZES,
    description:
      'A single-breasted coat in dense wool melton, cut long and lean. The kind of colour that lifts an entirely neutral wardrobe.',
    details: [
      '90% wool, 10% cashmere melton',
      'Full lining, notch lapel',
      'Three-button front, welt pockets',
      'Dry clean only',
    ],
    inStock: true,
    popularity: 82,
    releasedAt: '2026-10-02',
    collections: ['winter-edit', 'timeless-classics'],
  },
  {
    id: 'p07',
    slug: 'pinstripe-wide-leg-trousers',
    name: 'Pinstripe Wide-Leg Trousers',
    department: 'women',
    type: 'Clothing',
    price: 98,
    images: gallery('/images/prod-07.jpg', 'women'),
    colors: [{ name: 'Pinstripe', hex: '#2c2c34' }, BLACK],
    sizes: CLOTHING_SIZES,
    description:
      'High-waisted trousers with a fluid wide leg and a pressed centre crease. Tailored enough for the office, easy enough for the weekend.',
    details: [
      '68% wool, 30% viscose, 2% elastane',
      'High rise, wide leg, side pockets',
      'Hook-and-bar closure',
      'Dry clean only',
    ],
    inStock: true,
    popularity: 71,
    releasedAt: '2026-08-19',
    collections: ['urban-essentials', 'the-minimal-collection'],
  },
  {
    id: 'p08',
    slug: 'oversized-linen-shirt',
    name: 'Oversized Linen Shirt',
    department: 'women',
    type: 'Clothing',
    price: 69,
    images: gallery('/images/prod-08.jpg', 'women'),
    colors: [IVORY, SAND],
    sizes: CLOTHING_SIZES,
    description:
      'Washed European linen with a dropped shoulder and a longline hem. Wears like a shirt, works like a light jacket.',
    details: [
      '100% washed European linen',
      'Dropped shoulder, curved hem',
      'Mother-of-pearl buttons',
      'Machine wash cold, line dry',
    ],
    inStock: true,
    popularity: 66,
    releasedAt: '2026-06-30',
    collections: ['the-minimal-collection'],
  },
  {
    id: 'p09',
    slug: 'brown-leather-jacket',
    name: 'Brown Leather Jacket',
    department: 'men',
    type: 'Outerwear',
    price: 249,
    images: gallery('/images/prod-09.jpg', 'men'),
    colors: [COGNAC, { name: 'Espresso', hex: '#4a3a2e' }],
    sizes: CLOTHING_SIZES,
    description:
      'A pared-back blouson in supple lambskin. Clean lines, tonal hardware and a fit that is close without being tight.',
    details: [
      '100% lambskin leather',
      'Tonal YKK hardware',
      'Quilted viscose lining',
      'Leather specialist clean only',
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
    name: 'Olive Utility Jacket',
    department: 'men',
    type: 'Outerwear',
    price: 179,
    images: gallery('/images/prod-10.jpg', 'men'),
    colors: [{ name: 'Olive', hex: '#5c5c44' }, SAND],
    sizes: CLOTHING_SIZES,
    description:
      'A four-pocket field jacket in washed cotton twill. Soft from the first wear, with room to layer a knit underneath.',
    details: [
      '100% garment-washed cotton twill',
      'Four patch pockets, corozo buttons',
      'Drawcord waist',
      'Machine wash cold',
    ],
    inStock: true,
    popularity: 78,
    releasedAt: '2026-09-05',
    collections: ['urban-essentials'],
  },
  {
    id: 'p11',
    slug: 'blue-oxford-shirt',
    name: 'Blue Oxford Shirt',
    department: 'men',
    type: 'Clothing',
    price: 79,
    images: gallery('/images/prod-11.jpg', 'men'),
    colors: [SKY, { name: 'White', hex: '#f7f5f0' }],
    sizes: CLOTHING_SIZES,
    description:
      'Our signature oxford in long-staple cotton. A soft button-down collar, a single chest pocket and a clean, regular fit.',
    details: [
      '100% long-staple cotton oxford',
      'Button-down collar, single pocket',
      'Regular fit, box pleat back',
      'Machine wash cold',
    ],
    inStock: true,
    popularity: 72,
    releasedAt: '2026-07-08',
    collections: ['the-minimal-collection'],
  },
  {
    id: 'p12',
    slug: 'denim-trucker-jacket',
    name: 'Denim Trucker Jacket',
    department: 'men',
    type: 'Outerwear',
    price: 129,
    images: gallery('/images/prod-12.jpg', 'men'),
    colors: [{ name: 'Indigo', hex: '#3d4f66' }, { name: 'Ecru', hex: '#e3dbc9' }],
    sizes: CLOTHING_SIZES,
    description:
      'A classic trucker in rigid Japanese denim, cut slightly boxy. It will fade exactly where you fold it, and only where you fold it.',
    details: [
      '100% Japanese selvedge denim',
      'Chest flap pockets, side adjusters',
      'Copper rivets, tonal stitching',
      'Machine wash cold, inside out',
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
    name: 'Black Leather Biker Jacket',
    department: 'men',
    type: 'Outerwear',
    price: 265,
    images: gallery('/images/prod-13.jpg', 'men'),
    colors: [BLACK],
    sizes: CLOTHING_SIZES,
    description:
      'An asymmetric biker in heavy lambskin, softened at the seams. Sharp enough to wear over tailoring, simple enough for a tee.',
    details: [
      '100% heavy lambskin leather',
      'Asymmetric zip, snap-down lapels',
      'Quilted lining, two zip pockets',
      'Leather specialist clean only',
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
    name: 'Leather Loafers',
    department: 'shoes',
    type: 'Shoes',
    price: 155,
    compareAt: 190,
    images: gallery('/images/prod-14.jpg', 'shoes'),
    colors: [TAN, BLACK],
    sizes: SHOE_SIZES,
    description:
      'A soft unlined loafer on a slim leather sole. Light, flexible and quietly elegant with tailoring or denim.',
    details: [
      'Italian calf leather upper',
      'Unlined, hand-stitched apron',
      'Leather sole with rubber insert',
      'Brush after wear',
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
    name: 'Leather Court Sneakers',
    department: 'shoes',
    type: 'Shoes',
    price: 125,
    images: gallery('/images/prod-15.jpg', 'shoes'),
    colors: [{ name: 'White', hex: '#f4f2ec' }, BLACK],
    sizes: SHOE_SIZES,
    description:
      'A clean court silhouette in full-grain calf leather. Tonal stitching, a slim cupsole and nothing else.',
    details: [
      'Full-grain calf leather upper',
      'Natural rubber cupsole',
      'Calf leather lining and insole',
      'Wipe clean with a soft cloth',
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
    name: 'Suede Trainers',
    department: 'shoes',
    type: 'Shoes',
    price: 135,
    images: gallery('/images/prod-16.jpg', 'shoes'),
    colors: [{ name: 'Grey', hex: '#8f8f8d' }, SAND],
    sizes: SHOE_SIZES,
    description:
      'Retro-running proportions in brushed suede and mesh. A cushioned midsole that makes a long city day easy.',
    details: [
      'Brushed suede and mesh upper',
      'Cushioned EVA midsole',
      'Textile lining, removable insole',
      'Spot clean only',
    ],
    inStock: true,
    popularity: 76,
    releasedAt: '2026-08-24',
    collections: ['urban-essentials', 'modern-streetwear'],
  },
  {
    id: 'p17',
    slug: 'structured-top-handle-bag',
    name: 'Structured Top-Handle Bag',
    department: 'bags',
    type: 'Bags',
    price: 149,
    images: gallery('/images/prod-17.jpg', 'bags'),
    colors: [BLACK, { name: 'Taupe', hex: '#a4907a' }],
    sizes: ONE_SIZE,
    description:
      'A compact top-handle bag with a clean architectural line. Fits a phone, cardholder, keys and a small notebook.',
    details: [
      'Smooth Italian calf leather',
      'Brushed gold hardware',
      'Suede lining, interior slip pocket',
      'Detachable shoulder strap',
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
    name: 'Woven Leather Tote',
    department: 'bags',
    type: 'Bags',
    price: 185,
    images: gallery('/images/prod-18.jpg', 'bags'),
    colors: [TAN, COGNAC],
    sizes: ONE_SIZE,
    description:
      'Hand-woven strips of vegetable-tanned leather, finished with a soft unlined body. Generous enough for a laptop and a change of shoes.',
    details: [
      'Hand-woven vegetable-tanned leather',
      'Unlined, soft structure',
      'Magnetic closure, interior pocket',
      'Made in Spain',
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
    name: 'Leather Messenger Bag',
    department: 'bags',
    type: 'Bags',
    price: 195,
    images: gallery('/images/prod-19.jpg', 'bags'),
    colors: [COGNAC, BLACK],
    sizes: ONE_SIZE,
    description:
      'A flat, cross-body messenger in vegetable-tanned leather that develops a patina with every trip. Fits a 13-inch laptop.',
    details: [
      'Vegetable-tanned full-grain leather',
      'Solid brass buckle',
      'Cotton twill lining, laptop sleeve',
      'Adjustable leather strap',
    ],
    inStock: true,
    popularity: 68,
    releasedAt: '2026-05-26',
    collections: ['timeless-classics'],
  },
  {
    id: 'p20',
    slug: 'canvas-backpack',
    name: 'Canvas Backpack',
    department: 'bags',
    type: 'Bags',
    price: 95,
    images: gallery('/images/prod-20.jpg', 'bags'),
    colors: [{ name: 'Navy', hex: '#26324a' }, BLACK],
    sizes: ONE_SIZE,
    description:
      'A pared-back daypack in heavyweight canvas with leather trims and a padded laptop sleeve. Built for the commute, not the trail.',
    details: [
      '18oz waxed cotton canvas',
      'Leather trims, brass hardware',
      'Padded 15-inch laptop sleeve',
      'Spot clean only',
    ],
    inStock: true,
    popularity: 63,
    releasedAt: '2026-04-12',
    collections: ['urban-essentials', 'modern-streetwear'],
  },
  {
    id: 'p21',
    slug: 'round-acetate-sunglasses',
    name: 'Round Acetate Sunglasses',
    department: 'accessories',
    type: 'Accessories',
    price: 89,
    images: gallery('/images/prod-21.jpg', 'accessories'),
    colors: [BLACK, { name: 'Tortoise', hex: '#6b4a2a' }],
    sizes: ONE_SIZE,
    description:
      'A round frame hand-polished from Italian acetate, with category-3 lenses and a comfortable keyhole bridge.',
    details: [
      'Italian Mazzucchelli acetate',
      'Category 3 CR-39 lenses, 100% UV',
      'Hand-polished finish',
      'Includes leather case',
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
    name: 'Leather Strap Watch',
    department: 'accessories',
    type: 'Accessories',
    price: 145,
    images: gallery('/images/prod-22.jpg', 'accessories'),
    colors: [TAN, BLACK],
    sizes: ONE_SIZE,
    description:
      'A slim 38mm case on an Italian leather strap. Mechanical movement, minimal dial, no unnecessary detail.',
    details: [
      '38mm brushed stainless case',
      'Swiss quartz movement',
      'Italian calf leather strap',
      'Water resistant to 5 ATM',
    ],
    inStock: true,
    popularity: 75,
    releasedAt: '2026-06-18',
    collections: ['timeless-classics'],
  },
  {
    id: 'p23',
    slug: 'minimalist-watch',
    name: 'Minimalist Watch',
    department: 'accessories',
    type: 'Accessories',
    price: 120,
    compareAt: 150,
    images: gallery('/images/prod-23.jpg', 'accessories'),
    colors: [{ name: 'White', hex: '#f2efe9' }, BLACK],
    sizes: ONE_SIZE,
    description:
      'A pure white dial with a brushed steel case and a soft silicone strap. Light enough to forget, sharp enough to notice.',
    details: [
      '40mm brushed stainless case',
      'Japanese quartz movement',
      'Soft-touch silicone strap',
      'Water resistant to 3 ATM',
    ],
    inStock: true,
    popularity: 70,
    releasedAt: '2026-03-18',
    collections: ['the-minimal-collection'],
  },
];

export const formatPrice = (value: number) =>
  `$${value.toLocaleString('en-US', { maximumFractionDigits: 0 })}`;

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
