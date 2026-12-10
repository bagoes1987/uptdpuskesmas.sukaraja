-- ============================================================
-- Database Website UPTD Puskesmas Sukaraja
-- Kec. Buay Madang, Kab. OKU Timur, Sumatera Selatan
-- Siap di-import ke phpMyAdmin Hostinger (MySQL / MariaDB)
-- ============================================================

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

CREATE TABLE IF NOT EXISTS `users` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `username` VARCHAR(50) NOT NULL,
  `name` VARCHAR(100) NOT NULL,
  `password_hash` VARCHAR(255) NOT NULL,
  `role` VARCHAR(20) NOT NULL DEFAULT 'admin',
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_username` (`username`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `posts` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `title` VARCHAR(255) NOT NULL,
  `slug` VARCHAR(255) NOT NULL,
  `category` VARCHAR(30) NOT NULL DEFAULT 'Berita',
  `excerpt` TEXT NULL,
  `content` LONGTEXT NOT NULL,
  `image` VARCHAR(255) NULL DEFAULT NULL,
  `author` VARCHAR(100) NOT NULL DEFAULT 'Humas Puskesmas Sukaraja',
  `status` VARCHAR(20) NOT NULL DEFAULT 'published',
  `views` INT UNSIGNED NOT NULL DEFAULT 0,
  `published_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_slug` (`slug`),
  KEY `idx_category_status` (`category`, `status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `services` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(120) NOT NULL,
  `cluster` VARCHAR(80) NOT NULL DEFAULT 'Klaster 2 - Ibu & Anak',
  `short_desc` TEXT NOT NULL,
  `schedule` VARCHAR(120) NOT NULL,
  `requirements` TEXT NULL,
  `icon` VARCHAR(40) NOT NULL DEFAULT 'stethoscope',
  `is_featured` TINYINT(1) NOT NULL DEFAULT 1,
  `sort_order` INT NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `doctors` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(120) NOT NULL,
  `role_title` VARCHAR(100) NOT NULL,
  `poli` VARCHAR(100) NOT NULL,
  `schedule_days` VARCHAR(100) NOT NULL,
  `schedule_hours` VARCHAR(80) NOT NULL,
  `photo` VARCHAR(255) NULL DEFAULT NULL,
  `status` VARCHAR(20) NOT NULL DEFAULT 'Aktif',
  `sort_order` INT NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `complaints` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(120) NOT NULL,
  `phone` VARCHAR(30) NOT NULL,
  `category` VARCHAR(50) NOT NULL DEFAULT 'Saran & Masukan',
  `message` TEXT NOT NULL,
  `status` VARCHAR(20) NOT NULL DEFAULT 'Baru',
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `settings` (
  `setting_key` VARCHAR(80) NOT NULL,
  `setting_value` TEXT NOT NULL,
  PRIMARY KEY (`setting_key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Akun Admin Default: username = admin | password = sukaraja2026
-- (Segera ganti password setelah login di /admin/pengaturan.php)
INSERT IGNORE INTO `users` (`username`, `name`, `password_hash`, `role`) VALUES
('admin', 'Admin UPTD Puskesmas Sukaraja', '$2y$10$6LKbMyiP3n4IFb1m7iWk7u/GBs68CO2A8J5/BUvvX8Kxirqs1tINO', 'admin');

INSERT IGNORE INTO `settings` (`setting_key`, `setting_value`) VALUES
('site_name', 'UPTD Puskesmas Sukaraja'),
('site_tagline', 'Melayani dengan Sepenuh Hati, Profesional, dan Ramah untuk Masyarakat Sehat Buay Madang'),
('address', 'Jln. Raya Desa Sukaraja, Kec. Buay Madang, Kab. OKU Timur, Sumatera Selatan'),
('maps_url', 'https://maps.google.com/?q=UPTD+Puskesmas+Sukaraja+Buay+Madang+OKU+Timur'),
('maps_embed', 'https://www.google.com/maps?q=UPTD+Puskesmas+Sukaraja+Buay+Madang+OKU+Timur&output=embed'),
('phone', '(0735) 481-000'),
('whatsapp_info', '6281278901234'),
('whatsapp_ugd', '6281278905678'),
('email', 'puskesmassukaraja.okut@gmail.com'),
('hours_weekday', 'Senin – Kamis: 07.30 – 14.00 WIB'),
('hours_friday', 'Jumat: 07.30 – 11.30 WIB'),
('hours_saturday', 'Sabtu: 07.30 – 13.00 WIB'),
('hours_ugd', 'UGD & Persalinan: Buka 24 Jam Setiap Hari'),
('running_text', 'Selamat datang di Website Resmi UPTD Puskesmas Sukaraja Kec. Buay Madang Kab. OKU Timur • Layanan UGD & Persalinan Buka 24 Jam • Pendaftaran Rawat Jalan dapat menggunakan Mobile JKN • Mari wujudkan Zona Integritas menuju Wilayah Bebas dari Korupsi (WBK).'),
('popup_active', '1'),
('popup_title', 'Layanan Cek Kesehatan Gratis (CKG) & UGD 24 Jam'),
('popup_body', 'UPTD Puskesmas Sukaraja melayani Cek Kesehatan Gratis bagi warga yang berulang tahun serta layanan UGD 24 Jam setiap hari. Bawalah KTP/KK atau kartu BPJS/KIS saat berkunjung.'),
('ikm_score', '89.45'),
('ikm_grade', 'Sangat Baik'),
('ikm_period', 'Semester II 2026'),
('survey_url', 'kontak.php#survei'),
('lapor_url', 'https://www.lapor.go.id/'),
('head_name', 'dr. H. Ahmad Fauzi, M.Kes'),
('head_title', 'Kepala UPTD Puskesmas Sukaraja'),
('facebook_url', 'https://facebook.com'),
('instagram_url', 'https://instagram.com'),
('youtube_url', 'https://youtube.com'),
('visitor_total', '12480'),
('visitor_today', '48'),
('visitor_date', '2026-11-20');

INSERT INTO `services` (`name`, `cluster`, `short_desc`, `schedule`, `requirements`, `icon`, `is_featured`, `sort_order`) VALUES
('UGD 24 Jam & Tindakan', 'Lintas Klaster', 'Penanganan kegawatdaruratan medis, kecelakaan ringan, observasi, dan rujukan cepat dengan ambulans siaga 24 jam.', 'Buka 24 Jam (Setiap Hari)', 'Tanpa antrean pendaftaran; cukup membawa KTP/BPJS (dapat menyusul untuk kondisi darurat).', 'ambulance', 1, 1),
('Poli Umum (Dewasa)', 'Klaster 3 - Dewasa & Lansia', 'Pemeriksaan kesehatan umum, pengobatan penyakit akut maupun kronis, surat keterangan sehat, dan konsultasi dokter.', 'Senin – Sabtu, 07.30 – 13.00 WIB', 'Membawa KTP / KK dan Kartu BPJS/KIS aktif (untuk peserta JKN).', 'stethoscope', 1, 2),
('Poli KIA, KB & Persalinan', 'Klaster 2 - Ibu & Anak', 'Pemeriksaan kehamilan (ANC terpadu), pelayanan KB, nifas, konseling gizi ibu hamil, dan persalinan normal 24 jam.', 'Poli: Senin – Sabtu | Persalinan: 24 Jam', 'Membawa Buku KIA (Pink), KTP/KK, dan Kartu BPJS/KIS.', 'heart', 1, 3),
('Poli Anak & MTBS', 'Klaster 2 - Ibu & Anak', 'Manajemen Terpadu Balita Sakit (MTBS), pemantauan tumbuh kembang anak, konseling menyusui, dan imunisasi dasar lengkap.', 'Senin – Sabtu, 07.30 – 13.00 WIB', 'Membawa Buku KIA / KMS dan KK.', 'baby', 1, 4),
('Poli Gigi & Mulut', 'Lintas Klaster', 'Pemeriksaan kesehatan gigi, penambalan, pencabutan gigi sulung/permanen, pembersihan karang gigi, dan edukasi kesehatan mulut.', 'Senin – Sabtu, 08.00 – 12.30 WIB', 'Membawa KTP/KK dan Kartu BPJS/KIS.', 'tooth', 1, 5),
('Poli Lansia & Prolanis', 'Klaster 3 - Dewasa & Lansia', 'Pelayanan prioritas warga usia lanjut (>=60 tahun), skrining hipertensi & diabetes melitus, serta senam dan edukasi Prolanis.', 'Senin – Sabtu, 07.30 – 12.30 WIB', 'Loket prioritas lansia; membawa KTP dan kartu kontrol/BPJS.', 'users', 1, 6),
('Laboratorium Klinik', 'Lintas Klaster', 'Pemeriksaan darah rutin, gula darah, kolesterol, asam urat, tes kehamilan, urin rutin, serta pemeriksaan dahak BTA/TBC.', 'Senin – Sabtu, 07.30 – 13.00 WIB', 'Membawa surat pengantar dari dokter/poli Puskesmas.', 'flask', 1, 7),
('Farmasi & Konseling Obat', 'Lintas Klaster', 'Pelayanan resep obat generik bermutu, pemberian informasi aturan pakai obat, dan edukasi kepatuhan minum obat.', 'Senin – Sabtu & 24 Jam (UGD)', 'Menyerahkan resep resmi dari poli atau UGD UPTD Puskesmas Sukaraja.', 'pill', 1, 8);

INSERT INTO `doctors` (`name`, `role_title`, `poli`, `schedule_days`, `schedule_hours`, `status`, `sort_order`) VALUES
('dr. Rina Oktaviani', 'Dokter Umum', 'Poli Umum & UGD', 'Senin – Sabtu', '08.00 – 13.00 WIB', 'Aktif', 1),
('dr. Budi Santoso', 'Dokter Umum', 'Poli Umum & Lansia', 'Senin – Jumat', '08.00 – 14.00 WIB', 'Aktif', 2),
('drg. Siti Rahmawati', 'Dokter Gigi', 'Poli Gigi & Mulut', 'Senin – Sabtu', '08.00 – 12.30 WIB', 'Aktif', 3),
('Bd. Dewi Kartika, S.Tr.Keb', 'Bidan Koordinator', 'Poli KIA, KB & Persalinan', 'Senin – Sabtu', '07.30 – 13.30 WIB', 'Aktif', 4),
('Ns. Hendra Wijaya, S.Kep', 'Koordinator UGD', 'UGD 24 Jam', 'Shift 24 Jam', 'Siaga 24 Jam', 'Aktif', 5),
('Apt. Lestari Putri, S.Farm', 'Apoteker Penanggung Jawab', 'Instalasi Farmasi', 'Senin – Sabtu', '07.30 – 13.30 WIB', 'Aktif', 6);

INSERT IGNORE INTO `posts` (`title`, `slug`, `category`, `excerpt`, `content`, `image`, `author`, `status`, `views`, `published_at`) VALUES
('UPTD Puskesmas Sukaraja Gelar Posyandu Integrasi Layanan Primer (ILP) di Desa Sukaraja', 'posyandu-ilp-desa-sukaraja', 'Berita', 'Tim kesehatan UPTD Puskesmas Sukaraja bersama kader desa melaksanakan pelayanan kesehatan siklus hidup mulai dari balita, remaja, ibu hamil hingga lansia.', '<p>UPTD Puskesmas Sukaraja Kecamatan Buay Madang, Kabupaten OKU Timur, kembali melaksanakan kegiatan <strong>Posyandu Integrasi Layanan Primer (ILP)</strong> yang menyasar seluruh siklus kehidupan masyarakat di wilayah kerja Desa Sukaraja.</p><p>Berbeda dengan posyandu konvensional yang hanya berfokus pada ibu dan balita, Posyandu ILP melayani pemeriksaan kesehatan bagi bayi, balita, anak sekolah/remaja, usia produktif, ibu hamil, hingga warga lanjut usia (lansia) dalam satu tempat secara terpadu.</p><p>Kegiatan meliputi penimbangan dan pengukuran tinggi badan balita, pemberian vitamin dan imunisasi, pengecekan tekanan darah dan gula darah bagi warga dewasa dan lansia, serta penyuluhan gizi seimbang untuk pencegahan stunting.</p>', 'assets/images/gedung-puskesmas.jpg', 'Humas Puskesmas Sukaraja', 'published', 142, NOW()),
('Jadwal Pelayanan Imunisasi Rutin & Cek Kesehatan Gratis Bulan Ini', 'jadwal-imunisasi-rutin-dan-ckg', 'Pengumuman', 'Informasi jadwal layanan imunisasi bayi/balita serta alur pendaftaran Program Cek Kesehatan Gratis (CKG) bagi masyarakat Kecamatan Buay Madang.', '<p>Diberitahukan kepada seluruh masyarakat di wilayah kerja <strong>UPTD Puskesmas Sukaraja, Kec. Buay Madang, Kab. OKU Timur</strong>, bahwa pelayanan <strong>Imunisasi Rutin Lengkap</strong> dibuka setiap hari Selasa dan Kamis pukul 08.00 – 12.00 WIB di Ruang KIA/Imunisasi.</p><p>Selain itu, masyarakat yang berulang tahun dapat memanfaatkan program <strong>Cek Kesehatan Gratis (CKG)</strong> dengan membawa KTP/KK dan mendaftar melalui aplikasi SATUSEHAT Mobile atau langsung ke loket pendaftaran UPTD Puskesmas Sukaraja.</p>', 'assets/images/gedung-puskesmas.jpg', 'Tim Informasi & Pendaftaran', 'published', 215, NOW()),
('Kenali Gejala Awal Demam Berdarah (DBD) dan Terapkan 3M Plus di Lingkungan Rumah', 'kenali-gejala-dbd-dan-3m-plus', 'Edukasi', 'Memasuki musim penghujan, masyarakat diimbau mewaspadai nyamuk Aedes aegypti dengan rutin menguras penampungan air dan segera memeriksakan demam tinggi.', '<p>Demam Berdarah Dengue (DBD) merupakan penyakit yang ditularkan melalui gigitan nyamuk <em>Aedes aegypti</em> dan kerap meningkat saat musim penghujan.</p><p><strong>Langkah pencegahan 3M Plus:</strong> Menguras tempat penampungan air, Menutup rapat wadah air, Memanfaatkan barang bekas, serta menjaga kebersihan lingkungan rumah.</p>', 'assets/images/gedung-puskesmas.jpg', 'Promosi Kesehatan (Promkes)', 'published', 98, NOW()),
('Senam Prolanis dan Skrining Hipertensi & Diabetes Bersama Warga Lansia', 'senam-prolanis-dan-skrining-lansia', 'Berita', 'Puluhan peserta Prolanis mengikuti senam kebugaran pagi di halaman UPTD Puskesmas Sukaraja dilanjutkan pemeriksaan tekanan darah dan edukasi pola makan.', '<p>Halaman depan UPTD Puskesmas Sukaraja tampak semarak dengan kehadiran para peserta <strong>Program Pengelolaan Penyakit Kronis (Prolanis)</strong> yang mengikuti senam pagi bersama tenaga kesehatan.</p><p>Setelah sesi senam kebugaran, peserta mendapatkan pemeriksaan tekanan darah, pengecekan gula darah sewaktu, konsultasi dokter, serta pengambilan obat rutin.</p>', 'assets/images/gedung-puskesmas.jpg', 'Humas Puskesmas Sukaraja', 'published', 76, NOW());

SET FOREIGN_KEY_CHECKS = 1;
