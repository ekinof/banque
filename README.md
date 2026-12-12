# Banque

Application Symfony 8.2 / PHP 8.6, servie par [FrankenPHP](https://frankenphp.dev) et Caddy dans Docker.

## Prérequis

- Docker Compose v2.10+

## Démarrage

```bash
docker compose build --pull --no-cache
docker compose up --wait
```

Puis ouvrir <https://localhost> et accepter le certificat TLS auto-généré.

Arrêt :

```bash
docker compose down --remove-orphans
```

## Environnements

- `compose.yaml` : configuration commune
- `compose.override.yaml` : développement (Xdebug, hot reload, worker en mode watch), chargé automatiquement
- `compose.prod.yaml` : production (`docker compose -f compose.yaml -f compose.prod.yaml up --wait`)

Xdebug : `XDEBUG_MODE=debug docker compose up --wait`

## Conventions

Commits au format [Conventional Commits](https://www.conventionalcommits.org/). Branche de travail : `dev`, branche stable : `main`.

Basé sur le template [dunglas/symfony-docker](https://github.com/dunglas/symfony-docker) (MIT).
