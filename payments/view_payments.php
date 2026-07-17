<?php
session_start();

if (!isset($_SESSION['admin_id'])) {
    header('Location: ../authentication/admin_login.php');
    exit();
}

require_once '../config/Database.php';

$db = new Database();
$conn = $db->connect();

$stmt = $conn->query("SELECT p.id, u.full_name AS customer_name, p.amount, p.payment_method, p.payment_date FROM payments p JOIN users u ON p.customer_id = u.id ORDER BY p.payment_date DESC");
$payments = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Payments</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-4">
    <h2>Payments</h2>
    <a href="../dashboard/admin_dashboard.php">Back to Dashboard</a>
    <table class="table table-bordered mt-3">
        <thead>
            <tr>
                <th>ID</th>
                <th>Customer</th>
                <th>Amount</th>
                <th>Method</th>
                <th>Date</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($payments as $payment): ?>
                <tr>
                    <td><?= htmlspecialchars($payment['id']) ?></td>
                    <td><?= htmlspecialchars($payment['customer_name']) ?></td>
                    <td><?= htmlspecialchars($payment['amount']) ?></td>
                    <td><?= htmlspecialchars($payment['payment_method']) ?></td>
                    <td><?= htmlspecialchars($payment['payment_date']) ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
</body>
</html>
