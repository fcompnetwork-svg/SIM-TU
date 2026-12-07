# Panduan Push & Deploy SIM-TU ke HestiaCP (PHP 8.3 / 8.4)

## 1. Persiapan di Panel HestiaCP
1. Buat **Web Domain** baru (misal `situ.smpn1sampang.sch.id`).
2. Aktifkan **SSL (Let's Encrypt)** dan **Force HTTPS**.
3. Pada **Web Domain → Edit**:
   - **Backend Template (PHP-FPM)**: pilih **PHP-8.3** atau **PHP-8.4**.
   - **Web Template (Nginx)** / **Proxy Template**: pilih **laravel** (atau sertakan `deploy/hestiacp/nginx-laravel.conf` di `/home/<USER>/conf/web/<DOMAIN>/`).
   - **Custom Document Root**: arahkan ke `/home/<USER>/web/<DOMAIN>/public_html/public`.
4. Buat **Database MariaDB/MySQL** di menu **DB** HestiaCP (catat nama DB, username, dan password).

## 2. Push Kode ke Server HestiaCP
Login SSH sebagai user HestiaCP (`ssh <USER>@<IP_SERVER>`):

```bash
cd /home/<USER>/web/<DOMAIN>/public_html
git clone <URL_REPO_GIT_ANDA> .
cp deploy/hestiacp/.env.production.example .env
nano .env
```

Isi `APP_URL`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`, lalu buat `APP_KEY`:

```bash
php artisan key:generate
```

## 3. Jalankan Skrip Deploy
```bash
bash deploy/hestiacp/deploy.sh
```

## 4. Buat Akun Admin TU Pertama
Jika database masih kosong, buat akun Admin TU menggunakan perintah:

```bash
php artisan situ:create-admin
```

## 5. Jadwal Backup & Scheduler (Cron HestiaCP)
Di menu **Cron** HestiaCP, tambahkan 1 baris jadwal setiap menit:

```sh
* * * * * cd /home/<USER>/web/<DOMAIN>/public_html && php artisan schedule:run >> /dev/null 2>&1
```

## 6. Update Berikutnya
Setiap kali ada *push* baru ke Git:

```bash
cd /home/<USER>/web/<DOMAIN>/public_html
git pull origin main
bash deploy/hestiacp/deploy.sh
```

