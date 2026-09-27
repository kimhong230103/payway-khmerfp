#!/bin/sh
set -e

# Generate APP_KEY on first boot if one wasn't supplied via env vars.
if [ -z "$APP_KEY" ]; then
    php artisan key:generate --force
fi

# Idempotent: safe to run on every boot/redeploy.
php artisan migrate --force

php artisan serve --host=0.0.0.0 --port="${PORT:-8080}"
