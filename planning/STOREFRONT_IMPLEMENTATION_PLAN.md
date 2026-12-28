# Exclusive: Storefront Implementation Plan

Status: approved 2026-12-28. Stage 1 is built and waiting for review; stages 2 to 9 have not started. Branch: `feature/storefront`. Prepared 2026-12-28. Open decisions are listed at the end.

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
6. Delivery fee, free-delivery amount and tax are undecided (D4): blocks stage 6 only.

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
6. Restyle the login pages. Log In and Sign Up hold all their own markup and use no components except the layout. The password and verification pages reuse the shared forms as they are, inside `AuthPage`.
7. `Navbar` and `Footer` are components in `Components/Storefront`; the layout only places them around the page.
8. Update browser tests for the new account menu.

**Tests:** the shop body class is missing on admin pages; unknown shop and admin URLs return 404 and render; login and registration behave as before. Compare admin login and dashboard screenshots before and after.

## Stage 2: Catalogue data
**Tables** (columns, keys and indexes are in "Database constraints and indexes")
- `categories`, `products`, `product_images`, `product_variants`, `flash_sales`, `flash_sale_product`, `banners`.

**Other rules**
- Dates are stored in UTC and shown in Dhaka time.
- `CatalogSeeder` holds demo data, runs only when called, and refuses to run in production. `BrowserTestSeeder` gets a small fixed catalogue.
- Migrations only add tables. `exclusive` is migrated forward and never wiped.

### Money and rounding
1. **Storage:** every amount is a whole number of paisa (Tk 1 = 100 paisa) in an unsigned `BIGINT`. No floats or decimals, in PHP, JavaScript, config or the database.
2. **List price:** the variant's own price if set, otherwise the product's price.
3. **Discount:** a whole percent from 1 to 99. An active flash sale replaces the product discount; they never add up. If two flash sales overlap, the higher percent wins.
4. **Rounding happens once, on the unit price,** to the nearest whole taka, with half a taka rounded up:
   `unit = intdiv(list * (100 - percent) + 5000, 10000) * 100`, and never below Tk 1.
   Example: Tk 199 less 35% is Tk 129.35, so the unit price is Tk 129 (12,900 paisa). Without a discount, the list price is used unchanged.
5. **Everything after that is exact:** line total = unit price x quantity; subtotal = sum of line totals; total = subtotal + delivery + added tax. Lines and subtotals are never rounded again.
6. **Delivery** is a fixed paisa amount. Free delivery compares the discounted subtotal with the limit, and reaching it exactly counts.
7. **Tax** depends on decision D4. If prices include tax, the total doesn't change and the included part is shown as `intdiv(subtotal * rate + intdiv(10000 + rate, 2), 10000 + rate)`. If tax is added, it is `intdiv(subtotal * rate + 5000, 10000)`. The rate is in hundredths of a percent, so 15% is 1500. Tax is rounded once per order, to the nearest paisa.
8. **One source:** `app/Support/Money` holds the formula and the "Tk 1,200" format (paisa shown only when not zero). Product pages, cart, checkout, orders and emails all use it. The browser shows amounts from the server and never calculates one that is saved.
9. **Lists:** price filters and sorting repeat the formula in SQL with whole-number `DIV`. A test compares the SQL and PHP results over many prices and percents.
10. Each request reads the clock once, so a sale cannot end halfway through a calculation.

### Every product has at least one variant
MySQL cannot require a child row, so the rule is enforced in layers:
1. **Products without options** get one default variant: colour and size are empty text, with its own SKU and stock. Cart, stock and order code therefore never need a special case.
2. **One way to create products:** `Product::createWithVariants()` saves the product and its variants in one transaction and refuses an empty list. Seeders, factories and the later admin panel all use it.
3. **Consistent options:** a default variant must be the only one. Otherwise every variant of a product uses the same options: colour, size or both. The same method checks this.
4. **Publishing:** products start unpublished. `Product::publish()` refuses a product without an active variant.
5. **Removing:** the model refuses to delete or deactivate the last active variant of a published product. Unpublish the product first. Variants that were ever ordered are deactivated, not deleted.
6. **Safety net:** shop queries show only published products that have an active variant. If a direct database change breaks the rule, the product disappears instead of causing an error.
7. **Product page:** a default variant is selected automatically and no colour or size choice is shown.

**Tests:** rounding at exact halves, 1% and 99%, the Tk 1 minimum, SQL and PHP agreement, flash sale replacing a product discount, sale start and end; empty variant list refused and rolled back, default variant, mixed options refused, last variant protected, duplicate variants refused, product without variants hidden.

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
**Tables:** `carts`, `cart_items`, `wishlist_items`, all deleted with the user.

**Behaviour**
- `app/Support/CurrentCart` finds the cart from the `web` user or a random token in an encrypted 30-day cookie. It creates one only when an item is added.
- Routes: view cart, add item, update quantities, remove item, dismiss notices, and `POST /cart/checkout`. Cart routes use `auth.session`, which lets guests through, and a rate limit.
- The cart does not reserve stock. Prices and stock are read from the database each time it is shown.
- The wishlist needs a login. A guest who taps the heart goes to login and then back.
- A daily scheduled task deletes guest carts untouched for 30 days.

### Merging a guest cart
`MergeGuestCart` listens for Laravel's `Login` event and stops unless the guard is `web`. In one transaction it locks both carts in ID order and handles each guest item:
1. **Same variant in both carts:** quantities are added together.
2. **Limit:** the result is the smallest of the combined quantity, the stock, and the maximum per item (D5).
3. **Out of stock or no longer sold:** a guest item is not moved. An item already in the customer's cart stays, marked "Unavailable", and must be removed before checkout.
4. The newer `checkout_requested_at` is kept, the checkout token is cleared, the guest cart is deleted and the cookie is forgotten.

Example: the customer has 3, the guest cart has 4 and stock is 5. The cart ends with 5, and the notice says "AK-900 Wired Keyboard: 7 requested, 5 available. We changed the quantity to 5."

**Telling the customer**
- Each change is saved on the cart as a notice: product, option, requested quantity, kept quantity and reason. A flash message would be lost between registration, verification and login; the database is not.
- The shared `cart` value says whether notices exist, so every shop page shows a "Your cart was changed" link. The cart and checkout pages list the details.
- Notices stay until the customer dismisses them or places the order. Later merges add to them.

**If the merge fails,** the error is logged and login still succeeds. The guest cart and cookie are left as they were, and `CurrentCart` retries on the next shop page. Running the merge twice changes nothing.

**Counts in the header**
- `HandleInertiaRequests` adds `cart` and `wishlist` counts as functions, on shop requests only.
- Add To Cart asks for `cart`, `flash` and changed page data only. The layout reloads the counts after Back or Forward, because Inertia restores the old page from history.

**Tests:** guest cart, merge below, at and above stock, maximum per item, out-of-stock and inactive items, notice shown after registration and verification, notice dismissed, repeated login, failed merge does not block login, admin login never merges, a second customer on the same browser sees nothing from the first, admin pages have no `cart` value and run no cart query, counts after add, remove, error and Back.

## Stage 5: Account and addresses
- `addresses`: user, name, phone, company, street, apartment, city, district, postcode, default. Deleted with the user. Index (user). Saving a default address clears the old one in the same transaction, with the user row locked.
- `/account` moves from a plain page route to `AccountController`. Its URL, name, heading and middleware stay exactly as they are (see below).
- Account side menu: profile, address book, orders, cancellations, wishlist. Links to unfinished pages appear when those pages exist.
- Restyle `Profile.vue`. Its routes, fields and controller stay unchanged.
- `AddressPolicy`, plus queries limited to the owner.

### How `/account` is protected
**There is no conflict.** The route already uses `auth:web`, `auth.session`, `verified`, in that order, so only verified customers reach it today. Nothing is added, removed or reordered; only the code that answers the request changes.

1. **Guest:** `auth:web` redirects to `/login`. After login, the existing code returns to `/account`.
2. **Password changed elsewhere:** `auth.session` ends that login and redirects to `/login`.
3. **Logged in, not verified:** `verified` redirects to `/verify-email`. The new controller never runs, so the checkout intent is untouched.
4. **Verified, no valid checkout intent:** the account page shows, as today.
5. **Verified, valid checkout intent:** one redirect to `/checkout`. This is the only new behaviour, and it happens after all existing checks.

`/checkout` uses the same three middleware. `/profile` keeps `auth:web` and `auth.session` only, so unverified customers can still correct their email. Login, registration and verification controllers and their redirects do not change: verification still goes to `/account`. Existing tests for these redirects must pass unedited.

**Tests:** create, edit, delete, one default address, no access to another customer's address, each `/account` case above, existing profile and login tests.

## Stage 6: Checkout and orders
Needs stages 4 and 5, and decisions D4 to D7.

**Tables:** `orders`, `order_items`, `order_status_changes`.

### Checkout intent
1. "Proceed to checkout" sends `POST /cart/checkout`, open to guests. With items in the cart, it saves `checkout_requested_at` on the cart and redirects to `/checkout`.
2. Guests go to login or registration through the existing flow, and the merge moves the timestamp to the customer's cart.
3. After verification, the existing code redirects to `/account`, unchanged.
4. `/account` checks the cart in the database. If it has items and the timestamp is under 24 hours old, it clears the timestamp and redirects to `/checkout`, keeping the "verified" message.
5. If the timestamp is expired or the cart is empty, it clears the timestamp and shows the account page.
6. Clearing is a single conditional update, so of two simultaneous requests only one redirects. Inertia prefetch requests never consume it.
7. Opening `/checkout` also clears it, so a customer who later visits their account is not sent back.

### Delivery address copied to the order
Saved as plain columns on `orders`, with no link to the address book:
- **Contact:** `customer_name`, `customer_email`, `customer_phone` (stored as `+8801XXXXXXXXX`)
- **Address:** `shipping_name`, `shipping_phone`, `shipping_company` (optional), `shipping_street`, `shipping_apartment` (optional), `shipping_city`, `shipping_district` (D6), `shipping_postcode` (optional), `shipping_country` (`BD`)
- **Note:** `delivery_note` (optional, up to 500 characters)

`customer_*` is the account holder and `shipping_*` is the person receiving the order; they may be the same. Cash on delivery needs no separate billing address, so the form is headed "Delivery details".

**Immutable:** after creation, the `Order` model refuses changes to the number, token, contact, address, currency and amounts. Only status, payment status and their dates can change, and the database may set `user_id` to null. `OrderItem` refuses every update and delete. Editing or deleting a saved address, profile or product never changes an order. A wrong address is fixed by cancelling and ordering again while the order is pending.

### Checkout token (prevents double orders)
- **Purpose:** it makes one checkout produce at most one order. It is not a login or CSRF check; both still apply, and tokens only work for the customer who owns the cart.
- **Creation:** the server makes a random UUID the first time `/checkout` is opened with a filled cart. It is saved on the cart with a 24-hour expiry, so reloads, other tabs and other browsers get the same token.
- **Rotation:** any change to the cart's items, including a merge, clears it. The next `/checkout` visit makes a new one. An expired token is replaced in the same way.
- **After an order:** the token moves to `orders.checkout_token`, which is unique and kept permanently, and is cleared from the cart.

**Placing an order, in one transaction, in this order**
1. Lock the customer's cart row. This comes first, so a second submit waits here and then sees the finished first order.
2. Look for this customer's order with the submitted token. If found, show that order and change nothing.
3. If the token is not the cart's current one, or has expired, stop: "Your cart changed. Please check it and try again."
4. Lock the variants in ID order. Check that each item is active and in stock.
5. Recalculate all amounts. If the total differs from the one the customer saw, stop and show the new total.
6. Create the order, items and first status entry, reduce stock, empty the cart, and clear the token and notices.
7. After the transaction, queue the confirmation email, only for a newly created order.

**What happens when**
- **Double click or two tabs:** one order; both show its confirmation.
- **Connection lost after submitting:** sending again returns the existing order, even days later.
- **Stock or price problem:** nothing is saved and the customer can try again. The token stays valid until the cart is changed.
- **Back button after ordering, then submit:** shows the existing order.
- **Same items ordered again on purpose:** adding them to the cart gives a new token, so a new order is allowed.
- **Deadlock:** the transaction is retried up to three times. The unique key on `orders.checkout_token` is the final safeguard.
- **Live validation requests:** never create, use or change a token.

**Other rules**
- `StoreOrderRequest` validates contact, address and Bangladeshi phone number. The customer can use a saved address or save a new one.
- Confirmation and order details share one page and `OrderPolicy`.
- Delivery and tax values live in `config/shop.php`, in paisa. Payment choice uses the shadcn-vue `radio-group`.

**Checkout intent tests**
- Same browser: guest cart, checkout, register, verify, account, then `/checkout`.
- Another browser: verify in a second browser, log in there, and reach `/checkout`; also verify in the second browser, then open `/account` in the first.
- Expired: after 24 hours the account page shows and the timestamp is cleared.
- Empty cart: the account page shows and the timestamp is cleared.
- Repeated redirects: the second `/account` visit stays there; so does a visit after opening `/checkout`; a prefetch does not consume the intent.
- An unverified customer keeps the intent until verified.

**Order tests:** totals match product page and cart; two customers and one last item; two truly simultaneous submits (two processes, not one test transaction); resubmit after success; token reused after a cart change, after expiry and by another customer; price change; inactive product; another customer's order refused; address, profile and product edits leave the order unchanged; order kept after account deletion; no email when the order fails.

## Database constraints and indexes
MySQL runs in strict mode, so a negative value in an unsigned column is refused. Laravel has no method for `CHECK` rules, so migrations add them with plain SQL. MySQL does not allow a `CHECK` on a column whose foreign key uses `SET NULL`, so none is placed there.

**`products`**
- Unique `slug`; category required, and a category with products cannot be deleted
- Check: price above 0; discount empty or 1 to 99
- Indexes: (category, published, published date), (published, published date)

**`product_variants`**
- Product required, deleted with it; unique `sku`
- Unique (product, colour, size). Colour and size are never null, because MySQL would allow duplicates with null. Names ignore upper and lower case, so "Red" and "red" count as one.
- Check: own price empty or above 0; stock is unsigned
- Index: (product, active, stock)

**`flash_sale_product`:** primary key (sale, product), index (product), check percent 1 to 99. **`flash_sales`:** check end after start, index (start, end).

**`carts`**
- `user_id`: optional, unique, deleted with the user, so a customer has one cart
- `guest_token`: optional, unique
- Check: exactly one of the two is set
- `checkout_token`: optional, unique, with `checkout_token_expires_at`; `checkout_requested_at`; `notices` (JSON)
- Index: (`updated_at`) for the clean-up task. Item changes update the cart's date.

**`cart_items`**
- Cart required, deleted with it; variant required, deleted with it
- Unique (cart, variant), which also serves cart lookups; index (variant)
- Check: quantity at least 1. No price is stored, so an old one can never be charged.

**`wishlist_items`:** unique (user, product), index (product), deleted with either.

**`orders`**
- `user_id`: optional, set to null when the account is deleted
- Unique `number` (random, so it does not reveal sales volume); unique, required `checkout_token`
- Currency `BDT`; amounts are unsigned
- Check: total = subtotal + delivery + added tax
- Indexes: (user, placed date) for history, (status, placed date) for best sellers and the later admin list

**`order_items`**
- Order required, and an order with items cannot be deleted
- `product_id` and `variant_id`: optional, set to null if deleted; the copied name, SKU, colour and size remain
- Stores list price, discount percent, unit price, quantity and line total
- Unique (order, variant); index (product) for best sellers
- Check: quantity at least 1; line total = unit price x quantity

**`order_status_changes`:** order required, index (order, date), optional user set to null when deleted.

**Tests:** each unique key and check is tested with a bad row, along with the result of deleting a user, product and variant.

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

## Decisions needed from you
Approving the plan accepts every recommendation. Items marked **answer needed** have no safe default.

**Before stage 1**
- **D1. Carbon update:** 3.16.1 to 3.17.0, for two security advisories. *Recommended: yes.*

**Before stage 2**
- **D2. Rounding:** discounted unit prices round to the nearest whole taka, half up. *Recommended: yes. The alternative is exact paisa, such as Tk 129.35.*
- **D3. Demo content:** placeholder images until the Figma exports arrive, and sample ratings in development only, with stars hidden for products that have none. *Recommended: yes.*

**Before stage 4**
- **D5. Maximum per item in one cart.** *Recommended: 10.*

**Before stage 6**
- **D4. Delivery and tax: answer needed.** The delivery fee (one fee, or different inside and outside Dhaka), the order amount for free delivery, and whether prices include tax, with the rate.
- **D6. District and postcode:** the design has neither. *Recommended: a required district list, because couriers and any Dhaka-based fee need it, and an optional postcode.*
- **D7. Orders after account deletion:** orders keep the customer's name, phone and address. *Recommended: keep them for business records and say so in the Privacy page. How long to keep them is a legal question for you to confirm before launch.*

**Before stage 8**
- **D8. Content: answer needed.** Contact email, real About text, and the Privacy, Terms and FAQ text.
