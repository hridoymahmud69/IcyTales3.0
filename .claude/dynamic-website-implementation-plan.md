# IcyTales — Dynamic Website & Admin Management Plan

## Context

The storefront (phases 1–5) is complete, but only the catalogue, cart, checkout, orders and
newsletter are database-driven, and none of it can be managed: there is no admin screen for
products, categories, coupons, orders, contact messages or subscribers. All page copy, images,
contact details, socials, testimonials, team, FAQ, legal text and promo copy are hardcoded in
`.vue` files (the footer and Contact page even disagree on address/email/phone, and the
copyright names "BlackRise Themes"). The admin panel (`/admin`) is scaffolding: Users is a
placeholder, there is no full CRUD screen, and admin flash messages are never displayed.

**Goal:** everything a shop owner would change is editable in the existing admin panel, in its
design language, without changing how the storefront looks; plus customer product reviews with
moderation, a wishlist, header search, dead-link fixes and dashboard stats.

**User decisions (2026-12-09):** customer reviews with moderation · plain-text editing, no new
packages (blank line = new paragraph; repeatable blocks for legal pages) · menus stay in code ·
extras: header search, dead-link fixes, wishlist (session), dashboard stats.

**Rule change needed:** CLAUDE.md §11 forbids modifying the admin for storefront needs. This
request overrides it; Phase A updates CLAUDE.md §1/§11/§12 to describe the new admin scope.

---

## Architecture decisions

1. **Collections → tables; singletons → settings.**
   - Items with their own lifecycle (add/remove/reorder/activate) get tables + models + CRUD:
     categories, products, product images, coupons, orders, contact messages, subscribers,
     testimonials, team members, FAQs, product reviews.
   - One-off values (contact details, socials, SEO, store options, page section copy/images,
     small fixed lists such as 4 statistics or 4 commitments) live in the existing **`settings`**
     table (`group`, `key`, `value` JSON-aware, `type`) via `App\Models\Setting`.
2. **Defaults live in code, DB only stores overrides.** A registry `config/site_content.php`
   defines every editable page section: fields (`text`, `textarea`, `image`, `link`, `repeater`),
   labels, and **default values = today's hardcoded copy**. A new
   `App\Services\SiteContentService` merges DB overrides over defaults and caches per group
   (`Cache::rememberForever`, cleared on save). Result: with an empty `settings` table the site
   renders exactly as now, and tests don't need seeding for content.
3. **Two-tone headings:** admins write `*word*` for the pink part (e.g. `Our *Classic* Favorites`).
   `SectionHeading` gets a `text` prop rendered by a small `emphasis()` helper that HTML-escapes
   first, then converts `*…*` to `<em>`. No raw HTML from admins ever reaches `v-html`.
4. **Plain-text long copy:** stored as text; rendered by a shared `paragraphs()` helper (split on
   blank lines), as `ProductTabs` already does. Legal pages: repeater of `{heading, body}`.
5. **Images:** uploads go to the `public` disk under a folder per type and the column stores the
   public path `/storage/<folder>/<file>` — the same "public path" format seeded assets use
   (`/assets/frontend/...`). So **no storefront component changes** for image rendering.
   `App\Services\ImageUploadService` (store, replace, delete-if-in-storage; never deletes
   `/assets/...` seed files). Validation: `image|mimes:jpg,jpeg,png,webp|max:4096`.
   - `public/storage` is currently an **empty real folder, not a symlink**: ask the user, then
     remove it and run `php artisan storage:link`.
6. **Admin conventions to follow (and fix):**
   - Routes in `routes/super_admin.php` group (`auth:admin`, `role:super admin|admin`, name
     `super_admin.`, prefix `admin`); new resources use `Route::resource(...)` (with show)
     names `super_admin.<plural>.*`.
   - Controllers in `app/Http/Controllers/SuperAdmin/`, thin; authorization via **policies**
     (`Gate::authorize`, like `SettingController` + `SettingPolicy`), validation in
     **FormRequests** under `app/Http/Requests/SuperAdmin/`, `sort_by` whitelisted.
   - Pages under `resources/js/Pages/SuperAdmin/<Resource>/{Index,Create,Edit,Show}.vue` (shared
     fields in a `<Resource>Editor.vue` component, never a `Form.vue` page), copying `Role/Index.vue`: card wrapper, shadcn `Table`, `SearchInput` +
     `useSearchAndSort`, `Pagination`, row `DropdownMenu`, `Confirm.vue` for deletes, `useForm`,
     `InputError`, `$page.props.lang[...] ?? '...'` strings (add keys to `lang/en.json`).
   - Avoid copying known bugs: mustache in `<Head title>`, hardcoded URLs (use `route()`),
     double-submit in `Setting/Index.vue`.
   - Admin font stays Outfit; storefront `.icy-site` scoping untouched.
7. **Permissions:** new idempotent `ShopPermissionSeeder` (`firstOrCreate`, `guard_name=admin`,
   given to `super admin`): `manage catalogue`, `manage orders`, `manage customers`
   (messages + subscribers + reviews), `manage content`, `manage setting` (exists). Nav items,
   policies and pages gate on these (`page.props.auth.can`).
8. **Reordering without a drag-and-drop package:** up/down arrow buttons posting to a shared
   `super_admin.<plural>.reorder` route that swaps `sort_order` (trait `HasSortOrder` with
   `moveUp/moveDown` + `ordered()` scope, reused by products, categories, testimonials, team,
   FAQs, product images).
9. **Branching:** each phase on its own branch stacked on the previous one
   (`feat/admin-foundation`, `feat/admin-catalogue`, …), checked in with the user at every
   phase boundary; commit/push only when asked; no Claude attribution.

---

## Phase A — Admin foundation (branch `feat/admin-foundation`)

1. Copy this plan to `.claude/dynamic-website-implementation-plan.md`; update CLAUDE.md
   (§1 surfaces, §11 restriction wording, §12 new phases table A–G).
2. `AuthenticatedLayout.vue`: add the flash → `toast` watcher (copy from `FrontendLayout.vue`);
   restructure `navMain` into groups: Dashboard · Catalogue (Products, Categories, Coupons,
   Reviews) · Sales (Orders) · Customers (Messages, Subscribers) · Content (Pages, Testimonials,
   Team, FAQs) · Settings (Site settings, Roles & Permissions); fix `Settings` link to `<Link>`.
3. Shared admin components (`resources/js/Components/Admin/`):
   `PageHeader` (title + actions slot), `ImageInput` (preview, replace, remove; generalised from
   the `Setting/Index.vue` FileReader code), `StatusBadge`, `SortButtons`, `MoneyInput`,
   `RepeaterField` (add/remove/move rows for JSON lists), `EmptyRow`.
4. Backend shared pieces: `ImageUploadService`, `HasSortOrder` trait, `ShopPermissionSeeder`
   (registered in `DatabaseSeeder`), policies per model.
5. `SiteContentService` + `config/site_content.php` skeleton + shared Inertia prop `site`
   (lazy closure in `HandleInertiaRequests::share()`: global settings only — name, contact,
   socials, SEO) ; `Setting` writes clear the cache.
6. Storage link (after user OK). Test helper `actingAsAdmin(array $permissions)` in
   `tests/Pest.php`-compatible form creating roles/permissions on guard `admin`.
7. Tests: nav-gated routes redirect guests to `admin-login`, 403 without permission.

_As built:_ `PageHeader` became `AdminPage` (layout + `<Head>` + heading/actions + permission
fallback); per-model policies are added with each resource's phase, not here.

## Phase B — Catalogue management (branch `feat/admin-catalogue`)

- **Categories** CRUD: name, slug (auto from name, editable, unique), image, order.
  Delete allowed (products' `category_id` is nullable); show product count.
- **Products** CRUD: name, slug, category, short description, description (plain text), price,
  compare-at price + discount % (auto-calculated suggestion), main image, card colour (colour
  input), colours repeater `{name, hex}`, sizes (tag-style list), featured / best-seller flags,
  active flag (**new column `is_active`**, storefront queries add `->active()` scope), order.
  Gallery: upload multiple `product_images`, reorder, delete. Index filters: search, category,
  on-offer, featured, active; sortable price/name.
- **Coupons** CRUD: code (upper-cased), type percent/fixed, value, minimum subtotal, active,
  starts/ends (native `datetime-local` inputs — no new package), usage shown from orders.
- Move `promo_coupon` / `newsletter_coupon` / FAQ "limited offer" coupon from `config/shop.php`
  to **Store settings** (Phase D) — keep config values as fallbacks.
- Tests per resource: index/create/update/delete, validation, slug uniqueness, image upload
  (`Storage::fake('public')`), storefront hides inactive products.

## Phase C — Sales & customers (branch `feat/admin-sales`)

- **Orders**: list (search number/email/name, filter status/date, totals), detail page
  (customer, address, items with snapshot names/prices, coupon, totals, notes), status update.
  Add `Order::STATUSES` = pending, processing, completed, cancelled (string column already
  exists; no migration). Optional email to customer on status change → ask at phase start.
- **Contact messages** inbox: list, view, mark read/unread (**new migration: `read_at`**),
  delete; unread count badge in nav.
- **Newsletter subscribers**: list/search, delete, **CSV export** (streamed response, no package).
- **Dashboard** stats cards + recent lists: orders today/this month, revenue (completed +
  pending, excluding cancelled), new messages, subscribers, pending reviews; latest 5 orders.
- Tests for each, incl. CSV headers/content and status validation.

## Phase D — Site settings (branch `feat/admin-settings`)

Extend the existing Settings page into tabs (shadcn `tabs`), each saving one settings group:
- **General**: shop name (replaces "IcyTales" text where used, incl. `APP_NAME`-independent
  email sender name in notifications), copyright text, logo/footer-logo (optional override of
  the sprite; falls back to current assets), favicon.
- **Contact**: address, phones (repeater), emails (repeater), map embed URL / address,
  opening hours (optional). Used by **footer, Contact page cards, Contact map** → one source,
  fixing today's mismatch.
- **Social links**: Facebook, X, Instagram, LinkedIn, Pinterest, YouTube URLs; empty = hidden.
  Used by footer, Coming Soon, Instagram section profile link.
- **SEO**: default meta description, OG image, title suffix; "allow search engines" toggle that
  replaces the hardcoded `noindex, nofollow` in `resources/views/app.blade.php`.
  Per-page meta description field added to each page's content group (Phase E).
- **Store**: flat shipping fee, products per page, default checkout country, promo-banner
  coupon, newsletter-welcome coupon, limited-offer coupon (FAQ), COD instructions text.
  `CartService`, `ShopController`, `Coupon::promotion()`, `NewsletterController`, checkout read
  from `SiteContentService` with `config/shop.php` as fallback.
- Storefront wiring: `SiteFooter`, `ContactInfo`, `ContactPage`, `ComingSoonPage`,
  `IcyLogo` (name), `app.blade.php` meta, `NewsletterSection` "10%" derived from the newsletter
  coupon's `badge()`.
- Tests: settings save/validate per tab; storefront props reflect saved values; defaults when
  empty.

## Phase E — Content collections & page sections (branch `feat/admin-content`)

**Collections (tables + CRUD + order + active):**
- `testimonials`: name, role, quote, avatar, rating (1–5), `show_on_home`, active, order.
  Feeds Home testimonials (show_on_home) and the Reviews page (all active) — replaces two
  hardcoded arrays (`TestimonialsSection.vue`, `ReviewsPage.vue`); `ReviewCard` renders real
  star count. Seeder `ContentSeeder` (idempotent) inserts today's 9 entries.
- `team_members`: name, role, photo, socials JSON `{facebook, instagram, youtube}`, active,
  order. Replaces `Composables/teamMembers.js`; About carousel + Team page get a `team` prop.
- `faqs`: question, answer (plain text), active, order. Replaces `FaqSection.vue` columns
  (split into 2 columns on the client).

**Page sections (settings groups via `config/site_content.php`, one admin "Pages" screen with a
page picker and a form generated from the registry):**
- Home: hero (eyebrow, heading, text, CTA label/link, banner image), relive (heading, text, CTA,
  image), section headings/subtitles (favorites, categories, best sellers, testimonials),
  summer banner headline wording, Instagram (heading, subtitle, 5 images, profile URL).
- About: journey (heading, 2 paragraphs, image, Read More link), mission (heading, text, image,
  link), statistics repeater (4 × value/suffix/label), team heading.
- Special Offers: subtitle, empty-state text, commitments heading + repeater (4 × title/text;
  icons stay design assets), centre image.
- FAQ: heading/subtitle; limited-offer banner text (coupon-driven like SummerSpecial: amount and
  code from the selected coupon, hidden when not redeemable).
- Contact: heading/subtitle; Newsletter section: heading/subtitle/agreement text.
- Privacy / Terms: heading, intro, sections repeater `{heading, body}`, outro.
- Thank You, 404, Coming Soon: heading + text.
- Each page group also has `meta_description`.
- Frontend: page controllers (`PageController`, `HomeController`, …) pass `content` (+ needed
  collections); section components take props with the registry defaults. `SectionHeading`
  gains `text` prop (emphasis helper). Decorative assets stay in code.
- Tests: every page renders with defaults (empty DB) and with overrides; emphasis helper escapes
  HTML (`<script>` stays text); collections CRUD.

## Phase F — Customer reviews, wishlist, search & link fixes (branch `feat/storefront-engagement`)

- **Product reviews**: migration `product_reviews` (product_id FK cascade, name, email, rating
  1–5, body, `status` pending/approved/rejected, approved_at). Storefront: Reviews tab lists
  approved reviews (paginated) + submit form (`StoreProductReviewRequest`, throttle middleware,
  honeypot field — no package), flash "awaiting approval". Product `rating` becomes
  `reviews_avg` of approved reviews, cached on the product row (update on approve/reject/delete
  via model events) so cards/sorting keep using `products.rating`; admin can still set a
  starting rating when a product has no reviews. Admin **Reviews** moderation list (filter by
  status, approve/reject/delete, link to product). Nav badge for pending.
- **Wishlist** (session, mirrors `CartService`): `WishlistService` (`toggle`, `ids`, `items`),
  routes `wishlist.index|toggle`, shared prop `wishlist_ids` (lazy), `useWishlist()` composable;
  hearts in `ProductCard` and `ProductDetails` reflect/persist state; `/wishlist` page (grid of
  `ProductCard`, empty state, move-to-cart); header heart icon with count; add to `primaryNav`
  Pages menu. Remove the dead **Compare** button (no feature behind it) — confirm with user.
- **Header search**: search icon opens an overlay/sheet (`icy-site` class) with an input that
  submits to `shop.index?q=` (existing `Product::filter`).
- **Dead links**: Home category cards → `shop.index?categories[]=slug` (fixes the filter bug);
  About Read More → content links; Instagram tiles → profile URL; socials → settings; footer
  "Prodects" typo; Blog links remain `#` per project rule.
- Tests: review submit/validation/throttle, moderation updates rating, wishlist toggle/page,
  search redirect, category card link.

## Phase G — QA, docs & handover (branch `feat/admin-qa`)

- Visual check of every storefront page at 1920/1024/600 against previous screenshots (must be
  identical with default content) using the existing headless-Edge scripts; admin screens at
  1440/1024/600.
- Full test suite vs the 17 pre-existing failures; Pint/Prettier/ESLint; `npm run build`.
- Update CLAUDE.md (new components table rows, admin conventions, settings/content registry
  docs) and `.claude/specs/storefront-build-plan.md`; short admin user guide section.

---

## Database changes summary

| Change | Phase |
|---|---|
| `products.is_active` (bool, default true) | B |
| `contact_messages.read_at` (nullable timestamp) | C |
| `testimonials`, `team_members`, `faqs` tables | E |
| `product_reviews` table | F |
| Settings rows (no schema change) for general/contact/social/seo/store + page groups | D/E |
| Permissions via `ShopPermissionSeeder` | A |

All new migrations: one table each, full `down()`, timestamped; seeders idempotent and
registered in `DatabaseSeeder`. No destructive commands on the dev DB.

## Critical files

- Admin: `routes/super_admin.php`, `resources/js/Layouts/AuthenticatedLayout.vue`,
  `resources/js/Pages/SuperAdmin/Role/Index.vue` (pattern), `.../Setting/Index.vue`,
  `app/Http/Controllers/SuperAdmin/SettingController.php`, `app/Policies/SettingPolicy.php`,
  `resources/js/Composables/useSearchAndSort.js`, `resources/js/Components/{SearchInput,Pagination,Confirm,InputError}.vue`,
  `app/Providers/AppServiceProvider.php` (policy guessing, `lang` share), `lang/en.json`.
- Data: `app/Models/{Setting,Product,Category,Coupon,Order,ContactMessage,NewsletterSubscriber}.php`,
  `app/Services/CartService.php`, `config/shop.php`, `database/seeders/*`.
- Storefront: `app/Http/Middleware/HandleInertiaRequests.php`, `app/Http/Controllers/Frontend/*`,
  `resources/js/Components/Frontend/**` (SectionHeading, SiteFooter, Contact/*, Home/*, About/*,
  Offers/*, Faq/*, Reviews/*, Product/*, ProductCard), `resources/js/Composables/{useSiteLinks,teamMembers,useCart}.js`,
  `resources/views/app.blade.php`.

## Risks & considerations

- **Visual regressions**: defaults = current copy; screenshot comparison each phase.
- **Test baseline**: `tests/Pest.php` creates roles on the default guard with different names;
  new admin tests use their own helper with guard `admin` and don't touch the 17 known failures.
- **Caching**: settings cached forever → always clear on save; tests use array cache.
- **Security**: policies on every admin action, FormRequests, whitelisted sorting, escaped
  emphasis rendering, image MIME validation, review throttling + honeypot, CSV export gated.
- **SSR**: no `window`/`document` outside `onMounted` in new components.
- **Deleting in-use records**: categories (products become uncategorised), coupons used by
  orders (orders keep `coupon_code` snapshot), products in carts (CartService already drops
  stale lines), products in orders (items keep snapshots; FK nulls).
- Order-status emails and Compare-button removal need a quick user confirmation in their phase.

## Verification (each phase)

1. `php artisan migrate` + `php artisan db:seed --class=ShopPermissionSeeder` (and phase seeders).
2. `php artisan test` — new tests pass; only the 17 pre-existing failures remain.
3. `./vendor/bin/pint`, `npx prettier --write`, `npx eslint` on changed files; `npm run build`.
4. Manual/automated browser check: log in at `/admin-login` (superadmin@gmail.com), perform each
   CRUD action, confirm toasts, then confirm the storefront reflects the change; headless-Edge
   screenshots at 1920/1024/600 for affected storefront pages (identical with defaults).
5. Phase summary to the user, wait for approval before the next phase.