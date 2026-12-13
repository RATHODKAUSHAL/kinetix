# Kinetix Worklog

A record of **every change made to this project**: setup steps, configuration changes, features, fixes,
refactors and decisions, whether made by a developer or by Claude.

Git history shows *what* lines changed. The worklog records **why**, **how**, **which commands were run**,
**what went wrong** and **how to verify it**, so the project's history stays understandable as it grows.

## Folder layout

```
docs/worklog/
├── README.md            ← this guide
├── INDEX.md             ← one line per entry, newest at the bottom
├── _TEMPLATE.md         ← copy this for a new entry
└── entries/
    ├── 0001-2026-12-04-project-planning/
    │   └── README.md
    ├── 0002-2026-12-04-docker-infrastructure/
    │   └── README.md
    └── ...
```

- **One change = one folder.** Folder name: `NNNN-YYYY-MM-DD-short-slug`
  - `NNNN`: next number in sequence (0001, 0002, ...). Keeps folders in order even when several happen on one day.
  - `YYYY-MM-DD`: the date the work was done.
  - `short-slug`: 2–5 lowercase words with hyphens (for example, `api-key-management`).
- **The entry itself goes in `README.md`** inside that folder.
- **Extra material** (screenshots, command output, SQL, diagrams, load-test results) goes in the same folder
  next to the README, so everything about one change stays together.

## When to write an entry

Write an entry for:
- Each task from [Documents/IMPLEMENTATION_PLAN.md](../../Documents/IMPLEMENTATION_PLAN.md) (one or more entries per task).
- Any setup or configuration change (Docker, `.env` structure, ports, packages, tooling).
- Bug fixes, refactors, database migrations, dependency upgrades.
- Decisions that change the plan (also add an ADR in `docs/decisions/` if it is an architecture decision).

Small follow-up fixes to a change made the same day can be added to that change's entry under **Updates**
instead of creating a new folder.

## How to add an entry

1. Find the last number in [INDEX.md](INDEX.md).
2. Create `entries/NNNN-YYYY-MM-DD-slug/` and copy [_TEMPLATE.md](_TEMPLATE.md) into it as `README.md`.
3. Fill it in. Leave out sections that don't apply, but always keep **Summary**, **Changes** and **Verification**.
4. Add one line to [INDEX.md](INDEX.md).
5. Commit the entry together with the code change it describes.

## Rules

- **Never write secrets** (real passwords, API keys, tokens) in an entry. Local-only defaults may be named as such.
- **Never rewrite old entries** to hide mistakes. Add an **Updates** section or a new entry that fixes it.
- **Say who did the work:** `Developer`, `Claude`, or `Developer + Claude`.
- Keep entries short and factual. Link to files instead of pasting large code blocks.
