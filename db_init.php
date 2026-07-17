<?php
// Creates database and all required tables using schema SQL.

require_once __DIR__ . '/config/DB_SCHEMA.php';

$host = '127.0.0.1';
$db_name = 'vehicle_rental_db';
$username = 'root';
$password = '';

echo "<pre style='font-family:monospace;line-height:1.6;'>";

try {
    // Create DB if not exists
    $adminPdo = new PDO(
        'mysql:host=' . $host . ';charset=utf8mb4',
        $username,
        $password,
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
    );
    $adminPdo->exec("CREATE DATABASE IF NOT EXISTS `{$db_name}` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");

    // Connect to DB
    $pdo = new PDO(
        'mysql:host=' . $host . ';dbname=' . $db_name . ';charset=utf8mb4',
        $username,
        $password,
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
    );

    $schemaSql = getVehicleRentalSchemaSql();
    $pdo->exec($schemaSql);

    echo "Database and tables initialized successfully.\n";

    // default admin (optional; kept consistent with existing setup.php)
    $check = $pdo->prepare('SELECT COUNT(*) FROM admins WHERE username = ?');
    $check->execute(['admin']);
    if ((int)$check->fetchColumn() === 0) {
        $hash = password_hash('admin123', PASSWORD_DEFAULT);
        $ins = $pdo->prepare('INSERT INTO admins (full_name, username, email, password) VALUES (?, ?, ?, ?)');
        $ins->execute(['Administrator', 'admin', 'admin@example.com', $hash]);
        echo "Default admin created (admin / admin123).\n";
    } else {
        echo "Default admin already exists.\n";
    }

} catch (Throwable $e) {
    echo "ERROR: " . htmlspecialchars($e->getMessage()) . "\n";
}

echo "</pre>";

