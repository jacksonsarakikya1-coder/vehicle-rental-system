<?php
session_start();

if (!isset($_SESSION['admin_id'])) {
    header("Location: ../authentication/admin_login.php");
    exit();
}

require_once "../config/Database.php";

$db = new Database();
$conn = $db->connect();

if (isset($_POST['add_vehicle'])) {
    $image_url = null;

    // Handle file upload
    if (isset($_FILES['image_file']) && $_FILES['image_file']['error'] === UPLOAD_ERR_OK) {
        $uploadDir = '../uploads/';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }

        $fileName = uniqid() . '-' . basename($_FILES['image_file']['name']);
        $targetPath = $uploadDir . $fileName;

        if (move_uploaded_file($_FILES['image_file']['tmp_name'], $targetPath)) {
            // Store relative path from the web root, assuming `uploads` is in the parent directory of `vehicles`
            $image_url = 'uploads/' . $fileName;
        }
    }

    $vehicle_name = $_POST['vehicle_name'];
    $brand = $_POST['brand'];
    $model = $_POST['model'];
    $registration_number = $_POST['registration_number'];
    $vehicle_type = $_POST['vehicle_type'];
    $price_per_day = $_POST['price_per_day'];
    $status = $_POST['status'];
    $description = $_POST['description'];

    $sql = "INSERT INTO vehicles
    (vehicle_name, brand, model, registration_number, image_url,
    vehicle_type, price_per_day, status, description)

    VALUES (?,?,?,?,?,?,?,?,?)";

    $stmt = $conn->prepare($sql);

    $stmt->execute([
        $vehicle_name,
        $brand,
        $model,
        $registration_number,
        $image_url,
        $vehicle_type,
        $price_per_day,
        $status,
        $description
    ]);

    header("Location: view_vehicles.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Vehicle</title>
    <link rel="stylesheet" href="../css/styles.css">
</head>
<body>

<div class="page-shell">
    <div class="auth-card">
        <h2>Add New Vehicle</h2>
        <a href="view_vehicles.php">Back to Vehicles</a>
        <br><br>
        <form method="POST" action="add_vehicle.php" enctype="multipart/form-data">
            <label>Vehicle Name</label>
            <input type="text" name="vehicle_name" placeholder="e.g., Toyota Corolla" required>

            <label>Brand</label>
            <input type="text" name="brand" placeholder="e.g., Toyota" required>

            <label>Model</label>
            <input type="text" name="model" placeholder="e.g., Corolla" required>

            <label>Registration Number</label>
            <input type="text" name="registration_number" placeholder="e.g., T123 ABC" required>

            <label>Image</label>
            <input type="file" name="image_file">

            <label>Vehicle Type</label>
            <input type="text" name="vehicle_type" placeholder="e.g., Sedan" required>

            <label>Price Per Day (TZS)</label>
            <input type="number" step="0.01" name="price_per_day" placeholder="e.g., 70000.00" required>

            <label>Status</label>
            <select name="status">
                <option value="Available">Available</option>
                <option value="Rented">Rented</option>
                <option value="Booked">Booked</option>
                <option value="Maintenance">Maintenance</option>
            </select>

            <label>Description</label>
            <textarea name="description" placeholder="A brief description of the vehicle..."></textarea>

            <br>

            <button type="submit" name="add_vehicle" class="btn-primary">
                Save Vehicle
            </button>
        </form>
    </div>
</div>


</body>
</html>