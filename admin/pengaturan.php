<?php
require_once __DIR__ . '/../includes/helpers.php';
requireAdmin();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCsrf($_POST['csrf_token'] ?? null)) {
        setFlash('error', 'Token keamanan tidak valid.');
        header('Location: pengaturan.php');
        exit;
    }

    if (($_POST['form_action'] ?? '') === 'settings') {
        $keys = [
            'site_name', 'site_tagline', 'address', 'phone', 'whatsapp_info', 'whatsapp_ugd', 'email',
            'hours_weekday', 'hours_friday', 'hours_saturday', 'hours_ugd',
            'running_text', 'popup_title', 'popup_body',
            'ikm_score', 'ikm_grade', 'ikm_period', 'head_name', 'head_title',
            'maps_url', 'facebook_url', 'facebook_label', 'tiktok_url', 'tiktok_label', 'instagram_url', 'instagram_label', 'youtube_url'
        ];
        foreach ($keys as $k) {
            if (isset($_POST[$k])) {
                updateSetting($k, trim((string) $_POST[$k]));
            }
        }
        updateSetting('popup_active', isset($_POST['popup_active']) ? '1' : '0');
        setFlash('success', 'Pengaturan website berhasil disimpan.');
    } elseif (($_POST['form_action'] ?? '') === 'password') {
        $newPass = (string) ($_POST['new_password'] ?? '');
        if (strlen($newPass) < 6) {
            setFlash('error', 'Password baru minimal 6 karakter.');
        } else {
            $hash = password_hash($newPass, PASSWORD_BCRYPT);
            db()->prepare("UPDATE users SET password_hash = ? WHERE id = ?")->execute([$hash, $_SESSION['admin_user_id']]);
            setFlash('success', 'Password admin berhasil diperbarui.');
        }
    }

    header('Location: pengaturan.php');
    exit;
}

$adminPage = 'pengaturan';
$adminTitle = 'Pengaturan Website, IKM & Password';
require_once __DIR__ . '/_layout_top.php';
?>

<div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
    <!-- Form Pengaturan Umum -->
    <div class="lg:col-span-8 bg-white rounded-3xl border border-slate-200 p-6 sm:p-8 shadow-sm">
        <form method="post" class="space-y-6">
            <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
            <input type="hidden" name="form_action" value="settings">

            <div>
                <h2 class="text-base font-extrabold text-pkm-deep border-b border-slate-100 pb-2 mb-4">Identitas & Kontak</h2>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Nama Instansi</label>
                        <input type="text" name="site_name" value="<?= e(setting('site_name')) ?>" class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Telepon</label>
                        <input type="text" name="phone" value="<?= e(setting('phone')) ?>" class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">WhatsApp Info (format 628...)</label>
                        <input type="text" name="whatsapp_info" value="<?= e(setting('whatsapp_info')) ?>" class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">WhatsApp UGD 24 Jam (format 628...)</label>
                        <input type="text" name="whatsapp_ugd" value="<?= e(setting('whatsapp_ugd')) ?>" class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-sm">
                    </div>
                    <div class="sm:col-span-2">
                        <label class="block text-xs font-bold text-slate-700 mb-1">Alamat Lengkap</label>
                        <input type="text" name="address" value="<?= e(setting('address')) ?>" class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Email</label>
                        <input type="email" name="email" value="<?= e(setting('email')) ?>" class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Nama Kepala Puskesmas</label>
                        <input type="text" name="head_name" value="<?= e(setting('head_name')) ?>" class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-sm">
                    </div>
                </div>
            </div>

            <div>
                <h2 class="text-base font-extrabold text-pkm-deep border-b border-slate-100 pb-2 mb-4">Running Text & Popup Beranda</h2>
                <div class="space-y-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Teks Berjalan (Running Text)</label>
                        <textarea name="running_text" rows="2" class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-sm"><?= e(setting('running_text')) ?></textarea>
                    </div>
                    <label class="inline-flex items-center gap-2 text-xs font-bold text-slate-700">
                        <input type="checkbox" name="popup_active" value="1" <?= setting('popup_active') === '1' ? 'checked' : '' ?> class="rounded text-pkm-primary">
                        <span>Aktifkan Popup Informasi saat membuka Beranda</span>
                    </label>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Judul Popup</label>
                        <input type="text" name="popup_title" value="<?= e(setting('popup_title')) ?>" class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Isi Popup</label>
                        <textarea name="popup_body" rows="2" class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-sm"><?= e(setting('popup_body')) ?></textarea>
                    </div>
                </div>
            </div>

            <div>
                <h2 class="text-base font-extrabold text-pkm-deep border-b border-slate-100 pb-2 mb-4">Indeks Kepuasan Masyarakat (IKM)</h2>
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Nilai IKM</label>
                        <input type="text" name="ikm_score" value="<?= e(setting('ikm_score')) ?>" class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Predikat</label>
                        <input type="text" name="ikm_grade" value="<?= e(setting('ikm_grade')) ?>" class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Periode</label>
                        <input type="text" name="ikm_period" value="<?= e(setting('ikm_period')) ?>" class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-sm">
                    </div>
                </div>
            </div>

            <div>
                <h2 class="text-base font-extrabold text-pkm-deep border-b border-slate-100 pb-2 mb-4">Media Sosial Resmi</h2>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Nama Facebook</label>
                        <input type="text" name="facebook_label" value="<?= e(setting('facebook_label', 'UPTD Puskesmas Sukaraja')) ?>" class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Link Facebook</label>
                        <input type="url" name="facebook_url" value="<?= e(setting('facebook_url')) ?>" class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Nama TikTok</label>
                        <input type="text" name="tiktok_label" value="<?= e(setting('tiktok_label', 'uptd_puskesmas_sukaraja')) ?>" class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Link TikTok</label>
                        <input type="url" name="tiktok_url" value="<?= e(setting('tiktok_url', 'https://www.tiktok.com/@uptd_puskesmas_sukaraja')) ?>" class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Nama Instagram</label>
                        <input type="text" name="instagram_label" value="<?= e(setting('instagram_label', 'UPTD_PUSKESMAS SUKARAJA')) ?>" class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Link Instagram</label>
                        <input type="url" name="instagram_url" value="<?= e(setting('instagram_url')) ?>" class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-sm">
                    </div>
                </div>
            </div>

            <button type="submit" class="bg-pkm-primary hover:bg-pkm-deep text-white font-extrabold text-sm px-7 py-3 rounded-full shadow transition">
                Simpan Semua Pengaturan
            </button>
        </form>
    </div>

    <!-- Ganti Password -->
    <div class="lg:col-span-4 bg-white rounded-3xl border border-slate-200 p-6 shadow-sm h-fit space-y-4">
        <h2 class="text-base font-extrabold text-pkm-deep">Keamanan Akun Admin</h2>
        <p class="text-xs text-slate-500">Segera ganti password bawaan sebelum atau sesudah website di-online-kan di Hostinger.</p>
        <form method="post" class="space-y-3">
            <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
            <input type="hidden" name="form_action" value="password">
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Password Baru (min. 6 karakter)</label>
                <input type="password" name="new_password" required minlength="6" placeholder="••••••••"
                       class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-sm">
            </div>
            <button type="submit" class="w-full bg-slate-800 hover:bg-slate-900 text-white font-bold text-xs py-3 rounded-full transition">
                Perbarui Password
            </button>
        </form>
    </div>
</div>

<?php require_once __DIR__ . '/_layout_bottom.php'; ?>
