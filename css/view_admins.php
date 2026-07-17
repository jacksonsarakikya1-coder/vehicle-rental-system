<?php
session_start();

if (!isset($_SESSION['admin_id'])) {
    header("Location: ../authentication/admin_login.php");
    exit();
}

require_once "../config/Database.php";

$db = new Database();
$conn = $db->connect();

$stmt = $conn->query("SELECT admin_id, full_name, username, email, created_at FROM admins ORDER BY created_at DESC");
$admins = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Admins</title>
    <link rel="stylesheet" href="../css/styles.css">
</head>
<body>
    <div class="dashboard-shell">
        <aside class="sidebar">
            <h3>🚗 Admin Panel</h3>
            <a href="../dashboard/admin_dashboard.php">Dashboard</a>
            <a href="../vehicles/view_vehicles.php">Vehicles</a>
            <a href="../bookings/view_bookings.php">Bookings</a>
            <a href="../rentals/view_rentals.php">Rentals</a>
            <a href="../payments/view_payments.php">Payments</a>
            <a href="../maintenance/view_maintenance.php">Maintenance</a>
            <a href="view_admins.php">Manage Admins</a>
            <a href="../reports/reports.php">Reports</a>
            <a href="../authentication/logout.php">Logout</a>
        </aside>

        <main class="main-panel">
            <div class="vehicles-header">
                <h2>Manage Admins</h2>
                <!-- <a class="btn btn-primary" href="add_admin.php">Add New Admin</a> -->
            </div>

            <div class="table-card">
                <div class="table-wrap">
                    <table>
                        <thead>
                            <tr>
                                <th>Full Name</th>
                                <th>Username</th>
                                <th>Email</th>
                                <th>Date Added</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($admins as $admin): ?>
                                <tr>
                                    <td><?= htmlspecialchars($admin['full_name']); ?></td>
                                    <td><?= htmlspecialchars($admin['username']); ?></td>
                                    <td><?= htmlspecialchars($admin['email']); ?></td>
                                    <td><?= htmlspecialchars(date('M d, Y', strtotime($admin['created_at']))); ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </main>
    </div>
</body>
</html>