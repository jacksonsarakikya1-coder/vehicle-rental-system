<?php
// Alternative DB/table initializer using explicit schema file.
// Visit: http://localhost/vehicle_rental_system/setup_db_only.php

require_once __DIR__ . '/config/DB_SCHEMA.php';

$host = '127.0.0.1';
$db_name = 'vehicle_rental_db';
$username = 'root';
$password = '';

echo "<pre style='font-family:monospace;line-height:1.6;'>";

try {
    $adminPdo = new PDO(
        'mysql:host=' . $host . ';charset=utf8mb4',
        $username,
        $password,
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
    );

    $adminPdo->exec("CREATE DATABASE IF NOT EXISTS `{$db_name}` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");

    $pdo = new PDO(
        'mysql:host=' . $host . ';dbname=' . $db_name . ';charset=utf8mb4',
        $username,
        $password,
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
    );

    $schemaSql = getVehicleRentalSchemaSql();
    $pdo->exec($schemaSql);

    echo "Database and tables created/updated successfully.\n";

} catch (Throwable $e) {
    echo "ERROR: " . htmlspecialchars($e->getMessage()) . "\n";
}

echo "</pre>";

