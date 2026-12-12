# AGENTS.md (front)

Vue 3 single-page application of the banking application. Read the root
`AGENTS.md` first.

`package.json` gives the versions. The stack: Vue 3, TypeScript, Vite, Vue
Router, Pinia, Vitest, oxlint, ESLint and Prettier.

## Commands

The package manager is pnpm, never npm or yarn. Run it in the `node` container:

```bash
docker compose exec node pnpm add <package>        # dependency
docker compose exec node pnpm add -D <package>     # dev dependency
docker compose exec node pnpm lint                 # oxlint + ESLint (with --fix)
docker compose exec node pnpm format               # Prettier
docker compose exec node pnpm type-check           # vue-tsc
docker compose exec node pnpm test:unit            # Vitest (watch mode)
docker compose exec node pnpm exec vitest run      # Vitest (single run, as in CI)
```

The pnpm version is set in three places: `packageManager` in `package.json`,
`front/Dockerfile` and `api/Dockerfile`. Change all three together.

## Calling the API

- The API is on the same origin, under `/api`. Call relative URLs
  (`/api/accounts`), never a hard-coded host or port. There is no CORS and no
  Vite proxy: Caddy routes the requests.
- Authentication uses `HttpOnly` cookies set by the API. The browser sends them;
  the front code never sees the token. Never store a token in `localStorage`,
  `sessionStorage`, a Pinia store or a cookie readable by JavaScript.
- Send credentials with same-origin requests (the `fetch` default). On a `401`
  response, try the refresh endpoint once, then send the user to the login
  page.
- Type API responses with TypeScript interfaces. Don't use `any`.

## Code

- Components use `<script setup lang="ts">` and the Composition API. Don't use
  the Options API.
- Stores are Pinia setup stores (`defineStore('name', () => { ... })`) in
  `src/stores/`. A store holds display data (user name, roles, selected
  account), never a token or a secret.
- Import from `src` with the `@/` alias.
- Prettier sets the style: no semicolons, single quotes, 100 characters per
  line. Don't format by hand: run `pnpm format`.
- Money amounts come from the API as integers in minor units (cents) or decimal
  strings. Don't compute with floats. Format amounts and dates with `Intl`
  (`fr-FR`).
- Don't render API data with `v-html`.

## Tests

- Unit tests use Vitest and `@vue/test-utils`. Put them in a `__tests__/`
  directory next to the code they test, named `*.spec.ts`.
- The CI runs oxlint, ESLint, `type-check`, `vitest run` and the build. Run the
  same checks before you commit.

## Build

- `pnpm build` runs the type check and the Vite build. `pnpm build-only` runs
  the Vite build alone; the prod Docker image uses it.
- The prod image serves `dist/` with Caddy. Files in `dist/assets/` are cached
  for one year, so they must keep the content hash that Vite adds to their
  names.
