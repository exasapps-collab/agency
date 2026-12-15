# Panduan Instalasi Lokal, Migrasi, Backup & Deployment — Omna Agency

Aplikasi **Sistem Informasi Agensi Rekrutmen & Keberangkatan Calon Pekerja (Cruise Ship & Hospitality)** dibangun menggunakan **Laravel 13 (PHP 8.4)**, **MySQL 8.0+ (`omna_agency`)**, **Blade + Tailwind CSS v4 + Alpine.js**.

---

## 1. Prasyarat Lingkungan
- PHP `>= 8.4` (ekstensi: `pdo_mysql`, `mbstring`, `openssl`, `fileinfo`, `bcmath`, `ctype`, `json`, `xml`)
- Composer `>= 2.7`
- MySQL `>= 8.0` (`InnoDB`, `utf8mb4_unicode_ci`)
- Node.js `>= 20` & npm

---

## 2. Instalasi Lokal

```bash
# 1. Instal dependensi PHP & Frontend
composer install
npm install
npm run build

# 2. Salin konfigurasi environment (JANGAN commit .env ke Git)
cp .env.example .env
php artisan key:generate
```

Edit file `.env` dan isi kredensial database lokal Anda:
```env
APP_NAME="Omna Agency"
APP_TIMEZONE=Asia/Makassar
APP_LOCALE=id

DB_CONNECTION=mysql
DB_HOST=localhost
DB_PORT=3306
DB_DATABASE=omna_agency
DB_USERNAME=<isi_username_mysql>
DB_PASSWORD=<isi_password_mysql>
```

Jalankan migrasi seluruh 71 tabel domain + seed master data & RBAC:
```bash
php artisan migrate --seed
```

Buat akun **Super Admin** pertama secara interaktif (tanpa menyimpan password di kode):
```bash
php artisan omna:create-admin
```

Jalankan server pengembangan lokal:
```bash
php artisan serve
```
- **Login Back-Office Staf:** `http://localhost:8000/login`
- **Portal Kandidat Mandiri:** `http://localhost:8000/portal/login` dan `http://localhost:8000/portal/register`

---

## 3. Scheduler & Queue
Aktifkan cron di server produksi untuk menjalankan *scheduler* Laravel setiap menit:
```cron
* * * * * cd /path/to/agency && php artisan schedule:run >> /dev/null 2>&1
```

Command terjadwal yang tersedia:
- `php artisan omna:check-expiring-documents` — menandai dokumen kandidat yang melewati tanggal kedaluwarsa menjadi `expired` lengkap dengan histori & audit log.

---

## 4. Pengujian Otomatis (Automated Tests)
Seluruh alur kritis (autentikasi, isolasi `/app` vs `/portal`, *branch scoping*, upload privat, *masking* & buka nomor beraudit, rekrutmen, *readiness gate* & override Manager, keuangan dual-skema & void beraudit, serta ekspor laporan) dapat diverifikasi kapan saja dengan:
```bash
php artisan test
```
*(Konfigurasi `phpunit.xml` memakai SQLite in-memory sehingga aman dijalankan tanpa mengubah database `omna_agency`).*

---

## 5. Strategi Backup & Restore Terenkripsi

### Backup Database Harian
```bash
mysqldump --single-transaction --routines --triggers \
  -h localhost -u "$DB_USERNAME" -p"$DB_PASSWORD" omna_agency \
  | gzip > /secure-backups/omna_agency_$(date +%Y%m%d_%H%M%S).sql.gz
```
*(Enkripsi file `.sql.gz` menggunakan GPG/AES-256 sebelum diunggah ke penyimpanan off-site).*

### Backup File Privat (`storage/app/private`)
Sinkronkan direktori `storage/app/private` secara berkala ke penyimpanan terenkripsi agar tetap sinkron dengan metadata di tabel `file_attachments`.

### Restore & Uji Pemulihan
```bash
gunzip < /secure-backups/omna_agency_YYYYMMDD.sql.gz \
  | mysql -h localhost -u "$DB_USERNAME" -p"$DB_PASSWORD" omna_agency
```
Lakukan uji *restore* berkala minimal 1 bulan sekali pada environment `staging` terpisah.

---

## 6. Checklist Keamanan Produksi
- Set `APP_ENV=production` dan `APP_DEBUG=false`.
- Wajib gunakan **HTTPS** (TLS) dan `SESSION_SECURE_COOKIE=true`.
- Pastikan direktori `storage/app/private` **tidak** memiliki symlink ke `public/`.
- Pisahkan kredensial dan database antara `development`, `staging`, dan `production`.
- Tinjau `activity_logs` dan `financial_audit_logs` secara berkala bersama Auditor / Manager.
