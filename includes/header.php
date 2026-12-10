<?php
require_once __DIR__ . '/helpers.php';
trackVisitor();

$pageTitle = $pageTitle ?? '';
$activePage = $activePage ?? 'beranda';
$siteName = setting('site_name', 'UPTD Puskesmas Sukaraja');
$fullTitle = ($pageTitle !== '' && $pageTitle !== $siteName && $pageTitle !== 'Beranda')
    ? $pageTitle . ' — ' . $siteName
    : $siteName;
$address = setting('address', 'Jln. Raya Desa Sukaraja, Kec. Buay Madang, Kab. OKU Timur');
$mapsUrl = setting('maps_url', '#');
$phone = setting('phone', '(0735) 481-000');
$waInfo = formatPhoneWa(setting('whatsapp_info', '6281278901234'));
$waUgd = formatPhoneWa(setting('whatsapp_ugd', '6281278905678'));
$runningText = setting('running_text', '');
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($fullTitle) ?></title>
    <meta name="description" content="Website Resmi <?= e($siteName) ?>, <?= e($address) ?>. Layanan Rawat Jalan, UGD 24 Jam, Posyandu ILP, Jadwal Dokter, dan Berita Kesehatan.">
    <link rel="icon" type="image/png" href="assets/images/logo-puskesmas.png">
    <link rel="apple-touch-icon" href="assets/images/logo-puskesmas.png">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'system-ui', 'sans-serif'],
                    },
                    colors: {
                        pkm: {
                            primary: '#1E7F4F',
                            deep: '#145C39',
                            leaf: '#34A867',
                            mint: '#EAF6E4',
                            soft: '#F4FBF1',
                            slate: '#1F2937',
                            ugd: '#DC2626',
                        }
                    }
                }
            }
        }
    </script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.14.3/dist/cdn.min.js"></script>
    <link rel="stylesheet" href="assets/css/custom.css">
</head>
<body class="bg-white text-pkm-slate antialiased selection:bg-pkm-primary selection:text-white"
      x-data="{
        mobileMenu: false,
        searchOpen: false,
        searchQuery: '',
        searchResults: { posts: [], services: [], doctors: [] },
        searching: false,
        async doSearch() {
            if (this.searchQuery.trim().length < 2) {
                this.searchResults = { posts: [], services: [], doctors: [] };
                return;
            }
            this.searching = true;
            try {
                const res = await fetch('api-search.php?q=' + encodeURIComponent(this.searchQuery.trim()));
                this.searchResults = await res.json();
            } catch (err) {
                console.error(err);
            } finally {
                this.searching = false;
            }
        }
      }"
      @keydown.escape.window="searchOpen = false; mobileMenu = false">

    <!-- Top Utility Bar (Hijau Tua Gedung) -->
    <div class="bg-pkm-deep text-white text-xs border-b border-white/10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-2 flex flex-wrap items-center justify-between gap-2">
            <a href="<?= e($mapsUrl) ?>" target="_blank" rel="noopener" class="inline-flex items-center gap-1.5 text-emerald-100 hover:text-white transition truncate max-w-full sm:max-w-md lg:max-w-none">
                <svg class="w-3.5 h-3.5 shrink-0 text-emerald-300" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                <span class="truncate"><?= e($address) ?></span>
            </a>
            <div class="hidden md:flex items-center gap-4">
                <a href="tel:<?= e(preg_replace('/[^0-9+]/', '', $phone)) ?>" class="inline-flex items-center gap-1.5 text-emerald-100 hover:text-white transition">
                    <svg class="w-3.5 h-3.5 text-emerald-300" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                    <span><?= e($phone) ?></span>
                </a>
                <a href="https://wa.me/<?= e($waInfo) ?>" target="_blank" rel="noopener" class="inline-flex items-center gap-1.5 text-emerald-100 hover:text-white transition">
                    <span>WA Info</span>
                </a>
                <a href="https://wa.me/<?= e($waUgd) ?>?text=Halo%20UGD%2024%20Jam%20UPTD%20Puskesmas%20Sukaraja" target="_blank" rel="noopener" class="inline-flex items-center gap-1.5 bg-red-600/95 hover:bg-red-600 text-white font-semibold px-2.5 py-0.5 rounded-full transition">
                    <span class="w-2 h-2 rounded-full bg-white ugd-dot"></span>
                    <span>UGD 24 JAM</span>
                </a>
            </div>
        </div>
    </div>

    <!-- Main Sticky Navbar -->
    <header class="sticky top-0 z-40 bg-white/95 backdrop-blur-md border-b border-emerald-100 shadow-sm">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16 sm:h-20">
                <!-- Brand -->
                <a href="index.php" class="flex items-center gap-3 group">
                    <?= puskesmasLogoSvg('w-10 h-10 sm:w-11 sm:h-11 shrink-0 transition-transform group-hover:scale-105') ?>
                    <div class="leading-tight">
                        <span class="block text-sm sm:text-base font-extrabold text-pkm-deep tracking-tight"><?= e($siteName) ?></span>
                        <span class="block text-[11px] sm:text-xs font-medium text-emerald-700">Kec. Buay Madang · Kab. OKU Timur</span>
                    </div>
                </a>

                <!-- Desktop Navigation -->
                <nav class="hidden lg:flex items-center gap-1">
                    <?php
                    $navItems = [
                        'beranda' => ['Beranda', 'index.php'],
                        'profil' => ['Profil', 'profil.php'],
                        'layanan' => ['Layanan', 'layanan.php'],
                        'jadwal' => ['Jadwal', 'jadwal.php'],
                        'berita' => ['Berita & Info', 'berita.php'],
                        'kontak' => ['Kontak', 'kontak.php'],
                    ];
                    foreach ($navItems as $key => [$label, $href]):
                        $isActive = ($activePage === $key);
                    ?>
                        <a href="<?= $href ?>"
                           class="px-3.5 py-2 rounded-full text-sm font-semibold transition <?= $isActive ? 'bg-pkm-mint text-pkm-deep' : 'text-gray-700 hover:text-pkm-primary hover:bg-emerald-50/70' ?>">
                            <?= $label ?>
                        </a>
                    <?php endforeach; ?>
                </nav>

                <!-- Right Actions -->
                <div class="flex items-center gap-2 sm:gap-3">
                    <button @click="searchOpen = true; $nextTick(() => $refs.searchInput.focus())"
                            type="button"
                            aria-label="Cari layanan, dokter, atau berita"
                            class="p-2.5 rounded-full text-gray-600 hover:text-pkm-primary hover:bg-pkm-mint transition">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                    </button>

                    <a href="pendaftaran.php"
                       class="hidden sm:inline-flex items-center gap-2 bg-gradient-to-r from-pkm-primary to-pkm-leaf hover:from-pkm-deep hover:to-pkm-primary text-white text-sm font-bold px-5 py-2.5 rounded-full shadow-sm hover:shadow transition">
                        <span>Pendaftaran</span>
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13 7l5 5m0 0l-5 5m5-5H6"/></svg>
                    </a>

                    <!-- Mobile Menu Toggle -->
                    <button @click="mobileMenu = !mobileMenu"
                            type="button"
                            aria-label="Buka menu navigasi"
                            class="lg:hidden p-2.5 rounded-xl bg-pkm-mint text-pkm-deep hover:bg-emerald-200/70 transition">
                        <svg x-show="!mobileMenu" class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/></svg>
                        <svg x-show="mobileMenu" x-cloak class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>
            </div>
        </div>

        <!-- Mobile Drawer -->
        <div x-show="mobileMenu" x-cloak x-transition
             class="lg:hidden border-t border-emerald-100 bg-white shadow-xl">
            <div class="px-4 pt-3 pb-5 space-y-1.5">
                <?php foreach ($navItems as $key => [$label, $href]): $isActive = ($activePage === $key); ?>
                    <a href="<?= $href ?>"
                       class="block px-4 py-3 rounded-xl text-sm font-semibold <?= $isActive ? 'bg-pkm-mint text-pkm-deep' : 'text-gray-700 hover:bg-emerald-50' ?>">
                        <?= $label ?>
                    </a>
                <?php endforeach; ?>
                <div class="pt-3 grid grid-cols-2 gap-2">
                    <a href="pendaftaran.php" class="text-center bg-pkm-primary text-white text-sm font-bold py-3 rounded-xl shadow-sm">
                        Pendaftaran
                    </a>
                    <a href="https://wa.me/<?= e($waUgd) ?>?text=Halo%20UGD%2024%20Jam%20UPTD%20Puskesmas%20Sukaraja" target="_blank" rel="noopener"
                       class="text-center bg-red-600 text-white text-sm font-bold py-3 rounded-xl shadow-sm">
                        UGD 24 Jam
                    </a>
                </div>
            </div>
        </div>
    </header>

    <!-- Running Text Marquee -->
    <?php if ($runningText !== ''): ?>
    <div class="bg-gradient-to-r from-pkm-deep via-pkm-primary to-pkm-deep text-white text-xs sm:text-sm py-2 overflow-hidden border-b border-emerald-800/40">
        <div class="marquee-track">
            <span class="px-8 font-medium tracking-wide"><?= e($runningText) ?></span>
            <span class="px-8 font-medium tracking-wide"><?= e($runningText) ?></span>
        </div>
    </div>
    <?php endif; ?>

    <!-- Global Search Modal (Command Palette style ala RS Persahabatan) -->
    <div x-show="searchOpen" x-cloak x-transition.opacity
         class="fixed inset-0 z-50 bg-slate-900/60 backdrop-blur-sm flex items-start justify-center pt-16 sm:pt-24 px-4"
         @click.self="searchOpen = false">
        <div class="bg-white w-full max-w-2xl rounded-3xl shadow-2xl overflow-hidden border border-emerald-100">
            <div class="flex items-center gap-3 px-5 py-4 border-b border-gray-100">
                <svg class="w-5 h-5 text-pkm-primary shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                <input x-ref="searchInput"
                       x-model="searchQuery"
                       @input.debounce.250ms="doSearch()"
                       type="text"
                       placeholder="Cari dokter, poli layanan, atau berita kesehatan..."
                       class="w-full text-sm sm:text-base focus:outline-none text-gray-800 placeholder-gray-400">
                <button @click="searchOpen = false" class="text-xs font-semibold text-gray-400 hover:text-gray-600 px-2 py-1 rounded-lg bg-gray-100">ESC</button>
            </div>
            <div class="max-h-[60vh] overflow-y-auto p-5 space-y-5">
                <template x-if="searchQuery.trim().length < 2">
                    <div class="text-center py-6 text-sm text-gray-500">
                        Ketik minimal 2 huruf untuk mencari <strong>dokter</strong>, <strong>layanan poli</strong>, atau <strong>berita</strong>.
                    </div>
                </template>
                <template x-if="searching">
                    <div class="text-center py-6 text-sm text-pkm-primary font-medium">Mencari...</div>
                </template>
                <template x-if="!searching && searchQuery.trim().length >= 2">
                    <div class="space-y-4">
                        <template x-if="searchResults.services.length > 0">
                            <div>
                                <p class="text-xs font-bold uppercase tracking-wider text-pkm-primary mb-2">Layanan & Poli</p>
                                <div class="space-y-1.5">
                                    <template x-for="item in searchResults.services" :key="'s'+item.id">
                                        <a href="layanan.php" class="block p-3 rounded-xl hover:bg-pkm-mint transition">
                                            <div class="font-semibold text-sm text-gray-900" x-text="item.name"></div>
                                            <div class="text-xs text-gray-500" x-text="item.schedule"></div>
                                        </a>
                                    </template>
                                </div>
                            </div>
                        </template>
                        <template x-if="searchResults.doctors.length > 0">
                            <div>
                                <p class="text-xs font-bold uppercase tracking-wider text-pkm-primary mb-2">Dokter & Tenaga Kesehatan</p>
                                <div class="space-y-1.5">
                                    <template x-for="item in searchResults.doctors" :key="'d'+item.id">
                                        <a href="jadwal.php" class="block p-3 rounded-xl hover:bg-pkm-mint transition">
                                            <div class="font-semibold text-sm text-gray-900" x-text="item.name"></div>
                                            <div class="text-xs text-gray-500" x-text="item.poli + ' • ' + item.schedule_days + ' (' + item.schedule_hours + ')'"></div>
                                        </a>
                                    </template>
                                </div>
                            </div>
                        </template>
                        <template x-if="searchResults.posts.length > 0">
                            <div>
                                <p class="text-xs font-bold uppercase tracking-wider text-pkm-primary mb-2">Berita & Edukasi</p>
                                <div class="space-y-1.5">
                                    <template x-for="item in searchResults.posts" :key="'p'+item.id">
                                        <a :href="'berita-detail.php?slug=' + item.slug" class="block p-3 rounded-xl hover:bg-pkm-mint transition">
                                            <div class="font-semibold text-sm text-gray-900" x-text="item.title"></div>
                                            <div class="text-xs text-gray-500" x-text="item.category"></div>
                                        </a>
                                    </template>
                                </div>
                            </div>
                        </template>
                        <template x-if="searchResults.services.length === 0 && searchResults.doctors.length === 0 && searchResults.posts.length === 0">
                            <div class="text-center py-6 text-sm text-gray-500">
                                Tidak ditemukan hasil untuk "<span class="font-semibold" x-text="searchQuery"></span>".
                            </div>
                        </template>
                    </div>
                </template>
            </div>
        </div>
    </div>
