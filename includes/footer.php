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
$visitorToday = number_format((int) setting('visitor_today', '48'), 0, ',', '.');
$visitorTotal = number_format((int) setting('visitor_total', '12480'), 0, ',', '.');
?>

    <!-- Footer (Deep Forest Green ala RS Persahabatan) -->
    <footer class="bg-gradient-to-br from-pkm-deep via-[#124F31] to-[#0D3B24] text-emerald-50 mt-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-14 pb-10">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-12 gap-8 lg:gap-10">

                <!-- Kolom 1: Identitas -->
                <div class="lg:col-span-4 space-y-4">
                    <div class="flex items-center gap-3">
                        <?= puskesmasLogoSvg('w-12 h-12 shrink-0', '', true) ?>
                        <div>
                            <h3 class="text-lg font-extrabold text-white"><?= e($siteName) ?></h3>
                            <p class="text-xs text-emerald-200">Dinas Kesehatan Kabupaten OKU Timur</p>
                        </div>
                    </div>
                    <p class="text-sm text-emerald-100/90 leading-relaxed">
                        <?= e($address) ?>
                    </p>
                    <div class="inline-flex items-center gap-2 bg-red-600/90 text-white text-xs font-bold px-3.5 py-1.5 rounded-full">
                        <span class="w-2 h-2 rounded-full bg-white ugd-dot"></span>
                        <span>UGD & Persalinan Buka 24 Jam</span>
                    </div>
                    <div class="flex items-center gap-2.5 pt-2">
                        <a href="<?= e(setting('facebook_url', '#')) ?>" target="_blank" rel="noopener" aria-label="Facebook" class="w-9 h-9 rounded-full bg-white/10 hover:bg-pkm-leaf flex items-center justify-center transition">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M14 13.5h2.5l1-4H14v-2c0-1.03 0-2 2-2h1.5V2.14c-.326-.043-1.557-.14-2.857-.14C11.928 2 10 3.657 10 6.7v2.8H7v4h3V22h4v-8.5z"/></svg>
                        </a>
                        <a href="<?= e(setting('instagram_url', '#')) ?>" target="_blank" rel="noopener" aria-label="Instagram" class="w-9 h-9 rounded-full bg-white/10 hover:bg-pkm-leaf flex items-center justify-center transition">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/></svg>
                        </a>
                        <a href="<?= e(setting('youtube_url', '#')) ?>" target="_blank" rel="noopener" aria-label="YouTube" class="w-9 h-9 rounded-full bg-white/10 hover:bg-pkm-leaf flex items-center justify-center transition">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M23.498 6.186a3.016 3.016 0 00-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 00.502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 002.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 002.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z"/></svg>
                        </a>
                    </div>
                </div>

                <!-- Kolom 2: Tautan Cepat -->
                <div class="lg:col-span-2">
                    <h4 class="text-sm font-bold uppercase tracking-wider text-emerald-300 mb-4">Tautan Cepat</h4>
                    <ul class="space-y-2.5 text-sm text-emerald-100/90">
                        <li><a href="profil.php" class="hover:text-white transition">Profil & Visi Misi</a></li>
                        <li><a href="layanan.php" class="hover:text-white transition">Layanan & Klaster ILP</a></li>
                        <li><a href="jadwal.php" class="hover:text-white transition">Jadwal Dokter & Nakes</a></li>
                        <li><a href="berita.php" class="hover:text-white transition">Berita & Pengumuman</a></li>
                        <li><a href="pendaftaran.php" class="hover:text-white transition">Panduan Pendaftaran</a></li>
                        <li><a href="kontak.php" class="hover:text-white transition">Pengaduan & Kontak</a></li>
                    </ul>
                </div>

                <!-- Kolom 3: Kontak -->
                <div class="lg:col-span-3 space-y-3">
                    <h4 class="text-sm font-bold uppercase tracking-wider text-emerald-300 mb-4">Hubungi Kami</h4>
                    <div class="text-sm space-y-2 text-emerald-100/90">
                        <p><span class="text-emerald-300 font-semibold">Telepon:</span> <?= e($phone) ?></p>
                        <p><span class="text-emerald-300 font-semibold">Email:</span> <?= e($email) ?></p>
                        <p><span class="text-emerald-300 font-semibold">Darurat Medis:</span> UGD 24 Jam / PSC 119</p>
                    </div>
                    <div class="pt-2 text-xs text-emerald-200/90 space-y-1">
                        <p><?= e(setting('hours_weekday')) ?></p>
                        <p><?= e(setting('hours_friday')) ?></p>
                        <p><?= e(setting('hours_saturday')) ?></p>
                    </div>
                </div>

                <!-- Kolom 4: Kartu IKM & Statistik Pengunjung (Glassmorphism ala RS Persahabatan) -->
                <div class="lg:col-span-3 space-y-3">
                    <div class="glass-card rounded-2xl p-4">
                        <div class="flex items-center justify-between text-xs text-emerald-200 mb-1">
                            <span>Survei Kepuasan Masyarakat</span>
                            <span><?= e($ikmPeriod) ?></span>
                        </div>
                        <div class="flex items-end justify-between">
                            <span class="text-3xl font-extrabold text-white"><?= e($ikmScore) ?></span>
                            <span class="text-xs font-bold bg-pkm-leaf text-white px-2.5 py-1 rounded-full"><?= e($ikmGrade) ?></span>
                        </div>
                    </div>
                    <div class="grid grid-cols-2 gap-3">
                        <div class="glass-card rounded-2xl p-3">
                            <span class="block text-[11px] text-emerald-200">Kunjungan Hari Ini</span>
                            <span class="block text-lg font-extrabold text-white mt-0.5"><?= $visitorToday ?></span>
                        </div>
                        <div class="glass-card rounded-2xl p-3">
                            <span class="block text-[11px] text-emerald-200">Total Pengunjung</span>
                            <span class="block text-lg font-extrabold text-white mt-0.5"><?= $visitorTotal ?></span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Bottom Bar -->
            <div class="border-t border-white/15 mt-10 pt-6 pb-14 sm:pb-8 sm:pr-44 flex flex-col sm:flex-row items-center justify-between gap-3 text-xs text-emerald-200/80">
                <p>&copy; <?= date('Y') ?> <?= e($siteName) ?> · Kec. Buay Madang, Kab. OKU Timur. All Rights Reserved.</p>
                <div class="flex items-center gap-4">
                    <a href="profil.php#maklumat" class="hover:text-white transition">Maklumat Pelayanan</a>
                    <a href="admin/login.php" class="hover:text-white transition">Login Admin</a>
                </div>
            </div>
        </div>
    </footer>

    <!-- Floating Action Buttons (Multi-Contact WhatsApp + Back to Top ala RS Persahabatan) -->
    <div x-data="{ chatOpen: false, showTop: false }"
         @scroll.window="showTop = (window.scrollY > 360)"
         class="fixed bottom-5 right-5 z-40 flex flex-col items-end gap-3">

        <!-- Back to Top -->
        <button x-show="showTop" x-cloak x-transition
                @click="window.scrollTo({ top: 0, behavior: 'smooth' })"
                aria-label="Kembali ke atas"
                class="w-11 h-11 rounded-full bg-pkm-deep hover:bg-pkm-primary text-white shadow-lg flex items-center justify-center transition">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 15l7-7 7 7"/></svg>
        </button>

        <!-- Popup Kartu Kontak WA -->
        <div x-show="chatOpen" x-cloak x-transition
             @click.outside="chatOpen = false"
             class="w-72 bg-white rounded-2xl shadow-2xl border border-emerald-100 overflow-hidden mb-1">
            <div class="bg-gradient-to-r from-pkm-deep to-pkm-primary text-white px-4 py-3.5">
                <p class="font-bold text-sm">Hubungi Puskesmas Sukaraja</p>
                <p class="text-xs text-emerald-100">Pilih layanan WhatsApp yang dibutuhkan</p>
            </div>
            <div class="p-3 space-y-2">
                <a href="https://wa.me/<?= e($waInfo) ?>?text=Halo%20UPTD%20Puskesmas%20Sukaraja%2C%20saya%20ingin%20bertanya%20tentang%20layanan%20dan%20pendaftaran." target="_blank" rel="noopener"
                   class="flex items-center gap-3 p-2.5 rounded-xl hover:bg-pkm-mint transition">
                    <span class="w-9 h-9 rounded-full bg-emerald-100 text-pkm-primary flex items-center justify-center shrink-0 font-bold text-sm">WA</span>
                    <div>
                        <p class="text-sm font-bold text-gray-800">Informasi & Pendaftaran</p>
                        <p class="text-xs text-gray-500">Jadwal poli, BPJS, surat sehat</p>
                    </div>
                </a>
                <a href="https://wa.me/<?= e($waUgd) ?>?text=DARURAT%20-%20Halo%20UGD%2024%20Jam%20UPTD%20Puskesmas%20Sukaraja" target="_blank" rel="noopener"
                   class="flex items-center gap-3 p-2.5 rounded-xl hover:bg-red-50 transition">
                    <span class="w-9 h-9 rounded-full bg-red-100 text-red-600 flex items-center justify-center shrink-0 font-bold text-xs">UGD</span>
                    <div>
                        <p class="text-sm font-bold text-red-700">UGD & Persalinan 24 Jam</p>
                        <p class="text-xs text-gray-500">Kegawatdaruratan & ambulans</p>
                    </div>
                </a>
                <a href="kontak.php#pengaduan"
                   class="flex items-center gap-3 p-2.5 rounded-xl hover:bg-pkm-mint transition">
                    <span class="w-9 h-9 rounded-full bg-amber-100 text-amber-700 flex items-center justify-center shrink-0 font-bold text-xs">IKM</span>
                    <div>
                        <p class="text-sm font-bold text-gray-800">Pengaduan & Saran</p>
                        <p class="text-xs text-gray-500">Kirim masukan layanan</p>
                    </div>
                </a>
            </div>
        </div>

        <!-- Tombol WA Utama -->
        <button @click="chatOpen = !chatOpen"
                type="button"
                class="inline-flex items-center gap-2 bg-gradient-to-r from-pkm-primary to-pkm-leaf hover:from-pkm-deep hover:to-pkm-primary text-white font-bold text-sm px-4 py-3 rounded-full shadow-xl transition">
            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M12.031 2c-5.516 0-9.969 4.453-9.969 9.969 0 1.766.469 3.484 1.344 5l-1.406 5.156 5.281-1.391a9.93 9.93 0 004.75 1.219c5.516 0 9.969-4.453 9.969-9.969S17.547 2 12.031 2zm5.813 14.125c-.25.703-1.438 1.344-2 1.422-.516.078-1.188.109-1.922-.125-.453-.141-1.031-.344-1.766-.656-3.109-1.344-5.141-4.484-5.297-4.688-.156-.203-1.266-1.688-1.266-3.219s.797-2.281 1.078-2.594c.281-.313.625-.391.828-.391.203 0 .422.016.609.016.188 0 .453-.078.703.531.266.641.891 2.188.969 2.344.078.156.125.344.016.547-.109.203-.156.344-.313.516-.156.172-.328.391-.469.531-.156.156-.328.328-.141.641.188.313.828 1.375 1.781 2.219 1.234 1.094 2.266 1.438 2.578 1.594.313.156.5.125.688-.078.188-.203.797-.938 1.016-1.25.219-.313.422-.266.719-.156.297.109 1.875.891 2.203 1.047.328.156.547.234.625.375.078.141.078.813-.172 1.516z"/></svg>
            <span class="hidden sm:inline">Hubungi Kami</span>
        </button>
    </div>

</body>
</html>
