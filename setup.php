<?php

require_once __DIR__ . '/config/bootstrap.php';

echo "<pre style='font-family: monospace; line-height: 1.6;'>";
echo "Initializing database schema...\n";

try {
    $db = new Database();
    $conn = $db->connect();
    $db->initializeSchema($conn);
    echo "Database schema initialized successfully.\n";
    echo "----------------------------------------\n";
    echo "Default admin user: admin\n";
    echo "Default admin password: admin123\n";
} catch (PDOException $e) {
    if ($e->getCode() === 2002) {
        echo "❌ CONNECTION ERROR: Could not connect to the MySQL server.\n";
        echo "Please ensure the MySQL server is running in your XAMPP control panel and try again.\n";
    }
    echo "\nAn error occurred: " . $e->getMessage() . "\n";
} catch (Exception $e) {
    echo "An error occurred: " . $e->getMessage() . "\n";
}

echo "</pre>";
?>