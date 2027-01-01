<?php
$pageTitle = 'Berita, Pengumuman & Edukasi';
$activePage = 'berita';
require_once __DIR__ . '/includes/header.php';

$pdo = db();
$category = trim((string) ($_GET['kategori'] ?? ''));
$q = trim((string) ($_GET['q'] ?? ''));
$page = max(1, (int) ($_GET['page'] ?? 1));
$perPage = 12;
$sort = ($_GET['urut'] ?? 'terbaru') === 'terlama' ? 'terlama' : 'terbaru';
$orderSql = ($sort === 'terlama') ? 'published_at ASC, id ASC' : 'published_at DESC, id DESC';
$offset = ($page - 1) * $perPage;

$where = ["status = 'published'"];
$params = [];

if (in_array($category, ['Berita', 'Pengumuman', 'Edukasi'], true)) {
    $where[] = "category = ?";
    $params[] = $category;
} else {
    $category = '';
}

if ($q !== '') {
    $where[] = "(title LIKE ? OR excerpt LIKE ? OR content LIKE ?)";
    $like = '%' . $q . '%';
    $params[] = $like;
    $params[] = $like;
    $params[] = $like;
}

$whereSql = implode(' AND ', $where);
$countStmt = $pdo->prepare("SELECT COUNT(*) FROM posts WHERE $whereSql");
$countStmt->execute($params);
$totalPosts = (int) $countStmt->fetchColumn();
$totalPages = max(1, (int) ceil($totalPosts / $perPage));

$sql = "SELECT * FROM posts WHERE $whereSql ORDER BY $orderSql LIMIT $perPage OFFSET $offset";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$posts = $stmt->fetchAll();
?>

<section class="bg-gradient-to-r from-med-navy via-med-navy to-med-blue text-white py-12 sm:py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <p class="text-xs font-bold  text-blue-200 mb-2">Informasi Publik</p>
        <h1 class="text-3xl sm:text-4xl font-extrabold">Berita, Pengumuman & Edukasi</h1>
        <p class="text-sm sm:text-base text-blue-100 mt-2 max-w-2xl">Ikuti informasi kegiatan terbaru, jadwal imunisasi/Posyandu, dan tips kesehatan dari UPTD Puskesmas Sukaraja.</p>
    </div>
</section>

<section class="py-12 sm:py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Filter & Search -->
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-8">
            <div class="flex flex-wrap items-center gap-2">
                <?php
                $cats = ['' => 'Semua', 'Berita' => 'Berita', 'Pengumuman' => 'Pengumuman', 'Edukasi' => 'Edukasi'];
                foreach ($cats as $val => $label):
                    $active = ($category === $val);
                    $url = 'berita.php' . ($val !== '' ? '?kategori=' . urlencode($val) : '');
                ?>
                <a href="<?= $url ?>"
                   class="px-4 py-2 rounded-full text-xs sm:text-sm font-bold border transition <?= $active ? 'bg-med-blue text-white border-med-blue shadow-sm' : 'bg-med-ice text-gray-700 border-med-border hover:bg-med-mist' ?>">
                    <?= $label ?>
                </a>
                <?php endforeach; ?>
                <a href="berita.php?<?= http_build_query(array_filter(['kategori' => $category, 'q' => $q, 'urut' => $sort === 'terlama' ? 'terbaru' : 'terlama'])) ?>"
                   class="px-3.5 py-2 rounded-full text-xs font-bold border border-med-border bg-white text-med-navy hover:bg-med-ice transition">
                    Urut: <?= $sort === 'terlama' ? 'Terlama → Terbaru' : 'Terbaru → Terlama' ?>
                </a>
            </div>

            <form method="get" action="berita.php" class="flex items-center gap-2 w-full md:w-80">
                <?php if ($category !== ''): ?>
                    <input type="hidden" name="kategori" value="<?= e($category) ?>">
                <?php endif; ?>
                <input type="text" name="q" value="<?= e($q) ?>" placeholder="Cari berita atau artikel..."
                       class="w-full px-4 py-2.5 rounded-full bg-med-ice border border-med-border text-sm focus:outline-none focus:ring-2 focus:ring-med-blue">
                <button type="submit" class="px-4 py-2.5 rounded-full bg-med-blue hover:bg-med-hover text-white text-xs font-bold transition shrink-0">Cari</button>
            </form>
        </div>

        <?php if (empty($posts)): ?>
            <div class="bg-med-ice border border-med-border rounded-3xl p-12 text-center space-y-3">
                <p class="text-lg font-extrabold text-med-navy">Belum ada artikel yang cocok</p>
                <p class="text-sm text-gray-500">Coba ubah kata kunci pencarian atau pilih kategori lain.</p>
                <a href="berita.php" class="inline-block mt-2 px-5 py-2.5 rounded-full bg-med-blue text-white text-xs font-bold">Reset Filter</a>
            </div>
        <?php else: ?>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                <?php foreach ($posts as $post):
                    $img = (!empty($post['image']) && file_exists(__DIR__ . '/' . $post['image'])) ? $post['image'] : 'assets/images/gedung-puskesmas.jpg';
                ?>
                <article class="bg-white rounded-3xl overflow-hidden border border-med-border shadow-sm hover:shadow-xl transition flex flex-col group">
                    <a href="berita-detail.php?slug=<?= e($post['slug']) ?>" class="relative h-52 overflow-hidden bg-med-mist block">
                        <img src="<?= e($img) ?>" alt="<?= e($post['title']) ?>" class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                        <span class="absolute top-3.5 left-3.5 text-[11px] font-extrabold px-3 py-1 rounded-full border <?= categoryBadgeClass($post['category']) ?>">
                            <?= e($post['category']) ?>
                        </span>
                    </a>
                    <div class="p-5 flex-1 flex flex-col">
                        <div class="text-xs text-gray-400 font-medium mb-2">
                            <?= formatDateIndo($post['published_at']) ?> · <?= (int) $post['views'] ?>x dibaca
                        </div>
                        <h2 class="font-extrabold text-base text-med-ink group-hover:text-med-blue transition line-clamp-2 mb-2">
                            <a href="berita-detail.php?slug=<?= e($post['slug']) ?>"><?= e($post['title']) ?></a>
                        </h2>
                        <p class="text-xs sm:text-sm text-gray-600 line-clamp-3 leading-relaxed flex-1">
                            <?= e($post['excerpt'] ?: strip_tags($post['content'])) ?>
                        </p>
                        <a href="berita-detail.php?slug=<?= e($post['slug']) ?>" class="mt-4 inline-flex items-center gap-1 text-xs font-extrabold text-med-blue hover:text-med-navy">
                            <span>Baca Selengkapnya →</span>
                        </a>
                    </div>
                </article>
                <?php endforeach; ?>
            </div>

            <!-- Pagination -->
            <?php if ($totalPages > 1): ?>
            <div class="mt-10 flex items-center justify-center gap-2">
                <?php for ($i = 1; $i <= $totalPages; $i++):
                    $qs = http_build_query(array_filter(['kategori' => $category, 'q' => $q, 'page' => $i]));
                ?>
                <a href="berita.php?<?= $qs ?>"
                   class="w-10 h-10 rounded-full flex items-center justify-center text-sm font-bold transition <?= $i === $page ? 'bg-med-blue text-white shadow' : 'bg-med-ice text-gray-700 hover:bg-med-mist' ?>">
                    <?= $i ?>
                </a>
                <?php endfor; ?>
            </div>
            <?php endif; ?>
        <?php endif; ?>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
