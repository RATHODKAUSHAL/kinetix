# 0002 — Repository layout and Docker infrastructure

| Field | Value |
|---|---|
| **Date** | 2026-12-04 |
| **Plan task** | Task 1 (repository layout), Task 2 (Docker Compose) |
| **Type** | infra / setup |
| **Area** | infra |
| **Done by** | Developer (commands written by Claude) |
| **Status** | done (Makefile and GitHub repo from Task 1 still to do) |
| **Commit / PR** | not committed yet |

## Summary
Created the project's root folders and a Docker Compose setup that runs PostgreSQL 17 (with pgvector), Redis,
Mailpit and, optionally, Ollama.

## Changes
- `.gitignore` (root): ignores `.env`, `.env.local`, `node_modules/`, `vendor/`, logs, IDE files.
- `docs/decisions/`, `docs/architecture/`, `docs/api/`: empty folders for later tasks.
- `docker-compose.yml`, project name `kinetix`:

  | Service | Image | Host port | Notes |
  |---|---|---|---|
  | postgres | `pgvector/pgvector:pg17` | 5433 | health check, volume `pgdata`, runs `init.sql` on first start |
  | redis | `redis:7-alpine` | 6380 | AOF persistence, volume `redisdata` |
  | mailpit | `axllent/mailpit` | 1025 (SMTP), 8025 (web UI) | catches all outgoing email |
  | ollama | `ollama/ollama` | 11434 | only with `--profile ai` |

  All ports are bound to `127.0.0.1` only.
- `infra/postgres/init.sql`:
  - Roles: `kinetix_owner` (owns the databases, runs migrations) and `kinetix_app` (for the app later; not
    superuser, cannot bypass RLS).
  - Databases: `kinetix` and `kinetix_testing`, both owned by `kinetix_owner`.
  - Extensions in both: `vector`, `pgcrypto`, `citext`, `pg_trgm`.
  - Default privileges so `kinetix_app` can read/write tables that `kinetix_owner` creates.

## Commands run
```bash
cd /var/www/Projects/Kinetix
git init
mkdir -p infra/postgres docs/decisions docs/architecture docs/api
# created .gitignore, infra/postgres/init.sql, docker-compose.yml
docker compose up -d
```

## Decisions
- Host ports **5433** (Postgres) and **6380** (Redis) because a local Postgres 16 and Redis already use
  5432 and 6379 on this machine.
- MinIO (S3-compatible storage) left out for now; added when file uploads are needed.
- Passwords in `init.sql` and `docker-compose.yml` are **local development defaults only**.

## Problems and fixes
- See entry 0005: the user was not in the `docker` group, so the containers were not running at first.

## Verification
- [x] `docker compose config` is valid.
- [x] Postgres 17.12 reachable on 5433; extensions `citext, pg_trgm, pgcrypto, vector` present in both databases.
- [x] Roles `kinetix_owner` and `kinetix_app`: `super=false`, `bypassrls=false`.
- [x] Redis on 6380 answers `PONG`; Mailpit UI on 8025 returns HTTP 200.

## Follow-ups
- [ ] `Makefile` with `up`, `down`, `fresh`, `test`, `lint`, `logs` targets (Task 1).
- [ ] Create the GitHub repository and protect `main` (Task 1).
- [ ] Note: `init.sql` only runs when the volume is new. To re-run it: `docker compose down -v` (deletes data).
