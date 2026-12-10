<?php
require_once __DIR__ . '/includes/helpers.php';
header('Content-Type: application/json; charset=utf-8');

$q = trim((string) ($_GET['q'] ?? ''));
if (mb_strlen($q) < 2) {
    echo json_encode(['posts' => [], 'services' => [], 'doctors' => []]);
    exit;
}

$like = '%' . $q . '%';
$pdo = db();

$stmtPosts = $pdo->prepare("SELECT id, title, slug, category FROM posts WHERE status = 'published' AND (title LIKE ? OR excerpt LIKE ?) ORDER BY published_at DESC LIMIT 5");
$stmtPosts->execute([$like, $like]);

$stmtServices = $pdo->prepare("SELECT id, name, cluster, schedule FROM services WHERE name LIKE ? OR short_desc LIKE ? OR cluster LIKE ? ORDER BY sort_order ASC LIMIT 5");
$stmtServices->execute([$like, $like, $like]);

$stmtDoctors = $pdo->prepare("SELECT id, name, role_title, poli, schedule_days, schedule_hours FROM doctors WHERE status = 'Aktif' AND (name LIKE ? OR poli LIKE ? OR role_title LIKE ?) ORDER BY sort_order ASC LIMIT 5");
$stmtDoctors->execute([$like, $like, $like]);

echo json_encode([
    'posts' => $stmtPosts->fetchAll(),
    'services' => $stmtServices->fetchAll(),
    'doctors' => $stmtDoctors->fetchAll(),
]);
