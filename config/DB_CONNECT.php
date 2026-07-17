<?php
/**
 * Simple DB connector used by schema/setup scripts.
 */

function getDatabaseConnection(): PDO {
    $host = '127.0.0.1';
    $db_name = 'vehicle_rental_db';
    $username = 'root';
    $password = '';

    return new PDO(
        'mysql:host=' . $host . ';dbname=' . $db_name . ';charset=utf8mb4',
        $username,
        $password,
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
    );
}



