<?php
declare(strict_types=1);
require __DIR__ . '/_init.php';
require __DIR__ . '/../config/database.php';

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    jsonResponse(['error' => 'هذه الواجهة تقبل طلب GET فقط.'], 405);
}

$sql = 'SELECT g.id, g.name, g.slug, g.description, g.image_url,
               COUNT(d.id) AS destinations_count
        FROM governorates g
        LEFT JOIN destinations d ON d.governorate_id = g.id AND d.is_published = 1
        GROUP BY g.id
        ORDER BY g.name ASC';
$rows = $pdo->query($sql)->fetchAll();

jsonResponse(['data' => $rows, 'count' => count($rows)]);
