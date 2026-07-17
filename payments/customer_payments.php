<?php
session_start();

if (!isset($_SESSION['customer_id'])) {
    header('Location: ../authentication/customer_login.php');
    exit();
}

require_once '../config/Database.php';

$db = new Database();
$conn = $db->connect();

$customerId = $_SESSION['customer_id'];

$stmt = $conn->prepare('SELECT id, amount, payment_method, payment_date FROM payments WHERE customer_id = ? ORDER BY payment_date DESC');
$stmt->execute([$customerId]);
$payments = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html>
<head>
    <title>My Payments</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #eef6ff 0%, #f8fbff 100%);
        }
    </style>
</head>
<body>
<div class="container mt-4">
    <h2>My Payments</h2>
    <a href="../dashboard/customer_dashboard.php">Back to Dashboard</a>
    <table class="table table-bordered mt-3">
        <thead>
            <tr>
                <th>ID</th>
                <th>Amount</th>
                <th>Method</th>
                <th>Date</th>
            </tr>
        </thead>
        <tbody>
            <?php if (count($payments) === 0): ?>
                <tr>
                    <td colspan="4" class="text-center">No payment records found.</td>
                </tr>
            <?php else: ?>
                <?php foreach ($payments as $payment): ?>
                    <tr>
                        <td><?= htmlspecialchars($payment['id']) ?></td>
                        <td><?= htmlspecialchars($payment['amount']) ?></td>
                        <td><?= htmlspecialchars($payment['payment_method']) ?></td>
                        <td><?= htmlspecialchars($payment['payment_date']) ?></td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>
</body>
</html>
