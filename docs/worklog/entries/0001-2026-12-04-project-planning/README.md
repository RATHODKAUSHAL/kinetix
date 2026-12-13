# 0001 — Project planning and implementation plan

| Field | Value |
|---|---|
| **Date** | 2026-12-04 |
| **Plan task** | — (before Task 1) |
| **Type** | docs / decision |
| **Area** | all |
| **Done by** | Developer + Claude |
| **Status** | done |
| **Commit / PR** | not committed yet |

## Summary
Reviewed the PRD and TTD, decided on the stack, and wrote a 70-task, step-by-step implementation plan.

## Changes
- `Documents/PRD.md`, `Documents/TTD.md`: existing source documents (written before this worklog).
- `Documents/IMPLEMENTATION_PLAN.md`: new. 70 tasks in 9 phases, each tagged [BE]/[FE]/[INFRA]/[DOC] with
  steps and "Done when" checks. Includes the "designing for millions of users" rules and the backend/frontend
  folder structures.

## Decisions
- **Backend is Laravel, frontend is Next.js (TypeScript).** This replaces the TTD's Next.js Route Handlers
  backend. To be recorded as ADR-014 (Task 8); the TTD will be updated in Task 69.
- Code and structure are built as if the product will serve millions of users across countries, even though it
  is a portfolio project.
- Key technical choices: Sanctum SPA auth, Horizon (Redis queues) instead of BullMQ, `laravel/mcp` for the MCP
  server, UUIDv7 IDs, PostgreSQL RLS + application scopes for tenant isolation, `kx_live_` / `kx_test_` API key
  prefixes, decimal strings for money in JSON.

## Problems and fixes
- Gaps found in the PRD/TTD: Prisma + RLS needed a per-transaction tenant wrapper (no longer relevant with
  Laravel, but RLS tenant context is handled in Task 15); the cache key had no provider/org; Mock Stock provider
  was missing from TTD Phase 2. All addressed in the plan.

## Follow-ups
- [ ] Update the plan text to match the real setup: npm (not pnpm), folders `kinetix-backend/` and
      `kinetix-frontend/`, ports 8000/3000.
- [ ] Write ADRs (Task 8).
