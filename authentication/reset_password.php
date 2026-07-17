<?php
session_start();

require_once __DIR__ . '/../config/bootstrap.php';

$token = $_GET['token'] ?? '';
$error = $_GET['error'] ?? null;

if (empty($token)) {
    header('Location: login.php?error=Invalid reset link.');
    exit();
}

$token_hash = hash('sha256', $token);

try {
    $db = new Database();
    $conn = $db->connect();
} catch (PDOException $e) {
    die("Database connection failed.");
}

$sql = "SELECT id FROM users WHERE reset_token = ? AND reset_token_expires > NOW()";
$stmt = $conn->prepare($sql);
$stmt->execute([$token_hash]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$user) {
    header('Location: login.php?error=' . urlencode('Reset link is invalid or has expired.'));
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Password - Vehicle Rental System</title>
    <link rel="stylesheet" href="../css/styles.css">
</head>
<body class="auth-page">

<div class="auth-card">
    <div class="brand-header">
        <div class="brand-logo">VR</div>
        <h3>Set New Password</h3>
    </div>
    <p>Please enter your new password below.</p>

    <?php if ($error): ?>
        <div class="notice" style="background-color: #fee2e2; border-color: #fca5a5; color: #991b1b;"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form action="reset_password_process.php" method="POST">
        <input type="hidden" name="token" value="<?= htmlspecialchars($token) ?>">
        
        <label for="password">New Password</label>
        <input type="password" id="password" name="password" required>

        <label for="password_confirm">Confirm New Password</label>
        <input type="password" id="password_confirm" name="password_confirm" required>

        <button type="submit" class="btn-primary">Reset Password</button>
    </form>
</div>

</body>
</html>