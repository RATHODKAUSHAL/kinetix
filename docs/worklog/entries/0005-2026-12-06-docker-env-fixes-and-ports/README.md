# 0005 — Docker access, backend database fix and port change

| Field | Value |
|---|---|
| **Date** | 2026-12-06 |
| **Plan task** | Tasks 2–3 (fixes) |
| **Type** | fix / config |
| **Area** | infra / backend / frontend |
| **Done by** | Developer (Docker group) + Claude (`.env`, migrations, frontend URL) |
| **Status** | done |
| **Commit / PR** | not committed yet |

## Summary
Got the Docker containers running, pointed the backend at the Docker database instead of the machine's local
PostgreSQL, ran migrations there, and set the ports to **8000 (backend)** and **3000 (frontend)**.

## Changes
- **Developer:** added the user to the `docker` group so `docker` works without `sudo`; started the containers.
- `kinetix-backend/.env` (by Claude; not committed, it is git-ignored):
  - `DB_PORT=5433`, `DB_USERNAME=kinetix_owner`, `DB_PASSWORD=<local default>` (was the local Postgres 16 on 5432).
  - Removed duplicate `SESSION_DRIVER=database`, `QUEUE_CONNECTION=database`, `CACHE_STORE=database`
    (the `redis` values stay).
  - Added `FRONTEND_URL=http://localhost:3000`. `APP_URL` stays `http://localhost:8000`.
  - `MAIL_MAILER=smtp` (set by developer) so email goes to Mailpit.
- `kinetix-frontend/.env.local`: `NEXT_PUBLIC_API_URL=http://localhost:8000` (was 8010).
- `kinetix-frontend/package.json`: `api:generate` now reads `http://localhost:8000/docs/api.json`.

## Commands run
```bash
sudo usermod -aG docker $USER && newgrp docker
cd /var/www/Projects/Kinetix && docker compose up -d
cd kinetix-backend && php artisan config:clear && php artisan migrate
```

## Decisions
- **Ports: backend 8000, frontend 3000** (developer decision). This replaces 8010/3010 from the earlier setup
  commands. Docker services keep 5433 / 6380 / 1025 / 8025 / 11434.

## Problems and fixes
- Problem: containers not running and `docker` returned "permission denied".
  → Fix: add user to the `docker` group.
- Problem: backend migrated into the local PostgreSQL 16 (no pgvector, wrong roles).
  → Fix: `.env` now points at Docker Postgres 17; migrations re-run there. The old local `kinetix` database is
  unused and can be dropped (`dropdb -h 127.0.0.1 -U root kinetix`).

## Verification
- [x] `php artisan db:show`: PostgreSQL 17.12, port 5433, user `kinetix_owner`, 11 tables.
- [x] Migrations ran: users, cache, jobs, personal_access_tokens, features.
- [x] Redis 6380 `PONG`; Mailpit 8025 HTTP 200.
- [x] Backend tests: 2 passed. Frontend lint passes.

## Follow-ups
- [ ] Drop the unused `kinetix` database on the local PostgreSQL 16 (optional).
