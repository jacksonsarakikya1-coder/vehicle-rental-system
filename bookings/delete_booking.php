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

$sql = "DELETE FROM bookings
        WHERE booking_id=?";

$stmt = $conn->prepare($sql);

$stmt->execute([$id]);

header("Location: view_bookings.php");
exit();
?>