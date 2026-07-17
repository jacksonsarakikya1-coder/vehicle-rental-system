<?php
session_start();

if (!isset($_SESSION['admin_id'])) {
    header("Location: ../authentication/admin_login.php");
    exit();
}

$adminName = htmlspecialchars($_SESSION['admin_name'] ?? 'Admin');

require_once "../config/bootstrap.php";

$db = new Database();
$conn = $db->connect();

// Statistics
$vehicles = $conn->query("SELECT COUNT(*) FROM vehicles")->fetchColumn();
$customers = $conn->query("SELECT COUNT(*) FROM users WHERE role = 'customer'")->fetchColumn();
$bookings = $conn->query("SELECT COUNT(*) FROM bookings")->fetchColumn();
$payments = $conn->query("SELECT SUM(amount) FROM payments")->fetchColumn();

if ($payments == null) {
    $payments = 0;
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="../css/styles.css">
</head>
<body>
    <div class="dashboard-shell">
        <aside class="sidebar">
            <h3>🚗 Admin Panel</h3>
            <a href="admin_dashboard.php">Dashboard</a>
            <a href="../vehicles/view_vehicles.php">Vehicles</a>
            <a href="../bookings/view_bookings.php">Bookings</a>
            <a href="../rentals/view_rentals.php">Rentals</a>
            <a href="../payments/view_payments.php">Payments</a>
            <a href="../maintenance/view_maintenance.php">Maintenance</a>
            <a href="../reports/reports.php">Reports</a>
            <a href="../authentication/logout.php">Logout</a>
        </aside>

        <main class="main-panel">
            <h2>Welcome Admin</h2>
            <p>Vehicle Rental Management System Dashboard</p>

            <div class="dashboard-grid">
                <div class="dashboard-card">
                    <h5>Total Vehicles</h5>
                    <h2><?= $vehicles ?></h2>
                </div>
                <div class="dashboard-card">
                    <h5>Total Customers</h5>
                    <h2><?= $customers ?></h2>
                </div>
                <div class="dashboard-card">
                    <h5>Total Bookings</h5>
                    <h2><?= $bookings ?></h2>
                </div>
                <div class="dashboard-card">
                    <h5>Total Revenue</h5>
                    <h2>$<?= $payments ?></h2>
                </div>
            </div>

            <div class="table-card">
                <h4>Recent Bookings</h4>
                <div class="table-wrap">
                    <table>
                        <tr>
                            <th>ID</th>
                            <th>Customer</th>
                            <th>Vehicle</th>
                            <th>Status</th>
                        </tr>

                        <?php
                        $stmt = $conn->query("
                            SELECT bookings.booking_id,
                                   users.full_name,
                                   CONCAT(vehicles.brand, ' ', vehicles.model, ' ', vehicles.year) AS vehicle_name,
                                   bookings.status
                            FROM bookings
                            JOIN users
                            ON bookings.customer_id = users.id
                            JOIN vehicles
                            ON bookings.vehicle_id = vehicles.vehicle_id
                            LIMIT 5
                        ");

                        while($row = $stmt->fetch(PDO::FETCH_ASSOC)){
                        ?>
                            <tr>
                                <td><?= $row['booking_id'] ?></td>
                                <td><?= $row['full_name'] ?></td>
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