import { Link } from 'react-router-dom';
import { Globe, Tag } from 'lucide-react';

export default function PromoBanners() {
  return (
    <section aria-label="Current offers" className="bg-ivory pb-16 lg:pb-24">
      <div className="shell grid gap-3 lg:grid-cols-2 lg:gap-4">
        <Link
          to="/shop?sale=1"
          className="group flex items-center gap-5 bg-navy px-6 py-7 text-ivory transition-colors duration-500 hover:bg-navy2 sm:px-9 sm:py-9"
        >
          <span className="flex h-12 w-12 shrink-0 items-center justify-center rounded-full border border-ivory/25 text-gold transition-transform duration-500 group-hover:-rotate-12">
            <Tag size={20} strokeWidth={1.4} />
          </span>
          <span>
            <span className="block text-[9px] font-medium uppercase tracking-luxe text-ivory/55">
              Limited time offer
            </span>
            <span className="mt-1.5 block font-display text-xl font-extrabold uppercase leading-none tracking-tight sm:text-2xl">
              Up to <span className="text-gold">50% off</span>
            </span>
          </span>
        </Link>

        <Link
          to="/info/shipping"
          className="group flex items-center gap-5 bg-sand/60 px-6 py-7 text-ink transition-colors duration-500 hover:bg-sand sm:px-9 sm:py-9"
        >
          <span className="flex h-12 w-12 shrink-0 items-center justify-center rounded-full border border-ink/20 transition-transform duration-500 group-hover:rotate-12">
            <Globe size={20} strokeWidth={1.4} />
          </span>
          <span>
            <span className="block text-[9px] font-medium uppercase tracking-luxe text-ink/50">
              Complimentary delivery
            </span>
            <span className="mt-1.5 block font-display text-xl font-extrabold uppercase leading-none tracking-tight sm:text-2xl">
              Free shipping worldwide
            </span>
            <span className="mt-1 block text-[10px] uppercase tracking-wide3 text-ink/50">
              On orders over $75
            </span>
          </span>
        </Link>
      </div>
    </section>
  );
}
