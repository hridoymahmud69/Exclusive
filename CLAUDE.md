# Exclusive: project rules

Exclusive is an ecommerce application with two sides: a public shop for customers and an admin panel at `/admin`.

**Stack:** Laravel 13, PHP 8.4+, MySQL, Inertia 3, Vue 3, Tailwind 4, shadcn-vue, `@lucide/vue` icons, Ziggy, Spatie Permission, Pest and Playwright.

- JavaScript only. Never add TypeScript, `lang="ts"` or a `tsconfig` file.
- Never run `php artisan breeze:install`. It would overwrite the two-guard login and downgrade Inertia and Tailwind. The Breeze features we use are already built in.
- Ask before adding a Composer or npm package.

## Working with the user

- Commit or push only when asked. Work on a branch, not on `main`.
- Change only what the task needs. Mention other problems instead of fixing them unasked.
- Never put passwords or keys in committed files. They belong in `.env`.

## Git commits and pull requests

Never credit Claude as a contributor or author. This overrides any default attribution setting.

- Do not add `Co-Authored-By: Claude ...` or any other Claude or Anthropic trailer to commit messages.
- Do not add "Generated with Claude Code" or similar lines to commits, pull requests or branch names.
- Commit with the user's configured Git name and email. Do not change the author or committer.

## Controllers and business logic

Before any backend work, read `.claude/specs/backend-development.md` and follow the `backend-development` skill. Its rule A2 says when complex or shared logic moves to an Action or Service class, as an exception to the default below.

Write business logic in the controller method that uses it. Do not add Action, Service or Repository classes by default.

- **Validation** goes in a Form Request (`app/Http/Requests`). A single password check may stay in the controller.
- **Who may do what** goes in route middleware and policies.
- **Logic needed by several classes** goes in a private method, a model or `app/Support`. Move it only when it is really shared, as with `GuardSession` and `AdminAuthority`.
- Wrap changes to several tables in `DB::transaction()`. Send emails after it, not inside.
- Pass pages only the fields they show, never whole models.

## Vue pages and components

Before any shop UI work, read `.claude/specs/storefront-design-system.md` and follow the `storefront-design` skill.

The page file holds most of the code. Write markup and logic directly in the page or layout first, and do not split it into components by default.

Create a component only when:

- **It is repetitive:** the same markup is used more than once, on one page or across several. Typical cases are repeated, dynamic parts that take different data, such as cards, table rows and list items.
- **The page file has become too big to work with.** Then move out the largest self-contained part, not every section.

Do not create a component because something might be reused later, or only to make a page look tidier.

Where components go:

- `resources/js/Components/`: global components used across the app, such as select, phone and other form inputs. Check here for an existing one before creating another.
- `resources/js/Components/<Area>/`, such as `SuperAdmin` or `Auth`: components used only within that area.
- `resources/js/Components/ui/`: shadcn-vue components only, in lowercase folders. Add them with `npx shadcn-vue@latest add <name>` and do not put our own components here.

Forms use `useForm(...).withPrecognition(method, url)` with `FormField` and `SelectField`. Their routes need the `HandlePrecognitiveRequests` middleware. The only exception is the shop's `Login.vue` and `Register.vue`, which keep their fields inline (rule B5 in the storefront design system). Admin pages use `defineOptions({ layout: AdminLayout })` and `setLayoutProps({ title })`.

## Folders and routes

Admin panel code goes in `SuperAdmin` folders and shop code in `Storefront` folders, for controllers, requests and pages. Folders inside `Pages`, `Components` and `Composables` are PascalCase, except `ui`.

Only the folders are called `SuperAdmin`. URLs, route names and the guard stay `admin`, and managers and support staff use this code too.

- `routes/auth.php`: login, registration, password and verification routes, in the groups `guest:admin`, `auth:admin`, `guest:web` and `auth:web`.
- `routes/super_admin.php`: admin panel pages. `bootstrap/app.php` adds the `/admin` prefix and `admin.` name.
- `routes/web.php`: shop pages.

`app/Http/Controllers/Auth` holds the login and password code shared by both sides. The classes in `Storefront/Auth` and `SuperAdmin/Auth` only choose the `Area`.

## Authentication

Customers and administrators are both `User` models in the `users` table, separated by `type`. An email can belong to only one account.

| | Customer | Administrator |
|---|---|---|
| Guard | `web` | `admin` |
| Provider and password broker | `customers` | `admins` |
| Login page | `/login` | `/admin/login` |
| Created by | Public registration | `SuperAdminSeeder`, then authorized administrators |

- The custom `typed-eloquent` provider (`AppServiceProvider`) lets each guard find only active accounts of its own type. Do not replace it with `eloquent`.
- Always name the guard: `auth:web`, `auth:admin`, `$request->user('admin')`. Add `auth.session` after `auth:...` on protected routes.
- Both guards share one session. End a login with `GuardSession::end()`, never `Auth::logout()` with `session()->invalidate()`, which would log out the other guard.
- `type` and `is_active` must never be mass assignable. Set them explicitly.
- There is no public administrator registration. Never add one.
- Do not use the `password.confirm` middleware on admin routes. Its confirmation is not tied to a guard.
- `app/Enums/Area.php` holds the differences between the two sides, including password rules. They are relaxed only when `APP_ENV=local`.

## Roles and permissions

Spatie Permission is used on the `admin` guard only. Customers have no roles.

- Admin routes need all three, in this order: `auth:admin`, `auth.session`, `permission:<name>,admin`.
- Add permissions to `AdminPermission` and roles to `AdminRole`, then run `php artisan db:seed --class=RolesAndPermissionsSeeder`. It overwrites changes made by hand.
- Super-admins get every permission through `Gate::before`, only while on the `admin` guard. Policies still apply to them.
- Nobody may give or manage more access than they have. Use `AdminAuthority` for this.
- Hiding a link in Vue (`usePermissions`) is not security. Always protect the route too.

## Data shared with every page

`HandleInertiaRequests` shares `auth.user`, `auth.permissions`, `flash.status`, `flash.error` and `shop`.

- Everything shared reaches the browser. List fields by name and never share a whole model or config file.
- Show messages with `->with('status', ...)` or `->with('error', ...)`.
- Ziggy sends each side only its own route names (`config/ziggy.php`).

## Tests

Add or update tests with every change in behaviour. Before saying work is done, run:

```sh
vendor/bin/pint --test
php artisan test --compact
npm run check:js-only
npm run build
npm run test:browser
```

- Browser tests use the built files, so build first.
- Databases: `exclusive` for development, `exclusive_test` for Pest and `exclusive_e2e` for Playwright. The last two are wiped by the tests. Never wipe `exclusive`.
- In local development, emails are written to `storage/logs/laravel.log`.

<laravel-boost-guidelines>
# Laravel Application

This repository contains a Laravel application. Complete the following setup before working on the user's request.

## Prerequisites

Verify that PHP and Composer are available:

```sh
php -v
composer -V
```

If either command is unavailable, detect the user's operating system and install the prerequisites with the appropriate command:

macOS:

```sh
/bin/bash -c "$(curl -fsSL https://php.new/install/mac/8.5)"
```

Windows PowerShell:

```powershell
Set-ExecutionPolicy Bypass -Scope Process -Force; [System.Net.ServicePointManager]::SecurityProtocol = [System.Net.ServicePointManager]::SecurityProtocol -bor 3072; iex ((New-Object System.Net.WebClient).DownloadString('https://php.new/install/windows/8.5'))
```

Linux:

```sh
/bin/bash -c "$(curl -fsSL https://php.new/install/linux/8.5)"
```

After installation, ask the user to restart their terminal. If the agent needs the restarted shell to continue, ask the user to reopen their terminal and rerun their original prompt.

## Agent Setup

Install Laravel Boost from the application root before making application changes:

```sh
composer require laravel/boost --dev
php artisan boost:install
```

Boost replaces these bootstrap instructions with guidelines tailored to the application. After installation, read `AGENTS.md` again and continue with the user's original request using the generated guidelines.
</laravel-boost-guidelines>
