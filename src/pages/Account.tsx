import { useState } from 'react';
import { Link } from 'react-router-dom';
import { ArrowRight, Package } from 'lucide-react';
import { useStore } from '../store/StoreProvider';
import { formatPrice, getProductById } from '../data/products';

const TABS = ['Overview', 'Orders', 'Wishlist', 'Details'] as const;
type Tab = (typeof TABS)[number];

export default function Account() {
  const { orders, wishlist, cartCount } = useStore();
  const [tab, setTab] = useState<Tab>('Overview');
  const [details, setDetails] = useState({ name: '', email: '', phone: '' });
  const [savedMessage, setSavedMessage] = useState(false);

  return (
    <div className="bg-ivory">
      <div className="shell py-10 lg:py-16">
        <div className="border-b border-line pb-6">
          <p className="eyebrow">My account</p>
          <h1 className="mt-3 font-display text-[clamp(1.8rem,3.4vw,2.6rem)] font-extrabold uppercase leading-none tracking-tight">
            Account
          </h1>
          <p className="mt-3 max-w-lg text-[12px] leading-relaxed text-ink/50">
            This is a demo account area. Orders you place in this browser appear here; no personal data is sent
            to a server.
          </p>
        </div>

        <div className="grid gap-10 pt-8 lg:grid-cols-[220px_1fr] lg:gap-16">
          <nav aria-label="Account sections">
            <ul className="flex gap-2 overflow-x-auto lg:flex-col lg:gap-0">
              {TABS.map((item) => (
                <li key={item} className="shrink-0">
                  <button
                    type="button"
                    onClick={() => setTab(item)}
                    aria-current={tab === item ? 'page' : undefined}
                    className={`w-full border-b border-line px-1 py-3 text-left text-[11px] uppercase tracking-wide2 transition-colors lg:border-b ${
                      tab === item ? 'text-ink' : 'text-ink/40 hover:text-ink'
                    }`}
                  >
                    {item}
                    {item === 'Orders' && orders.length > 0 && <span className="ml-1 text-gold">({orders.length})</span>}
                    {item === 'Wishlist' && wishlist.length > 0 && (
                      <span className="ml-1 text-gold">({wishlist.length})</span>
                    )}
                  </button>
                </li>
              ))}
            </ul>
          </nav>

          <div>
            {tab === 'Overview' && (
              <div>
                <h2 className="font-serif text-3xl">Welcome back.</h2>
                <div className="mt-6 grid gap-3 sm:grid-cols-3">
                  {[
                    { label: 'Orders', value: String(orders.length) },
                    { label: 'Saved pieces', value: String(wishlist.length) },
                    { label: 'In your bag', value: String(cartCount) },
                  ].map((stat) => (
                    <div key={stat.label} className="border border-line p-5">
                      <p className="font-display text-2xl font-bold tracking-tight">{stat.value}</p>
                      <p className="mt-1 text-[10px] uppercase tracking-wide2 text-ink/45">{stat.label}</p>
                    </div>
                  ))}
                </div>

                <div className="mt-10 border border-line p-6">
                  <div className="flex items-center justify-between">
                    <h3 className="text-[11px] font-semibold uppercase tracking-luxe">Recent orders</h3>
                    {orders.length > 0 && (
                      <button type="button" onClick={() => setTab('Orders')} className="link-arrow">
                        All orders
                      </button>
                    )}
                  </div>
                  {orders.length === 0 ? (
                    <div className="mt-5 flex flex-col items-start gap-3">
                      <p className="text-sm text-ink/55">No orders yet — your first one will show up here.</p>
                      <Link to="/shop" className="btn-dark">
                        Start shopping
                        <ArrowRight size={15} />
                      </Link>
                    </div>
                  ) : (
                    <ul className="mt-4 divide-y divide-line">
                      {orders.slice(0, 2).map((order) => (
                        <li key={order.id} className="flex flex-wrap items-center justify-between gap-2 py-3">
                          <span className="text-[12px] font-semibold uppercase tracking-wide3">{order.id}</span>
                          <span className="text-[11px] text-ink/45">
                            {new Date(order.date).toLocaleDateString('en-GB', {
                              day: 'numeric',
                              month: 'short',
                              year: 'numeric',
                            })}
                          </span>
                          <span className="text-[13px]">{formatPrice(order.total)}</span>
                        </li>
                      ))}
                    </ul>
                  )}
                </div>
              </div>
            )}

            {tab === 'Orders' && (
              <div>
                <h2 className="font-serif text-3xl">Orders</h2>
                {orders.length === 0 ? (
                  <div className="mt-6 border border-line p-8 text-center">
                    <Package size={22} strokeWidth={1.3} className="mx-auto text-ink/30" />
                    <p className="mt-4 text-sm text-ink/55">You haven’t placed an order yet.</p>
                    <Link to="/shop" className="btn-dark mt-6">
                      Shop the collection
                    </Link>
                  </div>
                ) : (
                  <ul className="mt-6 space-y-4">
                    {orders.map((order) => (
                      <li key={order.id} className="border border-line">
                        <div className="flex flex-wrap items-center justify-between gap-3 border-b border-line bg-mist/50 px-5 py-3">
                          <div>
                            <p className="text-[11px] font-semibold uppercase tracking-wide2">{order.id}</p>
                            <p className="mt-0.5 text-[10px] uppercase tracking-wide3 text-ink/45">
                              {new Date(order.date).toLocaleDateString('en-GB', {
                                day: 'numeric',
                                month: 'long',
                                year: 'numeric',
                              })}{' '}
                              · {order.items.reduce((sum, item) => sum + item.qty, 0)} items
                            </p>
                          </div>
                          <div className="text-right">
                            <p className="text-[13px]">{formatPrice(order.total)}</p>
                            <p className="text-[10px] uppercase tracking-wide3 text-green-700">Confirmed</p>
                          </div>
                        </div>
                        <ul className="divide-y divide-line px-5">
                          {order.items.map((item) => {
                            const product = getProductById(item.productId);
                            if (!product) return null;
                            return (
                              <li
                                key={`${item.productId}-${item.size}-${item.color}`}
                                className="flex items-center gap-4 py-3"
                              >
                                <img src={product.images[0]} alt="" className="h-16 w-12 bg-mist object-cover" />
                                <div className="min-w-0 flex-1">
                                  <p className="truncate text-[12px] font-semibold uppercase tracking-wide3">
                                    {product.name}
                                  </p>
                                  <p className="text-[10px] uppercase tracking-wide3 text-ink/45">
                                    {item.color} · {item.size} · Qty {item.qty}
                                  </p>
                                </div>
                                <Link
                                  to={`/product/${product.slug}`}
                                  className="text-[10px] uppercase tracking-wide3 text-ink/45 underline underline-offset-4 hover:text-ink"
                                >
                                  View
                                </Link>
                              </li>
                            );
                          })}
                        </ul>
                      </li>
                    ))}
                  </ul>
                )}
              </div>
            )}

            {tab === 'Wishlist' && (
              <div>
                <h2 className="font-serif text-3xl">Wishlist</h2>
                {wishlist.length === 0 ? (
                  <p className="mt-4 text-sm text-ink/55">Nothing saved yet.</p>
                ) : (
                  <>
                    <p className="mt-3 text-sm text-ink/55">
                      {wishlist.length} {wishlist.length === 1 ? 'piece' : 'pieces'} saved in this browser.
                    </p>
                    <Link to="/wishlist" className="btn-outline mt-5">
                      Open wishlist
                      <ArrowRight size={15} />
                    </Link>
                  </>
                )}
              </div>
            )}

            {tab === 'Details' && (
              <div className="max-w-md">
                <h2 className="font-serif text-3xl">Details</h2>
                <form
                  className="mt-6 space-y-5"
                  onSubmit={(event) => {
                    event.preventDefault();
                    setSavedMessage(true);
                  }}
                >
                  {(
                    [
                      ['name', 'Full name', 'text'],
                      ['email', 'Email address', 'email'],
                      ['phone', 'Phone (optional)', 'tel'],
                    ] as const
                  ).map(([key, label, type]) => (
                    <label key={key} className="block">
                      <span className="mb-2 block text-[10px] font-semibold uppercase tracking-wide2 text-ink/50">
                        {label}
                      </span>
                      <input
                        type={type}
                        value={details[key]}
                        onChange={(event) => {
                          setDetails((current) => ({ ...current, [key]: event.target.value }));
                          setSavedMessage(false);
                        }}
                        className="h-11 w-full border border-line bg-ivory px-3 text-sm outline-none focus:border-ink"
                      />
                    </label>
                  ))}
                  <button type="submit" className="btn-dark">
                    Save details
                  </button>
                  {savedMessage && (
                    <p className="text-[11px] text-ink/55">
                      Saved for this session only — the demo has no account server.
                    </p>
                  )}
                </form>
              </div>
            )}
          </div>
        </div>
      </div>
    </div>
  );
}
