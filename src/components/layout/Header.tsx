import { useEffect, useState } from 'react';
import { Link, useLocation } from 'react-router-dom';
import { Heart, Menu, Search, ShoppingBag, User } from 'lucide-react';
import { NAV_LINKS } from '../../data/site';
import { useStore } from '../../store/StoreProvider';
import SearchOverlay from './SearchOverlay';
import MobileMenu from './MobileMenu';
import CartDrawer from './CartDrawer';
import Toast from './Toast';

export function Wordmark({ className = '' }: { className?: string }) {
  return (
    <Link to="/" aria-label="STYLIST — home" className={`flex items-center gap-2 ${className}`}>
      <span aria-hidden className="block h-2 w-2 bg-gold" />
      <span className="font-display text-[17px] font-black uppercase leading-none tracking-[0.34em] sm:text-[19px]">
        Stylist
      </span>
    </Link>
  );
}

export default function Header() {
  const [scrolled, setScrolled] = useState(false);
  const [menuOpen, setMenuOpen] = useState(false);
  const location = useLocation();
  const { cartCount, wishlist, setCartOpen, searchOpen, setSearchOpen } = useStore();

  useEffect(() => {
    const onScroll = () => setScrolled(window.scrollY > 12);
    onScroll();
    window.addEventListener('scroll', onScroll, { passive: true });
    return () => window.removeEventListener('scroll', onScroll);
  }, []);

  useEffect(() => {
    setMenuOpen(false);
    setSearchOpen(false);
  }, [location.pathname, location.search, setSearchOpen]);

  const current = `${location.pathname}${location.search}`;
  const isActive = (to: string) =>
    to === current || (to.includes('department=') && current.startsWith(to)) || (location.pathname === '/' && to === '/');

  return (
    <>
      <div className="bg-navy text-ivory">
        <div className="shell flex h-9 items-center justify-center gap-3 text-[9px] font-medium uppercase tracking-luxe sm:text-[10px]">
          <span>Complimentary shipping over $75</span>
          <span aria-hidden className="hidden h-3 w-px bg-ivory/30 sm:block" />
          <span className="hidden sm:inline">New season drop — live now</span>
        </div>
      </div>

      <header
        className={`sticky top-0 z-40 border-b transition-colors duration-500 ease-luxe ${
          scrolled ? 'border-line bg-ivory/95 backdrop-blur-md' : 'border-transparent bg-ivory'
        }`}
      >
        <div className="shell flex h-16 items-center justify-between gap-4 lg:h-[76px]">
          <div className="flex items-center gap-3 lg:gap-0">
            <button
              type="button"
              onClick={() => setMenuOpen(true)}
              aria-label="Open menu"
              aria-expanded={menuOpen}
              className="-ml-2 flex h-10 w-10 items-center justify-center text-ink transition-colors hover:text-taupe lg:hidden"
            >
              <Menu size={20} strokeWidth={1.5} />
            </button>
            <Wordmark />
          </div>

          <nav aria-label="Primary" className="hidden items-center gap-7 lg:flex xl:gap-9">
            {NAV_LINKS.map((link) => (
              <Link
                key={link.label}
                to={link.to}
                data-active={isActive(link.to)}
                className={`nav-link ${link.label === 'Sale' ? 'text-coral' : ''}`}
              >
                {link.label}
              </Link>
            ))}
          </nav>

          <div className="flex items-center gap-0.5 sm:gap-1">
            <button
              type="button"
              onClick={() => setSearchOpen(true)}
              aria-label="Search products"
              className="flex h-10 w-10 items-center justify-center text-ink transition-colors hover:text-taupe"
            >
              <Search size={19} strokeWidth={1.5} />
            </button>
            <Link
              to="/account"
              aria-label="Account"
              className="hidden h-10 w-10 items-center justify-center text-ink transition-colors hover:text-taupe sm:flex"
            >
              <User size={19} strokeWidth={1.5} />
            </Link>
            <Link
              to="/wishlist"
              aria-label={`Wishlist, ${wishlist.length} items`}
              className="relative flex h-10 w-10 items-center justify-center text-ink transition-colors hover:text-taupe"
            >
              <Heart size={19} strokeWidth={1.5} />
              {wishlist.length > 0 && (
                <span className="absolute right-1 top-1 flex h-4 min-w-4 items-center justify-center rounded-full bg-ink px-1 text-[9px] font-semibold text-ivory">
                  {wishlist.length}
                </span>
              )}
            </Link>
            <button
              type="button"
              onClick={() => setCartOpen(true)}
              aria-label={`Shopping bag, ${cartCount} items`}
              className="relative flex h-10 w-10 items-center justify-center text-ink transition-colors hover:text-taupe"
            >
              <ShoppingBag size={19} strokeWidth={1.5} />
              {cartCount > 0 && (
                <span className="absolute right-0.5 top-1 flex h-4 min-w-4 items-center justify-center rounded-full bg-coral px-1 text-[9px] font-semibold text-ivory">
                  {cartCount}
                </span>
              )}
            </button>
          </div>
        </div>
      </header>

      <MobileMenu open={menuOpen} onClose={() => setMenuOpen(false)} />
      <SearchOverlay open={searchOpen} onClose={() => setSearchOpen(false)} />
      <CartDrawer />
      <Toast />
    </>
  );
}
