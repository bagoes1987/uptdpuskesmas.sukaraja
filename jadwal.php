<?php
$pageTitle = 'Jadwal Dokter & Tenaga Kesehatan';
$activePage = 'jadwal';
require_once __DIR__ . '/includes/header.php';

$doctors = db()->query("SELECT * FROM doctors WHERE status = 'Aktif' ORDER BY sort_order ASC, id ASC")->fetchAll();
$polis = array_values(array_unique(array_column($doctors, 'poli')));
?>

<section class="bg-gradient-to-r from-pkm-deep via-pkm-primary to-pkm-leaf text-white py-12 sm:py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <p class="text-xs font-bold uppercase tracking-widest text-emerald-200 mb-2">Pelayanan Medis</p>
        <h1 class="text-3xl sm:text-4xl font-extrabold">Jadwal Dokter & Tenaga Kesehatan</h1>
        <p class="text-sm sm:text-base text-emerald-100 mt-2 max-w-2xl">Cari nama dokter, bidan, atau poli tujuan sebelum berkunjung ke UPTD Puskesmas Sukaraja.</p>
    </div>
</section>

<section class="py-12 sm:py-16" x-data="{ q: '', poli: 'Semua' }">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Search & Filter Bar (ala /jadwal-dokter RS Persahabatan) -->
        <div class="bg-white rounded-3xl p-4 sm:p-5 shadow-md border border-emerald-100 -mt-20 mb-10 relative z-10 grid grid-cols-1 md:grid-cols-12 gap-3">
            <div class="md:col-span-7 relative">
                <svg class="w-5 h-5 text-pkm-primary absolute left-4 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                <input x-model="q" type="text" placeholder="Cari nama dokter atau tenaga kesehatan..."
                       class="w-full pl-11 pr-4 py-3 rounded-full bg-pkm-soft border border-emerald-200 text-sm focus:outline-none focus:ring-2 focus:ring-pkm-primary">
            </div>
            <div class="md:col-span-5">
                <select x-model="poli"
                        class="w-full px-4 py-3 rounded-full bg-pkm-soft border border-emerald-200 text-sm font-semibold text-gray-700 focus:outline-none focus:ring-2 focus:ring-pkm-primary">
                    <option value="Semua">Semua Poli / Unit</option>
                    <?php foreach ($polis as $p): ?>
                        <option value="<?= e($p) ?>"><?= e($p) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>

        <!-- Daftar Dokter -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
            <?php foreach ($doctors as $doc):
                $initials = mb_strtoupper(mb_substr(preg_replace('/^(drg?\.|Bd\.|Ns\.|Apt\.)\s*/i', '', $doc['name']), 0, 2));
                $searchHaystack = strtolower($doc['name'] . ' ' . $doc['role_title'] . ' ' . $doc['poli']);
            ?>
            <div x-show="(poli === 'Semua' || poli === '<?= e($doc['poli']) ?>') && ('<?= e($searchHaystack) ?>'.includes(q.toLowerCase().trim()))"
                 x-transition
                 class="bg-white rounded-3xl border border-emerald-100 shadow-sm hover:shadow-lg transition overflow-hidden flex flex-col">
                <div class="bg-gradient-to-r from-pkm-mint to-emerald-50 p-6 flex items-center gap-4">
                    <?php if (!empty($doc['photo']) && file_exists(__DIR__ . '/' . $doc['photo'])): ?>
                        <img src="<?= e($doc['photo']) ?>" alt="<?= e($doc['name']) ?>" class="w-16 h-16 rounded-2xl object-cover border-2 border-white shadow shrink-0">
                    <?php else: ?>
                        <div class="w-16 h-16 rounded-2xl bg-gradient-to-br from-pkm-primary to-pkm-deep text-white font-extrabold text-xl flex items-center justify-center shadow shrink-0">
                            <?= e($initials) ?>
                        </div>
                    <?php endif; ?>
                    <div>
                        <span class="inline-block text-[11px] font-bold bg-white text-pkm-deep px-2.5 py-0.5 rounded-full shadow-sm"><?= e($doc['role_title']) ?></span>
                        <h2 class="font-extrabold text-base text-pkm-slate mt-1"><?= e($doc['name']) ?></h2>
                    </div>
                </div>
                <div class="p-5 space-y-3 text-sm flex-1 flex flex-col justify-between">
                    <div class="space-y-2">
                        <div class="flex items-center justify-between text-xs bg-pkm-soft px-3.5 py-2.5 rounded-xl">
                            <span class="text-gray-500">Poli / Unit</span>
                            <span class="font-bold text-pkm-deep"><?= e($doc['poli']) ?></span>
                        </div>
                        <div class="flex items-center justify-between text-xs bg-pkm-soft px-3.5 py-2.5 rounded-xl">
                            <span class="text-gray-500">Hari Praktik</span>
                            <span class="font-bold text-gray-800"><?= e($doc['schedule_days']) ?></span>
                        </div>
                        <div class="flex items-center justify-between text-xs bg-pkm-soft px-3.5 py-2.5 rounded-xl">
                            <span class="text-gray-500">Jam Layanan</span>
                            <span class="font-bold text-pkm-primary"><?= e($doc['schedule_hours']) ?></span>
                        </div>
                    </div>
                    <a href="pendaftaran.php" class="block text-center bg-pkm-mint hover:bg-pkm-primary hover:text-white text-pkm-deep font-bold text-xs py-2.5 rounded-full transition">
                        Panduan Pendaftaran
                    </a>
                </div>
            </div>
            <?php endforeach; ?>
        </div>

        <p class="text-xs text-gray-500 text-center mt-10">
            * Jadwal dapat berubah sewaktu-waktu sesuai penugasan dinas luar / Puskesmas Keliling. Untuk kepastian layanan silakan hubungi WhatsApp Informasi Puskesmas.
        </p>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
