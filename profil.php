<?php
$pageTitle = 'Profil Puskesmas';
$activePage = 'profil';
require_once __DIR__ . '/includes/header.php';
?>

<!-- Page Header -->
<section class="bg-gradient-to-r from-pkm-deep via-pkm-primary to-pkm-leaf text-white py-12 sm:py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <p class="text-xs font-bold uppercase tracking-widest text-emerald-200 mb-2">Tentang Kami</p>
        <h1 class="text-3xl sm:text-4xl font-extrabold">Profil UPTD Puskesmas Sukaraja</h1>
        <p class="text-sm sm:text-base text-emerald-100 mt-2 max-w-2xl"><?= e(setting('address')) ?></p>
    </div>
</section>

<section class="py-12 sm:py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-12">

        <!-- Gambaran Umum -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
            <div class="lg:col-span-5">
                <img src="assets/images/gedung-puskesmas.jpg" alt="Gedung UPTD Puskesmas Sukaraja" class="rounded-3xl shadow-lg border-4 border-pkm-mint w-full h-72 object-cover">
            </div>
            <div class="lg:col-span-7 space-y-4">
                <h2 class="text-2xl font-extrabold text-pkm-deep">Mengenal UPTD Puskesmas Sukaraja</h2>
                <p class="text-sm sm:text-base text-gray-600 leading-relaxed">
                    <strong>UPTD Puskesmas Sukaraja</strong> merupakan Unit Pelaksana Teknis Daerah di bawah Dinas Kesehatan Kabupaten Ogan Komering Ulu Timur (OKU Timur), Provinsi Sumatera Selatan, yang beralamat di <strong><?= e(setting('address')) ?></strong>.
                </p>
                <p class="text-sm sm:text-base text-gray-600 leading-relaxed">
                    Kami menyelenggarakan Upaya Kesehatan Masyarakat (UKM) dan Upaya Kesehatan Perseorangan (UKP) tingkat pertama, dilengkapi layanan <strong>UGD & Persalinan 24 Jam</strong>, Poliklinik Rawat Jalan, Laboratorium, Farmasi, serta jaringan Posyandu Integrasi Layanan Primer (ILP) di seluruh desa wilayah kerja.
                </p>
                <div class="bg-pkm-soft border border-emerald-100 rounded-2xl p-4 flex items-center gap-4">
                    <div class="w-12 h-12 rounded-full bg-pkm-primary text-white flex items-center justify-center font-extrabold shrink-0">KP</div>
                    <div>
                        <p class="font-extrabold text-sm text-pkm-deep"><?= e(setting('head_name')) ?></p>
                        <p class="text-xs text-gray-500"><?= e(setting('head_title')) ?></p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Visi & Misi -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="bg-pkm-mint/70 border border-emerald-200 rounded-3xl p-7 space-y-3">
                <span class="inline-block text-xs font-extrabold uppercase tracking-wider bg-pkm-primary text-white px-3 py-1 rounded-full">Visi</span>
                <h3 class="text-xl font-extrabold text-pkm-deep leading-snug">
                    "Terwujudnya Masyarakat Wilayah Kerja UPTD Puskesmas Sukaraja yang Sehat, Mandiri, dan Sejahtera melalui Pelayanan Kesehatan yang Bermutu."
                </h3>
            </div>
            <div class="bg-white border border-emerald-100 rounded-3xl p-7 shadow-sm space-y-3">
                <span class="inline-block text-xs font-extrabold uppercase tracking-wider bg-pkm-mint text-pkm-deep px-3 py-1 rounded-full">Misi</span>
                <ul class="space-y-2.5 text-sm text-gray-700 list-disc pl-5">
                    <li>Memberikan pelayanan kesehatan tingkat pertama yang cepat, tepat, ramah, dan sesuai standar mutu.</li>
                    <li>Meningkatkan upaya promotif dan preventif melalui Integrasi Layanan Primer (ILP) dan pemberdayaan kader desa.</li>
                    <li>Meningkatkan kompetensi, kedisiplinan, dan profesionalisme seluruh tenaga kesehatan.</li>
                    <li>Mewujudkan tata kelola Puskesmas yang transparan, akuntabel, dan berorientasi pada kepuasan masyarakat.</li>
                </ul>
            </div>
        </div>

        <!-- Tata Nilai -->
        <div>
            <h2 class="text-2xl font-extrabold text-pkm-deep text-center mb-6">Tata Nilai Pelayanan: <span class="text-pkm-primary">S E H A T</span></h2>
            <div class="grid grid-cols-2 sm:grid-cols-5 gap-4">
                <?php
                $values = [
                    ['S', 'Senyum & Santun', 'Melayani setiap warga dengan sikap ramah dan penuh empati.'],
                    ['E', 'Efektif & Cepat', 'Tanggap terhadap kebutuhan pasien terutama kasus gawat darurat.'],
                    ['H', 'Handal', 'Didukung tenaga medis kompeten dan prosedur sesuai standar.'],
                    ['A', 'Akuntabel', 'Transparan, jujur, dan bertanggung jawab dalam setiap pelayanan.'],
                    ['T', 'Terpadu', 'Sinergi lintas program, klaster ILP, dan masyarakat desa.'],
                ];
                foreach ($values as [$letter, $title, $desc]): ?>
                <div class="bg-white border border-emerald-100 rounded-2xl p-5 text-center shadow-sm">
                    <div class="w-12 h-12 mx-auto rounded-2xl bg-gradient-to-br from-pkm-primary to-pkm-deep text-white font-extrabold text-xl flex items-center justify-center mb-3"><?= $letter ?></div>
                    <h3 class="font-extrabold text-sm text-pkm-slate"><?= $title ?></h3>
                    <p class="text-xs text-gray-500 mt-1 leading-relaxed"><?= $desc ?></p>
                </div>
                <?php endforeach; ?>
            </div>
        </div>

        <!-- Maklumat Pelayanan -->
        <div id="maklumat" class="bg-gradient-to-br from-pkm-deep to-pkm-primary text-white rounded-3xl p-8 sm:p-10 shadow-lg text-center space-y-4">
            <span class="inline-block text-xs font-extrabold uppercase tracking-widest bg-white/15 px-3.5 py-1 rounded-full">Maklumat Pelayanan</span>
            <h2 class="text-2xl sm:text-3xl font-extrabold">Komitmen Pelayanan Publik</h2>
            <p class="text-sm sm:text-base text-emerald-50 max-w-3xl mx-auto leading-relaxed">
                "Dengan ini kami seluruh jajaran <strong>UPTD Puskesmas Sukaraja Kecamatan Buay Madang Kabupaten OKU Timur</strong> menyatakan sanggup menyelenggarakan pelayanan kesehatan sesuai Standar Pelayanan yang telah ditetapkan, dan apabila tidak menepati janji ini, kami siap menerima sanksi sesuai peraturan perundang-undangan yang berlaku."
            </p>
        </div>

    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
