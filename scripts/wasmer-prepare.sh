#!/usr/bin/env bash
# Prepare Laravel for Wasmer CLI deploy (wasmer deploy).
set -euo pipefail
cd "$(dirname "$0")/.."

echo "Installing PHP deps..."
composer install --no-dev --optimize-autoloader --no-interaction

echo "Building frontend assets..."
npm ci
npm run build

echo "Linking storage..."
php artisan storage:link || true

mkdir -p storage/framework/{cache,sessions,views} storage/logs bootstrap/cache
chmod -R 775 storage bootstrap/cache || true

echo "Ready. Next: wasmer deploy"
