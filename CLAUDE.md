# CLAUDE.md

Guidance for Claude (and any other AI assistant) working in this repository. Read it fully before changing code. If something here conflicts with a direct instruction from the user, the user wins — then suggest updating this file.

---

## 1. Project overview

**IcyTales** — a public ice-cream storefront built from the Figma "Premium Theme" community template, layered on top of an existing Laravel starter that also contains an authenticated **super-admin panel** (users, roles, permissions, settings).

Two independent surfaces live in one codebase:

| Surface | Purpose | Layout | Look & feel |
|---|---|---|---|
| **Storefront** (public) | Marketing site + shop | `resources/js/Layouts/FrontendLayout.vue` | IcyTales design (Berkshire Swash / Archivo, pink + purple) |
| **Admin** (`/admin/*`) | Back office | `resources/js/Layouts/AuthenticatedLayout.vue` | shadcn-vue defaults, Outfit font |

Changes to one surface must never alter the other's look and feel. Since the dynamic-website plan (`.claude/dynamic-website-implementation-plan.md`, phases A–G) the **admin manages the storefront**: catalogue, orders, customers, site settings and page content are edited in `/admin` and rendered by the storefront.

## 2. Tech stack (actual installed versions)

> The original brief said "Laravel 12 / Inertia v2". The project really runs the versions below — **always target these, never downgrade or swap them**.

- **PHP** 8.4+ (local: 8.5) · **Laravel** 13 · **Inertia** v3 (`inertiajs/inertia-laravel` + `@inertiajs/vue3`)
- **Vue 3** (`<script setup>`, plain JavaScript — **no TypeScript** in app code)
- **Tailwind CSS v4** (CSS-first `@theme` in `resources/css/app.css`, plus a legacy `tailwind.config.js` loaded via `@config`)
- **shadcn-vue** components in `resources/js/Components/ui/` (built on `radix-vue` / `reka-ui`)
- **lucide-vue-next** for icons · **vue-sonner** for toasts · **Ziggy** for named routes in JS
- **MySQL** (dev DB `starter-template`, test DB `testing`) · **Vite** · **Pest** for tests
- Spatie Permission (roles/guards), Sanctum, Scramble (API docs), Honeybadger

**Do not add new dependencies** (npm or composer) without asking the user first. Prefer composing what is installed (e.g. carousels are hand-rolled with CSS scroll-snap rather than adding Embla/Swiper).

## 3. Commands

```bash
# Dev
composer dev                 # server + queue + logs + vite together
npm run dev                  # vite only (writes public/hot)
npm run build                # client + SSR build

# Database
php artisan migrate
php artisan db:seed --class=ShopSeeder   # storefront catalogue (idempotent, updateOrCreate)

# Quality — run before every commit
./vendor/bin/pint <changed php files>                     # PHP style (Laravel preset)
npx prettier --write <changed js/vue files>               # JS/Vue formatting
npx eslint <changed js/vue files> --ext .js,.vue          # lint
php artisan test                                          # Pest
php artisan test tests/Feature/Frontend                   # storefront tests only
```

The local site is served by Laragon at **http://website_template.test**.

### Known environment gotchas

- **Stale `public/hot`**: if a Vite dev server died without cleaning up, pages load blank (scripts point at a dead `localhost:517x`). Check with `cat public/hot` and curl the URL. Don't delete the file silently — tell the user, or start `npm run dev`.
- **Pre-existing test failures**: 17 tests in `Auth/*`, `ProfileTest`, `AdminTest` and `ArchTest > security` already fail on `main` (unrelated to the storefront). Do not "fix" them as a side effect; report them as pre-existing. New work must not add failures — compare against that baseline.
- **`sr-only` inside scroll containers**: screen-reader-only text is `position:absolute`; if no ancestor is positioned it escapes `overflow` and widens the page. Give the card/scroll wrapper `relative`.
- **Figma Starter plan**: the MCP allows only 20 calls a month. Spend them per section; when blocked, ask the user for PNG exports from Figma instead.
- **Feature tests fake notifications**: `Notification::fake()` hides queue problems (e.g. a missing `jobs` table). Check a real signup in the browser after touching queued mail.
- **Line endings**: the repo is LF (`.editorconfig`). On Windows, scripts that rewrite files (e.g. Python) can introduce CRLF — normalise before committing.

## 4. Directory map (storefront)

Admin (storefront management):

```
app/Http/Controllers/SuperAdmin/      # admin controllers (thin; Gate::authorize via policies)
app/Http/Requests/SuperAdmin/         # admin FormRequests
app/Policies/AdminPolicy.php          # base policy: child sets $permission (admin guard)
app/Services/SiteContentService.php   # editable content: config/site_content.php defaults + settings overrides (cached)
app/Services/ImageUploadService.php   # uploads → public disk, stores "/storage/<folder>/<file>"
app/Models/Concerns/HasSortOrder.php  # sort_order: append on create, moveUp()/moveDown(), ordered()
database/seeders/ShopPermissionSeeder.php  # admin permissions (idempotent)
resources/js/Components/Admin/       # AdminPage, ImageInput, MoneyInput, TagInput, RepeaterField, SortButtons, SortableHead, RowActions, DeleteButton, DetailItem, StatusBadge, EmptyRow
resources/js/Pages/SuperAdmin/<Resource>/  # Index, Create, Edit, Show (.vue) per resource — never a Form.vue page
resources/js/Components/Admin/Catalogue/  # <Resource>Editor.vue: form fields shared by Create + Edit
```

Storefront:

```
app/Http/Controllers/Frontend/        # one controller per page/feature (invokable for simple pages)
app/Http/Requests/Frontend/           # FormRequests for every storefront form
app/Models/{Category,Product,NewsletterSubscriber}.php
database/seeders/ShopSeeder.php       # Figma catalogue content
public/assets/frontend/common/        # assets reused across pages (logo, products, avatars, decos…)
public/assets/frontend/<page>/        # page-specific assets (home/, about/, shop/…)
resources/js/Pages/Frontend/          # Inertia pages (PascalCase, e.g. AboutPage.vue)
resources/js/Components/Frontend/     # shared storefront components
resources/js/Components/Frontend/<Page>/   # sections used by a single page (e.g. Home/HeroSection.vue)
resources/js/Composables/useSiteLinks.js   # nav config + safe route helper
resources/js/Layouts/FrontendLayout.vue
tests/Feature/Frontend/               # Pest feature tests for storefront routes
```

Reusable storefront building blocks that already exist — **use them before writing new markup**:

| Component | Use for |
|---|---|
| `SiteHeader`, `SiteFooter`, `BackToTop` | Provided by `FrontendLayout` — never re-add per page |
| `IcyLogo` | Logo (sprite-cropped mark + live "IcyTales" wordmark), `variant="header" \| "footer"` |
| `PillButton` | Every pill CTA. Props: `href` (Inertia Link) or `type`, `color` pink/purple, `size` md(62px)/sm(52px), `weight`, `arrow` |
| `SectionHeading` | Two-tone script headings; wrap the pink words in `<em>`; optional `subtitle`, `subtitle-class` |
| `ProductCard` | Product tiles; `variant="flat"` (on gradients) or `"raised"` (inset shadow) |
| `CategoryCard`, `ProductCarousel`, `CarouselDots` | Category tiles, paged scroll-snap carousel, carousel dots |
| `NewsletterSection`, `InstagramSection` | Shared bottom sections that repeat across many Figma pages |
| `PageBanner` | Gradient title + breadcrumb pill at the top of every inner page. Props: `title`, `crumbs` (trail before the page, `[{label, route?}]`), `current` (last crumb if it differs from the title) |
| `TeamMemberCard` | Circle portrait + name/role + social circles (About carousel, Team grid); members come from the `team_members` table (`TeamMember::toCard()`), empty social links are hidden |
| `LegalContent` | Document layout for Privacy / Terms (`heading`, `intro`, `sections`, `outro`) |
| `ProductCarousel` props | `itemClass` (slide widths, default 4-up) and `dotsClass`; reuse it for any paged card row (e.g. reviews 3-up) |
| `useCart()` | `addToCart(product, {quantity, color, size}?, visitOptions?)` → posts to `cart.add`; the server picks the first colour/size when none are sent |
| `QuantityStepper` | "- n +" pill, `v-model`, `size="md" \| "sm"` (product page / cart rows) |
| `Cart/OrderSummary` | Order Summary card (totals, coupon form when `editable-coupon`); CTA goes in the default slot |
| `Composables/money.js` | `money(v)` → "৳1,250.00", `amount(v)` → "4.99", `CURRENCY_SYMBOL`. PHP: `App\Support\Money::format()` / `symbol()` / `code()`. The currency (BDT) is set in `config/shop.php`; never hard-code a symbol |
| `useWishlist()` / `App\Services\WishlistService` | Session wishlist (`wishlist` = `[product_id, …]`): `has(product)`, `toggle(product)`, `moveToCart(product)`; ids shared as `wishlist_ids`. `ProductCard`, `ProductDetails` and the header heart use it |
| `Product/ProductReviews` | Reviews tab: approved reviews (paged with `reviews_page`, partial reload) + the review form |
| `HeaderSearch` | Header search dialog → `shop.index?q=` |
| `App\Services\CartService` | Session cart (`cart` = `[lineKey => {product_id, quantity, color, size}]`, `cart_coupon`); `summary()` returns server-side totals. Never trust client prices |

## 5. Design implementation rules (Figma → code)

**Source**: Figma file key `3whuPKT8cpeQPa7Lzo2dY2`, page `0:1` "Premium Theme". Frames are 1920px wide.

### Scope
- **Build only the first variation** of any page that has variants: `home 1` (not 2/3), `Shop Layout 1`, `Single Product 1`.
- **Do not build any Blog pages** (Blog, Single Blog, Load More, One/Two/Three/Four Column, Three Column Sidebar). The user refers to these as the "Block page". The "Blog" nav link stays as `#`.

### First-variation frame IDs

| Page | Node | Page | Node |
|---|---|---|---|
| Home | `1:2` | Cart | `1:3354` |
| About | `1:1163` | Checkout | `1:3562` |
| Team | `1:1389` | Special Offers | `1:3738` |
| Review | `1:1701` | 404 | `1:3988` |
| Shop Layout 1 | `1:1852` | Coming Soon | `1:3997` |
| Single Product 1 | `1:2664` | Privacy Policy | `1:4029` |
| Contact Us | `36:1768` | Terms & Conditions | `1:4146` |
| FAQ | `36:2005` | Thank You | `1:4265` |

### Workflow
1. Load the `figma:figma-design-to-code` skill before calling `get_design_context`; reuse a Figma session per task.
2. Request design context **per section node**, not per whole page (page-level output is too large).
3. **Download every asset immediately** (Figma asset URLs expire) into `public/assets/frontend/<page>/` or `common/`. Give files meaningful names, rename JPEG payloads to `.jpg`, and dedupe with `cmp` against existing assets before adding a new file.
4. Never reference `figma.com/api/mcp/asset/...` URLs in code. Never use a screenshot as an implementation asset.
5. Translate Figma's absolute positioning into flex/grid layouts. Keep absolute positioning only for decorative elements (floating shapes, avatars, offset artwork) and hide those below `xl` when they would collide.
6. Verify visually: build, then screenshot with headless Edge and compare with the Figma frame at 1920px; also check ~1024px and ~600px (headless Edge cannot render below ~500px wide).

### Fidelity rules
- Match fonts, colours, sizes, line-heights and spacing from `get_design_context` values (use arbitrary values like `text-[60px]`, `pt-[142px]` when they are the design's numbers).
- Font Awesome glyphs in the design are replaced with the closest **lucide** icon; keep the design's size and colour.
- Section rhythm from the design: sections are generally `pt-[142px]` with ~`150px` bottom spacing at `xl`, scaled down responsively (`pt-20` on mobile).
- Content containers: `max-w-[1140px]` (standard), `max-w-[1447px]` (header / hero / Instagram), `max-w-[1520px]` (categories); horizontal padding `px-5 sm:px-[15px]`.
- The Figma file has no mobile frames — responsive behaviour is ours to design; keep it tidy and never overflow horizontally.
- When deviating from the design on purpose (e.g. data-driven carousel page counts), say so in the summary.

## 6. Styling conventions

- **Design tokens** live in the `@theme` block of `resources/css/app.css`. Use them instead of raw hex values:
  - Colours: `icy-pink` #F83D8E, `icy-purple` #683292, `icy-purple-light` #77449C, `icy-ink` #0F0200, `icy-heading` #212529, `icy-body` #646464, `icy-star` #FBAB2A, `icy-lilac` #CFB6E2, `icy-dot`, `icy-placeholder`, `icy-check`, `icy-mist`, plus `*-hover` variants
  - Fonts: `font-berkshire` (headings), `font-archivo` (body), `font-oswald` (badges)
  - Shadows: `shadow-icy-pink`, `shadow-icy-purple`, `shadow-icy-soft`
  - Backgrounds: `bg-icy-wash` (140°) and `bg-icy-wash-reverse` (−40°) for the pink→mint section gradients
- If a design colour repeats and is missing, **add a token** rather than repeating the hex. One-off values (e.g. a product card tint) may stay inline.
- **Storefront font scoping**: the admin sets Outfit on `*`. The storefront resets fonts under the `.icy-site` wrapper (set by `FrontendLayout`). Anything **portalled out of the layout** (dropdown menus, sheets, dialogs, toasts) must get `class="icy-site"` on its content element or it will render in Outfit.
- Don't edit the shadcn primitives in `Components/ui/` for storefront styling — pass classes via the `class` prop instead.
- Tailwind class order is handled by `prettier-plugin-tailwindcss`; don't hand-sort.
- Use `cn()` from `@/lib/utils` when merging conditional classes in components.

## 7. Vue / JavaScript conventions

- `<script setup>` with plain JS; `defineProps` with explicit `type`/`required`/`default`.
- Import order: shared components, composables, layouts, then libraries (Prettier's organize-imports handles the rest).
- Pages set their layout with `defineOptions({ layout: FrontendLayout })` and a `<Head title="…" />`.
- **Routing in JS**: use `useSiteLinks()` → `href(name, params)`, `has(name)`, `isCurrent(item)`. It falls back to `#` for routes that don't exist yet, so navigation never crashes while pages are added in phases. Navigation menus are configured in `primaryNav` / `footerNav` in that file — add new pages there.
- `route` is obtained via `inject('route')` (Ziggy), which is SSR-safe. Never touch `window`/`document` outside `onMounted` (the app has an SSR build).
- Forms use Inertia `useForm`, post to named routes, `preserveScroll: true`, and show `form.errors.*`. Success/error feedback comes from server flash messages (`flash.success` / `flash.error`), which `FrontendLayout` turns into vue-sonner toasts.
- Keep components small and focused: one section per file; shared pieces go in `Components/Frontend/`.
- Accessibility: real `<button>`/`<a>` elements, `aria-label` on icon-only controls, `alt` text on meaningful images and `alt="" aria-hidden="true"` on decorative ones.

## 8. PHP / Laravel conventions

- Controllers in `App\Http\Controllers\Frontend`, thin; return `Inertia::render('Frontend/<Page>', [...])`. Use invokable controllers for single-action pages.
- **Every route is named** (`home`, `about`, `shop.index`, `cart.add`, …) and grouped in `routes/web.php`. Don't break existing admin/auth route names.
- Validation always lives in a `FormRequest` under `App\Http\Requests\Frontend`.
- Models use `$guarded = ['id']` or explicit `$fillable`, `casts()` method, typed relationships, and query scopes for reused ordering/filters (e.g. `Product::ordered()`).
- Migrations: one table per migration, timestamped filename, full `down()` method. Never edit a migration that has already been run/pushed — add a new one.
- Seeders must be idempotent (`updateOrCreate`) and registered in `DatabaseSeeder`.
- Only send the props a page needs (select columns where it matters).
- Shared Inertia props belong in `HandleInertiaRequests::share()` as lazy closures (e.g. `cart_count`).
- Format with Pint (Laravel preset). Type-hint parameters and return types.

## 9. Testing

- Pest feature tests in `tests/Feature/Frontend/` for every new storefront route: page renders the right Inertia component with the expected props (`assertInertia`), and each form's happy path + validation failures.
- Tests run against the MySQL `testing` database. Seed what a test needs (`$this->seed(ShopSeeder::class)`).
- Before finishing: `npm run build`, ESLint on changed files, Pint on changed files, `php artisan test` (compare failures to the known pre-existing baseline).

## 10. Git workflow

- **Never commit directly to `main`.** Work on feature branches named `feat/storefront-<scope>` (e.g. `feat/storefront-homepage`, `feat/storefront-content-pages`). Phase branches are stacked on the previous phase until it is merged.
- Only commit or push when the user asks.
- **Do not add Claude/AI as an author, co-author or contributor** — no `Co-Authored-By` trailers, no "Generated with Claude Code" lines in commits or PR descriptions.
- Commit messages: imperative subject line (≤ 72 chars), blank line, bullet list of what changed and why.
- Remote: `origin` → `https://github.com/hridoymahmud69/IcyTales3.0.git`.
- Never commit `.env`, `public/hot`, `public/build`, `bootstrap/ssr`, or other generated/secret files.

## 11. Hard restrictions

- Do not change framework/package versions or replace the stack (no React, no TypeScript migration, no CSS framework swap).
- Admin changes are limited to managing the storefront (per `.claude/dynamic-website-implementation-plan.md`); don't change auth flows or the API, and keep the admin's own look (shadcn, Outfit).
- Do not build Blog pages or non-first Figma variations.
- Do not introduce new dependencies without the user's approval.
- Do not hard-code temporary Figma URLs, secrets, or environment-specific absolute URLs.
- Do not delete or overwrite user files (including `public/hot`, `.env`, uploaded assets) without asking.
- Do not run destructive DB commands (`migrate:fresh`, `db:wipe`, dropping tables) on the dev database without asking.
- Work in phases and check in with the user at each phase boundary before continuing.

## 12. Build plan & status

| Phase | Scope | Branch | Status |
|---|---|---|---|
| 1 | Foundation: tokens, fonts, layout, header, footer, shared components | `feat/storefront-homepage` | ✅ Done |
| 2 | Homepage (home 1) | `feat/storefront-homepage` | ✅ Done |
| 3 | Shared `PageBanner` + About, Team, Reviews, Special Offers, FAQ, Privacy, Terms, Contact | `feat/storefront-content-pages` | ✅ Done (awaiting review/commit) |
| 4 | Shop (Layout 1), Single Product 1, Cart (session), Checkout (orders) → Thank You | `feat/storefront-shop` | ✅ Done (awaiting review/commit) |
| 5 | 404 (via exception rendering), Coming Soon, final responsive/QA pass | `feat/storefront-final-pages` | ✅ Done (3 image swaps deferred, see below) |

### Dynamic website (admin management) — `.claude/dynamic-website-implementation-plan.md`

| Phase | Scope | Branch | Status |
|---|---|---|---|
| A | Admin foundation: toasts, grouped nav, shared admin components, permissions, uploads, ordering, site-content service | `feature/dynamic-content-management` (merged, PR #5); gaps closed on `feat/admin-foundation` | ✅ Done |
| B | Catalogue: products, categories, coupons | `feat/admin-catalogue` | ✅ Done (merged, PR #7) |
| C | Sales & customers: orders, messages, subscribers, dashboard | `feat/admin-sales` | ✅ Done (merged, PR #8) |
| D | Site settings: general, contact, socials, SEO, store | `feat/admin-settings` | ✅ Done (awaiting review/commit) |
| E | Content: testimonials, team, FAQs, page sections | `feat/admin-content` | ✅ Done (awaiting review/commit) |
| F | Product reviews, wishlist, header search, dead links | `feat/storefront-engagement` | ✅ Done (awaiting review/commit) |
| G | QA, docs, handover | `feat/admin-qa` | ⏳ Next |

Admin conventions:
- Nav items live in `groups` in `AuthenticatedLayout.vue`; an item shows only when its route exists **and** the admin has its permission. Related screens go under one collapsible parent with `children` (e.g. Catalogue → **Products** → All Products / Categories / Coupons / Reviews); children are filtered the same way, and the parent hides when none is visible.
- Permissions are checked on the **`admin` guard** (`checkPermissionTo($perm, 'admin')` in `AdminPolicy`); `hasPermissionTo()` without a guard throws outside admin requests.
- Tests log in with `actingAsAdmin([...permissions])` (tests/Pest.php).
- Full `Route::resource(...)` (show included). Store/update redirect to the Show page (category/coupon create → Index). Form and Show pages use `<AdminPage width="form">` (centred `max-w-4xl` card).
- Index screens: `ListsResources` trait (whitelisted `sort_by`, per page 10/20/30) + `useSearchAndSort(url, extraFilters)`; file uploads on edit post with `_method: 'put'` and `forceFormData`.
- Records created by the storefront (orders, contact messages, subscribers) get Index + Show only; orders change status on Show (`orders.status`); the customer is emailed automatically on every real change (`OrderStatusChanged`; saving the same status sends nothing). Customers get an `OrderConfirmation` email when they place an order. Opening a message marks it read (`read_at`). Subscriber CSV export streams and escapes formula characters.
- Sidebar badges: an entry's `badge` key reads `page.props.admin_counts` (shared lazily, permission-gated).
- Tests: `makeOrder($attributes, $items)` in tests/Pest.php.
- Admin alerts: new orders (`NewOrderPlaced`) and contact messages (`NewContactMessage`) email every admin holding `manage orders` / `manage customers` (`App\Support\AdminRecipients::withPermission()`). All shop mail is queued: it only goes out while a queue worker runs (`composer dev`).
- Coupons: optional `max_uses` and `once_per_customer`. Uses are counted from orders that are not cancelled (`Coupon::usesCount()`); `findRedeemable()` refuses used-up codes, and checkout re-checks under a row lock, returning a `coupon` validation error (the form keeps its input).
- Public storefront POST forms use `->middleware(['throttle:storefront-forms', 'honeypot'])` (6 a minute per form and IP; a 429 becomes an error toast) and render `<HoneypotField v-model="form.website" />` inside a `relative` form. The coupon form is throttled only.
- Products have `is_active`: every storefront product query uses `Product::active()` (cart add/lines included).
- Online payment (SSLCommerz, `App\Services\SslCommerzService`, Laravel Http client, no SDK): credentials only in `.env` (`SSLCOMMERZ_STORE_ID`, `SSLCOMMERZ_STORE_PASSWORD`, `SSLCOMMERZ_SANDBOX`). Checkout offers `App\Support\PaymentMethods::available()` (Site settings > Store switches; cash on delivery is the fallback). An online order is created with `payment_status` `pending` and a `transaction_id`, and the cart stays until payment is confirmed. The gateway's callbacks (`payment.sslcommerz.*`) run **without session, CSRF or Inertia** (cross-site POSTs) and redirect to `checkout.payment-result`. Every success/IPN is checked with the validation API (status, tran_id, BDT amount) before `Order::markPaid()`, which runs once under a lock. Order emails (`App\Support\OrderNotifications::placed()`) go out at checkout for COD and on payment for online orders. Failed/cancelled payments cancel the order (`abandonPayment()`, freeing the coupon) and refill the checkout form. `orders:expire-unpaid` (scheduled every 15 min) cancels online orders unpaid after `SSLCOMMERZ_EXPIRE_MINUTES`. Pending online orders hold their coupon but don't count as revenue.
- Each resource's policy (`extends AdminPolicy`, sets `$permission`) is added in the phase that builds its admin screen.
- Uploads need the `public/storage` link (`php artisan storage:link`).
- Site settings (`/admin/settings`, tabs General / Contact / Social links / SEO / Store) are groups in `config/site_content.php`; `SettingsGroupForm.vue` draws each field from its definition and `SettingsRequest` builds rules by type, so a new field needs only a config entry. A field's `config` key makes a config value its default (e.g. `shop.per_page`). Read settings in PHP with `App\Support\Site::get('store.shipping_flat')` / `Site::name()`, in Vue with `useSite()` (shop name, contact, phones, emails, socials, copyright). Empty social links are hidden. Coupons the site advertises come from `Coupon::fromSetting('promo_coupon' | 'offer_coupon' | 'newsletter_coupon')`. Email sender name and tab-title suffix follow the shop name; `app.blade.php` meta (robots, description, OG image, favicon) reads the SEO and General groups.
- Editable content: add fields to `config/site_content.php` with defaults equal to the current copy; never store HTML from admins.
- Content collections (Content → Testimonials / Team / FAQs): `testimonials` (`show_on_home`, `show_on_reviews`, `rating`), `team_members` (`socials` JSON), `faqs`; all have `is_active` + `sort_order`. Editors live in `Components/Admin/Content/`; `ContentSeeder` seeds the design copy with `firstOrCreate` (re-seeding never undoes admin edits). Storefront sections hide when their list is empty.
- Product reviews: customers post to `shop.reviews.store` (throttled + honeypot); reviews start `pending`, and only `approved` ones are shown or counted. `products.rating` caches the average of approved reviews (`Product::refreshRating()`, run by `ProductReview` model events and after admin product saves); with none, it falls back to the admin's `initial_rating` ("Starting rating"). `reviews_count` is cached alongside. Moderation: Catalogue → Products → Reviews (`manage customers`, badge `pending_reviews`). `ShopSeeder` sets `initial_rating`, never `rating`.
- Admin-editable links (e.g. About "Read More") accept a site path (`/team`) or an `http(s)://` address (`regex:#^(/(?!/)|https?://)#`); render with `PillButton :external="isExternal(link)"` so outside links open as plain links in a new tab.
- Page sections (Content → Pages, `PageContentController`, permission `manage content`): `page_<name>` groups are sent to their page as the `content` prop via `Site::page('<name>')` and read in sections with `usePageContent()`; `block_<name>` groups (newsletter, instagram, promo) are shared and read with `useBlock('<name>')`. Headings use `*pink words*` and new lines; render them with `SectionHeading :text` or `emphasize()` from `Composables/pageContent.js` (it escapes everything first — never `v-html` admin text any other way). Multi-paragraph text splits on empty lines (`paragraphs()`), `:badge`/`:offer` placeholders use `fill()`. Each page group has `meta_description`, which `app.blade.php` prefers over the SEO default. Settings and Pages share `SavesSiteContent` and `SettingsGroupForm` (`action` prop).

### Current progress (update as pages land)

- [x] Phase 3: `/about`, `/team`, `/reviews`, `/special-offers`, `/faq`, `/privacy-policy`, `/terms-and-conditions`, `/contact` (+ `contact.store` → `contact_messages`)
- [x] Products have `compare_at_price` + `discount_percent` (Special Offers ribbons, seeded from the design)
- [x] Phase 4: `/shop` (query-string filters: `q`, `categories[]`, `min_price`, `max_price`, `sort`, `view`; 9 per page), `/shop/{slug}`, `/cart` (+ add/update/remove, coupon apply/remove), `/checkout` (→ `orders` + `order_items`, cash on delivery), `/checkout/thank-you`
- [x] Products have `colors` (JSON `[{name, hex}]`) and `sizes` (JSON); `product_images` holds extra gallery shots (empty for now); `coupons` seeded by `CouponSeeder` (VEGAN20); flat shipping in `config/shop.php`
- [x] Phase 5: storefront 404 (`Frontend/NotFoundPage`, rendered from `bootstrap/app.php`; `Route::fallback` in `routes/web.php` must stay last; admin/JSON/API keep Laravel's default)
- [x] Newsletter: welcome email (`NewsletterWelcome`, WELCOME10) with a signed unsubscribe link → confirmation page → POST deletes the subscriber
- [x] QA pass at 1920/1024/600: no horizontal overflow, alt text, labels, one `h1` per page
- [x] Phase 5: Coming Soon page (`/coming-soon`, no layout like the 404; built from a PNG export of Figma `1:3997` because of the Figma rate limit). Its form joins the newsletter and shows the flash message inline (no Toaster without the layout)
- [x] Queue tables (`jobs`, `failed_jobs`) added: `QUEUE_CONNECTION=database` queues the newsletter welcome email
- [ ] Follow-up (deferred by the user): asset swaps waiting on Figma exports (product gallery shots, large product image, Thank You smiley)

Data decisions agreed with the user: catalogue, contact messages, newsletter subscribers and orders are **MySQL-backed**; the cart is stored in the **session** (`cart` = `[product_id => quantity]`).
