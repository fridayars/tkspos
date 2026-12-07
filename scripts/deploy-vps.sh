#!/usr/bin/env bash
# Deploy dev tkspos di VPS ini. Dijalankan dari root repo (lihat workflow deploy-dev).
set -euo pipefail

cd "$(dirname "$0")/.."
echo "== repo: $(pwd) @ $(git rev-parse --short HEAD) ($(git rev-parse --abbrev-ref HEAD))"

echo "== composer install"
composer install --no-interaction --prefer-dist --optimize-autoloader

echo "== build aset"
if [ -f package-lock.json ]; then
  npm ci --no-audit --no-fund
else
  npm install --no-audit --no-fund
fi
npm run build

echo "== migrasi"
php artisan migrate --force

echo "== storage link + bersihkan cache"
php artisan storage:link >/dev/null 2>&1 || true
php artisan optimize:clear >/dev/null

echo "== permission storage/bootstrap"
chmod -R ug+rwX storage bootstrap/cache

echo "== reload php-fpm (pool tkspos)"
sudo -n /usr/bin/systemctl reload php8.3-fpm

echo "== sehat? (HTTP lokal)"
code=$(curl -s -o /dev/null -w '%{http_code}' -H 'Host: tkspos-dev.kinsantech.web.id' http://127.0.0.1/ || true)
echo "   HTTP ${code}"
[ "$code" = "200" ] || { echo "!! app tidak membalas 200"; exit 1; }

echo "== selesai: $(date -Is)"
