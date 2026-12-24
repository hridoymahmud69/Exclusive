# Exclusive: Project Foundation Plan

Scope: a tested foundation (stack, two guards, admin roles, layouts). Catalogue, cart, checkout and payments get their own plans. The folder is confirmed empty. Versions were checked on 2026-12-24.

## Decisions for you
1. **Precognition package.** `laravel-precognition-vue-inertia` is deprecated and only accepts Inertia 1 or 2. Inertia 3 has the same feature built in (`useForm().withPrecognition()`). Recommended: Inertia 3 without the package. Keeping the package means staying on Inertia 2.
2. **Icons.** `lucide-vue-next` is deprecated in favour of `@lucide/vue`, which shadcn-vue 2.9 uses. Recommended: `@lucide/vue`; the icons are the same.
3. **PHP.** Laravel 13 supports PHP 8.3 to 8.6. Laragon has 8.5.12; the latest is 8.6.1. Recommended: add 8.6.1 to Laragon alongside the existing versions, falling back to 8.5 if a dependency fails.
4. **One `User` model for both guards.** I followed your spec literally. A separate `Admin` model and table would isolate more strongly, so tell me now if "User" was a slip; changing later is costly.

**Outcome (2026-12-24):** all four recommendations were adopted, except that the project runs on PHP 8.5.12 for now. PHP 8.6.1 needs a newer Visual C++ runtime than this machine has.

## Stack
- Laravel 13.49, MySQL 8.4 (already in Laragon), Inertia 3, Vue 3.5, Vite 8, Tailwind 4.3, shadcn-vue 2.9, Spatie Permission 8.6, Pest 5.5, Playwright 1.66.
- Start from the plain `laravel/laravel` skeleton, because the official Vue starter kit is TypeScript.
- JavaScript only: `jsconfig.json`, `"typescript": false` in `components.json`, Ziggy for routes (Wayfinder generates TypeScript), and a check that fails on any project `.ts` file or `lang="ts"`.

## Authentication
- `users` gets a `type` column (`customer` or `admin`) and `is_active`. `type` is never mass-assignable, and registration always sets `customer`.
- Guards `web` and `admin` are both session-based, each with its own provider: `customers` and `admins`. Both load `User`, but each query is restricted by `type`, so a customer cannot log in or be restored through `admin`, or the reverse.
- An email belongs to one account. Staff who also shop need a second email.
- Each guard has its own login, logout, password-reset broker and token table, rate limits and redirects. I will write these controllers by hand, since Fortify is built around one guard.
- Both guards share one session cookie, so logging out of one must not destroy the other's login. Session IDs regenerate at login and logout.
- Customers get registration and email verification. Admins get no registration route; `/admin/*` requires `auth:admin` and an active account.

## Roles and permissions
- `User::guardName()` returns `admin`, and every role and permission is stored with `guard_name = admin`. Customers never receive roles.
- Checks alone do not prove which guard is logged in, so every admin route needs `auth:admin` first, then `permission:<name>,admin`.
- Starting roles: `super-admin`, `manager`, `support`. Permissions use names like `admins.create`; a seeder syncs them and can be rerun.
- `super-admin` passes checks through `Gate::before`, only for an active admin on the `admin` guard.
- Safeguards: only a super-admin grants `super-admin`, nobody can grant permissions they lack, and the last active super-admin cannot be removed or disabled.

## First super-admin
- `SuperAdminSeeder` reads name, email and password from environment variables through config. It has no defaults and stops if a value is missing or the password is weak.
- It does nothing if a super-admin exists, never prints the password, and is run explicitly rather than by `DatabaseSeeder`. Remove the password from the environment afterwards.
- Later admins are created in the panel by someone with `admins.create`, and set their own password through an emailed link.

## Build order after approval
1. Save this plan as `planning/PROJECT_FOUNDATION_PLAN.md`, then set up PHP, Laravel, Git and separate dev, test and browser-test MySQL databases.
2. Add Inertia, Vue, Tailwind, shadcn-vue, and separate storefront and admin layouts under `resources/js/Pages/{Storefront,Admin}`.
3. Build the user schema, scoped providers and customer authentication.
4. Build admin authentication, Spatie setup, seeders and admin management. Forms use Form Requests with Precognition.

## Verification
- Pest, on MySQL: guard isolation both ways, logout independence, reset-token separation, tampering with `type`, privilege escalation, last super-admin, and seeder reruns.
- Playwright (`@playwright/test`, in JavaScript): registration, both logins, live validation, creating an admin, and a restricted admin being refused.
- Done when both suites, Pint, the production build and the no-TypeScript check pass.
