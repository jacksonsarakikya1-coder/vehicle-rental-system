<?php
// Pure SQL schema file for vehicle_rental_system.
// Includes all required CREATE TABLE / ALTER TABLE statements.

function getVehicleRentalTablesSql(): string {
    return <<<SQL
-- Vehicles table
CREATE TABLE IF NOT EXISTS `vehicles` (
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
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Users (customers) table
CREATE TABLE IF NOT EXISTS `users` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `full_name` VARCHAR(200) NOT NULL,
    `phone` VARCHAR(50) DEFAULT NULL,
    `email` VARCHAR(255) NOT NULL UNIQUE,
    `driving_license` VARCHAR(100) DEFAULT NULL,
    `username` VARCHAR(100) NOT NULL UNIQUE,
    `password` VARCHAR(255) NOT NULL,
    `role` VARCHAR(50) DEFAULT 'customer',
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

ALTER TABLE `users` ADD COLUMN IF NOT EXISTS `phone` VARCHAR(50) DEFAULT NULL;
ALTER TABLE `users` ADD COLUMN IF NOT EXISTS `driving_license` VARCHAR(100) DEFAULT NULL;
ALTER TABLE `users` ADD COLUMN IF NOT EXISTS `username` VARCHAR(100) NOT NULL DEFAULT '';
ALTER TABLE `users` ADD COLUMN IF NOT EXISTS `role` VARCHAR(50) DEFAULT 'customer';
ALTER TABLE `users` ADD COLUMN IF NOT EXISTS `reset_token` VARCHAR(255) DEFAULT NULL;
ALTER TABLE `users` ADD COLUMN IF NOT EXISTS `reset_token_expires` DATETIME DEFAULT NULL;

-- Admins table
CREATE TABLE IF NOT EXISTS `admins` (
    `admin_id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `full_name` VARCHAR(200) NOT NULL,
    `username` VARCHAR(100) NOT NULL UNIQUE,
    `email` VARCHAR(255) NOT NULL UNIQUE,
    `password` VARCHAR(255) NOT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Bookings table
CREATE TABLE IF NOT EXISTS `bookings` (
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
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

ALTER TABLE `bookings` ADD COLUMN IF NOT EXISTS `total_price` DECIMAL(10,2) DEFAULT 0.00;
ALTER TABLE `bookings` ADD COLUMN IF NOT EXISTS `payment_status` VARCHAR(50) NOT NULL DEFAULT 'Pending';

-- Rentals table
CREATE TABLE IF NOT EXISTS `rentals` (
    `rental_id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `booking_id` INT UNSIGNED NOT NULL,
    `rental_date` DATETIME NOT NULL,
    `expected_return` DATETIME NOT NULL,
    `actual_return` DATETIME NULL,
    `total_cost` DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (`booking_id`) REFERENCES `bookings`(`booking_id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Payments table
CREATE TABLE IF NOT EXISTS `payments` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `booking_id` INT UNSIGNED NOT NULL,
    `customer_id` INT UNSIGNED NOT NULL,
    `amount` DECIMAL(10,2) NOT NULL,
    `payment_method` VARCHAR(100) DEFAULT NULL,
    `payment_date` DATETIME NOT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (`booking_id`) REFERENCES `bookings`(`booking_id`) ON DELETE CASCADE,
    FOREIGN KEY (`customer_id`) REFERENCES `users`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Maintenance table
CREATE TABLE IF NOT EXISTS `maintenance` (
    `maintenance_id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `vehicle_id` INT UNSIGNED NOT NULL,
    `service_date` DATE NOT NULL,
    `description` TEXT NOT NULL,
    `cost` DECIMAL(10,2) NOT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (`vehicle_id`) REFERENCES `vehicles`(`vehicle_id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
SQL;
}

if (php_sapi_name() !== 'cli') {
    header('Content-Type: text/plain; charset=utf-8');
    echo getVehicleRentalTablesSql();
}

