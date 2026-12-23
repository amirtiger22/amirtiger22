import { Link, useParams } from 'react-router-dom';
import { ArrowRight } from 'lucide-react';
import { COLLECTIONS } from '../data/site';
import { collectionProducts } from '../data/products';
import ProductGrid from '../components/product/ProductGrid';
import NotFound from './NotFound';

export default function CollectionDetail() {
  const { slug = '' } = useParams();
  const collection = COLLECTIONS.find((item) => item.slug === slug);

  if (!collection) return <NotFound />;

  const items = collectionProducts(collection.slug);

  return (
    <div className="bg-ivory">
      <section className="relative flex min-h-[380px] items-end overflow-hidden bg-navy py-14 lg:min-h-[460px]">
        <img
          src={collection.image}
          alt=""
          className="absolute inset-0 h-full w-full object-cover"
          aria-hidden
        />
        <div aria-hidden className="absolute inset-0 bg-gradient-to-t from-navy/85 via-navy/45 to-navy/20" />
        <div className="shell relative w-full">
          <nav aria-label="Breadcrumb" className="text-[10px] uppercase tracking-wide3 text-ivory/60">
            <Link to="/" className="hover:text-ivory">
              Home
            </Link>
            <span className="mx-2">/</span>
            <Link to="/collections" className="hover:text-ivory">
              Collections
            </Link>
            <span className="mx-2">/</span>
            <span className="text-ivory">{collection.title}</span>
          </nav>
          <h1 className="mt-4 max-w-2xl font-serif text-[clamp(2.2rem,5vw,3.8rem)] font-medium leading-[1.02] text-ivory">
            {collection.title}
          </h1>
          <p className="mt-4 max-w-md text-sm leading-relaxed text-ivory/70">{collection.description}</p>
          <p className="mt-4 text-[10px] uppercase tracking-wide3 text-ivory/50">
            {items.length} {items.length === 1 ? 'piece' : 'pieces'}
          </p>
        </div>
      </section>

      <section className="shell py-12 lg:py-16">
        {items.length > 0 ? (
          <ProductGrid products={items} />
        ) : (
          <div className="py-16 text-center">
            <p className="font-serif text-2xl">This collection is being restocked.</p>
            <Link to="/shop" className="btn-dark mt-6">
              Shop everything
              <ArrowRight size={15} />
            </Link>
          </div>
        )}

        <div className="mt-14 flex flex-wrap items-center justify-between gap-4 border-t border-line pt-6">
          <Link to="/collections" className="link-arrow">
            All collections
          </Link>
          <Link to="/shop" className="link-arrow">
            Shop everything
            <ArrowRight size={14} />
          </Link>
        </div>
      </section>
    </div>
  );
}
