<?php
declare(strict_types=1);
require __DIR__ . '/_init.php';
require __DIR__ . '/../config/database.php';

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    jsonResponse(['error' => 'هذه الواجهة تقبل طلب GET فقط.'], 405);
}

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
$governorateId = filter_input(INPUT_GET, 'governorate_id', FILTER_VALIDATE_INT);
$search = trim((string)($_GET['search'] ?? ''));

$sql = 'SELECT d.id, d.name, d.slug, d.description, d.image_url, d.category,
               d.location, d.governorate_id, g.name AS governorate_name
        FROM destinations d
        LEFT JOIN governorates g ON g.id = d.governorate_id
        WHERE d.is_published = 1';
$params = [];

if ($id) {
    $sql .= ' AND d.id = :id';
    $params['id'] = $id;
}
if ($governorateId) {
    $sql .= ' AND d.governorate_id = :governorate_id';
    $params['governorate_id'] = $governorateId;
}
if ($search !== '') {
    $sql .= ' AND (d.name LIKE :search OR d.description LIKE :search OR d.location LIKE :search)';
    $params['search'] = '%' . $search . '%';
}

$sql .= ' ORDER BY d.created_at DESC, d.id DESC';
if (!$id) {
    $sql .= ' LIMIT 100';
}

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$rows = $stmt->fetchAll();

jsonResponse(['data' => $rows, 'count' => count($rows)]);
