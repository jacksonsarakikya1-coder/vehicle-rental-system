<?php
session_start();
$error = $_GET['error'] ?? null;

if (isset($_SESSION['admin_id'])) {
    header("Location: ../dashboard/admin_dashboard.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login</title>
    <link rel="stylesheet" href="../css/styles.css">
</head>
<body>
    <div class="page-shell auth-page">
        <div class="auth-card">
            <div class="brand-header">
                <div class="brand-logo">VR</div>
                <div>
                    <h3>Vehicle Rental</h3>
                    <div class="muted">Admin Panel</div>
                </div>
            </div>
            <h2>Administrator Login</h2>
            <p>Access the management dashboard to oversee operations.</p>

            <?php if ($error): ?>
                <div class="notice" style="background-color: #fee2e2; border-color: #fca5a5; color: #991b1b;"><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>

            <form action="admin_login_process.php" method="POST">
                <input type="text" name="username" placeholder="Username" required>
                <input type="password" name="password" placeholder="Password" required>
                <button type="submit" class="btn-primary">Login</button>
            </form>
        </div>
    </div>
</body>
</html>