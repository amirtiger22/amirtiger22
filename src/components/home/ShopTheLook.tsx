import { Link } from 'react-router-dom';
import { ArrowRight } from 'lucide-react';

const LOOKS = [
  { image: '/images/look-1.jpg', label: 'Off-duty black', to: '/shop?department=men' },
  { image: '/images/look-2.jpg', label: 'Cream on cream', to: '/shop?department=women' },
  { image: '/images/look-3.jpg', label: 'Tonal tailoring', to: '/collections/timeless-classics' },
  { image: '/images/cat-women.jpg', label: 'The long coat', to: '/product/brown-wool-coat' },
];

export default function ShopTheLook() {
  return (
    <section className="bg-ivory pb-16 lg:pb-24" aria-labelledby="look-heading">
      <div className="shell">
        <div className="flex items-center gap-5">
          <h2
            id="look-heading"
            className="font-display text-lg font-extrabold uppercase tracking-tight sm:text-xl"
          >
            Shop the look
          </h2>
          <span aria-hidden className="h-px flex-1 bg-line" />
          <Link to="/collections" className="link-arrow group shrink-0">
            View more
            <ArrowRight size={14} className="transition-transform duration-300 group-hover:translate-x-1" />
          </Link>
        </div>

        <div className="mt-6 grid grid-cols-2 gap-3 lg:grid-cols-4 lg:gap-4">
          {LOOKS.map((look) => (
            <Link
              key={look.image}
              to={look.to}
              className="group relative block overflow-hidden bg-mist"
            >
              <img
                src={look.image}
                alt={look.label}
                loading="lazy"
                className="aspect-[4/5] w-full object-cover transition-transform duration-[900ms] ease-luxe group-hover:scale-[1.05]"
              />
              <span
                aria-hidden
                className="absolute inset-0 bg-navy/0 transition-colors duration-500 group-hover:bg-navy/25"
              />
              <span className="absolute inset-x-0 bottom-0 translate-y-2 p-3 opacity-0 transition-all duration-500 ease-luxe group-hover:translate-y-0 group-hover:opacity-100">
                <span className="inline-flex items-center gap-2 bg-ivory/95 px-3 py-2 text-[10px] font-medium uppercase tracking-wide2 text-ink">
                  Shop the look
                  <ArrowRight size={12} />
                </span>
              </span>
              <span className="sr-only">{look.label}</span>
            </Link>
          ))}
        </div>
      </div>
    </section>
  );
}
