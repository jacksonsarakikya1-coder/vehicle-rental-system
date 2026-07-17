<?php
session_start();

if (!isset($_SESSION['customer_id'])) {
    header('Location: ../authentication/customer_login.php');
    exit();
}

require_once "../config/Database.php";

$db = new Database();
$conn = $db->connect();

$booking_id = (int)($_GET['booking_id'] ?? 0);
$customer_id = (int)$_SESSION['customer_id'];

if ($booking_id <= 0) {
    header("Location: ../bookings/my_bookings.php");
    exit();
}

// Fetch booking details to ensure it belongs to the logged-in customer
$sql = "SELECT b.*, COALESCE(v.vehicle_name, CONCAT(v.brand, ' ', v.model)) AS vehicle_name
        FROM bookings b
        JOIN vehicles v ON b.vehicle_id = v.vehicle_id
        WHERE b.booking_id = ? AND b.customer_id = ?";
$stmt = $conn->prepare($sql);
$stmt->execute([$booking_id, $customer_id]);
$booking = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$booking) {
    header("Location: ../bookings/my_bookings.php?error=Booking not found or you do not have permission to view it.");
    exit();
}

// If booking is already paid, redirect
if (($booking['payment_status'] ?? '') !== 'Pending') {
    header("Location: ../bookings/my_bookings.php?error=This booking has already been paid for.");
    exit();
}

$error = null;


// Handle payment form submission
// Support both button names in case older UI posts different fields.
$isSubmit = ($_SERVER['REQUEST_METHOD'] === 'POST') && (
    isset($_POST['process_payment']) || isset($_POST['confirm_payment'])
);

if ($isSubmit) {
    $payment_method = trim($_POST['payment_method'] ?? '');

    if (empty($payment_method)) {
        $error = "Please select a payment method.";
    } else {
        $amount = (float)$booking['total_price'];
        $payment_date = date('Y-m-d H:i:s');

        try {
            $conn->beginTransaction();

            // Insert payment record
            $insertSql = "INSERT INTO payments (booking_id, customer_id, amount, payment_method, payment_date)
                          VALUES (?, ?, ?, ?, ?)";
            $insertStmt = $conn->prepare($insertSql);
            $insertStmt->execute([$booking_id, $customer_id, $amount, $payment_method, $payment_date]);

            // Update booking status to 'Paid' and 'Confirmed'
            $updateSql = "UPDATE bookings SET payment_status = 'Paid', status = 'Confirmed' WHERE booking_id = ?";
            $updateStmt = $conn->prepare($updateSql);
            $updateStmt->execute([$booking_id]);

            // Update vehicle status to 'Booked'
            $vehicleId = (int)$booking['vehicle_id'];
            $updateVehicleSql = "UPDATE vehicles SET status = 'Booked' WHERE vehicle_id = ?";
            $updateVehicleStmt = $conn->prepare($updateVehicleSql);
            $updateVehicleStmt->execute([$vehicleId]);

            $conn->commit();

            header("Location: ../bookings/my_bookings.php?success=Payment was successful!");
            exit();
        } catch (Exception $e) {
            $conn->rollBack();
            $error = "An error occurred during payment. Please try again.";
        }
    }
}

// If this page is hit via GET (or after validation error), show a consistent payment form.
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Make Payment</title>
    <link rel="stylesheet" href="../css/styles.css">
</head>
<body>
<div class="page-shell">
    <div class="auth-card" style="max-width: 550px;">
        <h2>Make Payment</h2>
        <p>Complete the payment for your booking.</p>
        <a href="../bookings/my_bookings.php">Back to My Bookings</a>
        <br><br>

        <?php if ($error): ?>
            <div class="notice" style="background-color: #fee2e2; border-color: #fca5a5; color: #991b1b; margin-bottom: 16px;">
                <?= htmlspecialchars($error) ?>
            </div>
        <?php endif; ?>

        <div class="booking-summary" style="padding: 16px; border: 1px solid var(--border); border-radius: 12px; background: var(--surface-alt);">
            <h4>Booking Summary</h4>
            <p><strong>Booking ID:</strong> #<?= htmlspecialchars($booking['booking_id']); ?></p>
            <p><strong>Vehicle:</strong> <?= htmlspecialchars($booking['vehicle_name']); ?></p>
            <p><strong>Pickup:</strong> <?= htmlspecialchars(date('M d, Y', strtotime($booking['pickup_date']))); ?></p>
            <p><strong>Return:</strong> <?= htmlspecialchars(date('M d, Y', strtotime($booking['return_date']))); ?></p>
            <p><strong>Total Amount:</strong> TZS <?= htmlspecialchars(number_format($booking['total_price'], 2)); ?></p>
        </div>

        <form method="POST" style="margin-top: 20px;">
            <label for="payment_method">Select Payment Method</label>
            <select name="payment_method" id="payment_method" required>
                <option value="">-- Choose Method --</option>
                <option value="T-Pesa">T-Pesa</option>
                <option value="M-Pesa">M-Pesa</option>
                <option value="Airtel Money">Airtel Money</option>
                <option value="Credit Card">Credit Card</option>
            </select>

            <br><br>

            <button type="submit" name="process_payment" class="btn-primary">
                Pay TZS <?= htmlspecialchars(number_format($booking['total_price'], 2)); ?>
            </button>
        </form>
    </div>
</div>
</body>
</html>
