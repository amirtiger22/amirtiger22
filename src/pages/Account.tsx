import { useState } from 'react';
import { Link } from 'react-router-dom';
import { ArrowLeft, Package } from 'lucide-react';
import { useStore } from '../store/StoreProvider';
import { getProductById } from '../data/products';
import { formatDate, formatPrice, toPersianDigits } from '../lib/format';

const TABS = [
  { id: 'Overview', label: 'نمای کلی' },
  { id: 'Orders', label: 'سفارش‌ها' },
  { id: 'Wishlist', label: 'علاقه‌مندی‌ها' },
  { id: 'Details', label: 'اطلاعات' },
] as const;
type Tab = (typeof TABS)[number]['id'];

export default function Account() {
  const { orders, wishlist, cartCount } = useStore();
  const [tab, setTab] = useState<Tab>('Overview');
  const [details, setDetails] = useState({ name: '', email: '', phone: '' });
  const [savedMessage, setSavedMessage] = useState(false);

  return (
    <div className="bg-ivory">
      <div className="shell py-10 lg:py-16">
        <div className="border-b border-line pb-6">
          <p className="eyebrow">حساب کاربری</p>
          <h1 className="mt-3 font-display text-[clamp(1.8rem,3.4vw,2.6rem)] font-extrabold uppercase leading-none tracking-tight">
            حساب من
          </h1>
          <p className="mt-3 max-w-lg text-[12px] leading-relaxed text-ink/50">
            این بخش آزمایشی است. سفارش‌هایی که در این مرورگر ثبت می‌کنید اینجا نمایش داده می‌شوند؛ هیچ اطلاعات
            شخصی به سروری ارسال نمی‌شود.
          </p>
        </div>

        <div className="grid gap-10 pt-8 lg:grid-cols-[220px_1fr] lg:gap-16">
          <nav aria-label="بخش‌های حساب">
            <ul className="flex gap-2 overflow-x-auto lg:flex-col lg:gap-0">
              {TABS.map((item) => (
                <li key={item.id} className="shrink-0">
                  <button
                    type="button"
                    onClick={() => setTab(item.id)}
                    aria-current={tab === item.id ? 'page' : undefined}
                    className={`w-full border-b border-line px-1 py-3 text-start text-[11px] uppercase tracking-wide2 transition-colors lg:border-b ${
                      tab === item.id ? 'text-ink' : 'text-ink/40 hover:text-ink'
                    }`}
                  >
                    {item.label}
                    {item.id === 'Orders' && orders.length > 0 && (
                      <span className="ms-1 text-gold">({toPersianDigits(orders.length)})</span>
                    )}
                    {item.id === 'Wishlist' && wishlist.length > 0 && (
                      <span className="ms-1 text-gold">({toPersianDigits(wishlist.length)})</span>
                    )}
                  </button>
                </li>
              ))}
            </ul>
          </nav>

          <div>
            {tab === 'Overview' && (
              <div>
                <h2 className="font-serif text-3xl">خوش آمدید.</h2>
                <div className="mt-6 grid gap-3 sm:grid-cols-3">
                  {[
                    { label: 'سفارش‌ها', value: toPersianDigits(orders.length) },
                    { label: 'قطعه‌های ذخیره‌شده', value: toPersianDigits(wishlist.length) },
                    { label: 'در سبد خرید', value: toPersianDigits(cartCount) },
                  ].map((stat) => (
                    <div key={stat.label} className="border border-line p-5">
                      <p className="font-display text-2xl font-bold tracking-tight">{stat.value}</p>
                      <p className="mt-1 text-[10px] uppercase tracking-wide2 text-ink/45">{stat.label}</p>
                    </div>
                  ))}
                </div>

                <div className="mt-10 border border-line p-6">
                  <div className="flex items-center justify-between">
                    <h3 className="text-[11px] font-semibold uppercase tracking-luxe">سفارش‌های اخیر</h3>
                    {orders.length > 0 && (
                      <button type="button" onClick={() => setTab('Orders')} className="link-arrow">
                        همهٔ سفارش‌ها
                      </button>
                    )}
                  </div>
                  {orders.length === 0 ? (
                    <div className="mt-5 flex flex-col items-start gap-3">
                      <p className="text-sm text-ink/55">هنوز سفارشی ثبت نشده — اولین سفارش شما اینجا نمایش داده می‌شود.</p>
                      <Link to="/shop" className="btn-dark">
                        شروع خرید
                        <ArrowLeft size={15} />
                      </Link>
                    </div>
                  ) : (
                    <ul className="mt-4 divide-y divide-line">
                      {orders.slice(0, 2).map((order) => (
                        <li key={order.id} className="flex flex-wrap items-center justify-between gap-2 py-3">
                          <span className="text-[12px] font-semibold uppercase tracking-wide3">{order.id}</span>
                          <span className="text-[11px] text-ink/45">{formatDate(order.date)}</span>
                          <span className="text-[13px]">{formatPrice(order.total)}</span>
                        </li>
                      ))}
                    </ul>
                  )}
                </div>
              </div>
            )}

            {tab === 'Orders' && (
              <div>
                <h2 className="font-serif text-3xl">سفارش‌ها</h2>
                {orders.length === 0 ? (
                  <div className="mt-6 border border-line p-8 text-center">
                    <Package size={22} strokeWidth={1.3} className="mx-auto text-ink/30" />
                    <p className="mt-4 text-sm text-ink/55">هنوز سفارشی ثبت نکرده‌اید.</p>
                    <Link to="/shop" className="btn-dark mt-6">
                      خرید از کالکشن
                    </Link>
                  </div>
                ) : (
                  <ul className="mt-6 space-y-4">
                    {orders.map((order) => (
                      <li key={order.id} className="border border-line">
                        <div className="flex flex-wrap items-center justify-between gap-3 border-b border-line bg-mist/50 px-5 py-3">
                          <div>
                            <p className="text-[11px] font-semibold uppercase tracking-wide2">{order.id}</p>
                            <p className="mt-0.5 text-[10px] uppercase tracking-wide3 text-ink/45">
                              {formatDate(order.date)} ·{' '}
                              {toPersianDigits(order.items.reduce((sum, item) => sum + item.qty, 0))} کالا
                            </p>
                          </div>
                          <div className="text-end">
                            <p className="text-[13px]">{formatPrice(order.total)}</p>
                            <p className="text-[10px] uppercase tracking-wide3 text-green-700">تأیید شده</p>
                          </div>
                        </div>
                        <ul className="divide-y divide-line px-5">
                          {order.items.map((item) => {
                            const product = getProductById(item.productId);
                            if (!product) return null;
                            return (
                              <li
                                key={`${item.productId}-${item.size}-${item.color}`}
                                className="flex items-center gap-4 py-3"
                              >
                                <img src={product.images[0]} alt="" className="h-16 w-12 bg-mist object-cover" />
                                <div className="min-w-0 flex-1">
                                  <p className="truncate text-[12px] font-semibold uppercase tracking-wide3">
                                    {product.name}
                                  </p>
                                  <p className="text-[10px] uppercase tracking-wide3 text-ink/45">
                                    {item.color} · {item.size} · تعداد {toPersianDigits(item.qty)}
                                  </p>
                                </div>
                                <Link
                                  to={`/product/${product.slug}`}
                                  className="text-[10px] uppercase tracking-wide3 text-ink/45 underline underline-offset-4 hover:text-ink"
                                >
                                  مشاهده
                                </Link>
                              </li>
                            );
                          })}
                        </ul>
                      </li>
                    ))}
                  </ul>
                )}
              </div>
            )}

            {tab === 'Wishlist' && (
              <div>
                <h2 className="font-serif text-3xl">علاقه‌مندی‌ها</h2>
                {wishlist.length === 0 ? (
                  <p className="mt-4 text-sm text-ink/55">هنوز چیزی ذخیره نشده است.</p>
                ) : (
                  <>
                    <p className="mt-3 text-sm text-ink/55">
                      {toPersianDigits(wishlist.length)} قطعه در این مرورگر ذخیره شده است.
                    </p>
                    <Link to="/wishlist" className="btn-outline mt-5">
                      باز کردن علاقه‌مندی‌ها
                      <ArrowLeft size={15} />
                    </Link>
                  </>
                )}
              </div>
            )}

            {tab === 'Details' && (
              <div className="max-w-md">
                <h2 className="font-serif text-3xl">اطلاعات حساب</h2>
                <form
                  className="mt-6 space-y-5"
                  onSubmit={(event) => {
                    event.preventDefault();
                    setSavedMessage(true);
                  }}
                >
                  {(
                    [
                      ['name', 'نام و نام خانوادگی', 'text'],
                      ['email', 'ایمیل', 'email'],
                      ['phone', 'شمارهٔ تماس (اختیاری)', 'tel'],
                    ] as const
                  ).map(([key, label, type]) => (
                    <label key={key} className="block">
                      <span className="mb-2 block text-[10px] font-semibold uppercase tracking-wide2 text-ink/50">
                        {label}
                      </span>
                      <input
                        type={type}
                        value={details[key]}
                        onChange={(event) => {
                          setDetails((current) => ({ ...current, [key]: event.target.value }));
                          setSavedMessage(false);
                        }}
                        className="h-11 w-full border border-line bg-ivory px-3 text-sm outline-none focus:border-ink"
                      />
                    </label>
                  ))}
                  <button type="submit" className="btn-dark">
                    ذخیرهٔ اطلاعات
                  </button>
                  {savedMessage && (
                    <p className="text-[11px] text-ink/55">
                      فقط برای همین نشست ذخیره شد — نسخهٔ آزمایشی سرور حساب کاربری ندارد.
                    </p>
                  )}
                </form>
              </div>
            )}
          </div>
        </div>
      </div>
    </div>
  );
}
