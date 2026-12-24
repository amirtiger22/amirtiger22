import { useMemo, useState } from 'react';
import { Link, useSearchParams } from 'react-router-dom';
import { ChevronDown, SlidersHorizontal, X } from 'lucide-react';
import { priceBounds, products } from '../data/products';
import { formatNumber, formatPrice, toPersianDigits } from '../lib/format';
import { DEPARTMENT_LABELS, SORT_LABELS, TYPE_LABELS } from '../data/labels';
import ProductCard from '../components/product/ProductCard';
import { COLLECTIONS } from '../data/site';

const DEPARTMENTS = [
  { value: 'all', label: 'همه' },
  { value: 'women', label: DEPARTMENT_LABELS.women },
  { value: 'men', label: DEPARTMENT_LABELS.men },
  { value: 'shoes', label: DEPARTMENT_LABELS.shoes },
  { value: 'bags', label: DEPARTMENT_LABELS.bags },
  { value: 'accessories', label: DEPARTMENT_LABELS.accessories },
];

const SORTS = [
  { value: 'featured', label: SORT_LABELS.featured },
  { value: 'newest', label: SORT_LABELS.newest },
  { value: 'popular', label: SORT_LABELS.popular },
  { value: 'price-asc', label: SORT_LABELS['price-asc'] },
  { value: 'price-desc', label: SORT_LABELS['price-desc'] },
];

const TITLES: Record<string, string> = {
  all: 'کالکشن',
  ...DEPARTMENT_LABELS,
};

export default function Shop() {
  const [params, setParams] = useSearchParams();
  const department = params.get('department') ?? 'all';
  const type = params.get('type') ?? 'all';
  const collection = params.get('collection') ?? '';
  const query = params.get('q') ?? '';
  const saleOnly = params.get('sale') === '1';
  const sort = params.get('sort') ?? 'featured';

  const [sizes, setSizes] = useState<string[]>([]);
  const [colors, setColors] = useState<string[]>([]);
  const [maxPrice, setMaxPrice] = useState(priceBounds.max);
  const [filtersOpen, setFiltersOpen] = useState(false);

  const setParam = (key: string, value: string) => {
    const next = new URLSearchParams(params);
    if (!value || value === 'all') next.delete(key);
    else next.set(key, value);
    setParams(next, { replace: true });
  };

  const scope = useMemo(
    () => (department === 'all' ? products : products.filter((p) => p.department === department)),
    [department],
  );

  const typeOptions = useMemo(
    () => Array.from(new Set(scope.map((p) => p.type))).sort(),
    [scope],
  );

  const sizeOptions = useMemo(() => {
    const set = new Set<string>();
    scope.forEach((product) => product.sizes.forEach((size) => size !== 'One Size' && set.add(size)));
    return Array.from(set).sort((a, b) => a.localeCompare(b, undefined, { numeric: true }));
  }, [scope]);

  const colorOptions = useMemo(() => {
    const map = new Map<string, string>();
    scope.forEach((product) => product.colors.forEach((color) => map.set(color.name, color.hex)));
    return Array.from(map, ([name, hex]) => ({ name, hex }));
  }, [scope]);

  const results = useMemo(() => {
    const term = query.trim().toLowerCase();
    const list = products.filter((product) => {
      if (department !== 'all' && product.department !== department) return false;
      if (type !== 'all' && product.type !== type) return false;
      if (collection && !product.collections.includes(collection)) return false;
      if (saleOnly && !product.compareAt) return false;
      if (sizes.length && !product.sizes.some((size) => sizes.includes(size))) return false;
      if (colors.length && !product.colors.some((color) => colors.includes(color.name))) return false;
      if (product.price > maxPrice) return false;
      if (term) {
        const haystack = [product.name, product.type, product.department, product.description, ...product.collections]
          .join(' ')
          .toLowerCase();
        if (!haystack.includes(term)) return false;
      }
      return true;
    });

    const sorted = [...list];
    if (sort === 'newest') sorted.sort((a, b) => +new Date(b.releasedAt) - +new Date(a.releasedAt));
    else if (sort === 'popular') sorted.sort((a, b) => b.popularity - a.popularity);
    else if (sort === 'price-asc') sorted.sort((a, b) => a.price - b.price);
    else if (sort === 'price-desc') sorted.sort((a, b) => b.price - a.price);
    return sorted;
  }, [department, type, collection, saleOnly, sizes, colors, maxPrice, query, sort]);

  const activeCount =
    (department !== 'all' ? 1 : 0) +
    (type !== 'all' ? 1 : 0) +
    (collection ? 1 : 0) +
    (saleOnly ? 1 : 0) +
    sizes.length +
    colors.length +
    (maxPrice < priceBounds.max ? 1 : 0) +
    (query ? 1 : 0);

  const resetAll = () => {
    setSizes([]);
    setColors([]);
    setMaxPrice(priceBounds.max);
    setParams(new URLSearchParams(), { replace: true });
  };

  const toggle = (value: string, list: string[], setList: (next: string[]) => void) => {
    setList(list.includes(value) ? list.filter((item) => item !== value) : [...list, value]);
  };

  const filterPanel = (
    <div className="space-y-8">
      <FilterGroup title="دسته‌بندی">
        <div className="flex flex-wrap gap-1.5">
          {DEPARTMENTS.map((item) => (
            <button
              key={item.value}
              type="button"
              onClick={() => setParam('department', item.value)}
              aria-pressed={department === item.value}
              className={`chip ${department === item.value ? 'chip-active' : ''}`}
            >
              {item.label}
            </button>
          ))}
        </div>
      </FilterGroup>

      <FilterGroup title="نوع محصول">
        <div className="flex flex-wrap gap-1.5">
          <button
            type="button"
            onClick={() => setParam('type', 'all')}
            aria-pressed={type === 'all'}
            className={`chip ${type === 'all' ? 'chip-active' : ''}`}
          >
            همه
          </button>
          {typeOptions.map((option) => (
            <button
              key={option}
              type="button"
              onClick={() => setParam('type', option)}
              aria-pressed={type === option}
              className={`chip ${type === option ? 'chip-active' : ''}`}
            >
              {TYPE_LABELS[option]}
            </button>
          ))}
        </div>
      </FilterGroup>

      <FilterGroup title="سایز">
        <div className="flex flex-wrap gap-1.5">
          {sizeOptions.map((size) => (
            <button
              key={size}
              type="button"
              onClick={() => toggle(size, sizes, setSizes)}
              aria-pressed={sizes.includes(size)}
              className={`min-w-9 border px-2.5 py-1.5 text-[11px] uppercase tracking-wide3 transition-colors ${
                sizes.includes(size)
                  ? 'border-ink bg-ink text-ivory'
                  : 'border-line text-ink/70 hover:border-ink/40'
              }`}
            >
              {toPersianDigits(size)}
            </button>
          ))}
        </div>
      </FilterGroup>

      <FilterGroup title="رنگ">
        <div className="flex flex-wrap gap-2">
          {colorOptions.map((color) => (
            <button
              key={color.name}
              type="button"
              onClick={() => toggle(color.name, colors, setColors)}
              aria-pressed={colors.includes(color.name)}
              title={color.name}
              aria-label={color.name}
              className={`h-7 w-7 rounded-full ring-1 ring-inset ring-ink/15 transition-all ${
                colors.includes(color.name) ? 'outline outline-1 outline-offset-2 outline-ink' : ''
              }`}
              style={{ backgroundColor: color.hex }}
            />
          ))}
        </div>
      </FilterGroup>

      <FilterGroup title="قیمت">
        <input
          type="range"
          min={priceBounds.min}
          max={priceBounds.max}
          step={100000}
          value={maxPrice}
          onChange={(event) => setMaxPrice(Number(event.target.value))}
          aria-label="حداکثر قیمت"
          className="w-full accent-ink"
        />
        <div className="mt-1 flex justify-between text-[10px] uppercase tracking-wide3 text-ink/45">
          <span>{formatPrice(priceBounds.min)}</span>
          <span>تا {formatPrice(maxPrice)}</span>
        </div>
      </FilterGroup>

      <FilterGroup title="کالکشن">
        <div className="flex flex-wrap gap-1.5">
          {COLLECTIONS.map((item) => (
            <button
              key={item.slug}
              type="button"
              onClick={() => setParam('collection', collection === item.slug ? '' : item.slug)}
              aria-pressed={collection === item.slug}
              className={`chip ${collection === item.slug ? 'chip-active' : ''}`}
            >
              {item.title}
            </button>
          ))}
        </div>
      </FilterGroup>

      <button type="button" onClick={resetAll} className="link-arrow">
        پاک کردن همهٔ فیلترها
      </button>
    </div>
  );

  return (
    <div className="bg-ivory">
      <div className="border-b border-line">
        <div className="shell py-9 lg:py-14">
          <nav aria-label="مسیر صفحه" className="text-[10px] uppercase tracking-wide3 text-ink/40">
            <Link to="/" className="transition-colors hover:text-ink">
              خانه
            </Link>
            <span className="mx-2">/</span>
            <span className="text-ink/70">{saleOnly ? 'حراج' : TITLES[department] ?? 'فروشگاه'}</span>
          </nav>
          <div className="mt-4 flex flex-wrap items-end justify-between gap-4">
            <div>
              <h1 className="font-display text-[clamp(2rem,4vw,3.2rem)] font-extrabold uppercase leading-none tracking-tight">
                {saleOnly ? 'حراج' : query ? `«${query}»` : TITLES[department] ?? 'فروشگاه'}
              </h1>
              <p className="mt-3 max-w-md text-[13px] leading-relaxed text-ink/55">
                {saleOnly
                  ? 'تخفیف‌های پایانی روی رنگ‌های آرشیوی و آخرین سایزها.'
                  : 'قطعه‌هایی سنجیده از الیاف طبیعی — دوخته‌شده برای سال‌ها، نه یک فصل.'}
              </p>
            </div>
            <p className="text-[11px] uppercase tracking-wide3 text-ink/45">
              {formatNumber(results.length)} محصول
            </p>
          </div>
        </div>
      </div>

      <div className="shell grid gap-10 py-8 lg:grid-cols-[240px_1fr] lg:gap-12 lg:py-12">
        <aside className="hidden lg:block">
          <div className="sticky top-24">
            <div className="mb-6 flex items-center justify-between">
              <h2 className="text-[11px] font-semibold uppercase tracking-luxe">فیلترها</h2>
              {activeCount > 0 && (
                <button type="button" onClick={resetAll} className="text-[10px] uppercase tracking-wide3 text-ink/45 hover:text-coral">
                  پاک کردن ({toPersianDigits(activeCount)})
                </button>
              )}
            </div>
            {filterPanel}
          </div>
        </aside>

        <div>
          <div className="mb-6 flex items-center justify-between gap-3 border-b border-line pb-4">
            <button
              type="button"
              onClick={() => setFiltersOpen(true)}
              className="inline-flex items-center gap-2 border border-line px-3 py-2 text-[10px] uppercase tracking-wide2 transition-colors hover:border-ink lg:hidden"
            >
              <SlidersHorizontal size={14} />
              فیلترها
              {activeCount > 0 && <span className="text-coral">({toPersianDigits(activeCount)})</span>}
            </button>

            <div className="ms-auto flex items-center gap-2">
              <label htmlFor="sort" className="hidden text-[10px] uppercase tracking-wide3 text-ink/45 sm:block">
                مرتب‌سازی بر اساس
              </label>
              <div className="relative">
                <select
                  id="sort"
                  value={sort}
                  onChange={(event) => setParam('sort', event.target.value)}
                  className="appearance-none border border-line bg-ivory py-2 ps-3 pe-8 text-[11px] uppercase tracking-wide3 outline-none transition-colors hover:border-ink focus:border-ink"
                >
                  {SORTS.map((option) => (
                    <option key={option.value} value={option.value}>
                      {option.label}
                    </option>
                  ))}
                </select>
                <ChevronDown
                  size={13}
                  aria-hidden
                  className="pointer-events-none absolute end-2.5 top-1/2 -translate-y-1/2 text-ink/50"
                />
              </div>
            </div>
          </div>

          {(sizes.length > 0 || colors.length > 0 || query) && (
            <div className="mb-5 flex flex-wrap items-center gap-2">
              {query && (
                <button type="button" onClick={() => setParam('q', '')} className="chip chip-active">
                  «{query}» <X size={11} />
                </button>
              )}
              {sizes.map((size) => (
                <button key={size} type="button" onClick={() => toggle(size, sizes, setSizes)} className="chip chip-active">
                  سایز {toPersianDigits(size)} <X size={11} />
                </button>
              ))}
              {colors.map((color) => (
                <button key={color} type="button" onClick={() => toggle(color, colors, setColors)} className="chip chip-active">
                  {color} <X size={11} />
                </button>
              ))}
            </div>
          )}

          {results.length > 0 ? (
            <div className="grid grid-cols-2 gap-x-4 gap-y-9 sm:gap-x-5 md:grid-cols-3 lg:gap-x-6 lg:gap-y-12">
              {results.map((product) => (
                <ProductCard key={product.id} product={product} />
              ))}
            </div>
          ) : (
            <div className="border border-line px-6 py-20 text-center">
              <p className="font-serif text-2xl">هیچ محصولی با این فیلترها پیدا نشد</p>
              <p className="mx-auto mt-3 max-w-sm text-sm text-ink/55">
                محدودهٔ قیمت را بازتر کنید یا یکی از سایزها را بردارید — کالکشن عمداً کوچک است.
              </p>
              <button type="button" onClick={resetAll} className="btn-dark mt-6">
                پاک کردن فیلترها
              </button>
            </div>
          )}
        </div>
      </div>

      <div className={`fixed inset-0 z-[75] lg:hidden ${filtersOpen ? '' : 'pointer-events-none'}`} aria-hidden={!filtersOpen}>
        <div
          onClick={() => setFiltersOpen(false)}
          className={`absolute inset-0 bg-navy/40 transition-opacity duration-400 ${
            filtersOpen ? 'opacity-100' : 'opacity-0'
          }`}
        />
        <div
          role="dialog"
          aria-modal="true"
          aria-label="فیلترها"
          className={`absolute inset-y-0 start-0 flex w-[88%] max-w-sm flex-col bg-ivory transition-transform duration-400 ease-luxe ${
            filtersOpen ? 'translate-x-0' : 'translate-x-full'
          }`}
        >
          <div className="flex items-center justify-between border-b border-line px-5 py-4">
            <h2 className="text-[11px] font-semibold uppercase tracking-luxe">فیلترها</h2>
            <button
              type="button"
              onClick={() => setFiltersOpen(false)}
              aria-label="بستن فیلترها"
              className="flex h-9 w-9 items-center justify-center"
            >
              <X size={18} strokeWidth={1.5} />
            </button>
          </div>
          <div className="flex-1 overflow-y-auto px-5 py-6">{filterPanel}</div>
          <div className="border-t border-line px-5 py-4">
            <button type="button" onClick={() => setFiltersOpen(false)} className="btn-dark w-full">
              نمایش {formatNumber(results.length)} محصول
            </button>
          </div>
        </div>
      </div>
    </div>
  );
}

function FilterGroup({ title, children }: { title: string; children: React.ReactNode }) {
  return (
    <div>
      <h3 className="mb-3 text-[10px] font-semibold uppercase tracking-wide2 text-ink/45">{title}</h3>
      {children}
    </div>
  );
}
