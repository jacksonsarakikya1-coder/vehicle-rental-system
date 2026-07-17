<?php
session_start();

if (!isset($_SESSION['customer_id'])) {
    header("Location: ../authentication/customer_login.php");
    exit();
}

require_once "../config/bootstrap.php";

$db = new Database();
$conn = $db->connect();

$customer_id = $_SESSION['customer_id'];

$totalBookings = $conn->query("
SELECT COUNT(*)
FROM bookings
WHERE customer_id='$customer_id'
")->fetchColumn();

$totalPayments = $conn->query("
SELECT SUM(amount)
FROM payments
WHERE customer_id='$customer_id'
")->fetchColumn();

if($totalPayments == null){
    $totalPayments = 0;
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Customer Dashboard</title>
    <link rel="stylesheet" href="../css/styles.css">
</head>
<body>
    <div class="dashboard-shell">
        <aside class="sidebar">
            <h3>🚗 Customer Panel</h3>
            <a href="customer_dashboard.php">Dashboard</a>
            <a href="../vehicles/view_vehicles.php">Available Vehicles</a>
            <a href="../bookings/my_bookings.php">My Bookings</a>
            <a href="../payments/customer_payments.php">Payments</a>
            <a href="../customers/profile.php">Profile</a>
            <a href="../authentication/logout.php">Logout</a>
        </aside>

        <main class="main-panel">
            <h2>Welcome Customer</h2>
            <p>Your rentals are organized and ready to manage.</p>

            <div class="dashboard-grid">
                <div class="dashboard-card">
                    <h5>My Bookings</h5>
                    <h2><?= $totalBookings ?></h2>
                </div>
                <div class="dashboard-card">
                    <h5>Total Payments</h5>
                    <h2>$<?= $totalPayments ?></h2>
                </div>
            </div>

            <div class="table-card">
                <h4>My Recent Bookings</h4>
                <div class="table-wrap">
                    <table>
                        <tr>
                            <th>Booking ID</th>
                            <th>Vehicle</th>
                            <th>Status</th>
                        </tr>

                        <?php
                        $stmt = $conn->query("
                            SELECT bookings.booking_id,
                                   CONCAT(vehicles.brand, ' ', vehicles.model, ' ', vehicles.year) AS vehicle_name,
                                   bookings.status
                            FROM bookings
                            JOIN vehicles
                            ON bookings.vehicle_id = vehicles.vehicle_id
                            WHERE bookings.customer_id = '$customer_id'
                            LIMIT 5
                        ");

                        while($row = $stmt->fetch(PDO::FETCH_ASSOC)){
                        ?>
                            <tr>
                                <td><?= $row['booking_id'] ?></td>
                                <td><?= $row['vehicle_name'] ?></td>
                                <td><?= $row['status'] ?></td>
                            </tr>
                        <?php } ?>
                    </table>
                </div>
            </div>
        </main>
    </div>
</body>
</html>