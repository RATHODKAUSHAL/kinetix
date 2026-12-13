# 0003 — Laravel backend setup

| Field | Value |
|---|---|
| **Date** | 2026-12-04 |
| **Plan task** | Task 3: Set up the Laravel project |
| **Type** | setup |
| **Area** | backend |
| **Done by** | Developer (commands written by Claude) |
| **Status** | mostly done (see follow-ups) |
| **Commit / PR** | not committed yet |

## Summary
Created the Laravel API project in `kinetix-backend/` with Sanctum, Horizon, Pennant, DTO/OpenAPI packages and
the testing and static-analysis tools.

## Changes
- `kinetix-backend/`: new Laravel **13** project (PHP **8.3**).
- Packages (`composer.json`):

  | Package | Version | Purpose |
  |---|---|---|
  | `laravel/sanctum` | ^4.0 | API/SPA authentication (`php artisan install:api`) |
  | `laravel/horizon` | ^5.52 | Redis queue workers and dashboard |
  | `laravel/pennant` | ^1.28 | Feature flags |
  | `spatie/laravel-data` | ^4.23 | DTOs |
  | `brick/math` | ^1.0 | Exact decimal math for money/rates |
  | `dedoc/scramble` | ^0.13 | OpenAPI docs generated from code (`/docs/api`) |
  | `pestphp/pest` + `pest-plugin-laravel` (dev) | ^4.7 / ^4.1 | Tests (replaced PHPUnit as the runner) |
  | `larastan/larastan` (dev) | ^3.15 | Static analysis |
  | `laravel/pint` (dev) | ^1.27 | Code style |

- `phpstan.neon`: Larastan on `app/`, level 8.
- `phpunit.xml`: tests use `pgsql` and the `kinetix_testing` database (not SQLite).
- Migrations: users, cache, jobs, `personal_access_tokens` (Sanctum), `features` (Pennant).
- `routes/api.php`: created by `install:api`.
- `app/Providers/HorizonServiceProvider.php`: created by `horizon:install`.
- Frontend scaffolding (Vite, `resources/js`, `resources/css`) removed: Next.js is the frontend.

## Commands run
```bash
cd /var/www/Projects/Kinetix
composer create-project laravel/laravel kinetix-backend
cd kinetix-backend
# edited .env (database, Redis, mail)
php artisan migrate
php artisan install:api
composer require laravel/horizon laravel/pennant spatie/laravel-data brick/math dedoc/scramble
php artisan horizon:install
php artisan vendor:publish --provider="Laravel\Pennant\PennantServiceProvider"
php artisan migrate
composer remove --dev phpunit/phpunit
composer require --dev pestphp/pest pestphp/pest-plugin-laravel larastan/larastan --with-all-dependencies
./vendor/bin/pest --init
# created phpstan.neon, edited phpunit.xml
```

## Decisions
- Stayed on **PHP 8.3** for now. Laravel 13 supports it. The plan says 8.4+; upgrade later (also adds `bcmath`).
- Folder named `kinetix-backend/` instead of `backend/` from the plan.

## Problems and fixes
- The first `.env` pointed at the machine's local PostgreSQL 16 (port 5432) instead of Docker, and had duplicate
  `SESSION_DRIVER` / `CACHE_STORE` / `QUEUE_CONNECTION` keys. Fixed in entry 0005.

## Verification
- [x] `./vendor/bin/pest`: 2 tests passed.
- [x] `php artisan db:show`: PostgreSQL 17.12 on port 5433, user `kinetix_owner` (after entry 0005).

## Follow-ups
- [ ] Install Laravel Boost (`composer require laravel/boost --dev && php artisan boost:install`), as the
      backend's `CLAUDE.md` asks.
- [ ] Add `/api/health` readiness endpoint (planned in Task 4).
- [ ] Composer `setup` script still runs `npm install` / `npm run build`; remove those lines (Task 4).
- [ ] Octane (FrankenPHP) and Telescope not installed yet; Octane comes with performance work (Task 64).
- [ ] Separate `pgsql` (app role) and migration connections come in Task 15.
- [ ] Upgrade to PHP 8.4.
