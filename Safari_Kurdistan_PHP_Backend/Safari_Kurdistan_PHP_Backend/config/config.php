<?php
declare(strict_types=1);

/*
 * إعدادات المشروع:
 * 1) انسخي هذا الملف إلى config/config.php.
 * 2) عدّلي بيانات MySQL حسب جهازك أو الاستضافة.
 */
return [
    'db' => [
        'host' => '127.0.0.1',
        'port' => '3306',
        'database' => 'safari_kurdistan',
        'username' => 'root',
        'password' => '',
        'charset' => 'utf8mb4',
    ],
    // عند ربط الواجهة المنشورة، ضعي أصل الموقع هنا بدلاً من *.
    'allowed_origin' => '*',
];
