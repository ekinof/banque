# Executables
DOCKER_COMP = docker compose
# The CI has no TTY: docker compose exec needs -T there. GitHub Actions sets CI=true.
PHP_CONT    = $(DOCKER_COMP) exec $(if $(CI),-T) php
PHP         = $(PHP_CONT) php
COMPOSER    = $(PHP_CONT) composer
SYMFONY     = $(PHP) bin/console
PHPSTAN     = $(PHP_CONT) vendor/bin/phpstan
PHPCS       = $(PHP_CONT) vendor/bin/phpcs
PHPCBF      = $(PHP_CONT) vendor/bin/phpcbf
RECTOR      = $(PHP_CONT) vendor/bin/rector
ARKITECT    = $(PHP_CONT) vendor/bin/phparkitect
PNPM        = $(DOCKER_COMP) exec $(if $(CI),-T) node pnpm

.DEFAULT_GOAL = help
.PHONY        : help build up down xdebug.on xdebug.off composer sf cc pnpm \
                style.phpstan style.phpcs style.phpcs-fix style.rector style.rector-fix style.arkitect \
                style.check style.fix front.lint front.format front.type-check front.test front.check

help: ## Show this help
	@grep -E '(^[a-zA-Z0-9\./_-]+:.*?##.*$$)|(^##)' $(MAKEFILE_LIST) | awk 'BEGIN {FS = ":.*?## "}{printf "\033[32m%-20s\033[0m %s\n", $$1, $$2}' | sed -e 's/\[32m##/[33m/'

## Docker
build: ## Build the dev images
	@$(DOCKER_COMP) build --pull

up: ## Start the containers
	@$(DOCKER_COMP) up --wait

down: ## Stop the containers
	@$(DOCKER_COMP) down --remove-orphans

xdebug.on: ## Restart the php container with Xdebug enabled (step debugging and development helpers)
	@XDEBUG_MODE=develop,debug $(DOCKER_COMP) up --detach --wait php

xdebug.off: ## Restart the php container with Xdebug disabled
	@XDEBUG_MODE=off $(DOCKER_COMP) up --detach --wait php

## Composer and Symfony
composer: ## Run a Composer command, e.g. make composer c='req symfony/orm-pack'
	@$(eval c ?=)
	@$(COMPOSER) $(c)

sf: ## Run a Symfony console command, e.g. make sf c=about
	@$(eval c ?=)
	@$(SYMFONY) $(c)

cc: c=c:c ## Clear the cache
cc: sf

## Code quality (api)
style.phpstan: ## Run PHPStan (level 8)
	@$(PHPSTAN) analyse --memory-limit=512M

style.phpcs: ## Check the code style with PHP_CodeSniffer
	@$(PHPCS)

style.phpcs-fix: ## Fix the code style with PHP Code Beautifier
	@$(PHPCBF)

style.rector: ## Preview the Rector changes (dry run)
	@$(RECTOR) process --dry-run

style.rector-fix: ## Apply the Rector changes
	@$(RECTOR) process

style.arkitect: ## Check the architecture rules with PHPArkitect
	@$(ARKITECT) check

style.check: style.phpstan style.phpcs style.rector style.arkitect ## Run all the PHP checks

style.fix: style.phpcs-fix style.rector-fix ## Fix the code style and apply Rector

## Front
pnpm: ## Run a pnpm command in the node container, e.g. make pnpm c='add dayjs'
	@$(eval c ?=)
	@$(PNPM) $(c)

front.lint: ## Lint the front with oxlint and ESLint (no fix)
	@$(PNPM) exec oxlint .
	@$(PNPM) exec eslint .

front.format: ## Format the front with Prettier
	@$(PNPM) format

front.type-check: ## Check the TypeScript types of the front
	@$(PNPM) type-check

front.test: ## Run the front tests with Vitest (single run)
	@$(PNPM) exec vitest run

front.check: front.lint front.type-check front.test ## Run all the front checks
