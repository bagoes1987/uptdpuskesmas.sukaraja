<?php
require_once __DIR__ . '/../includes/helpers.php';
requireAdmin();

$adminPage = $adminPage ?? 'dashboard';
$adminTitle = $adminTitle ?? 'Dashboard Admin';
$flash = getFlash();
$newComplaintsCount = (int) db()->query("SELECT COUNT(*) FROM complaints WHERE status = 'Baru'")->fetchColumn();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($adminTitle) ?> — Admin UPTD Puskesmas Sukaraja</title>
    <link rel="icon" type="image/png" href="../assets/images/logo-puskesmas.png">
    <link rel="apple-touch-icon" href="../assets/images/logo-puskesmas.png">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: { sans: ['"Plus Jakarta Sans"', 'system-ui', 'sans-serif'] },
                    colors: {
                        pkm: { primary: '#1E7F4F', deep: '#145C39', leaf: '#34A867', mint: '#EAF6E4', soft: '#F4FBF1' }
                    }
                }
            }
        }
    </script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.14.3/dist/cdn.min.js"></script>
    <style>[x-cloak]{display:none!important;}</style>
</head>
<body class="bg-slate-50 text-slate-800 antialiased" x-data="{ sidebarOpen: false }">

<div class="min-h-screen flex">
    <!-- Sidebar Desktop & Mobile -->
    <aside :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'"
           class="fixed lg:static inset-y-0 left-0 z-40 w-64 bg-pkm-deep text-white flex flex-col transition-transform duration-200">
        <div class="p-5 border-b border-white/10 flex items-center justify-between">
            <a href="index.php" class="flex items-center gap-3">
                <?= puskesmasLogoSvg('w-10 h-10 shrink-0', '../', true) ?>
                <div class="leading-tight">
                    <span class="block font-extrabold text-sm">Admin CMS</span>
                    <span class="block text-[11px] text-emerald-200">Puskesmas Sukaraja</span>
                </div>
            </a>
            <button @click="sidebarOpen = false" class="lg:hidden text-emerald-200 hover:text-white">✕</button>
        </div>

        <nav class="flex-1 p-4 space-y-1.5 text-sm">
            <?php
            $menu = [
                'dashboard' => ['Dashboard', 'index.php'],
                'berita' => ['Berita & Pengumuman', 'berita.php'],
                'layanan' => ['Layanan & Poli', 'layanan.php'],
                'jadwal' => ['Jadwal Dokter/Nakes', 'jadwal.php'],
                'pengaduan' => ['Pengaduan Warga', 'pengaduan.php'],
                'pengaturan' => ['Pengaturan & IKM', 'pengaturan.php'],
            ];
            foreach ($menu as $key => [$label, $href]):
                $active = ($adminPage === $key);
            ?>
            <a href="<?= $href ?>"
               class="flex items-center justify-between px-4 py-2.5 rounded-xl font-semibold transition <?= $active ? 'bg-white text-pkm-deep shadow-sm' : 'text-emerald-100 hover:bg-white/10' ?>">
                <span><?= $label ?></span>
                <?php if ($key === 'pengaduan' && $newComplaintsCount > 0): ?>
                    <span class="text-[11px] font-extrabold px-2 py-0.5 rounded-full bg-red-500 text-white"><?= $newComplaintsCount ?></span>
                <?php endif; ?>
            </a>
            <?php endforeach; ?>
        </nav>

        <div class="p-4 border-t border-white/10 space-y-2 text-xs">
            <a href="../index.php" target="_blank" class="block text-center py-2.5 rounded-xl bg-white/10 hover:bg-white/20 font-semibold transition">
                Lihat Website ↗
            </a>
            <a href="logout.php" class="block text-center py-2.5 rounded-xl bg-red-600/80 hover:bg-red-600 font-semibold transition">
                Keluar (Logout)
            </a>
        </div>
    </aside>

    <!-- Backdrop Mobile -->
    <div x-show="sidebarOpen" x-cloak @click="sidebarOpen = false" class="fixed inset-0 z-30 bg-black/40 lg:hidden"></div>

    <!-- Main Content -->
    <div class="flex-1 flex flex-col min-w-0">
        <header class="bg-white border-b border-slate-200 px-4 sm:px-6 py-4 flex items-center justify-between sticky top-0 z-20">
            <div class="flex items-center gap-3">
                <button @click="sidebarOpen = true" class="lg:hidden p-2 rounded-lg bg-pkm-mint text-pkm-deep">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/></svg>
                </button>
                <h1 class="text-lg sm:text-xl font-extrabold text-pkm-deep"><?= e($adminTitle) ?></h1>
            </div>
            <div class="text-xs sm:text-sm text-slate-500 font-semibold">
                Halo, <span class="text-pkm-primary"><?= e($_SESSION['admin_name'] ?? 'Admin') ?></span>
            </div>
        </header>

        <main class="p-4 sm:p-6 lg:p-8 flex-1">
            <?php if ($flash): ?>
                <div class="mb-6 p-4 rounded-2xl text-sm font-semibold <?= $flash['type'] === 'success' ? 'bg-emerald-50 text-emerald-800 border border-emerald-200' : 'bg-red-50 text-red-700 border border-red-200' ?>">
                    <?= e($flash['message']) ?>
                </div>
            <?php endif; ?>
