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
HOSTNAME_APP=$(php artisan tinker --execute="echo parse_url(config('app.url'), PHP_URL_HOST);" 2>/dev/null | tail -1)
HOSTNAME_APP=${HOSTNAME_APP:-tkspos-dev.kinsantech.web.id}
# Lewat TLS (butuh DNS + sertifikat valid)
code443=$(curl -sk --resolve "${HOSTNAME_APP}:443:127.0.0.1" -o /dev/null -w '%{http_code}' "https://${HOSTNAME_APP}/" 2>/dev/null || true)
code443=${code443:-000}
# Lewat :80 — 3xx ke HTTPS adalah jawaban yang benar, bukan kegagalan
code80=$(curl -s -o /dev/null -w '%{http_code}' -H "Host: ${HOSTNAME_APP}" http://127.0.0.1/ 2>/dev/null || true)
code80=${code80:-000}
echo "   https=${code443} http=${code80}"

case "$code443" in
  200) echo "   OK (TLS + app)" ;;
  302)
    # Tamu diarahkan ke /login — itu sehat. Pastikan tujuannya memang login.
    loc=$(curl -sk --resolve "${HOSTNAME_APP}:443:127.0.0.1" -o /dev/null -w '%{redirect_url}' "https://${HOSTNAME_APP}/" 2>/dev/null || true)
    case "$loc" in
      *login*) echo "   OK (TLS + app, tamu diarahkan ke /login)" ;;
      *) echo "!! redirect tak terduga: ${loc}"; exit 1 ;;
    esac ;;
  000)
    case "$code80" in
      200|301|302|308) echo "   OK (Caddy merutekan; TLS menunggu DNS/sertifikat)" ;;
      *) echo "!! app tidak merespons (http=${code80})"; exit 1 ;;
    esac ;;
  *) echo "!! app membalas ${code443} lewat https"; exit 1 ;;
esac

echo "== selesai: $(date -Is)"
