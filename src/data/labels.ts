import type { Department, ProductType } from './products';

export const DEPARTMENT_LABELS: Record<Department, string> = {
  women: 'زنانه',
  men: 'مردانه',
  shoes: 'کفش',
  bags: 'کیف',
  accessories: 'اکسسوری',
};

export const TYPE_LABELS: Record<ProductType, string> = {
  Outerwear: 'کاپشن و پالتو',
  Clothing: 'پوشاک',
  Knitwear: 'بافت',
  Tailoring: 'خیاطی',
  Shoes: 'کفش',
  Bags: 'کیف',
  Accessories: 'اکسسوری',
};

export const SORT_LABELS: Record<string, string> = {
  featured: 'پیشنهاد ما',
  newest: 'جدیدترین',
  'price-asc': 'ارزان‌ترین',
  'price-desc': 'گران‌ترین',
  popular: 'محبوب‌ترین',
};
