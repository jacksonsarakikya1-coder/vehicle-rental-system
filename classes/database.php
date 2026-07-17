<?php
class Database {
    private string $host = "127.0.0.1";
    private string $db_name = "vehicle_rental_db";
    private string $username = "root";
    private string $password = "";

    public function connect()
    {
        try {
            $dsn = "mysql:host=" . $this->host . ";charset=utf8mb4";
            $conn = new PDO($dsn, $this->username, $this->password);
            $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $conn->exec("CREATE DATABASE IF NOT EXISTS `" . $this->db_name . "` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
            $conn->exec("USE `" . $this->db_name . "`");
            return $conn;
} catch (PDOException $e) {
            throw new PDOException($e->getMessage(), (int)$e->getCode());
        }
    }

    public function initializeSchema(PDO $conn): void
    {
        // vehicles table
        $query = "CREATE TABLE IF NOT EXISTS `vehicles` (
            `vehicle_id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            `vehicle_name` VARCHAR(255) NOT NULL,
            `brand` VARCHAR(100) NOT NULL,
            `model` VARCHAR(100) NOT NULL,
            `year` INT DEFAULT NULL,
            `registration_number` VARCHAR(100) DEFAULT NULL,
            `image_url` VARCHAR(255) DEFAULT NULL,
            `vehicle_type` VARCHAR(100) DEFAULT NULL,
            `price_per_day` DECIMAL(10,2) NOT NULL,
            `status` VARCHAR(50) NOT NULL,
            `description` TEXT DEFAULT NULL,
            `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";
        $conn->exec($query);

        // ensure legacy schema has the vehicle_name column
        $columnCheck = $conn->query("SHOW COLUMNS FROM `vehicles` LIKE 'vehicle_name'")->fetch(PDO::FETCH_ASSOC);
        if (!$columnCheck) {
            $conn->exec("ALTER TABLE `vehicles` ADD COLUMN `vehicle_name` VARCHAR(255) NOT NULL DEFAULT ''");
        }

        // migrate legacy primary key column if needed
        $vehicleIdCheck = $conn->query("SHOW COLUMNS FROM `vehicles` LIKE 'vehicle_id'")->fetch(PDO::FETCH_ASSOC);
        $legacyIdCheck = $conn->query("SHOW COLUMNS FROM `vehicles` LIKE 'id'")->fetch(PDO::FETCH_ASSOC);
        if (!$vehicleIdCheck && $legacyIdCheck) {
            $primaryKey = $conn->query("SHOW INDEX FROM `vehicles` WHERE Key_name = 'PRIMARY'")->fetch(PDO::FETCH_ASSOC);
            if ($primaryKey) {
                $conn->exec("ALTER TABLE `vehicles` CHANGE COLUMN `id` `vehicle_id` INT UNSIGNED AUTO_INCREMENT");
            } else {
                $conn->exec("ALTER TABLE `vehicles` CHANGE COLUMN `id` `vehicle_id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY");
            }
        }

        // bring missing columns into schema
        $conn->exec("ALTER TABLE `vehicles` ADD COLUMN IF NOT EXISTS `image_url` VARCHAR(255) DEFAULT NULL");
        $conn->exec("ALTER TABLE `vehicles` ADD COLUMN IF NOT EXISTS `registration_number` VARCHAR(100) DEFAULT NULL");
        $conn->exec("ALTER TABLE `vehicles` ADD COLUMN IF NOT EXISTS `vehicle_type` VARCHAR(100) DEFAULT NULL");
        $conn->exec("ALTER TABLE `vehicles` ADD COLUMN IF NOT EXISTS `description` TEXT DEFAULT NULL");

        $query = "CREATE TABLE IF NOT EXISTS `users` (
            `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            `full_name` VARCHAR(200) NOT NULL,
            `phone` VARCHAR(50) DEFAULT NULL,
            `email` VARCHAR(255) NOT NULL UNIQUE,
            `driving_license` VARCHAR(100) DEFAULT NULL,
            `username` VARCHAR(100) NOT NULL UNIQUE,
            `password` VARCHAR(255) NOT NULL,
            `role` VARCHAR(50) DEFAULT 'customer',
            `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";
        $conn->exec($query);

        $conn->exec("ALTER TABLE `users` ADD COLUMN IF NOT EXISTS `phone` VARCHAR(50) DEFAULT NULL");
        $conn->exec("ALTER TABLE `users` ADD COLUMN IF NOT EXISTS `driving_license` VARCHAR(100) DEFAULT NULL");
        $conn->exec("ALTER TABLE `users` ADD COLUMN IF NOT EXISTS `username` VARCHAR(100) NOT NULL DEFAULT ''");
        $conn->exec("ALTER TABLE `users` ADD COLUMN IF NOT EXISTS `role` VARCHAR(50) DEFAULT 'customer'");
        // Add columns for password reset
        $conn->exec("ALTER TABLE `users` ADD COLUMN IF NOT EXISTS `reset_token` VARCHAR(255) DEFAULT NULL");
        $conn->exec("ALTER TABLE `users` ADD COLUMN IF NOT EXISTS `reset_token_expires` DATETIME DEFAULT NULL");

        // admins table
        $query = "CREATE TABLE IF NOT EXISTS `admins` (
            `admin_id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            `full_name` VARCHAR(200) NOT NULL,
            `username` VARCHAR(100) NOT NULL UNIQUE,
            `email` VARCHAR(255) NOT NULL UNIQUE,
            `password` VARCHAR(255) NOT NULL,
            `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";
        $conn->exec($query);

        // bookings table
        $query = "CREATE TABLE IF NOT EXISTS `bookings` (
            `booking_id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            `customer_id` INT UNSIGNED NOT NULL,
            `vehicle_id` INT UNSIGNED NOT NULL,
            `booking_date` DATETIME NOT NULL,
            `pickup_date` DATETIME NOT NULL,
            `return_date` DATETIME NOT NULL,
            `total_price` DECIMAL(10,2) DEFAULT 0.00,
            `payment_status` VARCHAR(50) NOT NULL DEFAULT 'Pending',
            `status` VARCHAR(50) NOT NULL DEFAULT 'Confirmed',
            `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (`customer_id`) REFERENCES `users`(`id`) ON DELETE CASCADE,
            FOREIGN KEY (`vehicle_id`) REFERENCES `vehicles`(`vehicle_id`) ON DELETE CASCADE
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";
        $conn->exec($query);

        $conn->exec("ALTER TABLE `bookings` ADD COLUMN IF NOT EXISTS `total_price` DECIMAL(10,2) DEFAULT 0.00");
        $conn->exec("ALTER TABLE `bookings` ADD COLUMN IF NOT EXISTS `payment_status` VARCHAR(50) NOT NULL DEFAULT 'Pending'");

        // rentals table
        $query = "CREATE TABLE IF NOT EXISTS `rentals` (
            `rental_id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            `booking_id` INT UNSIGNED NOT NULL,
            `rental_date` DATETIME NOT NULL,
            `expected_return` DATETIME NOT NULL,
            `actual_return` DATETIME NULL,
            `total_cost` DECIMAL(10,2) NOT NULL DEFAULT 0.00,
            `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (`booking_id`) REFERENCES `bookings`(`booking_id`) ON DELETE CASCADE
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";
        $conn->exec($query);

        // payments table
        $query = "CREATE TABLE IF NOT EXISTS `payments` (
            `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            `booking_id` INT UNSIGNED NOT NULL,
            `customer_id` INT UNSIGNED NOT NULL,
            `amount` DECIMAL(10,2) NOT NULL,
            `payment_method` VARCHAR(100) DEFAULT NULL,
            `payment_date` DATETIME NOT NULL,
            `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (`booking_id`) REFERENCES `bookings`(`booking_id`) ON DELETE CASCADE,
            FOREIGN KEY (`customer_id`) REFERENCES `users`(`id`) ON DELETE CASCADE
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";
        $conn->exec($query);

        // maintenance table
        $query = "CREATE TABLE IF NOT EXISTS `maintenance` (
            `maintenance_id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            `vehicle_id` INT UNSIGNED NOT NULL,
            `service_date` DATE NOT NULL,
            `description` TEXT NOT NULL,
            `cost` DECIMAL(10,2) NOT NULL,
            `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (`vehicle_id`) REFERENCES `vehicles`(`vehicle_id`) ON DELETE CASCADE
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";
        $conn->exec($query);

        // create default admin if needed
        $stmt = $conn->prepare("SELECT COUNT(*) FROM admins WHERE username = ?");
        $stmt->execute(['admin']);
        if ($stmt->fetchColumn() == 0) {
            $passwordHash = password_hash('admin123', PASSWORD_DEFAULT);
            $insert = "INSERT INTO admins (full_name, username, email, password) VALUES (?, ?, ?, ?)";
            $stmt = $conn->prepare($insert);
            $stmt->execute(['Administrator', 'admin', 'admin@example.com', $passwordHash]);
        }
    }
}
    