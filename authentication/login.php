<?php
session_start();

// Redirect if already logged in
if (isset($_SESSION['admin_id'])) {
    header('Location: ../dashboard/admin_dashboard.php');
    exit();
}
if (isset($_SESSION['customer_id'])) {
    header('Location: ../dashboard/customer_dashboard.php');
    exit();
}

$error = $_GET['error'] ?? '';
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Vehicle Rental System</title>
    <link rel="stylesheet" href="../css/styles.css">
</head>
<body class="auth-page">

<div class="auth-card">
    <div class="brand-header">
        <div class="brand-logo">VR</div>
        <h3>Vehicle Rental Login</h3>
    </div>
    <p>Please enter your credentials to log in.</p>

    <?php if ($error): ?>
        <div class="notice" style="background-color: #fee2e2; border-color: #fca5a5; color: #991b1b;"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form action="login_process.php" method="POST">
        <div style="margin-bottom: 16px;">
            <label style="margin-bottom: 8px; display: block;">Login as</label>
            <div style="display: flex; gap: 20px;">
                <label style="display: flex; align-items: center; gap: 6px;">
                    <input type="radio" name="role" value="customer" checked> Customer
                </label>
                <label style="display: flex; align-items: center; gap: 6px;">
                    <input type="radio" name="role" value="admin"> Admin
                </label>
            </div>
        </div>

        <label for="username">Username</label>
        <input type="text" id="username" name="username" required>

        <label for="password">Password</label>
        <input type="password" id="password" name="password" required>

        <button type="submit" class="btn-primary">Login</button>
    </form>
    <div style="text-align: center; margin-top: 16px; display: flex; justify-content: space-between; align-items: center;">
        <a href="forgot_password.php">Forgot Password?</a>
        <span>Don't have an account? <a href="customer_register.php">Register here</a></span>
    </div>
</div>

</body>
</html>