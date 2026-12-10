<?php
require_once __DIR__ . '/../includes/helpers.php';

if (isAdminLoggedIn()) {
    header('Location: index.php');
    exit;
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCsrf($_POST['csrf_token'] ?? null)) {
        $error = 'Token keamanan tidak valid. Silakan coba lagi.';
    } else {
        $username = trim((string) ($_POST['username'] ?? ''));
        $password = (string) ($_POST['password'] ?? '');

        $stmt = db()->prepare("SELECT * FROM users WHERE username = ? LIMIT 1");
        $stmt->execute([$username]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password_hash'])) {
            session_regenerate_id(true);
            $_SESSION['admin_user_id'] = $user['id'];
            $_SESSION['admin_username'] = $user['username'];
            $_SESSION['admin_name'] = $user['name'];
            header('Location: index.php');
            exit;
        }
        $error = 'Username atau password salah.';
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin — UPTD Puskesmas Sukaraja</title>
    <link rel="icon" type="image/png" href="../assets/images/logo-puskesmas.png">
    <link rel="apple-touch-icon" href="../assets/images/logo-puskesmas.png">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>body { font-family: 'Plus Jakarta Sans', system-ui, sans-serif; }</style>
</head>
<body class="min-h-screen bg-gradient-to-br from-[#145C39] via-[#1E7F4F] to-[#0D3B24] flex items-center justify-center p-4">
    <div class="bg-white w-full max-w-md rounded-3xl shadow-2xl p-8 space-y-6">
        <div class="text-center space-y-2">
            <div class="flex justify-center"><?= puskesmasLogoSvg('w-16 h-16', '../') ?></div>
            <h1 class="text-xl font-extrabold text-[#145C39]">Panel Admin CMS</h1>
            <p class="text-xs text-gray-500">UPTD Puskesmas Sukaraja · Kec. Buay Madang, OKU Timur</p>
        </div>

        <?php if ($error !== ''): ?>
            <div class="p-3.5 rounded-xl bg-red-50 border border-red-200 text-red-700 text-xs font-semibold text-center">
                <?= e($error) ?>
            </div>
        <?php endif; ?>

        <form method="post" class="space-y-4">
            <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
            <div>
                <label class="block text-xs font-bold text-gray-700 mb-1.5">Username</label>
                <input type="text" name="username" required autofocus placeholder="admin"
                       class="w-full px-4 py-3 rounded-xl bg-[#F4FBF1] border border-emerald-200 text-sm focus:outline-none focus:ring-2 focus:ring-[#1E7F4F]">
            </div>
            <div>
                <label class="block text-xs font-bold text-gray-700 mb-1.5">Password</label>
                <input type="password" name="password" required placeholder="••••••••"
                       class="w-full px-4 py-3 rounded-xl bg-[#F4FBF1] border border-emerald-200 text-sm focus:outline-none focus:ring-2 focus:ring-[#1E7F4F]">
            </div>
            <button type="submit" class="w-full bg-[#1E7F4F] hover:bg-[#145C39] text-white font-extrabold text-sm py-3.5 rounded-full shadow transition">
                Masuk ke Dashboard
            </button>
        </form>

        <div class="text-center pt-2 border-t border-gray-100">
            <a href="../index.php" class="text-xs font-bold text-[#1E7F4F] hover:underline">← Kembali ke Website Utama</a>
        </div>
    </div>
</body>
</html>
