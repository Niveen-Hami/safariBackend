<?php
declare(strict_types=1);
require __DIR__ . '/_init.php';
require __DIR__ . '/../config/database.php';

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    jsonResponse(['error' => 'هذه الواجهة تقبل طلب GET فقط.'], 405);
}

$sql = 'SELECT
            g.id,
            g.name,
            COUNT(d.id) AS destinations_count
        FROM governorates g
        LEFT JOIN destinations d
            ON d.governorate_id = g.id
        GROUP BY g.id, g.name
        ORDER BY g.name ASC';

$rows = $pdo->query($sql)->fetchAll();

jsonResponse([
    'data' => $rows,
    'count' => count($rows)
]);

