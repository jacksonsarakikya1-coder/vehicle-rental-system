<?php
session_start();

if (!isset($_SESSION['admin_id'])) {
    header("Location: ../authentication/admin_login.php");
    exit();
}

require_once "../config/Database.php";

$db = new Database();
$conn = $db->connect();

$id = $_GET['maintenance_id'] ?? 0;

if (!$id) {
    header("Location: view_maintenance.php");
    exit();
}

$sql = "SELECT m.*, CONCAT(v.brand, ' ', v.model) AS vehicle_name
        FROM maintenance m
        JOIN vehicles v ON m.vehicle_id = v.vehicle_id
        WHERE m.maintenance_id = ?";
$stmt = $conn->prepare($sql);
$stmt->execute([$id]);
$maintenance = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$maintenance) {
    die("Maintenance record not found.");
}

if (isset($_POST['update_maintenance'])) {
    $service_date = $_POST['service_date'];
    $description = $_POST['description'];
    $cost = $_POST['cost'];

    $updateSql = "UPDATE maintenance SET service_date = ?, description = ?, cost = ? WHERE maintenance_id = ?";
    $updateStmt = $conn->prepare($updateSql);
    $updateStmt->execute([$service_date, $description, $cost, $id]);

    header("Location: view_maintenance.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Maintenance Record</title>
    <link rel="stylesheet" href="../css/styles.css">
</head>
<body>

<div class="page-shell">
    <div class="auth-card">
        <h2>Edit Maintenance Record</h2>
        <p>Vehicle: <strong><?= htmlspecialchars($maintenance['vehicle_name']); ?></strong></p>
        <a href="view_maintenance.php">Back to Maintenance List</a>
        <br><br>
        <form method="POST">
            <label for="service_date">Service Date</label>
            <input type="date" id="service_date" name="service_date" value="<?= htmlspecialchars($maintenance['service_date']); ?>" required>

            <label for="description">Description</label>
            <textarea id="description" name="description" required><?= htmlspecialchars($maintenance['description']); ?></textarea>

            <label for="cost">Cost (TZS)</label>
            <input type="number" id="cost" name="cost" step="0.01" value="<?= htmlspecialchars($maintenance['cost']); ?>" required>

            <br>

            <button type="submit" name="update_maintenance" class="btn-primary">
                Update Record
            </button>
        </form>
    </div>
</div>

</body>
</html>