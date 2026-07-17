<?php
session_start();

if (!isset($_SESSION['admin_id'])) {
    header("Location: ../authentication/admin_login.php");
    exit();
}

require_once "../config/Database.php";

$db = new Database();
$conn = $db->connect();

$id = $_GET['vehicle_id'] ?? null;

if (!$id) {
    header("Location: view_vehicles.php");
    exit();
}

// Check for related bookings or maintenance records
$checkBookings = $conn->prepare("SELECT COUNT(*) FROM bookings WHERE vehicle_id = ?");
$checkBookings->execute([$id]);
$bookingCount = $checkBookings->fetchColumn();

$checkMaintenance = $conn->prepare("SELECT COUNT(*) FROM maintenance WHERE vehicle_id = ?");
$checkMaintenance->execute([$id]);
$maintenanceCount = $checkMaintenance->fetchColumn();

if ($bookingCount > 0 || $maintenanceCount > 0) {
    // If there are related records, archive the vehicle instead of deleting
    $stmt = $conn->prepare("UPDATE vehicles SET status = 'Archived' WHERE vehicle_id = ?");
    $stmt->execute([$id]);
    // Optionally, you can add a success message to the session
    $_SESSION['message'] = "Vehicle has been archived because it has related records.";
} else {
    // If no related records, delete the vehicle
    $stmt = $conn->prepare("DELETE FROM vehicles WHERE vehicle_id = ?");
    $stmt->execute([$id]);
}

header("Location: view_vehicles.php");
exit();
?>