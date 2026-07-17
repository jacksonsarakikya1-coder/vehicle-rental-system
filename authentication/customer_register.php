<?php
session_start();
$error = $_GET['error'] ?? null;
$input = $_SESSION['form_input'] ?? [];
unset($_SESSION['form_input']);
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Customer Registration</title>
    <link rel="stylesheet" href="../css/styles.css">
    <style>
        body {
            background: linear-gradient(135deg, #2563eb 0%, #3b82f6 45%, #dbeafe 100%);
            min-height: 100vh;
        }
    </style>
</head>
<body>
    <div class="page-shell">
        <div class="auth-card" style="max-width: 520px;">
            <div class="brand-header">
                <div class="brand-logo">VR</div>
                <div>
                    <h3>Vehicle Rental</h3>
                    <div class="muted">Create your Account</div>
                </div>
            </div>
            <h2>Join Today</h2>
            <p>Start booking premium vehicles with a seamless experience.</p>

            <?php if ($error): ?>
                <div class="notice" style="background-color: #fee2e2; border-color: #fca5a5; color: #991b1b;"><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>

            <form action="customer_register_process.php" method="POST">
                <input type="text" name="full_name" placeholder="Full Name" value="<?= htmlspecialchars($input['full_name'] ?? '') ?>" required>
                <input type="text" name="phone" placeholder="Phone Number" value="<?= htmlspecialchars($input['phone'] ?? '') ?>" required>
                <input type="email" name="email" placeholder="Email" value="<?= htmlspecialchars($input['email'] ?? '') ?>" required>
                <input type="text" name="driving_license" placeholder="Driving License" value="<?= htmlspecialchars($input['driving_license'] ?? '') ?>" required>
                <input type="text" name="username" placeholder="Username" value="<?= htmlspecialchars($input['username'] ?? '') ?>" required>
                <input type="password" name="password" placeholder="Password" required>
                <button type="submit" class="btn-primary">Register</button>
            </form>
            <p>Already have an account? <a href="customer_login.php">Login here</a>.</p>
        </div>
    </div>
</body>
</html>