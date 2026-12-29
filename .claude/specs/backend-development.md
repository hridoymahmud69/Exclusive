# Backend Development

How backend code is written in this project. Approved 2026-12-29. Checked against Laravel 13.49, PHP 8.5, Inertia 3, Spatie Permission 8.6 and Pest 5.5.

**Status of each rule**
- `[Existing]`: already how the project works
- `[Approved]`: a new standard. Applies to new code; if it needs setup, it is also listed under [Known gaps](#known-gaps)
- `[Planned]`: a requirement of a feature that is not built yet. The feature plan holds the details

**This document is not permission to refactor.** Existing code that differs stays as it is until the user approves a change. The same goes for every item under Known gaps.

## 1. Purpose and precedence

**W1. Scope** `[Approved]`. Laravel code, database, tests and backend security. Shop appearance is covered by `storefront-design-system.md`.

**W2. Who decides what** `[Approved]`
- `CLAUDE.md`: project-wide rules. They are not repeated here; read them too.
- Approved feature plans in `planning/`: what a feature does.
- This document: how backend code is written.
- Existing code: evidence of current behaviour, which must be preserved, but not a standard by itself.

**W3. Conflicts and changes** `[Approved]`. Report conflicts between these sources before writing the affected code, and wait. Get approval before breaking or destructive changes, new packages, and changes to this document.

## 2. Structure and business logic

**A1. Controllers** `[Approved]`. A controller method handles HTTP: authorize, take validated input, run the operation, choose the response. Simple logic, such as saving one form, stays in the controller. Rules about a single model's own data can live in that model.

**A2. When to extract** `[Approved]`. Move an operation to its own class only when at least one is true:
- It is used in more than one place (controller, command, job, listener).
- It has several steps that must succeed or fail together, and no longer reads clearly inside a controller.
- It talks to an outside system, such as a payment or courier service.

Length alone is not a reason: try a private method first. No Repository classes, no interface with a single implementation, and no class that only forwards a call.

**A3. Which kind of class** `[Approved]`

| Class | Use for | Example |
|---|---|---|
| `app/Actions/<Area>/` | One business operation, with one public `handle()` method | `Storefront/PlaceOrder` |
| `app/Services/` | Several related operations around one outside system | `CourierService` |
| `app/Support/` | Small shared rules and helpers `[Existing]` | `GuardSession`, `AdminAuthority` |

Actions and services receive validated values and models, never the `Request`. They do not return responses or redirects.

**A4. Style** `[Existing]`. Typed parameters and return types, constructor or method injection, enums for fixed choices, early returns. Comments explain why, not what. Pint's default Laravel style.

## 3. Database and models

**D1. Migrations** `[Approved]`. Only add new migrations; never edit one that has been committed. Each has a working `down()`. Never run destructive database commands on `exclusive`.

**D2. Integrity** `[Approved]`. The database enforces what must always be true: foreign keys with a deliberate delete rule, unique keys, `NOT NULL` by default, unsigned amounts and quantities. Index the columns used to filter, join and sort. MySQL runs in strict mode `[Existing]`.

**D3. Mass assignment** `[Existing]`. Use the `#[Fillable]` and `#[Hidden]` attributes, as in `User`. Fields that decide access, ownership, status or money are not fillable; set them explicitly. Never pass `$request->all()` to a model.

**D4. Models** `[Existing]`. Use `casts()` with enums and dates, typed relationships, and `scope...` methods for repeated conditions.

**D5. Strict models** `[Approved]`. `Model::shouldBeStrict(! app()->isProduction())` in `AppServiceProvider`. It turns on three protections:

| Protection | What it catches | Local, testing and e2e | Production |
|---|---|---|---|
| `preventLazyLoading` | A relationship loaded row by row in a list | Exception | Loads as normal |
| `preventSilentlyDiscardingAttributes` | Filling a field that is not fillable | Exception | Field is ignored |
| `preventAccessingMissingAttributes` | Reading a column the query did not select | Exception | Returns null |

Production stays off so that a missed case does not break a page for a customer. Fix a violation at its cause, with `with()`, the right columns or explicit assignment; do not switch the protection off.

**D6. Dates and money**. Dates are stored in UTC `[Existing]` and shown in Dhaka time `[Planned]`. Money is a whole number of paisa, never a float `[Planned]`.

## 4. Routes, controllers and validation

**H1. Routes** `[Existing]`. Files, prefixes and names follow `CLAUDE.md`. Every route has a name. Bind models in the route and limit the lookup when only some records are allowed, as `Route::bind('admin', ...)` does.

**H2. Form Requests** `[Existing]`. One per form, in the matching area folder, with array rules. Use only `validated()` or `safe()->only([...])`. A single password check may stay in the controller. `authorize()` checks the policy when the action depends on a record.

**H3. Limits on input** `[Approved]`. Strings have a `max`, numbers a range, choices `Rule::enum` or `Rule::in`, and ids must belong to something the user may use. Sort columns and filters come from a fixed list.

**H4. Live validation** `[Existing]`. Form routes use `HandlePrecognitiveRequests`. A validation-only request must never write data, send email or use up a token.

**H5. Responses** `[Existing]`. After a write, redirect with `->with('status', ...)` or `->with('error', ...)`. A business rule that belongs to a field throws `ValidationException::withMessages()`.

## 5. Login and authorization

**G1. Guards** `[Existing]`. Follow the Authentication and Roles sections of `CLAUDE.md`. Always name the guard, never replace the `typed-eloquent` provider, and end logins with `GuardSession::end()`.

**G2. Every route is protected on the server** `[Existing]`. Admin: `auth:admin`, `auth.session`, `permission:<name>,admin`. Customer: `auth:web`, `auth.session`, plus `verified` where needed.

**G3. Customer data** `[Approved]`. Load it through its owner, such as `$request->user('web')->orders()`, and add a policy when a single record is opened. Another customer's record returns 404, so its existence is not revealed.

**G4. Account discovery** `[Existing]`. Login and password forms give the same answer whether or not an account exists.

## 6. Security

**X1. Output and queries** `[Approved]`. No `v-html` or `{!! !!}` with user content. Raw SQL only with bindings, never with user input joined into the text.

**X2. Secrets** `[Existing]`. Only in `.env`, read through `config()`. Never call `env()` outside `config/`. Never log passwords, tokens or full request bodies.

**X3. Rate limits** `[Existing]`. Public forms that send email, create accounts or check passwords use `throttle:auth-forms` or a named limiter of their own, defined in `AppServiceProvider`.

**X4. Login limits**

| Limit | Counts | Threshold | Status |
|---|---|---|---|
| Email and IP address, per guard | Failed logins | 5 per minute | `[Existing]` |
| IP address, customers | Failed logins | 60 per 10 minutes | `[Approved]` |
| IP address, administrators | Failed logins | 20 per 10 minutes | `[Approved]` |

The IP limit catches one address trying many accounts. The customer limit is high because offices and mobile networks put many people behind one address. For that reason:
- Count only failures. Successful logins and live validation never count.
- A successful login does not clear the IP counter; otherwise an attacker could reset it with their own account.
- Use the existing "too many attempts" message and fire `Lockout`, so the numbers can be adjusted from real use.
- Behind a proxy or load balancer, set trusted proxies first. Without that, all visitors share one address.

**X5. Security headers** `[Approved]`. One middleware for every HTML response, including error pages:

| Header | Value |
|---|---|
| `X-Content-Type-Options` | `nosniff` |
| `X-Frame-Options` | `DENY` |
| `Referrer-Policy` | `strict-origin-when-cross-origin` |
| `Permissions-Policy` | `camera=(), microphone=(), geolocation=()` |
| `Strict-Transport-Security` | Production over HTTPS only. Start with `max-age=86400`, then one year once stable |

**X6. Content Security Policy** `[Approved]`. Start with `Content-Security-Policy-Report-Only`, which blocks nothing:

```
default-src 'self'; script-src 'self' 'nonce-{nonce}'; style-src 'self' 'unsafe-inline';
img-src 'self' data:; font-src 'self'; connect-src 'self'; object-src 'none';
base-uri 'self'; form-action 'self'
```

- Create the nonce with `Vite::useCspNonce()` and pass it to Ziggy as the second argument of `@routes`, whose script is inline.
- Inline styles are allowed because charts, the sidebar and toasts use style attributes.
- `frame-ancestors` does nothing in report-only mode. Add `frame-ancestors 'none'` when enforcing.

Testing before enforcement:
1. Use built files (`npm run build`). The Vite development server uses another address and would report false problems.
2. In Playwright, collect `securitypolicyviolation` events on every shop and admin page, including menus, charts, toasts and form errors. Expect none.
3. Run report-only in production for at least two weeks, checking the browser console on the main pages. A reporting address is optional and needs its own approval.
4. Enforce only with the user's approval, and keep the Playwright check.

**X7. Uploads** `[Approved]`. None exist yet. When added: check type and size, allow only JPEG, PNG and WebP images, generate the file name, and never use the name sent by the browser.

**X8. Dependencies** `[Approved]`. Run `composer audit` and `npm audit --omit=dev` before a release and in CI. Report findings; update packages only with approval.

## 7. Transactions, emails and jobs

**J1. Transactions** `[Existing]`. Wrap changes to several tables in `DB::transaction()`. Lock rows with `lockForUpdate()` when the decision depends on their current value, always in the same order. Send nothing to outside systems inside.

**J2. Repeated requests** `[Approved]`. Actions with real consequences must be safe when submitted twice, enforced by a unique key and not only by a disabled button.

**J3. New emails** `[Approved]`. Once a queue worker is confirmed to be running in that environment, new notifications are queued. Until then, send them directly after the transaction, as now. A queued one:
- implements `ShouldQueueAfterCommit`, so it is only sent once the data is saved. The queue config has `after_commit` off, so this must be on the class.
- uses `Queueable`, `#[Tries(3)]`, `#[Timeout(30)]` and a `backoff()` of 60, 300 and 900 seconds. The timeout stays below the queue's `retry_after` of 90 seconds.
- also implements `ShouldBeEncrypted` if it carries a password link or other secret, because jobs are stored in the database.

**J4. When a job fails** `[Approved]`. The saved data stays; an email failure never undoes an order or account. After the last try, Laravel stores the job in `failed_jobs`. Check with `php artisan queue:failed`, fix the cause, then `php artisan queue:retry <id>`. Do not retry an expired password link; send a new one. Jobs may run twice, so sending twice must be harmless.

**J5. Existing emails** `[Existing]`. Verification, password reset and administrator invitations are sent during the request. Leave them until the user approves moving them.

## 8. Errors and logging

**E1. Error pages** `[Existing]`. `bootstrap/app.php` shows the `Error` page for 403, 404, 500 and 503, and returns expired forms with a message. Do not catch an exception only to hide it.

**E2. Expected and unexpected** `[Approved]`. Expected problems become validation errors or messages. Unexpected ones are left to Laravel, or passed to `report()` if the page can still work. Users never see technical details.

**E3. Logging** `[Approved]`. Log ids and context, not personal data: `Log::warning('Cart merge failed', ['cart_id' => $cart->id])`.

## 9. Inertia data

**I1. Page data** `[Existing]`. List every field by name; never send a model or a config file. Convert rows with `through()` on a paginator, and share the field list in a private `present()` method when two pages need it.

**I2. Shared data** `[Existing]`. Added in `HandleInertiaRequests` only when nearly every page needs it. Use closures, keep it small and never run a query for the other area.

**I3. Heavy data** `[Approved]`. Use partial reloads for lists that change in place, and deferred props for slow extras. Do not add either without a real need.

## 10. Performance

**Q1. Queries** `[Approved]`. Load relationships up front with `with()`. Select needed columns on large lists. Paginate every list that can grow `[Existing]`. Count and sum in SQL, not PHP.

**Q2. Query-count tests** `[Approved]`. Main list pages have a test that fails when the number of queries grows with the number of rows.

**Q3. Caching** `[Approved]`. Only after measuring a slow query, with a clear rule for when it is refreshed. Never cache prices, stock or permissions in our own code.

## 11. Tests and code quality

**T1. Pest** `[Existing]`. Feature tests on MySQL, named by behaviour (`it('refuses ...')`), using factories and the `admin()`, `loginAs()` and `nextRequest()` helpers. Unit tests only for logic without a database.

**T2. What to cover** `[Approved]`. For each change: the normal case, invalid input, a guest, the wrong guard, a missing permission, and another user's record. Add a test for each database constraint and each email that must or must not be sent. Do not weaken an existing test to make a change pass.

**T3. Checks** `[Existing]`. The list in `CLAUDE.md`, before saying work is done. Pest tests share one database, so never run two Pest processes at once.

**T4. Larastan** `[Approved]`. When introduced: development dependency only, level 5, covering `app`, with existing findings in a baseline file so only new code is held to it. Run separately from the test commands at first; add it to the `CLAUDE.md` list once it is clean. Raise the level only with approval.

**T5. GitHub Actions** `[Approved]`. On pull requests and pushes to `main`, as separate jobs:
- **Quality:** Pint, Larastan, no-TypeScript check, build, `composer audit`, `npm audit --omit=dev`
- **Pest:** PHP 8.5 with a MySQL 8.4 service and `exclusive_test`
- **Browser:** Playwright with `exclusive_e2e`

Start as information only, not required for merging. Make jobs required once they have been stable. Audit findings warn but do not fail, because new advisories appear without any change of ours. CI never deploys, uses no production secrets, and does not change local commands.

## 12. Planned features

None of this is built. `planning/STOREFRONT_IMPLEMENTATION_PLAN.md` is the source; read the stage before starting it. The backend requirements that matter most:

| Feature | Must hold |
|---|---|
| Prices | One formula in `app/Support/Money`, rounded once per unit, formatted by the server |
| Products | Always at least one variant, created through one method in a transaction |
| Cart | Found by `CurrentCart`. Prices and stock are read fresh each time. Guest carts merge only for the `web` guard, and a failed merge never blocks login |
| Checkout | One order per checkout token, with the plan's locking order. Prices and stock are checked again inside the transaction |
| Orders | Address, prices and names are copied and never change. Orders survive account deletion |
| Addresses and orders | Only the owner can see them (G3) |

The plan says logic stays in controllers. Rule A2 is newer: placing an order and merging a cart qualify for Actions.

## Known gaps

Nothing here is implemented. Each needs its own approval. Remove a line when it is done.

| Gap | Rule | Note |
|---|---|---|
| Four advisories in three packages, found 2026-12-29 | X8 | `egulias/email-validator` (two, high), `league/commonmark` (medium), `nette/utils` (low). Do this first, and before real email is switched on |
| No IP-based login limit | X4 | Belongs in `LoginRequest::authenticate()` |
| No security headers or CSP | X5, X6 | |
| Strict models are off | D5 | The test "does not mass-assign type or is_active" relies on silent discarding and would need to expect an exception |
| Destructive commands are allowed in production | D1 | `DB::prohibitDestructiveCommands(app()->isProduction())` |
| Emails are sent during the request | J5 | If mail fails while adding an administrator, the account is saved but an error page appears |
| No page for "too many requests" (429) | E1 | |
| No Larastan or GitHub Actions | T4, T5 | |
| `laravel/breeze` is installed but unused | | `CLAUDE.md` forbids running its installer |

## Before launch

- `APP_ENV=production`, `APP_DEBUG=false`, HTTPS, `SESSION_SECURE_COOKIE=true` (not mentioned in `.env.example`)
- PHP's `expose_php` off, and trusted proxies set if there is a proxy
- Real email, a supervised queue worker restarted on every deploy, and the scheduler
- Database backups with a tested restore, and someone who sees errors and failed jobs
- `SUPER_ADMIN_PASSWORD` removed from the environment
- Admin management of products and orders, required by the storefront plan
