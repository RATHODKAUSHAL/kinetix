# 0004 — Next.js frontend setup

| Field | Value |
|---|---|
| **Date** | 2026-12-04 |
| **Plan task** | Task 5: Set up the Next.js project |
| **Type** | setup |
| **Area** | frontend |
| **Done by** | Developer (commands written by Claude) |
| **Status** | partially done (dev tooling not installed yet) |
| **Commit / PR** | not committed yet |

## Summary
Created the Next.js + TypeScript app in `kinetix-frontend/` with Tailwind, shadcn/ui and the main application
libraries, using **npm**.

## Changes
- `kinetix-frontend/`: Next.js **16.5**, React **19.3**, TypeScript, App Router, `src/` folder, Tailwind 4, ESLint.
- shadcn/ui initialized (`components.json`) with components: button, input, label, card, dialog, dropdown-menu,
  table, sonner, badge, tabs, sheet, skeleton, form, select, separator, avatar, tooltip.
  shadcn now uses the `cn` package (replaces `clsx` + `tailwind-merge`).
- Libraries: `@tanstack/react-query` (+ devtools), `react-hook-form`, `zod`, `@hookform/resolvers`, `recharts`,
  `next-intl`, `next-themes`, `openapi-fetch`.
- `package.json` scripts: `dev` (port 3000), `typecheck`, `test` (Vitest), `format` (Prettier),
  `api:generate` (OpenAPI → TypeScript types).
- `tsconfig.json`: `noUncheckedIndexedAccess: true`.
- `.prettierrc`, `vitest.config.ts`, `vitest.setup.ts`, `.env.local` (`NEXT_PUBLIC_API_URL`).
- Folders: `src/features`, `src/lib/api`, `src/lib/utils`, `src/i18n`, `src/messages`, `src/components/shared`, `e2e`.

## Commands run
```bash
cd /var/www/Projects/Kinetix
npx create-next-app@latest kinetix-frontend --ts --tailwind --eslint --app --src-dir \
  --import-alias "@/*" --use-npm --yes
cd kinetix-frontend
npx shadcn@latest init
npx shadcn@latest add button input label card dialog dropdown-menu table sonner badge tabs sheet \
  skeleton form select separator avatar tooltip
npm install @tanstack/react-query @tanstack/react-query-devtools react-hook-form zod \
  @hookform/resolvers recharts next-intl next-themes openapi-fetch
# set scripts, created config files and folders
```

## Decisions
- **npm instead of pnpm** (developer preference).
- Folder named `kinetix-frontend/` instead of `frontend/` from the plan.

## Problems and fixes
- `.env.local` and the `api:generate` script first pointed at port 8010; changed to 8000 (entry 0005).

## Verification
- [x] `npm run lint` passes.
- [ ] `npm run typecheck` fails: `vitest.config.ts` imports packages that are not installed yet (see follow-ups).
- [ ] `npm run build` not run yet.

## Follow-ups
- [ ] Install dev tooling (plan step D5):
      `npm install -D openapi-typescript prettier prettier-plugin-tailwindcss vitest @vitejs/plugin-react
      vite-tsconfig-paths jsdom @testing-library/react @testing-library/jest-dom @playwright/test`
      then `npx playwright install chromium`.
- [ ] Both `src/lib/utils.ts` and `src/lib/utils/` exist; rename the folder or move the file to avoid confusion.
