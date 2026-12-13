# 0011 — Security update: Laravel 13.46.0 and Guzzle 8.7.0

| Field | Value |
|---|---|
| **Date** | 2026-12-13 |
| **Plan task** | — (security maintenance during Task 3) |
| **Type** | fix |
| **Area** | backend |
| **Done by** | Claude (approved by Developer) |
| **Status** | done |
| **Commit / PR** | not committed yet |

## Summary
Updated `laravel/framework` and `guzzlehttp/guzzle` to clear the security advisories `composer audit` reported.
`composer audit` now finds no vulnerability advisories.

## Changes
- `laravel/framework` v13.45.0 → **v13.46.0**. Fixes 4 medium advisories:
  - GHSA-4829-mfp9-g3rr: operator injection in two-argument `whereRelation()`, `wherePivot()`, `whereNot()`
  - GHSA-mgcq-m6gm-6rf9 and GHSA-584h-q53v-xhgf: `X-Forwarded-Prefix` from trusted proxies could put another host
    into generated URLs and password-reset links
  - GHSA-95r9-r7qm-3h5q: memory exhaustion in validation messages with wildcard array keys
- `guzzlehttp/guzzle` 8.6.2 → **8.7.0** (low: GHSA-q8xj-qg45-4pvq, response header parsing); `guzzlehttp/psr7`
  3.6.0 → 3.6.1.
- Patch/minor updates pulled in with them: `symfony/*` 7.4.2x → 7.4.26, `symfony/polyfill-*` → 1.44.1,
  `laravel/prompts` 0.3.29, `league/commonmark` 2.10.12, `webmozart/assert` 2.6.0.
- Only `kinetix-backend/composer.lock` changed; `composer.json` constraints are unchanged.

## Commands run
```bash
cd kinetix-backend
composer update laravel/framework guzzlehttp/guzzle --with-dependencies --no-interaction
composer audit
composer check
```

## Verification
- [x] `composer audit`: "No security vulnerability advisories found."
- [x] `composer check`: Pint passed, Rector 0 changes, Larastan 0 errors, 13 tests passed.
- [x] Running dev server: `/api/health` 200.

## Follow-ups
- [ ] `composer audit` still exits with code 1, because of one **abandoned** (not vulnerable) package:
      `symplify/rule-doc-generator-contracts`, a dev-only dependency of `driftingly/rector-laravel`, with no
      replacement. Composer 2.7 fails the audit on abandoned packages by default. Decide in Task 7 (CI) whether
      to set `"config": {"audit": {"abandoned": "report"}}` in `composer.json`, so that only real vulnerabilities fail
      the build. Not changed yet: that is a team decision about how strict the audit should be.
