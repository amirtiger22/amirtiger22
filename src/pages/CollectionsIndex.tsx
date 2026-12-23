import { Link } from 'react-router-dom';
import { ArrowRight } from 'lucide-react';
import { COLLECTIONS } from '../data/site';
import { collectionProducts } from '../data/products';

export default function CollectionsIndex() {
  return (
    <div className="bg-ivory">
      <div className="shell py-10 lg:py-16">
        <div className="max-w-2xl border-b border-line pb-8">
          <p className="eyebrow">Collections</p>
          <h1 className="mt-4 font-serif text-[clamp(2.2rem,5vw,3.8rem)] font-medium leading-[1.02]">
            Stories told in fabric.
          </h1>
          <p className="mt-4 text-sm leading-relaxed text-ink/55">
            Four edits, one point of view: fewer pieces, better made, easier to live in. Each collection is
            built around a handful of silhouettes that work together.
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
                  <p className="eyebrow">Collection {String(index + 1).padStart(2, '0')}</p>
                  <h2 className="mt-3 font-serif text-3xl font-medium leading-tight sm:text-4xl">
                    {collection.title}
                  </h2>
                  <p className="mt-4 max-w-md text-sm leading-relaxed text-ink/60">{collection.description}</p>
                  <p className="mt-4 text-[10px] uppercase tracking-wide3 text-ink/40">
                    {count} {count === 1 ? 'piece' : 'pieces'}
                  </p>
                  <Link to={`/collections/${collection.slug}`} className="btn-outline group mt-6">
                    Shop the collection
                    <ArrowRight size={15} className="transition-transform duration-300 group-hover:translate-x-1" />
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
