# DEPLOY.md — cara deploy tkspos

Dua target, dua cara. Tidak pakai Docker di mana pun.

---

## 1. Dev — VPS ini (tkspos-dev.kinsantech.web.id)

Layanan: Caddy (TLS otomatis) → php8.3-fpm → app di `/home/ubuntu/tkspos`.

- Web root Caddy menunjuk ke `/home/ubuntu/tkspos/public` (BUKAN root project —
  kalau root project yang di-serve, `.env` bisa ikut terbaca).
- Socket php-fpm khusus: `/run/php/php8.3-fpm-tkspos.sock` (pool terpisah, user
  `ubuntu`, supaya file `storage/` bisa ditulis tanpa `chmod 777`).
- Deploy manual: `bash ~/deploy/tkspos-dev.sh`
- Deploy otomatis: GitHub Actions `.github/workflows/deploy-dev.yml` (push ke `dev`).

### Rahasia yang dibutuhkan workflow dev (Settings → Secrets → Actions)

| Nama | Isi |
|---|---|
| `DEV_HOST` | `43.173.35.197` |
| `DEV_USER` | `ubuntu` |
| `DEV_SSH_KEY` | private key deploy (ed25519) — **belum dibuat** |
| `DEV_KNOWN_HOSTS` | output `ssh-keyscan -H 43.173.35.197` |

Membuat key deploy dev (jalankan sekali, lalu tempel private key ke `DEV_SSH_KEY`
dan hapus file-nya dari VPS):

```bash
ssh-keygen -t ed25519 -N '' -C 'deploy-tkspos-dev' -f ~/.ssh/deploy_tkspos_dev
cat ~/.ssh/deploy_tkspos_dev.pub >> ~/.ssh/authorized_keys
chmod 600 ~/.ssh/authorized_keys
ssh-keyscan -H 43.173.35.197 > /tmp/known_hosts   # isi DEV_KNOWN_HOSTS
```

Catatan: `~/.ssh/authorized_keys` di VPS ini awalnya kosong (login pakai password),
jadi key di atas memang perlu ditambahkan dulu sebelum Actions bisa SSH.

Deploy dev tetap bisa jalan tanpa Actions: `bash ~/tkspos/scripts/deploy-vps.sh`.

---

## 2. Produksi — shared hosting (Hostinger / Jagoan)

Asumsi hosting murah: **tanpa root, tanpa Docker, mungkin tanpa SSH**. Karena itu
build dilakukan di GitHub Actions, hasilnya diunggah lewat SFTP (lftp mirror).

Alur: merge PR `dev` → `main` → workflow `deploy-prod.yml` jalan →
`composer install --no-dev` + `npm ci` + `npm run build` → upload ke hosting.

### Yang diunggah / tidak

| Diunggah | Tidak diunggah |
|---|---|
| `app/ bootstrap/ config/ database/ public/ resources/ routes/ storage/` (kerangka) | `.git/`, `node_modules/` |
| `vendor/` hasil `--no-dev --classmap-authoritative` | `.env` (punya hosting, dibuat manual) |
| `composer.json`, `composer.lock`, `artisan` | `tests/` (opsional, hemat kuota) |
| `public/build/` hasil `npm run build` | `storage/logs/*`, `storage/framework/cache/*` |

### Rahasia yang dibutuhkan workflow prod

| Nama | Isi |
|---|---|
| `FTP_SERVER` | host SFTP/FTP dari hPanel/cPanel |
| `FTP_USERNAME` | user FTP |
| `FTP_PASSWORD` | password FTP |
| `FTP_PORT` | `22` untuk SFTP, `21` untuk FTP |
| `FTP_TARGET_DIR` | folder tujuan, mis. `public_html` atau `domains/tkspos.com/public_html` |
| `FTP_PROTOCOL` | `sftp` (default) atau `ftp` |

### Setelah upload pertama, di hosting WAJIB (manual, sekali)

1. Set **document root** domain ke folder `public/` — bukan root project. Kalau
   panel tidak mengizinkan, pakai `.htaccess` pengalih (sudah disiapkan contoh di
   bawah).
2. Buat `.env` di root project hosting (isi DB, `APP_KEY`, `APP_ENV=production`,
   `APP_DEBUG=false`). Jangan pernah commit.
3. Jalankan migrasi. Tanpa SSH, pakai route sementara terproteksi token, atau
   jalankan `php artisan migrate --force` lewat terminal cPanel/hPanel kalau ada.
4. Set PHP **8.2** di panel (bukan 8.1 — Laravel 12 butuh 8.2).
5. Cron harian untuk scheduler (bukan queue worker permanen):
   `php /path/to/project/artisan schedule:run >> /dev/null 2>&1`

### Kalau document root tidak bisa dipindah ke `public/`

Taruh `.htaccess` ini di root project hosting:

```apache
<IfModule mod_rewrite.c>
    RewriteEngine On
    RewriteRule ^(.*)$ public/$1 [L]
</IfModule>
```
Lalu pastikan `public/.htaccess` tetap ada (bawaan Laravel).

---

## Rollback

- Dev: `cd ~/tkspos && git checkout dev && git reset --hard <sha> && bash ~/deploy/tkspos-dev.sh`
- Prod: upload ulang dari tag/commit sebelumnya lewat `workflow_dispatch`
  (isi `ref` dengan sha/tag), atau restore backup folder yang dibuat hosting.

## Catatan keamanan

- `main` diproteksi; agent hanya menulis `dev`. Promosi = PR yang di-merge manusia.
- `.env` produksi tidak pernah lewat repo/chat.
- Kredensial FTP disimpan sebagai GitHub Secrets, tidak di file workflow.
