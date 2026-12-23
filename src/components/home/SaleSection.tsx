import { saleProducts } from '../../data/products';
import ProductGrid from '../product/ProductGrid';

export default function SaleSection() {
  return (
    <section className="bg-mist/70 py-16 lg:py-24" aria-labelledby="sale-heading">
      <div className="shell">
        <div className="reveal flex flex-wrap items-end justify-between gap-4">
          <div>
            <p className="eyebrow text-coral">Special Offers</p>
            <h2 id="sale-heading" className="section-title mt-2">
              Selected Pieces. <span className="text-ink/45">Special Prices.</span>
            </h2>
          </div>
          <p className="max-w-xs text-[11px] leading-relaxed text-ink/50">
            Final markdowns on archive colours and last sizes. Once they’re gone, they don’t return.
          </p>
        </div>

        <div className="mt-8 lg:mt-10">
          <ProductGrid products={saleProducts} />
        </div>
      </div>
    </section>
  );
}
