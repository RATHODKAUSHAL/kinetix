# 0008 — Database roles and connections (app user, migrations user, read/write split)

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
The app now connects to Postgres as `kinetix_app` (no DDL rights, no `BYPASSRLS`), and migrations run through a
separate `pgsql_migrations` connection as `kinetix_owner`. The runtime connection is ready for a read replica.
This is the basis for Row-Level Security in Task 15: RLS is skipped for table owners, so the app must never
connect as the owner.

## Changes
- `kinetix-backend/config/database.php`:
  - `pgsql` (default, runtime): `read`/`write` hosts from `DB_READ_HOST`/`DB_WRITE_HOST` (both fall back to
    `DB_HOST`), `sticky => true`; default user `kinetix_app`.
  - New `pgsql_migrations`: user from `DB_MIGRATIONS_USERNAME`/`DB_MIGRATIONS_PASSWORD`, always the primary host.
- `kinetix-backend/.env` and `.env.example`: `DB_USERNAME=kinetix_app`, new `DB_MIGRATIONS_*`, commented
  `DB_READ_HOST`/`DB_WRITE_HOST`. `.env.example` switched from sqlite to the local Postgres settings.
- `kinetix-backend/composer.json`: new scripts `composer db:migrate` and `composer db:fresh` (migrate:fresh --seed);
  `setup` now migrates with `--database=pgsql_migrations`.
- `kinetix-backend/tests/Concerns/RefreshDatabaseAsOwner.php`: new trait, used instead of `RefreshDatabase`.
  It builds the test schema as the owner and runs the test as `kinetix_app`.
- `kinetix-backend/tests/Pest.php`: the commented `->use(...)` line now points to the new trait.
- `kinetix-backend/tests/Feature/DatabaseRolesTest.php`: 4 tests: the runtime role is `kinetix_app`, not superuser
  and no BYPASSRLS; it can read/write owner-built tables; it can't create tables; migrations connect as the owner.
- No change to `infra/postgres/init.sql`: roles and default grants were already correct.

## Commands run
```bash
cd kinetix-backend
php artisan config:clear
composer db:migrate          # = php artisan migrate --database=pgsql_migrations
php artisan test --compact
vendor/bin/pint --dirty --format agent
vendor/bin/phpstan analyse
```

## Decisions
- **How to run migrations:** always `composer db:migrate` / `composer db:fresh` (or `--database=pgsql_migrations`).
  Plain `php artisan migrate` runs as `kinetix_app` and **fails** on any new table with "permission denied for schema
  public". That failure is intended: it stops the app role from ever owning tables.
- **Tests:** use `Tests\Concerns\RefreshDatabaseAsOwner`, never plain `RefreshDatabase` (it would fail for the same
  reason). Overriding `migrateFreshUsing()` in `TestCase` does not work, because trait methods win over parent-class
  methods. That is why this is a trait.
- `DB_READ_HOST=` left empty would become an empty host, not a fallback, so those lines stay commented until a
  replica exists.

## Problems and fixes
- Problem: overriding `migrateFreshUsing()` in `Tests\TestCase` gave a fatal "Declaration … must be compatible"
  error once a test used `RefreshDatabase`. → Fix: moved the override into the `RefreshDatabaseAsOwner` trait.

## Verification
- [x] `php artisan tinker`: runtime `current_user` = `kinetix_app`, `pgsql_migrations` = `kinetix_owner`.
- [x] `composer db:migrate`: "Nothing to migrate" (the existing schema is intact).
- [x] Full suite: 10 tests passed (29 assertions). Larastan level 8: 0 errors. Pint clean.

## Follow-ups
- [ ] Task 3: `DB::prohibitDestructiveCommands()` in production and `Model::shouldBeStrict()` outside production.
- [ ] Task 3: Octane, Horizon and scheduler services in Docker must use the same `DB_*` / `DB_MIGRATIONS_*` vars;
      a one-off `migrate` step in deploys must use `--database=pgsql_migrations`.
- [ ] Task 1: the Makefile `fresh` target should call `composer db:fresh`.
- [ ] Production: give `kinetix_owner` and `kinetix_app` separate secrets; the app servers should not receive
      `DB_MIGRATIONS_PASSWORD` at all, only the deploy/migrate job.
