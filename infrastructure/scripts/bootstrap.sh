#!/usr/bin/env bash
set -euo pipefail

cp -n .env.example .env || true
docker compose up -d --build
docker compose run --rm core-api composer install
docker compose exec core-api php artisan key:generate
docker compose exec core-api php artisan migrate --seed

