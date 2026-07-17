<?php
session_start();

if (!isset($_SESSION['admin_id'])) {
    header("Location: ../authentication/admin_login.php");
    exit();
}

require_once "../config/Database.php";

$db = new Database();
$conn = $db->connect();

$sql = "SELECT b.*,
               u.full_name,
               CONCAT(v.brand, ' ', v.model) AS vehicle_name
        FROM bookings b
        JOIN users u ON b.customer_id = u.id
        JOIN vehicles v ON b.vehicle_id = v.vehicle_id
        ORDER BY b.booking_date DESC";

$stmt = $conn->prepare($sql);
$stmt->execute();

$bookings = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html>
<head>
    <title>All Bookings</title>
    <link rel="stylesheet" href="../css/styles.css">
</head>
<body>
<div class="page-shell">
    <div class="vehicles-wrapper">
        <div class="vehicles-header">
            <h2>All Bookings</h2>
            <a href="../dashboard/admin_dashboard.php">Back to Dashboard</a>
        </div>
        <div class="vehicles-card">
            <div class="table-wrap">
                <table>
                    <tr>
                        <th>ID</th>
                        <th>Customer</th>
                        <th>Vehicle</th>
                        <th>Pickup Date</th>
                        <th>Return Date</th>
                        <th>Total Price</th>
                        <th>Payment Status</th>
                        <th>Booking Status</th>
                    </tr>
                    <?php foreach($bookings as $booking): ?>
                    <tr>
                        <td><?= htmlspecialchars($booking['booking_id']); ?></td>
                        <td><?= htmlspecialchars($booking['full_name']); ?></td>
                        <td><?= htmlspecialchars($booking['vehicle_name']); ?></td>
                        <td><?= htmlspecialchars(date('M d, Y', strtotime($booking['pickup_date']))); ?></td>
                        <td><?= htmlspecialchars(date('M d, Y', strtotime($booking['return_date']))); ?></td>
                        <td><?= htmlspecialchars(number_format($booking['total_price'], 2)); ?></td>
                        <td><?= htmlspecialchars($booking['payment_status']); ?></td>
                        <td><?= htmlspecialchars($booking['status']); ?></td>
                    </tr>
                    <?php endforeach; ?>
                </table>
            </div>
        </div>
    </div>
</div>
</body>
</html>