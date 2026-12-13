# 0007 — Readiness endpoint `GET /api/health`

| Field | Value |
|---|---|
| **Date** | 2026-12-13 |
| **Plan task** | Task 3: Set up the Laravel project |
| **Type** | feature |
| **Area** | backend |
| **Done by** | Claude |
| **Status** | done |
| **Commit / PR** | not committed yet |

## Summary
Added the readiness probe `GET /api/health`. It checks the database, Redis and the queue connection, and returns
200 when all are reachable, or 503 so a load balancer can take the instance out of rotation. `GET /up` (Laravel
built-in) stays the liveness probe.

## Changes
- `kinetix-backend/app/Http/Controllers/HealthController.php`: new invokable controller. Each check reports
  `status` (`ok`/`fail`) and `latency_ms`. Error details are shown only when `APP_DEBUG=true`; otherwise `unavailable`.
  Failures are passed to `report()` so they appear in the logs.
- `kinetix-backend/routes/api.php`: route `GET /api/health` (name `health`).
- `kinetix-backend/tests/Feature/HealthTest.php`: 4 Pest tests (all ok; database down → 503; Redis down → 503;
  error details hidden when debug is off).
- `kinetix-backend/bootstrap/providers.php`: Pint style fix only (import statements), no behaviour change.

Response shape (already follows the PRD envelope that Task 4 will make shared):
```json
{"success":true,"data":{"status":"ok","checks":{"database":{"status":"ok","latency_ms":58.11},
"redis":{"status":"ok","latency_ms":6.31},"queue":{"status":"ok","latency_ms":13.28}}},
"meta":{"checked_at":"2026-12-13T10:03:11Z"},"error":null}
```

## Commands run
```bash
docker compose up -d postgres redis
cd kinetix-backend
php artisan test --compact tests/Feature/HealthTest.php
vendor/bin/pint --dirty --format agent
php artisan test --compact
vendor/bin/phpstan analyse app/Http/Controllers/HealthController.php
curl http://127.0.0.1:8000/api/health
```

## Decisions
- Built the envelope by hand for now. Task 4 will move it to `Support/ApiResponse` and add `meta.request_id`.
- The endpoint is not rate-limited and needs no auth (probes must reach it). Revisit in Task 42 if it gets abused.

## Verification
- [x] `HealthTest`: 4 passed. Full suite: 6 passed.
- [x] Larastan level 8: no errors on the controller.
- [x] Live call against Docker Postgres + Redis: HTTP 200, all three checks `ok`.

## Follow-ups
- [ ] Task 4: switch to the shared `ApiResponse` envelope and add `meta.request_id`.
- [ ] Task 3 (remaining): app DB user `kinetix_app` + `pgsql_migrations` connection (`.env` still uses
      `kinetix_owner`), read/write hosts, `composer lint/analyse/test` scripts, Pint/Rector, Octane + Horizon +
      scheduler services in Docker.
- [ ] Plan says PHP 8.4+; local CLI is PHP 8.3.6.
