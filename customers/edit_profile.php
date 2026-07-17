<?php
session_start();

if (!isset($_SESSION['customer_id'])) {
    header('Location: ../authentication/customer_login.php');
    exit();
}

require_once '../config/Database.php';

$db = new Database();
$conn = $db->connect();

$customerId = $_SESSION['customer_id'];

$stmt = $conn->prepare('SELECT id, full_name, phone, email, driving_license, username FROM users WHERE id = ?');
$stmt->execute([$customerId]);
$customer = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$customer) {
    echo 'Customer not found.';
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fullName = trim($_POST['full_name'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $drivingLicense = trim($_POST['driving_license'] ?? '');
    $username = trim($_POST['username'] ?? '');

    if (!$fullName || !$email || !$username) {
        $error = 'Full name, email, and username are required.';
    } else {
        $update = $conn->prepare('UPDATE users SET full_name = ?, phone = ?, email = ?, driving_license = ?, username = ? WHERE id = ?');
        $update->execute([$fullName, $phone, $email, $drivingLicense, $username, $customerId]);

        $_SESSION['username'] = $username;
        $_SESSION['full_name'] = $fullName;

        header('Location: profile.php');
        exit();
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Profile</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-4">
    <h2>Edit Profile</h2>
    <a href="profile.php">Back to Profile</a>

    <?php if (!empty($error)): ?>
        <div class="alert alert-danger mt-3"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="POST" class="mt-3">
        <div class="mb-3">
            <label class="form-label">Full Name</label>
            <input type="text" name="full_name" class="form-control" value="<?= htmlspecialchars($customer['full_name']) ?>" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Email</label>
            <input type="email" name="email" class="form-control" value="<?= htmlspecialchars($customer['email']) ?>" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Phone</label>
            <input type="text" name="phone" class="form-control" value="<?= htmlspecialchars($customer['phone']) ?>">
        </div>
        <div class="mb-3">
            <label class="form-label">Driving License</label>
            <input type="text" name="driving_license" class="form-control" value="<?= htmlspecialchars($customer['driving_license']) ?>">
        </div>
        <div class="mb-3">
            <label class="form-label">Username</label>
            <input type="text" name="username" class="form-control" value="<?= htmlspecialchars($customer['username']) ?>" required>
        </div>
        <button type="submit" class="btn btn-primary">Save Changes</button>
    </form>
</div>
</body>
</html>
