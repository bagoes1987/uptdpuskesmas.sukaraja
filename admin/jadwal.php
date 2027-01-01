<?php
require_once __DIR__ . '/../includes/helpers.php';
requireAdmin();

$pdo = db();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCsrf($_POST['csrf_token'] ?? null)) {
        setFlash('error', 'Token keamanan tidak valid.');
        header('Location: jadwal.php');
        exit;
    }

    $formAction = $_POST['form_action'] ?? '';
    if ($formAction === 'delete') {
        $pdo->prepare("DELETE FROM doctors WHERE id = ?")->execute([(int) $_POST['id']]);
        setFlash('success', 'Data tenaga kesehatan berhasil dihapus.');
    } elseif ($formAction === 'save') {
        $editId = (int) ($_POST['id'] ?? 0);
        $name = trim((string) ($_POST['name'] ?? ''));
        $roleTitle = trim((string) ($_POST['role_title'] ?? ''));
        $poli = trim((string) ($_POST['poli'] ?? ''));
        $days = trim((string) ($_POST['schedule_days'] ?? ''));
        $hours = trim((string) ($_POST['schedule_hours'] ?? ''));
        $status = ($_POST['status'] ?? 'Aktif') === 'Nonaktif' ? 'Nonaktif' : 'Aktif';

        try {
            $uploadedPhoto = handleImageUpload($_FILES['photo'] ?? [], 'nakes');
        } catch (RuntimeException $ex) {
            setFlash('error', $ex->getMessage());
            header('Location: jadwal.php');
            exit;
        }

        if ($name !== '' && $poli !== '') {
            if ($editId > 0) {
                $existing = $pdo->prepare("SELECT photo FROM doctors WHERE id = ?");
                $existing->execute([$editId]);
                $oldPhoto = $existing->fetchColumn() ?: null;
                $finalPhoto = $uploadedPhoto ?: $oldPhoto;

                $stmt = $pdo->prepare("UPDATE doctors SET name = ?, role_title = ?, poli = ?, schedule_days = ?, schedule_hours = ?, photo = ?, status = ? WHERE id = ?");
                $stmt->execute([$name, $roleTitle, $poli, $days, $hours, $finalPhoto, $status, $editId]);
                setFlash('success', 'Jadwal berhasil diperbarui.');
            } else {
                $stmt = $pdo->prepare("INSERT INTO doctors (name, role_title, poli, schedule_days, schedule_hours, photo, status, sort_order) VALUES (?, ?, ?, ?, ?, ?, ?, 99)");
                $stmt->execute([$name, $roleTitle, $poli, $days, $hours, $uploadedPhoto, $status]);
                setFlash('success', 'Tenaga kesehatan baru berhasil ditambahkan.');
            }
        }
    }
    header('Location: jadwal.php');
    exit;
}

$editItem = null;
if (isset($_GET['edit'])) {
    $st = $pdo->prepare("SELECT * FROM doctors WHERE id = ?");
    $st->execute([(int) $_GET['edit']]);
    $editItem = $st->fetch() ?: null;
}

$doctors = $pdo->query("SELECT * FROM doctors ORDER BY sort_order ASC, id ASC")->fetchAll();
$adminPage = 'jadwal';
$adminTitle = 'Kelola Jadwal Dokter & Nakes';
require_once __DIR__ . '/_layout_top.php';
?>

<div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
    <div class="lg:col-span-5 bg-white rounded-2xl border border-slate-200 p-6 shadow-sm h-fit">
        <h2 class="font-extrabold text-pkm-deep mb-4"><?= $editItem ? 'Edit Jadwal Nakes' : 'Tambah Dokter / Nakes' ?></h2>
        <form method="post" enctype="multipart/form-data" class="space-y-4">
            <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
            <input type="hidden" name="form_action" value="save">
            <input type="hidden" name="id" value="<?= (int) ($editItem['id'] ?? 0) ?>">

            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Nama Lengkap & Gelar *</label>
                <input type="text" name="name" required value="<?= e($editItem['name'] ?? '') ?>" placeholder="dr. Nama Dokter"
                       class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-sm">
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Profesi / Jabatan *</label>
                    <input type="text" name="role_title" required value="<?= e($editItem['role_title'] ?? '') ?>" placeholder="Dokter Umum"
                           class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Poli / Unit *</label>
                    <input type="text" name="poli" required value="<?= e($editItem['poli'] ?? '') ?>" placeholder="Poli Umum"
                           class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-sm">
                </div>
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Hari Praktik *</label>
                    <input type="text" name="schedule_days" required value="<?= e($editItem['schedule_days'] ?? '') ?>" placeholder="Senin – Sabtu"
                           class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Jam Layanan *</label>
                    <input type="text" name="schedule_hours" required value="<?= e($editItem['schedule_hours'] ?? '') ?>" placeholder="08.00 – 13.00 WIB"
                           class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-sm">
                </div>
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Foto Profil (Opsional)</label>
                <input type="file" name="photo" accept=".jpg,.jpeg,.png,.webp" class="w-full text-xs text-slate-500">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Status</label>
                <select name="status" class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-sm">
                    <option value="Aktif" <?= ($editItem['status'] ?? 'Aktif') === 'Aktif' ? 'selected' : '' ?>>Aktif</option>
                    <option value="Nonaktif" <?= ($editItem['status'] ?? '') === 'Nonaktif' ? 'selected' : '' ?>>Nonaktif</option>
                </select>
            </div>
            <div class="flex items-center gap-2">
                <button type="submit" class="bg-pkm-primary hover:bg-pkm-deep text-white font-bold text-xs px-5 py-2.5 rounded-full transition">Simpan</button>
                <?php if ($editItem): ?>
                    <a href="jadwal.php" class="text-xs font-bold text-slate-500 px-3 py-2">Batal</a>
                <?php endif; ?>
            </div>
        </form>
    </div>

    <div class="lg:col-span-7 bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-sm">
        <div class="divide-y divide-slate-100">
            <?php foreach ($doctors as $d): ?>
            <div class="p-4 sm:p-5 flex items-center justify-between gap-4 hover:bg-slate-50/70">
                <div>
                    <span class="text-[11px] font-bold text-pkm-primary"><?= e($d['role_title']) ?> · <?= e($d['poli']) ?></span>
                    <h3 class="font-extrabold text-sm text-slate-800"><?= e($d['name']) ?></h3>
                    <p class="text-xs text-slate-500 mt-0.5"><?= e($d['schedule_days']) ?> (<?= e($d['schedule_hours']) ?>)</p>
                </div>
                <div class="flex items-center gap-3 shrink-0">
                    <a href="jadwal.php?edit=<?= (int) $d['id'] ?>" class="text-xs font-bold text-pkm-primary hover:underline">Edit</a>
                    <form method="post" onsubmit="return confirm('Hapus data ini?')">
                        <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
                        <input type="hidden" name="form_action" value="delete">
                        <input type="hidden" name="id" value="<?= (int) $d['id'] ?>">
                        <button type="submit" class="text-xs font-bold text-red-600 hover:underline">Hapus</button>
                    </form>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/_layout_bottom.php'; ?>
