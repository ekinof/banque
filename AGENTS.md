# AGENTS.md

Banking application. Monorepo with two apps, each with its own `AGENTS.md`:

- `api/`: Symfony API (PHP), see `api/AGENTS.md`;
- `front/`: Vue 3 SPA (TypeScript, Vite, pnpm), see `front/AGENTS.md`.

Read the `AGENTS.md` of the app you change in addition to this one.

## Agent files

Instructions and configuration for coding agents are tool-agnostic:

- project knowledge goes in `AGENTS.md` files (this one, `api/AGENTS.md`,
  `front/AGENTS.md`);
- shared agent configuration goes in `.agents/` (see `.agents/README.md`).

Read every file in `.agents/rules/` before you change the project. They apply
to every agent and every model.

## Architecture

Everything runs in Docker Compose. Nothing (PHP, Composer, Node, pnpm) is
installed on the host.

| Service    | Role                                                 | Host access                      |
|------------|------------------------------------------------------|----------------------------------|
| `php`      | FrankenPHP: Caddy + Symfony worker, serves the front | https://localhost:2443           |
| `node`     | Vite dev server, dev only                            | through `php`, not exposed       |
| `database` | PostgreSQL 19                                        | `127.0.0.1:25432`                |
| `valkey`   | Valkey 9.2 (Redis protocol): cache, rate limit, etc. | `127.0.0.1:26379`                |

One origin serves the API and the front. Caddy (`api/frankenphp/Caddyfile`)
sends `/api/*` to Symfony and every other path to the front: the Vite dev server
in dev, the built files in prod. There is no CORS. Don't add an API route
outside `/api`, and don't add a front route under `/api`.

Compose files:

- `compose.yaml`: shared configuration;
- `compose.override.yaml`: dev, loaded automatically (ports 2080/2443, `node`
  service, Xdebug off by default);
- `compose.prod.yaml`: prod, one image with Symfony and the built front.

## Commands

`make` lists the shortcuts of the `Makefile` (Docker, Symfony, code quality,
front). The underlying commands:

```bash
docker compose up --wait                  # start
docker compose down --remove-orphans      # stop
docker compose exec php bin/console ...   # Symfony
docker compose exec php composer ...      # PHP dependencies
docker compose exec node pnpm ...         # front dependencies and scripts
docker compose logs -f php                # logs
```

Files created inside the `php` container belong to root on the host. Fix the
owner with:

```bash
docker compose run --rm --no-deps --entrypoint "" php chown -R "$(id -u):$(id -g)" .
```

## Git

Follow `.agents/rules/git-rules.md`: branches, Conventional Commits (types,
scopes, format) and what a commit may contain.

## Security

This application handles banking data. These rules apply to both apps:

- Authentication is stateless (JWT or similar). Tokens travel in `HttpOnly`,
  `Secure`, `SameSite=Strict` cookies set by the API. The front never reads,
  stores or sends a token itself: no `localStorage`, no `sessionStorage`, no
  `Authorization` header built in JavaScript.
- Never log or display secrets, tokens, passwords, full account numbers (IBAN)
  or card numbers.
- Secrets go in the Symfony vault or in environment variables, never in a
  committed file. The values in `compose.yaml` and `.env` are dev defaults.
- Validate all input on the API side, even if the front validates it too.
- Money amounts are never floats: use integers in minor units (cents) or
  decimal strings.

## Writing

These rules apply to comments, commit messages, docs and anything written for
the team:

- Everything written in the repository is in English: code, comments, commit
  messages, docs (`README.md`, `AGENTS.md`, `.agents/`), configuration and
  error messages for developers. Don't mix languages in a file or a sentence.
  Text shown to the users of the application is the exception: it is in
  French.
- Write plain, factual English, because many readers aren't native speakers.
  Write one idea per sentence and use verbs in their everyday sense. Repeat the
  noun instead of using a pronoun that makes the reader look back.
- State facts, not how good they are. Avoid words like "robust", "seamless",
  "powerful" or "simply", exclamation marks and emoji.
- Start with what changes for the reader, then explain why. Don't repeat what
  the code or the diff already shows.
- Use commas, colons and parentheses, not em-dashes.
- A commit message says what changed in one line, plus a sentence or two when
  the reason isn't obvious.

## Code

- Write a comment only for what the code can't say, such as a reason, a
  reference to a spec or a non-obvious constraint. Don't narrate the code.
- Fix a bug by writing a test that reproduces it first.
- Keep the diff to what the task needs: no unrelated renames, reformatting or
  refactoring.
- Follow `.editorconfig`: 4 spaces by default, 2 spaces in `front/`, Compose and
  GitHub files, tabs in `Dockerfile`, `Caddyfile` and shell scripts.
