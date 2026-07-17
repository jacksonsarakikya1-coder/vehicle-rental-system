<?php
session_start();

if (!isset($_SESSION['admin_id'])) {
    header("Location: ../authentication/admin_login.php");
    exit();
}

require_once "../config/Database.php";

$db = new Database();
$conn = $db->connect();

// Fetch confirmed bookings that are not yet rented out
$sql = "SELECT b.booking_id, u.full_name, CONCAT(v.brand, ' ', v.model) AS vehicle_name, b.pickup_date, b.return_date
        FROM bookings b
        JOIN users u ON b.customer_id = u.id
        JOIN vehicles v ON b.vehicle_id = v.vehicle_id
        WHERE b.status = 'Confirmed' AND b.booking_id NOT IN (SELECT booking_id FROM rentals)";
$stmt = $conn->prepare($sql);
$stmt->execute();
$bookings = $stmt->fetchAll(PDO::FETCH_ASSOC);

if (isset($_POST['create_rental'])) {
    $bookingId = $_POST['booking_id'];

    // Fetch booking details to get dates
    $bookingSql = "SELECT pickup_date, return_date, vehicle_id FROM bookings WHERE booking_id = ?";
    $bookingStmt = $conn->prepare($bookingSql);
    $bookingStmt->execute([$bookingId]);
    $booking = $bookingStmt->fetch(PDO::FETCH_ASSOC);

    if ($booking) {
        $rentalDate = $booking['pickup_date'];
        $expectedReturn = $booking['return_date'];
        $vehicleId = $booking['vehicle_id'];

        // Insert into rentals
        $insertSql = "INSERT INTO rentals (booking_id, rental_date, expected_return) VALUES (?, ?, ?)";
        $insertStmt = $conn->prepare($insertSql);
        $insertStmt->execute([$bookingId, $rentalDate, $expectedReturn]);

        // Update vehicle status to 'Rented'
        $updateVehicleSql = "UPDATE vehicles SET status = 'Rented' WHERE vehicle_id = ?";
        $updateVehicleStmt = $conn->prepare($updateVehicleSql);
        $updateVehicleStmt->execute([$booking['vehicle_id']]);

        header("Location: view_rentals.php");
        exit();
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Create Rental</title>
    <link rel="stylesheet" href="../css/styles.css">
</head>
<body>
<div class="page-shell">
    <div class="auth-card">
        <h2>Create New Rental</h2>
        <p>Select a confirmed booking from the list below to create a rental record.</p>
        <a href="view_rentals.php">Back to Rentals</a>
        <br><br>
        <?php if (empty($bookings)): ?>
            <div class="notice">There are no confirmed bookings available to create a rental.</div>
        <?php else: ?>
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>Customer</th>
                            <th>Vehicle</th>
                            <th>Pickup Date</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($bookings as $b): ?>
                            <tr>
                                <td><?= htmlspecialchars($b['full_name']); ?></td>
                                <td><?= htmlspecialchars($b['vehicle_name']); ?></td>
                                <td><?= htmlspecialchars(date('M d, Y', strtotime($b['pickup_date']))); ?></td>
                                <td>
                                    <form action="add_rental.php" method="POST" style="margin: 0;">
                                        <input type="hidden" name="booking_id" value="<?= htmlspecialchars($b['booking_id']); ?>">
                                        <button type="submit" name="create_rental" class="btn btn-primary" style="padding: 8px 14px; font-size: 0.9rem;">Create Rental</button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>
</body>
</html>