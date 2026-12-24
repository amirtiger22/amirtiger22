import { useMemo, useState } from 'react';
import { Link, useNavigate } from 'react-router-dom';
import { ArrowLeft, ArrowRight, Check, Lock } from 'lucide-react';
import { useStore } from '../store/StoreProvider';
import type { Order } from '../store/StoreProvider';
import { getProductById } from '../data/products';
import { formatPrice, toPersianDigits } from '../lib/format';

const EMAIL_PATTERN = /^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/;

const STEPS = ['اطلاعات تماس', 'ارسال', 'پرداخت'];

const COUNTRIES = [
  { value: 'United States', label: 'ایالات متحده' },
  { value: 'United Kingdom', label: 'بریتانیا' },
  { value: 'Germany', label: 'آلمان' },
  { value: 'France', label: 'فرانسه' },
  { value: 'Italy', label: 'ایتالیا' },
  { value: 'Denmark', label: 'دانمارک' },
  { value: 'Japan', label: 'ژاپن' },
];

type Form = {
  email: string;
  firstName: string;
  lastName: string;
  address: string;
  city: string;
  postal: string;
  country: string;
  card: string;
  expiry: string;
  cvc: string;
};

const EMPTY: Form = {
  email: '',
  firstName: '',
  lastName: '',
  address: '',
  city: '',
  postal: '',
  country: 'United States',
  card: '',
  expiry: '',
  cvc: '',
};

export default function Checkout() {
  const { cart, cartSubtotal, discount, clearCart, addOrder } = useStore();
  const navigate = useNavigate();
  const [step, setStep] = useState(0);
  const [form, setForm] = useState<Form>(EMPTY);
  const [errors, setErrors] = useState<Partial<Record<keyof Form, string>>>({});
  const [order, setOrder] = useState<Order | null>(null);
  const [placing, setPlacing] = useState(false);

  const discountValue = discount ? Math.round((cartSubtotal * discount.percent) / 100) : 0;
  const shipping = cartSubtotal >= 2000000 ? 0 : 80000;
  const total = Math.max(0, cartSubtotal - discountValue + shipping);

  const lines = useMemo(
    () =>
      cart
        .map((item) => ({ item, product: getProductById(item.productId) }))
        .filter((line): line is { item: typeof cart[number]; product: NonNullable<ReturnType<typeof getProductById>> } =>
          Boolean(line.product),
        ),
    [cart],
  );

  const update = (key: keyof Form, value: string) => {
    setForm((current) => ({ ...current, [key]: value }));
    setErrors((current) => ({ ...current, [key]: undefined }));
  };

  const validate = (currentStep: number) => {
    const next: Partial<Record<keyof Form, string>> = {};
    if (currentStep === 0) {
      if (!EMAIL_PATTERN.test(form.email.trim())) next.email = 'ایمیل معتبر وارد کنید.';
    }
    if (currentStep === 1) {
      if (!form.firstName.trim()) next.firstName = 'الزامی';
      if (!form.lastName.trim()) next.lastName = 'الزامی';
      if (!form.address.trim()) next.address = 'الزامی';
      if (!form.city.trim()) next.city = 'الزامی';
      if (!form.postal.trim()) next.postal = 'الزامی';
    }
    if (currentStep === 2) {
      if (form.card.replace(/\s/g, '').length < 15) next.card = 'شمارهٔ کارت ۱۶ رقمی وارد کنید.';
      if (!/^\d{2}\s?\/\s?\d{2}$/.test(form.expiry.trim())) next.expiry = 'قالب MM/YY را رعایت کنید.';
      if (!/^\d{3,4}$/.test(form.cvc.trim())) next.cvc = '۳ تا ۴ رقم.';
    }
    setErrors(next);
    return Object.keys(next).length === 0;
  };

  const advance = () => {
    if (!validate(step)) return;
    if (step < 2) {
      setStep(step + 1);
      return;
    }
    setPlacing(true);
    window.setTimeout(() => {
      const created: Order = {
        id: `STY-${Math.floor(100000 + Math.random() * 899999)}`,
        date: new Date().toISOString(),
        items: cart,
        total,
        email: form.email,
        name: `${form.firstName} ${form.lastName}`.trim(),
      };
      addOrder(created);
      setOrder(created);
      clearCart();
      setPlacing(false);
      window.scrollTo({ top: 0 });
    }, 700);
  };

  if (order) {
    return (
      <div className="bg-ivory">
        <div className="shell max-w-2xl py-16 text-center lg:py-24">
          <span className="mx-auto flex h-14 w-14 items-center justify-center rounded-full bg-ink text-ivory">
            <Check size={24} strokeWidth={1.6} />
          </span>
          <p className="eyebrow mt-6">سفارش ثبت شد</p>
          <h1 className="mt-4 font-serif text-[clamp(2rem,5vw,3.4rem)] font-medium leading-none">
            سپاس از شما، {order.name.split(' ')[0] || 'دوست عزیز'}.
          </h1>
          <p className="mx-auto mt-4 max-w-md text-sm leading-relaxed text-ink/55">
            سفارش <span className="text-ink">{order.id}</span> ثبت شد و ظرف ۲۴ ساعت ارسال می‌شود. رسید سفارش برای{' '}
            {order.email} آماده شده است.
          </p>

          <div className="mt-8 border border-line p-6 text-start">
            <ul className="divide-y divide-line">
              {order.items.map((item) => {
                const product = getProductById(item.productId);
                if (!product) return null;
                return (
                  <li key={`${item.productId}-${item.size}-${item.color}`} className="flex items-center gap-4 py-3">
                    <img src={product.images[0]} alt="" className="h-16 w-12 bg-mist object-cover" />
                    <div className="flex-1">
                      <p className="text-[12px] font-semibold uppercase tracking-wide3">{product.name}</p>
                      <p className="text-[11px] text-ink/45">
                        {item.color} · {item.size} · تعداد {toPersianDigits(item.qty)}
                      </p>
                    </div>
                    <span className="text-[13px]">{formatPrice(product.price * item.qty)}</span>
                  </li>
                );
              })}
            </ul>
            <div className="mt-4 flex justify-between border-t border-line pt-4 text-sm">
              <span className="uppercase tracking-wide2 text-ink/55">مبلغ پرداخت‌شده</span>
              <span className="font-display text-base font-semibold">{formatPrice(order.total)}</span>
            </div>
          </div>

          <div className="mt-8 flex flex-wrap justify-center gap-3">
            <Link to="/account" className="btn-outline">
              مشاهدهٔ سفارش‌های من
            </Link>
            <Link to="/shop" className="btn-dark">
              ادامهٔ خرید
              <ArrowLeft size={15} />
            </Link>
          </div>

          <p className="mt-8 text-[10px] uppercase tracking-wide2 text-ink/35">
            فروشگاه آزمایشی — هیچ پرداختی انجام نشده و هیچ سفارشی ارسال نشده است.
          </p>
        </div>
      </div>
    );
  }

  if (!cart.length) {
    return (
      <div className="bg-ivory">
        <div className="shell flex min-h-[55vh] flex-col items-center justify-center py-20 text-center">
          <h1 className="font-serif text-[clamp(2rem,5vw,3.2rem)] font-medium">هنوز چیزی برای تکمیل خرید نیست.</h1>
          <p className="mt-4 max-w-sm text-sm text-ink/55">یک قطعه به سبد خرید اضافه کنید و بازگردید.</p>
          <button type="button" onClick={() => navigate('/shop')} className="btn-dark mt-7">
            خرید از کالکشن
          </button>
        </div>
      </div>
    );
  }

  return (
    <div className="bg-ivory">
      <div className="shell py-10 lg:py-14">
        <div className="flex items-center justify-between border-b border-line pb-5">
          <div>
            <p className="eyebrow">تکمیل خرید</p>
            <h1 className="mt-2 font-display text-2xl font-extrabold uppercase tracking-tight">تکمیل خرید امن</h1>
          </div>
          <Link to="/cart" className="link-arrow">
            <ArrowRight size={14} />
            بازگشت به سبد
          </Link>
        </div>

        <div className="mt-4 flex items-center gap-2 bg-sand/50 px-4 py-3 text-[11px] text-ink/60">
          <Lock size={13} className="shrink-0 text-gold" />
          پرداخت آزمایشی — هیچ پرداختی انجام نمی‌شود و اطلاعات کارت ذخیره نمی‌گردد.
        </div>

        <div className="mt-8 grid gap-12 lg:grid-cols-[1fr_380px] lg:gap-16">
          <div>
            <ol className="mb-8 flex items-center gap-3 text-[10px] uppercase tracking-wide2">
              {STEPS.map((label, index) => (
                <li key={label} className="flex items-center gap-3">
                  <span
                    className={`flex h-6 w-6 items-center justify-center rounded-full border ${
                      index < step
                        ? 'border-ink bg-ink text-ivory'
                        : index === step
                          ? 'border-ink text-ink'
                          : 'border-line text-ink/35'
                    }`}
                  >
                    {index < step ? <Check size={12} /> : toPersianDigits(index + 1)}
                  </span>
                  <span className={index === step ? 'text-ink' : 'text-ink/40'}>{label}</span>
                  {index < STEPS.length - 1 && <span aria-hidden className="h-px w-6 bg-line" />}
                </li>
              ))}
            </ol>

            <form
              onSubmit={(event) => {
                event.preventDefault();
                advance();
              }}
              noValidate
              className="space-y-5"
            >
              {step === 0 && (
                <>
                  <Field label="ایمیل" error={errors.email}>
                    <input
                      type="email"
                      value={form.email}
                      onChange={(event) => update('email', event.target.value)}
                      autoComplete="email"
                      className={inputClass(errors.email)}
                      placeholder="you@example.com"
                    />
                  </Field>
                  <p className="text-[11px] leading-relaxed text-ink/45">
                    به‌روزرسانی سفارش را به این نشانی می‌فرستیم. هیچ پیام تبلیغاتی بدون رضایت شما ارسال نمی‌شود.
                  </p>
                </>
              )}

              {step === 1 && (
                <>
                  <div className="grid gap-5 sm:grid-cols-2">
                    <Field label="نام" error={errors.firstName}>
                      <input
                        value={form.firstName}
                        onChange={(event) => update('firstName', event.target.value)}
                        autoComplete="given-name"
                        className={inputClass(errors.firstName)}
                      />
                    </Field>
                    <Field label="نام خانوادگی" error={errors.lastName}>
                      <input
                        value={form.lastName}
                        onChange={(event) => update('lastName', event.target.value)}
                        autoComplete="family-name"
                        className={inputClass(errors.lastName)}
                      />
                    </Field>
                  </div>
                  <Field label="آدرس" error={errors.address}>
                    <input
                      value={form.address}
                      onChange={(event) => update('address', event.target.value)}
                      autoComplete="street-address"
                      className={inputClass(errors.address)}
                    />
                  </Field>
                  <div className="grid gap-5 sm:grid-cols-2">
                    <Field label="شهر" error={errors.city}>
                      <input
                        value={form.city}
                        onChange={(event) => update('city', event.target.value)}
                        autoComplete="address-level2"
                        className={inputClass(errors.city)}
                      />
                    </Field>
                    <Field label="کد پستی" error={errors.postal}>
                      <input
                        value={form.postal}
                        onChange={(event) => update('postal', event.target.value)}
                        autoComplete="postal-code"
                        className={inputClass(errors.postal)}
                      />
                    </Field>
                  </div>
                  <Field label="کشور">
                    <select
                      value={form.country}
                      onChange={(event) => update('country', event.target.value)}
                      className={inputClass()}
                    >
                      {COUNTRIES.map((country) => (
                        <option key={country.value} value={country.value}>
                          {country.label}
                        </option>
                      ))}
                    </select>
                  </Field>
                </>
              )}

              {step === 2 && (
                <>
                  <Field label="شمارهٔ کارت" error={errors.card}>
                    <input
                      inputMode="numeric"
                      value={form.card}
                      onChange={(event) =>
                        update(
                          'card',
                          event.target.value
                            .replace(/\D/g, '')
                            .slice(0, 16)
                            .replace(/(.{4})/g, '$1 ')
                            .trim(),
                        )
                      }
                      placeholder="4242 4242 4242 4242"
                      autoComplete="cc-number"
                      className={inputClass(errors.card)}
                    />
                  </Field>
                  <div className="grid gap-5 sm:grid-cols-2">
                    <Field label="تاریخ انقضا" error={errors.expiry}>
                      <input
                        value={form.expiry}
                        onChange={(event) => update('expiry', event.target.value.slice(0, 5))}
                        placeholder="MM/YY"
                        autoComplete="cc-exp"
                        className={inputClass(errors.expiry)}
                      />
                    </Field>
                    <Field label="CVV2" error={errors.cvc}>
                      <input
                        inputMode="numeric"
                        value={form.cvc}
                        onChange={(event) => update('cvc', event.target.value.replace(/\D/g, '').slice(0, 4))}
                        placeholder="123"
                        autoComplete="cc-csc"
                        className={inputClass(errors.cvc)}
                      />
                    </Field>
                  </div>
                  <p className="text-[11px] leading-relaxed text-ink/45">
                    این یک پرداخت آزمایشی است. هر رقمی وارد کنید تا روند تأیید سفارش را ببینید — هیچ مبلغی کسر
                    نمی‌شود و اطلاعات کارت هرگز ذخیره یا ارسال نمی‌شود.
                  </p>
                </>
              )}

              <div className="flex items-center gap-3 pt-2">
                {step > 0 && (
                  <button type="button" onClick={() => setStep(step - 1)} className="btn-outline">
                    بازگشت
                  </button>
                )}
                <button type="submit" disabled={placing} className="btn-dark flex-1 justify-center disabled:opacity-60">
                  {placing ? 'در حال ثبت سفارش…' : step === 2 ? `ثبت سفارش — ${formatPrice(total)}` : 'ادامه'}
                  {!placing && <ArrowLeft size={15} />}
                </button>
              </div>
            </form>
          </div>

          <aside className="lg:sticky lg:top-24 lg:self-start">
            <div className="border border-line p-6">
              <h2 className="text-[11px] font-semibold uppercase tracking-luxe">سفارش شما</h2>
              <ul className="mt-4 divide-y divide-line">
                {lines.map(({ item, product }) => (
                  <li key={`${item.productId}-${item.size}-${item.color}`} className="flex gap-3 py-3">
                    <img src={product.images[0]} alt="" className="h-20 w-16 bg-mist object-cover" />
                    <div className="min-w-0 flex-1">
                      <p className="truncate text-[11px] font-semibold uppercase tracking-wide3">{product.name}</p>
                      <p className="mt-1 text-[10px] uppercase tracking-wide3 text-ink/45">
                        {item.color} · {item.size} · تعداد {toPersianDigits(item.qty)}
                      </p>
                    </div>
                    <span className="text-[12px]">{formatPrice(product.price * item.qty)}</span>
                  </li>
                ))}
              </ul>

              <dl className="mt-4 space-y-2.5 border-t border-line pt-4 text-[13px]">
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
                <div className="flex justify-between border-t border-line pt-3">
                  <dt className="font-display text-[12px] font-semibold uppercase tracking-wide2">مبلغ کل</dt>
                  <dd className="font-display text-base font-semibold">{formatPrice(total)}</dd>
                </div>
              </dl>
            </div>
          </aside>
        </div>
      </div>
    </div>
  );
}

function inputClass(error?: string) {
  return `h-11 w-full border bg-ivory px-3 text-sm outline-none transition-colors ${
    error ? 'border-coral' : 'border-line focus:border-ink'
  }`;
}

function Field({
  label,
  error,
  children,
}: {
  label: string;
  error?: string;
  children: React.ReactNode;
}) {
  return (
    <label className="block">
      <span className="mb-2 flex items-center justify-between text-[10px] font-semibold uppercase tracking-wide2 text-ink/50">
        {label}
        {error && <span className="normal-case tracking-normal text-coral">{error}</span>}
      </span>
      {children}
    </label>
  );
}
