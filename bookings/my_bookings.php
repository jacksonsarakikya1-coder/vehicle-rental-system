<?php
session_start();

if (!isset($_SESSION['customer_id'])) {
    header("Location: ../authentication/customer_login.php");
    exit();
}

require_once "../config/Database.php";

$db = new Database();
$conn = $db->connect();

$sql = "SELECT
            b.booking_id,
            COALESCE(v.vehicle_name, CONCAT(v.brand, ' ', v.model), 'Unknown Vehicle') AS vehicle_name,
            b.booking_date,
            b.pickup_date,
            b.return_date,
            COALESCE(b.total_price, 0) AS total_price,
            b.payment_status
        FROM bookings AS b
        LEFT JOIN vehicles AS v ON b.vehicle_id = v.vehicle_id
        WHERE b.customer_id = ? ORDER BY b.booking_date DESC";

$stmt = $conn->prepare($sql);
$stmt->execute([$_SESSION['customer_id']]);
$bookings = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Bookings</title>
    <link rel="stylesheet" href="../css/styles.css">
</head>
<body>

<div class="page-shell">
    <div class="vehicles-wrapper">
        <div class="vehicles-header">
            <h2>My Bookings</h2>
            <a href="../dashboard/customer_dashboard.php" class="btn btn-secondary">Back to Dashboard</a>
        </div>

        <?php if (isset($_GET['success'])): ?>
            <div class="notice" style="background-color: #dcfce7; border-color: #86efac; color: #166534; margin-bottom: 16px;"><?= htmlspecialchars($_GET['success']) ?></div>
        <?php endif; ?>
        <?php if (isset($_GET['error'])): ?>
            <div class="notice" style="background-color: #fee2e2; border-color: #fca5a5; color: #991b1b; margin-bottom: 16px;"><?= htmlspecialchars($_GET['error']) ?></div>
        <?php endif; ?>

        <div class="table-card">
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>Vehicle</th>
                            <th>Pickup Date</th>
                            <th>Return Date</th>
                            <th>Total Price</th>
                            <th>Payment Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (count($bookings) === 0): ?>
                            <tr>
                                <td colspan="6">You have no bookings yet. <a href="../vehicles/view_vehicles.php">Find a vehicle to book</a>.</td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($bookings as $booking): ?>
                                <tr>
                                    <td><?= htmlspecialchars($booking['vehicle_name']); ?></td>
                                    <td><?= htmlspecialchars(date('M d, Y', strtotime($booking['pickup_date']))); ?></td>
                                    <td><?= htmlspecialchars(date('M d, Y', strtotime($booking['return_date']))); ?></td>
                                    <td class="price-cell">TZS <?= number_format($booking['total_price'], 2); ?></td>
                                    <td><span class="status-badge <?= strtolower(htmlspecialchars($booking['payment_status'])); ?>"><?= htmlspecialchars($booking['payment_status']); ?></span></td>
                                    <td>
<?php if (strtolower(trim((string)($booking['payment_status'] ?? ''))) === 'pending'): ?>
                                            <a 
                                                href="../payments/process_payment.php?booking_id=<?= (int)$booking['booking_id']; ?>"
                                                class="btn btn-primary"
                                                style="padding: 8px 14px; font-size: 0.9rem;">
                                                Pay Now
                                            </a>
                                        <?php else: ?>
                                            <button type="button" class="btn btn-secondary" style="padding: 8px 14px; font-size: 0.9rem; cursor: not-allowed; opacity: 0.75;" disabled>
                                                Paid
                                            </button>
                                        <?php endif; ?>
                                    </td>

                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

</body>
</html>
