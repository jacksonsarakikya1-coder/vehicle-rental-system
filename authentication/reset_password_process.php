<?php
session_start();

require_once __DIR__ . '/../config/bootstrap.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: login.php');
    exit();
}

$token = $_POST['token'] ?? '';
$password = $_POST['password'] ?? '';
$password_confirm = $_POST['password_confirm'] ?? '';

if (empty($token) || empty($password) || empty($password_confirm)) {
    header('Location: reset_password.php?token=' . urlencode($token) . '&error=' . urlencode('All fields are required.'));
    exit();
}

if ($password !== $password_confirm) {
    header('Location: reset_password.php?token=' . urlencode($token) . '&error=' . urlencode('Passwords do not match.'));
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

$hashedPassword = password_hash($password, PASSWORD_DEFAULT);

// Update password and clear the reset token
$updateSql = "UPDATE users SET password = ?, reset_token = NULL, reset_token_expires = NULL WHERE id = ?";
$updateStmt = $conn->prepare($updateSql);
$updateStmt->execute([$hashedPassword, $user['id']]);

header('Location: login.php?success=' . urlencode('Your password has been reset successfully. You can now log in.'));
exit();