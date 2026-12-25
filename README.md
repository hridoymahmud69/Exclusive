# Exclusive

An ecommerce application built with Laravel 13, Inertia 3, Vue 3 (JavaScript only), Tailwind 4 and shadcn-vue. The design decisions are in [planning/PROJECT_FOUNDATION_PLAN.md](planning/PROJECT_FOUNDATION_PLAN.md).

## Setup

Needs PHP 8.4 or newer, MySQL 8.4 and Node 22 or newer. Create the databases `exclusive`, `exclusive_test` and `exclusive_e2e`, then:

```sh
composer install
npm install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
composer dev
```

## First super-admin

Set `SUPER_ADMIN_NAME`, `SUPER_ADMIN_EMAIL` and `SUPER_ADMIN_PASSWORD` in `.env` (any 8 characters when `APP_ENV=local`; elsewhere 12 or more, with upper and lower case and a number), then run:

```sh
php artisan db:seed --class=SuperAdminSeeder
```

Remove the password from `.env` afterwards. Later administrators are added at `/admin/admins` and set their own password by email.

## Roles and permissions

Edit `app/Enums/AdminPermission.php` and `app/Enums/AdminRole.php`, then run `php artisan db:seed --class=RolesAndPermissionsSeeder`. Run it on every deploy too. It makes the database match the enums, so permission changes made by hand are overwritten.

Every admin route needs `auth:admin` before `permission:<name>,admin`.

## Checks

```sh
php artisan test         # Pest, on exclusive_test
npm run build && npm run test:browser   # Playwright, on exclusive_e2e
npm run check:js-only    # fails on any TypeScript
vendor/bin/pint --test
```

The browser suite wipes `exclusive_e2e` on every run. Install its browser once with `npx playwright install chromium`.

Folders under `resources/js/Pages`, `Components` and `Composables` are PascalCase, except `Components/ui`. That one belongs to shadcn-vue and keeps its lowercase names; add to it with `npx shadcn-vue@latest add <name>`.
