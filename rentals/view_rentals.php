<?php
session_start();

if (!isset($_SESSION['admin_id'])) {
    header("Location: ../authentication/admin_login.php");
    exit();
}

require_once "../config/Database.php";

$db = new Database();
$conn = $db->connect();

$sql = "SELECT r.*,
               u.full_name,
               CONCAT(v.brand, ' ', v.model) AS vehicle_name

        FROM rentals r

        JOIN bookings b
        ON r.booking_id = b.booking_id

        JOIN users u
        ON b.customer_id = u.id

        JOIN vehicles v
        ON b.vehicle_id = v.vehicle_id";

$stmt = $conn->prepare($sql);
$stmt->execute();

$rentals = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html>
<head>
    <title>All Rentals</title>
    <link rel="stylesheet" href="../css/styles.css">
</head>
<body>
<div class="page-shell">
    <div class="vehicles-wrapper">
        <div class="vehicles-header">
            <h2>All Rentals</h2>
            <a class="btn btn-primary" href="add_rental.php">Create Rental</a>
        </div>
        <div class="vehicles-card">
            <div class="table-wrap">
                <table>
                    <tr>
                        <th>ID</th>
                        <th>Customer</th>
                        <th>Vehicle</th>
                        <th>Rental Date</th>
                        <th>Expected Return</th>
                        <th>Actual Return</th>
                        <th>Total Cost</th>
                        <th>Action</th>
                    </tr>
                    <?php foreach($rentals as $rental): ?>
                    <tr>
                        <td><?= htmlspecialchars($rental['rental_id']); ?></td>
                        <td><?= htmlspecialchars($rental['full_name']); ?></td>
                        <td><?= htmlspecialchars($rental['vehicle_name']); ?></td>
                        <td><?= htmlspecialchars(date('M d, Y', strtotime($rental['rental_date']))); ?></td>
                        <td><?= htmlspecialchars(date('M d, Y', strtotime($rental['expected_return']))); ?></td>
                        <td><?= $rental['actual_return'] ? htmlspecialchars(date('M d, Y', strtotime($rental['actual_return']))) : 'Not Returned'; ?></td>
                        <td class="price-cell"><?= number_format($rental['total_cost'], 2); ?></td>
                        <td>
                            <?php if (!$rental['actual_return']): ?>
                                <a href="return_rental.php?id=<?= htmlspecialchars($rental['rental_id']); ?>">Return</a>
                            <?php else: echo 'Returned'; endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </table>
            </div>
        </div>
    </div>
</div>
</body>
</html>