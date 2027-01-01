<?php
$pageTitle = '';
$activePage = 'beranda';
require_once __DIR__ . '/includes/header.php';

$pdo = db();
$services = $pdo->query("SELECT * FROM services WHERE is_featured = 1 ORDER BY sort_order ASC, id ASC LIMIT 6")->fetchAll();
$doctors = $pdo->query("SELECT * FROM doctors WHERE status = 'Aktif' ORDER BY sort_order ASC, id ASC LIMIT 4")->fetchAll();
$posts = $pdo->query("SELECT * FROM posts WHERE status = 'published' ORDER BY published_at DESC, id DESC LIMIT 6")->fetchAll();
$totalServices = (int) $pdo->query("SELECT COUNT(*) FROM services")->fetchColumn();
$totalDoctors = (int) $pdo->query("SELECT COUNT(*) FROM doctors WHERE status = 'Aktif'")->fetchColumn();
?>

<!-- 1. HERO SECTION (Signature MediLife Split-Fade into Building Photo) -->
<section class="relative overflow-hidden bg-white border-b border-med-border">
    <!-- Right-weighted full-bleed building photograph -->
    <div class="absolute inset-0 lg:left-[30%]">
        <img src="assets/images/gedung-puskesmas.jpg"
             alt="Gedung UPTD Puskesmas Sukaraja Kec. Buay Madang Kab. OKU Timur"
             class="w-full h-full object-cover object-center">
    </div>
    <!-- Soft white-to-transparent horizontal fade (ala MediLife) -->
    <div class="absolute inset-0 hero-fade-overlay"></div>

    <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-14 pb-20 sm:pt-20 sm:pb-28 lg:py-24">
        <div class="max-w-xl space-y-5">
            <p class="text-sm font-bold text-med-blue">
                Selamat Datang di UPTD Puskesmas Sukaraja
            </p>
            <h1 class="text-4xl sm:text-5xl font-extrabold text-med-navy leading-[1.12] tracking-tight">
                Layanan Profesional.<br>
                <span class="text-med-blue">Sepenuh Hati.</span>
            </h1>
            <p class="text-sm sm:text-base text-med-body leading-relaxed max-w-md">
                Pelayanan kesehatan primer terpadu, tenaga medis berpengalaman, dan UGD 24 Jam bagi masyarakat Kecamatan Buay Madang, Kabupaten OKU Timur.
            </p>
            <div class="flex flex-wrap items-center gap-3 pt-2 pr-14 sm:pr-0">
                <a href="pendaftaran.php"
                   class="inline-flex items-center gap-2 bg-med-blue hover:bg-med-hover text-white font-bold text-sm px-6 py-3.5 rounded-lg shadow-sm transition">
                    <span>Daftar Layanan</span>
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13 7l5 5m0 0l-5 5m5-5H6"/></svg>
                </a>
                <a href="layanan.php"
                   class="inline-flex items-center gap-2 bg-white hover:bg-med-ice text-med-navy border border-slate-300 font-bold text-sm px-6 py-3.5 rounded-lg transition">
                    <span>Lihat Layanan</span>
                </a>
            </div>
        </div>
    </div>
</section>

<!-- 2. FOUR-COLUMN TRUST FEATURE STRIP (ala MediLife Bar dibawah Hero) -->
<section class="relative z-20 -mt-8 sm:-mt-10">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="bg-white rounded-2xl shadow-lg border border-med-border p-5 sm:p-6">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 lg:divide-x lg:divide-med-border">
                <div class="flex items-start gap-3.5 lg:pr-4">
                    <div class="w-11 h-11 rounded-xl bg-red-50 text-red-600 flex items-center justify-center shrink-0">
                        <?= serviceIconSvg('ambulance', 'w-5 h-5') ?>
                    </div>
                    <div>
                        <h2 class="text-sm font-extrabold text-med-navy">UGD 24 Jam</h2>
                        <p class="text-xs text-med-body mt-1 leading-relaxed">Penanganan kegawatdaruratan &amp; persalinan siaga setiap hari.</p>
                    </div>
                </div>

                <div class="flex items-start gap-3.5 lg:pl-5 lg:pr-4">
                    <div class="w-11 h-11 rounded-xl bg-med-ice text-med-blue flex items-center justify-center shrink-0">
                        <?= serviceIconSvg('stethoscope', 'w-5 h-5') ?>
                    </div>
                    <div>
                        <h2 class="text-sm font-extrabold text-med-navy">Tenaga Medis Kompeten</h2>
                        <p class="text-xs text-med-body mt-1 leading-relaxed">Dokter umum, dokter gigi, bidan, dan perawat tersertifikasi.</p>
                    </div>
                </div>

                <div class="flex items-start gap-3.5 lg:pl-5 lg:pr-4">
                    <div class="w-11 h-11 rounded-xl bg-med-ice text-med-blue flex items-center justify-center shrink-0">
                        <?= serviceIconSvg('flask', 'w-5 h-5') ?>
                    </div>
                    <div>
                        <h2 class="text-sm font-extrabold text-med-navy">Layanan Klaster ILP</h2>
                        <p class="text-xs text-med-body mt-1 leading-relaxed">Pelayanan siklus hidup terpadu dari balita hingga lansia.</p>
                    </div>
                </div>

                <div class="flex items-start gap-3.5 lg:pl-5">
                    <div class="w-11 h-11 rounded-xl bg-med-ice text-med-blue flex items-center justify-center shrink-0">
                        <?= serviceIconSvg('heart', 'w-5 h-5') ?>
                    </div>
                    <div>
                        <h2 class="text-sm font-extrabold text-med-navy">Ramah &amp; Transparan</h2>
                        <p class="text-xs text-med-body mt-1 leading-relaxed">Jalur prioritas lansia, ibu hamil, serta layanan Mobile JKN.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- 3. LAYANAN & KLASTER (6-Column Vertical Cards ala MediLife "Comprehensive Care for Every Need") -->
<section class="py-16 sm:py-20 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-10">
            <div>
                <p class="text-xs font-bold text-med-blue mb-1.5">Layanan Utama</p>
                <h2 class="text-2xl sm:text-3xl font-extrabold text-med-navy">Layanan Lengkap untuk Setiap Kebutuhan</h2>
            </div>
            <a href="layanan.php" class="inline-flex items-center gap-1.5 text-sm font-bold text-med-blue hover:text-med-navy shrink-0">
                <span>Lihat Semua Layanan</span>
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
            </a>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-4">
            <?php foreach ($services as $srv):
                $isUgd = stripos($srv['name'], 'UGD') !== false;
            ?>
            <a href="layanan.php<?= $isUgd ? '#ugd' : '' ?>"
               class="group bg-white hover:bg-med-ice border border-med-border hover:border-med-blue/40 rounded-2xl p-5 text-center transition flex flex-col items-center">
                <div class="w-12 h-12 rounded-xl <?= $isUgd ? 'bg-red-50 text-red-600' : 'bg-med-ice text-med-blue group-hover:bg-white' ?> flex items-center justify-center mb-4 transition">
                    <?= serviceIconSvg($srv['icon'], 'w-6 h-6') ?>
                </div>
                <h3 class="text-sm font-extrabold text-med-navy leading-snug mb-2"><?= e($srv['name']) ?></h3>
                <p class="text-xs text-med-body leading-relaxed line-clamp-3 flex-1"><?= e($srv['short_desc']) ?></p>
                <span class="mt-4 text-xs font-bold text-med-blue group-hover:underline">Selengkapnya</span>
            </a>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- 4. ABOUT SECTION (Split Photo + Story + 4 Factual Highlights ala "Healing Hands. Caring Hearts.") -->
<section class="py-16 sm:py-20 bg-med-ice border-y border-med-border">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-center">
            <!-- Left Photo -->
            <div class="lg:col-span-6">
                <div class="rounded-2xl overflow-hidden shadow-md border border-med-border bg-white p-2">
                    <img src="assets/images/gedung-puskesmas.jpg"
                         alt="UPTD Puskesmas Sukaraja Kec. Buay Madang"
                         class="w-full h-72 sm:h-[360px] object-cover rounded-xl">
                </div>
            </div>

            <!-- Right Copy + 4 Factual Stats -->
            <div class="lg:col-span-6 space-y-5">
                <p class="text-xs font-bold text-med-blue">Tentang UPTD Puskesmas Sukaraja</p>
                <h2 class="text-2xl sm:text-4xl font-extrabold text-med-navy leading-tight">
                    Melayani dengan Hati.<br>Menjaga Kesehatan Warga.
                </h2>
                <p class="text-sm sm:text-base text-med-body leading-relaxed">
                    Berlokasi di <strong><?= e(setting('address')) ?></strong>, kami menyelenggarakan pelayanan kesehatan tingkat pertama yang menyeluruh — mulai dari rawat jalan, imunisasi, kesehatan ibu dan anak, laboratorium, farmasi, hingga <strong>UGD &amp; Persalinan 24 Jam</strong>.
                </p>

                <!-- 4 Factual Highlights (sesuai data riil DB) -->
                <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 pt-2">
                    <div class="bg-white border border-med-border rounded-xl p-3.5">
                        <p class="text-xl font-extrabold text-med-blue">24 Jam</p>
                        <p class="text-[11px] font-semibold text-med-body mt-0.5">UGD &amp; Persalinan</p>
                    </div>
                    <div class="bg-white border border-med-border rounded-xl p-3.5">
                        <p class="text-xl font-extrabold text-med-navy"><?= $totalServices ?></p>
                        <p class="text-[11px] font-semibold text-med-body mt-0.5">Unit &amp; Poli Aktif</p>
                    </div>
                    <div class="bg-white border border-med-border rounded-xl p-3.5">
                        <p class="text-xl font-extrabold text-med-navy"><?= $totalDoctors ?></p>
                        <p class="text-[11px] font-semibold text-med-body mt-0.5">Tim Medis Utama</p>
                    </div>
                    <div class="bg-white border border-med-border rounded-xl p-3.5">
                        <p class="text-xl font-extrabold text-med-blue"><?= e(setting('ikm_score', '89.45')) ?></p>
                        <p class="text-[11px] font-semibold text-med-body mt-0.5">Nilai IKM (<?= e(setting('ikm_grade')) ?>)</p>
                    </div>
                </div>

                <div class="pt-2 flex flex-wrap items-center gap-4">
                    <a href="profil.php" class="inline-flex items-center gap-2 bg-med-navy hover:bg-med-blue text-white font-bold text-sm px-6 py-3 rounded-lg transition">
                        <span>Profil &amp; Visi Misi</span>
                    </a>
                    <a href="jadwal.php" class="text-sm font-bold text-med-blue hover:text-med-navy transition">
                        Cek Jadwal Dokter
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- 5. JADWAL DOKTER & TIM MEDIS (4-Column Clean Strip) -->
<section class="py-16 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-8">
            <div>
                <p class="text-xs font-bold text-med-blue mb-1.5">Tenaga Kesehatan</p>
                <h2 class="text-2xl sm:text-3xl font-extrabold text-med-navy">Jadwal Dokter &amp; Tim Medis</h2>
            </div>
            <a href="jadwal.php" class="inline-flex items-center gap-1.5 text-sm font-bold text-med-blue hover:text-med-navy">
                <span>Lihat Semua Jadwal</span>
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
            </a>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
            <?php foreach ($doctors as $doc):
                $initials = mb_strtoupper(mb_substr(preg_replace('/^(drg?\.|Bd\.|Ns\.|Apt\.)\s*/i', '', $doc['name']), 0, 2));
            ?>
            <div class="bg-white rounded-2xl border border-med-border p-5 hover:border-med-blue/40 hover:shadow-md transition flex flex-col">
                <div class="flex items-center gap-3.5 mb-4">
                    <?php if (!empty($doc['photo']) && file_exists(__DIR__ . '/' . $doc['photo'])): ?>
                        <img src="<?= e($doc['photo']) ?>" alt="<?= e($doc['name']) ?>" class="w-14 h-14 rounded-xl object-cover shrink-0 border border-med-border">
                    <?php else: ?>
                        <div class="w-14 h-14 rounded-xl bg-med-ice text-med-navy font-extrabold text-lg flex items-center justify-center shrink-0 border border-med-border">
                            <?= e($initials) ?>
                        </div>
                    <?php endif; ?>
                    <div class="min-w-0">
                        <p class="text-[11px] font-bold text-med-blue"><?= e($doc['role_title']) ?></p>
                        <h3 class="font-extrabold text-sm text-med-navy truncate"><?= e($doc['name']) ?></h3>
                    </div>
                </div>
                <div class="bg-med-ice rounded-xl p-3 text-xs space-y-1 mt-auto">
                    <p class="font-bold text-med-navy"><?= e($doc['poli']) ?></p>
                    <p class="text-med-body"><?= e($doc['schedule_days']) ?> · <?= e($doc['schedule_hours']) ?></p>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- 6. BERITA, PENGUMUMAN & EDUKASI (3-Column Clean Cards ala MediLife Lower Grid) -->
<section class="py-16 bg-med-ice border-t border-med-border" x-data="{ tab: 'Semua' }">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 mb-8">
            <div>
                <p class="text-xs font-bold text-med-blue mb-1.5">Informasi Terkini</p>
                <h2 class="text-2xl sm:text-3xl font-extrabold text-med-navy">Berita, Pengumuman &amp; Edukasi</h2>
            </div>
            <div class="flex flex-wrap items-center gap-2">
                <?php foreach (['Semua', 'Berita', 'Pengumuman', 'Edukasi'] as $cat): ?>
                <button @click="tab = '<?= $cat ?>'"
                        :class="tab === '<?= $cat ?>' ? 'bg-med-blue text-white border-med-blue' : 'bg-white text-med-body border-med-border hover:text-med-navy'"
                        class="px-4 py-2 rounded-lg text-xs font-bold border transition">
                    <?= $cat ?>
                </button>
                <?php endforeach; ?>
                <a href="berita.php" class="text-xs font-bold text-med-blue hover:text-med-navy px-2">Semua Berita</a>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <?php foreach ($posts as $post):
                $img = (!empty($post['image']) && file_exists(__DIR__ . '/' . $post['image'])) ? $post['image'] : 'assets/images/gedung-puskesmas.jpg';
            ?>
            <article x-show="tab === 'Semua' || tab === '<?= e($post['category']) ?>'"
                     x-transition
                     class="bg-white rounded-2xl overflow-hidden border border-med-border hover:shadow-md transition flex flex-col group">
                <a href="berita-detail.php?slug=<?= e($post['slug']) ?>" class="block h-44 overflow-hidden bg-med-mist relative">
                    <img src="<?= e($img) ?>" alt="<?= e($post['title']) ?>" class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                    <span class="absolute top-3 left-3 text-[11px] font-bold px-2.5 py-1 rounded-md bg-white/95 text-med-navy shadow-sm">
                        <?= e($post['category']) ?>
                    </span>
                </a>
                <div class="p-5 flex-1 flex flex-col">
                    <p class="text-xs text-slate-400 font-medium mb-2"><?= formatDateIndo($post['published_at']) ?></p>
                    <h3 class="font-extrabold text-base text-med-navy group-hover:text-med-blue transition line-clamp-2 mb-2">
                        <a href="berita-detail.php?slug=<?= e($post['slug']) ?>"><?= e($post['title']) ?></a>
                    </h3>
                    <p class="text-xs sm:text-sm text-med-body line-clamp-3 leading-relaxed flex-1">
                        <?= e($post['excerpt'] ?: strip_tags($post['content'])) ?>
                    </p>
                    <a href="berita-detail.php?slug=<?= e($post['slug']) ?>" class="mt-4 text-xs font-bold text-med-blue hover:underline">
                        Baca Selengkapnya
                    </a>
                </div>
            </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- 7. ROYAL BLUE CTA BANNER (Signature MediLife "Book an Appointment" Strip) -->
<section class="pt-14 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="bg-med-blue rounded-2xl px-6 py-8 sm:px-10 sm:py-10 flex flex-col md:flex-row items-start md:items-center justify-between gap-6 shadow-lg">
            <div class="flex items-start sm:items-center gap-4 text-white">
                <div class="w-12 h-12 rounded-xl bg-white/15 flex items-center justify-center shrink-0">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                </div>
                <div>
                    <h2 class="text-xl sm:text-2xl font-extrabold">Pendaftaran &amp; Antrean Layanan</h2>
                    <p class="text-xs sm:text-sm text-blue-100 mt-1">Daftar mudah via Mobile JKN, loket prioritas, atau akses langsung UGD 24 Jam.</p>
                </div>
            </div>
            <div class="flex flex-wrap items-center gap-3 shrink-0">
                <a href="pendaftaran.php" class="bg-white hover:bg-med-ice text-med-navy font-extrabold text-sm px-6 py-3 rounded-lg shadow-sm transition">
                    Daftar Sekarang
                </a>
                <a href="kontak.php#pengaduan" class="bg-med-navy/40 hover:bg-med-navy/60 text-white border border-white/25 font-bold text-sm px-5 py-3 rounded-lg transition">
                    Pengaduan &amp; Saran
                </a>
            </div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
