<?php
session_start();

if (!isset($_SESSION['admin_id'])) {
    header("Location: ../authentication/admin_login.php");
    exit();
}

require_once "../config/Database.php";

$db = new Database();
$conn = $db->connect();

$sql = "SELECT * FROM vehicles";
$stmt = $conn->prepare($sql);
$stmt->execute();
$vehicles = $stmt->fetchAll(PDO::FETCH_ASSOC);

foreach ($vehicles as &$vehicle) {
    if (empty($vehicle['vehicle_name'])) {
        $vehicle['vehicle_name'] = trim(($vehicle['brand'] ?? '') . ' ' . ($vehicle['model'] ?? ''));
        if (trim($vehicle['vehicle_name']) === '') {
            $vehicle['vehicle_name'] = 'Unknown Vehicle';
        }
    }
    $vehicle['vehicle_id'] = $vehicle['vehicle_id'] ?? $vehicle['id'];
    $vehicle['registration_number'] = $vehicle['registration_number'] ?? '';
}
unset($vehicle);

if (isset($_POST['save'])) {
    $vehicleId = $_POST['vehicle_id'];
    $serviceDate = $_POST['service_date'];
    $description = $_POST['description'];
    $cost = $_POST['cost'];

    $sql = "INSERT INTO maintenance
            (vehicle_id, service_date,
             description, cost)
            VALUES (?,?,?,?)";

    $stmt = $conn->prepare($sql);
    $stmt->execute([
        $vehicleId,
        $serviceDate,
        $description,
        $cost
    ]);

    $sql = "UPDATE vehicles SET status='Maintenance' WHERE vehicle_id=?";
    $stmt = $conn->prepare($sql);
    $stmt->execute([$vehicleId]);

    header("Location: view_maintenance.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Maintenance</title>
    <link rel="stylesheet" href="../css/styles.css">
</head>
<body>
<div class="page-shell">
    <div class="auth-card">
        <h2>Add Vehicle Maintenance</h2>
        <a href="view_maintenance.php">Back to Maintenance</a>
        <br><br>
        <form method="POST">
            <label>Vehicle</label>
            <select name="vehicle_id" required>
                <option value="">Select Vehicle</option>
                <?php foreach ($vehicles as $vehicle): ?>
                    <option value="<?= htmlspecialchars($vehicle['vehicle_id'] ?? $vehicle['id'] ?? ''); ?>">
                        <?= htmlspecialchars($vehicle['vehicle_name']); ?> - <?= htmlspecialchars($vehicle['registration_number']); ?>
                    </option>
                <?php endforeach; ?>
            </select>
            
            <label>Service Date</label>
            <input type="date" name="service_date" required>
            
            <label>Description</label>
            <textarea name="description" required></textarea>
            
            <label>Cost</label>
            <input type="number" step="0.01" name="cost" required>
            
            <button name="save" type="submit" class="btn-primary">Save Maintenance</button>
        </form>
    </div>
</div>
</body>
</html>