# Panduan Deployment Produksi — SIM-TU SMP Negeri 1 Sampang

1. **Instalasi Dependensi:** `composer install --no-dev --optimize-autoloader`
2. **Konfigurasi Lingkungan:** `cp deploy/.env.production.example .env && php artisan key:generate`
3. **Izin Folder:** `sudo chown -R www-data:www-data storage bootstrap/cache && sudo chmod -R 775 storage bootstrap/cache`
4. **Migrasi & Akun Awal:** `php artisan migrate --force && php artisan situ:create-admin`
5. **Optimasi Cache:** `php artisan optimize`
6. **Cronjob Scheduler (Backup Harian 01:00):**
   ```cron
   * * * * * cd /var/www/sim-tu && php artisan schedule:run >> /dev/null 2>&1
   ```

