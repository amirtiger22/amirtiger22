import { bestSellers } from '../../data/products';
import ProductGrid, { SectionHeader } from '../product/ProductGrid';

export default function BestSellers() {
  return (
    <section className="bg-ivory pb-16 lg:pb-24" aria-labelledby="best-sellers-heading">
      <div className="shell">
        <div className="reveal">
          <SectionHeader
            eyebrow="پرطرفدارترین‌ها"
            id="best-sellers-heading"
            title="پرفروش‌ها"
            linkLabel="مشاهدهٔ همه"
            linkTo="/shop?sort=popular"
          />
        </div>
        <div className="mt-8 lg:mt-10">
          <ProductGrid products={bestSellers} />
        </div>
      </div>
    </section>
  );
}
