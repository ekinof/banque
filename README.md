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

```bash
docker compose exec php bin/console ...    # Symfony
docker compose exec php composer ...       # dépendances PHP
docker compose exec node pnpm ...          # dépendances / scripts front
docker compose exec node pnpm lint         # oxlint + ESLint
docker compose exec node pnpm test:unit    # Vitest
```

Xdebug : `XDEBUG_MODE=debug docker compose up --wait`

## Environnements

- `compose.yaml` : configuration commune
- `compose.override.yaml` : développement, chargé automatiquement
- `compose.prod.yaml` : production, une seule image (Symfony + front buildé) :
  `docker compose -f compose.yaml -f compose.prod.yaml up --wait`

## Conventions

Commits au format [Conventional Commits](https://www.conventionalcommits.org/). Branche de travail : `dev`, branche stable : `main`.

Basé sur le template [dunglas/symfony-docker](https://github.com/dunglas/symfony-docker) (MIT).
