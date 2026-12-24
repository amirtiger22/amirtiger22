import { saleProducts } from '../../data/products';
import ProductGrid from '../product/ProductGrid';

export default function SaleSection() {
  return (
    <section className="bg-mist/70 py-16 lg:py-24" aria-labelledby="sale-heading">
      <div className="shell">
        <div className="reveal flex flex-wrap items-end justify-between gap-4">
          <div>
            <p className="eyebrow text-coral">پیشنهادهای ویژه</p>
            <h2 id="sale-heading" className="section-title mt-2">
              قطعه‌های منتخب. <span className="text-ink/45">قیمت‌های ویژه.</span>
            </h2>
          </div>
          <p className="max-w-xs text-[11px] leading-relaxed text-ink/50">
            آخرین تخفیف‌ها روی رنگ‌های آرشیوی و سایزهای باقی‌مانده. وقتی تمام شوند، دیگر برنمی‌گردند.
          </p>
        </div>

        <div className="mt-8 lg:mt-10">
          <ProductGrid products={saleProducts} />
        </div>
      </div>
    </section>
  );
}
