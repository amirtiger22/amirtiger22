import { Link } from 'react-router-dom';
import { Flame, Package, Star, Truck } from 'lucide-react';
import { SERVICE_ITEMS } from '../../data/site';

const ICONS = {
  flame: Flame,
  star: Star,
  package: Package,
  truck: Truck,
};

export default function ServiceStrip() {
  return (
    <section aria-label="Store services" className="border-y border-line bg-ivory">
      <div className="shell grid grid-cols-2 lg:grid-cols-4">
        {SERVICE_ITEMS.map((item, index) => {
          const Icon = ICONS[item.icon];
          return (
            <Link
              key={item.label}
              to={item.to}
              className={`group flex items-center gap-3 border-line py-5 pr-3 transition-colors hover:bg-mist/60 sm:gap-4 sm:py-6 lg:border-b-0 lg:border-r lg:px-6 lg:last:border-r-0 ${
                index % 2 === 0 ? 'border-r' : ''
              } ${index < 2 ? 'border-b' : ''}`}
            >
              <Icon
                size={22}
                strokeWidth={1.4}
                className="shrink-0 text-ink transition-colors duration-300 group-hover:text-gold"
                aria-hidden
              />
              <span className="min-w-0">
                <span className="block truncate text-[10px] font-semibold uppercase tracking-wide3 sm:text-[11px]">
                  {item.label}
                </span>
                <span className="mt-0.5 block truncate text-[10px] text-ink/45">{item.caption}</span>
              </span>
            </Link>
          );
        })}
      </div>
    </section>
  );
}
