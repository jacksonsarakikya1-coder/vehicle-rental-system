<?php
session_start();

if (!isset($_SESSION['admin_id']) && !isset($_SESSION['customer_id'])) {
    header("Location: ../authentication/customer_login.php");
    exit();
}

require_once "../config/Database.php";

$id = $_GET['vehicle_id'] ?? 0;

if (!$id) {
    die('Vehicle ID is required.');
}

$db = new Database();
$conn = $db->connect();

$sql = "SELECT * FROM vehicles WHERE vehicle_id = ?";
$stmt = $conn->prepare($sql);
$stmt->execute([$id]);

$vehicle = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$vehicle) {
    die('Vehicle not found.');
}

if (empty($vehicle['vehicle_name'])) {
    $vehicle['vehicle_name'] = trim(($vehicle['brand'] ?? '') . ' ' . ($vehicle['model'] ?? ''));
    if ($vehicle['vehicle_name'] === '') {
        $vehicle['vehicle_name'] = 'Unknown Vehicle';
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Vehicle Details</title>
    <link rel="stylesheet" href="../css/styles.css">
</head>
<body>
    <div class="page-shell">
        <div class="auth-card">
            <h2>Vehicle Details</h2>
            <a href="view_vehicles.php">Back to Vehicles</a>
            <br><br>
            <table class="table-details">
                <tr><th>ID</th><td><?= htmlspecialchars($vehicle['vehicle_id']); ?></td></tr>
                <tr><th>Name</th><td><?= htmlspecialchars($vehicle['vehicle_name']); ?></td></tr>
                <tr><th>Brand</th><td><?= htmlspecialchars($vehicle['brand']); ?></td></tr>
                <tr><th>Model</th><td><?= htmlspecialchars($vehicle['model']); ?></td></tr>
                <tr><th>Registration</th><td><?= htmlspecialchars($vehicle['registration_number'] ?? 'N/A'); ?></td></tr>
                <tr><th>Price per Day</th><td>TZS <?= number_format($vehicle['price_per_day'], 2); ?></td></tr>
                <tr><th>Status</th><td><?= htmlspecialchars($vehicle['status']); ?></td></tr>
                <tr><th>Description</th><td><?= htmlspecialchars($vehicle['description'] ?? 'No description.'); ?></td></tr>
            </table>
        </div>
    </div>
</body>
</html>