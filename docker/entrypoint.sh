#!/usr/bin/env bash
set -euo pipefail

cd /app

# Wasmer injects DB_NAME; Laravel expects DB_DATABASE
if [ -n "${DB_NAME:-}" ] && [ -z "${DB_DATABASE:-}" ]; then
  export DB_DATABASE="$DB_NAME"
fi

# Sensible production defaults if not provided
export APP_ENV="${APP_ENV:-production}"
export APP_DEBUG="${APP_DEBUG:-false}"
export DB_CONNECTION="${DB_CONNECTION:-mysql}"
export FILESYSTEM_DISK="${FILESYSTEM_DISK:-public}"
export SESSION_DRIVER="${SESSION_DRIVER:-database}"
export CACHE_STORE="${CACHE_STORE:-database}"
export QUEUE_CONNECTION="${QUEUE_CONNECTION:-database}"
export LOG_CHANNEL="${LOG_CHANNEL:-stderr}"

PORT="${PORT:-8080}"

# Prepare writable dirs
mkdir -p storage/framework/{cache,sessions,views} storage/logs bootstrap/cache
chmod -R 775 storage bootstrap/cache || true

# Clear any stale caches from image build
php artisan config:clear || true
php artisan route:clear || true
php artisan view:clear || true

# Migrate when DB is configured
if [ -n "${DB_HOST:-}" ]; then
  echo "Running migrations..."
  php artisan migrate --force --no-interaction || echo "Migration failed (check DB env vars)"

  # Optional first-time seed: set RUN_SEED=true once in Wasmer env, then remove it
  if [ "${RUN_SEED:-false}" = "true" ]; then
    echo "Seeding database..."
    php artisan db:seed --force --no-interaction || echo "Seed failed"
  fi
fi

echo "Starting Laravel on 0.0.0.0:${PORT}"
exec php -S "0.0.0.0:${PORT}" -t public
