# 0009 — Strict Eloquent, safe production commands, composer quality scripts

| Field | Value |
|---|---|
| **Date** | 2026-12-13 |
| **Plan task** | Task 3: Set up the Laravel project |
| **Type** | config |
| **Area** | backend |
| **Done by** | Claude |
| **Status** | done |
| **Commit / PR** | not committed yet |

## Summary
Eloquent is now strict outside production, and destructive database commands are blocked in production. Added the
composer scripts the plan asks for (`lint`, `analyse`, `test`), plus `format` and `check`, and fixed `composer test`,
which did not work with the local Composer 2.7.

## Changes
- `kinetix-backend/app/Providers/AppServiceProvider.php`: `configureDatabaseSafety()`:
  - `Model::shouldBeStrict(! production)`: throws on lazy loading (N+1), on assigning non-fillable attributes, and
    on reading attributes that were not selected.
  - `DB::prohibitDestructiveCommands(production)`: blocks `db:wipe`, `migrate:fresh`, `migrate:refresh`,
    `migrate:reset`, `migrate:rollback` in production.
- `kinetix-backend/composer.json` scripts (with descriptions, shown in `composer list`):
  - `lint` → `pint --test` (check only, fails on style issues; for CI)
  - `format` → `pint` (fixes style)
  - `analyse` → `phpstan analyse --memory-limit=1G` (Larastan level 8)
  - `test` → deletes `bootstrap/cache/config.php`, then `php artisan test`
  - `check` → `lint` + `analyse` + `test` (same as CI will run)
- `kinetix-backend/tests/Feature/DatabaseSafetyTest.php`: 3 tests (strict outside production; destructive commands
  allowed outside production; in production strictness is off and the commands are blocked).

## Commands run
```bash
cd kinetix-backend
php artisan make:test --pest DatabaseSafetyTest --no-interaction
vendor/bin/pint --dirty --format agent
composer check
php artisan config:cache && composer test -- --compact --filter=Health   # cache is cleared, args passed through
```

## Decisions
- Strict mode is off in production on purpose: there, a missed eager load should be slow, not a 500 error. Tests and
  local development catch it first.
- `composer test` clears cached config first: with a cached config, Laravel ignores `phpunit.xml` env values, and tests
  could run against the real `kinetix` database instead of `kinetix_testing`.

## Problems and fixes
- Problem: the skeleton's `test` script used `@php artisan config:clear --ansi @no_additional_args`; Composer 2.7.1
  (Ubuntu apt package, no `self-update`) passes `@no_additional_args` literally, so `composer test` always failed.
  → Fix: `@php -r "@unlink('bootstrap/cache/config.php');" --`. The trailing `--` makes `php -r` ignore extra arguments,
  so `composer test -- --filter=X` still works and passes them to `artisan test`.

## Verification
- [x] `composer check`: Pint passed, Larastan 0 errors, 13 tests passed (37 assertions).
- [x] With `config:cache` run first, `composer test -- --compact --filter=Health` removed the cache and ran 4 tests.

## Follow-ups
- [ ] Rector is not installed yet (plan Task 3). Needs approval to add `rector/rector` (+ `driftingly/rector-laravel`).
- [ ] Pest arch plugin is part of `pestphp/pest` v4; arch tests come in Task 4.
- [ ] Task 3 (remaining): Octane (FrankenPHP), Horizon and scheduler services in Docker; PHP 8.4.
