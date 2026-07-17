<?php
session_start();

require_once __DIR__ . '/../config/bootstrap.php';

try {
    $db = new Database();
    $conn = $db->connect();
} catch (PDOException $e) {
    if ($e->getCode() === 2002) {
        header('Location: customer_login.php?error=' . urlencode('Cannot connect to the database. Please ensure the database server is running.'));
        exit();
    }
    throw $e;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: customer_login.php');
    exit();
}

$username = trim($_POST['username'] ?? '');
$password = $_POST['password'] ?? '';

if (!$username || !$password) {
    header('Location: customer_login.php?error=' . urlencode('Please enter your username and password.'));
    exit;
}

$sql = "SELECT * FROM users
        WHERE username = ?
          AND role = 'customer'";

$stmt = $conn->prepare($sql);
$stmt->execute([$username]);

$user = $stmt->fetch(PDO::FETCH_ASSOC);

if ($user && password_verify($password, $user['password'])) {
    $_SESSION['customer_id'] = $user['id'];
    $_SESSION['username'] = $user['username'];
    $_SESSION['full_name'] = $user['full_name'];

    header('Location: ../dashboard/customer_dashboard.php');
    exit();
}

header('Location: customer_login.php?error=' . urlencode('Invalid Username or Password'));
exit();
?>