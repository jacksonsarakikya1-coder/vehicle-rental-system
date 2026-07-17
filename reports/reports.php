<?php
session_start();

if (!isset($_SESSION['admin_id'])) {
    header("Location: ../authentication/admin_login.php");
    exit();
}

require_once "../config/Database.php";

$db = new Database();
$conn = $db->connect();

$customers = $conn->query(
    "SELECT COUNT(*) FROM users WHERE role = 'customer'"
)->fetchColumn();

$vehicles = $conn->query(
    "SELECT COUNT(*) FROM vehicles"
)->fetchColumn();

$bookings = $conn->query(
    "SELECT COUNT(*) FROM bookings"
)->fetchColumn();

$rentals = $conn->query(
    "SELECT COUNT(*) FROM rentals"
)->fetchColumn();

$payments = $conn->query(
    "SELECT SUM(amount) FROM payments"
)->fetchColumn();

$maintenance = $conn->query(
    "SELECT SUM(cost) FROM maintenance"
)->fetchColumn();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Reports</title>
    <link rel="stylesheet"
    href="../assets/css/style.css">
</head>
<body>

<h1>Vehicle Rental System Reports</h1>

<div class="report-box">
    <h3>Total Customers</h3>
    <p><?= $customers; ?></p>
</div>

<div class="report-box">
    <h3>Total Vehicles</h3>
    <p><?= $vehicles; ?></p>
</div>

<div class="report-box">
    <h3>Total Bookings</h3>
    <p><?= $bookings; ?></p>
</div>

<div class="report-box">
    <h3>Total Rentals</h3>
    <p><?= $rentals; ?></p>
</div>

<div class="report-box">
    <h3>Total Revenue</h3>
    <p>TZS <?= $payments ?? 0; ?></p>
</div>

<div class="report-box">
    <h3>Maintenance Cost</h3>
    <p>TZS <?= $maintenance ?? 0; ?></p>
</div>

</body>
</html>