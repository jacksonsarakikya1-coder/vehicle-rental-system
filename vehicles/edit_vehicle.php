<?php
session_start();

require_once "../config/Database.php";

if (!isset($_SESSION['admin_id'])) {
    header("Location: ../authentication/admin_login.php");
    exit();
}


$db = new Database();
$conn = $db->connect();

$id = $_GET['vehicle_id'] ?? null;

if (!$id) {
    header("Location: view_vehicles.php");
    exit();
}

$sql = "SELECT * FROM vehicles WHERE vehicle_id=?";
$stmt = $conn->prepare($sql);
$stmt->execute([$id]);

$vehicle = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$vehicle) {
    die("Vehicle not found.");
}

if (empty($vehicle['vehicle_name'])) {
    $vehicle['vehicle_name'] = trim(($vehicle['brand'] ?? '') . ' ' . ($vehicle['model'] ?? ''));
    if ($vehicle['vehicle_name'] === '') {
        $vehicle['vehicle_name'] = 'Unknown Vehicle';
    }
}

if (isset($_POST['update'])) {
    $image_url = $vehicle['image_url']; // Keep old image by default

    // Handle new file upload
    if (isset($_FILES['image_file']) && $_FILES['image_file']['error'] === UPLOAD_ERR_OK) {
        $uploadDir = '../uploads/';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }

        $fileName = uniqid() . '-' . basename($_FILES['image_file']['name']);
        $targetPath = $uploadDir . $fileName;

        if (move_uploaded_file($_FILES['image_file']['tmp_name'], $targetPath)) {
            // Delete old image if it exists and is not a placeholder
            if ($image_url && file_exists('../' . $image_url) && strpos($image_url, 'placehold.co') === false) {
                unlink('../' . $image_url);
            }
            $image_url = 'uploads/' . $fileName;
        }
    }

    $sql = "UPDATE vehicles SET

    vehicle_name=?,
    brand=?,
    model=?,
    registration_number=?,
    image_url=?,
    vehicle_type=?,
    price_per_day=?,
    status=?,
    description=?

    WHERE vehicle_id=?";

    $stmt = $conn->prepare($sql);

    $stmt->execute([

        $_POST['vehicle_name'],
        $_POST['brand'],
        $_POST['model'],
        $_POST['registration_number'],
        $image_url,
        $_POST['vehicle_type'],
        $_POST['price_per_day'],
        $_POST['status'],
        $_POST['description'],
        $id
    ]);

    header("Location: view_vehicles.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Vehicle</title>
    <link rel="stylesheet" href="../css/styles.css">
    <style>
        body {
            /* Add a background image with a semi-transparent overlay */
            background-image: 
                linear-gradient(rgba(238, 246, 255, 0.9), rgba(248, 251, 255, 0.9)),
                url('https://placehold.co/1920x1080/e0e7ff/3730a3?text=Cruiser');
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
        }
    </style>
</head>
<body>

<div class="page-shell">
    <div class="auth-card">
        <h2>Edit Vehicle</h2>
        <a href="view_vehicles.php">Back to Vehicles</a>
        <br><br>
        <form method="POST" enctype="multipart/form-data">

            <label>Vehicle Name</label>
            <input type="text" name="vehicle_name" value="<?= htmlspecialchars($vehicle['vehicle_name'] ?? ''); ?>">

            <label>Brand</label>
            <input type="text" name="brand" value="<?= htmlspecialchars($vehicle['brand'] ?? ''); ?>">

            <label>Model</label>
            <input type="text" name="model" value="<?= htmlspecialchars($vehicle['model'] ?? ''); ?>">

            <label>Registration Number</label>
            <input type="text" name="registration_number" value="<?= htmlspecialchars($vehicle['registration_number'] ?? ''); ?>">

            <label>Current Image</label>
            <?php if (!empty($vehicle['image_url'])): ?>
                <img src="../<?= htmlspecialchars($vehicle['image_url']); ?>" alt="Vehicle Image" style="max-width: 150px; border-radius: 8px; margin-bottom: 12px;">
            <?php endif; ?>
            <input type="file" name="image_file">

            <label>Vehicle Type</label>
            <input type="text" name="vehicle_type" value="<?= htmlspecialchars($vehicle['vehicle_type'] ?? ''); ?>">

            <label>Price Per Day</label>
            <input type="number" step="0.01" name="price_per_day" value="<?= htmlspecialchars($vehicle['price_per_day'] ?? ''); ?>">

            <label>Status</label>
            <select name="status">
                <option value="Available" <?= ($vehicle['status'] ?? '') === 'Available' ? 'selected' : '' ?>>Available</option>
                <option value="Rented" <?= ($vehicle['status'] ?? '') === 'Rented' ? 'selected' : '' ?>>Rented</option>
                <option value="Booked" <?= ($vehicle['status'] ?? '') === 'Booked' ? 'selected' : '' ?>>Booked</option>
                <option value="Maintenance" <?= ($vehicle['status'] ?? '') === 'Maintenance' ? 'selected' : '' ?>>Maintenance</option>
            </select>

            <label>Description</label>
            <textarea name="description"><?= htmlspecialchars($vehicle['description'] ?? ''); ?></textarea>

            <br>

            <button name="update" type="submit" class="btn-primary">
                Update Vehicle
            </button>

        </form>
    </div>
</div>

</body>
</html>