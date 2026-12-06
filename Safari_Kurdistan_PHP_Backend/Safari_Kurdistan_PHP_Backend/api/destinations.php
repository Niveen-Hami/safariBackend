<?php
declare(strict_types=1);

ini_set('display_errors', '1');
ini_set('display_startup_errors', '1');
error_reporting(E_ALL);

require __DIR__ . '/_init.php';
require __DIR__ . '/../config/database.php';

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    jsonResponse(['error' => 'هذه الواجهة تقبل طلب GET فقط.'], 405);
}

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
$governorateId = filter_input(INPUT_GET, 'governorate_id', FILTER_VALIDATE_INT);
$search = trim((string)($_GET['search'] ?? ''));

$sql = 'SELECT
            d.id,
            d.name,
            d.description,
            d.image,
            d.governorate_id,
            g.name AS governorate_name
        FROM destinations d
        LEFT JOIN governorates g
            ON g.id = d.governorate_id
        WHERE 1 = 1';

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
    $sql .= ' AND (d.name LIKE :search OR d.description LIKE :search)';
    $params['search'] = '%' . $search . '%';
}

$sql .= ' ORDER BY d.id DESC';

if (!$id) {
    $sql .= ' LIMIT 100';
}

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$rows = $stmt->fetchAll();

jsonResponse([
    'data' => $rows,
    'count' => count($rows)
]);
