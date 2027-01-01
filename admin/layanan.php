<?php
require_once __DIR__ . '/../includes/helpers.php';
requireAdmin();

$pdo = db();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCsrf($_POST['csrf_token'] ?? null)) {
        setFlash('error', 'Token keamanan tidak valid.');
        header('Location: layanan.php');
        exit;
    }

    $formAction = $_POST['form_action'] ?? '';
    if ($formAction === 'delete') {
        $pdo->prepare("DELETE FROM services WHERE id = ?")->execute([(int) $_POST['id']]);
        setFlash('success', 'Layanan berhasil dihapus.');
    } elseif ($formAction === 'save') {
        $editId = (int) ($_POST['id'] ?? 0);
        $name = trim((string) ($_POST['name'] ?? ''));
        $cluster = trim((string) ($_POST['cluster'] ?? 'Lintas Klaster'));
        $shortDesc = trim((string) ($_POST['short_desc'] ?? ''));
        $schedule = trim((string) ($_POST['schedule'] ?? ''));
        $requirements = trim((string) ($_POST['requirements'] ?? ''));
        $icon = trim((string) ($_POST['icon'] ?? 'stethoscope'));

        if ($name !== '' && $shortDesc !== '') {
            if ($editId > 0) {
                $stmt = $pdo->prepare("UPDATE services SET name = ?, cluster = ?, short_desc = ?, schedule = ?, requirements = ?, icon = ? WHERE id = ?");
                $stmt->execute([$name, $cluster, $shortDesc, $schedule, $requirements, $icon, $editId]);
                setFlash('success', 'Layanan berhasil diperbarui.');
            } else {
                $stmt = $pdo->prepare("INSERT INTO services (name, cluster, short_desc, schedule, requirements, icon, is_featured, sort_order) VALUES (?, ?, ?, ?, ?, ?, 1, 99)");
                $stmt->execute([$name, $cluster, $shortDesc, $schedule, $requirements, $icon]);
                setFlash('success', 'Layanan baru berhasil ditambahkan.');
            }
        }
    }
    header('Location: layanan.php');
    exit;
}

$editItem = null;
if (isset($_GET['edit'])) {
    $st = $pdo->prepare("SELECT * FROM services WHERE id = ?");
    $st->execute([(int) $_GET['edit']]);
    $editItem = $st->fetch() ?: null;
}

$services = $pdo->query("SELECT * FROM services ORDER BY sort_order ASC, id ASC")->fetchAll();
$adminPage = 'layanan';
$adminTitle = 'Kelola Layanan & Poli';
require_once __DIR__ . '/_layout_top.php';
?>

<div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
    <!-- Form Tambah / Edit -->
    <div class="lg:col-span-5 bg-white rounded-2xl border border-slate-200 p-6 shadow-sm h-fit">
        <h2 class="font-extrabold text-pkm-deep mb-4"><?= $editItem ? 'Edit Layanan' : 'Tambah Layanan Baru' ?></h2>
        <form method="post" class="space-y-4">
            <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
            <input type="hidden" name="form_action" value="save">
            <input type="hidden" name="id" value="<?= (int) ($editItem['id'] ?? 0) ?>">

            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Nama Poli / Layanan *</label>
                <input type="text" name="name" required value="<?= e($editItem['name'] ?? '') ?>" placeholder="Contoh: Poli Umum"
                       class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-sm">
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Klaster ILP</label>
                    <select name="cluster" class="w-full px-3 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-xs">
                        <?php foreach (['Klaster 2 - Ibu & Anak', 'Klaster 3 - Dewasa & Lansia', 'Klaster 4 - P2P', 'Lintas Klaster'] as $cl): ?>
                            <option value="<?= $cl ?>" <?= ($editItem['cluster'] ?? '') === $cl ? 'selected' : '' ?>><?= $cl ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Ikon</label>
                    <select name="icon" class="w-full px-3 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-xs">
                        <?php foreach (['stethoscope' => 'Stetoskop', 'ambulance' => 'Ambulans/UGD', 'heart' => 'KIA/Jantung', 'baby' => 'Anak/MTBS', 'tooth' => 'Gigi', 'users' => 'Lansia', 'flask' => 'Laboratorium', 'pill' => 'Farmasi'] as $k => $v): ?>
                            <option value="<?= $k ?>" <?= ($editItem['icon'] ?? '') === $k ? 'selected' : '' ?>><?= $v ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Jadwal Layanan *</label>
                <input type="text" name="schedule" required value="<?= e($editItem['schedule'] ?? '') ?>" placeholder="Senin – Sabtu, 07.30 – 13.00 WIB"
                       class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-sm">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Deskripsi Singkat *</label>
                <textarea name="short_desc" rows="3" required class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-sm"><?= e($editItem['short_desc'] ?? '') ?></textarea>
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Persyaratan</label>
                <input type="text" name="requirements" value="<?= e($editItem['requirements'] ?? '') ?>" placeholder="Membawa KTP / KK dan BPJS"
                       class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-sm">
            </div>
            <div class="flex items-center gap-2">
                <button type="submit" class="bg-pkm-primary hover:bg-pkm-deep text-white font-bold text-xs px-5 py-2.5 rounded-full transition">Simpan</button>
                <?php if ($editItem): ?>
                    <a href="layanan.php" class="text-xs font-bold text-slate-500 px-3 py-2">Batal</a>
                <?php endif; ?>
            </div>
        </form>
    </div>

    <!-- Daftar Layanan -->
    <div class="lg:col-span-7 bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-sm">
        <div class="divide-y divide-slate-100">
            <?php foreach ($services as $s): ?>
            <div class="p-4 sm:p-5 flex items-start justify-between gap-4 hover:bg-slate-50/70">
                <div>
                    <span class="text-[11px] font-bold text-pkm-primary"><?= e($s['cluster']) ?></span>
                    <h3 class="font-extrabold text-sm text-slate-800"><?= e($s['name']) ?></h3>
                    <p class="text-xs text-slate-500 mt-0.5"><?= e($s['schedule']) ?></p>
                </div>
                <div class="flex items-center gap-3 shrink-0">
                    <a href="layanan.php?edit=<?= (int) $s['id'] ?>" class="text-xs font-bold text-pkm-primary hover:underline">Edit</a>
                    <form method="post" onsubmit="return confirm('Hapus layanan ini?')">
                        <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
                        <input type="hidden" name="form_action" value="delete">
                        <input type="hidden" name="id" value="<?= (int) $s['id'] ?>">
                        <button type="submit" class="text-xs font-bold text-red-600 hover:underline">Hapus</button>
                    </form>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/_layout_bottom.php'; ?>
