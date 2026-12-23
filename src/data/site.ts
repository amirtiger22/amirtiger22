export type NavLink = { label: string; to: string };

export const NAV_LINKS: NavLink[] = [
  { label: 'New In', to: '/shop?sort=newest' },
  { label: 'Women', to: '/shop?department=women' },
  { label: 'Men', to: '/shop?department=men' },
  { label: 'Shoes', to: '/shop?department=shoes' },
  { label: 'Accessories', to: '/shop?department=accessories' },
  { label: 'Collections', to: '/collections' },
  { label: 'Sale', to: '/shop?sale=1' },
];

export type CategoryTile = {
  label: string;
  to: string;
  image: string;
  caption: string;
};

export const CATEGORY_TILES: CategoryTile[] = [
  { label: 'Women', to: '/shop?department=women', image: '/images/cat-women.jpg', caption: 'Tailoring, knitwear & coats' },
  { label: 'Men', to: '/shop?department=men', image: '/images/cat-men.jpg', caption: 'Modern classics, re-cut' },
  { label: 'Shoes', to: '/shop?department=shoes', image: '/images/cat-shoes.jpg', caption: 'Leather, made to last' },
  { label: 'Bags', to: '/shop?department=bags', image: '/images/cat-bags.jpg', caption: 'Structured everyday pieces' },
  { label: 'Accessories', to: '/shop?department=accessories', image: '/images/cat-accessories.jpg', caption: 'The finishing details' },
  { label: 'New Arrivals', to: '/shop?sort=newest', image: '/images/campaign.jpg', caption: 'This week’s drop' },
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
    title: 'The Minimal Collection',
    description: 'Quiet shapes, considered fabrics. The pieces that make everything else easier.',
    image: '/images/col-minimal.jpg',
  },
  {
    slug: 'urban-essentials',
    title: 'Urban Essentials',
    description: 'Off-duty tailoring and heavyweight cotton for the city, after hours.',
    image: '/images/col-urban.jpg',
  },
  {
    slug: 'timeless-classics',
    title: 'Timeless Classics',
    description: 'Investment outerwear and tailoring built to outlive the season.',
    image: '/images/col-timeless.jpg',
  },
  {
    slug: 'winter-edit',
    title: 'Winter Edit',
    description: 'Cashmere, double-faced wool and the layers that carry you through.',
    image: '/images/col-winter.jpg',
  },
  {
    slug: 'modern-streetwear',
    title: 'Modern Streetwear',
    description: 'Relaxed proportions, tonal palettes, zero noise.',
    image: '/images/look-3.jpg',
  },
];

export const SERVICE_ITEMS = [
  { label: 'Trending Now', caption: 'Hot right now', to: '/shop?sort=popular', icon: 'flame' as const },
  { label: 'Best Sellers', caption: 'Top picks', to: '/shop?sort=popular', icon: 'star' as const },
  { label: 'New Arrivals', caption: 'New styles added', to: '/shop?sort=newest', icon: 'package' as const },
  { label: 'Fast Delivery', caption: 'Across the world', to: '/info/shipping', icon: 'truck' as const },
];

export const TRUST_ITEMS = [
  { title: 'Secure Payment', caption: '100% protected', icon: 'shield' as const },
  { title: '24/7 Support', caption: 'We’re here to help', icon: 'headset' as const },
  { title: 'Easy Returns', caption: '30 days return', icon: 'refresh' as const },
  { title: 'Premium Quality', caption: 'Best quality products', icon: 'badge' as const },
];

export const FOOTER_COLUMNS = [
  {
    title: 'Shopping',
    links: [
      { label: 'New Arrivals', to: '/shop?sort=newest' },
      { label: 'Women', to: '/shop?department=women' },
      { label: 'Men', to: '/shop?department=men' },
      { label: 'Shoes', to: '/shop?department=shoes' },
      { label: 'Accessories', to: '/shop?department=accessories' },
      { label: 'Sale', to: '/shop?sale=1' },
    ],
  },
  {
    title: 'Customer Service',
    links: [
      { label: 'Contact Us', to: '/info/contact' },
      { label: 'Shipping', to: '/info/shipping' },
      { label: 'Returns', to: '/info/returns' },
      { label: 'Size Guide', to: '/info/size-guide' },
      { label: 'FAQs', to: '/info/faqs' },
    ],
  },
  {
    title: 'About',
    links: [
      { label: 'Our Story', to: '/info/our-story' },
      { label: 'Collections', to: '/collections' },
      { label: 'Privacy Policy', to: '/info/privacy' },
      { label: 'Terms & Conditions', to: '/info/terms' },
    ],
  },
];

export const SOCIAL_LINKS = [
  { label: 'Instagram', href: 'https://instagram.com' },
  { label: 'Pinterest', href: 'https://pinterest.com' },
  { label: 'TikTok', href: 'https://tiktok.com' },
];
