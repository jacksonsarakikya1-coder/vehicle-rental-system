<?php
session_start();
$error = $_GET['error'] ?? null;
$success = $_GET['success'] ?? null;
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Forgot Password - Vehicle Rental System</title>
    <link rel="stylesheet" href="../css/styles.css">
</head>
<body class="auth-page">

<div class="auth-card">
    <div class="brand-header">
        <div class="brand-logo">VR</div>
        <h3>Reset Password</h3>
    </div>
    <p>Enter your email address and we'll send you a link to reset your password.</p>

    <?php if ($error): ?>
        <div class="notice" style="background-color: #fee2e2; border-color: #fca5a5; color: #991b1b;"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <?php if ($success): ?>
        <div class="notice" style="background-color: #dcfce7; border-color: #86efac; color: #166534;"><?= htmlspecialchars($success) ?></div>
    <?php endif; ?>

    <form action="forgot_password_process.php" method="POST">
        <label for="email">Email Address</label>
        <input type="email" id="email" name="email" required>

        <button type="submit" class="btn-primary">Send Reset Link</button>
    </form>
    <p style="text-align: center; margin-top: 16px;"><a href="login.php">Back to Login</a></p>
</div>

</body>
</html>