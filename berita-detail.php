<?php
require_once __DIR__ . '/includes/helpers.php';

$slug = trim((string) ($_GET['slug'] ?? ''));
$pdo = db();
$stmt = $pdo->prepare("SELECT * FROM posts WHERE slug = ? AND status = 'published' LIMIT 1");
$stmt->execute([$slug]);
$post = $stmt->fetch();

if (!$post) {
    http_response_code(404);
    $pageTitle = 'Artikel Tidak Ditemukan';
    $activePage = 'berita';
    require_once __DIR__ . '/includes/header.php';
    echo '<section class="py-20 text-center px-4"><h1 class="text-2xl font-extrabold text-pkm-deep">Artikel tidak ditemukan</h1><p class="text-sm text-gray-500 mt-2">Berita yang Anda cari mungkin sudah dihapus atau dipindahkan.</p><a href="berita.php" class="inline-block mt-5 px-6 py-3 rounded-full bg-pkm-primary text-white text-sm font-bold">Kembali ke Daftar Berita</a></section>';
    require_once __DIR__ . '/includes/footer.php';
    exit;
}

// Tambah jumlah pembaca
$pdo->prepare("UPDATE posts SET views = views + 1 WHERE id = ?")->execute([$post['id']]);

// Artikel terkait
$relStmt = $pdo->prepare("SELECT * FROM posts WHERE status = 'published' AND id != ? ORDER BY published_at DESC LIMIT 3");
$relStmt->execute([$post['id']]);
$relatedPosts = $relStmt->fetchAll();

$pageTitle = $post['title'];
$activePage = 'berita';
require_once __DIR__ . '/includes/header.php';

$img = (!empty($post['image']) && file_exists(__DIR__ . '/' . $post['image'])) ? $post['image'] : 'assets/images/gedung-puskesmas.jpg';
$scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
$currentUrl = $scheme . '://' . ($_SERVER['HTTP_HOST'] ?? 'localhost') . ($_SERVER['REQUEST_URI'] ?? '');
$waShare = 'https://wa.me/?text=' . urlencode($post['title'] . ' — ' . $currentUrl);
?>

<article class="py-10 sm:py-14">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Breadcrumb -->
        <nav class="text-xs font-semibold text-gray-500 mb-5 flex items-center gap-2 flex-wrap">
            <a href="index.php" class="hover:text-pkm-primary">Beranda</a>
            <span>/</span>
            <a href="berita.php" class="hover:text-pkm-primary">Berita & Info</a>
            <span>/</span>
            <span class="text-pkm-primary"><?= e($post['category']) ?></span>
        </nav>

        <!-- Header Artikel -->
        <div class="space-y-4 mb-6">
            <span class="inline-block text-xs font-extrabold px-3.5 py-1 rounded-full border <?= categoryBadgeClass($post['category']) ?>">
                <?= e($post['category']) ?>
            </span>
            <h1 class="text-2xl sm:text-4xl font-extrabold text-pkm-slate leading-tight"><?= e($post['title']) ?></h1>
            <div class="flex flex-wrap items-center gap-4 text-xs sm:text-sm text-gray-500">
                <span>Ditulis oleh <strong class="text-gray-700"><?= e($post['author']) ?></strong></span>
                <span>•</span>
                <span><?= formatDateIndo($post['published_at']) ?></span>
                <span>•</span>
                <span><?= (int) $post['views'] + 1 ?>x dibaca</span>
            </div>
        </div>

        <!-- Cover Image -->
        <div class="rounded-3xl overflow-hidden shadow-lg border border-emerald-100 mb-8 bg-pkm-mint">
            <img src="<?= e($img) ?>" alt="<?= e($post['title']) ?>" class="w-full max-h-[440px] object-cover">
        </div>

        <!-- Isi Artikel -->
        <div class="article-prose text-sm sm:text-base">
            <?= $post['content'] ?>
        </div>

        <!-- Share & Back -->
        <div class="mt-10 pt-6 border-t border-emerald-100 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <a href="berita.php" class="text-sm font-bold text-pkm-primary hover:text-pkm-deep">← Kembali ke Semua Berita</a>
            <div class="flex items-center gap-2">
                <span class="text-xs font-semibold text-gray-500">Bagikan:</span>
                <a href="<?= e($waShare) ?>" target="_blank" rel="noopener"
                   class="inline-flex items-center gap-1.5 bg-pkm-primary hover:bg-pkm-deep text-white text-xs font-bold px-4 py-2 rounded-full transition">
                    <span>WhatsApp</span>
                </a>
                <a href="https://www.facebook.com/sharer/sharer.php?u=<?= urlencode($currentUrl) ?>" target="_blank" rel="noopener"
                   class="inline-flex items-center gap-1.5 bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold px-4 py-2 rounded-full transition">
                    <span>Facebook</span>
                </a>
            </div>
        </div>
    </div>
</article>

<!-- Berita Terkait -->
<?php if (!empty($relatedPosts)): ?>
<section class="py-12 bg-pkm-soft border-t border-emerald-100">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <h2 class="text-xl sm:text-2xl font-extrabold text-pkm-deep mb-6">Informasi Lainnya</h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <?php foreach ($relatedPosts as $rel):
                $rImg = (!empty($rel['image']) && file_exists(__DIR__ . '/' . $rel['image'])) ? $rel['image'] : 'assets/images/gedung-puskesmas.jpg';
            ?>
            <a href="berita-detail.php?slug=<?= e($rel['slug']) ?>" class="bg-white rounded-2xl overflow-hidden border border-emerald-100 shadow-sm hover:shadow-md transition flex flex-col group">
                <img src="<?= e($rImg) ?>" alt="<?= e($rel['title']) ?>" class="h-40 w-full object-cover group-hover:scale-105 transition duration-500">
                <div class="p-4 flex-1 flex flex-col">
                    <span class="text-[11px] font-bold text-pkm-primary mb-1"><?= e($rel['category']) ?> · <?= formatDateIndo($rel['published_at']) ?></span>
                    <h3 class="font-extrabold text-sm text-pkm-slate group-hover:text-pkm-primary line-clamp-2"><?= e($rel['title']) ?></h3>
                </div>
            </a>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
