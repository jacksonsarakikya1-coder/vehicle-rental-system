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

$stmt = $conn->prepare('SELECT id, full_name, phone, email, driving_license, username FROM users WHERE id = ?');
$stmt->execute([$customerId]);
$customer = $stmt->fetch(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile</title>
    <link rel="stylesheet" href="../css/styles.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #eaf3ff 0%, #dbeafe 100%);
            min-height: 100vh;
            color: #0f172a;
        }

        .profile-wrapper {
            max-width: 760px;
            margin: 40px auto;
            padding: 24px;
        }

        .profile-card {
            background: linear-gradient(135deg, #ffffff 0%, #f4f9ff 100%);
            border-radius: 20px;
            padding: 28px;
            box-shadow: 0 16px 40px rgba(37, 99, 235, 0.16);
            border: 1px solid #bfdbfe;
        }

        .profile-actions {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
            margin: 12px 0 20px;
        }

        .profile-actions a {
            text-decoration: none;
        }

        .btn-primary {
            background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%);
            border: none;
            color: white;
        }

        .btn-secondary {
            background: white;
            color: #1d4ed8;
            border: 1px solid #93c5fd;
        }

        h2 {
            color: #1d4ed8;
        }
    </style>
</head>
<body>
<div class="profile-wrapper">
    <h2>My Profile</h2>
    <div class="profile-actions">
        <a class="btn btn-secondary" href="../dashboard/customer_dashboard.php">Back to Dashboard</a>
        <a class="btn btn-primary" href="edit_profile.php">Edit Profile</a>
    </div>

    <?php if ($customer): ?>
        <div class="profile-card">
            <p><strong>Full Name:</strong> <?= htmlspecialchars($customer['full_name']) ?></p>
            <p><strong>Email:</strong> <?= htmlspecialchars($customer['email']) ?></p>
            <p><strong>Phone:</strong> <?= htmlspecialchars($customer['phone']) ?></p>
            <p><strong>Driving License:</strong> <?= htmlspecialchars($customer['driving_license']) ?></p>
            <p><strong>Username:</strong> <?= htmlspecialchars($customer['username']) ?></p>
        </div>
    <?php else: ?>
        <p>Customer not found.</p>
    <?php endif; ?>
</div>
</body>
</html>
