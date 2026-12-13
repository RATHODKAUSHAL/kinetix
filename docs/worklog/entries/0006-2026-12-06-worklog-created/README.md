# 0006 — Worklog created

| Field | Value |
|---|---|
| **Date** | 2026-12-06 |
| **Plan task** | — |
| **Type** | docs |
| **Area** | docs |
| **Done by** | Claude (requested by developer) |
| **Status** | done |
| **Commit / PR** | not committed yet |

## Summary
Created `docs/worklog/` to record every change to the project, one folder per change, and back-filled entries
0001–0005 for the work done before it existed.

## Changes
- `docs/worklog/README.md`: how the worklog works and its rules.
- `docs/worklog/_TEMPLATE.md`: template for new entries.
- `docs/worklog/INDEX.md`: list of all entries.
- `docs/worklog/entries/0001` to `0006`: first entries.

## Decisions
- One folder per change (`NNNN-YYYY-MM-DD-slug/README.md`) instead of one big file, so the log stays easy to
  browse as the project grows. Extra files (screenshots, outputs) go in the same folder.
- From now on, every change (by the developer or by Claude) gets a worklog entry committed together with the change.

## Verification
- [x] Folder structure and INDEX links checked.
