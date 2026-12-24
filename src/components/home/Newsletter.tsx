import { useState } from 'react';
import { ArrowLeft, Check } from 'lucide-react';

const EMAIL_PATTERN = /^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/;

export default function Newsletter() {
  const [email, setEmail] = useState('');
  const [status, setStatus] = useState<'idle' | 'error' | 'success'>('idle');

  const submit = (event: React.FormEvent) => {
    event.preventDefault();
    if (!EMAIL_PATTERN.test(email.trim())) {
      setStatus('error');
      return;
    }
    setStatus('success');
    setEmail('');
  };

  return (
    <section id="newsletter" aria-labelledby="newsletter-heading" className="scroll-mt-24 bg-ivory pb-16 lg:pb-24">
      <div className="shell">
        <div className="relative overflow-hidden bg-sand/50 px-6 py-14 text-center sm:px-12 lg:py-20">
          <span
            aria-hidden
            className="pointer-events-none absolute -end-16 -top-16 h-48 w-48 rounded-full border border-ink/10"
          />
          <span
            aria-hidden
            className="pointer-events-none absolute -bottom-20 -start-10 h-56 w-56 rounded-full border border-ink/10"
          />

          <p className="eyebrow">خبرنامه</p>
          <h2 id="newsletter-heading" className="serif-title mx-auto mt-4 max-w-lg">
            پیش از همه باخبر شوید.
          </h2>
          <p className="mx-auto mt-4 max-w-md text-[13px] leading-relaxed text-ink/60">
            جدیدترین‌ها، حراج‌های خصوصی و یادداشت‌های گاه‌به‌گاه استودیو. بدون هیاهو.
          </p>

          <form onSubmit={submit} className="mx-auto mt-8 flex max-w-md flex-col gap-2 sm:flex-row" noValidate>
            <label htmlFor="newsletter-email" className="sr-only">
              ایمیل شما
            </label>
            <input
              id="newsletter-email"
              type="email"
              value={email}
              onChange={(event) => {
                setEmail(event.target.value);
                if (status !== 'idle') setStatus('idle');
              }}
              placeholder="ایمیل شما"
              aria-invalid={status === 'error'}
              aria-describedby="newsletter-note"
              className="h-12 flex-1 border border-ink/15 bg-ivory px-4 text-sm outline-none transition-colors placeholder:text-ink/35 focus:border-ink"
            />
            <button type="submit" className="btn-dark h-12 justify-center px-7">
              عضویت
              <ArrowLeft size={15} />
            </button>
          </form>

          <div className="mt-3 min-h-5" aria-live="polite">
            {status === 'error' && (
              <p className="text-[11px] text-coral">لطفاً یک ایمیل معتبر وارد کنید.</p>
            )}
            {status === 'success' && (
              <p className="inline-flex items-center gap-1.5 text-[11px] text-ink/70">
                <Check size={13} className="text-gold" /> عضو خبرنامه شدید.
              </p>
            )}
          </div>

          <p id="newsletter-note" className="mt-2 text-[10px] uppercase tracking-wide2 text-ink/35">
            فروشگاه نمایشی — ایمیلی ارسال نمی‌شود و هیچ نشانی ذخیره نمی‌گردد.
          </p>
        </div>
      </div>
    </section>
  );
}
