import { BadgeCheck, Headset, RefreshCcw, ShieldCheck } from 'lucide-react';
import { TRUST_ITEMS } from '../../data/site';

const ICONS = {
  shield: ShieldCheck,
  headset: Headset,
  refresh: RefreshCcw,
  badge: BadgeCheck,
};

export default function TrustBar() {
  return (
    <section aria-label="Our promises" className="border-t border-line bg-ivory">
      <div className="shell grid grid-cols-2 divide-line lg:grid-cols-4 lg:divide-x">
        {TRUST_ITEMS.map((item, index) => {
          const Icon = ICONS[item.icon];
          return (
            <div
              key={item.title}
              className={`flex items-center gap-3 py-6 lg:justify-center lg:px-6 ${
                index % 2 === 0 ? 'border-r border-line lg:border-r-0' : ''
              } ${index < 2 ? 'border-b border-line lg:border-b-0' : ''}`}
            >
              <Icon size={22} strokeWidth={1.4} className="shrink-0 text-ink" aria-hidden />
              <div>
                <p className="text-[10px] font-semibold uppercase tracking-wide3 sm:text-[11px]">
                  {item.title}
                </p>
                <p className="mt-0.5 text-[10px] text-ink/45">{item.caption}</p>
              </div>
            </div>
          );
        })}
      </div>
    </section>
  );
}
