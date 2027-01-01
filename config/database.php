<?php
require_once __DIR__ . '/config.php';

/**
 * Mengembalikan koneksi PDO tunggal (MySQL untuk Hostinger / SQLite untuk lokal).
 */
function db(): PDO
{
    static $pdo = null;
    if ($pdo !== null) {
        return $pdo;
    }

    try {
        if (DB_DRIVER === 'mysql') {
            $dsn = sprintf(
                'mysql:host=%s;dbname=%s;charset=%s',
                DB_HOST,
                DB_NAME,
                DB_CHARSET
            );
            $pdo = new PDO($dsn, DB_USER, DB_PASS, [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
            ]);
        } else {
            $dir = dirname(SQLITE_PATH);
            if (!is_dir($dir)) {
                mkdir($dir, 0755, true);
            }
            $isNew = !file_exists(SQLITE_PATH);
            $pdo = new PDO('sqlite:' . SQLITE_PATH, null, null, [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            ]);
            $pdo->exec('PRAGMA foreign_keys = ON;');

            if ($isNew || !sqliteTableExists($pdo, 'settings')) {
                initSqliteDatabase($pdo);
            }
        }
    } catch (PDOException $e) {
        http_response_code(500);
        echo '<div style="font-family:sans-serif;max-width:600px;margin:40px auto;padding:24px;border:1px solid #fecaca;background:#fef2f2;border-radius:12px;color:#991b1b;">';
        echo '<h2 style="margin-top:0;">Koneksi Database Gagal</h2>';
        echo '<p>Pastikan pengaturan di <code>config/config.php</code> sudah sesuai.</p>';
        echo '<pre style="white-space:pre-wrap;font-size:12px;">' . htmlspecialchars($e->getMessage()) . '</pre>';
        echo '</div>';
        exit;
    }

    return $pdo;
}

function sqliteTableExists(PDO $pdo, string $table): bool
{
    $stmt = $pdo->prepare("SELECT name FROM sqlite_master WHERE type='table' AND name = ?");
    $stmt->execute([$table]);
    return (bool) $stmt->fetchColumn();
}

/**
 * Inisialisasi otomatis tabel & data awal UPTD Puskesmas Sukaraja untuk mode SQLite lokal.
 */
function initSqliteDatabase(PDO $pdo): void
{
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS users (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            username VARCHAR(50) NOT NULL UNIQUE,
            name VARCHAR(100) NOT NULL,
            password_hash VARCHAR(255) NOT NULL,
            role VARCHAR(20) NOT NULL DEFAULT 'admin',
            created_at DATETIME DEFAULT CURRENT_TIMESTAMP
        );

        CREATE TABLE IF NOT EXISTS posts (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            title VARCHAR(255) NOT NULL,
            slug VARCHAR(255) NOT NULL UNIQUE,
            category VARCHAR(30) NOT NULL DEFAULT 'Berita',
            excerpt TEXT,
            content TEXT NOT NULL,
            image VARCHAR(255) DEFAULT NULL,
            author VARCHAR(100) DEFAULT 'Humas Puskesmas Sukaraja',
            status VARCHAR(20) NOT NULL DEFAULT 'published',
            views INTEGER NOT NULL DEFAULT 0,
            published_at DATETIME DEFAULT CURRENT_TIMESTAMP,
            created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
            updated_at DATETIME DEFAULT CURRENT_TIMESTAMP
        );

        CREATE TABLE IF NOT EXISTS services (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            name VARCHAR(120) NOT NULL,
            cluster VARCHAR(80) NOT NULL DEFAULT 'Klaster 2 - Ibu & Anak',
            short_desc TEXT NOT NULL,
            schedule VARCHAR(120) NOT NULL,
            requirements TEXT,
            icon VARCHAR(40) NOT NULL DEFAULT 'stethoscope',
            is_featured INTEGER NOT NULL DEFAULT 1,
            sort_order INTEGER NOT NULL DEFAULT 0
        );

        CREATE TABLE IF NOT EXISTS doctors (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            name VARCHAR(120) NOT NULL,
            role_title VARCHAR(100) NOT NULL,
            poli VARCHAR(100) NOT NULL,
            schedule_days VARCHAR(100) NOT NULL,
            schedule_hours VARCHAR(80) NOT NULL,
            photo VARCHAR(255) DEFAULT NULL,
            status VARCHAR(20) NOT NULL DEFAULT 'Aktif',
            sort_order INTEGER NOT NULL DEFAULT 0
        );

        CREATE TABLE IF NOT EXISTS complaints (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            name VARCHAR(120) NOT NULL,
            phone VARCHAR(30) NOT NULL,
            category VARCHAR(50) NOT NULL DEFAULT 'Saran & Masukan',
            message TEXT NOT NULL,
            status VARCHAR(20) NOT NULL DEFAULT 'Baru',
            created_at DATETIME DEFAULT CURRENT_TIMESTAMP
        );

        CREATE TABLE IF NOT EXISTS settings (
            setting_key VARCHAR(80) PRIMARY KEY,
            setting_value TEXT NOT NULL
        );
    ");

    // Seed Admin User (admin / sukaraja2026)
    $stmt = $pdo->prepare("INSERT OR IGNORE INTO users (username, name, password_hash, role) VALUES (?, ?, ?, ?)");
    $stmt->execute(['admin', 'Admin UPTD Puskesmas Sukaraja', '$2y$10$6LKbMyiP3n4IFb1m7iWk7u/GBs68CO2A8J5/BUvvX8Kxirqs1tINO', 'admin']);

    // Seed Settings
    $defaultSettings = [
        'site_name' => 'UPTD Puskesmas Sukaraja',
        'site_tagline' => 'Melayani dengan Sepenuh Hati, Profesional, dan Ramah untuk Masyarakat Sehat Buay Madang',
        'address' => 'Jln. Raya Desa Sukaraja, Kec. Buay Madang, Kab. OKU Timur, Sumatera Selatan',
        'maps_url' => 'https://maps.google.com/?q=UPTD+Puskesmas+Sukaraja+Buay+Madang+OKU+Timur',
        'maps_embed' => 'https://www.google.com/maps?q=UPTD+Puskesmas+Sukaraja+Buay+Madang+OKU+Timur&output=embed',
        'phone' => '(0735) 481-000',
        'whatsapp_info' => '6281278901234',
        'whatsapp_ugd' => '6281278905678',
        'email' => 'puskesmassukaraja.okut@gmail.com',
        'hours_weekday' => 'Senin – Kamis: 07.30 – 14.00 WIB',
        'hours_friday' => 'Jumat: 07.30 – 11.30 WIB',
        'hours_saturday' => 'Sabtu: 07.30 – 13.00 WIB',
        'hours_ugd' => 'UGD & Persalinan: Buka 24 Jam Setiap Hari',
        'running_text' => 'Selamat datang di Website Resmi UPTD Puskesmas Sukaraja Kec. Buay Madang Kab. OKU Timur • Layanan UGD & Persalinan Buka 24 Jam • Pendaftaran Rawat Jalan dapat menggunakan Mobile JKN • Mari wujudkan Zona Integritas menuju Wilayah Bebas dari Korupsi (WBK).',
        'popup_active' => '1',
        'popup_title' => 'Layanan Cek Kesehatan Gratis (CKG) & UGD 24 Jam',
        'popup_body' => 'UPTD Puskesmas Sukaraja melayani Cek Kesehatan Gratis bagi warga yang berulang tahun serta layanan UGD 24 Jam setiap hari. Bawalah KTP/KK atau kartu BPJS/KIS saat berkunjung.',
        'ikm_score' => '89.45',
        'ikm_grade' => 'Sangat Baik',
        'ikm_period' => 'Semester II 2026',
        'survey_url' => 'kontak.php#survei',
        'lapor_url' => 'https://www.lapor.go.id/',
        'head_name' => 'dr. H. Ahmad Fauzi, M.Kes',
        'head_title' => 'Kepala UPTD Puskesmas Sukaraja',
        'facebook_url' => 'https://facebook.com',
        'instagram_url' => 'https://instagram.com',
        'youtube_url' => 'https://youtube.com',
        'visitor_total' => '12480',
        'visitor_today' => '48',
        'visitor_date' => date('Y-m-d'),
    ];

    $stmtSet = $pdo->prepare("INSERT OR IGNORE INTO settings (setting_key, setting_value) VALUES (?, ?)");
    foreach ($defaultSettings as $k => $v) {
        $stmtSet->execute([$k, $v]);
    }

    // Seed Services (Klaster ILP & Layanan Utama Puskesmas)
    $countServices = (int) $pdo->query("SELECT COUNT(*) FROM services")->fetchColumn();
    if ($countServices === 0) {
        $services = [
            ['UGD 24 Jam & Tindakan', 'Lintas Klaster', 'Penanganan kegawatdaruratan medis, kecelakaan ringan, observasi, dan rujukan cepat dengan ambulans siaga 24 jam.', 'Buka 24 Jam (Setiap Hari)', 'Tanpa antrean pendaftaran; cukup membawa KTP/BPJS (dapat menyusul untuk kondisi darurat).', 'ambulance', 1, 1],
            ['Poli Umum (Dewasa)', 'Klaster 3 - Dewasa & Lansia', 'Pemeriksaan kesehatan umum, pengobatan penyakit akut maupun kronis, surat keterangan sehat, dan konsultasi dokter.', 'Senin – Sabtu, 07.30 – 13.00 WIB', 'Membawa KTP / KK dan Kartu BPJS/KIS aktif (untuk peserta JKN).', 'stethoscope', 1, 2],
            ['Poli KIA, KB & Persalinan', 'Klaster 2 - Ibu & Anak', 'Pemeriksaan kehamilan (ANC terpadu), pelayanan KB, nifas, konseling gizi ibu hamil, dan persalinan normal 24 jam.', 'Poli: Senin – Sabtu | Persalinan: 24 Jam', 'Membawa Buku KIA (Pink), KTP/KK, dan Kartu BPJS/KIS.', 'heart', 1, 3],
            ['Poli Anak & MTBS', 'Klaster 2 - Ibu & Anak', 'Manajemen Terpadu Balita Sakit (MTBS), pemantauan tumbuh kembang anak, konseling menyusui, dan imunisasi dasar lengkap.', 'Senin – Sabtu, 07.30 – 13.00 WIB', 'Membawa Buku KIA / KMS dan KK.', 'baby', 1, 4],
            ['Poli Gigi & Mulut', 'Lintas Klaster', 'Pemeriksaan kesehatan gigi, penambalan, pencabutan gigi sulung/permanen, pembersihan karang gigi, dan edukasi kesehatan mulut.', 'Senin – Sabtu, 08.00 – 12.30 WIB', 'Membawa KTP/KK dan Kartu BPJS/KIS.', 'tooth', 1, 5],
            ['Poli Lansia & Prolanis', 'Klaster 3 - Dewasa & Lansia', 'Pelayanan prioritas warga usia lanjut (≥60 tahun), skrining hipertensi & diabetes melitus, serta senam dan edukasi Prolanis.', 'Senin – Sabtu, 07.30 – 12.30 WIB', 'Loket prioritas lansia; membawa KTP dan kartu kontrol/BPJS.', 'users', 1, 6],
            ['Laboratorium Klinik', 'Lintas Klaster', 'Pemeriksaan darah rutin, gula darah, kolesterol, asam urat, tes kehamilan, urin rutin, serta pemeriksaan dahak BTA/TBC.', 'Senin – Sabtu, 07.30 – 13.00 WIB', 'Membawa surat pengantar dari dokter/poli Puskesmas.', 'flask', 1, 7],
            ['Farmasi & Konseling Obat', 'Lintas Klaster', 'Pelayanan resep obat generik bermutu, pemberian informasi aturan pakai obat, dan edukasi kepatuhan minum obat.', 'Senin – Sabtu & 24 Jam (UGD)', 'Menyerahkan resep resmi dari poli atau UGD UPTD Puskesmas Sukaraja.', 'pill', 1, 8],
        ];
        $stmtSrv = $pdo->prepare("INSERT INTO services (name, cluster, short_desc, schedule, requirements, icon, is_featured, sort_order) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
        foreach ($services as $s) {
            $stmtSrv->execute($s);
        }
    }

    // Seed Doctors / Nakes
    $countDoctors = (int) $pdo->query("SELECT COUNT(*) FROM doctors")->fetchColumn();
    if ($countDoctors === 0) {
        $doctors = [
            ['dr. Rina Oktaviani', 'Dokter Umum', 'Poli Umum & UGD', 'Senin – Sabtu', '08.00 – 13.00 WIB', 'Aktif', 1],
            ['dr. Budi Santoso', 'Dokter Umum', 'Poli Umum & Lansia', 'Senin – Jumat', '08.00 – 14.00 WIB', 'Aktif', 2],
            ['drg. Siti Rahmawati', 'Dokter Gigi', 'Poli Gigi & Mulut', 'Senin – Sabtu', '08.00 – 12.30 WIB', 'Aktif', 3],
            ['Bd. Dewi Kartika, S.Tr.Keb', 'Bidan Koordinator', 'Poli KIA, KB & Persalinan', 'Senin – Sabtu', '07.30 – 13.30 WIB', 'Aktif', 4],
            ['Ns. Hendra Wijaya, S.Kep', 'Koordinator UGD', 'UGD 24 Jam', 'Shift 24 Jam', 'Siaga 24 Jam', 'Aktif', 5],
            ['Apt. Lestari Putri, S.Farm', 'Apoteker Penanggung Jawab', 'Instalasi Farmasi', 'Senin – Sabtu', '07.30 – 13.30 WIB', 'Aktif', 6],
        ];
        $stmtDoc = $pdo->prepare("INSERT INTO doctors (name, role_title, poli, schedule_days, schedule_hours, status, sort_order) VALUES (?, ?, ?, ?, ?, ?, ?)");
        foreach ($doctors as $d) {
            $stmtDoc->execute($d);
        }
    }

    // Seed Posts (Berita, Pengumuman, Edukasi)
    $countPosts = (int) $pdo->query("SELECT COUNT(*) FROM posts")->fetchColumn();
    if ($countPosts === 0) {
        $posts = [
            [
                'UPTD Puskesmas Sukaraja Gelar Posyandu Integrasi Layanan Primer (ILP) di Desa Sukaraja',
                'posyandu-ilp-desa-sukaraja',
                'Berita',
                'Tim kesehatan UPTD Puskesmas Sukaraja bersama kader desa melaksanakan pelayanan kesehatan siklus hidup mulai dari balita, remaja, ibu hamil hingga lansia.',
                "<p>UPTD Puskesmas Sukaraja Kecamatan Buay Madang, Kabupaten OKU Timur, kembali melaksanakan kegiatan <strong>Posyandu Integrasi Layanan Primer (ILP)</strong> yang menyasar seluruh siklus kehidupan masyarakat di wilayah kerja Desa Sukaraja.</p><p>Berbeda dengan posyandu konvensional yang hanya berfokus pada ibu dan balita, Posyandu ILP melayani pemeriksaan kesehatan bagi bayi, balita, anak sekolah/remaja, usia produktif, ibu hamil, hingga warga lanjut usia (lansia) dalam satu tempat secara terpadu.</p><p>Kegiatan meliputi penimbangan dan pengukuran tinggi badan balita, pemberian vitamin dan imunisasi, pengecekan tekanan darah dan gula darah bagi warga dewasa dan lansia, serta penyuluhan gizi seimbang untuk pencegahan stunting.</p><p>Kepala UPTD Puskesmas Sukaraja menyampaikan apresiasi kepada seluruh kader posyandu dan perangkat desa yang terus aktif mengajak warga memeriksakan kesehatannya secara rutin setiap bulan.</p>",
                'assets/images/gedung-puskesmas.jpg',
                'Humas Puskesmas Sukaraja',
                'published',
                142,
                date('Y-m-d H:i:s', strtotime('-2 days'))
            ],
            [
                'Jadwal Pelayanan Imunisasi Rutin & Cek Kesehatan Gratis Bulan Ini',
                'jadwal-imunisasi-rutin-dan-ckg',
                'Pengumuman',
                'Informasi jadwal layanan imunisasi bayi/balita serta alur pendaftaran Program Cek Kesehatan Gratis (CKG) bagi masyarakat Kecamatan Buay Madang.',
                "<p>Diberitahukan kepada seluruh masyarakat di wilayah kerja <strong>UPTD Puskesmas Sukaraja, Kec. Buay Madang, Kab. OKU Timur</strong>, bahwa pelayanan <strong>Imunisasi Rutin Lengkap</strong> dibuka setiap hari Selasa dan Kamis pukul 08.00 – 12.00 WIB di Ruang KIA/Imunisasi.</p><p>Selain itu, masyarakat yang berulang tahun dapat memanfaatkan program <strong>Cek Kesehatan Gratis (CKG)</strong> dengan membawa KTP/KK dan mendaftar melalui aplikasi SATUSEHAT Mobile atau langsung ke loket pendaftaran UPTD Puskesmas Sukaraja.</p><p>Untuk layanan gawat darurat dan persalinan, <strong>UGD 24 Jam UPTD Puskesmas Sukaraja</strong> tetap beroperasi penuh setiap hari termasuk hari libur.</p>",
                'assets/images/gedung-puskesmas.jpg',
                'Tim Informasi & Pendaftaran',
                'published',
                215,
                date('Y-m-d H:i:s', strtotime('-5 days'))
            ],
            [
                'Kenali Gejala Awal Demam Berdarah (DBD) dan Terapkan 3M Plus di Lingkungan Rumah',
                'kenali-gejala-dbd-dan-3m-plus',
                'Edukasi',
                'Memasuki musim penghujan, masyarakat diimbau mewaspadai nyamuk Aedes aegypti dengan rutin menguras penampungan air dan segera memeriksakan demam tinggi.',
                "<p>Demam Berdarah Dengue (DBD) merupakan penyakit yang ditularkan melalui gigitan nyamuk <em>Aedes aegypti</em> dan kerap meningkat saat pergantian musim atau musim penghujan.</p><p><strong>Gejala yang perlu diwaspadai:</strong> demam tinggi mendadak 2–7 hari, nyeri kepala dan belakang mata, nyeri otot/sendi, mual/muntah, serta muncul bintik-bintik merah pada kulit.</p><p><strong>Langkah pencegahan 3M Plus:</strong></p><ul><li><strong>Menguras</strong> tempat penampungan air secara rutin minimal seminggu sekali.</li><li><strong>Menutup</strong> rapat tempat penyimpanan air.</li><li><strong>Memanfaatkan/Mendaur ulang</strong> barang bekas yang berpotensi menampung air hujan.</li><li><strong>Plus</strong> menaburkan bubuk larvasida, menggunakan kelambu/lotion anti nyamuk, dan menjaga kebersihan halaman rumah.</li></ul><p>Jika anggota keluarga mengalami demam tinggi mendadak, segera bawa ke <strong>Poli Umum atau UGD 24 Jam UPTD Puskesmas Sukaraja</strong> untuk pemeriksaan lebih lanjut.</p>",
                'assets/images/gedung-puskesmas.jpg',
                'Promosi Kesehatan (Promkes)',
                'published',
                98,
                date('Y-m-d H:i:s', strtotime('-9 days'))
            ],
            [
                'Senam Prolanis dan Skrining Hipertensi & Diabetes Bersama Warga Lansia',
                'senam-prolanis-dan-skrining-lansia',
                'Berita',
                'Puluhan peserta Prolanis mengikuti senam kebugaran pagi di halaman UPTD Puskesmas Sukaraja dilanjutkan pemeriksaan tekanan darah dan edukasi pola makan.',
                "<p>Halaman depan UPTD Puskesmas Sukaraja tampak semarak dengan kehadiran para peserta <strong>Program Pengelolaan Penyakit Kronis (Prolanis)</strong> yang mengikuti senam pagi bersama tenaga kesehatan.</p><p>Setelah sesi senam kebugaran, peserta mendapatkan pemeriksaan tekanan darah, pengecekan gula darah sewaktu, konsultasi dokter, serta pengambilan obat rutin bagi penderita hipertensi dan diabetes melitus.</p><p>Kegiatan rutin ini bertujuan menjaga kualitas hidup warga lansia dan penyandang penyakit kronis agar tetap aktif, bugar, dan terkontrol kesehatannya.</p>",
                'assets/images/gedung-puskesmas.jpg',
                'Humas Puskesmas Sukaraja',
                'published',
                76,
                date('Y-m-d H:i:s', strtotime('-14 days'))
            ],
        ];
        $stmtPost = $pdo->prepare("INSERT INTO posts (title, slug, category, excerpt, content, image, author, status, views, published_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
        foreach ($posts as $p) {
            $stmtPost->execute($p);
        }
    }
}
