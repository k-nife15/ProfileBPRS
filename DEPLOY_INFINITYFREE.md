# Panduan Deploy ke InfinityFree (Shared PHP Hosting)

InfinityFree tidak menyediakan terminal SSH, Composer, maupun Node.js. Karena itu, proses build aset (`public/build`) dan instalasi dependensi PHP (`vendor/`) dilakukan di komputer lokal sebelum diunggah via FTP (FileZilla).

## 1. Persiapan File di Lokal

Jalankan perintah berikut di folder proyek:

```bash
composer install --no-dev --optimize-autoloader
npm install
npm run build
php artisan key:generate --show
```

Simpan output `base64:...` dari `php artisan key:generate --show` untuk diisi ke `APP_KEY` pada file `.env` di server.

## 2. Konfigurasi `.env` untuk InfinityFree

Buat salinan `.env` untuk server dengan pengaturan driver `file` agar tidak bergantung pada tabel database untuk session dan cache:

```env
APP_NAME="Bank Mitra Syariah Ponorogo"
APP_ENV=production
APP_KEY=base64:ISI_DENGAN_HASIL_KEY_GENERATE
APP_DEBUG=false
APP_URL=https://domain-anda.infinityfreeapp.com

LOG_CHANNEL=stack
LOG_LEVEL=error

DB_CONNECTION=sqlite
SESSION_DRIVER=file
CACHE_STORE=file
QUEUE_CONNECTION=sync
```

## 3. Struktur Upload ke `htdocs/` di InfinityFree

1. Unggah seluruh isi proyek (termasuk folder `vendor/` dan `public/build/`, **tanpa** `node_modules/` dan `.git/`) ke dalam folder `htdocs/` melalui FileZilla.
2. Buat file `.htaccess` di dalam `htdocs/` (sejajar dengan `app/`, `public/`, `vendor/`) agar semua trafik diarahkan ke `public/` dan file sensitif tetap terlindungi:

```apache
DirectoryIndex public/index.php

<IfModule mod_rewrite.c>
    RewriteEngine On

    # Blokir akses langsung ke file sensitif
    RewriteRule ^(\.env|composer\.(json|lock)|package(-lock)?\.json|artisan)$ - [F,L]
    RewriteRule ^(app|bootstrap|config|database|resources|routes|storage|tests|vendor)/ - [F,L]

    # Arahkan semua request ke folder public/ (hindari rewrite loop)
    RewriteCond %{REQUEST_URI} !^/public/
    RewriteRule ^(.*)$ public/$1 [L]
</IfModule>
```

3. Pastikan izin folder `storage/` dan `bootstrap/cache/` dapat ditulis (`755`).
