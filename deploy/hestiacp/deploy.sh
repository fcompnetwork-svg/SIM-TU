#!/usr/bin/env bash
set -euo pipefail

# Skrip Deploy SIM-TU untuk Server HestiaCP (PHP 8.3 / 8.4)
# Jalankan dari root folder aplikasi: /home/<USER>/web/<DOMAIN>/public_html

echo "=== [1/6] Mengaktifkan mode pemeliharaan ==="
php artisan down --retry=60 || true

echo "=== [2/6] Menginstal dependensi Composer (production) ==="
composer install --no-dev --optimize-autoloader --no-interaction

echo "=== [3/6] Menjalankan migrasi database ==="
php artisan migrate --force

echo "=== [4/6] Membuat storage link & memastikan direktori private ==="
php artisan storage:link || true
mkdir -p storage/app/private/surat-masuk storage/app/private/surat-keluar storage/app/private/sppd storage/app/private/surat-umum storage/app/private/buku-tamu storage/app/private/bhp/nota

echo "=== [5/6] Membersihkan & membangun cache produksi ==="
php artisan config:clear
php artisan route:clear
php artisan view:clear
php artisan config:cache
php artisan route:cache
php artisan view:cache

echo "=== [6/6] Mengatur izin direktori & menonaktifkan mode pemeliharaan ==="
chmod -R 775 storage bootstrap/cache
php artisan up

echo "Deploy SIM-TU ke HestiaCP selesai!"

