import { Link } from 'react-router-dom';
import { ArrowLeft, ShoppingBag, X } from 'lucide-react';
import { useStore } from '../store/StoreProvider';
import { getProductById } from '../data/products';
import { formatPrice, toPersianDigits } from '../lib/format';
import { TYPE_LABELS } from '../data/labels';

export default function Wishlist() {
  const { wishlist, toggleWishlist, moveToCart } = useStore();
  const saved = wishlist.map((id) => getProductById(id)).filter((product) => Boolean(product));

  return (
    <div className="bg-ivory">
      <div className="shell py-10 lg:py-16">
        <div className="flex flex-wrap items-end justify-between gap-4 border-b border-line pb-6">
          <div>
            <p className="eyebrow">قطعه‌های ذخیره‌شده</p>
            <h1 className="mt-3 font-display text-[clamp(1.8rem,3.4vw,2.6rem)] font-extrabold uppercase leading-none tracking-tight">
              علاقه‌مندی‌ها <span className="text-ink/35">({toPersianDigits(saved.length)})</span>
            </h1>
          </div>
          <Link to="/shop" className="link-arrow">
            ادامهٔ خرید
          </Link>
        </div>

        {saved.length === 0 ? (
          <div className="flex flex-col items-center justify-center py-24 text-center">
            <p className="font-serif text-2xl">هنوز چیزی ذخیره نکرده‌اید.</p>
            <p className="mt-3 max-w-sm text-sm leading-relaxed text-ink/55">
              روی قلب هر قطعه بزنید تا زمان تصمیم‌گیری، همین‌جا بماند.
            </p>
            <Link to="/shop" className="btn-dark mt-7">
              دیدن کالکشن
              <ArrowLeft size={15} />
            </Link>
          </div>
        ) : (
          <ul className="mt-8 grid grid-cols-2 gap-x-4 gap-y-8 md:grid-cols-3 lg:gap-x-6">
            {saved.map((product) => {
              if (!product) return null;
              return (
                <li key={product.id} className="group">
                  <div className="relative overflow-hidden bg-mist">
                    <Link to={`/product/${product.slug}`}>
                      <img
                        src={product.images[0]}
                        alt={product.name}
                        loading="lazy"
                        className="aspect-[4/5] w-full object-cover transition-transform duration-700 group-hover:scale-[1.03]"
                      />
                    </Link>
                    <button
                      type="button"
                      onClick={() => toggleWishlist(product.id)}
                      aria-label={`حذف ${product.name} از علاقه‌مندی‌ها`}
                      className="absolute end-2.5 top-2.5 flex h-8 w-8 items-center justify-center bg-ivory/90 text-ink transition-colors hover:bg-ivory hover:text-coral"
                    >
                      <X size={14} />
                    </button>
                  </div>
                  <div className="mt-3 flex items-start justify-between gap-3 max-sm:block">
                    <div className="min-w-0">
                      <h2 className="font-display text-[11px] font-semibold uppercase leading-snug tracking-wide3 sm:truncate">
                        <Link to={`/product/${product.slug}`}>{product.name}</Link>
                      </h2>
                      <p className="mt-0.5 text-[10px] uppercase tracking-wide3 text-ink/40">{TYPE_LABELS[product.type]}</p>
                    </div>
                    <span className="text-[13px] text-ink/70 max-sm:mt-1 max-sm:block">
                      {formatPrice(product.price)}
                    </span>
                  </div>
                  <button
                    type="button"
                    onClick={() => moveToCart(product)}
                    className="mt-3 inline-flex items-center gap-2 border border-line px-3 py-2 text-[10px] uppercase tracking-wide2 transition-colors hover:border-ink hover:bg-ink hover:text-ivory"
                  >
                    <ShoppingBag size={13} />
                    انتقال به سبد
                  </button>
                </li>
              );
            })}
          </ul>
        )}
      </div>
    </div>
  );
}
