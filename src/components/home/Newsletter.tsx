import { useState } from 'react';
import { ArrowRight, Check } from 'lucide-react';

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
            className="pointer-events-none absolute -right-16 -top-16 h-48 w-48 rounded-full border border-ink/10"
          />
          <span
            aria-hidden
            className="pointer-events-none absolute -bottom-20 -left-10 h-56 w-56 rounded-full border border-ink/10"
          />

          <p className="eyebrow">The List</p>
          <h2 id="newsletter-heading" className="serif-title mx-auto mt-4 max-w-lg">
            Be first to know.
          </h2>
          <p className="mx-auto mt-4 max-w-md text-[13px] leading-relaxed text-ink/60">
            New arrivals, private sales and the occasional note from the studio. No noise.
          </p>

          <form onSubmit={submit} className="mx-auto mt-8 flex max-w-md flex-col gap-2 sm:flex-row" noValidate>
            <label htmlFor="newsletter-email" className="sr-only">
              Email address
            </label>
            <input
              id="newsletter-email"
              type="email"
              value={email}
              onChange={(event) => {
                setEmail(event.target.value);
                if (status !== 'idle') setStatus('idle');
              }}
              placeholder="Your email address"
              aria-invalid={status === 'error'}
              aria-describedby="newsletter-note"
              className="h-12 flex-1 border border-ink/15 bg-ivory px-4 text-sm outline-none transition-colors placeholder:text-ink/35 focus:border-ink"
            />
            <button type="submit" className="btn-dark h-12 justify-center px-7">
              Subscribe
              <ArrowRight size={15} />
            </button>
          </form>

          <div className="mt-3 min-h-5" aria-live="polite">
            {status === 'error' && (
              <p className="text-[11px] text-coral">Please enter a valid email address.</p>
            )}
            {status === 'success' && (
              <p className="inline-flex items-center gap-1.5 text-[11px] text-ink/70">
                <Check size={13} className="text-gold" /> You’re on the list.
              </p>
            )}
          </div>

          <p id="newsletter-note" className="mt-2 text-[10px] uppercase tracking-wide2 text-ink/35">
            Demo storefront — no emails are sent and no address is stored.
          </p>
        </div>
      </div>
    </section>
  );
}
