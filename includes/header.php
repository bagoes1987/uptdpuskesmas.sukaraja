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
$scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
$host = $_SERVER['HTTP_HOST'] ?? 'uptdpuskesmassukaraja.bgstech.my.id';
$baseOrigin = $scheme . '://' . $host;
$ogTitle = $ogTitle ?? $fullTitle;
$ogDescription = $ogDescription ?? ('Website Resmi ' . $siteName . ', ' . $address . '. Layanan Rawat Jalan, UGD 24 Jam, Posyandu ILP, Jadwal Dokter, dan Berita Kesehatan.');
$ogImagePath = $ogImage ?? 'assets/images/gedung-puskesmas.jpg';
$ogImageUrl = str_starts_with($ogImagePath, 'http') ? $ogImagePath : ($baseOrigin . '/' . ltrim($ogImagePath, '/'));
$ogUrl = $baseOrigin . ($_SERVER['REQUEST_URI'] ?? '/');
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($fullTitle) ?></title>
    <meta name="description" content="<?= e($ogDescription) ?>">
    <link rel="icon" type="image/png" href="assets/images/logo-puskesmas.png">
    <link rel="shortcut icon" type="image/png" href="assets/images/logo-puskesmas.png">
    <link rel="apple-touch-icon" href="assets/images/logo-puskesmas.png">

    <!-- Open Graph / WhatsApp / Facebook Preview -->
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="<?= e($siteName) ?>">
    <meta property="og:title" content="<?= e($ogTitle) ?>">
    <meta property="og:description" content="<?= e($ogDescription) ?>">
    <meta property="og:image" content="<?= e($ogImageUrl) ?>">
    <meta property="og:image:secure_url" content="<?= e($ogImageUrl) ?>">
    <meta property="og:image:type" content="image/jpeg">
    <meta property="og:image:width" content="1200">
    <meta property="og:image:height" content="630">
    <meta property="og:url" content="<?= e($ogUrl) ?>">

    <!-- Twitter / X Preview -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="<?= e($ogTitle) ?>">
    <meta name="twitter:description" content="<?= e($ogDescription) ?>">
    <meta name="twitter:image" content="<?= e($ogImageUrl) ?>">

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
                        med: {
                            navy: '#0B2C5D',
                            dark: '#071E42',
                            blue: '#1D63D8',
                            hover: '#154EB0',
                            ice: '#F4F8FE',
                            mist: '#E6F0FC',
                            border: '#E2ECF8',
                            ink: '#0F2544',
                            body: '#475569',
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
<body class="bg-white text-med-ink antialiased selection:bg-med-blue selection:text-white"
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

    <!-- Top Utility Bar (Deep Navy ala MediLife) -->
    <div class="bg-med-navy text-blue-100 text-xs">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-2 flex flex-wrap items-center justify-between gap-2">
            <a href="<?= e($mapsUrl) ?>" target="_blank" rel="noopener" class="inline-flex items-center gap-1.5 hover:text-white transition truncate max-w-full sm:max-w-md lg:max-w-none">
                <svg class="w-3.5 h-3.5 shrink-0 text-blue-300" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/></svg>
                <span class="truncate">Kesehatan Anda, Prioritas Kami — <?= e($address) ?></span>
            </a>
            <div class="hidden md:flex items-center gap-5">
                <a href="https://wa.me/<?= e($waUgd) ?>?text=DARURAT%20-%20Halo%20UGD%2024%20Jam%20UPTD%20Puskesmas%20Sukaraja" target="_blank" rel="noopener" class="inline-flex items-center gap-1.5 text-white font-semibold hover:text-blue-200 transition">
                    <span>UGD 24 Jam</span>
                </a>
                <a href="tel:<?= e(preg_replace('/[^0-9+]/', '', $phone)) ?>" class="inline-flex items-center gap-1.5 text-white font-semibold hover:text-blue-200 transition">
                    <svg class="w-3.5 h-3.5 text-blue-300" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                    <span><?= e($phone) ?></span>
                </a>
            </div>
        </div>
    </div>

    <!-- Main Sticky Navbar (Clean White ala MediLife) -->
    <header class="sticky top-0 z-40 bg-white border-b border-med-border">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16 sm:h-[74px]">
                <!-- Brand -->
                <a href="index.php" class="flex items-center gap-3 group">
                    <?= puskesmasLogoSvg('w-10 h-10 shrink-0') ?>
                    <div class="leading-tight">
                        <span class="block text-sm sm:text-base font-extrabold text-med-navy tracking-tight"><?= e($siteName) ?></span>
                        <span class="block text-[11px] font-medium text-med-body">Kec. Buay Madang, OKU Timur</span>
                    </div>
                </a>

                <!-- Desktop Navigation -->
                <nav class="hidden lg:flex items-center gap-1">
                    <?php
                    $navItems = [
                        'beranda' => ['Beranda', 'index.php'],
                        'profil' => ['Profil', 'profil.php'],
                        'layanan' => ['Layanan', 'layanan.php'],
                        'jadwal' => ['Jadwal Dokter', 'jadwal.php'],
                        'berita' => ['Berita & Info', 'berita.php'],
                        'kontak' => ['Kontak', 'kontak.php'],
                    ];
                    foreach ($navItems as $key => [$label, $href]):
                        $isActive = ($activePage === $key);
                    ?>
                        <a href="<?= $href ?>"
                           class="px-3.5 py-2 text-sm font-semibold transition border-b-2 <?= $isActive ? 'text-med-blue border-med-blue' : 'text-med-body border-transparent hover:text-med-navy' ?>">
                            <?= $label ?>
                        </a>
                    <?php endforeach; ?>
                </nav>

                <!-- Right Actions -->
                <div class="flex items-center gap-2.5">
                    <button @click="searchOpen = true; $nextTick(() => $refs.searchInput.focus())"
                            type="button"
                            aria-label="Cari dokter, layanan, atau berita"
                            class="p-2.5 rounded-lg text-med-body hover:text-med-blue hover:bg-med-ice transition">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                    </button>

                    <a href="pendaftaran.php"
                       class="hidden sm:inline-flex items-center justify-center bg-med-blue hover:bg-med-hover text-white text-sm font-bold px-5 py-2.5 rounded-lg shadow-sm transition">
                        Pendaftaran
                    </a>

                    <button @click="mobileMenu = !mobileMenu"
                            type="button"
                            aria-label="Buka menu navigasi"
                            class="lg:hidden p-2.5 rounded-lg bg-med-ice text-med-navy hover:bg-med-mist transition">
                        <svg x-show="!mobileMenu" class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/></svg>
                        <svg x-show="mobileMenu" x-cloak class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>
            </div>
        </div>

        <!-- Mobile Drawer -->
        <div x-show="mobileMenu" x-cloak x-transition
             class="lg:hidden border-t border-med-border bg-white shadow-lg">
            <div class="px-4 pt-3 pb-5 space-y-1">
                <?php foreach ($navItems as $key => [$label, $href]): $isActive = ($activePage === $key); ?>
                    <a href="<?= $href ?>"
                       class="block px-4 py-2.5 rounded-lg text-sm font-semibold <?= $isActive ? 'bg-med-ice text-med-blue' : 'text-med-body hover:bg-med-ice' ?>">
                        <?= $label ?>
                    </a>
                <?php endforeach; ?>
                <div class="pt-3 grid grid-cols-2 gap-2">
                    <a href="pendaftaran.php" class="text-center bg-med-blue text-white text-sm font-bold py-2.5 rounded-lg">Pendaftaran</a>
                    <a href="https://wa.me/<?= e($waUgd) ?>?text=DARURAT%20-%20Halo%20UGD%2024%20Jam%20UPTD%20Puskesmas%20Sukaraja" target="_blank" rel="noopener"
                       class="text-center bg-red-600 text-white text-sm font-bold py-2.5 rounded-lg">UGD 24 Jam</a>
                </div>
            </div>
        </div>
    </header>

    <!-- Global Search Modal -->
    <div x-show="searchOpen" x-cloak x-transition.opacity
         class="fixed inset-0 z-50 bg-slate-900/50 flex items-start justify-center pt-16 sm:pt-24 px-4"
         @click.self="searchOpen = false">
        <div class="bg-white w-full max-w-2xl rounded-2xl shadow-2xl overflow-hidden border border-med-border">
            <div class="flex items-center gap-3 px-5 py-4 border-b border-med-border">
                <svg class="w-5 h-5 text-med-blue shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                <input x-ref="searchInput"
                       x-model="searchQuery"
                       @input.debounce.250ms="doSearch()"
                       type="text"
                       placeholder="Cari dokter, poli layanan, atau berita kesehatan..."
                       class="w-full text-sm sm:text-base focus:outline-none text-med-ink placeholder-slate-400">
                <button @click="searchOpen = false" class="text-xs font-semibold text-slate-500 hover:text-slate-700 px-2 py-1 rounded bg-slate-100">ESC</button>
            </div>
            <div class="max-h-[60vh] overflow-y-auto p-5 space-y-5">
                <template x-if="searchQuery.trim().length < 2">
                    <div class="text-center py-6 text-sm text-med-body">
                        Ketik minimal 2 huruf untuk mencari <strong>dokter</strong>, <strong>layanan poli</strong>, atau <strong>berita</strong>.
                    </div>
                </template>
                <template x-if="searching">
                    <div class="text-center py-6 text-sm text-med-blue font-medium">Mencari...</div>
                </template>
                <template x-if="!searching && searchQuery.trim().length >= 2">
                    <div class="space-y-4">
                        <template x-if="searchResults.services.length > 0">
                            <div>
                                <p class="text-xs font-bold text-med-blue mb-2">Layanan &amp; Poli</p>
                                <div class="space-y-1.5">
                                    <template x-for="item in searchResults.services" :key="'s'+item.id">
                                        <a href="layanan.php" class="block p-3 rounded-xl hover:bg-med-ice transition">
                                            <div class="font-semibold text-sm text-med-ink" x-text="item.name"></div>
                                            <div class="text-xs text-med-body" x-text="item.schedule"></div>
                                        </a>
                                    </template>
                                </div>
                            </div>
                        </template>
                        <template x-if="searchResults.doctors.length > 0">
                            <div>
                                <p class="text-xs font-bold text-med-blue mb-2">Dokter &amp; Tenaga Kesehatan</p>
                                <div class="space-y-1.5">
                                    <template x-for="item in searchResults.doctors" :key="'d'+item.id">
                                        <a href="jadwal.php" class="block p-3 rounded-xl hover:bg-med-ice transition">
                                            <div class="font-semibold text-sm text-med-ink" x-text="item.name"></div>
                                            <div class="text-xs text-med-body" x-text="item.poli + ' — ' + item.schedule_days + ' (' + item.schedule_hours + ')'"></div>
                                        </a>
                                    </template>
                                </div>
                            </div>
                        </template>
                        <template x-if="searchResults.posts.length > 0">
                            <div>
                                <p class="text-xs font-bold text-med-blue mb-2">Berita &amp; Edukasi</p>
                                <div class="space-y-1.5">
                                    <template x-for="item in searchResults.posts" :key="'p'+item.id">
                                        <a :href="'berita-detail.php?slug=' + item.slug" class="block p-3 rounded-xl hover:bg-med-ice transition">
                                            <div class="font-semibold text-sm text-med-ink" x-text="item.title"></div>
                                            <div class="text-xs text-med-body" x-text="item.category"></div>
                                        </a>
                                    </template>
                                </div>
                            </div>
                        </template>
                        <template x-if="searchResults.services.length === 0 && searchResults.doctors.length === 0 && searchResults.posts.length === 0">
                            <div class="text-center py-6 text-sm text-med-body">
                                Tidak ditemukan hasil untuk "<span class="font-semibold" x-text="searchQuery"></span>".
                            </div>
                        </template>
                    </div>
                </template>
            </div>
        </div>
    </div>
