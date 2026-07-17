<?php
$error = $_GET['error'] ?? null;
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Customer Login</title>
    <link rel="stylesheet" href="../css/styles.css">
</head>
<body>
    <div class="page-shell auth-page">
        <div class="auth-card">
            <div class="brand-header">
                <div class="brand-logo">VR</div>
                <div>
                    <h3>Vehicle Rental</h3>
                    <div class="muted">Rentals & Bookings</div>
                </div>
            </div>
            <span class="badge">Welcome back</span>
            <h2>Customer Login</h2>
            <p>Access your rentals and bookings in one polished dashboard.</p>

            <?php if ($error): ?>
                <div class="notice" style="background-color: #fee2e2; border-color: #fca5a5; color: #991b1b;"><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>

            <form action="customer_login_process.php" method="POST">
                <input type="text" name="username" placeholder="Username" required>
                <input type="password" name="password" placeholder="Password" required>
                <button type="submit" class="btn-primary">Login</button>
            </form>
            <p>Don't have an account? <a href="customer_register.php">Register here</a>.</p>
        </div>
    </div>
</body>
</html>