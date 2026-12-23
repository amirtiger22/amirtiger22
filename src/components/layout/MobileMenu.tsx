import { useEffect } from 'react';
import { Link } from 'react-router-dom';
import { X } from 'lucide-react';
import { NAV_LINKS } from '../../data/site';

const SECONDARY = [
  { label: 'My Account', to: '/account' },
  { label: 'Wishlist', to: '/wishlist' },
  { label: 'Our Story', to: '/info/our-story' },
  { label: 'Shipping & Returns', to: '/info/shipping' },
];

export default function MobileMenu({ open, onClose }: { open: boolean; onClose: () => void }) {
  useEffect(() => {
    if (!open) return;
    const onKey = (event: KeyboardEvent) => {
      if (event.key === 'Escape') onClose();
    };
    document.addEventListener('keydown', onKey);
    document.body.style.overflow = 'hidden';
    return () => {
      document.removeEventListener('keydown', onKey);
      document.body.style.overflow = '';
    };
  }, [open, onClose]);

  return (
    <div className={`fixed inset-0 z-[70] lg:hidden ${open ? '' : 'pointer-events-none'}`} aria-hidden={!open}>
      <div
        onClick={onClose}
        className={`absolute inset-0 bg-navy/40 transition-opacity duration-500 ${
          open ? 'opacity-100' : 'opacity-0'
        }`}
      />
      <div
        role="dialog"
        aria-modal="true"
        aria-label="Menu"
        className={`absolute inset-y-0 left-0 flex w-[86%] max-w-sm flex-col bg-ivory transition-transform duration-500 ease-luxe ${
          open ? 'translate-x-0' : '-translate-x-full'
        }`}
      >
        <div className="flex items-center justify-between border-b border-line px-6 py-5">
          <span className="font-display text-[17px] font-black uppercase tracking-[0.34em]">Stylist</span>
          <button
            type="button"
            onClick={onClose}
            aria-label="Close menu"
            className="flex h-10 w-10 items-center justify-center text-ink"
          >
            <X size={20} strokeWidth={1.5} />
          </button>
        </div>

        <nav aria-label="Mobile" className="flex-1 overflow-y-auto px-6 py-8">
          <ul className="space-y-1">
            {NAV_LINKS.map((link) => (
              <li key={link.label}>
                <Link
                  to={link.to}
                  onClick={onClose}
                  className="block border-b border-line/70 py-4 font-display text-2xl font-bold uppercase tracking-tight transition-colors hover:text-taupe"
                >
                  {link.label}
                </Link>
              </li>
            ))}
          </ul>

          <ul className="mt-8 space-y-3">
            {SECONDARY.map((link) => (
              <li key={link.label}>
                <Link
                  to={link.to}
                  onClick={onClose}
                  className="text-[11px] uppercase tracking-wide2 text-ink/60 transition-colors hover:text-ink"
                >
                  {link.label}
                </Link>
              </li>
            ))}
          </ul>
        </nav>

        <div className="border-t border-line px-6 py-5 text-[10px] uppercase tracking-wide2 text-ink/45">
          Complimentary shipping over $75
        </div>
      </div>
    </div>
  );
}
