# IcyTales Storefront — Build Plan

> Source of truth for the phased storefront build. Conventions, tokens and component
> inventory live in `CLAUDE.md`; this file tracks **scope, decisions and status**.
> Last updated: 2026-12-07.

## Goal

Recreate the Figma "Premium Theme" (file `3whuPKT8cpeQPa7Lzo2dY2`, page `0:1`) as the public
IcyTales storefront on the existing stack (Laravel 13, Inertia v3, Vue 3 `<script setup>` JS,
Tailwind v4, shadcn-vue, lucide, MySQL, Vite), without touching the admin panel.

## Standing rules (agreed with the user)

- Build only the **first variation** of pages with variants; **no Blog pages** (the "Block page").
- Use the original Figma assets and fonts; match fonts, colours, spacing.
- Keep the existing stack and architecture; **no new dependencies** without approval.
- Work in phases; **check in with the user at every phase boundary**; don't start coding a
  phase without approval.
- Commit/push only when asked; **never add Claude as author/co-author/contributor**.
- Branches: `feat/storefront-<scope>`, created from up-to-date `main`.

## Agreed data decisions

- Catalogue, contact messages, newsletter subscribers and orders are **MySQL-backed**.
- The cart is stored in the **session**: `cart = [lineKey => {product_id, quantity, color, size}]`
  plus `cart_coupon` (changed in Phase 4 so colour/size are real cart-line options).

## Phases

| Phase | Scope | Branch | Status |
|---|---|---|---|
| 1 | Foundation: tokens, fonts, layout, header, footer, shared components | `feat/storefront-homepage` | ✅ Merged (PR #1) |
| 2 | Homepage (home 1) | `feat/storefront-homepage` | ✅ Merged (PR #1) |
| 3 | `PageBanner` + About, Team, Reviews, Special Offers, FAQ, Privacy, Terms, Contact | `feat/storefront-content-pages` | ✅ Merged (PR #2) |
| 4 | Shop (Layout 1), Single Product 1, Cart (session), Checkout (orders) → Thank You | `feat/storefront-shop` | ✅ Built — awaiting review/commit |
| 5 | 404 (via exception rendering), Coming Soon, final responsive/QA pass | `feat/storefront-final-pages` | 🚧 In progress |

## Phase 4 — Shop & ordering flow

### Figma frames

| Page | Node | Route (proposed) |
|---|---|---|
| Shop Layout 1 | `1:1852` | `GET /shop` → `shop.index` |
| Single Product 1 | `1:2664` | `GET /shop/{product:slug}` → `shop.show` |
| Cart | `1:3354` | `GET /cart` → `cart.index` (+ `cart.add`, `cart.update`, `cart.remove`) |
| Checkout | `1:3562` | `GET /checkout` → `checkout.index`, `POST /checkout` → `checkout.store` |
| Thank You | `1:4265` | `GET /checkout/thank-you` → `checkout.thank-you` |

### What the designs contain

- **Shop:** sidebar (search, category filter with counts, price range, Featured Products with
  old/new prices); toolbar (grid/list toggle, "Showing x–y of n results", sort dropdown);
  3-column product grid; numbered pagination.
- **Single Product:** 4-thumbnail gallery + main image, rating, price, description, Color
  swatches, Size L/M/S, quantity stepper + Add to Cart, wishlist/compare links; tabs
  (Description / Additional Information / Reviews); Related Products carousel.
- **Cart:** rows (image, name, color/size, price, quantity stepper, line total, remove),
  "Continue Shopping"; Order Summary (coupon, sub total, $20 shipping, grand total,
  Proceed to checkout, secure-payment note).
- **Checkout:** not yet inspected (Figma rate limit). Expected: billing form + order summary.
- **Thank You:** smiley icon, "Thank You!", message, "Back to Home" button.

### Implementation steps

1. **Data** — migrations for `orders` and `order_items` (prices snapshotted at purchase);
   optionally `product_images` (gallery), product colour/size options, `coupons`
   (see decisions).
2. **Shop** — query-string filters (search, category, price range, sort) via Inertia GET;
   server-side pagination; grid/list view kept in the query string.
3. **Single Product** — gallery, option pickers, quantity, tabs, related products reusing
   `ProductCarousel` + `ProductCard`.
4. **Cart** — session-backed add/update/remove/coupon; live header `cart_count`; replace the
   `useCart()` "coming soon" toast with the real `cart.add` route.
5. **Checkout** — `FormRequest` validation, DB transaction (create order → clear cart →
   redirect to Thank You); totals always recalculated server-side.
6. **Tests & QA** — Pest feature tests for filters, cart actions, coupons and checkout (happy
   path + validation); screenshot comparison at 1920 / 1024 / 600 px; update `CLAUDE.md`
   progress checklist.

### Proposals beyond the original plan (need approval)

These come from the new designs, not from the originally agreed plan:

- Colour/size as real cart-line options (changes the agreed `[product_id => quantity]` cart
  shape).
- A `coupons` table with working codes.
- A `product_images` table for the gallery.

Strict-original alternative: cart stays `[product_id => quantity]`, colour/size are display
only, orders are stored in MySQL, no coupons/gallery tables.

### Open decisions

| # | Question | Recommendation | Answer |
|---|---|---|---|
| 1 | Colour/size: real cart options or display only? | Real | Default taken: real (`lineKey` = id-colour-size) |
| 2 | Payment: pending / cash-on-delivery or a real gateway (e.g. Stripe — new dependency)? | Pending / COD, no gateway | Default taken: COD only, orders `pending` |
| 3 | Coupons (`VEGAN20`, `SUMMER50`): working or decorative? | Working, simple percentage codes | Default taken: working; only `VEGAN20` seeded (whole order, no vegan flag yet) |
| 4 | Shipping: flat $20 (design) or free over a threshold ("Free Shipping" is advertised on Special Offers)? | _user to choose_ | Default taken: flat $20 (`config/shop.php`, `SHOP_SHIPPING_FLAT`) |
| 5 | Catalogue: design shows 6 categories / 24 products; we have 4 / 8 (8 product images). Rename categories to match and keep 8 products, or add more products reusing images? | _user to choose_ | Default taken: kept 4 categories / 8 products |
| 6 | Reviews tab, wishlist, compare: decorative for now? | Yes (real reviews/wishlist later) | Default taken: decorative |

### Blockers

> Outcome: Phase 4 was built from the saved frame screenshots (Checkout has no inspected
> design — it reuses the Cart styles). Still to swap in once Figma allows: the gallery
> thumbnails / large product shot, the Thank You smiley icon (lucide `Smile` placeholder),
> and exact spacing values.

- **Figma MCP rate limit (Starter plan)** reached on 2026-12-07 while fetching the Checkout
  screenshot. Phase 4 needs ~25–30 more design-context calls (exact values + asset
  downloads). Options: wait for the limit to reset, upgrade the plan, or build from
  screenshots (lower fidelity; new assets such as gallery thumbnails and the smiley icon can't
  be downloaded).

## Phase 5 — Remaining pages & QA

- 404 page (`1:3988`) rendered through Laravel exception handling for storefront routes.
- Coming Soon (`1:3997`).
- Final responsive and accessibility pass across all storefront pages.

### Phase 5 status

- [x] 404: built from the Figma design context (full-screen, no header/footer). Unknown URLs
  and missing products render it with status 404; `/admin/*`, JSON and API keep their defaults.
- [x] Newsletter unsubscribe: signed link in the welcome email (+ `List-Unsubscribe` header),
  confirmation page, POST removes the subscriber.
- [x] QA sweep (14 pages × 1920/1024/600): fixed Special Offers overflow (sr-only price labels
  escaping the carousel) and the breadcrumb pill being too wide on small screens.
- [ ] Coming Soon (`1:3997`): Figma rate limit hit before its design could be read. Default
  agreed: countdown to a launch date in config + newsletter signup.
- [ ] Swap in missing assets (product gallery / large product shots, Thank You smiley) once
  Figma allows.
- [x] `SUMMER50` (user decision): plain 15% coupon (`CouponSeeder`); Summer Special banner
  reworded to "Get 15% Off Your Whole Summer Order!" and the badge to "15% OFF".
- [x] Discount copy is data-driven: the banner reads code/amount/minimum/end date from the
  coupon named in `config('shop.promo_coupon')` and is hidden while it is not redeemable;
  the Special Offers heading shows the highest `discount_percent` on offer ("Up to 28%").
- [x] Special Offers slider (user decision): all 8 products discounted so desktop has 2 real
  pages. The design's 4 offers keep their values and stay on page 1; the other 4 use
  10–15% with mathematically correct "was" prices.
- [x] Coming Soon (`/coming-soon`): built from the user's PNG export of `1:3997`; logo, 90px
  Berkshire title, newsletter pill form (inline status message), five social circles
  (Pinterest uses lucide `Pin`, the nearest icon). Same full-screen wash as the 404.
- [x] Fixed: every newsletter signup returned 500 on the dev DB because the `jobs` table
  did not exist (no queue migration in the starter); added `jobs` + `failed_jobs` migrations.
- [ ] Asset swaps (gallery, large product shot, Thank You smiley): need PNG exports.
