<?php
$siteName = setting('site_name', 'UPTD Puskesmas Sukaraja');
$address = setting('address', 'Jln. Raya Desa Sukaraja, Kec. Buay Madang, Kab. OKU Timur');
$phone = setting('phone', '(0735) 481-000');
$email = setting('email', 'puskesmassukaraja.okut@gmail.com');
$waInfo = formatPhoneWa(setting('whatsapp_info', '6281278901234'));
$waUgd = formatPhoneWa(setting('whatsapp_ugd', '6281278905678'));
$ikmScore = setting('ikm_score', '89.45');
$ikmGrade = setting('ikm_grade', 'Sangat Baik');
$ikmPeriod = setting('ikm_period', 'Semester II 2026');
?>

    <!-- Footer (Deep Navy Corporate ala MediLife) -->
    <footer class="bg-med-navy text-blue-100 mt-14">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-14 pb-10">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-12 gap-8 lg:gap-10">

                <!-- Kolom 1: Brand -->
                <div class="lg:col-span-4 space-y-4">
                    <div class="flex items-center gap-3">
                        <?= puskesmasLogoSvg('w-11 h-11 shrink-0', '', true) ?>
                        <div>
                            <h3 class="text-base font-extrabold text-white"><?= e($siteName) ?></h3>
                            <p class="text-xs text-blue-200">Dinas Kesehatan Kabupaten OKU Timur</p>
                        </div>
                    </div>
                    <p class="text-sm text-blue-100/90 leading-relaxed">
                        <?= e($address) ?>
                    </p>
                    <p class="text-xs text-blue-200 leading-relaxed">
                        <?= e(setting('hours_weekday')) ?><br>
                        <?= e(setting('hours_friday')) ?> | <?= e(setting('hours_saturday')) ?><br>
                        <strong class="text-white"><?= e(setting('hours_ugd')) ?></strong>
                    </p>
                    <div class="pt-2 space-y-1.5 text-xs">
                        <p class="font-bold text-white">Media Sosial Resmi</p>
                        <div class="flex flex-wrap items-center gap-2">
                            <a href="<?= e(setting('facebook_url', 'https://www.facebook.com/search/top?q=UPTD%20Puskesmas%20Sukaraja')) ?>" target="_blank" rel="noopener" class="inline-flex items-center gap-1.5 bg-med-dark hover:bg-med-blue text-blue-100 hover:text-white border border-blue-800 px-3 py-1.5 rounded-lg transition">
                                <svg class="w-3.5 h-3.5 shrink-0" fill="currentColor" viewBox="0 0 24 24"><path d="M14 13.5h2.5l1-4H14v-2c0-1.03 0-2 2-2h1.5V2.14c-.326-.043-1.557-.14-2.857-.14C11.928 2 10 3.657 10 6.7v2.8H7v4h3V22h4v-8.5z"/></svg>
                                <span><?= e(setting('facebook_label', 'UPTD Puskesmas Sukaraja')) ?></span>
                            </a>
                            <a href="<?= e(setting('tiktok_url', 'https://www.tiktok.com/@uptd_puskesmas_sukaraja')) ?>" target="_blank" rel="noopener" class="inline-flex items-center gap-1.5 bg-med-dark hover:bg-med-blue text-blue-100 hover:text-white border border-blue-800 px-3 py-1.5 rounded-lg transition">
                                <svg class="w-3.5 h-3.5 shrink-0" fill="currentColor" viewBox="0 0 24 24"><path d="M19.59 6.69a4.83 4.83 0 01-3.77-4.25V2h-3.45v13.67a2.89 2.89 0 01-5.2 1.74 2.89 2.89 0 012.31-4.64 2.93 2.93 0 01.88.13V9.4a6.84 6.84 0 00-1-.05A6.33 6.33 0 005 20.1a6.34 6.34 0 0010.86-4.43v-7a8.16 8.16 0 004.77 1.52v-3.4a4.85 4.85 0 01-1-.1z"/></svg>
                                <span><?= e(setting('tiktok_label', 'uptd_puskesmas_sukaraja')) ?></span>
                            </a>
                            <a href="<?= e(setting('instagram_url', 'https://www.instagram.com/uptd_puskesmas_sukaraja/')) ?>" target="_blank" rel="noopener" class="inline-flex items-center gap-1.5 bg-med-dark hover:bg-med-blue text-blue-100 hover:text-white border border-blue-800 px-3 py-1.5 rounded-lg transition">
                                <svg class="w-3.5 h-3.5 shrink-0" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/></svg>
                                <span><?= e(setting('instagram_label', 'UPTD_PUSKESMAS SUKARAJA')) ?></span>
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Kolom 2: Tautan Cepat -->
                <div class="lg:col-span-2">
                    <h4 class="text-sm font-bold text-white mb-4">Tautan Cepat</h4>
                    <ul class="space-y-2.5 text-sm text-blue-100/90">
                        <li><a href="profil.php" class="hover:text-white transition">Tentang Kami</a></li>
                        <li><a href="layanan.php" class="hover:text-white transition">Layanan &amp; Klaster</a></li>
                        <li><a href="jadwal.php" class="hover:text-white transition">Jadwal Dokter</a></li>
                        <li><a href="berita.php" class="hover:text-white transition">Berita &amp; Edukasi</a></li>
                        <li><a href="pendaftaran.php" class="hover:text-white transition">Pendaftaran</a></li>
                    </ul>
                </div>

                <!-- Kolom 3: Hubungi Kami -->
                <div class="lg:col-span-3 space-y-3">
                    <h4 class="text-sm font-bold text-white mb-4">Hubungi Kami</h4>
                    <ul class="space-y-2.5 text-sm text-blue-100/90">
                        <li>Telepon: <a href="tel:<?= e(preg_replace('/[^0-9+]/', '', $phone)) ?>" class="text-white font-semibold hover:underline"><?= e($phone) ?></a></li>
                        <li>Email: <a href="mailto:<?= e($email) ?>" class="hover:text-white transition"><?= e($email) ?></a></li>
                        <li>Darurat Medis: <strong class="text-white">UGD 24 Jam / PSC 119</strong></li>
                    </ul>
                    <div class="pt-1 flex items-center gap-2">
                        <a href="<?= e(setting('maps_url')) ?>" target="_blank" rel="noopener" class="inline-block text-xs font-semibold bg-med-blue hover:bg-med-hover text-white px-3.5 py-2 rounded-lg transition">Buka Google Maps</a>
                        <a href="kontak.php#pengaduan" class="inline-block text-xs font-semibold bg-med-dark hover:bg-blue-950 text-blue-100 border border-blue-800 px-3.5 py-2 rounded-lg transition">Pengaduan</a>
                    </div>
                </div>

                <!-- Kolom 4: IKM & Transparansi -->
                <div class="lg:col-span-3 space-y-3">
                    <h4 class="text-sm font-bold text-white mb-3">Indeks Kepuasan Masyarakat</h4>
                    <div class="footer-stat-box rounded-xl p-4">
                        <div class="flex items-center justify-between text-xs text-blue-200 mb-1">
                            <span>Nilai IKM</span>
                            <span><?= e($ikmPeriod) ?></span>
                        </div>
                        <div class="flex items-end justify-between">
                            <span class="text-3xl font-extrabold text-white"><?= e($ikmScore) ?></span>
                            <span class="text-xs font-bold bg-med-blue text-white px-2.5 py-1 rounded-md"><?= e($ikmGrade) ?></span>
                        </div>
                    </div>
                    <p class="text-xs text-blue-200/80">
                        Layanan pengaduan publik terhubung dengan <a href="<?= e(setting('lapor_url', 'https://www.lapor.go.id/')) ?>" target="_blank" rel="noopener" class="text-white underline">SP4N-LAPOR!</a>.
                    </p>
                </div>
            </div>

            <!-- Bottom Bar -->
            <div class="border-t border-white/15 mt-10 pt-6 pb-14 sm:pb-6 sm:pr-44 flex flex-col sm:flex-row items-center justify-between gap-3 text-xs text-blue-200/80">
                <p>&copy; <?= date('Y') ?> <?= e($siteName) ?>. Hak Cipta Dilindungi.</p>
                <div class="flex items-center gap-5">
                    <a href="profil.php#maklumat" class="hover:text-white transition">Maklumat Pelayanan</a>
                    <a href="admin/login.php" class="hover:text-white transition">Login Admin</a>
                </div>
            </div>
        </div>
    </footer>

    <!-- Floating WhatsApp & Back to Top -->
    <div x-data="{ chatOpen: false, showTop: false }"
         @scroll.window="showTop = (window.scrollY > 360)"
         class="fixed bottom-5 right-5 z-40 flex flex-col items-end gap-3">

        <button x-show="showTop" x-cloak x-transition
                @click="window.scrollTo({ top: 0, behavior: 'smooth' })"
                aria-label="Kembali ke atas"
                class="w-10 h-10 rounded-lg bg-med-navy hover:bg-med-blue text-white shadow-lg flex items-center justify-center transition">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 15l7-7 7 7"/></svg>
        </button>

        <div x-show="chatOpen" x-cloak x-transition
             @click.outside="chatOpen = false"
             class="w-72 bg-white rounded-2xl shadow-2xl border border-med-border overflow-hidden mb-1">
            <div class="bg-med-navy text-white px-4 py-3.5">
                <p class="font-bold text-sm">Hubungi Puskesmas Sukaraja</p>
                <p class="text-xs text-blue-200">Pilih kontak WhatsApp yang dibutuhkan</p>
            </div>
            <div class="p-3 space-y-2">
                <a href="https://wa.me/<?= e($waInfo) ?>?text=Halo%20UPTD%20Puskesmas%20Sukaraja%2C%20saya%20ingin%20bertanya%20tentang%20layanan." target="_blank" rel="noopener"
                   class="flex items-center gap-3 p-2.5 rounded-xl hover:bg-med-ice transition">
                    <span class="w-9 h-9 rounded-lg bg-med-mist text-med-blue flex items-center justify-center shrink-0 font-bold text-xs">WA</span>
                    <div>
                        <p class="text-sm font-bold text-med-ink">Informasi &amp; Pendaftaran</p>
                        <p class="text-xs text-med-body">Jadwal poli, BPJS, surat sehat</p>
                    </div>
                </a>
                <a href="https://wa.me/<?= e($waUgd) ?>?text=DARURAT%20-%20Halo%20UGD%2024%20Jam%20UPTD%20Puskesmas%20Sukaraja" target="_blank" rel="noopener"
                   class="flex items-center gap-3 p-2.5 rounded-xl hover:bg-red-50 transition">
                    <span class="w-9 h-9 rounded-lg bg-red-100 text-red-600 flex items-center justify-center shrink-0 font-bold text-xs">UGD</span>
                    <div>
                        <p class="text-sm font-bold text-red-700">UGD &amp; Persalinan 24 Jam</p>
                        <p class="text-xs text-med-body">Kegawatdaruratan &amp; ambulans</p>
                    </div>
                </a>
            </div>
        </div>

        <button @click="chatOpen = !chatOpen"
                type="button"
                class="inline-flex items-center gap-2 bg-med-blue hover:bg-med-hover text-white font-bold text-sm px-4 py-3 rounded-lg shadow-xl transition">
            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M12.031 2c-5.516 0-9.969 4.453-9.969 9.969 0 1.766.469 3.484 1.344 5l-1.406 5.156 5.281-1.391a9.93 9.93 0 004.75 1.219c5.516 0 9.969-4.453 9.969-9.969S17.547 2 12.031 2zm5.813 14.125c-.25.703-1.438 1.344-2 1.422-.516.078-1.188.109-1.922-.125-.453-.141-1.031-.344-1.766-.656-3.109-1.344-5.141-4.484-5.297-4.688-.156-.203-1.266-1.688-1.266-3.219s.797-2.281 1.078-2.594c.281-.313.625-.391.828-.391.203 0 .422.016.609.016.188 0 .453-.078.703.531.266.641.891 2.188.969 2.344.078.156.125.344.016.547-.109.203-.156.344-.313.516-.156.172-.328.391-.469.531-.156.156-.328.328-.141.641.188.313.828 1.375 1.781 2.219 1.234 1.094 2.266 1.438 2.578 1.594.313.156.5.125.688-.078.188-.203.797-.938 1.016-1.25.219-.313.422-.266.719-.156.297.109 1.875.891 2.203 1.047.328.156.547.234.625.375.078.141.078.813-.172 1.516z"/></svg>
            <span class="hidden sm:inline">Hubungi Kami</span>
        </button>
    </div>

</body>
</html>
