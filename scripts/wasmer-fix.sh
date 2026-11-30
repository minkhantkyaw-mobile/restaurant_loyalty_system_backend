#!/usr/bin/env bash
# Deploy a runnable package to Wasmer Edge (includes vendor/).
# Git push alone is not enough when the Edge workload is failing.
set -euo pipefail
cd "$(dirname "$0")/.."
export PATH="${HOME}/.wasmer/bin:${PATH}"

if ! command -v wasmer >/dev/null; then
  echo "Installing Wasmer CLI..."
  curl -fsSL https://raw.githubusercontent.com/wasmerio/wasmer-install/master/install.sh | sh
  export PATH="${HOME}/.wasmer/bin:${PATH}"
fi

if ! wasmer whoami >/dev/null 2>&1; then
  echo "Not logged in. Opening login..."
  wasmer login
fi

./scripts/wasmer-prepare.sh

# Ensure storage link is relative (absolute macOS links break Edge packages)
rm -f public/storage
ln -s ../storage/app/public public/storage

echo "Deploying..."
wasmer deploy --non-interactive

echo ""
echo "Set secrets if missing (edit values first):"
echo "  wasmer app secrets create APP_KEY \"\$(php artisan key:generate --show)\" --redeploy"
echo "  wasmer app secrets create SETUP_KEY \"my-secret-setup-123\" --redeploy"
echo "  wasmer app secrets create APP_URL \"https://restaurant-loyalty.wasmer.app\" --redeploy"
echo ""
echo "Then open:"
echo "  https://restaurant-loyalty.wasmer.app/diag.php"
echo "  https://restaurant-loyalty.wasmer.app/setup/migrate?key=my-secret-setup-123&seed=1"
