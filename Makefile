.PHONY: help build up down restart logs shell composer test phpstan deptrac cs migrate

# Default target
help:
	@echo "Available commands:"
	@echo "  make build      - Build Docker containers"
	@echo "  make up         - Start Docker containers"
	@echo "  make down       - Stop Docker containers"
	@echo "  make restart    - Restart Docker containers"
	@echo "  make logs       - View container logs"
	@echo "  make shell      - Open shell in PHP container"
	@echo "  make composer   - Run composer install"
	@echo "  make test       - Run PHPUnit tests"
	@echo "  make phpstan    - Run PHPStan analysis"
	@echo "  make deptrac    - Run Deptrac analysis"
	@echo "  make cs         - Run PHP CS Fixer"
	@echo "  make migrate    - Run database migrations"

# Docker commands
build:
	docker compose build

up:
	docker compose up -d

down:
	docker compose down

restart: down up

logs:
	docker compose logs -f

# PHP container commands
shell:
	docker compose exec php sh

composer:
	docker compose exec php composer install

test:
	docker compose exec php ./bin/phpunit

phpstan:
	docker compose exec php ./vendor/bin/phpstan analyse

deptrac:
	docker compose exec php ./vendor/bin/deptrac analyse

cs:
	docker compose exec php ./vendor/bin/php-cs-fixer fix --config=.php-cs-fixer.dist.php

# Database commands
migrate:
	docker compose exec php php bin/console doctrine:migrations:migrate --no-interaction
