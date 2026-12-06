<?php

require_once __DIR__ . '/config/database.php';

$stmt = $pdo->query("SELECT id, name FROM governorates");

$governorates = $stmt->fetchAll();

foreach ($governorates as $governorate) {
    echo $governorate['id'] . ' - ';
    echo $governorate['name'] . '<br>';
}