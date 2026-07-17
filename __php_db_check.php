<?php
try {
    $pdo = new PDO('mysql:host=localhost;dbname=vehicle_rental_db', 'root', '');
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $stmt = $pdo->query('SELECT status, COUNT(*) AS cnt FROM vehicles GROUP BY status');
    foreach ($stmt as $row) {
        echo $row['status'] . ': ' . $row['cnt'] . "\n";
    }
    echo "---\n";
    $stmt = $pdo->query('SELECT COUNT(*) FROM bookings');
    echo 'bookings: ' . $stmt->fetchColumn() . "\n";
} catch (Exception $e) {
    echo 'ERROR: ' . $e->getMessage() . "\n";
}
