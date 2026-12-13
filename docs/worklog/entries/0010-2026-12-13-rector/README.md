# 0010 — Rector added and applied

| Field | Value |
|---|---|
| **Date** | 2026-12-13 |
| **Plan task** | Task 3: Set up the Laravel project |
| **Type** | setup |
| **Area** | backend |
| **Done by** | Claude (dependency approved by Developer) |
| **Status** | done |
| **Commit / PR** | not committed yet |

## Summary
Installed Rector with the Laravel rule sets, added `composer refactor` / `composer refactor:check`, made
`refactor:check` part of `composer check`, and applied Rector once to the whole backend (33 files).

## Changes
- Packages (dev): `rector/rector` **2.9.4**, `driftingly/rector-laravel` **2.7.3**.
- `kinetix-backend/rector.php`: new config.
  - Paths: `app`, `bootstrap/app.php`, `bootstrap/providers.php`, `config`, `database`, `routes`, `tests`.
  - Sets: PHP upgrades up to `composer.json` PHP (^8.3); Laravel rules for the installed version (13);
    prepared sets `deadCode`, `codeQuality`, `typeDeclarations`, `earlyReturn`, `laravelCodeQuality`,
    `laravelCollection`, `laravelTypeDeclarations`. Unused imports removed.
  - Skip: `ClosureToArrowFunctionRector` in `tests/Pest.php` (Pest binds `$this` into `expect()->extend()`).
  - Cache: `storage/framework/cache/rector` (already git-ignored).
- `kinetix-backend/composer.json`: scripts `refactor` (`rector`), `refactor:check` (`rector --dry-run`);
  `check` is now `lint` → `refactor:check` → `analyse` → `test`.
- First Rector run, 33 files:
  - `declare(strict_types=1);` added to app, config, bootstrap, routes, seeders and class-based tests.
  - Return types added to closures and arrow functions (`: void`, `: bool`, `: array`), e.g. migrations and Pest tests.
  - `config/sanctum.php`: `ValidateCsrfToken` → `PreventRequestForgery` (Laravel 13 rename; the old class is
    deprecated and just extends the new one, so behaviour is the same).
  - `app/Providers/HorizonServiceProvider.php`: `optional($user)->email` → `$user?->email`, closure → arrow fn.
  - `routes/api.php`, `routes/web.php`: closures → arrow functions.
  - `tests/Pest.php`: unused `RefreshDatabaseAsOwner` import removed; the commented `->use(...)` now uses the
    full class name.

## Commands run
```bash
cd kinetix-backend
composer require --dev rector/rector driftingly/rector-laravel --no-interaction
vendor/bin/rector --dry-run      # reviewed the 33-file diff first
composer refactor
vendor/bin/pint --format agent
composer check
```

## Decisions
- Workflow: `composer refactor` then `composer format` (Rector changes code, Pint fixes style afterwards).
- Not enabled yet: `privatization`, `naming`, `codingStyle` sets (many noisy renames). Can be turned on later.
- `refactor:check` is in `composer check`, so CI (Task 7) fails if code that Rector would change is merged.

## Verification
- [x] `composer check`: Pint passed, Rector 0 files to change, Larastan 0 errors, 13 tests passed (37 assertions).
- [x] Running dev server: `/api/health` 200, `/` 200.

## Follow-ups
- [ ] `composer audit` reports advisories that were already there before this change: `laravel/framework` 13.45.0
      (4 medium, fixed in 13.46.0) and `guzzlehttp/guzzle` (low). Update with
      `composer update laravel/framework guzzlehttp/guzzle --with-dependencies`.
- [ ] Task 7: add `composer audit` to CI.
