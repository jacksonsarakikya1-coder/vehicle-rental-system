<?php
session_start();

if (!isset($_SESSION['admin_id'])) {
    header("Location: ../authentication/admin_login.php");
    exit();
}

require_once "../config/Database.php";

$db = new Database();
$conn = $db->connect();

$id = $_GET['id'];

$sql = "SELECT * FROM bookings
        WHERE booking_id=?";

$stmt = $conn->prepare($sql);
$stmt->execute([$id]);

$booking = $stmt->fetch(PDO::FETCH_ASSOC);

if (isset($_POST['update'])) {

    $sql = "UPDATE bookings SET
            pickup_date=?,
            return_date=?
            WHERE booking_id=?";

    $stmt = $conn->prepare($sql);

    $stmt->execute([
        $_POST['pickup_date'],
        $_POST['return_date'],
        $id
    ]);

    header("Location: view_bookings.php");
    exit();
}
?>

<form method="POST">

<label>Pickup Date</label>

<input type="date"
       name="pickup_date"
       value="<?= $booking['pickup_date']; ?>">

<br><br>

<label>Return Date</label>

<input type="date"
       name="return_date"
       value="<?= $booking['return_date']; ?>">

<br><br>

<button name="update">
Update Booking
</button>

</form>