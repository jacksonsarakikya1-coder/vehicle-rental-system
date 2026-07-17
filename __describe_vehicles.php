<?php
try {
    $pdo = new PDO('mysql:host=localhost;dbname=vehicle_rental_db', 'root', '');
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $stmt = $pdo->query('SHOW COLUMNS FROM vehicles');
    foreach ($stmt as $row) {
        echo $row['Field'] . ' ' . $row['Type'] . "\n";
    }
} catch (Exception $e) {
    echo 'ERROR: ' . $e->getMessage() . "\n";
}
