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
$bookingId = $_GET['booking_id'] ?? null;

if (!$bookingId) {
    header("Location: ../bookings/my_bookings.php?error=Booking not found");
    exit();
}
// Fetch booking details
$stmt = $conn->prepare("SELECT b.*, v.vehicle_name FROM bookings b JOIN vehicles v ON b.vehicle_id = v.vehicle_id WHERE b.booking_id = ? AND b.customer_id = ?");
$stmt->execute([$bookingId, $customerId]);
$booking = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$booking || $booking['payment_status'] !== 'Pending') {
    header("Location: ../bookings/my_bookings.php?error=Invalid booking or already paid");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['confirm_payment'])) {
    $paymentMethod = $_POST['payment_method'];
    $paymentDate = date('Y-m-d H:i:s');

    try {
        $conn->beginTransaction();

        // 1. Update booking payment status and booking status
        $updateBooking = $conn->prepare("UPDATE bookings SET payment_status = 'Paid', status = 'Confirmed' WHERE booking_id = ?");
        $updateBooking->execute([$bookingId]);

        // 2. Insert into payments table
        $insertPayment = $conn->prepare("INSERT INTO payments (booking_id, customer_id, amount, payment_method, payment_date) VALUES (?, ?, ?, ?, ?)");
        $insertPayment->execute([$bookingId, $customerId, $booking['total_price'], $paymentMethod, $paymentDate]);

        // 3. Update vehicle status to 'Booked'
        $updateVehicle = $conn->prepare("UPDATE vehicles SET status = 'Booked' WHERE vehicle_id = ?");
        $updateVehicle->execute([$booking['vehicle_id']]);

        $conn->commit();

        header("Location: ../bookings/my_bookings.php?success=Payment successful!");
        exit();
    } catch (Exception $e) {
        $conn->rollBack();
        $error = "Payment failed: " . $e->getMessage();
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Confirm Payment</title>
    <link rel="stylesheet" href="../css/styles.css">
</head>
<body>
<div class="page-shell">
    <div class="auth-card" style="max-width: 500px;">
        <h2>Confirm Your Payment</h2>
        <p>You are about to pay for your booking. Please review the details below.</p>

        <?php if (isset($error)): ?>
            <div class="notice" style="background-color: #fee2e2; border-color: #fca5a5; color: #991b1b;"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <div class="contact-card">
            <h3>Booking Summary</h3>
            <p><strong>Vehicle:</strong> <?= htmlspecialchars($booking['vehicle_name']) ?></p>
            <p><strong>Pickup:</strong> <?= htmlspecialchars(date('M d, Y', strtotime($booking['pickup_date']))) ?></p>
            <p><strong>Return:</strong> <?= htmlspecialchars(date('M d, Y', strtotime($booking['return_date']))) ?></p>
            <p><strong>Total Amount:</strong> TZS <?= number_format($booking['total_price'], 2) ?></p>
        </div>

        <form method="POST" style="margin-top: 20px;">
            <label for="payment_method">Select Payment Method</label>
            <select name="payment_method" id="payment_method" required>
                <option value="Credit Card">Credit Card</option>
                <option value="Mobile Money">Mobile Money</option>
                <option value="Bank Transfer">Bank Transfer</option>
            </select>

            <button type="submit" name="confirm_payment" class="btn-primary">Pay TZS <?= number_format($booking['total_price'], 2) ?></button>
        </form>
        <p style="text-align: center; margin-top: 12px;"><a href="../bookings/my_bookings.php">Cancel and go back</a></p>
    </div>
</div>
</body>
</html>