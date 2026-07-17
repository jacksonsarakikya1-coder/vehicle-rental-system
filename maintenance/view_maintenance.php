<?php
session_start();

if (!isset($_SESSION['admin_id'])) {
    header("Location: ../authentication/admin_login.php");
    exit();
}

require_once "../config/Database.php";

$db = new Database();
$conn = $db->connect();

$sql = "SELECT m.*,
               COALESCE(CONCAT(v.brand, ' ', v.model), 'Vehicle Deleted') AS vehicle_name,
               COALESCE(v.registration_number, 'N/A') AS registration_number
        FROM maintenance m
        LEFT JOIN vehicles v ON m.vehicle_id = v.vehicle_id";

$stmt = $conn->prepare($sql);
$stmt->execute();

$records = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Maintenance Records</title>
    <link rel="stylesheet" href="../css/styles.css">
</head>
<body>
<div class="page-shell">
    <div class="vehicles-wrapper">
        <div class="vehicles-header">
            <h2>Maintenance Records</h2>
            <a class="btn btn-primary" href="add_maintenance.php">Add Maintenance</a>
        </div>
        <div class="vehicles-card">
            <div class="table-wrap">
                <table>
                    <tr>
                        <th>Vehicle</th>
                        <th>Registration</th>
                        <th>Service Date</th>
                        <th>Description</th>
                        <th>Cost</th>
                        <th>Action</th>
                    </tr>
                    <?php foreach($records as $m): ?>
                    <tr>
                        <td><?= htmlspecialchars($m['vehicle_name']); ?></td>
                        <td><?= htmlspecialchars($m['registration_number']); ?></td>
                        <td><?= !empty($m['service_date']) ? htmlspecialchars(date('M d, Y', strtotime($m['service_date']))) : 'N/A'; ?></td>
                        <td><?= htmlspecialchars($m['description']); ?></td>
                        <td class="price-cell">TZS <?= number_format((float)($m['cost'] ?? 0), 2); ?></td>
                        <td>
                            <a href="edit_maintenance.php?maintenance_id=<?= htmlspecialchars($m['maintenance_id'] ?? ''); ?>">Edit</a> |
                            <a href="delete_maintenance.php?id=<?= htmlspecialchars($m['maintenance_id'] ?? ''); ?>" onclick="return confirm('Delete this record?')">Delete</a>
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