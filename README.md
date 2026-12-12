# Banque

Banking application. Monorepo:

- `api/`: Symfony 8.2 API on PHP 8.5, served by [FrankenPHP](https://frankenphp.dev) (Caddy)
- `front/`: Vue 3 + TypeScript single-page application (Vite, Vue Router, Pinia), managed with pnpm

Services: `php` (Caddy + Symfony), `node` (Vite dev server, dev only), `database` (PostgreSQL 19),
`valkey` (Valkey 9.2).

## Routing

One origin: Caddy sends `/api/*` to Symfony and every other path to the front (the Vite dev server
in dev, the built files in prod). There is no CORS.

## Requirements

- Docker Compose v2.24+

## Getting started

```bash
docker compose build --pull --no-cache
docker compose up --wait
```

| URL                                 | Service                                            |
|-------------------------------------|----------------------------------------------------|
| <https://localhost:2443>            | front (accept the auto-generated TLS certificate) |
| <https://localhost:2443/api/health> | API                                                |
| `127.0.0.1:25432`                   | PostgreSQL (`app` / `!ChangeMe!`)                  |
| `127.0.0.1:26379`                   | Valkey                                             |

Change the ports with `HTTP_PORT`, `HTTPS_PORT`, `POSTGRES_PORT` and `VALKEY_PORT`.
If your UID isn't 1000: `HOST_UID=$(id -u) HOST_GID=$(id -g) docker compose up --wait`.

Stop: `docker compose down --remove-orphans`

## Common commands

`make` lists all the shortcuts. The main ones:

```bash
make up / make down          # start / stop
make sf c=about              # bin/console
make composer c='req ...'    # Composer
make pnpm c='add ...'        # pnpm (front)
make style.check             # PHPStan, PHP_CodeSniffer, Rector, PHPArkitect
make style.fix               # fix the code style and apply Rector
make front.check             # oxlint, ESLint, vue-tsc, Vitest
```

Xdebug is off by default, because it slows PHP down. To debug: `make xdebug.on`, then
`make xdebug.off`.

## Environments

- `compose.yaml`: shared configuration
- `compose.override.yaml`: development, loaded automatically
- `compose.prod.yaml`: production, one image with Symfony and the built front:
  `docker compose -f compose.yaml -f compose.prod.yaml up --wait`

## Conventions

Commit messages follow [Conventional Commits](https://www.conventionalcommits.org/): see
`.agents/rules/git-rules.md`. Work branch: `dev`. Stable branch: `main`.

The rules for coding agents are in the `AGENTS.md` files and in `.agents/`.

## Security

To report a vulnerability, see [SECURITY.md](SECURITY.md). Don't open a public issue.

## License

[MIT](LICENSE). Based on the [dunglas/symfony-docker](https://github.com/dunglas/symfony-docker)
template (MIT).
