# AGENTS.md — Aturan kerja repo tkspos

## ATURAN PALING PENTING

**Agent HANYA boleh mengubah kode di branch `dev`.**

- Dilarang `git checkout main` lalu commit.
- Dilarang `git push origin main`.
- Promosi ke produksi HANYA lewat Pull Request `dev` → `main` yang dibuka manusia
  dan di-merge manusia.
- Kalau sebuah tugas tampak menuntut perubahan di `main`, BERHENTI dan tanya user.

Kalau branch protection di `main` sudah aktif (Settings → Branches), push langsung
akan ditolak server. Jangan mencobanya; itu bukan cara kerja yang disepakati.

Status proteksi `main` (aktif sejak 7 Des 2026): wajib Pull Request, `enforce_admins`
aktif (admin pun tidak bisa push langsung), force-push dilarang, hapus branch
dilarang, komentar di PR wajib diselesaikan. Jumlah approval wajib = 0, karena repo
ini baru punya satu akun manusia — GitHub tidak mengizinkan approve PR sendiri,
jadi angka 1 akan membuat semua PR mentok. Naikkan jadi 1 kalau sudah ada
collaborator kedua.

## Bentuk aplikasi

Laravel monolith (PHP 8.2+) + Blade + Vite/Tailwind. Bukan monorepo, bukan SPA
terpisah: backend dan frontend ada dalam satu app.

```
app/            logika aplikasi (Controller, Model, Policy, dst)
resources/views Blade (frontend)
resources/js    JS/CSS sumber (dibangun Vite → public/build)
routes/web.php  route halaman
routes/api.php  route API (kalau perlu; tetap same-origin)
database/       migration, seeder, factory
tests/          PHPUnit Feature + Unit
```

## Perintah

```bash
composer install
cp .env.example .env && php artisan key:generate
php artisan migrate
npm install
npm run dev          # vite dev server (hot reload)
php artisan serve    # http://127.0.0.1:8000
npm run build        # build aset ke public/build (dipakai produksi)
php artisan test     # PHPUnit
```

## Konvensi teknis

- **Target PHP 8.2** walaupun VPS punya 8.3. Jangan pakai sintaks/fitur yang hanya
  ada di 8.3+ (typed class constants, `json_validate()`, dst) — hosting murah sering
  mentok di 8.2. Jangan naikkan `require.php` di composer.json tanpa izin user.
- Jangan tambah dependency yang butuh ekstensi PHP di luar set hosting standar
  (pdo_mysql, mbstring, xml, curl, zip, bcmath, intl, gd, opcache). Tidak ada
  Redis, tidak ada Imagick, tidak ada ekstensi kompilasi sendiri.
- Queue/cache: pakai driver `database` (bukan Redis). Shared hosting tidak punya
  worker permanen — job berat dijalankan lewat cron `schedule:run`, bukan
  `queue:work` yang menggantung.
- Frontend: Blade + Vite. Kalau butuh interaktif, Alpine.js/vanilla dulu; jangan
  tarik React/Vue tanpa keputusan user.
- Rahasia tidak masuk repo. Dev: `.env` di VPS ini. Produksi: `.env` di hosting,
  tidak pernah di-commit.
- Setiap perubahan perilaku disertai test di `tests/Feature/`.
- Commit kecil dan sering, pesan `feat:` / `fix:` / `chore:` / `docs:`.

## Deploy

- Dev: VPS ini, domain `tkspos-dev.kinsantech.web.id`, dilayani Caddy + php-fpm.
- Produksi: shared hosting murah (Hostinger/Jagoan). Deploy otomatis lewat GitHub
  Actions → SFTP saat `main` berubah. Detail di `DEPLOY.md`.
- Yang diunggah ke hosting: hasil `composer install --no-dev` + `npm run build`,
  bukan `node_modules/`, bukan `vendor/` dev, bukan `.env`.
