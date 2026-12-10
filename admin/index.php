<?php
$adminPage = 'dashboard';
$adminTitle = 'Dashboard Admin';
require_once __DIR__ . '/_layout_top.php';

$pdo = db();
$totalPosts = (int) $pdo->query("SELECT COUNT(*) FROM posts")->fetchColumn();
$publishedPosts = (int) $pdo->query("SELECT COUNT(*) FROM posts WHERE status = 'published'")->fetchColumn();
$totalServices = (int) $pdo->query("SELECT COUNT(*) FROM services")->fetchColumn();
$totalDoctors = (int) $pdo->query("SELECT COUNT(*) FROM doctors")->fetchColumn();
$totalComplaints = (int) $pdo->query("SELECT COUNT(*) FROM complaints")->fetchColumn();

$recentPosts = $pdo->query("SELECT * FROM posts ORDER BY created_at DESC, id DESC LIMIT 5")->fetchAll();
$recentComplaints = $pdo->query("SELECT * FROM complaints ORDER BY created_at DESC, id DESC LIMIT 5")->fetchAll();
?>

<div class="space-y-6">
    <!-- Stat Cards -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white rounded-2xl p-5 border border-slate-200 shadow-sm">
            <p class="text-xs font-bold text-slate-400 uppercase">Berita & Artikel</p>
            <p class="text-3xl font-extrabold text-pkm-deep mt-1"><?= $totalPosts ?></p>
            <p class="text-xs text-emerald-600 font-semibold mt-1"><?= $publishedPosts ?> tayang</p>
        </div>
        <div class="bg-white rounded-2xl p-5 border border-slate-200 shadow-sm">
            <p class="text-xs font-bold text-slate-400 uppercase">Layanan & Poli</p>
            <p class="text-3xl font-extrabold text-pkm-deep mt-1"><?= $totalServices ?></p>
            <p class="text-xs text-slate-500 mt-1">Aktif ditampilkan</p>
        </div>
        <div class="bg-white rounded-2xl p-5 border border-slate-200 shadow-sm">
            <p class="text-xs font-bold text-slate-400 uppercase">Dokter & Nakes</p>
            <p class="text-3xl font-extrabold text-pkm-deep mt-1"><?= $totalDoctors ?></p>
            <p class="text-xs text-slate-500 mt-1">Terjadwal</p>
        </div>
        <div class="bg-white rounded-2xl p-5 border border-slate-200 shadow-sm">
            <p class="text-xs font-bold text-slate-400 uppercase">Pengaduan Warga</p>
            <p class="text-3xl font-extrabold text-pkm-deep mt-1"><?= $totalComplaints ?></p>
            <p class="text-xs text-amber-600 font-semibold mt-1"><?= $newComplaintsCount ?> pesan baru</p>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="bg-gradient-to-r from-pkm-deep to-pkm-primary text-white rounded-3xl p-6 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
        <div>
            <h2 class="text-lg font-extrabold">Ingin Publikasikan Berita Kegiatan Hari Ini?</h2>
            <p class="text-xs sm:text-sm text-emerald-100 mt-1">Anda dapat menulis berita, mengunggah foto kegiatan, atau mengubah pengumuman langsung dari HP maupun komputer.</p>
        </div>
        <a href="berita.php?action=new" class="bg-white text-pkm-deep hover:bg-pkm-mint font-extrabold text-xs sm:text-sm px-5 py-3 rounded-full shadow shrink-0 transition">
            + Tulis Berita Baru
        </a>
    </div>

    <!-- 2 Columns: Berita Terbaru & Pengaduan Masuk -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <div class="bg-white rounded-2xl border border-slate-200 p-5">
            <div class="flex items-center justify-between mb-4">
                <h3 class="font-extrabold text-pkm-deep">Berita Terbaru</h3>
                <a href="berita.php" class="text-xs font-bold text-pkm-primary hover:underline">Kelola Semua →</a>
            </div>
            <div class="divide-y divide-slate-100">
                <?php foreach ($recentPosts as $p): ?>
                <div class="py-3 flex items-center justify-between gap-3">
                    <div class="min-w-0">
                        <p class="font-bold text-sm text-slate-800 truncate"><?= e($p['title']) ?></p>
                        <p class="text-xs text-slate-400"><?= e($p['category']) ?> · <?= formatDateIndo($p['published_at']) ?></p>
                    </div>
                    <span class="text-[11px] font-bold px-2.5 py-0.5 rounded-full shrink-0 <?= $p['status'] === 'published' ? 'bg-emerald-100 text-emerald-700' : 'bg-slate-100 text-slate-600' ?>">
                        <?= $p['status'] === 'published' ? 'Tayang' : 'Draft' ?>
                    </span>
                </div>
                <?php endforeach; ?>
            </div>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200 p-5">
            <div class="flex items-center justify-between mb-4">
                <h3 class="font-extrabold text-pkm-deep">Pengaduan & Saran Masuk</h3>
                <a href="pengaduan.php" class="text-xs font-bold text-pkm-primary hover:underline">Lihat Semua →</a>
            </div>
            <?php if (empty($recentComplaints)): ?>
                <p class="text-sm text-slate-400 py-6 text-center">Belum ada pesan atau pengaduan masuk.</p>
            <?php else: ?>
                <div class="divide-y divide-slate-100">
                    <?php foreach ($recentComplaints as $c): ?>
                    <div class="py-3 flex items-center justify-between gap-3">
                        <div class="min-w-0">
                            <p class="font-bold text-sm text-slate-800 truncate"><?= e($c['name']) ?> <span class="font-normal text-xs text-slate-400">(<?= e($c['category']) ?>)</span></p>
                            <p class="text-xs text-slate-500 truncate"><?= e($c['message']) ?></p>
                        </div>
                        <span class="text-[11px] font-bold px-2.5 py-0.5 rounded-full shrink-0 <?= $c['status'] === 'Baru' ? 'bg-amber-100 text-amber-800' : 'bg-emerald-100 text-emerald-700' ?>">
                            <?= e($c['status']) ?>
                        </span>
                    </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/_layout_bottom.php'; ?>
