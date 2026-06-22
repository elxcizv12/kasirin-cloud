# AGENTS.md — Kasirin (apl-kasir-laravel-ui)

## Stack

Laravel 9 + PHP 8.0+ | Bootstrap 5 (CDN) | Vanilla JS | MySQL/MariaDB | Laravel Sanctum (API auth) | PHPUnit 9

## Commands

| Action | Command |
|--------|---------|
| Dev server | `php artisan serve` |
| Tests (all) | `php vendor/bin/phpunit` |
| Single test | `php vendor/bin/phpunit --filter TestName` |
| Lint (Laravel Pint) | `./vendor/bin/pint` (no npm lint script) |

## Architecture

- **Backend**: standard Laravel MVC. Routes in `routes/web.php` (no api routes used by the app).
- **Frontend**: server-rendered Blade templates at `resources/views/` with Bootstrap 5 (CDN). No SPA framework, no Vite/npm needed at runtime.
- **Styling**: `public/css/custom.css` + Bootstrap CSS CDN.
- **JS**: `public/js/custom.js` + Bootstrap JS CDN.
- **Auth**: Laravel UI (Bootstrap 5 scaffolding). Auth routes via `Auth::routes()`.

## Notable gotchas

- **No Vite/npm dependency** — styling is via CDN + local `public/` files. `resources/sass/` and `resources/js/` are unused.
- **Database name**: `.env` uses `DB_DATABASE=komputasisem6`, NOT `apl_kasir_laravel_ui` as README suggests.
- **Seeders are empty stubs** — `run()` methods contain nothing. No seed data exists.
- **Policies exist but are empty stubs** — authorization is not enforced.
- **Form request classes exist (`app/Http/Requests/`) but are NOT used** — controllers call `$request->validate()` inline instead.
- **No CI/CD** configured anywhere.
- **EditorConfig**: 4-space indent, LF line endings, UTF-8.
