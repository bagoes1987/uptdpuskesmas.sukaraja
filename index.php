<?php
$pageTitle = '';
$activePage = 'beranda';
require_once __DIR__ . '/includes/header.php';

$pdo = db();
$services = $pdo->query("SELECT * FROM services WHERE is_featured = 1 ORDER BY sort_order ASC, id ASC LIMIT 8")->fetchAll();
$doctors = $pdo->query("SELECT * FROM doctors WHERE status = 'Aktif' ORDER BY sort_order ASC, id ASC LIMIT 4")->fetchAll();
$posts = $pdo->query("SELECT * FROM posts WHERE status = 'published' ORDER BY published_at DESC, id DESC LIMIT 6")->fetchAll();

$popupActive = setting('popup_active', '0') === '1';
$popupTitle = setting('popup_title', '');
$popupBody = setting('popup_body', '');
?>

<?php if ($popupActive && $popupTitle !== ''): ?>
<!-- Popup Informasi Awal (bisa diatur dari /admin/pengaturan.php) -->
<div x-data="{ open: !sessionStorage.getItem('pkm_popup_closed') }"
     x-show="open" x-cloak x-transition.opacity
     class="fixed inset-0 z-50 bg-slate-900/60 backdrop-blur-sm flex items-center justify-center p-4"
     @click.self="open = false; sessionStorage.setItem('pkm_popup_closed', '1')">
    <div class="bg-white rounded-3xl max-w-lg w-full overflow-hidden shadow-2xl border border-emerald-100">
        <div class="relative h-44 bg-pkm-deep">
            <img src="assets/images/gedung-puskesmas.jpg" alt="UPTD Puskesmas Sukaraja" class="w-full h-full object-cover opacity-80">
            <div class="absolute inset-0 bg-gradient-to-t from-pkm-deep/90 via-pkm-deep/40 to-transparent"></div>
            <span class="absolute top-4 left-4 bg-white/95 text-pkm-deep text-xs font-extrabold px-3 py-1 rounded-full shadow">INFORMASI TERKINI</span>
            <button @click="open = false; sessionStorage.setItem('pkm_popup_closed', '1')"
                    aria-label="Tutup popup"
                    class="absolute top-4 right-4 w-8 h-8 rounded-full bg-black/40 hover:bg-black/60 text-white flex items-center justify-center transition">✕</button>
            <h3 class="absolute bottom-4 left-5 right-5 text-white font-extrabold text-lg leading-snug"><?= e($popupTitle) ?></h3>
        </div>
        <div class="p-6 space-y-4">
            <p class="text-sm text-gray-600 leading-relaxed"><?= nl2br(e($popupBody)) ?></p>
            <div class="flex items-center justify-end gap-2 pt-1">
                <a href="pendaftaran.php" class="px-4 py-2.5 rounded-full bg-pkm-mint text-pkm-deep text-xs font-bold hover:bg-emerald-200/70 transition">Panduan Pendaftaran</a>
                <button @click="open = false; sessionStorage.setItem('pkm_popup_closed', '1')"
                        class="px-5 py-2.5 rounded-full bg-pkm-primary hover:bg-pkm-deep text-white text-xs font-bold transition">Tutup</button>
            </div>
        </div>
    </div>
</div>
<?php endif; ?>

<!-- 1. HERO BANNER + QUICK ACTION DOCK -->
<section class="relative">
    <div class="relative min-h-[470px] sm:min-h-[540px] flex items-center overflow-hidden bg-pkm-deep">
        <img src="assets/images/gedung-puskesmas.jpg"
             alt="Gedung UPTD Puskesmas Sukaraja Kec. Buay Madang Kab. OKU Timur"
             class="absolute inset-0 w-full h-full object-cover object-center scale-100">
        <!-- Overlay gradasi hijau khas gedung -->
        <div class="absolute inset-0 bg-gradient-to-r from-[#0F4A2D]/90 via-[#1E7F4F]/75 to-[#145C39]/45"></div>
        <div class="absolute inset-0 bg-gradient-to-t from-[#0F4A2D]/85 via-transparent to-transparent"></div>

        <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14 sm:py-20 pb-28 sm:pb-32 w-full">
            <div class="max-w-2xl space-y-5">
                <div class="inline-flex flex-wrap items-center gap-2">
                    <span class="inline-flex items-center gap-2 bg-white/15 backdrop-blur-md border border-white/25 text-white text-xs font-bold px-3.5 py-1.5 rounded-full">
                        <span class="w-2 h-2 rounded-full bg-emerald-300"></span>
                        Dinas Kesehatan Kab. OKU Timur
                    </span>
                    <span class="inline-flex items-center gap-1.5 bg-red-600 text-white text-xs font-bold px-3.5 py-1.5 rounded-full shadow">
                        <span class="w-2 h-2 rounded-full bg-white ugd-dot"></span>
                        UGD & Persalinan 24 Jam
                    </span>
                </div>

                <h1 class="text-3xl sm:text-5xl font-extrabold text-white leading-tight tracking-tight">
                    Melayani dengan Sepenuh Hati untuk Masyarakat Sehat
                </h1>
                <p class="text-sm sm:text-base text-emerald-50/95 leading-relaxed max-w-xl">
                    <?= e(setting('site_tagline')) ?>. Berlokasi di <?= e(setting('address')) ?>.
                </p>

                <div class="flex flex-wrap items-center gap-3 pt-2">
                    <a href="pendaftaran.php" class="inline-flex items-center gap-2 bg-white text-pkm-deep hover:bg-pkm-mint font-extrabold text-sm px-6 py-3.5 rounded-full shadow-lg transition">
                        <span>Pendaftaran Layanan</span>
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.3" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13 7l5 5m0 0l-5 5m5-5H6"/></svg>
                    </a>
                    <a href="jadwal.php" class="inline-flex items-center gap-2 bg-white/15 hover:bg-white/25 backdrop-blur-md border border-white/30 text-white font-bold text-sm px-6 py-3.5 rounded-full transition">
                        <span>Lihat Jadwal Dokter</span>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- QUICK ACTION DOCK (Menempel di bawah Hero, ala RS Persahabatan) -->
    <div class="relative z-20 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 -mt-16 sm:-mt-20">
        <div class="bg-white rounded-3xl shadow-xl border border-emerald-100 p-4 sm:p-6">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-4 items-center">
                <!-- Search Box -->
                <div class="lg:col-span-4">
                    <label class="block text-[11px] font-extrabold uppercase tracking-wider text-pkm-primary mb-1.5">Cari Dokter, Poli, atau Berita</label>
                    <button @click="searchOpen = true; $nextTick(() => $refs.searchInput.focus())"
                            type="button"
                            class="w-full flex items-center justify-between gap-2 bg-pkm-soft hover:bg-pkm-mint border border-emerald-200/80 text-gray-500 text-sm px-4 py-3 rounded-2xl transition text-left">
                        <span class="truncate">Ketik poli, nama dokter, info...</span>
                        <svg class="w-4 h-4 text-pkm-primary shrink-0" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                    </button>
                </div>

                <!-- 5 Quick Action Cards -->
                <div class="lg:col-span-8 grid grid-cols-2 sm:grid-cols-5 gap-2.5 sm:gap-3">
                    <a href="pendaftaran.php" class="group flex flex-col items-center justify-center text-center p-3 rounded-2xl bg-pkm-soft hover:bg-pkm-primary hover:text-white border border-emerald-100 transition">
                        <span class="w-10 h-10 rounded-xl bg-white text-pkm-primary shadow-sm flex items-center justify-center mb-2 group-hover:scale-105 transition">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                        </span>
                        <span class="text-xs font-bold leading-tight">Daftar Online</span>
                    </a>

                    <a href="jadwal.php" class="group flex flex-col items-center justify-center text-center p-3 rounded-2xl bg-pkm-soft hover:bg-pkm-primary hover:text-white border border-emerald-100 transition">
                        <span class="w-10 h-10 rounded-xl bg-white text-pkm-primary shadow-sm flex items-center justify-center mb-2 group-hover:scale-105 transition">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                        </span>
                        <span class="text-xs font-bold leading-tight">Jadwal Dokter</span>
                    </a>

                    <a href="layanan.php" class="group flex flex-col items-center justify-center text-center p-3 rounded-2xl bg-pkm-soft hover:bg-pkm-primary hover:text-white border border-emerald-100 transition">
                        <span class="w-10 h-10 rounded-xl bg-white text-pkm-primary shadow-sm flex items-center justify-center mb-2 group-hover:scale-105 transition">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                        </span>
                        <span class="text-xs font-bold leading-tight">Layanan Poli</span>
                    </a>

                    <a href="layanan.php#ugd" class="group flex flex-col items-center justify-center text-center p-3 rounded-2xl bg-red-50 hover:bg-red-600 hover:text-white border border-red-100 transition">
                        <span class="w-10 h-10 rounded-xl bg-white text-red-600 shadow-sm flex items-center justify-center mb-2 group-hover:scale-105 transition">
                            <?= serviceIconSvg('ambulance', 'w-5 h-5') ?>
                        </span>
                        <span class="text-xs font-bold leading-tight text-red-700 group-hover:text-white">UGD 24 Jam</span>
                    </a>

                    <a href="kontak.php#pengaduan" class="col-span-2 sm:col-span-1 group flex flex-col items-center justify-center text-center p-3 rounded-2xl bg-pkm-soft hover:bg-pkm-primary hover:text-white border border-emerald-100 transition">
                        <span class="w-10 h-10 rounded-xl bg-white text-pkm-primary shadow-sm flex items-center justify-center mb-2 group-hover:scale-105 transition">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"/></svg>
                        </span>
                        <span class="text-xs font-bold leading-tight">Pengaduan & IKM</span>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- 2. PROFIL SINGKAT & JAM PELAYANAN -->
<section class="py-14 sm:py-20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-center">
            <!-- Foto Gedung -->
            <div class="lg:col-span-6 relative">
                <div class="rounded-3xl overflow-hidden shadow-xl border-4 border-pkm-mint">
                    <img src="assets/images/gedung-puskesmas.jpg" alt="Halaman Depan UPTD Puskesmas Sukaraja" class="w-full h-72 sm:h-96 object-cover">
                </div>
                <div class="hidden sm:flex items-center gap-3 absolute -bottom-5 left-6 bg-white rounded-2xl shadow-lg border border-emerald-100 px-5 py-3.5">
                    <div class="w-11 h-11 rounded-xl bg-pkm-mint text-pkm-primary flex items-center justify-center font-extrabold text-lg">
                        <?= e(setting('ikm_score', '89.45')) ?>
                    </div>
                    <div>
                        <p class="text-xs font-bold text-pkm-deep">Indeks Kepuasan Masyarakat</p>
                        <p class="text-[11px] text-gray-500">Kategori: <strong class="text-pkm-primary"><?= e(setting('ikm_grade', 'Sangat Baik')) ?></strong> (<?= e(setting('ikm_period')) ?>)</p>
                    </div>
                </div>
            </div>

            <!-- Deskripsi & Jam Buka -->
            <div class="lg:col-span-6 space-y-5">
                <span class="inline-block text-xs font-bold text-pkm-primary bg-pkm-mint px-3.5 py-1.5 rounded-full">Tentang Kami</span>
                <h2 class="text-2xl sm:text-4xl font-extrabold text-pkm-slate leading-tight">
                    Fasilitas Kesehatan Tingkat Pertama di Kecamatan Buay Madang
                </h2>
                <p class="text-gray-600 text-sm sm:text-base leading-relaxed">
                    <strong>UPTD Puskesmas Sukaraja</strong> hadir sebagai pusat pelayanan kesehatan masyarakat yang mengutamakan upaya promotif, preventif, kuratif, dan rehabilitatif berbasis <strong>Integrasi Layanan Primer (ILP)</strong> bagi seluruh warga Desa Sukaraja dan wilayah kerja Kecamatan Buay Madang, Kabupaten OKU Timur.
                </p>

                <!-- Box Jam Layanan -->
                <div class="bg-pkm-soft border border-emerald-100 rounded-2xl p-5 space-y-2.5">
                    <h3 class="text-sm font-extrabold text-pkm-deep flex items-center gap-2">
                        <svg class="w-4 h-4 text-pkm-primary" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        Jam Pelayanan Puskesmas
                    </h3>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-2 text-xs sm:text-sm text-gray-700">
                        <div class="bg-white rounded-xl px-3.5 py-2.5 border border-emerald-100/70"><?= e(setting('hours_weekday')) ?></div>
                        <div class="bg-white rounded-xl px-3.5 py-2.5 border border-emerald-100/70"><?= e(setting('hours_friday')) ?></div>
                        <div class="bg-white rounded-xl px-3.5 py-2.5 border border-emerald-100/70"><?= e(setting('hours_saturday')) ?></div>
                        <div class="bg-red-50 text-red-700 font-bold rounded-xl px-3.5 py-2.5 border border-red-100"><?= e(setting('hours_ugd')) ?></div>
                    </div>
                </div>

                <div class="flex flex-wrap items-center gap-4 pt-1">
                    <a href="profil.php" class="inline-flex items-center gap-2 bg-pkm-primary hover:bg-pkm-deep text-white font-bold text-sm px-6 py-3 rounded-full shadow-sm transition">
                        <span>Selengkapnya Tentang Kami</span>
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13 7l5 5m0 0l-5 5m5-5H6"/></svg>
                    </a>
                    <a href="<?= e(setting('maps_url')) ?>" target="_blank" rel="noopener" class="inline-flex items-center gap-1.5 text-sm font-bold text-pkm-primary hover:text-pkm-deep transition">
                        <span>Kunjungi Lokasi (Maps)</span>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- 3. LAYANAN PUSKESMAS / KLASTER ILP (Latar Soft Mint Cream #EAF6E4) -->
<section class="py-14 sm:py-20 bg-pkm-mint/70 border-y border-emerald-100">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-10">
            <div>
                <span class="inline-block text-xs font-bold text-pkm-primary bg-white px-3.5 py-1.5 rounded-full shadow-sm">Layanan Kesehatan</span>
                <h2 class="text-2xl sm:text-3xl font-extrabold text-pkm-slate mt-3">Poli & Klaster Layanan Kami</h2>
                <p class="text-sm text-gray-600 mt-1">Pelayanan terpadu seluruh siklus kehidupan dari bayi, ibu hamil, dewasa, hingga lansia.</p>
            </div>
            <a href="layanan.php" class="inline-flex items-center gap-1.5 text-sm font-bold text-pkm-primary hover:text-pkm-deep shrink-0">
                <span>Lihat Semua Layanan</span>
            </a>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
            <?php foreach ($services as $srv):
                $isUgd = stripos($srv['name'], 'UGD') !== false;
            ?>
            <div class="bg-white rounded-2xl p-6 border <?= $isUgd ? 'border-red-200 ring-1 ring-red-100' : 'border-emerald-100' ?> shadow-sm hover:shadow-lg hover:-translate-y-0.5 transition flex flex-col">
                <div class="flex items-start justify-between gap-3 mb-4">
                    <div class="w-12 h-12 rounded-2xl <?= $isUgd ? 'bg-red-50 text-red-600' : 'bg-pkm-mint text-pkm-primary' ?> flex items-center justify-center shrink-0">
                        <?= serviceIconSvg($srv['icon'], 'w-6 h-6') ?>
                    </div>
                    <span class="text-[11px] font-bold px-2.5 py-1 rounded-full <?= $isUgd ? 'bg-red-100 text-red-700' : 'bg-pkm-soft text-pkm-deep' ?>">
                        <?= e($srv['cluster']) ?>
                    </span>
                </div>
                <h3 class="text-base font-extrabold text-pkm-slate mb-2"><?= e($srv['name']) ?></h3>
                <p class="text-xs sm:text-sm text-gray-600 leading-relaxed flex-1"><?= e($srv['short_desc']) ?></p>
                <div class="mt-4 pt-3 border-t border-gray-100 flex items-center justify-between text-xs">
                    <span class="font-semibold <?= $isUgd ? 'text-red-600' : 'text-pkm-primary' ?>"><?= e($srv['schedule']) ?></span>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- 4. BAND PROGRAM UNGGULAN (Gradasi Hijau Gedung, pengganti Band Griya Puspa) -->
<section class="py-14 sm:py-20 bg-gradient-to-br from-pkm-primary via-[#196D43] to-pkm-deep text-white relative overflow-hidden">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
            <div class="lg:col-span-5 space-y-4">
                <span class="inline-block text-xs font-bold bg-white/15 border border-white/25 px-3.5 py-1.5 rounded-full">Program Unggulan</span>
                <h2 class="text-2xl sm:text-4xl font-extrabold leading-tight">Inovasi Layanan Dekat dengan Warga</h2>
                <p class="text-sm sm:text-base text-emerald-100 leading-relaxed">
                    Selain pelayanan di dalam gedung, UPTD Puskesmas Sukaraja aktif menjangkau desa-desa di Kecamatan Buay Madang melalui program kesehatan masyarakat terpadu.
                </p>
                <div class="pt-2">
                    <a href="pendaftaran.php" class="inline-flex items-center gap-2 bg-white text-pkm-deep hover:bg-pkm-mint font-extrabold text-sm px-6 py-3 rounded-full shadow transition">
                        <span>Cara Mengakses Layanan</span>
                    </a>
                </div>
            </div>

            <div class="lg:col-span-7 grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div class="glass-card rounded-2xl p-5 space-y-2">
                    <div class="w-10 h-10 rounded-xl bg-white/15 flex items-center justify-center font-extrabold text-emerald-200">01</div>
                    <h3 class="font-extrabold text-base">Cek Kesehatan Gratis (CKG)</h3>
                    <p class="text-xs sm:text-sm text-emerald-100/90 leading-relaxed">Skrining kesehatan gratis bagi masyarakat yang berulang tahun untuk deteksi dini penyakit tidak menular.</p>
                </div>
                <div class="glass-card rounded-2xl p-5 space-y-2">
                    <div class="w-10 h-10 rounded-xl bg-white/15 flex items-center justify-center font-extrabold text-emerald-200">02</div>
                    <h3 class="font-extrabold text-base">Posyandu ILP Desa</h3>
                    <p class="text-xs sm:text-sm text-emerald-100/90 leading-relaxed">Pelayanan siklus hidup di tingkat desa: pemantauan balita, pencegahan stunting, ibu hamil, remaja, dan lansia.</p>
                </div>
                <div class="glass-card rounded-2xl p-5 space-y-2">
                    <div class="w-10 h-10 rounded-xl bg-white/15 flex items-center justify-center font-extrabold text-emerald-200">03</div>
                    <h3 class="font-extrabold text-base">Klub Prolanis & Lansia</h3>
                    <p class="text-xs sm:text-sm text-emerald-100/90 leading-relaxed">Senam rutin, pemantauan tekanan darah & gula darah, serta edukasi gizi bagi penderita hipertensi & diabetes.</p>
                </div>
                <div class="glass-card rounded-2xl p-5 space-y-2">
                    <div class="w-10 h-10 rounded-xl bg-white/15 flex items-center justify-center font-extrabold text-emerald-200">04</div>
                    <h3 class="font-extrabold text-base">UGD & Ambulans Siaga 24 Jam</h3>
                    <p class="text-xs sm:text-sm text-emerald-100/90 leading-relaxed">Respon cepat kegawatdaruratan medis, persalinan normal, dan rujukan terkoordinasi ke RS rujukan OKU Timur.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- 5. TIM MEDIS & JADWAL DOKTER (PREVIEW) -->
<section class="py-14 sm:py-20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-10">
            <div>
                <span class="inline-block text-xs font-bold text-pkm-primary bg-pkm-mint px-3.5 py-1.5 rounded-full">Tenaga Kesehatan</span>
                <h2 class="text-2xl sm:text-3xl font-extrabold text-pkm-slate mt-3">Jadwal Dokter & Tim Medis</h2>
            </div>
            <a href="jadwal.php" class="text-sm font-bold text-pkm-primary hover:text-pkm-deep">Lihat Semua Jadwal</a>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
            <?php foreach ($doctors as $doc):
                $initials = mb_strtoupper(mb_substr(preg_replace('/^(drg?\.|Bd\.|Ns\.|Apt\.)\s*/i', '', $doc['name']), 0, 2));
            ?>
            <div class="bg-white rounded-2xl border border-emerald-100 shadow-sm hover:shadow-md transition overflow-hidden flex flex-col">
                <div class="bg-gradient-to-br from-pkm-mint to-emerald-50 p-6 flex items-center justify-center">
                    <?php if (!empty($doc['photo']) && file_exists(__DIR__ . '/' . $doc['photo'])): ?>
                        <img src="<?= e($doc['photo']) ?>" alt="<?= e($doc['name']) ?>" class="w-24 h-24 rounded-full object-cover border-4 border-white shadow">
                    <?php else: ?>
                        <div class="w-24 h-24 rounded-full bg-gradient-to-br from-pkm-primary to-pkm-deep text-white border-4 border-white shadow flex items-center justify-center text-2xl font-extrabold">
                            <?= e($initials) ?>
                        </div>
                    <?php endif; ?>
                </div>
                <div class="p-5 flex-1 flex flex-col text-center">
                    <span class="inline-block mx-auto text-[11px] font-bold bg-pkm-mint text-pkm-deep px-3 py-0.5 rounded-full mb-2"><?= e($doc['role_title']) ?></span>
                    <h3 class="font-extrabold text-base text-pkm-slate"><?= e($doc['name']) ?></h3>
                    <p class="text-xs font-semibold text-pkm-primary mt-1"><?= e($doc['poli']) ?></p>
                    <div class="mt-4 pt-3 border-t border-gray-100 text-xs text-gray-600 space-y-1">
                        <p class="font-semibold text-gray-800"><?= e($doc['schedule_days']) ?></p>
                        <p><?= e($doc['schedule_hours']) ?></p>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- 6. INFORMASI TERKINI (BERITA, PENGUMUMAN & EDUKASI dengan Tab Filter ala RS Persahabatan) -->
<section class="py-14 sm:py-20 bg-pkm-soft border-t border-emerald-100" x-data="{ tab: 'Semua' }">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 mb-8">
            <div>
                <span class="inline-block text-xs font-bold text-pkm-primary bg-white px-3.5 py-1.5 rounded-full border border-emerald-100">Informasi Terkini</span>
                <h2 class="text-2xl sm:text-3xl font-extrabold text-pkm-slate mt-3">Berita, Pengumuman & Edukasi</h2>
            </div>

            <div class="flex flex-wrap items-center gap-2">
                <?php foreach (['Semua', 'Berita', 'Pengumuman', 'Edukasi'] as $cat): ?>
                <button @click="tab = '<?= $cat ?>'"
                        :class="tab === '<?= $cat ?>' ? 'bg-pkm-primary text-white shadow-sm' : 'bg-white text-gray-600 hover:bg-pkm-mint'"
                        class="px-4 py-2 rounded-full text-xs sm:text-sm font-bold border border-emerald-100 transition">
                    <?= $cat ?>
                </button>
                <?php endforeach; ?>
                <a href="berita.php" class="ml-1 text-xs sm:text-sm font-bold text-pkm-primary hover:text-pkm-deep px-2">Lihat Semua</a>
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
            <?php foreach ($posts as $post):
                $img = (!empty($post['image']) && file_exists(__DIR__ . '/' . $post['image'])) ? $post['image'] : 'assets/images/gedung-puskesmas.jpg';
            ?>
            <article x-show="tab === 'Semua' || tab === '<?= e($post['category']) ?>'"
                     x-transition
                     class="bg-white rounded-3xl overflow-hidden border border-emerald-100 shadow-sm hover:shadow-xl transition flex flex-col group">
                <a href="berita-detail.php?slug=<?= e($post['slug']) ?>" class="relative h-48 overflow-hidden bg-pkm-mint block">
                    <img src="<?= e($img) ?>" alt="<?= e($post['title']) ?>" class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                    <span class="absolute top-3.5 left-3.5 text-[11px] font-extrabold px-3 py-1 rounded-full border <?= categoryBadgeClass($post['category']) ?>">
                        <?= e($post['category']) ?>
                    </span>
                </a>
                <div class="p-5 flex-1 flex flex-col">
                    <div class="text-xs text-gray-400 font-medium mb-2">
                        <?= formatDateIndo($post['published_at']) ?> · <?= e($post['author']) ?>
                    </div>
                    <h3 class="font-extrabold text-base text-pkm-slate group-hover:text-pkm-primary transition line-clamp-2 mb-2">
                        <a href="berita-detail.php?slug=<?= e($post['slug']) ?>"><?= e($post['title']) ?></a>
                    </h3>
                    <p class="text-xs sm:text-sm text-gray-600 line-clamp-3 leading-relaxed flex-1">
                        <?= e($post['excerpt'] ?: strip_tags($post['content'])) ?>
                    </p>
                    <a href="berita-detail.php?slug=<?= e($post['slug']) ?>" class="mt-4 inline-flex items-center gap-1 text-xs font-extrabold text-pkm-primary hover:text-pkm-deep">
                        <span>Baca Selengkapnya</span>
                    </a>
                </div>
            </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- 7. STRIP LAYANAN PENGADUAN & SURVEI (3 Kartu ala RS Persahabatan) -->
<section class="py-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
            <a href="<?= e(setting('survey_url', 'kontak.php#survei')) ?>" class="group bg-white border border-emerald-100 hover:border-pkm-primary rounded-2xl p-6 shadow-sm hover:shadow-md transition flex items-center gap-4">
                <div class="w-12 h-12 rounded-2xl bg-pkm-mint text-pkm-primary flex items-center justify-center shrink-0">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
                <div>
                    <h3 class="font-extrabold text-base text-pkm-slate group-hover:text-pkm-primary transition">Survei Kepuasan (IKM)</h3>
                    <p class="text-xs text-gray-500 mt-0.5">Bantu kami meningkatkan mutu pelayanan Puskesmas Sukaraja.</p>
                </div>
            </a>

            <a href="kontak.php#pengaduan" class="group bg-white border border-emerald-100 hover:border-pkm-primary rounded-2xl p-6 shadow-sm hover:shadow-md transition flex items-center gap-4">
                <div class="w-12 h-12 rounded-2xl bg-amber-50 text-amber-600 flex items-center justify-center shrink-0">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M7 8h10M7 12h4m1 8l-4-4H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-3l-4 4z"/></svg>
                </div>
                <div>
                    <h3 class="font-extrabold text-base text-pkm-slate group-hover:text-pkm-primary transition">Pengaduan & Saran</h3>
                    <p class="text-xs text-gray-500 mt-0.5">Sampaikan keluhan atau masukan langsung ke manajemen kami.</p>
                </div>
            </a>

            <a href="<?= e(setting('lapor_url', 'https://www.lapor.go.id/')) ?>" target="_blank" rel="noopener" class="group bg-white border border-emerald-100 hover:border-pkm-primary rounded-2xl p-6 shadow-sm hover:shadow-md transition flex items-center gap-4">
                <div class="w-12 h-12 rounded-2xl bg-red-50 text-red-600 flex items-center justify-center shrink-0">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z"/></svg>
                </div>
                <div>
                    <h3 class="font-extrabold text-base text-pkm-slate group-hover:text-pkm-primary transition">SP4N-LAPOR!</h3>
                    <p class="text-xs text-gray-500 mt-0.5">Layanan Aspirasi dan Pengaduan Online Rakyat Nasional.</p>
                </div>
            </a>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
