import { createContext, useCallback, useContext, useEffect, useMemo, useState } from 'react';
import type { ReactNode } from 'react';
import type { Product } from '../data/products';
import { getProductById } from '../data/products';

export type CartItem = {
  productId: string;
  size: string;
  color: string;
  qty: number;
};

export type Order = {
  id: string;
  date: string;
  items: CartItem[];
  total: number;
  email: string;
  name: string;
};

type Toast = { id: number; title: string; message?: string; image?: string } | null;

type Discount = { code: string; percent: number } | null;

type StoreValue = {
  cart: CartItem[];
  wishlist: string[];
  orders: Order[];
  addToCart: (product: Product, size: string, color: string, qty?: number) => void;
  removeFromCart: (key: string) => void;
  updateQty: (key: string, qty: number) => void;
  clearCart: () => void;
  toggleWishlist: (id: string) => void;
  isWishlisted: (id: string) => boolean;
  moveToCart: (product: Product) => void;
  cartCount: number;
  cartSubtotal: number;
  cartOpen: boolean;
  setCartOpen: (open: boolean) => void;
  searchOpen: boolean;
  setSearchOpen: (open: boolean) => void;
  toast: Toast;
  notify: (title: string, message?: string, image?: string) => void;
  discount: Discount;
  applyDiscount: (code: string) => boolean;
  clearDiscount: () => void;
  addOrder: (order: Order) => void;
};

const CART_KEY = 'stylist.cart.v1';
const WISH_KEY = 'stylist.wishlist.v1';
const ORDER_KEY = 'stylist.orders.v1';

const DISCOUNT_CODES: Record<string, number> = {
  STYLIST10: 10,
  WELCOME15: 15,
};

function readStored<T>(key: string, fallback: T): T {
  try {
    const raw = window.localStorage.getItem(key);
    return raw ? (JSON.parse(raw) as T) : fallback;
  } catch {
    return fallback;
  }
}

function writeStored(key: string, value: unknown) {
  try {
    window.localStorage.setItem(key, JSON.stringify(value));
  } catch {
    /* storage may be unavailable in private browsing */
  }
}

export const cartItemKey = (item: CartItem) => `${item.productId}-${item.size}-${item.color}`;

const StoreContext = createContext<StoreValue | null>(null);

export function StoreProvider({ children }: { children: ReactNode }) {
  const [cart, setCart] = useState<CartItem[]>(() => readStored<CartItem[]>(CART_KEY, []));
  const [wishlist, setWishlist] = useState<string[]>(() => readStored<string[]>(WISH_KEY, []));
  const [orders, setOrders] = useState<Order[]>(() => readStored<Order[]>(ORDER_KEY, []));
  const [cartOpen, setCartOpen] = useState(false);
  const [searchOpen, setSearchOpen] = useState(false);
  const [discount, setDiscount] = useState<Discount>(null);
  const [toast, setToast] = useState<Toast>(null);

  useEffect(() => writeStored(CART_KEY, cart), [cart]);
  useEffect(() => writeStored(WISH_KEY, wishlist), [wishlist]);
  useEffect(() => writeStored(ORDER_KEY, orders), [orders]);

  useEffect(() => {
    if (!toast) return;
    const timer = window.setTimeout(() => setToast(null), 3600);
    return () => window.clearTimeout(timer);
  }, [toast]);

  const notify = useCallback((title: string, message?: string, image?: string) => {
    setToast({ id: Date.now(), title, message, image });
  }, []);

  const addToCart = useCallback(
    (product: Product, size: string, color: string, qty = 1) => {
      const key = cartItemKey({ productId: product.id, size, color, qty });
      setCart((current) => {
        const existing = current.findIndex((item) => cartItemKey(item) === key);
        if (existing >= 0) {
          const next = [...current];
          next[existing] = { ...next[existing], qty: Math.min(next[existing].qty + qty, 10) };
          return next;
        }
        return [...current, { productId: product.id, size, color, qty }];
      });
      notify('به سبد خرید اضافه شد', `${product.name} · ${size} · ${color}`, product.images[0]);
    },
    [notify],
  );

  const removeFromCart = useCallback((key: string) => {
    setCart((current) => current.filter((item) => cartItemKey(item) !== key));
  }, []);

  const updateQty = useCallback((key: string, qty: number) => {
    setCart((current) =>
      current
        .map((item) => (cartItemKey(item) === key ? { ...item, qty: Math.max(1, Math.min(qty, 10)) } : item))
        .filter((item) => item.qty > 0),
    );
  }, []);

  const clearCart = useCallback(() => {
    setCart([]);
    setDiscount(null);
  }, []);

  const toggleWishlist = useCallback(
    (id: string) => {
      setWishlist((current) => {
        const saved = current.includes(id);
        const product = getProductById(id);
        notify(saved ? 'از علاقه‌مندی‌ها حذف شد' : 'به علاقه‌مندی‌ها اضافه شد', product?.name, product?.images[0]);
        return saved ? current.filter((item) => item !== id) : [...current, id];
      });
    },
    [notify],
  );

  const isWishlisted = useCallback((id: string) => wishlist.includes(id), [wishlist]);

  const moveToCart = useCallback(
    (product: Product) => {
      addToCart(product, product.sizes[Math.floor(product.sizes.length / 2)], product.colors[0].name);
      setWishlist((current) => current.filter((item) => item !== product.id));
    },
    [addToCart],
  );

  const applyDiscount = useCallback((code: string) => {
    const percent = DISCOUNT_CODES[code.trim().toUpperCase()];
    if (!percent) return false;
    setDiscount({ code: code.trim().toUpperCase(), percent });
    return true;
  }, []);

  const addOrder = useCallback((order: Order) => {
    setOrders((current) => [order, ...current]);
  }, []);

  const cartCount = useMemo(() => cart.reduce((total, item) => total + item.qty, 0), [cart]);

  const cartSubtotal = useMemo(
    () =>
      cart.reduce((total, item) => {
        const product = getProductById(item.productId);
        return total + (product ? product.price * item.qty : 0);
      }, 0),
    [cart],
  );

  const value: StoreValue = {
    cart,
    wishlist,
    orders,
    addToCart,
    removeFromCart,
    updateQty,
    clearCart,
    toggleWishlist,
    isWishlisted,
    moveToCart,
    cartCount,
    cartSubtotal,
    cartOpen,
    setCartOpen,
    searchOpen,
    setSearchOpen,
    toast,
    notify,
    discount,
    applyDiscount,
    clearDiscount: () => setDiscount(null),
    addOrder,
  };

  return <StoreContext.Provider value={value}>{children}</StoreContext.Provider>;
}

export function useStore() {
  const context = useContext(StoreContext);
  if (!context) throw new Error('useStore must be used inside StoreProvider');
  return context;
}
