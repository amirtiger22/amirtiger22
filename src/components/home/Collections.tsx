import { Link } from 'react-router-dom';
import { ArrowLeft } from 'lucide-react';
import { COLLECTIONS } from '../../data/site';
import { SectionHeader } from '../product/ProductGrid';
import { toPersianDigits } from '../../lib/format';

const SPANS = [
  'lg:col-span-7 aspect-[4/5] lg:aspect-[5/6]',
  'lg:col-span-5 aspect-[4/3]',
  'lg:col-span-5 aspect-[4/3]',
  'lg:col-span-7 aspect-[4/5] lg:aspect-[5/4]',
];

export default function Collections() {
  return (
    <section className="bg-ivory pb-16 lg:pb-24" aria-labelledby="collections-heading">
      <div className="shell">
        <div className="reveal">
          <SectionHeader
            eyebrow="کالکشن‌های منتخب"
            id="collections-heading"
            title="گزیده، نه گردآمده"
            linkLabel="همهٔ کالکشن‌ها"
            linkTo="/collections"
          />
        </div>

        <div className="mt-8 grid gap-3 lg:mt-10 lg:grid-cols-12 lg:gap-4">
          {COLLECTIONS.slice(0, 4).map((collection, index) => (
            <Link
              key={collection.slug}
              to={`/collections/${collection.slug}`}
              className={`group relative overflow-hidden bg-mist ${SPANS[index]}`}
            >
              <img
                src={collection.image}
                alt={collection.title}
                loading="lazy"
                className="h-full w-full object-cover transition-transform duration-[900ms] ease-luxe group-hover:scale-[1.04]"
              />
              <span
                aria-hidden
                className="absolute inset-0 bg-gradient-to-t from-navy/80 via-navy/20 to-transparent"
              />
              <span className="absolute inset-x-0 bottom-0 p-5 sm:p-7">
                <span className="block font-display text-[10px] font-semibold uppercase tracking-luxe text-gold">
                  کالکشن {toPersianDigits(String(index + 1).padStart(2, '0'))}
                </span>
                <span className="mt-2 block font-serif text-2xl font-medium leading-tight text-ivory sm:text-3xl">
                  {collection.title}
                </span>
                <span className="mt-2 hidden max-w-xs text-[12px] leading-relaxed text-ivory/65 sm:block">
                  {collection.description}
                </span>
                <span className="mt-4 inline-flex items-center gap-2 text-[10px] font-medium uppercase tracking-wide2 text-ivory">
                  مشاهدهٔ کالکشن
                  <ArrowLeft
                    size={13}
                    className="transition-transform duration-300 group-hover:-translate-x-1"
                  />
                </span>
              </span>
            </Link>
          ))}
        </div>
      </div>
    </section>
  );
}
