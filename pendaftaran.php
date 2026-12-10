<?php
$pageTitle = 'Panduan Pendaftaran Layanan';
$activePage = 'pendaftaran';
require_once __DIR__ . '/includes/header.php';

$waInfo = formatPhoneWa(setting('whatsapp_info', '6281278901234'));
$waUgd = formatPhoneWa(setting('whatsapp_ugd', '6281278905678'));
?>

<section class="bg-gradient-to-r from-pkm-deep via-pkm-primary to-pkm-leaf text-white py-12 sm:py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <p class="text-xs font-bold uppercase tracking-widest text-emerald-200 mb-2">Akses Mudah Layanan</p>
        <h1 class="text-3xl sm:text-4xl font-extrabold">Pendaftaran Pasien</h1>
        <p class="text-sm sm:text-base text-emerald-100 mt-2 max-w-2xl">Pilih jalur pendaftaran sesuai kebutuhan Anda: Peserta BPJS Kesehatan (Mobile JKN), Pasien Umum, Cek Kesehatan Gratis, atau UGD 24 Jam.</p>
    </div>
</section>

<section class="py-12 sm:py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-12">

        <!-- 4 Jalur Pendaftaran (ala /pendaftaran RS Persahabatan) -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="bg-white rounded-3xl p-7 border border-emerald-100 shadow-sm hover:shadow-md transition space-y-4">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-extrabold bg-pkm-mint text-pkm-deep px-3 py-1 rounded-full">Jalur 1 · Paling Cepat</span>
                    <span class="text-xs font-bold text-pkm-primary">BPJS / JKN</span>
                </div>
                <h2 class="text-xl font-extrabold text-pkm-slate">Pendaftaran Online via Mobile JKN</h2>
                <p class="text-sm text-gray-600 leading-relaxed">
                    Bagi peserta BPJS Kesehatan yang terdaftar di Faskes Tingkat 1 <strong>UPTD Puskesmas Sukaraja</strong>, ambil nomor antrean dari rumah melalui aplikasi <strong>Mobile JKN</strong> agar tidak perlu mengantre lama di loket.
                </p>
                <ol class="text-xs sm:text-sm text-gray-700 list-decimal pl-5 space-y-1.5">
                    <li>Buka aplikasi <strong>Mobile JKN</strong> di HP Anda.</li>
                    <li>Pilih menu <strong>Pendaftaran Pelayanan (Antrean)</strong> → Faskes Tingkat Pertama.</li>
                    <li>Pilih poli tujuan & tanggal kunjungan, lalu simpan nomor antrean.</li>
                </ol>
            </div>

            <div class="bg-white rounded-3xl p-7 border border-emerald-100 shadow-sm hover:shadow-md transition space-y-4">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-extrabold bg-pkm-mint text-pkm-deep px-3 py-1 rounded-full">Jalur 2</span>
                    <span class="text-xs font-bold text-pkm-primary">Umum & BPJS</span>
                </div>
                <h2 class="text-xl font-extrabold text-pkm-slate">Pendaftaran Langsung di Loket</h2>
                <p class="text-sm text-gray-600 leading-relaxed">
                    Datang langsung ke loket pendaftaran UPTD Puskesmas Sukaraja pada jam pelayanan rawat jalan. Tersedia <strong>jalur prioritas</strong> untuk lansia, ibu hamil, dan penyandang disabilitas.
                </p>
                <ul class="text-xs sm:text-sm text-gray-700 list-disc pl-5 space-y-1.5">
                    <li>Bawa <strong>KTP / KK</strong> asli (atau fotokopi).</li>
                    <li>Bawa <strong>Kartu BPJS/KIS</strong> (jika menggunakan JKN).</li>
                    <li>Bawa <strong>Buku KIA</strong> khusus untuk ibu hamil & balita.</li>
                </ul>
            </div>

            <div class="bg-white rounded-3xl p-7 border border-emerald-100 shadow-sm hover:shadow-md transition space-y-4">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-extrabold bg-sky-100 text-sky-800 px-3 py-1 rounded-full">Jalur 3 · Program Nasional</span>
                    <span class="text-xs font-bold text-sky-700">SATUSEHAT</span>
                </div>
                <h2 class="text-xl font-extrabold text-pkm-slate">Cek Kesehatan Gratis (CKG)</h2>
                <p class="text-sm text-gray-600 leading-relaxed">
                    Manfaatkan layanan pemeriksaan kesehatan gratis saat bulan ulang tahun Anda melalui aplikasi <strong>SATUSEHAT Mobile</strong> atau dibantu langsung oleh petugas loket kami.
                </p>
                <a href="https://wa.me/<?= e($waInfo) ?>?text=Halo%20UPTD%20Puskesmas%20Sukaraja%2C%20saya%20ingin%20tanya%20pendaftaran%20Cek%20Kesehatan%20Gratis" target="_blank" rel="noopener"
                   class="inline-flex items-center gap-2 bg-pkm-primary hover:bg-pkm-deep text-white text-xs font-bold px-5 py-2.5 rounded-full transition">
                    <span>Tanya Jadwal via WhatsApp →</span>
                </a>
            </div>

            <div class="bg-red-50/80 rounded-3xl p-7 border border-red-200 shadow-sm space-y-4">
                <div class="flex items-center justify-between">
                    <span class="inline-flex items-center gap-1.5 text-xs font-extrabold bg-red-600 text-white px-3 py-1 rounded-full">
                        <span class="w-2 h-2 rounded-full bg-white ugd-dot"></span>
                        DARURAT 24 JAM
                    </span>
                    <span class="text-xs font-bold text-red-700">Tanpa Antrean</span>
                </div>
                <h2 class="text-xl font-extrabold text-red-800">UGD & Persalinan 24 Jam</h2>
                <p class="text-sm text-red-900/80 leading-relaxed">
                    Untuk kondisi gawat darurat medis, kecelakaan, atau ibu akan melahirkan, silakan langsung menuju ruang <strong>UGD 24 Jam</strong> di sisi kiri gedung UPTD Puskesmas Sukaraja.
                </p>
                <a href="https://wa.me/<?= e($waUgd) ?>?text=DARURAT%20-%20Halo%20UGD%2024%20Jam%20UPTD%20Puskesmas%20Sukaraja" target="_blank" rel="noopener"
                   class="inline-flex items-center gap-2 bg-red-600 hover:bg-red-700 text-white text-xs font-bold px-5 py-2.5 rounded-full transition">
                    <span>Hubungi UGD 24 Jam Sekarang →</span>
                </a>
            </div>
        </div>

        <!-- FAQ Ringkas -->
        <div class="bg-pkm-soft border border-emerald-100 rounded-3xl p-7 sm:p-9" x-data="{ openFaq: 1 }">
            <h2 class="text-2xl font-extrabold text-pkm-deep mb-5">Pertanyaan yang Sering Diajukan (FAQ)</h2>
            <div class="space-y-3">
                <?php
                $faqs = [
                    [1, 'Apakah pasien di luar Desa Sukaraja boleh berobat di sini?', 'Ya, masyarakat dari desa sekitar di Kecamatan Buay Madang maupun luar wilayah tetap dapat dilayani, terutama untuk kasus UGD 24 Jam dan pasien umum maupun peserta BPJS luar wilayah (maksimal sesuai ketentuan JKN).'],
                    [2, 'Berapa biaya berobat bagi peserta BPJS Kesehatan?', 'Gratis (Rp 0) untuk seluruh pelayanan sesuai indikasi medis dan ketentuan JKN bagi peserta BPJS/KIS aktif. Untuk pasien umum mengikuti tarif retribusi daerah Kabupaten OKU Timur yang berlaku.'],
                    [3, 'Jam berapa loket pendaftaran rawat jalan ditutup?', 'Pendaftaran rawat jalan dibuka mulai pukul 07.30 WIB hingga 30 menit sebelum jam tutup pelayanan (Senin–Kamis 14.00 WIB, Jumat 11.30 WIB, Sabtu 13.00 WIB). Layanan UGD & Persalinan tetap buka 24 jam.'],
                ];
                foreach ($faqs as [$id, $qText, $aText]): ?>
                <div class="bg-white rounded-2xl border border-emerald-100 overflow-hidden">
                    <button @click="openFaq = openFaq === <?= $id ?> ? 0 : <?= $id ?>"
                            class="w-full px-5 py-4 text-left flex items-center justify-between gap-3 font-bold text-sm text-pkm-slate">
                        <span><?= e($qText) ?></span>
                        <span class="text-pkm-primary text-lg" x-text="openFaq === <?= $id ?> ? '−' : '+'"></span>
                    </button>
                    <div x-show="openFaq === <?= $id ?>" x-cloak class="px-5 pb-4 text-xs sm:text-sm text-gray-600 leading-relaxed border-t border-gray-50 pt-3">
                        <?= e($aText) ?>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>

    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
