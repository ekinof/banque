# Banque

Monorepo :

- `api/` : API Symfony 8.2 / PHP 8.5, servie par [FrankenPHP](https://frankenphp.dev) (Caddy)
- `front/` : SPA Vue 3 + TypeScript (Vite, Vue Router, Pinia), gérée avec pnpm

Services : `php` (Caddy + Symfony), `node` (serveur Vite, dev uniquement), `database` (PostgreSQL 19), `valkey` (Valkey 9.2).

## Routage

Une seule origine : Caddy envoie `/api/*` à Symfony et tout le reste au front
(serveur Vite en dev, fichiers buildés en prod). Pas de CORS.

## Prérequis

- Docker Compose v2.24+

## Démarrage

```bash
docker compose build --pull --no-cache
docker compose up --wait
```

| URL | Service |
|---|---|
| <https://localhost:2443> | front (accepter le certificat TLS auto-généré) |
| <https://localhost:2443/api/health> | API |
| `127.0.0.1:25432` | PostgreSQL (`app` / `!ChangeMe!`) |
| `127.0.0.1:26379` | Valkey |

Les ports se changent via `HTTP_PORT`, `HTTPS_PORT`, `POSTGRES_PORT`, `VALKEY_PORT`.
Si ton UID n'est pas 1000 : `HOST_UID=$(id -u) HOST_GID=$(id -g) docker compose up --wait`.

Arrêt : `docker compose down --remove-orphans`

## Commandes courantes

`make` liste tous les raccourcis. Les principaux :

```bash
make up / make down          # démarrer / arrêter
make sf c=about              # bin/console
make composer c='req ...'    # Composer
make pnpm c='add ...'        # pnpm (front)
make style.check             # PHPStan, PHP_CodeSniffer, Rector, PHPArkitect
make style.fix               # corrige le style et applique Rector
make front.check             # oxlint, ESLint, vue-tsc, Vitest
```

Xdebug est désactivé par défaut (il ralentit PHP). Pour déboguer : `make xdebug.on`, puis `make xdebug.off`.

## Environnements

- `compose.yaml` : configuration commune
- `compose.override.yaml` : développement, chargé automatiquement
- `compose.prod.yaml` : production, une seule image (Symfony + front buildé) :
  `docker compose -f compose.yaml -f compose.prod.yaml up --wait`

## Conventions

Commits au format [Conventional Commits](https://www.conventionalcommits.org/), voir `.agents/rules/git-rules.md`. Branche de travail : `dev`, branche stable : `main`.

Les règles destinées aux agents de code sont dans les `AGENTS.md` et dans `.agents/`.

Basé sur le template [dunglas/symfony-docker](https://github.com/dunglas/symfony-docker) (MIT).
