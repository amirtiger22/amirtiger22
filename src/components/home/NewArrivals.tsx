import { newArrivals } from '../../data/products';
import ProductCarousel from '../product/ProductCarousel';
import { SectionHeader } from '../product/ProductGrid';

export default function NewArrivals() {
  return (
    <section className="bg-ivory pb-16 lg:pb-24" aria-labelledby="new-arrivals-heading">
      <div className="shell">
        <div className="reveal">
          <SectionHeader
            eyebrow="تازه رسیده"
            id="new-arrivals-heading"
            title="فصل تازه، استایل تازه."
            linkLabel="مشاهدهٔ همه"
            linkTo="/shop?sort=newest"
          />
        </div>
        <div className="mt-7 lg:mt-9">
          <ProductCarousel products={newArrivals} label="جدیدترین محصولات" />
        </div>
      </div>
    </section>
  );
}
