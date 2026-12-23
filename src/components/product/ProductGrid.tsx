import { Link } from 'react-router-dom';
import { ArrowRight } from 'lucide-react';
import type { Product } from '../../data/products';
import ProductCard from './ProductCard';

export default function ProductGrid({ products }: { products: Product[] }) {
  if (!products.length) return null;
  return (
    <div className="grid grid-cols-2 gap-x-4 gap-y-9 sm:gap-x-5 md:grid-cols-3 lg:gap-x-6 lg:gap-y-12">
      {products.map((product) => (
        <ProductCard key={product.id} product={product} />
      ))}
    </div>
  );
}

type HeaderProps = {
  eyebrow: string;
  title: string;
  id?: string;
  linkLabel?: string;
  linkTo?: string;
  className?: string;
};

export function SectionHeader({ eyebrow, title, id, linkLabel, linkTo, className = '' }: HeaderProps) {
  return (
    <div className={`flex flex-wrap items-end justify-between gap-4 ${className}`}>
      <div>
        <p className="eyebrow">{eyebrow}</p>
        <h2 id={id} className="section-title mt-2">
          {title}
        </h2>
      </div>
      {linkLabel && linkTo && (
        <Link to={linkTo} className="link-arrow group pb-1">
          {linkLabel}
          <ArrowRight size={14} className="transition-transform duration-300 group-hover:translate-x-1" />
        </Link>
      )}
    </div>
  );
}
