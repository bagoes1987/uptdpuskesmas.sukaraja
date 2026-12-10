<?php
$pageTitle = 'Layanan & Klaster ILP';
$activePage = 'layanan';
require_once __DIR__ . '/includes/header.php';

$services = db()->query("SELECT * FROM services ORDER BY sort_order ASC, id ASC")->fetchAll();
$clusters = array_values(array_unique(array_column($services, 'cluster')));
?>

<section class="bg-gradient-to-r from-pkm-deep via-pkm-primary to-pkm-leaf text-white py-12 sm:py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <p class="text-xs font-bold uppercase tracking-widest text-emerald-200 mb-2">Integrasi Layanan Primer (ILP)</p>
        <h1 class="text-3xl sm:text-4xl font-extrabold">Layanan & Poliklinik Puskesmas</h1>
        <p class="text-sm sm:text-base text-emerald-100 mt-2 max-w-2xl">Daftar lengkap layanan kesehatan rawat jalan, penunjang, serta UGD & Persalinan 24 Jam di UPTD Puskesmas Sukaraja.</p>
    </div>
</section>

<section class="py-12 sm:py-16" x-data="{ selectedCluster: 'Semua' }">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Filter Klaster -->
        <div class="flex flex-wrap items-center gap-2 mb-8">
            <button @click="selectedCluster = 'Semua'"
                    :class="selectedCluster === 'Semua' ? 'bg-pkm-primary text-white shadow' : 'bg-pkm-soft text-gray-700 hover:bg-pkm-mint'"
                    class="px-4 py-2 rounded-full text-xs sm:text-sm font-bold border border-emerald-100 transition">Semua Layanan</button>
            <?php foreach ($clusters as $cl): ?>
            <button @click="selectedCluster = '<?= e($cl) ?>'"
                    :class="selectedCluster === '<?= e($cl) ?>' ? 'bg-pkm-primary text-white shadow' : 'bg-pkm-soft text-gray-700 hover:bg-pkm-mint'"
                    class="px-4 py-2 rounded-full text-xs sm:text-sm font-bold border border-emerald-100 transition"><?= e($cl) ?></button>
            <?php endforeach; ?>
        </div>

        <!-- Daftar Kartu Layanan -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <?php foreach ($services as $srv):
                $isUgd = stripos($srv['name'], 'UGD') !== false;
            ?>
            <div <?= $isUgd ? 'id="ugd"' : '' ?>
                 x-show="selectedCluster === 'Semua' || selectedCluster === '<?= e($srv['cluster']) ?>'"
                 x-transition
                 class="bg-white rounded-3xl p-6 border <?= $isUgd ? 'border-red-200 ring-1 ring-red-100' : 'border-emerald-100' ?> shadow-sm hover:shadow-md transition flex flex-col justify-between">
                <div>
                    <div class="flex items-start justify-between gap-3 mb-4">
                        <div class="flex items-center gap-3.5">
                            <div class="w-12 h-12 rounded-2xl <?= $isUgd ? 'bg-red-50 text-red-600' : 'bg-pkm-mint text-pkm-primary' ?> flex items-center justify-center shrink-0">
                                <?= serviceIconSvg($srv['icon'], 'w-6 h-6') ?>
                            </div>
                            <div>
                                <span class="text-[11px] font-bold <?= $isUgd ? 'text-red-600' : 'text-pkm-primary' ?>"><?= e($srv['cluster']) ?></span>
                                <h2 class="text-lg font-extrabold text-pkm-slate"><?= e($srv['name']) ?></h2>
                            </div>
                        </div>
                    </div>
                    <p class="text-sm text-gray-600 leading-relaxed mb-4"><?= e($srv['short_desc']) ?></p>
                </div>

                <div class="bg-pkm-soft rounded-2xl p-4 space-y-2 text-xs sm:text-sm border border-emerald-100/70">
                    <div class="flex items-start gap-2">
                        <span class="font-bold text-pkm-deep shrink-0">Jadwal:</span>
                        <span class="<?= $isUgd ? 'text-red-600 font-bold' : 'text-gray-700' ?>"><?= e($srv['schedule']) ?></span>
                    </div>
                    <?php if (!empty($srv['requirements'])): ?>
                    <div class="flex items-start gap-2">
                        <span class="font-bold text-pkm-deep shrink-0">Syarat:</span>
                        <span class="text-gray-600"><?= e($srv['requirements']) ?></span>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
