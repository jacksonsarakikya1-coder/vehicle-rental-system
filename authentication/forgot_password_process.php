<?php
session_start();

require_once __DIR__ . '/../config/bootstrap.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: forgot_password.php');
    exit();
}

try {
    $db = new Database();
    $conn = $db->connect();
} catch (PDOException $e) {
    header('Location: forgot_password.php?error=' . urlencode('Database connection failed.'));
    exit();
}

$email = trim($_POST['email'] ?? '');

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    header('Location: forgot_password.php?error=' . urlencode('Please enter a valid email address.'));
    exit;
}

$sql = "SELECT id FROM users WHERE email = ? AND role = 'customer'";
$stmt = $conn->prepare($sql);
$stmt->execute([$email]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if ($user) {
    // Generate a secure token
    $token = bin2hex(random_bytes(32));
    $token_hash = hash('sha256', $token);
    $expiry = date('Y-m-d H:i:s', time() + 3600); // 1 hour expiry

    $updateSql = "UPDATE users SET reset_token = ?, reset_token_expires = ? WHERE id = ?";
    $updateStmt = $conn->prepare($updateSql);
    $updateStmt->execute([$token_hash, $expiry, $user['id']]);

    // In a real application, you would email this link.
    // For this demo, we'll show it in the success message.
    $resetLink = "http://localhost/vehicle_rental_system/authentication/reset_password.php?token=" . $token;
    
    $message = "A password reset link has been generated. In a real app, this would be emailed. For the demo, click here: <a href='{$resetLink}'>Reset Password</a>";
    header('Location: forgot_password.php?success=' . urlencode($message));
    exit();
}

// Show a generic message to prevent user enumeration
header('Location: forgot_password.php?success=' . urlencode('If an account with that email exists, a reset link has been sent.'));
exit();