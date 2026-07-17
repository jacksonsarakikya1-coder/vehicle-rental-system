<?php

require_once "../config/Database.php";

$db = new Database();
$conn = $db->connect();

$id = $_GET['id'];

$sql = "SELECT r.*,
               b.vehicle_id,
               v.price_per_day

        FROM rentals r
        JOIN bookings b
        ON r.booking_id = b.booking_id

        JOIN vehicles v
        ON b.vehicle_id = v.vehicle_id

        WHERE r.rental_id=?";

$stmt = $conn->prepare($sql);
$stmt->execute([$id]);

$rental = $stmt->fetch(PDO::FETCH_ASSOC);

if (isset($_POST['return'])) {

    $actualReturn = $_POST['actual_return'];

    $start = new DateTime($rental['rental_date']);
    $end = new DateTime($actualReturn);

    $days = $start->diff($end)->days;

    if ($days == 0) {
        $days = 1;
    }

    $totalCost =
        $days *
        $rental['price_per_day'];

    $sql = "UPDATE rentals
            SET actual_return=?,
                total_cost=?
            WHERE rental_id=?";

    $stmt = $conn->prepare($sql);

    $stmt->execute([
        $actualReturn,
        $totalCost,
        $id
    ]);

    $sql = "UPDATE vehicles
            SET status='Available'
            WHERE vehicle_id=?";

    $stmt = $conn->prepare($sql);
    $stmt->execute([
        $rental['vehicle_id']
    ]);

    header("Location: view_rentals.php");
    exit();
}
?>

<h2>Return Vehicle</h2>

<form method="POST">

<label>Actual Return Date</label>

<input type="date"
       name="actual_return"
       required>

<br><br>

<button name="return">
Return Vehicle
</button>

</form>