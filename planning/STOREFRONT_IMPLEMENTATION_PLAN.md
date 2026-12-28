# Exclusive: Storefront Implementation Plan

Status: waiting for approval to start. Branch: `feature/storefront`. Prepared 2026-12-28.

Design: Figma file `aUeW9PJQpf3HtFsZDnh0Vu` (11 desktop screens, 1440px wide, no mobile designs).

## Approved decisions
- Seeded products first. Admin management is a separate milestone and a launch blocker.
- Login pages get the new look only. No Google or phone login, one name field, password confirmation stays.
- Guests can fill a cart. Ordering needs a verified customer account. Payment is cash on delivery.
- Prices are in Bangladeshi taka, shown as "Tk".
- Stock is kept per colour and size, with an optional price per variant.
- Undesigned pages and mobile layouts follow the same style.
- Not in the first release, controls hidden: coupons, writing reviews, returns, saved payment options, newsletter, languages, app links.
- Images come from the Figma design. Branded photos are replaced before launch unless the rights are held.
- Red is `#C93636`, replacing the design's `#DB4444`, for readable contrast.

## Audit record
**Must fix before implementation (solved by this plan)**
1. Admin shares the login and form components: keep their markup unchanged.
2. Admin shares colours and fonts: apply shop styling only under a shop class on `<body>`.
3. 404 pages receive no shared data: the shop header must work without it.
4. The login event fires for both guards: merge carts only for `web`.
5. Customers can delete their account: orders must survive it.
6. Delivery fee, free-delivery amount and tax are undecided: blocks stage 6 only.

**Must fix before launch**
- Admin product and order management (18).
- Real email, a queue worker and HTTPS (20).

**Should fix (built into the stages below)**
- Overselling and double orders (7), access to other customers' data (8), password-change check on public pages (9), cart counts (10), return to checkout (11), browser tests (12), rate limits (13), Carbon update (14), images (15), money and time (16), contrast (21).

**Accepted risk:** browser-only rendering (19), Laravel Boost not installed (22).

**Resolved:** work moved off `main` (17).

**Correction to finding 11.** The earlier version kept checkout intent in a session flag set at verification. A session belongs to one browser, so a customer who verified in one browser and carried on in another would lose it. The intent now lives only in the database, on the cart. No `Verified` listener or session flag is used.

## Rules for every stage
**Do not change:** `routes/auth.php`, `routes/super_admin.php`, `config/auth.php`, `GuardSession`, `AdminAuthority`, `AuthenticateGuardSession`, anything in `Controllers/Auth`, `Controllers/Storefront/Auth`, `Requests/Auth` or any `SuperAdmin` folder, the admin layouts, or the markup of `AuthCard`, `LoginForm`, `ForgotPasswordForm`, `ResetPasswordForm`, `FormField`, `SelectField` and `StatusMessage`.

**Shared files that may only be added to:** `HandleInertiaRequests`, `AppServiceProvider`, `User` (relations), `app.blade.php`, `app.css`, `vite.config.js` (fonts), `Error.vue`, `config/shop.php`, `routes/console.php`, `BrowserTestSeeder`.

- JavaScript only. Logic stays in controllers, validation in Form Requests, markup in page files, per `CLAUDE.md`.
- Keep the route names `home`, `account` and `profile.edit`.
- Every stage ends with Pint, Pest, the no-TypeScript check, the build and Playwright, and then your review. The existing guard, admin and login tests must keep passing.
- Commit only when you ask.

## Stage 1: Foundation
1. Run the full test suite once as a baseline and record the result. Stop and report if anything already fails.
2. `app.blade.php`: add class `storefront` to `<body>` for shop requests only.
3. `app.css`: under `.storefront`, override primary `#C93636`, hover `#B52B2B`, muted surface `#F5F5F5`, muted text `#666666` and the corner radius. Add new tokens for sale green `#00FF66` (black text), in-stock `#15803D` and the Inter and Poppins fonts. `:root` stays unchanged.
4. Rebuild `StorefrontLayout`: promo bar, navigation, search box, wishlist and cart icons, account menu, footer, and a sheet menu on small screens. Every shared value is read safely, so the header also renders without user or cart data.
5. `Error.vue`: shop design for shop URLs, current page for `/admin` URLs.
6. Restyle Log In, Sign Up and the password pages in their own page files. The shared forms are reused as they are, styled from a wrapper class.
7. Update browser tests for the new account menu.

**Tests:** the shop body class is missing on admin pages; unknown shop and admin URLs return 404 and render; login and registration behave as before. Compare admin login and dashboard screenshots before and after.

## Stage 2: Catalogue data
**Tables**
- `categories`: parent, name, unique slug, icon, position, active.
- `products`: category, name, unique slug, description, price, optional discount percent, featured, active, published date, optional rating average and count.
- `product_images`: product, path, alt text, position, optional colour.
- `product_variants`: product, unique SKU, colour, colour code, size, optional price, stock. Unique on product, colour and size, using empty text rather than null so duplicates are caught. Every product has at least one variant.
- `flash_sales` (name, start, end) and `flash_sale_product` (discount percent).
- `banners`: placement, title, subtitle, image, link, start, end, position.

**Rules**
- Money is a whole number of paisa. A variant's current price is worked out in one model method: base or variant price, then the active flash discount, otherwise the product discount, rounded to whole taka.
- Dates are stored in UTC and shown in Dhaka time.
- `CatalogSeeder` holds demo data, runs only when called, and refuses to run in production. `BrowserTestSeeder` gets a small fixed catalogue.
- Migrations only add tables. `exclusive` is migrated forward and never wiped.

**Tests:** price calculation, discount start and end, duplicate variants refused, inactive items hidden.

## Stage 3: Browsing
- Routes: `/`, `/shop`, `/categories/{category:slug}`, `/products/{product:slug}`. Search is `/shop?q=`.
- Controllers in `Storefront`: `HomeController`, `ShopController`, `ProductController`. Pages receive named fields only, and lists load their relations up front.
- Home follows the design. Best Selling uses featured products until orders exist, then units sold in the last 30 days.
- Shop: category, price and availability filters, sorting, pagination, and an empty state.
- Product: gallery, colour and size choice, live price and stock, quantity limited to stock, related items.
- Components in `Components/Storefront`: `ProductCard`, `SectionHeading`, `StarRating`, `CountdownTimer`, `QuantityStepper`, `Breadcrumbs`, `ServiceBadges`. Carousels use CSS scrolling with buttons.
- Quick view uses the shadcn-vue `dialog`. Review the generated files and confirm `package.json` is unchanged.
- Countdowns run from the end time and stop cleanly at zero.

**Tests:** filters, search, sorting, hidden products return 404, no private fields sent, a query-count limit on lists, variant choice in the browser.

## Stage 4: Cart and wishlist
**Tables**
- `carts`: optional unique user, optional unique guest token, `checkout_requested_at`, timestamps.
- `cart_items`: cart, variant, quantity. Unique on cart and variant.
- `wishlist_items`: user, product. Unique together.
- All are deleted with the user.

**Behaviour**
- `app/Support/CurrentCart` finds the cart from the `web` user or an encrypted 30-day cookie. It creates one only when an item is added.
- Routes: view cart, add item, update quantities, remove item, and `POST /cart/checkout`. Cart routes use `auth.session`, which lets guests through, and a rate limit.
- Prices and stock always come from the database, never from the browser.
- `MergeGuestCart` listens for Laravel's `Login` event and stops unless the guard is `web`. In one transaction it adds quantities, limits them to stock, keeps the newer `checkout_requested_at`, deletes the guest cart and forgets the cookie. Running it twice changes nothing.
- The wishlist needs a login. A guest who taps the heart goes to login and then back.
- A daily scheduled task deletes guest carts untouched for 30 days.

**Counts in the header**
- `HandleInertiaRequests` adds `cart` and `wishlist` counts as functions, on shop requests only.
- Add To Cart asks for `cart`, `flash` and changed page data only. The layout reloads the counts after Back or Forward, because Inertia restores the old page from history.

**Tests:** guest cart, merge, repeated login, admin login never merges, a second customer on the same browser sees nothing from the first, stock limits, admin pages have no `cart` value and run no cart query, counts after add, remove, error and Back.

## Stage 5: Account and addresses
- `addresses`: user, name, phone, street, apartment, city, default. Deleted with the user.
- `/account` moves from a plain page route to `AccountController`, keeping its URL, name, middleware and "Hello, name" heading.
- Account side menu: profile, address book, orders, cancellations, wishlist. Links to unfinished pages appear when those pages exist.
- Restyle `Profile.vue`. Its routes, fields and controller stay unchanged.
- `AddressPolicy`, plus queries limited to the owner.

**Tests:** create, edit, delete, one default address, no access to another customer's address, existing profile tests.

## Stage 6: Checkout and orders
Needs stages 4 and 5, and your delivery and tax decisions.

**Tables**
- `orders`: optional user (set to null when the account is deleted), unique public number, unique checkout token, status, payment method and status, customer name, email, phone, company, address, subtotal, discount, delivery, tax, total, placed date.
- `order_items`: order, optional variant, and copies of product name, SKU, colour, size, unit price, quantity and total.
- `order_status_changes`: order, from, to, optional user, date.

**Checkout intent**
1. "Proceed to checkout" sends `POST /cart/checkout`, open to guests. With items in the cart, it saves `checkout_requested_at` on the cart and redirects to `/checkout`.
2. `/checkout` requires `auth:web`, `auth.session` and `verified`. Guests go to login or registration through the existing flow.
3. On login or registration, the merge moves the timestamp to the customer's cart.
4. After verification, the existing code redirects to `/account`, unchanged.
5. `/account`, open only to verified customers, checks the cart in the database. If it has items and the timestamp is under 24 hours old, it clears the timestamp and redirects to `/checkout`, keeping the "verified" message.
6. If the timestamp is expired or the cart is empty, it clears the timestamp and shows the account page.
7. Clearing is a single conditional update, so of two simultaneous requests only one redirects. Inertia prefetch requests never consume it.
8. Opening `/checkout` also clears it, so a customer who later visits their account is not sent back.

**Placing an order**
- `StoreOrderRequest` validates contact, address and Bangladeshi phone number. The customer can use a saved address or save a new one.
- One transaction locks the variants in ID order, checks stock and active products, recalculates totals, creates the order with its copies, reduces stock and empties the cart.
- If the price or stock changed, nothing is saved and the customer sees the new totals.
- The checkout token makes a repeated submit return the same order.
- The confirmation email is queued after the transaction.
- Confirmation and order details share one page and `OrderPolicy`.
- Delivery and tax values live in `config/shop.php`. Payment choice uses the shadcn-vue `radio-group`.

**Checkout intent tests**
- Same browser: guest cart, checkout, register, verify, account, then `/checkout`.
- Another browser: verify in a second browser, log in there, and reach `/checkout`; also verify in the second browser, then open `/account` in the first.
- Expired: after 24 hours the account page shows and the timestamp is cleared.
- Empty cart: the account page shows and the timestamp is cleared.
- Repeated redirects: the second `/account` visit stays there; so does a visit after opening `/checkout`; a prefetch does not consume the intent.
- An unverified customer keeps the intent until verified.

**Order tests:** totals, last item bought by two customers, double submit, price change, inactive product, another customer's order refused, order kept after account deletion, no email when the order fails.

## Stage 7: Order history
- Orders list, cancellations filter, and details with status history.
- Customers can cancel only while an order is pending. Cancelling locks the order, returns stock once and records the change.
- Best Selling starts using real sales.

**Tests:** owner-only access, cancel rules, stock returned once.

## Stage 8: Content and final checks
- About, Contact, Privacy, Terms and FAQ pages. No invented figures, staff or claims.
- The contact form has a rate limit and a queued email to `SHOP_CONTACT_EMAIL`.
- Check phone, tablet and desktop widths, keyboard use, focus, labels, reduced motion and contrast.
- Run the full suite and compare each page with the design.

## Stage 9: Admin management (separate milestone, required before launch)
Products, variants, stock, categories, banners, sales and orders. It gets its own plan and approval, adds new admin permissions, and follows the existing route protection. It can start after stage 6.

## Before launch
Admin management, real email, queue worker and scheduler, HTTPS, real product photos and page text, and a decision on search previews.

## Undoing a stage
Each stage can be reverted in Git. New tables are removed with that stage's own migration rollback, which deletes their data, so this is for development only.

## Needed from you
1. **Before starting:** may I update Carbon from 3.16.1 to 3.17.0 for its two security advisories? *Recommended: yes, in stage 1.*
2. **Before stage 2:** exported Figma images, or start with placeholders? *Recommended: placeholders until the images arrive.*
3. **Before stage 2:** may demo products show sample ratings in development, with stars hidden for products that have none? *Recommended: yes.*
4. **Before stage 6:** delivery fee, order amount for free delivery, and whether prices include tax.
5. **Before stage 8:** contact email, real About text, and the Privacy, Terms and FAQ text.
