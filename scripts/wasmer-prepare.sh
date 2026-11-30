#!/usr/bin/env bash
# Prepare Laravel for Wasmer CLI deploy (wasmer deploy).
# Git push alone will NOT include /vendor — Wasmer Edge needs this package upload.
set -euo pipefail
cd "$(dirname "$0")/.."

echo "Installing PHP deps..."
composer install --no-dev --optimize-autoloader --no-interaction

echo "Building frontend assets..."
if [ -f package-lock.json ]; then
  npm ci
else
  npm install
fi
npm run build

echo "Linking storage..."
php artisan storage:link || true

mkdir -p storage/framework/{cache,sessions,views} storage/logs bootstrap/cache
chmod -R 775 storage bootstrap/cache || true

# Avoid stale absolute-path caches from local machine
rm -f bootstrap/cache/config.php bootstrap/cache/routes-*.php bootstrap/cache/events.php
php artisan package:discover --ansi || true

# Ensure empty log file exists (some hosts dislike missing log path)
: > storage/logs/laravel.log || true

echo ""
echo "Ready. Deploy with:"
echo "  wasmer deploy"
echo ""
echo "Required secrets/env on Wasmer:"
echo "  APP_KEY=base64:...   (php artisan key:generate --show)"
echo "  SETUP_KEY=...        (for /setup/migrate)"
echo "  APP_URL=https://restaurant-loyalty.wasmer.app"
