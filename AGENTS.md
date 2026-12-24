# STYLIST storefront — working notes

Premium fashion storefront: Vite + React 18 + TypeScript + Tailwind + React Router.
No backend: the catalogue is static data and cart/wishlist/demo orders live in `localStorage`.

## Running it

```
docker compose -f docker-compose.base44.yml up -d
```

- One service, `web`, runs `vite` from the bind-mounted source on port 3000 (`node:22-bookworm`).
- `node_modules` lives in the named volume `stylist_node_modules`; `npm install` runs on container
  start, so dependency changes only need a restart (`docker compose … restart web`).
- Run checks inside the container (the sandbox host has no Node):
  `docker compose -f docker-compose.base44.yml exec -T web npx tsc --noEmit`
  and `… exec -T web npx vite build`.
- `BASE44_PREVIEW_MODE=1` widens Vite's `allowedHosts` with `.$BASE44_SANDBOX_HOST_DOMAIN`
  (the sandbox id rotates). Unset, `allowedHosts` stays `true` for local use.

## Things that are easy to get wrong

- **Catalogue is the single source of truth.** Everything (home rails, shop filters, PDP, related
  products, collections) derives from `src/data/products.ts`. A product needs a unique `id`, a unique
  `slug` (routes are `/product/:slug`), an `images` array whose first entry is the card/PDP hero, and
  `collections` slugs that exist in `src/data/site.ts`.
- **Collections must match.** `COLLECTIONS` in `src/data/site.ts` drives `/collections/:slug`; a slug
  there with no products renders the "being restocked" state.
- **Imagery.** `public/images/hero|story-*|campaign|showcase|look-*|cat-women|cat-men|col-urban` are
  generated editorial assets. Product photography (`prod-01…23`, `cat-shoes`, `cat-bags`,
  `cat-accessories`, `col-minimal`, `col-timeless`, `col-winter`) is royalty-free stock
  (Unsplash / Pexels CDN), chosen to avoid visible third-party logos. Keep new photography on the
  ivory/charcoal/taupe palette or it will fight the layout.
- **Cart identity** is `productId + size + color` (`cartItemKey`). Adding the same variant merges
  quantities; there is no size-less add — the PDP blocks it with an inline error on purpose.
- **Checkout is a demo.** Three steps validate locally, then create an order in `localStorage` and
  clear the cart. No payment SDK, no card data is stored. Promo codes: `STYLIST10`, `WELCOME15`.
- **`scroll-behavior: smooth` is global.** Use `window.scrollTo({ behavior: 'instant' })` when a
  scripted jump must be immediate.
- The 3D-feeling showcase (`src/components/home/Showcase.tsx`) is a sticky 210vh section driven by
  scroll position, and every scroll animation checks `prefers-reduced-motion` first.

## How to check it

1. `/` — hero headline reads "SUMMER / ESSENTIALS", scroll through the atelier showcase, category
   grid, collections, campaign, best sellers, sale, newsletter (invalid email shows an error).
2. `/shop` — department/size/colour/price filters update the URL (`?department=women`) and the count;
   sort and the mobile filter drawer work; "Quick add" on a card adds to the bag.
3. `/product/brown-wool-coat` — gallery thumbnails switch the main image; adding without a size shows
   the error; with a size the bag drawer opens and the header badge increments.
4. `/cart` → `/checkout` — apply `STYLIST10`, complete the three steps with any digits, and the
   confirmation shows an `STY-######` order that then appears under `/account`.
5. `/wishlist` — hearts persist across reloads; "Move to bag" moves the piece.

## WordPress theme (`wordpress/`)

A classic WordPress port of the same storefront lives in `wordpress/theme/stylist/`: products and
orders are WordPress data (CPTs `product` and `stylist_order`), the bag is a cookie, the wishlist is
`localStorage`. It is **not** part of the Vite preview — the preview stack only runs `web` on 3000.

- Build the installable theme: `docker compose -f docker-compose.base44.yml exec -T web sh deploy/package-wordpress.sh`
  (or `sh deploy/package-wordpress.sh` where Node runs). It compiles the theme CSS from `src/index.css`
  with Tailwind over `wordpress/theme/stylist/**/*.php`, copies `public/images` and the Vazirmatn woff2
  files, and writes `.wpbuild/stylist` (gitignored). Without it the theme has no CSS or images.
- Verification needs a real WordPress (`wordpress` + `mariadb` containers, then
  `wp core install`, `wp theme activate stylist`, `wp rewrite structure '/%postname%/'`,
  `wp stylist seed`). After seeding, `/`, `/shop/`, `/product/<slug>/`, `/cart/`, `/checkout/`,
  `/wishlist/`, `/account/`, `/collections/` and the info pages must answer 200.
- The Persian copy in `wordpress/theme/stylist/inc/info-pages.php` mirrors `src/pages/InfoPage.tsx`;
  update both when that copy changes.
- Behind a TLS proxy WordPress emits `http://` asset URLs unless `X-Forwarded-Proto` reaches PHP;
  `functions.php` already sets `$_SERVER['HTTPS']` from it.
