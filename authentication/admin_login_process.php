<?php
session_start();

require_once __DIR__ . '/../config/bootstrap.php';

try {
    $db = new Database();
    $conn = $db->connect();
} catch (PDOException $e) {
    if ($e->getCode() === 2002) {
        header('Location: admin_login.php?error=' . urlencode('Cannot connect to the database. Please ensure the database server is running.'));
        exit();
    }
    throw $e;
}

$username = trim($_POST['username'] ?? '');
$password = $_POST['password'] ?? '';

if (empty($username) || empty($password)) {
    header("Location: admin_login.php?error=Please enter a username and password");
    exit();
}

$sql = "SELECT * FROM admins
        WHERE username = ?";

$stmt = $conn->prepare($sql);
$stmt->execute([$username]);

$admin = $stmt->fetch(PDO::FETCH_ASSOC);

if ($admin &&
    password_verify(
        $password,
        $admin['password']
    ))
{
    $_SESSION['admin_id']
        = $admin['admin_id'];

    $_SESSION['admin_name']
        = $admin['full_name'];

    header("Location: ../dashboard/admin_dashboard.php");
    exit();
}
else
{
    header("Location: admin_login.php?error=Invalid Username or Password");
    exit();
}
?>