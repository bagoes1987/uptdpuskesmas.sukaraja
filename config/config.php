<?php
/**
 * Konfigurasi Utama Website UPTD Puskesmas Sukaraja
 * ============================================================
 * PANDUAN SAAT UPLOAD KE HOSTINGER:
 * 1. Ubah DB_DRIVER dari 'sqlite' menjadi 'mysql'
 * 2. Isi DB_HOST, DB_NAME, DB_USER, dan DB_PASS sesuai database
 *    yang Anda buat di hPanel Hostinger.
 * 3. Import file `database.sql` ke phpMyAdmin Hostinger.
 * ============================================================
 */

// Mode Database: 'sqlite' (otomatis jalan lokal tanpa setup) atau 'mysql' (untuk Hostinger / XAMPP MySQL)
define('DB_DRIVER', 'sqlite');

// Pengaturan MySQL (digunakan saat DB_DRIVER = 'mysql')
define('DB_HOST', 'localhost');
define('DB_NAME', 'u123456789_puskesmas_sukaraja');
define('DB_USER', 'u123456789_admin');
define('DB_PASS', '');
define('DB_CHARSET', 'utf8mb4');

// Lokasi file SQLite lokal (digunakan saat DB_DRIVER = 'sqlite')
define('SQLITE_PATH', __DIR__ . '/../storage/puskesmas_sukaraja.sqlite');

// Pengaturan Aplikasi
define('APP_NAME', 'UPTD Puskesmas Sukaraja');
define('APP_TIMEZONE', 'Asia/Jakarta');
define('UPLOAD_DIR', __DIR__ . '/../uploads/');
define('UPLOAD_URL', 'uploads/');
define('MAX_UPLOAD_SIZE', 3 * 1024 * 1024); // 3 MB

date_default_timezone_set(APP_TIMEZONE);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
