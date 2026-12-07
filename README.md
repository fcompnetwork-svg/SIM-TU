# SIM-TU (Sistem Informasi Terpadu Administrasi Tata Usaha)
## SMP Negeri 1 Sampang — Kabupaten Cilacap

Aplikasi web manajemen administrasi Tata Usaha terpadu berbasis **Laravel 13**, **Tailwind CSS**, **Alpine.js**, dan **Chart.js** yang menggabungkan:
1. **Buku Tamu Digital:** Mode Kios Resepsionis (`/buku-tamu`) dengan *webcam capture*, tanda tangan *canvas* HTML5, *honeypot* anti-bot, opsi `KIOSK_PIN`, manajemen kunjungan, *check-out*, cetak rekap, dan ekspor CSV.
2. **Aplikasi Persuratan Terpadu:**
   - Master Klasifikasi Surat
   - Surat Masuk & Disposisi Digital (termasuk Cetak Lembar Disposisi resmi & proteksi surat `Rahasia`)
   - Surat Keluar (bantu format nomor surat otomatis)
   - Surat Perjalanan Dinas (SPT & SPPD Lembar I–II siap cetak)
   - Surat Umum (6 template cepat + cetak surat resmi berkop sekolah)
3. **Stok Barang Habis Pakai (BHP):** Master barang, barang masuk (dengan unggah nota), barang keluar (validasi stok atomik), stock opname + validasi Kepala TU, kartu stok, dan laporan mutasi bulanan siap cetak untuk SPJ.

---

## Port & Alamat Akses Aplikasi

- **Mode Pengembangan Lokal (`php artisan serve` / `deploy/situ.service`):** Port **`8000`**
  - Akses lokal: `http://localhost:8000` atau `http://127.0.0.1:8000`
  - Akses jaringan LAN: `http://192.168.1.100:8000`
  - Mode Kios Buku Tamu: `http://localhost:8000/buku-tamu`
- **Mode Produksi (Nginx `deploy/nginx-situ.conf`):** Port **`80`** (HTTP, dialihkan ke HTTPS) dan Port **`443`** (HTTPS)
- **Database MySQL (Produksi):** Port **`3306`**

---

## Akun Login Uji Coba (`DatabaseSeeder`)

Semua akun uji coba lokal di bawah ini menggunakan kata sandi: **`password`**

| Peran (`role`) | Email | Password | Hak Akses Utama |
| :--- | :--- | :--- | :--- |
| **Kepala Sekolah** (`kepala_sekolah`) | `kepsek@smpn1sampang.sch.id` | `password` | Dasbor, baca seluruh surat (termasuk `Rahasia`), disposisi digital, persetujuan SPPD, laporan BHP |
| **Admin TU / Kepala TU** (`admin_tu`) | `admintu@smpn1sampang.sch.id` | `password` | Akses penuh seluruh modul, manajemen pengguna, klasifikasi surat, validasi stock opname, hapus data |
| **Staf TU** (`staf_tu`) | `staftu@smpn1sampang.sch.id` | `password` | Surat masuk (`Biasa`/`Penting`), surat keluar, SPPD, surat umum, barang masuk/keluar, buku tamu |
| **Petugas Piket** (`piket`) | `piket@smpn1sampang.sch.id` | `password` | Mode Kios Buku Tamu Digital, daftar kunjungan harian, dan *check-out* tamu |

> **Catatan Produksi:** `DatabaseSeeder` otomatis diblokir saat `APP_ENV=production`. Gunakan `php artisan situ:create-admin` untuk membuat akun resmi Kepala Sekolah atau Admin TU di server produksi.

---

## Cara Menjalankan Secara Lokal

```bash
# Migrasi & isi data awal (lokal)
php artisan migrate:fresh --seed

# Jalankan server pada port 8000
php artisan serve --host=0.0.0.0 --port=8000
```

### Auto-Start Saat Restart / Mati Listrik (`systemd`)
File unit tersedia di `deploy/situ.service`:
```bash
sudo cp /home/serverku/Documents/Projek-web/sim-tu/deploy/situ.service /etc/systemd/system/situ.service
sudo systemctl daemon-reload
sudo systemctl enable --now situ.service
```

### Backup Otomatis & Pengujian
- **Backup manual (DB `.sql.gz` + berkas privat `.zip`):** `php artisan situ:backup` (terjadwal otomatis setiap hari pukul `01:00` di `routes/console.php`).
- **Menjalankan pengujian:** `php artisan test --filter=SiTuSmokeTest`
