import { useEffect, useState } from 'react';
import { Link, useParams } from 'react-router-dom';
import {
  ChevronDown,
  Heart,
  Minus,
  Plus,
  RefreshCcw,
  ShieldCheck,
  Truck,
} from 'lucide-react';
import { discountPercent, getProduct, relatedProducts } from '../data/products';
import { formatPrice, toPersianDigits } from '../lib/format';
import { DEPARTMENT_LABELS, TYPE_LABELS } from '../data/labels';
import { useStore } from '../store/StoreProvider';
import ProductGrid from '../components/product/ProductGrid';
import NotFound from './NotFound';

const ACCORDIONS = [
  {
    title: 'جزئیات و ترکیب',
    body: 'هر قطعه در تعداد محدود و از الیاف طبیعی قابل‌ردیابی برش خورده است. ترکیب کامل، محل تولید و دستور نگهداری در همین صفحه آمده است — اگر به اندازه‌ها نیاز دارید، راهنمای سایز جدول کامل را در اختیارتان می‌گذارد.',
  },
  {
    title: 'ارسال و مرجوعی',
    body: 'ارسال رایگان برای سفارش‌های بالای ۲ میلیون تومان، با تحویل تا ۲۴ ساعت. مرجوعی تا ۳۰ روز رایگان است، به شرط استفاده‌نشدن و همراه با برچسب‌ها.',
  },
  {
    title: 'نگهداری و تعمیر',
    body: 'بافت‌ها را تاشده نگه دارید، هرگز آویزان نکنید. تعمیر پوشاک بیرونی و محصولات چرمی برای تمام عمر قطعه انجام می‌شود — با استودیو در تماس باشید تا هماهنگ کنیم.',
  },
];

export default function ProductDetail() {
  const { slug = '' } = useParams();
  const product = getProduct(slug);
  const { addToCart, toggleWishlist, isWishlisted, setCartOpen } = useStore();

  const [activeImage, setActiveImage] = useState(0);
  const [size, setSize] = useState<string | null>(null);
  const [color, setColor] = useState(product?.colors[0]?.name ?? '');
  const [qty, setQty] = useState(1);
  const [sizeError, setSizeError] = useState(false);
  const [openAccordion, setOpenAccordion] = useState(0);

  useEffect(() => {
    setActiveImage(0);
    setSize(null);
    setQty(1);
    setSizeError(false);
    setColor(product?.colors[0]?.name ?? '');
  }, [slug, product]);

  if (!product) return <NotFound />;

  const discount = discountPercent(product.price, product.compareAt);
  const saved = isWishlisted(product.id);
  const related = relatedProducts(product);

  const add = () => {
    if (!size) {
      setSizeError(true);
      return;
    }
    addToCart(product, size, color, qty);
    setCartOpen(true);
  };

  return (
    <div className="bg-ivory">
      <div className="shell pt-6">
        <nav aria-label="مسیر صفحه" className="text-[10px] uppercase tracking-wide3 text-ink/40">
          <Link to="/" className="transition-colors hover:text-ink">
            خانه
          </Link>
          <span className="mx-2">/</span>
          <Link to={`/shop?department=${product.department}`} className="transition-colors hover:text-ink">
            {DEPARTMENT_LABELS[product.department]}
          </Link>
          <span className="mx-2">/</span>
          <span className="text-ink/70">{product.name}</span>
        </nav>
      </div>

      <div className="shell grid gap-10 pb-16 pt-6 lg:grid-cols-[1.08fr_0.92fr] lg:gap-16 lg:pb-24 lg:pt-8">
        <div>
          <div className="relative overflow-hidden bg-mist">
            <img
              src={product.images[activeImage]}
              alt={`${product.name} — نمای ${toPersianDigits(activeImage + 1)}`}
              className="aspect-[4/5] w-full object-cover"
            />
            {discount > 0 && (
              <span className="absolute start-4 top-4 bg-coral px-2.5 py-1 text-[9px] font-semibold uppercase tracking-wide2 text-ivory">
                {toPersianDigits(discount)}٪ تخفیف
              </span>
            )}
          </div>

          <div className="mt-3 grid grid-cols-3 gap-3">
            {product.images.map((image, index) => (
              <button
                key={image + index}
                type="button"
                onClick={() => setActiveImage(index)}
                aria-label={`نمایش تصویر ${toPersianDigits(index + 1)}`}
                aria-pressed={activeImage === index}
                className={`overflow-hidden bg-mist transition-all ${
                  activeImage === index ? 'ring-1 ring-ink' : 'opacity-70 hover:opacity-100'
                }`}
              >
                <img
                  src={image}
                  alt=""
                  loading="lazy"
                  className="aspect-square w-full object-cover"
                />
              </button>
            ))}
          </div>
        </div>

        <div className="lg:sticky lg:top-24 lg:self-start">
          <p className="eyebrow">{TYPE_LABELS[product.type]}</p>
          <h1 className="mt-3 font-display text-[clamp(1.7rem,3vw,2.6rem)] font-extrabold uppercase leading-[1.05] tracking-tight">
            {product.name}
          </h1>

          <div className="mt-4 flex flex-wrap items-center gap-3">
            <span className={`text-lg ${discount > 0 ? 'text-coral' : ''}`}>{formatPrice(product.price)}</span>
            {product.compareAt && (
              <span className="text-sm text-ink/35 line-through">{formatPrice(product.compareAt)}</span>
            )}
            <span className="flex items-center gap-1.5 text-[10px] uppercase tracking-wide3 text-ink/45">
              <span aria-hidden className={`h-1.5 w-1.5 rounded-full ${product.inStock ? 'bg-green-600' : 'bg-coral'}`} />
              {product.inStock ? 'موجود' : 'ناموجود'}
            </span>
          </div>

          <p className="mt-6 max-w-md text-[14px] leading-[1.75] text-ink/65">{product.description}</p>

          <div className="mt-7">
            <div className="flex items-center justify-between">
              <p className="text-[10px] font-semibold uppercase tracking-wide2 text-ink/50">
                رنگ — <span className="text-ink">{color}</span>
              </p>
            </div>
            <div className="mt-3 flex flex-wrap gap-2.5">
              {product.colors.map((option) => (
                <button
                  key={option.name}
                  type="button"
                  onClick={() => setColor(option.name)}
                  aria-pressed={color === option.name}
                  aria-label={option.name}
                  title={option.name}
                  className={`h-9 w-9 rounded-full ring-1 ring-inset ring-ink/15 transition-all ${
                    color === option.name ? 'outline outline-1 outline-offset-2 outline-ink' : ''
                  }`}
                  style={{ backgroundColor: option.hex }}
                />
              ))}
            </div>
          </div>

          <div className="mt-7">
            <div className="flex items-center justify-between">
              <p className="text-[10px] font-semibold uppercase tracking-wide2 text-ink/50">سایز</p>
              <Link to="/info/size-guide" className="text-[10px] uppercase tracking-wide3 text-ink/45 underline underline-offset-4 hover:text-ink">
                راهنمای سایز
              </Link>
            </div>
            <div className="mt-3 flex flex-wrap gap-2">
              {product.sizes.map((option) => (
                <button
                  key={option}
                  type="button"
                  onClick={() => {
                    setSize(option);
                    setSizeError(false);
                  }}
                  aria-pressed={size === option}
                  className={`min-w-11 border px-3 py-2.5 text-[11px] uppercase tracking-wide3 transition-colors ${
                    size === option
                      ? 'border-ink bg-ink text-ivory'
                      : 'border-line text-ink/70 hover:border-ink/50'
                  }`}
                >
                  {toPersianDigits(option)}
                </button>
              ))}
            </div>
            {sizeError && <p className="mt-2 text-[11px] text-coral">لطفاً سایز را انتخاب کنید.</p>}
          </div>

          <div className="mt-7 flex flex-col gap-2 sm:flex-row">
            <div className="flex h-12 items-center justify-between border border-ink/20 px-1 sm:w-32">
              <button
                type="button"
                onClick={() => setQty((value) => Math.max(1, value - 1))}
                aria-label="کاهش تعداد"
                className="flex h-10 w-9 items-center justify-center text-ink/60 hover:text-ink"
              >
                <Minus size={14} />
              </button>
              <span className="text-sm">{toPersianDigits(qty)}</span>
              <button
                type="button"
                onClick={() => setQty((value) => Math.min(10, value + 1))}
                aria-label="افزایش تعداد"
                className="flex h-10 w-9 items-center justify-center text-ink/60 hover:text-ink"
              >
                <Plus size={14} />
              </button>
            </div>

            <button type="button" onClick={add} className="btn-dark h-12 flex-1 justify-center">
              افزودن به سبد — {formatPrice(product.price * qty)}
            </button>

            <button
              type="button"
              onClick={() => toggleWishlist(product.id)}
              aria-label={saved ? 'حذف از علاقه‌مندی‌ها' : 'افزودن به علاقه‌مندی‌ها'}
              aria-pressed={saved}
              className="flex h-12 w-12 shrink-0 items-center justify-center border border-ink/20 transition-colors hover:border-ink"
            >
              <Heart size={17} strokeWidth={1.6} className={saved ? 'fill-coral text-coral' : ''} />
            </button>
          </div>

          <ul className="mt-7 grid gap-2.5 border-y border-line py-5 text-[11px] text-ink/60 sm:grid-cols-2">
            <li className="flex items-center gap-2">
              <Truck size={15} strokeWidth={1.4} /> ارسال رایگان بالای ۲ میلیون تومان
            </li>
            <li className="flex items-center gap-2">
              <RefreshCcw size={15} strokeWidth={1.4} /> مرجوعی تا ۳۰ روز
            </li>
            <li className="flex items-center gap-2">
              <ShieldCheck size={15} strokeWidth={1.4} /> پرداخت امن
            </li>
            <li className="flex items-center gap-2">
              <span aria-hidden className="text-gold">◆</span> تولید در تعداد محدود
            </li>
          </ul>

          <div className="mt-2">
            {ACCORDIONS.map((item, index) => (
              <div key={item.title} className="border-b border-line">
                <button
                  type="button"
                  onClick={() => setOpenAccordion(openAccordion === index ? -1 : index)}
                  aria-expanded={openAccordion === index}
                  className="flex w-full items-center justify-between py-4 text-start text-[11px] font-semibold uppercase tracking-wide2"
                >
                  {item.title}
                  <ChevronDown
                    size={15}
                    className={`transition-transform duration-300 ${openAccordion === index ? 'rotate-180' : ''}`}
                  />
                </button>
                <div
                  className={`grid transition-all duration-400 ease-luxe ${
                    openAccordion === index ? 'grid-rows-[1fr] opacity-100' : 'grid-rows-[0fr] opacity-0'
                  }`}
                >
                  <div className="overflow-hidden">
                    <div className="pb-5">
                      <p className="text-[13px] leading-relaxed text-ink/60">{item.body}</p>
                      {index === 0 && (
                        <ul className="mt-3 space-y-1.5">
                          {product.details.map((detail) => (
                            <li key={detail} className="flex gap-2 text-[12px] text-ink/60">
                              <span aria-hidden className="text-gold">
                                —
                              </span>
                              {detail}
                            </li>
                          ))}
                        </ul>
                      )}
                    </div>
                  </div>
                </div>
              </div>
            ))}
          </div>
        </div>
      </div>

      <section className="border-t border-line py-16 lg:py-20" aria-labelledby="related-heading">
        <div className="shell">
          <div className="flex items-end justify-between gap-4">
            <h2 id="related-heading" className="section-title">
              محصولات مشابه
            </h2>
            <Link to={`/shop?department=${product.department}`} className="link-arrow">
              فروشگاه {DEPARTMENT_LABELS[product.department]}
            </Link>
          </div>
          <div className="mt-8">
            <ProductGrid products={related} />
          </div>
        </div>
      </section>
    </div>
  );
}
