# TKSPOS

Aplikasi POS berbasis Laravel monolith (PHP 8.2+) + Blade + Vite/Tailwind.
Backend dan frontend dalam satu aplikasi — sengaja dipilih supaya bisa berjalan di
shared hosting murah (Hostinger / Jagoan Hosting) tanpa Node.js, Docker, atau root.

## Status

Fondasi: Laravel 12 terpasang, MariaDB jalan, build aset (Vite) jalan, 2 test lulus.
Belum ada fitur domain POS (produk, transaksi, stok) — menyusul.

## Kebutuhan

- PHP 8.2+ dengan ekstensi: pdo_mysql, mbstring, xml, curl, zip, bcmath, intl, gd
- MySQL 5.7+/MariaDB 10.3+
- Node.js hanya untuk development & build aset (tidak dipakai di server produksi)

## Setup lokal / dev (VPS)

```bash
composer install
cp .env.example .env
php artisan key:generate
# isi DB_* di .env, lalu:
php artisan migrate
npm install
npm run dev            # terminal 1: vite hot reload
php artisan serve      # terminal 2: http://127.0.0.1:8000
```

Test: `php artisan test`

## Lingkungan

| Lingkungan | Lokasi | Domain | Branch |
|---|---|---|---|
| Dev | VPS 43.173.35.197 (Caddy + php-fpm) | tkspos-dev.kinsantech.web.id | `dev` |
| Produksi | Shared hosting murah | menyusul | `main` (hasil merge PR) |

Alur: agent hanya menulis di `dev` → PR `dev` → `main` di-merge manusia → deploy
otomatis ke hosting. Detail di `DEPLOY.md` dan `AGENTS.md`.
