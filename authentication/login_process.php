<?php
session_start();

require_once __DIR__ . '/../config/bootstrap.php';

try {
    $db = new Database();
    $conn = $db->connect();
} catch (PDOException $e) {
    header('Location: login.php?error=' . urlencode('Database connection failed.'));
    exit();
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: login.php');
    exit();
}

$username = trim($_POST['username'] ?? '');
$password = $_POST['password'] ?? '';
$role = $_POST['role'] ?? '';

if (!$username || !$password || !$role) {
    header('Location: login.php?error=' . urlencode('Please fill all fields and select a role.'));
    exit;
}

if ($role === 'customer') {
    // Check if it's a customer
    $sqlCustomer = "SELECT * FROM users WHERE username = ? AND role = 'customer'";
    $stmtCustomer = $conn->prepare($sqlCustomer);
    $stmtCustomer->execute([$username]);
    $customer = $stmtCustomer->fetch(PDO::FETCH_ASSOC);

    if ($customer && password_verify($password, $customer['password'])) {
        $_SESSION['customer_id'] = $customer['id'];
        $_SESSION['username'] = $customer['username'];
        $_SESSION['full_name'] = $customer['full_name'];

        header('Location: ../dashboard/customer_dashboard.php');
        exit();
    }
} elseif ($role === 'admin') {
    // If not a customer, check if it's an admin
    $sqlAdmin = "SELECT * FROM admins WHERE username = ?";
    $stmtAdmin = $conn->prepare($sqlAdmin);
    $stmtAdmin->execute([$username]);
    $admin = $stmtAdmin->fetch(PDO::FETCH_ASSOC);

    if ($admin && password_verify($password, $admin['password'])) {
        $_SESSION['admin_id'] = $admin['admin_id'];
        $_SESSION['username'] = $admin['username'];
        $_SESSION['full_name'] = $admin['full_name'];

        header('Location: ../dashboard/admin_dashboard.php');
        exit();
    }
}

// If authentication fails for the selected role
header('Location: login.php?error=' . urlencode('Invalid username or password.'));
exit();
?>