<!--
Short, targeted instructions for AI coding agents working on this Laravel project.
Keep this file concise (20-50 lines) and reference concrete files and patterns.
-->

# Paelo-2024 — AI coding agent instructions

Make minimal, well-tested changes. Prefer small focused PRs that reviewers can easily run locally.

Key facts
- Framework: Laravel 11 (see `composer.json`). PHP ^8.2.
- Frontend: Vite + Tailwind + Bootstrap; JS under `resources/js`, assets in `public/assets` (see `package.json`).
- Tests: Pest/PHPUnit configured (`phpunit.xml`).

Big picture architecture
- MVC Laravel app. Server code lives in `app/` (Controllers, Models, Mail, Jobs, Services).
- Routes are split into per-area files in `routes/` and included from `routes/web.php`.
- Background processing uses Laravel Jobs in `app/Jobs` and queue config; tests run with `QUEUE_CONNECTION=sync`.
- PDFs and spreadsheets use `mpdf`, `phpoffice/phpspreadsheet`, and `barryvdh/laravel-dompdf` (see `composer.json`).

Developer workflows & common commands
- Install PHP deps: composer install
- Install JS deps: npm ci
- Frontend dev server: npm run dev
- Build frontend assets: npm run build
- Run migrations: php artisan migrate
- Run tests: vendor/bin/pest OR ./vendor/bin/phpunit (phpunit.xml sets testing env)

Project-specific conventions
- Routes: add new routes to the appropriate `routes/*.php` file (e.g. `routes/training.php`) instead of editing `web.php` directly.
- Localized routes often use a `{locale}` prefix — keep URL patterns consistent (see `routes/web.php`).
- Mail: mailer classes are under `app/Mail`. There is an in-repo preview route at `/mail/preview` for quick checks.
- Helpers and spreadsheet/PDF utilities live under `app/Helper` and `app/Services` — prefer reusing them.

Integration points & caution areas
- Email: uses Postmark package; do not change mailer settings without checking `config/mail.php`.
- Assets: Vite config is in `vite.config.js`. Modifying JS/CSS build steps requires updating `package.json` scripts.
- Database migrations affect CI and composer post-create scripts (composer.json runs migrations when creating). Split migration+code changes into separate PRs when possible.

Testing and CI hints
- `phpunit.xml` sets faster/testing-friendly env vars: `QUEUE_CONNECTION=sync`, `SESSION_DRIVER=array`, `MAIL_MAILER=array`.
- Add small Pest tests for behavior changes; prefer unit tests and one focused feature test for HTTP flow.

Concrete examples
- Add a controller-backed route: create controller in `app/Http/Controllers`, then add route in the appropriate `routes/*.php` file.
- Preview a mail: use the existing `mail/preview` route (defined in `routes/web.php`) which instantiates mail objects for local review.

When to open a PR
- For changes touching `composer.json`, `package.json`, migrations, or environment defaults, open a separate PR documenting setup steps.

If something is unclear
- Point to specific files or behaviors and I will read them and update these instructions.
