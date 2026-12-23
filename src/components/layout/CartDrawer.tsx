import { useEffect } from 'react';
import { Link } from 'react-router-dom';
import { Minus, Plus, X } from 'lucide-react';
import { cartItemKey, useStore } from '../../store/StoreProvider';
import { formatPrice, getProductById } from '../../data/products';

const FREE_SHIPPING = 75;

export default function CartDrawer() {
  const { cart, cartOpen, setCartOpen, cartSubtotal, cartCount, removeFromCart, updateQty } = useStore();

  useEffect(() => {
    if (!cartOpen) return;
    const onKey = (event: KeyboardEvent) => {
      if (event.key === 'Escape') setCartOpen(false);
    };
    document.addEventListener('keydown', onKey);
    document.body.style.overflow = 'hidden';
    return () => {
      document.removeEventListener('keydown', onKey);
      document.body.style.overflow = '';
    };
  }, [cartOpen, setCartOpen]);

  const remaining = Math.max(0, FREE_SHIPPING - cartSubtotal);
  const progress = Math.min(100, (cartSubtotal / FREE_SHIPPING) * 100);

  return (
    <div className={`fixed inset-0 z-[80] ${cartOpen ? '' : 'pointer-events-none'}`} aria-hidden={!cartOpen}>
      <div
        onClick={() => setCartOpen(false)}
        className={`absolute inset-0 bg-navy/40 transition-opacity duration-500 ${
          cartOpen ? 'opacity-100' : 'opacity-0'
        }`}
      />
      <aside
        role="dialog"
        aria-modal="true"
        aria-label="Shopping bag"
        className={`absolute inset-y-0 right-0 flex w-full max-w-[430px] flex-col bg-ivory transition-transform duration-500 ease-luxe ${
          cartOpen ? 'translate-x-0' : 'translate-x-full'
        }`}
      >
        <header className="flex items-center justify-between border-b border-line px-5 py-5 sm:px-6">
          <h2 className="font-display text-sm font-bold uppercase tracking-wide2">
            Shopping Bag {cartCount > 0 && <span className="text-ink/40">({cartCount})</span>}
          </h2>
          <button
            type="button"
            onClick={() => setCartOpen(false)}
            aria-label="Close bag"
            className="flex h-9 w-9 items-center justify-center text-ink transition-colors hover:text-taupe"
          >
            <X size={19} strokeWidth={1.5} />
          </button>
        </header>

        {cart.length > 0 && (
          <div className="border-b border-line px-5 py-4 sm:px-6">
            <p className="text-[11px] uppercase tracking-wide3 text-ink/60">
              {remaining > 0 ? (
                <>
                  You’re <span className="text-ink">{formatPrice(remaining)}</span> away from complimentary
                  shipping
                </>
              ) : (
                <span className="text-ink">Complimentary shipping unlocked</span>
              )}
            </p>
            <div className="mt-2 h-px w-full bg-line">
              <div className="h-px bg-gold transition-all duration-700" style={{ width: `${progress}%` }} />
            </div>
          </div>
        )}

        <div className="flex-1 overflow-y-auto px-5 sm:px-6">
          {cart.length === 0 ? (
            <div className="flex h-full flex-col items-center justify-center gap-5 py-16 text-center">
              <p className="font-serif text-2xl">Your bag is empty</p>
              <p className="max-w-[240px] text-sm text-ink/55">
                Every wardrobe starts with one considered piece.
              </p>
              <Link to="/shop" onClick={() => setCartOpen(false)} className="btn-dark mt-2">
                Shop the collection
              </Link>
            </div>
          ) : (
            <ul className="divide-y divide-line">
              {cart.map((item) => {
                const product = getProductById(item.productId);
                if (!product) return null;
                const key = cartItemKey(item);
                return (
                  <li key={key} className="flex gap-4 py-5">
                    <Link
                      to={`/product/${product.slug}`}
                      onClick={() => setCartOpen(false)}
                      className="shrink-0"
                    >
                      <img
                        src={product.images[0]}
                        alt={product.name}
                        loading="lazy"
                        className="h-28 w-[84px] bg-mist object-cover"
                      />
                    </Link>
                    <div className="flex min-w-0 flex-1 flex-col">
                      <div className="flex items-start justify-between gap-2">
                        <div className="min-w-0">
                          <Link
                            to={`/product/${product.slug}`}
                            onClick={() => setCartOpen(false)}
                            className="block truncate font-display text-[13px] font-semibold uppercase tracking-wide3 hover:text-taupe"
                          >
                            {product.name}
                          </Link>
                          <p className="mt-1 text-[11px] uppercase tracking-wide3 text-ink/50">
                            {item.color} · {item.size}
                          </p>
                        </div>
                        <button
                          type="button"
                          onClick={() => removeFromCart(key)}
                          aria-label={`Remove ${product.name}`}
                          className="text-ink/40 transition-colors hover:text-coral"
                        >
                          <X size={15} strokeWidth={1.6} />
                        </button>
                      </div>

                      <div className="mt-auto flex items-end justify-between pt-3">
                        <div className="flex items-center border border-line">
                          <button
                            type="button"
                            onClick={() => updateQty(key, item.qty - 1)}
                            aria-label="Decrease quantity"
                            className="flex h-8 w-8 items-center justify-center text-ink/60 transition-colors hover:text-ink"
                          >
                            <Minus size={13} />
                          </button>
                          <span className="w-6 text-center text-xs">{item.qty}</span>
                          <button
                            type="button"
                            onClick={() => updateQty(key, item.qty + 1)}
                            aria-label="Increase quantity"
                            className="flex h-8 w-8 items-center justify-center text-ink/60 transition-colors hover:text-ink"
                          >
                            <Plus size={13} />
                          </button>
                        </div>
                        <span className="text-sm">{formatPrice(product.price * item.qty)}</span>
                      </div>
                    </div>
                  </li>
                );
              })}
            </ul>
          )}
        </div>

        {cart.length > 0 && (
          <footer className="border-t border-line px-5 py-5 sm:px-6">
            <div className="flex items-baseline justify-between">
              <span className="text-[11px] uppercase tracking-wide2 text-ink/60">Subtotal</span>
              <span className="font-display text-lg font-semibold">{formatPrice(cartSubtotal)}</span>
            </div>
            <p className="mt-1 text-[11px] text-ink/45">Shipping and taxes calculated at checkout.</p>
            <div className="mt-4 grid gap-2">
              <Link to="/checkout" onClick={() => setCartOpen(false)} className="btn-dark w-full">
                Checkout
              </Link>
              <Link to="/cart" onClick={() => setCartOpen(false)} className="btn-outline w-full">
                View bag
              </Link>
            </div>
          </footer>
        )}
      </aside>
    </div>
  );
}
