<?php
require_once __DIR__ . '/../includes/helpers.php';
requireAdmin();

$pdo = db();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && verifyCsrf($_POST['csrf_token'] ?? null)) {
    $id = (int) ($_POST['id'] ?? 0);
    if (($_POST['form_action'] ?? '') === 'status') {
        $status = in_array($_POST['status'] ?? '', ['Baru', 'Diproses', 'Selesai'], true) ? $_POST['status'] : 'Diproses';
        $pdo->prepare("UPDATE complaints SET status = ? WHERE id = ?")->execute([$status, $id]);
        setFlash('success', 'Status pengaduan diperbarui.');
    } elseif (($_POST['form_action'] ?? '') === 'delete') {
        $pdo->prepare("DELETE FROM complaints WHERE id = ?")->execute([$id]);
        setFlash('success', 'Pengaduan dihapus.');
    }
    header('Location: pengaduan.php');
    exit;
}

$complaints = $pdo->query("SELECT * FROM complaints ORDER BY created_at DESC, id DESC")->fetchAll();
$adminPage = 'pengaduan';
$adminTitle = 'Kotak Masuk Pengaduan & Saran';
require_once __DIR__ . '/_layout_top.php';
?>

<div class="space-y-4">
    <?php if (empty($complaints)): ?>
        <div class="bg-white rounded-2xl border border-slate-200 p-10 text-center text-sm text-slate-400">
            Belum ada pesan atau pengaduan masuk dari warga.
        </div>
    <?php else: ?>
        <?php foreach ($complaints as $c): ?>
        <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm space-y-3">
            <div class="flex flex-wrap items-center justify-between gap-2">
                <div>
                    <span class="text-xs font-bold bg-pkm-mint text-pkm-deep px-2.5 py-0.5 rounded-full"><?= e($c['category']) ?></span>
                    <h3 class="font-extrabold text-base text-slate-800 mt-1"><?= e($c['name']) ?></h3>
                    <p class="text-xs text-slate-500">HP/WA: <a href="https://wa.me/<?= e(formatPhoneWa($c['phone'])) ?>" target="_blank" class="text-pkm-primary font-bold hover:underline"><?= e($c['phone']) ?></a> · <?= formatDateIndo($c['created_at']) ?></p>
                </div>
                <div class="flex items-center gap-2">
                    <form method="post" class="flex items-center gap-2">
                        <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
                        <input type="hidden" name="form_action" value="status">
                        <input type="hidden" name="id" value="<?= (int) $c['id'] ?>">
                        <select name="status" onchange="this.form.submit()" class="text-xs font-bold px-3 py-1.5 rounded-full border border-slate-200 bg-slate-50">
                            <?php foreach (['Baru', 'Diproses', 'Selesai'] as $st): ?>
                                <option value="<?= $st ?>" <?= $c['status'] === $st ? 'selected' : '' ?>><?= $st ?></option>
                            <?php endforeach; ?>
                        </select>
                    </form>
                    <form method="post" onsubmit="return confirm('Hapus pesan ini?')">
                        <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
                        <input type="hidden" name="form_action" value="delete">
                        <input type="hidden" name="id" value="<?= (int) $c['id'] ?>">
                        <button type="submit" class="text-xs font-bold text-red-600 hover:underline px-2">Hapus</button>
                    </form>
                </div>
            </div>
            <p class="text-sm text-slate-700 bg-slate-50 rounded-xl p-4 leading-relaxed"><?= nl2br(e($c['message'])) ?></p>
        </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>

<?php require_once __DIR__ . '/_layout_bottom.php'; ?>
