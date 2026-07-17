<?php
session_start();

if (!isset($_SESSION['admin_id'])) {
    header("Location: ../authentication/admin_login.php");
    exit();
}

require_once "../config/Database.php";

$db = new Database();
$conn = $db->connect();

$id = $_GET['id'];

// Rudisha status ya vehicle kuwa Available
$sql = "SELECT vehicle_id
        FROM maintenance
        WHERE maintenance_id=?";

$stmt = $conn->prepare($sql);
$stmt->execute([$id]);

$data = $stmt->fetch(PDO::FETCH_ASSOC);

$sql = "UPDATE vehicles
        SET status='Available'
        WHERE vehicle_id=?";

$stmt = $conn->prepare($sql);
$stmt->execute([$data['vehicle_id']]);

$sql = "DELETE FROM maintenance
        WHERE maintenance_id=?";

$stmt = $conn->prepare($sql);
$stmt->execute([$id]);

header("Location: view_maintenance.php");
exit();
?>