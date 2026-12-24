import { Link } from 'react-router-dom';
import { Heart, Plus } from 'lucide-react';
import { discountPercent } from '../../data/products';
import type { Product } from '../../data/products';
import { TYPE_LABELS } from '../../data/labels';
import { formatPrice, toPersianDigits } from '../../lib/format';
import { useStore } from '../../store/StoreProvider';

type Props = {
  product: Product;
  eager?: boolean;
  compact?: boolean;
};

export default function ProductCard({ product, eager = false, compact = false }: Props) {
  const { addToCart, toggleWishlist, isWishlisted } = useStore();
  const saved = isWishlisted(product.id);
  const discount = discountPercent(product.price, product.compareAt);

  const quickAdd = () => {
    const size = product.sizes[Math.floor(product.sizes.length / 2)];
    addToCart(product, size, product.colors[0].name);
  };

  return (
    <article className="group relative flex h-full flex-col">
      <div className="card-media aspect-[4/5] w-full">
        <Link to={`/product/${product.slug}`} aria-label={`مشاهدهٔ ${product.name}`} className="block h-full w-full">
          <img
            src={product.images[0]}
            alt={product.name}
            loading={eager ? 'eager' : 'lazy'}
            decoding="async"
            className="h-full w-full object-cover"
          />
        </Link>

        <div className="pointer-events-none absolute start-3 top-3 flex flex-col items-start gap-1.5">
          {product.isNew && (
            <span className="bg-ink px-2 py-1 text-[9px] font-semibold tracking-wide2 text-ivory">
              جدید
            </span>
          )}
          {discount > 0 && (
            <span className="bg-coral px-2 py-1 text-[9px] font-semibold tracking-wide2 text-ivory">
              {toPersianDigits(discount)}٪ تخفیف
            </span>
          )}
          {product.bestseller && !product.isNew && discount === 0 && (
            <span className="bg-ivory/95 px-2 py-1 text-[9px] font-semibold tracking-wide2 text-ink">
              پرفروش
            </span>
          )}
        </div>

        <button
          type="button"
          onClick={() => toggleWishlist(product.id)}
          aria-label={
            saved
              ? `حذف ${product.name} از علاقه‌مندی‌ها`
              : `افزودن ${product.name} به علاقه‌مندی‌ها`
          }
          aria-pressed={saved}
          className="absolute end-2.5 top-2.5 flex h-8 w-8 items-center justify-center bg-ivory/90 text-ink backdrop-blur-sm transition-all duration-300 hover:bg-ivory"
        >
          <Heart size={15} strokeWidth={1.6} className={saved ? 'fill-coral text-coral' : ''} />
        </button>

        <button
          type="button"
          onClick={quickAdd}
          className="absolute inset-x-0 bottom-0 flex h-11 translate-y-full items-center justify-center gap-2 bg-ink/95 text-[10px] font-medium tracking-wide2 text-ivory transition-transform duration-400 ease-luxe group-hover:translate-y-0 focus-visible:translate-y-0"
        >
          <Plus size={13} />
          افزودن سریع
        </button>
      </div>

      <div className={`flex flex-1 flex-col ${compact ? 'mt-2.5' : 'mt-3.5'}`}>
        <div className="flex items-start justify-between gap-3 max-sm:block">
          <div className="min-w-0">
            <h3 className="font-display text-[11px] font-semibold leading-snug tracking-wide3 sm:truncate sm:text-[12px]">
              <Link to={`/product/${product.slug}`} className="transition-colors hover:text-taupe">
                {product.name}
              </Link>
            </h3>
            <p className="mt-0.5 text-[10px] tracking-wide3 text-ink/40">{TYPE_LABELS[product.type]}</p>
          </div>
          <div className="shrink-0 text-end max-sm:mt-1 max-sm:text-start">
            <p className={`text-[13px] ${discount > 0 ? 'text-coral' : 'text-ink/80'}`}>
              {formatPrice(product.price)}
            </p>
            {product.compareAt && (
              <p className="text-[11px] text-ink/35 line-through">{formatPrice(product.compareAt)}</p>
            )}
          </div>
        </div>

        <div className="mt-2.5 flex items-center gap-1.5" aria-label="رنگ‌های موجود">
          {product.colors.slice(0, 4).map((color) => (
            <span
              key={color.name}
              title={color.name}
              className="h-2.5 w-2.5 rounded-full ring-1 ring-inset ring-ink/15"
              style={{ backgroundColor: color.hex }}
            />
          ))}
          {product.colors.length > 4 && (
            <span className="text-[9px] tracking-wide3 text-ink/40">
              +{toPersianDigits(product.colors.length - 4)}
            </span>
          )}
        </div>
      </div>
    </article>
  );
}
