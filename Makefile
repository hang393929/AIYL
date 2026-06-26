SHELL := /bin/bash

.PHONY: install up down logs migrate seed test test-core test-ai typecheck build lint

install:
	cd apps/admin-web && pnpm install
	cd apps/ai-service && python3 -m venv .venv && . .venv/bin/activate && pip install -r requirements.txt
	docker compose run --rm core-api composer install

up:
	docker compose up -d --build

down:
	docker compose down

logs:
	docker compose logs -f

migrate:
	docker compose exec core-api php artisan migrate --force

seed:
	docker compose exec core-api php artisan db:seed --force

test: test-core test-ai typecheck build

test-core:
	docker compose exec core-api php artisan test

test-ai:
	cd apps/ai-service && . .venv/bin/activate && pytest

typecheck:
	cd apps/admin-web && pnpm typecheck

build:
	cd apps/admin-web && pnpm build

lint:
	cd apps/admin-web && pnpm lint

