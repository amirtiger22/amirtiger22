import { useEffect, useMemo, useRef, useState } from 'react';
import { Link, useNavigate } from 'react-router-dom';
import { Search, X } from 'lucide-react';
import { products } from '../../data/products';
import { TYPE_LABELS } from '../../data/labels';
import { formatPrice, toPersianDigits } from '../../lib/format';

const SUGGESTIONS = ['پالتو پشمی', 'بافت', 'کتانی', 'کیف چرم', 'چرم'];

export default function SearchOverlay({ open, onClose }: { open: boolean; onClose: () => void }) {
  const [query, setQuery] = useState('');
  const inputRef = useRef<HTMLInputElement>(null);
  const navigate = useNavigate();

  useEffect(() => {
    if (!open) return;
    setQuery('');
    const timer = window.setTimeout(() => inputRef.current?.focus(), 60);
    const onKey = (event: KeyboardEvent) => {
      if (event.key === 'Escape') onClose();
    };
    document.addEventListener('keydown', onKey);
    document.body.style.overflow = 'hidden';
    return () => {
      window.clearTimeout(timer);
      document.removeEventListener('keydown', onKey);
      document.body.style.overflow = '';
    };
  }, [open, onClose]);

  const results = useMemo(() => {
    const term = query.trim().toLowerCase();
    if (!term) return [];
    return products
      .filter((product) =>
        [product.name, product.type, product.department, product.description]
          .join(' ')
          .toLowerCase()
          .includes(term),
      )
      .slice(0, 6);
  }, [query]);

  if (!open) return null;

  const submit = (term: string) => {
    navigate(`/shop?q=${encodeURIComponent(term)}`);
    onClose();
  };

  return (
    <div className="fixed inset-0 z-[60] bg-ivory" role="dialog" aria-modal="true" aria-label="جست‌وجو">
      <div className="shell flex h-16 items-center justify-between border-b border-line lg:h-[76px]">
        <span className="eyebrow">جست‌وجو</span>
        <button
          type="button"
          onClick={onClose}
          aria-label="بستن جست‌وجو"
          className="flex h-10 w-10 items-center justify-center text-ink transition-colors hover:text-taupe"
        >
          <X size={20} strokeWidth={1.5} />
        </button>
      </div>

      <div className="shell pt-10 lg:pt-16">
        <form
          role="search"
          onSubmit={(event) => {
            event.preventDefault();
            if (query.trim()) submit(query.trim());
          }}
          className="flex items-center gap-4 border-b border-ink/20 pb-4"
        >
          <Search size={22} strokeWidth={1.2} className="shrink-0 text-ink/40" aria-hidden />
          <input
            ref={inputRef}
            value={query}
            onChange={(event) => setQuery(event.target.value)}
            placeholder="جست‌وجوی پالتو، بافت، کفش…"
            aria-label="جست‌وجوی محصولات"
            className="w-full bg-transparent font-display text-2xl font-semibold tracking-tight outline-none placeholder:text-ink/25 sm:text-4xl"
          />
        </form>

        {!query.trim() && (
          <div className="pt-8">
            <p className="eyebrow">جست‌وجوهای پرطرفدار</p>
            <div className="mt-4 flex flex-wrap gap-2">
              {SUGGESTIONS.map((term) => (
                <button key={term} type="button" onClick={() => setQuery(term)} className="chip">
                  {term}
                </button>
              ))}
            </div>
          </div>
        )}

        {query.trim() && (
          <div className="pt-8">
            <div className="flex items-baseline justify-between">
              <p className="eyebrow">{toPersianDigits(results.length)} نتیجه</p>
              {results.length > 0 && (
                <button type="button" onClick={() => submit(query.trim())} className="link-arrow">
                  مشاهدهٔ همه
                </button>
              )}
            </div>

            <ul className="mt-6 grid gap-x-8 gap-y-2 sm:grid-cols-2">
              {results.map((product) => (
                <li key={product.id}>
                  <Link
                    to={`/product/${product.slug}`}
                    onClick={onClose}
                    className="group flex items-center gap-4 border-b border-line py-3"
                  >
                    <img
                      src={product.images[0]}
                      alt={product.name}
                      loading="lazy"
                      className="h-20 w-16 shrink-0 bg-mist object-cover"
                    />
                    <span className="min-w-0 flex-1">
                      <span className="block truncate font-display text-sm font-semibold tracking-wide3">
                        {product.name}
                      </span>
                      <span className="mt-0.5 block text-xs tracking-wide3 text-ink/45">
                        {TYPE_LABELS[product.type]}
                      </span>
                    </span>
                    <span className="text-sm text-ink/70">{formatPrice(product.price)}</span>
                  </Link>
                </li>
              ))}
            </ul>

            {results.length === 0 && (
              <p className="mt-6 max-w-md text-sm text-ink/60">
                چیزی برای «{query}» پیدا نشد. نام یک پارچه، دسته یا قطعه را امتحان کنید — مثلاً «بافت» یا
                «کتانی».
              </p>
            )}
          </div>
        )}
      </div>
    </div>
  );
}
