import { useState } from 'react';
import { Link } from 'react-router-dom';
import { ArrowLeft, Minus, Plus, X } from 'lucide-react';
import { cartItemKey, useStore } from '../store/StoreProvider';
import { getProductById } from '../data/products';
import { formatPrice, toPersianDigits } from '../lib/format';

const FREE_SHIPPING = 2000000;

export default function Cart() {
  const { cart, cartSubtotal, updateQty, removeFromCart, discount, applyDiscount, clearDiscount, cartCount } =
    useStore();
  const [code, setCode] = useState('');
  const [codeError, setCodeError] = useState(false);

  const discountValue = discount ? Math.round((cartSubtotal * discount.percent) / 100) : 0;
  const shipping = cartSubtotal >= FREE_SHIPPING || cartSubtotal === 0 ? 0 : 80000;
  const total = Math.max(0, cartSubtotal - discountValue + shipping);

  if (!cart.length) {
    return (
      <div className="bg-ivory">
        <div className="shell flex min-h-[58vh] flex-col items-center justify-center py-20 text-center">
          <p className="eyebrow">سبد خرید</p>
          <h1 className="mt-4 font-serif text-[clamp(2.2rem,5vw,3.6rem)] font-medium leading-none">
            سبد خرید شما خالی است.
          </h1>
          <p className="mt-5 max-w-sm text-sm leading-relaxed text-ink/55">
            هنوز چیزی اینجا نیست. با همان قطعه‌هایی شروع کنید که مشتریان ما دوباره برایشان برمی‌گردند — پوشاک
            بیرونی، بافت و چرم.
          </p>
          <Link to="/shop" className="btn-dark mt-8">
            خرید از کالکشن
            <ArrowLeft size={15} />
          </Link>
        </div>
      </div>
    );
  }

  return (
    <div className="bg-ivory">
      <div className="shell py-10 lg:py-16">
        <div className="flex flex-wrap items-end justify-between gap-4 border-b border-line pb-6">
          <div>
            <p className="eyebrow">سبد خرید</p>
            <h1 className="mt-3 font-display text-[clamp(1.8rem,3.4vw,2.6rem)] font-extrabold uppercase leading-none tracking-tight">
              سبد شما <span className="text-ink/35">({toPersianDigits(cartCount)})</span>
            </h1>
          </div>
          <Link to="/shop" className="link-arrow">
            ادامهٔ خرید
          </Link>
        </div>

        <div className="grid gap-12 pt-8 lg:grid-cols-[1fr_360px] lg:gap-16">
          <ul className="divide-y divide-line border-t border-line">
            {cart.map((item) => {
              const product = getProductById(item.productId);
              if (!product) return null;
              const key = cartItemKey(item);
              return (
                <li key={key} className="flex gap-4 py-6 sm:gap-6">
                  <Link to={`/product/${product.slug}`} className="shrink-0">
                    <img
                      src={product.images[0]}
                      alt={product.name}
                      loading="lazy"
                      className="h-36 w-28 bg-mist object-cover sm:h-44 sm:w-36"
                    />
                  </Link>
                  <div className="flex min-w-0 flex-1 flex-col">
                    <div className="flex items-start justify-between gap-3">
                      <div>
                        <Link
                          to={`/product/${product.slug}`}
                          className="font-display text-[13px] font-semibold uppercase tracking-wide3 hover:text-taupe sm:text-sm"
                        >
                          {product.name}
                        </Link>
                        <p className="mt-1.5 text-[11px] uppercase tracking-wide3 text-ink/50">
                          {item.color} · سایز {item.size}
                        </p>
                        <p className="mt-1 text-[11px] text-ink/45">{formatPrice(product.price)} هر عدد</p>
                      </div>
                      <button
                        type="button"
                        onClick={() => removeFromCart(key)}
                        aria-label={`حذف ${product.name}`}
                        className="text-ink/40 transition-colors hover:text-coral"
                      >
                        <X size={16} />
                      </button>
                    </div>

                    <div className="mt-auto flex items-end justify-between pt-4">
                      <div className="flex items-center border border-line">
                        <button
                          type="button"
                          onClick={() => updateQty(key, item.qty - 1)}
                          aria-label="کاهش تعداد"
                          className="flex h-9 w-9 items-center justify-center text-ink/60 hover:text-ink"
                        >
                          <Minus size={13} />
                        </button>
                        <span className="w-7 text-center text-xs">{toPersianDigits(item.qty)}</span>
                        <button
                          type="button"
                          onClick={() => updateQty(key, item.qty + 1)}
                          aria-label="افزایش تعداد"
                          className="flex h-9 w-9 items-center justify-center text-ink/60 hover:text-ink"
                        >
                          <Plus size={13} />
                        </button>
                      </div>
                      <span className="text-sm sm:text-base">{formatPrice(product.price * item.qty)}</span>
                    </div>
                  </div>
                </li>
              );
            })}
          </ul>

          <aside className="lg:sticky lg:top-24 lg:self-start">
            <div className="border border-line p-6">
              <h2 className="text-[11px] font-semibold uppercase tracking-luxe">خلاصهٔ سفارش</h2>

              <dl className="mt-5 space-y-3 text-[13px]">
                <div className="flex justify-between">
                  <dt className="text-ink/55">جمع کل</dt>
                  <dd>{formatPrice(cartSubtotal)}</dd>
                </div>
                {discount && (
                  <div className="flex justify-between text-coral">
                    <dt>تخفیف ({discount.code})</dt>
                    <dd>−{formatPrice(discountValue)}</dd>
                  </div>
                )}
                <div className="flex justify-between">
                  <dt className="text-ink/55">هزینهٔ ارسال</dt>
                  <dd>{shipping === 0 ? 'رایگان' : formatPrice(shipping)}</dd>
                </div>
                <div className="flex justify-between border-t border-line pt-3 text-base">
                  <dt className="font-display text-[12px] font-semibold uppercase tracking-wide2">مبلغ کل</dt>
                  <dd>{formatPrice(total)}</dd>
                </div>
              </dl>

              <div className="mt-5">
                <label htmlFor="promo" className="text-[10px] font-semibold uppercase tracking-wide2 text-ink/45">
                  کد تخفیف
                </label>
                <div className="mt-2 flex gap-2">
                  <input
                    id="promo"
                    value={code}
                    onChange={(event) => {
                      setCode(event.target.value);
                      setCodeError(false);
                    }}
                    placeholder="STYLIST10"
                    className="h-10 min-w-0 flex-1 border border-line bg-ivory px-3 text-xs uppercase tracking-wide3 outline-none focus:border-ink"
                  />
                  <button
                    type="button"
                    onClick={() => {
                      if (code.trim() && applyDiscount(code)) {
                        setCode('');
                        setCodeError(false);
                      } else {
                        setCodeError(true);
                      }
                    }}
                    className="btn-outline h-10 px-4"
                  >
                    اعمال
                  </button>
                </div>
                {codeError && <p className="mt-2 text-[11px] text-coral">این کد معتبر نیست.</p>}
                {discount && (
                  <button
                    type="button"
                    onClick={clearDiscount}
                    className="mt-2 text-[10px] uppercase tracking-wide3 text-ink/45 underline underline-offset-4 hover:text-ink"
                  >
                    حذف {discount.code}
                  </button>
                )}
                <p className="mt-2 text-[10px] text-ink/35">کدهای STYLIST10 یا WELCOME15 را امتحان کنید.</p>
              </div>

              <Link to="/checkout" className="btn-dark mt-6 w-full">
                ادامهٔ خرید
                <ArrowLeft size={15} />
              </Link>
              <p className="mt-3 text-center text-[10px] uppercase tracking-wide3 text-ink/35">
                مرجوعی رایگان تا ۳۰ روز
              </p>
            </div>
          </aside>
        </div>
      </div>
    </div>
  );
}
