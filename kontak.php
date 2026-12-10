<?php
require_once __DIR__ . '/includes/helpers.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCsrf($_POST['csrf_token'] ?? null)) {
        setFlash('error', 'Sesi formulir tidak valid. Silakan muat ulang halaman dan coba lagi.');
    } else {
        $name = trim((string) ($_POST['name'] ?? ''));
        $phone = trim((string) ($_POST['phone'] ?? ''));
        $category = trim((string) ($_POST['category'] ?? 'Saran & Masukan'));
        $message = trim((string) ($_POST['message'] ?? ''));

        if ($name === '' || $phone === '' || $message === '') {
            setFlash('error', 'Nama, Nomor HP/WA, dan Pesan wajib diisi.');
        } else {
            $stmt = db()->prepare("INSERT INTO complaints (name, phone, category, message, status) VALUES (?, ?, ?, ?, 'Baru')");
            $stmt->execute([$name, $phone, $category, $message]);
            setFlash('success', 'Terima kasih! Pesan / pengaduan Anda telah diterima oleh tim UPTD Puskesmas Sukaraja.');
        }
    }
    header('Location: kontak.php#pengaduan');
    exit;
}

$pageTitle = 'Kontak & Pengaduan';
$activePage = 'kontak';
require_once __DIR__ . '/includes/header.php';
$flash = getFlash();
?>

<section class="bg-gradient-to-r from-pkm-deep via-pkm-primary to-pkm-leaf text-white py-12 sm:py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <p class="text-xs font-bold uppercase tracking-widest text-emerald-200 mb-2">Hubungi Kami</p>
        <h1 class="text-3xl sm:text-4xl font-extrabold">Kontak, Lokasi & Pengaduan Masyarakat</h1>
        <p class="text-sm sm:text-base text-emerald-100 mt-2 max-w-2xl"><?= e(setting('address')) ?></p>
    </div>
</section>

<section class="py-12 sm:py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 lg:grid-cols-12 gap-8">

        <!-- Info Kontak & Peta -->
        <div class="lg:col-span-5 space-y-5">
            <div class="bg-white rounded-3xl p-6 border border-emerald-100 shadow-sm space-y-4">
                <h2 class="text-xl font-extrabold text-pkm-deep">Informasi Kontak</h2>
                <div class="space-y-3 text-sm text-gray-700">
                    <div>
                        <span class="block text-xs font-bold uppercase text-pkm-primary">Alamat Lengkap</span>
                        <p class="mt-0.5"><?= e(setting('address')) ?></p>
                    </div>
                    <div>
                        <span class="block text-xs font-bold uppercase text-pkm-primary">Telepon & Email</span>
                        <p class="mt-0.5"><?= e(setting('phone')) ?> · <?= e(setting('email')) ?></p>
                    </div>
                    <div>
                        <span class="block text-xs font-bold uppercase text-pkm-primary">Jam Operasional</span>
                        <ul class="mt-1 space-y-1 text-xs sm:text-sm">
                            <li><?= e(setting('hours_weekday')) ?></li>
                            <li><?= e(setting('hours_friday')) ?></li>
                            <li><?= e(setting('hours_saturday')) ?></li>
                            <li class="font-bold text-red-600"><?= e(setting('hours_ugd')) ?></li>
                        </ul>
                    </div>
                </div>
            </div>

            <!-- Google Maps Embed -->
            <div class="bg-white rounded-3xl overflow-hidden border border-emerald-100 shadow-sm">
                <iframe src="<?= e(setting('maps_embed')) ?>"
                        class="w-full h-72 border-0"
                        loading="lazy"
                        referrerpolicy="no-referrer-when-downgrade"
                        title="Peta Lokasi UPTD Puskesmas Sukaraja"></iframe>
            </div>
        </div>

        <!-- Form Pengaduan / Saran -->
        <div id="pengaduan" class="lg:col-span-7">
            <div class="bg-white rounded-3xl p-7 sm:p-8 border border-emerald-100 shadow-sm">
                <span class="inline-block text-xs font-extrabold uppercase tracking-wider bg-pkm-mint text-pkm-deep px-3 py-1 rounded-full mb-3">Aspirasi Warga</span>
                <h2 class="text-2xl font-extrabold text-pkm-slate">Kirim Pengaduan, Saran, atau Pertanyaan</h2>
                <p class="text-sm text-gray-500 mt-1 mb-6">Pesan Anda langsung masuk ke sistem manajemen UPTD Puskesmas Sukaraja dan akan ditindaklanjuti.</p>

                <?php if ($flash): ?>
                <div class="mb-5 p-4 rounded-2xl text-sm font-semibold <?= $flash['type'] === 'success' ? 'bg-emerald-50 text-emerald-800 border border-emerald-200' : 'bg-red-50 text-red-700 border border-red-200' ?>">
                    <?= e($flash['message']) ?>
                </div>
                <?php endif; ?>

                <form method="post" action="kontak.php" class="space-y-4">
                    <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-bold text-gray-700 mb-1.5">Nama Lengkap *</label>
                            <input type="text" name="name" required placeholder="Nama Anda"
                                   class="w-full px-4 py-3 rounded-xl bg-pkm-soft border border-emerald-200 text-sm focus:outline-none focus:ring-2 focus:ring-pkm-primary">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-gray-700 mb-1.5">Nomor HP / WhatsApp *</label>
                            <input type="text" name="phone" required placeholder="08xxxxxxxxxx"
                                   class="w-full px-4 py-3 rounded-xl bg-pkm-soft border border-emerald-200 text-sm focus:outline-none focus:ring-2 focus:ring-pkm-primary">
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-gray-700 mb-1.5">Kategori Pesan</label>
                        <select name="category" class="w-full px-4 py-3 rounded-xl bg-pkm-soft border border-emerald-200 text-sm focus:outline-none focus:ring-2 focus:ring-pkm-primary">
                            <option value="Saran & Masukan">Saran & Masukan</option>
                            <option value="Pengaduan Layanan">Pengaduan Layanan</option>
                            <option value="Pertanyaan Informasi">Pertanyaan Informasi</option>
                            <option value="Apresiasi / Pujian">Apresiasi / Pujian</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-gray-700 mb-1.5">Isi Pesan / Pengaduan *</label>
                        <textarea name="message" rows="5" required placeholder="Tuliskan saran, pertanyaan, atau pengaduan Anda secara jelas..."
                                  class="w-full px-4 py-3 rounded-xl bg-pkm-soft border border-emerald-200 text-sm focus:outline-none focus:ring-2 focus:ring-pkm-primary"></textarea>
                    </div>

                    <button type="submit" class="w-full sm:w-auto bg-gradient-to-r from-pkm-primary to-pkm-leaf hover:from-pkm-deep hover:to-pkm-primary text-white font-extrabold text-sm px-8 py-3.5 rounded-full shadow transition">
                        Kirim Pesan Sekarang
                    </button>
                </form>
            </div>
        </div>

    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
