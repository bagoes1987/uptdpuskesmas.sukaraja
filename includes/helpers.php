<?php
require_once __DIR__ . '/../config/database.php';

function e(?string $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function getAllSettings(): array
{
    static $cache = null;
    if ($cache !== null) {
        return $cache;
    }
    $stmt = db()->query("SELECT setting_key, setting_value FROM settings");
    $cache = [];
    foreach ($stmt->fetchAll() as $row) {
        $cache[$row['setting_key']] = $row['setting_value'];
    }
    return $cache;
}

function setting(string $key, string $default = ''): string
{
    $all = getAllSettings();
    return $all[$key] ?? $default;
}

function updateSetting(string $key, string $value): void
{
    $pdo = db();
    if (DB_DRIVER === 'mysql') {
        $stmt = $pdo->prepare("INSERT INTO settings (setting_key, setting_value) VALUES (?, ?) ON DUPLICATE KEY UPDATE setting_value = VALUES(setting_value)");
    } else {
        $stmt = $pdo->prepare("INSERT OR REPLACE INTO settings (setting_key, setting_value) VALUES (?, ?)");
    }
    $stmt->execute([$key, $value]);
}

function trackVisitor(): void
{
    if (!empty($_SESSION['visitor_counted'])) {
        return;
    }
    $_SESSION['visitor_counted'] = true;

    $today = date('Y-m-d');
    $savedDate = setting('visitor_date', $today);
    $total = (int) setting('visitor_total', '12480') + 1;
    $todayCount = ($savedDate === $today) ? ((int) setting('visitor_today', '48') + 1) : 1;

    updateSetting('visitor_total', (string) $total);
    updateSetting('visitor_today', (string) $todayCount);
    updateSetting('visitor_date', $today);
}

function csrfToken(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function verifyCsrf(?string $token): bool
{
    return isset($_SESSION['csrf_token']) && is_string($token) && hash_equals($_SESSION['csrf_token'], $token);
}

function setFlash(string $type, string $message): void
{
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}

function getFlash(): ?array
{
    if (!isset($_SESSION['flash'])) {
        return null;
    }
    $flash = $_SESSION['flash'];
    unset($_SESSION['flash']);
    return $flash;
}

function isAdminLoggedIn(): bool
{
    return !empty($_SESSION['admin_user_id']);
}

function requireAdmin(): void
{
    if (!isAdminLoggedIn()) {
        header('Location: login.php');
        exit;
    }
}

function slugify(string $text): string
{
    $text = strtolower(trim($text));
    $text = preg_replace('/[^a-z0-9]+/', '-', $text);
    $text = trim((string) $text, '-');
    return $text !== '' ? $text : 'artikel-' . time();
}

function formatDateIndo(?string $dateStr): string
{
    if (!$dateStr) {
        return '-';
    }
    $ts = strtotime($dateStr);
    if (!$ts) {
        return $dateStr;
    }
    $bulan = [
        1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
        'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
    ];
    return date('d', $ts) . ' ' . $bulan[(int) date('n', $ts)] . ' ' . date('Y', $ts);
}

function formatPhoneWa(string $phone): string
{
    $digits = preg_replace('/[^0-9]/', '', $phone);
    if (str_starts_with($digits, '0')) {
        $digits = '62' . substr($digits, 1);
    }
    return $digits;
}

function handleImageUpload(array $file, string $prefix = 'img'): ?string
{
    if (empty($file['name']) || ($file['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
        return null;
    }
    if (($file['error'] ?? UPLOAD_ERR_OK) !== UPLOAD_ERR_OK) {
        throw new RuntimeException('Gagal mengunggah gambar (kode error: ' . $file['error'] . ').');
    }
    if (($file['size'] ?? 0) > MAX_UPLOAD_SIZE) {
        throw new RuntimeException('Ukuran gambar maksimal 3 MB.');
    }

    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    $allowedExt = ['jpg', 'jpeg', 'png', 'webp'];
    if (!in_array($ext, $allowedExt, true)) {
        throw new RuntimeException('Format gambar harus JPG, PNG, atau WEBP.');
    }

    if (function_exists('finfo_open')) {
        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mime = finfo_file($finfo, $file['tmp_name']);
        finfo_close($finfo);
        $allowedMime = ['image/jpeg', 'image/png', 'image/webp'];
        if (!in_array($mime, $allowedMime, true)) {
            throw new RuntimeException('File yang diunggah bukan gambar yang valid.');
        }
    }

    if (!is_dir(UPLOAD_DIR)) {
        mkdir(UPLOAD_DIR, 0755, true);
    }

    $filename = $prefix . '_' . date('Ymd_His') . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
    $destination = UPLOAD_DIR . $filename;

    if (!move_uploaded_file($file['tmp_name'], $destination)) {
        throw new RuntimeException('Gagal menyimpan gambar ke folder uploads.');
    }

    return UPLOAD_URL . $filename;
}

function categoryBadgeClass(string $category): string
{
    return match ($category) {
        'Pengumuman' => 'bg-amber-100 text-amber-800 border-amber-200',
        'Edukasi' => 'bg-sky-100 text-sky-800 border-sky-200',
        default => 'bg-emerald-100 text-emerald-800 border-emerald-200',
    };
}

/**
 * Logo resmi UPTD Puskesmas Sukaraja (assets/images/logo-puskesmas.png).
 */
function puskesmasLogoSvg(string $class = 'w-10 h-10', string $basePath = '', bool $onDark = false): string
{
    $src = e($basePath . 'assets/images/logo-puskesmas.png');
    $imgClass = trim($class . ' object-contain' . ($onDark ? ' bg-white rounded-xl p-1 shadow-sm' : ''));
    return '<img src="' . $src . '" alt="Logo UPTD Puskesmas Sukaraja" class="' . e($imgClass) . '">';
}

function serviceIconSvg(string $icon, string $class = 'w-6 h-6'): string
{
    $c = e($class);
    return match ($icon) {
        'ambulance' => '<svg class="' . $c . '" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 16V8a2 2 0 012-2h9v10m-11 0h2m12 0h2a1 1 0 001-1v-3.5a2 2 0 00-.59-1.41l-2.5-2.5A2 2 0 0016.5 7H14m-5 2v4m-2-2h4m-4 5a2 2 0 11-4 0 2 2 0 014 0zm12 0a2 2 0 11-4 0 2 2 0 014 0z"/></svg>',
        'heart' => '<svg class="' . $c . '" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/></svg>',
        'baby' => '<svg class="' . $c . '" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"/><path stroke-linecap="round" stroke-linejoin="round" d="M9 10h.01M15 10h.01M9.5 15a3.5 3.5 0 005 0M12 3c-1.5 1.5-1.5 3 0 4"/></svg>',
        'tooth' => '<svg class="' . $c . '" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M7 4c-2 0-3.5 2-3.5 5 0 3 1.5 5 2 8 .4 2.2 1.2 3 2 3s1.5-1.5 2.5-4c.5-1.2 1.5-1.2 2 0 1 2.5 1.7 4 2.5 4s1.6-.8 2-3c.5-3 2-5 2-8 0-3-1.5-5-3.5-5-1.5 0-2.8.8-3.5 1.5C10.8 4.8 8.5 4 7 4z"/></svg>',
        'users' => '<svg class="' . $c . '" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>',
        'flask' => '<svg class="' . $c . '" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 3h6m-5 0v5.172a2 2 0 01-.586 1.414l-4.243 4.243A3 3 0 007.293 19h9.414a3 3 0 002.122-5.171l-4.243-4.243A2 2 0 0114 8.172V3"/></svg>',
        'pill' => '<svg class="' . $c . '" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 20.5l10-10a4.95 4.95 0 10-7-7l-10 10a4.95 4.95 0 107 7zm-2-9l5 5"/></svg>',
        default => '<svg class="' . $c . '" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 6.5v4a5.5 5.5 0 0011 0v-4M7 3v3.5M13 3v3.5M10 16v2a3 3 0 006 0v-2m0 0a2 2 0 104 0 2 2 0 00-4 0z"/></svg>',
    };
}
