<?php
session_start();

require_once __DIR__ . '/../config/bootstrap.php';

try {
    $db = new Database();
    $conn = $db->connect();
} catch (PDOException $e) {
    if ($e->getCode() === 2002) {
        $_SESSION['form_input'] = $_POST;
        header('Location: customer_register.php?error=' . urlencode('Cannot connect to the database. Please ensure the database server is running.'));
        exit();
    }
    throw $e;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: customer_register.php');
    exit();
}

$full_name = trim($_POST['full_name'] ?? '');
$phone = trim($_POST['phone'] ?? '');
$email = trim($_POST['email'] ?? '');
$driving_license = trim($_POST['driving_license'] ?? '');
$username = trim($_POST['username'] ?? '');
$password = $_POST['password'] ?? '';

function redirect_with_error(string $message, array $input): void
{
    $_SESSION['form_input'] = $input;
    header("Location: customer_register.php?error=" . urlencode($message));
    exit();
}

if (!$full_name || !$email || !$username || !$password) {
    redirect_with_error("Please fill in all required fields.", $_POST);
}

$checkSql = "SELECT id FROM users WHERE username = ? OR email = ?";
$checkStmt = $conn->prepare($checkSql);
$checkStmt->execute([$username, $email]);

if ($checkStmt->fetch(PDO::FETCH_ASSOC)) {
    redirect_with_error("A user with that username or email already exists.", $_POST);
}

// Clear form input on success
if (isset($_SESSION['form_input'])) {
    unset($_SESSION['form_input']);
}

$hashedPassword = password_hash($password, PASSWORD_DEFAULT);

$sql = "INSERT INTO users
    (full_name, phone, email, driving_license, username, password, role)
    VALUES (?, ?, ?, ?, ?, ?, 'customer')";

$stmt = $conn->prepare($sql);
$stmt->execute([
    $full_name,
    $phone,
    $email,
    $driving_license,
    $username,
    $hashedPassword
]);

header('Location: customer_login.php');
exit();
?>