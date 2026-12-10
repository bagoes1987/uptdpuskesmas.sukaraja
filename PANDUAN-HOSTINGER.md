# Panduan Upload Website UPTD Puskesmas Sukaraja ke Hostinger

Website ini dibangun menggunakan **PHP 8+ & MySQL** (dengan dukungan SQLite otomatis untuk preview lokal) sehingga **100% langsung berjalan** di semua paket **Hostinger Web Hosting (hPanel)**.

---

## Langkah 1: Buat Database MySQL di Hostinger hPanel
1. Login ke **hPanel Hostinger** → pilih domain Anda → klik **Databases** → **Management**.
2. Buat database baru (catat **Database Name**, **Username**, dan **Password**).
3. Klik **Enter phpMyAdmin** di samping database yang baru dibuat.
4. Buka tab **Import**, pilih file `database.sql` dari folder proyek ini, lalu klik **Go / Import**.

## Langkah 2: Sesuaikan Pengaturan Database
Buka file `config/config.php`, lalu ubah bagian database menjadi:

```php
define('DB_DRIVER', 'mysql');

define('DB_HOST', 'localhost');
define('DB_NAME', 'nama_database_hostinger_anda');
define('DB_USER', 'username_database_hostinger_anda');
define('DB_PASS', 'password_database_hostinger_anda');
```

## Langkah 3: Upload File ke `public_html`
1. Kompres seluruh isi folder proyek ini menjadi file `.zip` (kecuali folder `storage/` tidak wajib).
2. Di hPanel Hostinger → buka **Files** → **File Manager** → masuk ke folder `public_html`.
3. Upload file `.zip` lalu klik **Extract** langsung di dalam `public_html`.
4. Pastikan folder `uploads/` memiliki izin tulis (`755`).

## Langkah 4: Login ke Panel Admin & Ganti Password
1. Buka `https://domainanda.com/admin/login.php`
2. Login menggunakan akun bawaan:
   * **Username**: `admin`
   * **Password**: `sukaraja2026`
3. Masuk ke menu **Pengaturan & IKM** untuk:
   * Mengganti password admin.
   * Memperbarui nomor **WhatsApp Informasi**, **WhatsApp UGD 24 Jam**, telepon, email, dan skor **IKM**.
4. Masuk ke menu **Berita & Pengumuman** untuk mulai mempublikasikan berita kegiatan UPTD Puskesmas Sukaraja (bisa langsung dari HP!).
