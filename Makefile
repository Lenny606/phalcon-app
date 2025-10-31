SHELL := /bin/bash

.PHONY: up down build restart logs sh php composer test lint fix migrate seed

up:
	docker compose up -d --build

e2e:
	docker compose up -d --build
	sleep 2
	docker compose logs -f

down:
	docker compose down

build:
	docker compose build --pull

restart:
	docker compose down && docker compose up -d --build

logs:
	docker compose logs -f --tail=200

sh:
	docker compose exec php sh

php:
	docker compose exec php php -v

composer:
	docker compose exec php composer $(cmd)

test:
	docker compose exec php vendor/bin/codecept run

lint:
	docker compose exec php vendor/bin/phpstan analyse app -l 6

fix:
	docker compose exec php vendor/bin/php-cs-fixer fix --using-cache=no
