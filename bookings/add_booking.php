<?php
session_start();

if (!isset($_SESSION['customer_id'])) {
    header("Location: ../authentication/customer_login.php");
    exit();
}

require_once "../config/Database.php";

$db = new Database();
$conn = $db->connect();

$customerId = $_SESSION['customer_id'];

$vehicles = $conn->query(
    "SELECT * FROM vehicles WHERE LOWER(TRIM(status)) = 'available'"
)->fetchAll(PDO::FETCH_ASSOC);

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

if (isset($_POST['book'])) {
    $vehicleId = $_POST['vehicle_id'];
    $bookingDate = date('Y-m-d');
    $pickupDate = $_POST['pickup_date'];
    $returnDate = $_POST['return_date'];

    // Get vehicle price per day
    $priceSql = "SELECT price_per_day FROM vehicles WHERE vehicle_id = ?";
    $priceStmt = $conn->prepare($priceSql);
    $priceStmt->execute([$vehicleId]);
    $vehiclePrice = $priceStmt->fetchColumn();

    // Calculate total price
    $pickup = new DateTime($pickupDate);
    $return = new DateTime($returnDate);
    $days = $return->diff($pickup)->days;
    $totalPrice = $days > 0 ? $days * $vehiclePrice : $vehiclePrice;

    $sql = "INSERT INTO bookings
            (customer_id,
             vehicle_id,
             booking_date,
             pickup_date,
             return_date,
             total_price,
             payment_status)
            VALUES (?,?,?,?,?,?,?)";

    $stmt = $conn->prepare($sql);
    $stmt->execute([
        $customerId,
        $vehicleId,
        $bookingDate,
        $pickupDate,
        $returnDate,
        $totalPrice,
        'Pending' // Default payment status
    ]);
    
    header('Location: my_bookings.php');
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Book Vehicle</title>
    <link rel="stylesheet" href="../css/styles.css">
</head>
<body>
    <div class="page-shell">
        <div class="auth-card">
            <h2>Book Vehicle</h2>
            <form method="POST">
                <label>Vehicle</label>
                <select name="vehicle_id" required>
                    <option value="">Select Vehicle</option>
                    <?php foreach ($vehicles as $vehicle): ?>
                        <option value="<?= htmlspecialchars($vehicle['vehicle_id'] ?? $vehicle['id'] ?? ''); ?>" <?= (isset($_GET['vehicle_id']) && $_GET['vehicle_id'] == ($vehicle['vehicle_id'] ?? $vehicle['id'])) ? 'selected' : '' ?>>
                            <?= htmlspecialchars($vehicle['vehicle_name']); ?> - <?= htmlspecialchars($vehicle['registration_number']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>

                <label>Pickup Date</label>
                <input type="date" name="pickup_date" required>

                <label>Return Date</label>
                <input type="date" name="return_date" required>

                <button name="book" type="submit">Book Vehicle</button>
            </form>
        </div>
    </div>
</body>
</html>