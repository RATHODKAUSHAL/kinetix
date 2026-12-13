# Kinetix — Step-by-Step Implementation Plan

**Product:** Financial API Marketplace & Data Connector Hub
**Backend:** Laravel (PHP 8.4+), PostgreSQL + pgvector, Redis, Horizon
**Frontend:** Next.js (App Router) + TypeScript
**Source documents:** [PRD.md](PRD.md), [TTD.md](TTD.md)

> **Stack change from the TTD.** The PRD and TTD put the backend inside Next.js Route Handlers. This plan uses
> **Laravel for the whole backend** (dashboard API, public gateway, workers, MCP server) and **Next.js only for the
> frontend**. The product scope, modules, database design, security rules and phases from the PRD/TTD stay the same.
> Task 8 records this as ADR-014, and the TTD should be updated to match.

---

## How to use this document

- Work **one task at a time, in order**. A task is finished only when every "Done when" box is checked.
- Each task is tagged: **[BE]** Laravel, **[FE]** Next.js, **[INFRA]** Docker/CI, **[DOC]** documentation.
- One Git branch per task: `task/NN-short-name` (for example, `task/03-setup-laravel`). One PR per task.
- Tests are written **inside the task** that builds the feature, not saved for the end.
- If a task changes a design decision, add an ADR in `docs/decisions/` before merging.

### Progress overview

| Phase | Tasks | Goal |
|---|---|---|
| 0. Project setup | 1–8 | Repo, Docker, Laravel, Next.js, CI, decisions |
| 1. Identity, organizations, tenancy | 9–19 | Auth, orgs, RBAC, tenant isolation (app + RLS) |
| 2. Marketplace & connectors | 20–29 | Provider registry, adapters, encrypted connections |
| 3. Unified API gateway | 30–40 | API keys, normalized endpoints, logs, playground |
| 4. Redis & background processing | 41–48 | Cache, rate limits, metering, Horizon, webhooks, analytics |
| 5. RAG assistant | 49–56 | Ingestion, embeddings, retrieval, cited answers, evaluation |
| 6. MCP server | 57–60 | Authorized AI-agent access to the platform |
| 7. Advanced features | 61–63 | Failover, admin panel, alerts |
| 8. Scale hardening & release | 64–70 | Load tests, security, observability, deploy, case study |

---

## Designing for millions of users

This is a portfolio project, but the code and structure must hold up as if millions of users in many countries
used it. These rules apply to **every task**:

### Architecture
1. **Stateless app servers.** No local file storage, no in-memory sessions. Sessions, cache, locks and queues live in
   Redis; files go to S3-compatible storage (MinIO locally). Any instance can serve any request.
2. **Modular monolith with enforced boundaries.** Each domain lives in its own folder and talks to others only
   through its public Actions/Services/Contracts. Pest architecture tests enforce this, so a module can later be split
   into its own service without rewriting callers.
3. **Separate processes:** HTTP API (Octane/FrankenPHP), queue workers (Horizon), scheduler, MCP server. Each scales on
   its own.
4. **Hot path stays thin.** The gateway request path does: auth → rate limit → cache → provider → respond.
   Logging, metering, webhooks and audit writes are pushed to queues, never done synchronously.

### Data
5. **IDs:** UUIDv7 (time-ordered) primary keys everywhere; never expose auto-increment IDs.
6. **Time:** store everything in UTC (`timestamptz`); convert only in the frontend for the user's timezone.
7. **Money and rates:** `NUMERIC` in PostgreSQL, `brick/math` in PHP, **decimal strings** in API JSON. Never floats.
8. **Big tables are partitioned** (`api_requests`, `usage_records`, `mcp_tool_logs`, `audit_logs`, `webhook_deliveries`)
   by month, with a retention policy.
9. **Every list endpoint is paginated** (cursor pagination for large/append-only tables). No unbounded queries.
10. **Every tenant-owned table has `organization_id`**, indexed first in composite indexes, and is protected by both
    application scopes and PostgreSQL Row-Level Security.
11. **Read/write split ready:** configure Laravel `read`/`write` DB connections from day one (both point to the same
    DB locally).
12. **Region ready:** `organizations.data_region` column exists from the start, even though only one region runs.

### API
13. **Versioned public API** (`/api/v1/...`) with a single response envelope and stable error codes.
14. **Idempotency keys** (`Idempotency-Key` header) on every state-changing public/dashboard endpoint.
15. **Redis keys use hash tags** (`{org:<id>}`) so they work on Redis Cluster later.
16. **Rate limits at every entry point:** login, dashboard API, public gateway, MCP.

### Global users
17. **i18n from day one:** all UI text in translation files (`next-intl`); English first, structure ready for more.
18. **Locale-aware formatting** of numbers, currencies and dates with `Intl` APIs; never hand-formatted.
19. **Accessibility:** shadcn/ui (Radix) components, keyboard navigation, WCAG AA contrast.

### Operations
20. **Observability:** a request ID on every request, log line, job and outgoing provider call; structured JSON logs;
    metrics; health and readiness endpoints.
21. **Configuration only through environment variables**, validated at boot (backend) and build time (frontend).
22. **Feature flags** (Laravel Pennant) for gradual rollout of risky features.

---

## Repository structure

```
Kinetix/
├── backend/                     # Laravel API, gateway, workers, MCP server
├── frontend/                    # Next.js app (dashboard, developer portal, admin)
├── infra/
│   ├── docker/                  # Dockerfiles (backend, frontend), nginx/frankenphp config
│   ├── postgres/                # init scripts (roles, extensions)
│   └── k6/                      # load-test scripts
├── docs/
│   ├── decisions/               # ADRs
│   ├── architecture/            # diagrams
│   ├── api/                     # exported OpenAPI spec
│   └── case-study/
├── Documents/                   # PRD, TTD, this plan
├── .github/workflows/           # CI
├── docker-compose.yml
├── Makefile                     # make up, make test, make fresh ...
└── README.md
```

### Backend structure (`backend/`)

```
app/
├── Domain/                      # business logic, one folder per module
│   ├── Identity/                # users, auth, profile
│   ├── Organizations/           # orgs, members, invitations
│   ├── Access/                  # roles, permissions, policies
│   ├── Tenancy/                 # TenantContext, scopes, RLS session
│   ├── Marketplace/             # categories, providers, endpoints (catalog)
│   ├── Providers/               # connector contract, registry, adapters
│   │   ├── Contracts/
│   │   ├── Data/                # normalized DTOs (ExchangeRates, CryptoPrice ...)
│   │   ├── Registry/
│   │   └── Adapters/
│   │       ├── Currency/Frankfurter/
│   │       ├── Crypto/CoinGecko/
│   │       ├── Banking/MockBank/
│   │       ├── Payments/MockPay/
│   │       └── Stocks/MockStocks/
│   ├── Connections/             # org ↔ provider connections
│   ├── Credentials/             # encryption vault, key rotation
│   ├── Developer/               # projects, API keys
│   ├── Gateway/                 # pipeline, routing, normalization, error mapping
│   ├── Usage/                   # rate limiting, metering, analytics
│   ├── Monitoring/              # health checks, provider status, failover
│   ├── Webhooks/
│   ├── Knowledge/               # RAG: ingestion, chunking, embeddings, retrieval, answers
│   └── Audit/
│
│   # Inside each module (only the folders it needs):
│   #   Actions/  Data/  Models/  Enums/  Events/  Listeners/  Jobs/
│   #   Policies/  Exceptions/  Contracts/  Services/  QueryBuilders/
│
├── Http/
│   ├── Controllers/
│   │   ├── App/                 # dashboard API for Next.js (session auth)
│   │   ├── Gateway/V1/          # public API (API-key auth)
│   │   └── Admin/               # platform admin API
│   ├── Middleware/
│   ├── Requests/                # Form Requests (validation)
│   └── Resources/               # API Resources (output shape)
├── Mcp/                         # MCP servers, tools, resources (laravel/mcp)
├── Infrastructure/              # Redis Lua scripts, HTTP client base, Ollama client, crypto
└── Support/                     # ApiResponse envelope, RequestId, Money helpers
routes/
├── app.php                      # /api/app/*      dashboard API
├── gateway.php                  # /api/v1/*       public unified API
├── admin.php                    # /api/admin/*
├── ai.php                       # MCP server routes
└── console.php                  # scheduled tasks
database/{migrations,seeders,factories}
tests/{Unit,Feature,Tenancy,Architecture,Gateway}
```

**Rule:** controllers stay thin (validate → call an Action → return a Resource). Business logic lives in
`Domain/*/Actions` and `Services`. Controllers, jobs and MCP tools all call the **same** Actions.

### Frontend structure (`frontend/`)

```
src/
├── app/
│   └── [locale]/
│       ├── (marketing)/                 # landing page
│       ├── (auth)/                      # login, register, forgot/reset password, accept invite
│       ├── (dashboard)/orgs/[orgSlug]/  # overview, marketplace, connections, api-keys, projects,
│       │                                # logs, analytics, webhooks, team, settings, assistant
│       ├── (developer)/                 # docs, playground, endpoints, changelog, status
│       └── admin/                       # platform admin
├── components/
│   ├── ui/                              # shadcn/ui primitives
│   └── shared/                          # layout, data-table, empty states, charts
├── features/                            # one folder per domain, mirrors backend modules
│   └── <feature>/{api,components,hooks,schemas,types}
├── lib/
│   ├── api/                             # typed client generated from OpenAPI
│   ├── auth/
│   ├── env.ts                           # zod-validated env
│   └── utils/
├── i18n/                                # next-intl config
├── messages/                            # en.json (more locales later)
└── styles/
```

---

# Phase 0 — Project Setup

### Task 1: Create the repository and monorepo layout [INFRA]
**Goal:** one repository that holds backend, frontend, infrastructure and docs.
- Initialize Git; create `backend/`, `frontend/`, `infra/`, `docs/` with the structure above.
- Add `.editorconfig`, root `.gitignore`, `.gitattributes`, `README.md` (project pitch + quick start placeholder).
- Add a `Makefile` with targets: `up`, `down`, `fresh` (migrate:fresh --seed), `test`, `lint`, `logs`.
- Create the GitHub repo; protect `main` (PR required, CI required).

**Done when:**
- [ ] Repo pushed with the folder layout and README.
- [ ] `main` is protected.

### Task 2: Local infrastructure with Docker Compose [INFRA]
**Goal:** every dependency runs with one command.
- Services: `postgres` (`pgvector/pgvector:pg17`), `redis` (`redis:7-alpine`, AOF on), `mailpit` (email testing),
  `minio` (S3-compatible storage), `ollama` (under a compose **profile** `ai` so it only starts when needed).
- Named volumes, health checks for every service, ports bound to `127.0.0.1` only.
- `infra/postgres/init.sql`: create extensions (`vector`, `pgcrypto`, `citext`) and two roles:
  `kinetix_owner` (runs migrations) and `kinetix_app` (used by the app, **no** `BYPASSRLS`, not superuser).
- Root `.env.example` with all ports and credentials.

**Done when:**
- [ ] `make up` starts all services and they report healthy.
- [ ] `docker compose --profile ai up` also starts Ollama.

### Task 3: Set up the Laravel project [BE]
**Goal:** a clean, strict Laravel API project.
- `composer create-project laravel/laravel backend` (latest stable), PHP 8.4+.
- API-only: remove frontend scaffolding (Vite, Blade views except mail), `php artisan install:api` (Sanctum).
- Configure `pgsql` with separate `read`/`write` hosts, Redis for `cache`, `session`, `queue`, `lock`.
- Two DB connections: `pgsql` (as `kinetix_app`) for the app, `pgsql_migrations` (as `kinetix_owner`) for migrations.
- `Model::shouldBeStrict()` in non-production; `DB::prohibitDestructiveCommands()` in production.
- Install dev tooling: **Pest** (+ arch plugin), **Larastan** (level 8+), **Laravel Pint**, **Rector**.
- Install: `laravel/horizon`, `laravel/pennant`, `laravel/octane` (FrankenPHP), `spatie/laravel-data` (DTOs),
  `brick/math`, `dedoc/scramble` (OpenAPI), `laravel/telescope` (local only).
- Add `GET /up` (liveness) and `GET /api/health` (readiness: checks DB, Redis, queue).
- Add a backend service to `docker-compose.yml` (FrankenPHP + Octane), plus `horizon` and `scheduler` services.

**Done when:**
- [ ] `make up` serves `http://localhost:8000/api/health` with DB and Redis `ok`.
- [ ] `composer lint` (Pint), `composer analyse` (Larastan) and `composer test` (Pest) pass.

### Task 4: Backend foundations and conventions [BE]
**Goal:** shared building blocks every module uses.
- Create the `app/Domain`, `app/Infrastructure`, `app/Support` layout.
- `BaseModel` with `HasUuids` (UUIDv7), `timestamptz` casts; migration stub using `uuid` PKs and `timestampsTz()`.
- **Response envelope** (`Support/ApiResponse`): `{ success, data, meta, error }` exactly as the PRD defines.
- **Exception handler** that converts every exception (validation, auth, 404, throttling, domain errors) into the
  error envelope with stable `error.code` values (`VALIDATION_FAILED`, `UNAUTHENTICATED`, `FORBIDDEN`, ...).
- **RequestId middleware:** accept or generate `X-Request-Id` (`req_` + ULID), return it in headers and `meta`,
  add it to log context and queued job payloads.
- **Structured JSON logging** channel with redaction of `authorization`, `cookie`, `password`, `secret`, `api_key`,
  `token` fields.
- Pest **architecture tests**: controllers don't use Eloquent models of other modules directly; `Domain` does not
  depend on `Http`; no `dd`/`dump`/`env()` outside config.

**Done when:**
- [ ] A test route returns the envelope with `meta.request_id`.
- [ ] Thrown validation and domain errors come back in the standard error format.
- [ ] Arch tests run in `composer test`.

### Task 5: Set up the Next.js project [FE]
**Goal:** a strict, well-structured frontend.
- `pnpm create next-app frontend` with TypeScript, App Router, `src/`, Tailwind, ESLint.
- TS `strict` + `noUncheckedIndexedAccess`; Prettier with Tailwind plugin; import ordering lint rules.
- Install **shadcn/ui** (init + base components: button, input, form, dialog, dropdown, table, toast, card, badge,
  tabs, sheet, skeleton).
- Install TanStack Query, React Hook Form, Zod, `@hookform/resolvers`, Recharts, `next-intl`, `next-themes`.
- Create the folder structure above with placeholder pages.
- Vitest + Testing Library for unit tests; Playwright for E2E.
- Add a frontend service to `docker-compose.yml` (dev mode).

**Done when:**
- [ ] `pnpm dev` runs at `http://localhost:3000`; `pnpm lint`, `pnpm typecheck`, `pnpm test` pass.

### Task 6: Frontend foundations [FE]
**Goal:** the plumbing every page uses.
- `lib/env.ts`: Zod-validated environment variables (build fails on missing values).
- `next-intl` with `[locale]` routing, `messages/en.json`, locale-aware number/currency/date helpers.
- Typed API client: generate types from the backend OpenAPI spec with `openapi-typescript` and use `openapi-fetch`
  (`pnpm api:generate` script). Until Task 38 the spec is small; the script still works.
- API client handles: `credentials: 'include'`, CSRF cookie for Sanctum, the response envelope, error → typed
  `ApiError` with `code` and `requestId`.
- TanStack Query provider with sensible defaults (retry rules, stale times); global error toast.
- Theme (light/dark), base layout, loading and error boundaries.

**Done when:**
- [ ] A test page calls `/api/health` through the typed client and shows the result.
- [ ] Switching locale changes UI text (with a second dummy locale).

### Task 7: Continuous integration [INFRA]
**Goal:** every PR is checked automatically.
- GitHub Actions workflow `backend.yml`: PHP setup, Composer cache, Postgres (pgvector) + Redis services,
  Pint, Larastan, Pest with coverage.
- Workflow `frontend.yml`: pnpm cache, lint, typecheck, Vitest, `next build`.
- Path filters so each workflow runs only when its folder changes.
- Dependabot (Composer, npm, GitHub Actions) and `composer audit` / `pnpm audit` steps.

**Done when:**
- [ ] A PR shows both workflows passing and they are required checks on `main`.

### Task 8: Architecture Decision Records [DOC]
**Goal:** write down the decisions before building on them.
- In `docs/decisions/`, write ADR-001 to ADR-013 from the TTD (adjusted for Laravel), plus:
  - **ADR-014:** Laravel backend + Next.js frontend (replaces Next.js Route Handlers).
  - **ADR-015:** Sanctum SPA cookie auth for the dashboard; custom API keys for the gateway; MCP tokens.
  - **ADR-016:** Decimal strings for money/rates in JSON.
  - **ADR-017:** Horizon (Redis queues) replaces BullMQ.
  - **ADR-018:** `laravel/mcp` for the MCP server.
  - **ADR-019:** Monthly partitioning for high-volume log tables.
- Use one template: Context → Decision → Consequences → Alternatives considered.

**Done when:**
- [ ] All ADRs merged; TTD has a note pointing to ADR-014.

---

# Phase 1 — Identity, Organizations, RBAC and Tenancy

### Task 9: Users table and database conventions [BE]
**Goal:** the base identity schema.
- Migration `users`: `id uuid`, `name`, `email citext unique`, `password`, `email_verified_at`, `locale`,
  `timezone`, `last_login_at`, `is_platform_admin`, timestamps, soft deletes.
- `sessions`, `password_reset_tokens`, `personal_access_tokens` (Sanctum) on UUIDs.
- Write `docs/database/conventions.md`: snake_case plural tables, `uuid` PKs, FK naming, index naming
  (`idx_<table>_<cols>`), `timestamptz`, soft-delete policy, JSONB usage rules.
- `UserFactory` and a seeder with demo users.

**Done when:**
- [ ] `make fresh` creates the schema and demo users; conventions doc merged.

### Task 10: Authentication API [BE]
**Goal:** secure session login for the Next.js app.
- Sanctum **SPA (stateful cookie) auth**; configure `SANCTUM_STATEFUL_DOMAINS`, `SESSION_DOMAIN`, CORS with
  credentials for the frontend origin only.
- Endpoints (`/api/app/auth/*`): `register`, `login`, `logout`, `me`, `forgot-password`, `reset-password`,
  `email/verify`, `email/resend`, `PUT profile`, `PUT password`.
- Password hashing with Argon2id; password rules (length, breached-password check optional).
- Login throttling per email + IP; generic error messages (no user enumeration).
- Session regeneration on login; logout invalidates the session; "log out other devices".
- Emails go through the queue (Mailpit locally).
- Feature tests for every endpoint, including failure paths.

**Done when:**
- [ ] A user can register, verify email, log in, update profile, reset password and log out (tests pass).

### Task 11: Auth pages and session handling [FE]
**Goal:** users can sign up and sign in from the UI.
- Pages: login, register, forgot password, reset password, verify email notice.
- Forms with React Hook Form + Zod; server error codes mapped to field errors.
- `middleware.ts`: redirect unauthenticated users away from `(dashboard)` and authenticated users away from `(auth)`.
- `useCurrentUser()` hook (TanStack Query on `/me`); logout clears the query cache.
- Profile page (name, locale, timezone, password change).

**Done when:**
- [ ] Full sign-up → verify → login → logout flow works in the browser.
- [ ] Playwright test covers login and logout.

### Task 12: Organizations and memberships API [BE]
**Goal:** users create and belong to multiple organizations.
- Tables: `organizations` (`id`, `name`, `slug unique`, `data_region`, `plan`, `settings jsonb`, timestamps,
  soft deletes), `organization_members` (`organization_id`, `user_id`, `role_id`, unique pair).
- Endpoints: `POST /orgs`, `GET /orgs` (mine), `GET /orgs/{org}`, `PATCH /orgs/{org}`, `GET /orgs/{org}/members`,
  `PATCH /orgs/{org}/members/{member}` (role), `DELETE /orgs/{org}/members/{member}`, `POST /orgs/{org}/leave`.
- Business rules (from the PRD) enforced in Actions, inside DB transactions:
  every org keeps at least one owner; removing a member revokes access immediately (delete their sessions for that
  org context and invalidate cached permissions).
- Creating an org makes the creator the Owner.

**Done when:**
- [ ] Tests prove the "last owner cannot leave/be demoted" and "removed member loses access" rules.

### Task 13: RBAC — roles and permissions [BE]
**Goal:** granular permissions stored in the database.
- Tables: `roles`, `permissions`, `role_permissions` (seeded). Roles: Platform Admin, Owner, Admin, Developer, Viewer.
- Permission list from TTD §6.4 as a PHP enum `Permission` (single source of truth) + seeder that syncs it.
- `ResolveOrganization` middleware: reads `{org}` from the route, verifies membership, sets `TenantContext`.
  The client-sent org is never trusted without this check.
- Effective permissions cached in Redis per `(user, org)`, invalidated on role change/removal.
- Laravel Policies + `can:` middleware on every route; `GET /orgs/{org}/me/permissions` for the UI.

**Done when:**
- [ ] A test matrix covers each role × each protected endpoint (allowed / 403).

### Task 14: Tenant context and application-level isolation [BE]
**Goal:** tenant-owned data can only be read in the right organization's context.
- `Domain/Tenancy/TenantContext` (scoped singleton per request/job).
- `BelongsToOrganization` trait: global scope `where organization_id = current org`; sets `organization_id` on
  create; **throws** if no tenant context is set (fail closed).
- Queued jobs carry `organization_id` and restore the tenant context (job middleware).
- Explicit, audited `TenantContext::runAsPlatform()` for admin/system jobs.

**Done when:**
- [ ] Querying a tenant model with no context throws; jobs run with the correct context (tests).

### Task 15: PostgreSQL Row-Level Security [BE]
**Goal:** a second isolation layer in the database itself.
- Migration enabling RLS + `FORCE ROW LEVEL SECURITY` on tenant tables, with `USING` and `WITH CHECK` policies on
  `current_setting('app.current_organization_id', true)::uuid`; missing setting = no rows.
- Middleware/job middleware sets the tenant with `set_config(..., false)` at start and **resets it at the end** of
  every request/job (required with Octane's long-lived workers). Document that PgBouncer must run in **session**
  mode, or switch to transaction-scoped `SET LOCAL` if transaction pooling is introduced.
- App connects as `kinetix_app` (no BYPASSRLS); migrations run as `kinetix_owner`.
- Platform-admin path uses a separate policy (`app.is_platform = 'on'`), audited.

**Done when:**
- [ ] A test using raw `DB::select` without a `where` still cannot see another org's rows.
- [ ] A cross-tenant insert/update is rejected by the database.

### Task 16: Invitations [BE + FE]
**Goal:** invite team members by email.
- **BE:** `invitations` table (`organization_id`, `email`, `role_id`, hashed `token`, `expires_at`, `accepted_at`,
  `invited_by`). Endpoints: create, list, revoke, resend, accept (`POST /invitations/{token}/accept`).
  Invite email queued; tokens single-use and expiring; accepting requires a logged-in user with the same email.
- **FE:** "Invite member" dialog, pending invitations table, accept-invite page (handles logged-out users by
  sending them to login/register first).

**Done when:**
- [ ] Invite → email in Mailpit → accept → user appears in the team list (E2E test).

### Task 17: Audit logging [BE]
**Goal:** a trail of every sensitive action.
- `audit_logs` table (partitioned monthly): `organization_id`, `actor_type` (user/api_key/system/mcp), `actor_id`,
  `action`, `target_type`, `target_id`, `changes jsonb` (redacted), `ip`, `user_agent`, `request_id`, `created_at`.
- `AuditLogger` service; written through a queued job so it never slows requests.
- Log: login/logout, member/role changes, invitations, org settings changes (more added in later tasks).
- `GET /orgs/{org}/audit-logs` (cursor-paginated, filterable).

**Done when:**
- [ ] Each action above creates a redacted audit entry (tests).

### Task 18: Dashboard shell and team management UI [FE]
**Goal:** the main signed-in layout.
- Layout: sidebar (pages from PRD §9), top bar, **organization switcher** (URL-based `/orgs/[orgSlug]/...`),
  user menu, theme and locale switch.
- "Create organization" onboarding for new users.
- Team page: members table, role change, remove member, pending invitations.
- Settings page: org name/slug, data region (read-only), danger zone.
- `usePermissions()` hook hides or disables actions the user can't perform (the server still enforces them).
- Audit log page (table with filters).

**Done when:**
- [ ] A Viewer sees read-only screens; an Owner can manage everything (Playwright tests for both).

### Task 19: Tenant isolation test suite [BE]
**Goal:** prove isolation before any financial data exists (demo scenario 1).
- `tests/Tenancy/`: seed two orgs with data; for every tenant model and every org-scoped endpoint, assert org A
  cannot read, update or delete org B's records (API, Eloquent and raw SQL).
- Run this suite in CI; every new tenant table in later tasks must be added here.

**Done when:**
- [ ] Suite passes in CI and is listed in the README as a project guarantee.

---

# Phase 2 — Financial API Marketplace and Connectors

### Task 20: Provider catalog schema and seed data [BE]
**Goal:** a global registry of providers.
- Tables (global, not tenant-owned): `provider_categories`, `providers` (`slug`, `name`, `category_id`,
  `auth_type` enum: none/api_key/oauth2, `is_mock`, `status`, `website`, `docs_url`, `logo_path`,
  `config jsonb`, `rate_limit_info jsonb`, `terms_notes`), `provider_endpoints` (`provider_id`, `operation`
  enum e.g. `exchange_rates.latest`, `method`, `path`, `params_schema jsonb`, `cache_ttl_seconds`, `is_active`).
- Seeders: 6 categories; Frankfurter, CoinGecko, MockBank, MockPay, MockStocks with their endpoints.
- Indexes for search (`pg_trgm` on name) and category filters.

**Done when:**
- [ ] `make fresh` seeds the full catalog.

### Task 21: Provider connector contract and registry [BE]
**Goal:** the adapter architecture — the core of the product.
- `Providers/Contracts/FinancialProvider`: `metadata()`, `testConnection(Credentials)`,
  `execute(Operation, Params, Credentials): ProviderResult`, `supports(Operation)`.
- Normalized DTOs (`spatie/laravel-data`): `ExchangeRates`, `CurrencyConversion`, `CryptoPrices`,
  `BankAccounts`, `BankTransactions`, `PaymentStatus`, `StockQuote`, each with `provider`, `retrieved_at`,
  `data_timestamp`, `currency/unit`.
- `ProviderRegistry`: maps provider slug → adapter class (config-driven, resolved from the container).
- `BaseHttpAdapter`: Laravel HTTP client with timeouts, bounded retries on transient errors, request ID header,
  redacted logging, and conversion of provider errors into typed `ProviderException`s
  (`ProviderRateLimited`, `ProviderUnavailable`, `ProviderAuthFailed`, `ProviderBadResponse`).
- Contract test helper: every adapter must pass the same shared test suite.

**Done when:**
- [ ] Registry resolves adapters by slug; contract test suite exists (adapters come next).

### Task 22: Frankfurter adapter [BE]
- Operations: latest rates, historical rates, conversion, supported currencies.
- Map responses to `ExchangeRates` / `CurrencyConversion` (decimal strings).
- Tests with `Http::fake()` fixtures (recorded real responses) + one opt-in live test.

**Done when:**
- [ ] Adapter passes the contract suite and its own tests.

### Task 23: CoinGecko adapter [BE]
- Operations: prices for symbols in a currency, supported coins (cached list).
- Optional API-key (demo key) support; respect their free-tier limits; check current terms and attribution.
- Tests with fixtures.

**Done when:**
- [ ] Adapter passes the contract suite.

### Task 24: Mock providers [BE]
**Goal:** realistic fake banking, payments and stock APIs.
- Implement as a separate route group (`/mock-providers/{bank|pay|stocks}/...`) with **their own** auth style,
  response format and pagination (deliberately different from each other), so normalization is real work.
- MockBank: API-key auth, accounts + paginated transactions. MockPay: OAuth2 client-credentials, payment status,
  emits payment events. MockStocks: quotes + historical candles.
- **Failure injection** via config/header: latency, 429s, 500s, invalid JSON, expired credentials.
- Deterministic data from seeded generators. Adapters for all three that call these routes over HTTP.

**Done when:**
- [ ] All three adapters pass the contract suite, including injected failures.

### Task 25: Credential vault [BE]
**Goal:** provider secrets are never stored in plain text.
- `Credentials/Vault`: AES-256-GCM (OpenSSL) with a key **separate from `APP_KEY`**
  (`CREDENTIALS_KEYS` env holding versioned keys); store `ciphertext`, `iv`, `tag`, `key_version`.
- Associated data = `organization_id` + `connection_id`, so a ciphertext can't be moved to another tenant.
- `provider_credentials` table (tenant-owned, RLS). Only the vault can decrypt; models never expose secrets
  (`$hidden`, no casts that decrypt automatically).
- `php artisan credentials:rotate` re-encrypts with the newest key (chunked, queued).
- Masking helper (`sk_live_••••4f2a`).

**Done when:**
- [ ] Unit tests: encrypt/decrypt, tampering fails, wrong-tenant AAD fails, rotation works.

### Task 26: Connection management API [BE]
**Goal:** organizations connect providers following the PRD lifecycle.
- `provider_connections` (tenant-owned): `provider_id`, `status` (pending/active/failed/disconnected),
  `is_default_for` (operations), `config jsonb`, `last_tested_at`, `last_success_at`, `last_error_code`.
  Unique (`organization_id`, `provider_id`, `environment`).
- Endpoints: list, create (validate → test → encrypt → save, in a transaction), test, update credentials,
  set as default for an operation, disconnect. Responses return masked secrets only.
- OAuth2 flow scaffolding (authorization URL, callback, token refresh job) used by MockPay.
- Audit every credential change; dispatch `ProviderConnected` / `ProviderDisconnected` events (used by webhooks later).

**Done when:**
- [ ] Connect → test → activate → disconnect works for all 5 providers (feature tests).

### Task 27: Marketplace API [BE]
- `GET /api/app/marketplace/providers` (search, category filter, auth type filter, pagination),
  `GET .../providers/{slug}` (details, endpoints, auth requirements, rate limits, status, examples).
- Responses cached in Redis (global data), invalidated when the catalog changes.

**Done when:**
- [ ] Search and filters tested; response time is served from cache on repeat calls.

### Task 28: Marketplace UI [FE]
- Browse page: search box, category tabs, provider cards (logo, category, auth type, "Mock" badge, status).
- Provider detail page: overview, endpoints table, authentication, rate limits, example request/response.
- URL-synced filters (shareable links), skeleton loading, empty states.

**Done when:**
- [ ] User can find and inspect every provider; works on mobile widths.

### Task 29: Connections UI [FE]
- "Connect provider" wizard: choose provider → enter credentials (form generated from provider config) or OAuth
  redirect → test connection → save.
- My Connections page: status badges, last tested/success, masked credentials, test again, set default,
  disconnect (confirm dialog).

**Done when:**
- [ ] Playwright test: connect Frankfurter and MockBank, see both active.

---

# Phase 3 — Unified API Gateway

### Task 30: Projects [BE + FE]
- **BE:** `projects` (tenant-owned): `name`, `description`, `environment`. CRUD endpoints with permissions.
- **FE:** projects list and detail pages.

**Done when:**
- [ ] Projects CRUD works with RBAC tests.

### Task 31: API key management [BE]
**Goal:** keys developers use to call the gateway.
- Format: `kx_live_<random>` / `kx_test_<random>` (≥ 32 bytes of CSPRNG randomness, base62).
- `api_keys` (tenant-owned): `project_id`, `name`, `environment`, `prefix` (first chars, indexed, for lookup),
  `hash` (HMAC-SHA256 with a server-side pepper), `scopes`, `allowed_operations`, `rate_limit_tier`,
  `expires_at`, `last_used_at`, `revoked_at`.
- Endpoints: create (returns full key **once**), list, show, update (name/permissions), revoke, regenerate.
- `last_used_at` updated in Redis and flushed to the DB in batches (not on every request).
- Audit all key actions.

**Done when:**
- [ ] Tests: key only shown at creation, hash verification, revoked/expired keys rejected.

### Task 32: API keys UI [FE]
- Keys table (name, prefix, environment, last used, expiry, status).
- Create dialog with permissions/expiry; **"copy now, you won't see it again"** screen.
- Revoke and regenerate with confirmations.

**Done when:**
- [ ] Playwright: create key, copy, revoke.

### Task 33: Gateway authentication and request pipeline [BE]
**Goal:** the gateway lifecycle from TTD §10.1.
- `routes/gateway.php` under `/api/v1`, separate middleware group (no session, no cookies).
- Middleware stages in order: RequestId → AuthenticateApiKey (prefix lookup, cached key record in Redis with short
  TTL, constant-time hash compare) → ResolveTenant (sets TenantContext + RLS) → CheckOperationPermission →
  RateLimit (placeholder until Task 42) → controller.
- Request size limit, strict JSON, CORS for public API.

**Done when:**
- [ ] Missing/invalid/revoked/expired keys return the correct error codes; a valid key reaches the controller.

### Task 34: Unified endpoints [BE]
**Goal:** one endpoint per operation, regardless of provider.
- `GET /api/v1/financial/exchange-rates`, `/exchange-rates/historical`, `/convert`, `/currencies`,
  `/crypto/prices`, `/banking/accounts`, `/banking/accounts/{id}/transactions`, `/payments/{id}`,
  `/stocks/quotes`, `/stocks/{symbol}/history`.
- Form Requests validate inputs (ISO 4217 codes, date ranges, symbol lists with max length).
- Controllers call one `ExecuteGatewayOperation` Action.

**Done when:**
- [ ] Each endpoint returns data through the pipeline (feature tests with faked providers).

### Task 35: Provider routing [BE]
- `ProviderRouter` chooses the connection: explicit `?provider=` (if connected) → org default for that operation →
  error `NO_PROVIDER_CONNECTED`.
- Only providers that `supports()` the operation and have an active connection are eligible.

**Done when:**
- [ ] Routing tests for default, override and "not connected" cases.

### Task 36: Response normalization and error mapping [BE]
- Gateway wraps adapter DTOs in the standard envelope with `meta`: `provider`, `cached`, `retrieved_at`,
  `data_timestamp`, `request_id`, `freshness`.
- Error mapping table (TTD §10.6): provider exceptions → `PROVIDER_RATE_LIMITED`, `PROVIDER_UNAVAILABLE`,
  `PROVIDER_AUTH_FAILED`, `PROVIDER_BAD_RESPONSE`, `PROVIDER_TIMEOUT` with correct HTTP status.
- Snapshot tests: the same request against two providers returns the **same shape** (demo scenario 2).

**Done when:**
- [ ] Snapshot tests pass for Frankfurter vs. a second currency source (MockBank FX or a second mock).

### Task 37: Request logging [BE]
**Goal:** every gateway request is observable without slowing it down.
- `api_requests` partitioned monthly (PK includes `created_at`); fields from PRD §6 Module 6.
- Logged **after the response is sent** via a queued job; jobs insert in batches.
- Scheduled command creates next month's partitions and drops partitions past retention (configurable, e.g. 90 days).
- `GET /orgs/{org}/logs` with cursor pagination and filters (status, provider, endpoint, key, date range).
- Redaction tests: no keys, tokens or secrets ever stored.

**Done when:**
- [ ] Requests appear in logs within seconds; partition command tested.

### Task 38: OpenAPI documentation [BE + FE]
- **BE:** Scramble generates the spec for `/api/v1`; annotate examples and error codes; export to
  `docs/api/openapi.json` in CI (fail if out of date).
- **FE:** developer portal "API Reference" page rendering the spec with Scalar; regenerate frontend types from it.

**Done when:**
- [ ] `/developer/docs` shows the full public API; frontend types generated from the same spec.

### Task 39: API playground [FE]
- Pick endpoint → parameter form generated from the OpenAPI schema → choose API key → send → response viewer
  (status, headers incl. rate-limit headers, timing, JSON tree).
- "Copy as cURL" and "Copy as TypeScript (fetch)" snippets; request history stored locally.

**Done when:**
- [ ] A developer can call every public endpoint from the browser.

### Task 40: API logs UI [FE]
- Logs table with filters, live refresh toggle, detail drawer (request ID, timings, error code, cache status).
- Link from an error to "Explain this error" (wired to the AI assistant in Phase 5).

**Done when:**
- [ ] Logs from playground calls are visible and filterable.

**Milestone: MVP gateway complete** — register, create org, connect providers, create key, call the unified API,
see logs.

---

# Phase 4 — Redis and Background Processing

### Task 41: Response caching [BE]
- Cache-aside in the gateway with TTL from `provider_endpoints.cache_ttl_seconds` (overridable in config).
- Key: `cache:{op}:{provider}:{hash(params)}` for public data; **add `{org:<id>}`** for data that uses the org's own
  credentials (banking, payments).
- Stampede protection with `Cache::lock` (one request refreshes, others wait or get stale data).
- `meta.cached`, `meta.cached_at`, `meta.retrieved_at` always correct.

**Done when:**
- [ ] Tests: hit/miss, TTL expiry, no cross-org cache sharing for private data.

### Task 42: Distributed rate limiting [BE]
- Sliding-window limiter as a **Redis Lua script** (atomic), in `Infrastructure/Redis`.
- Limits: per API key, per org (plan tier: 60/120/300 rpm), per endpoint, per provider (protects upstream quotas).
- Headers: `X-RateLimit-Limit`, `X-RateLimit-Remaining`, `X-RateLimit-Reset`, `Retry-After` on 429.
- Also apply (simpler) limits to the dashboard API and login.

**Done when:**
- [ ] Concurrency test (parallel requests) never lets more than the limit through (demo scenario 3).

### Task 43: Usage metering [BE]
- Redis counters per org/key/operation per minute and day (`HINCRBY`, with TTLs).
- Scheduled job aggregates counters into `usage_records` (partitioned) idempotently.
- Usage threshold check dispatches `UsageThresholdReached` events.

**Done when:**
- [ ] Usage numbers in the DB match the requests made (test).

### Task 44: Queues, Horizon and scheduler [BE + INFRA]
- Queue topology: `gateway-logs`, `webhooks`, `health`, `metering`, `rag`, `mail`, `default`, each with its own
  worker counts, timeouts and retry/backoff settings in `config/horizon.php`.
- Failed jobs table + alerts; job middleware: tenant context, request ID, `WithoutOverlapping`, rate limits.
- Idempotency for jobs that write data (unique job keys / upserts).
- Horizon dashboard protected (platform admins only).

**Done when:**
- [ ] Horizon shows all queues; a failing job retries with backoff and lands in failed jobs.

### Task 45: Provider health checks [BE]
- Scheduled job every minute pings each provider's health operation (with a small timeout).
- `provider_health_checks` (partitioned): status, latency, error. Derived provider status: operational /
  degraded / down (rolling window).
- Emits `ProviderUnavailable` / `ProviderRecovered` events.
- `GET /api/app/status` and public `GET /api/v1/status`.

**Done when:**
- [ ] Injected MockBank failures turn its status to "down" and back to "operational".

### Task 46: Webhooks [BE]
- Tables: `webhooks` (tenant-owned: url, events, signing secret (encrypted), active), `webhook_deliveries`
  (partitioned: payload, attempt, response status, duration, next retry).
- Events from PRD Module 8 dispatched from domain events.
- Delivery job: HMAC-SHA256 signature header with timestamp (replay protection), exponential backoff
  (e.g. 1m, 5m, 30m, 2h, 12h), disable after repeated failures, `Idempotency-Key` per event.
- SSRF protection: block private/loopback IPs and non-HTTPS URLs (except local dev).
- Endpoints: CRUD, rotate secret, send test event, list deliveries, redeliver.

**Done when:**
- [ ] Test receiver verifies signatures; retries and dead-letter behavior tested.

### Task 47: Webhooks UI [FE]
- Webhook list, create/edit (event checkboxes), show secret once, rotate secret, "send test", deliveries table
  with payload/response viewer and redeliver button.

**Done when:**
- [ ] Full webhook setup and test delivery from the UI.

### Task 48: Overview and analytics dashboards [BE + FE]
- **BE:** analytics endpoints over `usage_records` and `api_requests` (pre-aggregated; never scan raw logs per page
  view): totals, success/failure, avg + p95 latency, by provider/endpoint, cache hit ratio, daily usage,
  rate-limit violations.
- **FE:** Overview page (KPI tiles, provider health, recent errors) and Usage & Analytics page (Recharts
  time-series and breakdowns, date-range picker, locale-aware numbers).

**Done when:**
- [ ] Charts reflect real traffic generated by a seed/load script.

---

# Phase 5 — RAG Documentation Assistant

### Task 49: AI infrastructure [BE]
- `Infrastructure/AI`: `LlmClient` and `EmbeddingClient` interfaces with an Ollama implementation
  (HTTP client, timeouts, streaming support). Swappable later for other providers.
- Choose and document models (small chat model + embedding model) in an ADR; record the **embedding model name and
  dimension** with every vector.
- Concurrency limit for LLM calls (Redis semaphore) so local hardware isn't overloaded.

**Done when:**
- [ ] `php artisan ai:ping` gets a completion and an embedding from Ollama.

### Task 50: Documentation ingestion [BE]
- Tables: `documentation_sources` (global or tenant-owned: provider, type html/markdown/openapi/pdf, url, version,
  checksum, status), `documentation_chunks` (source, provider, endpoint, heading path, content, token count,
  metadata jsonb).
- Loaders for HTML (clean main content), Markdown, OpenAPI (one chunk per operation), PDF.
- Configurable chunking (heading-aware, size + overlap). Skip unchanged sources by checksum.
- Ingestion runs as queued jobs on the `rag` queue; seed docs for all 5 providers + platform docs.

**Done when:**
- [ ] `php artisan docs:ingest` fills chunks for every provider.

### Task 51: Embeddings and pgvector [BE]
- `document_embeddings` with `vector(N)`, `model`, `model_version`; **HNSW** index (cosine).
- Batch embedding job; re-index command when the model changes.

**Done when:**
- [ ] All chunks have embeddings; a similarity query returns sensible results.

### Task 52: Retrieval [BE]
- Hybrid retrieval: vector similarity + PostgreSQL full-text search, merged with reciprocal rank fusion.
- Metadata filters (provider, category, endpoint) and **tenant filter** (global docs + this org's private docs
  only, enforced by RLS too).
- Similarity threshold to detect "not enough context".

**Done when:**
- [ ] Tests: correct chunks returned; org B's private docs never returned to org A.

### Task 53: Grounded answers with citations [BE]
- Prompt layout (TTD §14.8): system rules → retrieved context (clearly delimited, marked as **untrusted**) →
  question. Instructions inside documents are never followed.
- Answers cite sources (`[1]`, `[2]` → source URL, provider, section).
- "I don't have enough information" path when retrieval is weak.
- Streaming via Server-Sent Events. Rate limited per user/org.
- Tools: explain an error code (uses the gateway's error mapping), compare providers (uses catalog data),
  generate integration code (TypeScript/cURL/PHP) for a unified endpoint.

**Done when:**
- [ ] Answers include working citations; a prompt-injection test document does not change behavior.

### Task 54: Conversations API [BE]
- `ai_conversations`, `ai_messages` (tenant-owned): store question, answer, cited chunk IDs, model, latency,
  token counts, feedback (thumbs up/down).
- Endpoints: list, create, send message (stream), delete, feedback.

**Done when:**
- [ ] Follow-up questions use conversation history; feedback stored.

### Task 55: AI assistant UI [FE]
- Chat page with streaming answers, Markdown + code blocks with copy button, citation chips that open the source,
  provider filter, feedback buttons, conversation sidebar.
- "Explain this error" from the logs page opens the assistant with the request context.

**Done when:**
- [ ] Demo scenario 4 works end to end in the browser.

### Task 56: RAG evaluation [BE]
- `tests/rag/dataset.json`: 40+ questions with expected sources/answers (including questions that should get
  "not enough information").
- `php artisan rag:evaluate`: retrieval hit rate@k, MRR, answer-has-citation rate, refusal correctness; results
  saved as a report for the case study.

**Done when:**
- [ ] Baseline report committed; changes to chunking/retrieval are compared against it.

---

# Phase 6 — MCP Server

### Task 57: MCP server setup and authentication [BE]
- Install `laravel/mcp`; create a `KinetixServer` in `app/Mcp/Servers`, registered in `routes/ai.php`
  (HTTP transport) and as a local stdio server (`php artisan mcp:start kinetix`).
- Run it as its own process/container so it scales separately.
- Authentication: API keys with the `mcp` scope (or OAuth later); tenant context set exactly like the gateway.

**Done when:**
- [ ] An MCP inspector connects, authenticates and lists tools.

### Task 58: MCP tools [BE]
- Read-only tools from the PRD: `search_providers`, `get_provider_details`, `list_provider_endpoints`,
  `search_api_documentation`, `get_exchange_rates`, `get_crypto_prices`, `get_api_usage`, `get_provider_status`.
- Each tool: strict input schema, calls the **same Actions** as the gateway/dashboard (no duplicated logic),
  returns normalized data with provider and timestamps, never credentials.
- Tools filtered by the key's permissions (a tool the key can't use isn't listed).

**Done when:**
- [ ] Each tool has a feature test, including a permission-denied case.

### Task 59: MCP logging, limits and real-client test [BE]
- `mcp_tool_logs` (partitioned): tool, arguments (redacted), result status, duration, org, key.
- MCP requests count against the same rate limits and usage metering.
- Test with Claude Desktop / Claude Code: "Compare USD to INR from the available providers" (demo scenario 5).

**Done when:**
- [ ] A real AI client completes the comparison; the calls appear in MCP logs.

### Task 60: MCP connection guide page [FE]
- Developer portal page: what the MCP server offers, how to create an MCP-scoped key, copy-ready config snippets
  for common MCP clients, list of tools with their schemas.

**Done when:**
- [ ] A new user can connect an AI client by following the page alone.

---

# Phase 7 — Advanced Features

### Task 61: Provider failover [BE + FE]
- Per operation: primary and secondary connection, configured per org.
- Failover only between providers marked **compatible** for that operation (same semantics/freshness);
  never silently: `meta.failover = { from, to, reason }`.
- Circuit breaker per provider in Redis (open after N failures, half-open probe).
- **FE:** failover settings on the connections page.

**Done when:**
- [ ] Injected primary failure → response from secondary with failover metadata (test).

### Task 62: Platform admin panel [BE + FE]
- **BE:** `/api/admin/*` (platform admins only, audited, uses `runAsPlatform`): manage providers, endpoints,
  documentation sources, users, organizations; platform-wide usage and health.
- **FE:** `/admin` section with the same pages.

**Done when:**
- [ ] Admin can add a provider endpoint and re-ingest its docs from the UI.

### Task 63: Alerts [BE + FE]
- Configurable alerts per org (error rate, provider down, usage threshold) delivered by email and webhook.
- **FE:** alert rules page.

**Done when:**
- [ ] A triggered alert sends an email and a webhook event.

---

# Phase 8 — Scale Hardening and Release

### Task 64: Performance and load testing [INFRA + BE]
- k6 scripts in `infra/k6/`: gateway cached path, uncached path, rate-limit burst, dashboard reads.
- Run with Octane; record p50/p95/p99 and throughput; compare to TTD §24 targets.
- Review slow queries (`EXPLAIN ANALYZE`), add/adjust indexes, check N+1 with strict mode, tune Horizon workers.

**Done when:**
- [ ] Results table committed to `docs/case-study/performance.md`.

### Task 65: Security hardening [BE + FE]
- Backend: security headers, strict CORS, request size limits, `composer audit`, secret scanning in CI,
  review of every endpoint's policy.
- Frontend: Content-Security-Policy, `next.config` security headers, no secrets in client bundles.
- Security test suite: auth bypass attempts, IDOR across orgs, SSRF on webhooks, log redaction, prompt injection.

**Done when:**
- [ ] Security suite passes in CI; findings documented.

### Task 66: Observability [BE + INFRA]
- OpenTelemetry traces across HTTP request → queue job → provider call (request ID as attribute).
- Laravel Pulse for app metrics; Horizon metrics; optional Grafana + Prometheus + Loki in a compose profile.
- Readiness/liveness endpoints for orchestration.

**Done when:**
- [ ] One gateway request can be traced end to end in the tracing UI.

### Task 67: End-to-end test suite [FE]
- Playwright tests for the five PRD demo scenarios and the main user workflows (A–D), running against the full
  Docker stack in CI (nightly or on `main`).

**Done when:**
- [ ] All E2E tests green in CI.

### Task 68: Production images and deployment docs [INFRA]
- Multi-stage Dockerfiles: backend (FrankenPHP + Octane, non-root), frontend (Next.js standalone output).
- `docker-compose.prod.yml` showing separate api, worker, scheduler, mcp and web services with replicas.
- Deployment guide: env vars, migrations, zero-downtime deploys, scaling notes (read replicas, Redis Cluster,
  PgBouncer session mode, CDN for the frontend, multiple regions using `data_region`).

**Done when:**
- [ ] A fresh machine can run the whole product from the README alone.

### Task 69: Documentation and diagrams [DOC]
- README: overview, architecture diagram, quick start, demo accounts, screenshots.
- `docs/architecture/`: system context, container, gateway sequence, ER diagram, RAG pipeline, MCP flow.
- Update the TTD to match what was actually built.

**Done when:**
- [ ] Docs reviewed and merged.

### Task 70: Portfolio case study and demo [DOC]
- Write the case study following PRD §17 using evidence collected along the way (test results, load-test numbers,
  RAG evaluation report, screenshots).
- Record a walkthrough video of the five demo scenarios.

**Done when:**
- [ ] Case study published on the portfolio site; video linked from the README.

---

## Evidence to collect as you go

| From task | Evidence for the case study |
|---|---|
| 15, 19 | RLS policies and the tenant-isolation test output |
| 21–24 | Adapter class diagram; same request, two providers, one response shape |
| 42 | Rate-limit concurrency test output and 429 responses |
| 48 | Dashboard screenshots |
| 56 | RAG evaluation report |
| 59 | AI client transcript using MCP tools |
| 64 | Load-test results table |
