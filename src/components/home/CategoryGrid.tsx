import { Link } from 'react-router-dom';
import { ArrowUpLeft } from 'lucide-react';
import { CATEGORY_TILES } from '../../data/site';
import { SectionHeader } from '../product/ProductGrid';

const LAYOUT = [
  'col-span-2 lg:col-span-2 lg:row-span-2 aspect-[4/5] lg:aspect-auto lg:h-full',
  'col-span-2 lg:col-span-2 aspect-[16/10]',
  'col-span-1 aspect-[3/4]',
  'col-span-1 aspect-[3/4]',
  'col-span-2 aspect-[16/9]',
  'col-span-2 lg:col-span-4 aspect-[16/7] lg:aspect-[21/6]',
];

export default function CategoryGrid() {
  return (
    <section className="bg-ivory pb-16 lg:pb-24" aria-labelledby="categories-heading">
      <div className="shell">
        <div className="reveal">
          <SectionHeader
            eyebrow="خرید بر اساس دسته"
            id="categories-heading"
            title="سیلوئت خود را پیدا کنید"
          />
        </div>

        <div className="mt-8 grid grid-cols-2 gap-3 lg:mt-10 lg:grid-cols-4 lg:gap-4">
          {CATEGORY_TILES.map((tile, index) => (
            <Link
              key={tile.label}
              to={tile.to}
              className={`group relative overflow-hidden bg-mist ${LAYOUT[index]}`}
            >
              <img
                src={tile.image}
                alt={tile.label}
                loading="lazy"
                className="h-full w-full object-cover transition-transform duration-[900ms] ease-luxe group-hover:scale-[1.05]"
              />
              <span
                aria-hidden
                className="absolute inset-0 bg-gradient-to-t from-navy/70 via-navy/10 to-transparent opacity-80 transition-opacity duration-500 group-hover:opacity-95"
              />
              <span className="absolute inset-x-0 bottom-0 flex items-end justify-between gap-3 p-4 sm:p-5">
                <span>
                  <span className="block font-display text-lg font-extrabold uppercase leading-none tracking-tight text-ivory sm:text-xl">
                    {tile.label}
                  </span>
                  <span className="mt-1.5 hidden text-[10px] uppercase tracking-wide2 text-ivory/70 sm:block">
                    {tile.caption}
                  </span>
                </span>
                <span className="flex h-8 w-8 shrink-0 items-center justify-center rounded-full border border-ivory/40 text-ivory transition-all duration-300 group-hover:border-gold group-hover:bg-gold group-hover:text-navy">
                  <ArrowUpLeft size={15} strokeWidth={1.6} />
                </span>
              </span>
            </Link>
          ))}
        </div>
      </div>
    </section>
  );
}
