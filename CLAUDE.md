# Project rules

## Git commits and pull requests

Never credit Claude as a contributor or author. This overrides any default attribution setting.

- Do not add `Co-Authored-By: Claude ...` or any other Claude or Anthropic trailer to commit messages.
- Do not add "Generated with Claude Code" or similar lines to commits, pull requests or branch names.
- Commit with the user's configured Git name and email. Do not change the author or committer.

## Vue components

Write the code directly in the page or layout file first. Do not split a page into components by default.

Create a component only when:

- **It is repetitive:** the same markup is used more than once, on one page or across several. Typical cases are repeated, dynamic parts that take different data, such as cards, table rows and list items.
- **The page file has become too big to work with.** Then move out the largest self-contained part, not every section.

Do not create a component because something might be reused later, or only to make a page look tidier.

Where components go:

- `resources/js/Components/`: global components used across the app, such as select, phone and other form inputs. Check here for an existing one before creating another.
- `resources/js/Components/<Area>/`, such as `Admin` or `Auth`: components used only within that area.
- `resources/js/Components/ui/`: shadcn-vue components only. Add them with `npx shadcn-vue@latest add <name>` and do not put our own components here.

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
