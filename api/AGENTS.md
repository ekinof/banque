# AGENTS.md (api)

Symfony API of the banking application. Read the root `AGENTS.md` first.

`composer.json` gives the versions of Symfony and PHP. `symfony.lock` lists the
recipes that ran. Check both before you assume that a package is installed.

## API

- Every route is under `/api`: `config/routes.yaml` adds the prefix to all
  controllers. Write `#[Route('/accounts')]`, not `#[Route('/api/accounts')]`.
- The API returns JSON only. It renders no HTML and serves no assets: the front
  is a separate app in `front/`.
- The API is stateless: don't store anything in the PHP session.
- `GET /api/health` (`HealthAction`) is used by the CI to check that the API
  answers.

## Installing packages

Before writing infrastructure code or adding a third-party library, check
whether a Symfony component does the job: Lock, Cache, HttpClient, Mailer,
Messenger, Scheduler, RateLimiter, Workflow... Usually there is one, and
`composer require` installs it.

Run Composer in the container: `docker compose exec php composer require ...`.

Flex recipes can add services to `compose.yaml` or `compose.override.yaml`.
PostgreSQL (`database`) and Valkey (`valkey`) are already defined there: remove
the services that a recipe adds a second time.

## Configuration

- Since Symfony 8.2, each component is configured at its own root key:
  `messenger:`, `cache:`, `mailer:`, `validation:`... not under `framework:` as
  in older versions.
- `config/reference.php` describes every option of the installed bundles, and
  `config/schema.json` is their JSON schema, which editors use and `lint:yaml`
  checks when `opis/json-schema` is installed. Both are regenerated when the
  container is rebuilt in debug mode. Read them instead of guessing an option.
- Don't set an option to its default value. `config/reference.php` shows the
  defaults.
- Prefer attributes to configuration files: `#[Route]`, `#[IsGranted]`,
  `#[AsCommand]`, `#[AsEventListener]`, `#[AsMessageHandler]`, `#[Autowire]`,
  `#[Target]`... Services are autowired and autoconfigured, so a service
  definition in YAML is the last resort.
- Map request data with `#[MapRequestPayload]` and `#[MapQueryString]` on the
  arguments of an action. These attributes deserialize and validate the data,
  unlike `json_decode()`.
- `.env` is committed and contains default values only. Secrets go in
  `.env.local`, which is ignored by git, or in the vault
  (`bin/console secrets:set`).
- Infrastructure URLs come from `compose.yaml`: `DATABASE_URL` (PostgreSQL) and
  `REDIS_URL` (Valkey).

## Running the app

- Run every command in the `php` container:
  `docker compose exec php bin/console ...`. The container has the environment
  variables of `compose.yaml`; a `bin/console` run on the host doesn't.
- FrankenPHP runs Symfony in worker mode: the kernel stays in memory between
  requests. Don't keep request data in static properties or in services that
  aren't reset (implement `ResetInterface` if needed). In dev the worker
  restarts when a file changes.
- Xdebug is installed in the dev image but off by default (`XDEBUG_MODE=off`),
  because it slows every request and every command down. Keep it off. Enable it
  only for the task that needs it, then disable it again:
  `make xdebug.on` / `make xdebug.off` for step debugging, or
  `-e XDEBUG_MODE=coverage` on the one command that computes code coverage.
- There's no need to clear the cache in dev: the kernel rebuilds what changed.
- When something fails, read `docker compose logs php` and `var/log/dev.log`
  before changing code.
- Makers (`bin/console make:*`) ask for missing arguments, and a
  non-interactive shell then waits forever. Pass all the arguments, with
  `--no-interaction`.

## Code quality

The CI runs these checks. Run them before you commit:

- `make style.check`: PHPStan (level 8), PHP_CodeSniffer (PSR-12 and Slevomat
  rules), Rector (dry run) and PHPArkitect;
- `make style.fix`: fixes the code style and applies the Rector changes.

The configuration files are `phpstan.dist.neon`, `phpcs.xml.dist`, `rector.php`
and `phparkitect.php`.

## Architecture

`src/` has three layers. A layer depends only on the layers before it, and
`phparkitect.php` checks the rules:

- `App\Domain`: entities, value objects, repository interfaces
  (`Domain\Repository\*Interface`). Depends on no framework, except the
  Doctrine mapping attributes and Symfony Uid.
- `App\Application`: use cases. `Command\*Command`, `Query\*Query`,
  `Handler\*Handler`, `DTO\*DTO`, and the interfaces that the infrastructure
  implements (`Contract\*Interface`).
- `App\Infrastructure`: everything that touches a framework or the outside
  world. Controllers are in `Infrastructure\Http\Controller`, handle one route
  in `__invoke()` and are named `*Action`. Doctrine repositories are in
  `Infrastructure\Persistence\Doctrine\Repository`, named `Doctrine*Repository`.

Commands, queries, handlers, DTOs, controllers and repositories are `final
readonly` classes.

## Tests

`symfony/test-pack` provides PHPUnit (not installed yet): run
`docker compose exec php bin/phpunit`. Extend `WebTestCase` to test HTTP
requests and `KernelTestCase` to test services. These helpers replace a lot of
setup code:

- `$client->loginUser($user)` instead of calling the login endpoint;
- `MessengerAssertionsTrait`: a message sent to an async transport isn't handled
  during a test. Call `consumeQueuedMessages()` and check what the handler did,
  such as the email it sent, or the handler stays untested;
- `#[UseRecord]` to record HTTP exchanges once and replay them, instead of
  calling real APIs;
- `ClockSensitiveTrait::mockTime()` to control the time.

## When a package gets in the way

These rules apply to bugs, missing features, slow code paths and APIs that make
the app write boilerplate, in Symfony or in any other package:

- Before you write a workaround, check that the problem is real. Reproduce it in
  a few lines, compare the installed version with the latest release, and
  search the issues and pull requests of the project.
- For a performance issue, measure it first, with a profiler or a benchmark,
  and keep the numbers.
- Keep the workaround small. Link the workaround to the upstream issue or pull
  request in a comment, so that it can be removed after the fix is released.
- Offer to report it upstream. Draft the issue with the reproduction or the
  numbers, or a pull request with a test when the fix is clear. Ask before
  posting anything, since it is published under the name of the person you
  work for.
- Report security issues privately, as the security policy of the project says,
  never in a public issue. For Symfony, see
  https://symfony.com/doc/current/contributing/code/security.html.

## Look it up

Symfony's APIs change between versions, and what you remember may be outdated.
The application can tell what exists (prefix each command with
`docker compose exec php`):

- `bin/console debug:autowiring <keyword>`: the services you can type-hint;
- `bin/console debug:autoconfiguration <keyword>`: the attributes and interfaces
  that make a class a command, a listener, a voter, a message handler...;
- `bin/console debug:config <root key>`: the configuration as resolved;
- `bin/console debug:router`, `debug:container --env-vars`, `debug:messenger`,
  `debug:event-dispatcher`...;
- `bin/console lint:container`, `lint:yaml config/`: to catch errors before
  running;
- `vendor/symfony/<package>/CHANGELOG.md`: what each version added, deprecated
  or removed. Read the sections of the recent versions before you use a
  component;
- the source and the docblocks in `vendor/`;
- https://symfony.com/doc/current/, switched to the version of `composer.json`
  when it differs.

## Docker

- `Dockerfile` builds the dev image (`frankenphp_dev`) and the prod image
  (`frankenphp_prod`). The prod image also builds the front, from the `front`
  named build context (`compose.prod.yaml`).
- `frankenphp/Caddyfile` does the routing between the API and the front.
- Add a PHP extension in the `install-php-extensions` list of the
  `frankenphp_base` stage, then rebuild: `docker compose build php`.
