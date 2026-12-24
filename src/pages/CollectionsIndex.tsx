import { Link } from 'react-router-dom';
import { ArrowLeft } from 'lucide-react';
import { COLLECTIONS } from '../data/site';
import { collectionProducts } from '../data/products';
import { toPersianDigits } from '../lib/format';

export default function CollectionsIndex() {
  return (
    <div className="bg-ivory">
      <div className="shell py-10 lg:py-16">
        <div className="max-w-2xl border-b border-line pb-8">
          <p className="eyebrow">کالکشن‌ها</p>
          <h1 className="mt-4 font-serif text-[clamp(2.2rem,5vw,3.8rem)] font-medium leading-[1.02]">
            روایت‌هایی که با پارچه گفته می‌شوند.
          </h1>
          <p className="mt-4 text-sm leading-relaxed text-ink/55">
            چند ادیت، یک نگاه: قطعه‌های کمتر، ساختِ بهتر، زندگیِ آسان‌تر. هر کالکشن حول چند سیلوئت شکل گرفته
            که با هم هماهنگ‌اند.
          </p>
        </div>

        <div className="mt-10 space-y-12 lg:space-y-16">
          {COLLECTIONS.map((collection, index) => {
            const count = collectionProducts(collection.slug).length;
            return (
              <article
                key={collection.slug}
                className={`grid items-center gap-8 lg:grid-cols-2 lg:gap-14 ${
                  index % 2 === 1 ? 'lg:[&>a]:order-2' : ''
                }`}
              >
                <Link
                  to={`/collections/${collection.slug}`}
                  className="group block overflow-hidden bg-mist"
                >
                  <img
                    src={collection.image}
                    alt={collection.title}
                    loading="lazy"
                    className="aspect-[16/10] w-full object-cover transition-transform duration-[900ms] ease-luxe group-hover:scale-[1.04]"
                  />
                </Link>
                <div>
                  <p className="eyebrow">
                    کالکشن {toPersianDigits(String(index + 1).padStart(2, '0'))}
                  </p>
                  <h2 className="mt-3 font-serif text-3xl font-medium leading-tight sm:text-4xl">
                    {collection.title}
                  </h2>
                  <p className="mt-4 max-w-md text-sm leading-relaxed text-ink/60">{collection.description}</p>
                  <p className="mt-4 text-[10px] uppercase tracking-wide3 text-ink/40">
                    {toPersianDigits(count)} قطعه
                  </p>
                  <Link to={`/collections/${collection.slug}`} className="btn-outline group mt-6">
                    خرید از کالکشن
                    <ArrowLeft size={15} className="transition-transform duration-300 group-hover:-translate-x-1" />
                  </Link>
                </div>
              </article>
            );
          })}
        </div>
      </div>
    </div>
  );
}
