<?php
declare(strict_types=1);
require __DIR__ . '/_init.php';
require __DIR__ . '/../config/database.php';

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    jsonResponse(['error' => 'هذه الواجهة تقبل طلب GET فقط.'], 405);
}

$category = trim((string)($_GET['category'] ?? ''));
$sql = 'SELECT id, title, slug, description, image_url, category, destination_id
        FROM experiences WHERE is_published = 1';
$params = [];

if ($category !== '') {
    $sql .= ' AND category = :category';
    $params['category'] = $category;
}
$sql .= ' ORDER BY id DESC LIMIT 100';

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$rows = $stmt->fetchAll();

jsonResponse(['data' => $rows, 'count' => count($rows)]);
