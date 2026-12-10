<?php
require_once __DIR__ . '/../includes/helpers.php';
requireAdmin();

$pdo = db();
$action = $_GET['action'] ?? 'list';
$id = (int) ($_GET['id'] ?? 0);

// Handle Delete
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['form_action'] ?? '') === 'delete') {
    if (verifyCsrf($_POST['csrf_token'] ?? null)) {
        $delId = (int) ($_POST['id'] ?? 0);
        $pdo->prepare("DELETE FROM posts WHERE id = ?")->execute([$delId]);
        setFlash('success', 'Berita berhasil dihapus.');
    }
    header('Location: berita.php');
    exit;
}

// Handle Create / Update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['form_action'] ?? '') === 'save') {
    if (!verifyCsrf($_POST['csrf_token'] ?? null)) {
        setFlash('error', 'Token keamanan tidak valid.');
        header('Location: berita.php');
        exit;
    }

    $editId = (int) ($_POST['id'] ?? 0);
    $title = trim((string) ($_POST['title'] ?? ''));
    $category = trim((string) ($_POST['category'] ?? 'Berita'));
    $author = trim((string) ($_POST['author'] ?? 'Humas Puskesmas Sukaraja'));
    $status = ($_POST['status'] ?? 'published') === 'draft' ? 'draft' : 'published';
    $excerpt = trim((string) ($_POST['excerpt'] ?? ''));
    $rawContent = trim((string) ($_POST['content'] ?? ''));

    // Jika teks biasa tanpa tag HTML, bungkus otomatis jadi paragraf rapi
    if ($rawContent !== '' && strip_tags($rawContent) === $rawContent) {
        $paragraphs = preg_split('/\R{2,}/', $rawContent);
        $content = implode('', array_map(fn($p) => '<p>' . nl2br(e(trim($p))) . '</p>', array_filter($paragraphs)));
    } else {
        $content = $rawContent;
    }

    if ($title === '' || $content === '') {
        setFlash('error', 'Judul dan isi berita wajib diisi.');
        header('Location: berita.php?action=' . ($editId ? 'edit&id=' . $editId : 'new'));
        exit;
    }

    try {
        $uploadedImage = handleImageUpload($_FILES['image'] ?? [], 'berita');
    } catch (RuntimeException $ex) {
        setFlash('error', $ex->getMessage());
        header('Location: berita.php?action=' . ($editId ? 'edit&id=' . $editId : 'new'));
        exit;
    }

    if ($editId > 0) {
        $existing = $pdo->prepare("SELECT * FROM posts WHERE id = ?");
        $existing->execute([$editId]);
        $row = $existing->fetch();
        $finalImage = $uploadedImage ?: ($row['image'] ?? null);

        $stmt = $pdo->prepare("UPDATE posts SET title = ?, category = ?, excerpt = ?, content = ?, image = ?, author = ?, status = ?, updated_at = CURRENT_TIMESTAMP WHERE id = ?");
        $stmt->execute([$title, $category, $excerpt, $content, $finalImage, $author, $status, $editId]);
        setFlash('success', 'Berita berhasil diperbarui.');
    } else {
        $baseSlug = slugify($title);
        $slug = $baseSlug;
        $n = 1;
        while (true) {
            $chk = $pdo->prepare("SELECT COUNT(*) FROM posts WHERE slug = ?");
            $chk->execute([$slug]);
            if ((int) $chk->fetchColumn() === 0) {
                break;
            }
            $slug = $baseSlug . '-' . (++$n);
        }

        $finalImage = $uploadedImage ?: 'assets/images/gedung-puskesmas.jpg';
        $stmt = $pdo->prepare("INSERT INTO posts (title, slug, category, excerpt, content, image, author, status, published_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([$title, $slug, $category, $excerpt, $content, $finalImage, $author, $status, date('Y-m-d H:i:s')]);
        setFlash('success', 'Berita baru berhasil dipublikasikan.');
    }

    header('Location: berita.php');
    exit;
}

$adminPage = 'berita';
$adminTitle = ($action === 'new') ? 'Tulis Berita Baru' : (($action === 'edit') ? 'Edit Berita' : 'Kelola Berita & Pengumuman');
require_once __DIR__ . '/_layout_top.php';

if ($action === 'new' || $action === 'edit'):
    $post = [
        'id' => 0, 'title' => '', 'category' => 'Berita', 'author' => 'Humas Puskesmas Sukaraja',
        'status' => 'published', 'excerpt' => '', 'content' => '', 'image' => ''
    ];
    if ($action === 'edit' && $id > 0) {
        $stmt = $pdo->prepare("SELECT * FROM posts WHERE id = ?");
        $stmt->execute([$id]);
        $found = $stmt->fetch();
        if ($found) {
            $post = $found;
        }
    }
?>
    <div class="max-w-3xl bg-white rounded-3xl border border-slate-200 p-6 sm:p-8 shadow-sm">
        <form method="post" enctype="multipart/form-data" class="space-y-5">
            <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
            <input type="hidden" name="form_action" value="save">
            <input type="hidden" name="id" value="<?= (int) $post['id'] ?>">

            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1.5">Judul Berita / Pengumuman *</label>
                <input type="text" name="title" required value="<?= e($post['title']) ?>"
                       placeholder="Contoh: Kegiatan Posyandu ILP Desa Sukaraja Bulan Ini"
                       class="w-full px-4 py-3 rounded-xl bg-slate-50 border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-pkm-primary">
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Kategori</label>
                    <select name="category" class="w-full px-4 py-3 rounded-xl bg-slate-50 border border-slate-200 text-sm">
                        <?php foreach (['Berita', 'Pengumuman', 'Edukasi'] as $c): ?>
                            <option value="<?= $c ?>" <?= $post['category'] === $c ? 'selected' : '' ?>><?= $c ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Status</label>
                    <select name="status" class="w-full px-4 py-3 rounded-xl bg-slate-50 border border-slate-200 text-sm">
                        <option value="published" <?= $post['status'] === 'published' ? 'selected' : '' ?>>Tayang (Publik)</option>
                        <option value="draft" <?= $post['status'] === 'draft' ? 'selected' : '' ?>>Draft (Disimpan)</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Penulis / Tim</label>
                    <input type="text" name="author" value="<?= e($post['author']) ?>"
                           class="w-full px-4 py-3 rounded-xl bg-slate-50 border border-slate-200 text-sm">
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1.5">Foto Sampul (JPG/PNG/WEBP, maks. 3 MB)</label>
                <input type="file" name="image" accept=".jpg,.jpeg,.png,.webp"
                       class="w-full text-xs text-slate-600 file:mr-3 file:py-2 file:px-4 file:rounded-full file:border-0 file:bg-pkm-mint file:text-pkm-deep file:font-bold">
                <?php if (!empty($post['image'])): ?>
                    <p class="text-[11px] text-slate-400 mt-1">Foto saat ini: <?= e($post['image']) ?></p>
                <?php endif; ?>
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1.5">Ringkasan Singkat (opsional)</label>
                <textarea name="excerpt" rows="2" placeholder="Ringkasan 1–2 kalimat yang tampil di kartu berita..."
                          class="w-full px-4 py-3 rounded-xl bg-slate-50 border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-pkm-primary"><?= e($post['excerpt']) ?></textarea>
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1.5">Isi Berita / Artikel *</label>
                <textarea name="content" rows="10" required placeholder="Ketik isi berita di sini. Tekan Enter 2x untuk membuat paragraf baru..."
                          class="w-full px-4 py-3 rounded-xl bg-slate-50 border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-pkm-primary"><?= e($post['content']) ?></textarea>
            </div>

            <div class="flex items-center gap-3 pt-2">
                <button type="submit" class="bg-pkm-primary hover:bg-pkm-deep text-white font-extrabold text-sm px-7 py-3 rounded-full shadow transition">
                    Simpan Berita
                </button>
                <a href="berita.php" class="text-sm font-bold text-slate-500 hover:text-slate-700 px-4 py-2">Batal</a>
            </div>
        </form>
    </div>
<?php else:
    $posts = $pdo->query("SELECT * FROM posts ORDER BY published_at DESC, id DESC")->fetchAll();
?>
    <div class="flex justify-between items-center mb-5">
        <p class="text-sm text-slate-500">Total <strong><?= count($posts) ?></strong> berita & artikel.</p>
        <a href="berita.php?action=new" class="bg-pkm-primary hover:bg-pkm-deep text-white text-xs sm:text-sm font-extrabold px-5 py-2.5 rounded-full shadow transition">+ Tulis Berita</a>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200 overflow-x-auto shadow-sm">
        <table class="w-full text-left text-sm">
            <thead class="bg-slate-50 text-xs uppercase text-slate-500 border-b border-slate-200">
                <tr>
                    <th class="px-5 py-3.5">Judul</th>
                    <th class="px-4 py-3.5">Kategori</th>
                    <th class="px-4 py-3.5">Status</th>
                    <th class="px-4 py-3.5">Tanggal</th>
                    <th class="px-5 py-3.5 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                <?php foreach ($posts as $p): ?>
                <tr class="hover:bg-slate-50/70">
                    <td class="px-5 py-3.5 font-bold text-slate-800 max-w-md">
                        <a href="../berita-detail.php?slug=<?= e($p['slug']) ?>" target="_blank" class="hover:text-pkm-primary"><?= e($p['title']) ?></a>
                        <div class="text-[11px] font-normal text-slate-400"><?= (int) $p['views'] ?>x dibaca</div>
                    </td>
                    <td class="px-4 py-3.5"><span class="text-xs font-bold px-2.5 py-1 rounded-full border <?= categoryBadgeClass($p['category']) ?>"><?= e($p['category']) ?></span></td>
                    <td class="px-4 py-3.5">
                        <span class="text-xs font-bold px-2.5 py-1 rounded-full <?= $p['status'] === 'published' ? 'bg-emerald-100 text-emerald-700' : 'bg-slate-200 text-slate-600' ?>">
                            <?= $p['status'] === 'published' ? 'Tayang' : 'Draft' ?>
                        </span>
                    </td>
                    <td class="px-4 py-3.5 text-xs text-slate-500 whitespace-nowrap"><?= formatDateIndo($p['published_at']) ?></td>
                    <td class="px-5 py-3.5 text-right whitespace-nowrap space-x-2">
                        <a href="berita.php?action=edit&id=<?= (int) $p['id'] ?>" class="text-xs font-bold text-pkm-primary hover:underline">Edit</a>
                        <form method="post" class="inline" onsubmit="return confirm('Hapus berita ini?')">
                            <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
                            <input type="hidden" name="form_action" value="delete">
                            <input type="hidden" name="id" value="<?= (int) $p['id'] ?>">
                            <button type="submit" class="text-xs font-bold text-red-600 hover:underline">Hapus</button>
                        </form>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?php endif; ?>

<?php require_once __DIR__ . '/_layout_bottom.php'; ?>
