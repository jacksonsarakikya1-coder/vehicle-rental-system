<?php
session_start();

$admin = isset($_SESSION['admin_id']);
$customer = isset($_SESSION['customer_id']);

if (!$admin && !$customer) {
    header("Location: ../authentication/customer_login.php");
    exit();
}

require_once "../config/Database.php";

$db = new Database();
$conn = $db->connect();

if ($customer) {
    $sql = "SELECT * FROM vehicles WHERE LOWER(TRIM(status)) = 'available' ORDER BY vehicle_type, brand, model";
} else {
    $sql = "SELECT * FROM vehicles ORDER BY vehicle_id DESC";
}
$stmt = $conn->prepare($sql);
$stmt->execute();

$vehicles = $stmt->fetchAll(PDO::FETCH_ASSOC);

foreach ($vehicles as &$vehicle) {
    if (empty($vehicle['vehicle_name'])) {
        $vehicle['vehicle_name'] = trim(($vehicle['brand'] ?? '') . ' ' . ($vehicle['model'] ?? ''));
        if (trim($vehicle['vehicle_name']) === '') {
            $vehicle['vehicle_name'] = 'Unknown Vehicle';
        }
    }
    $vehicle['vehicle_id'] = $vehicle['vehicle_id'] ?? $vehicle['id'];
    $vehicle['registration_number'] = $vehicle['registration_number'] ?? '';
}
unset($vehicle);
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vehicles</title>
    <link rel="stylesheet" href="../css/styles.css">
    <style>
        body {
            /* Add a background image with a semi-transparent overlay */
            background-image:
                linear-gradient(rgba(238, 246, 255, 0.9), rgba(248, 251, 255, 0.9)),
                url('../one.jpg');
            background-size
        }

        .vehicles-wrapper {
            max-width: 1200px;
            margin: 32px auto;
            padding: 24px;
        }

        .vehicles-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            margin-bottom: 18px;
        }

        .vehicles-card {
            background: white;
            border-radius: 20px;
            padding: 20px;
            box-shadow: 0 16px 40px rgba(37, 99, 235, 0.12);
            border: 1px solid #bfdbfe;
        }

        .status-badge {
            display: inline-block;
            padding: 6px 10px;
            border-radius: 999px;
            background: #dbeafe;
            color: #1d4ed8;
            font-weight: 600;
            font-size: 0.9rem;
        }
        .status-badge.available { background: #dcfce7; color: #166534; }
        .status-badge.rented { background: #ffedd5; color: #9a3412; }
        .status-badge.maintenance { background: #fee2e2; color: #991b1b; }
        .status-badge.booked { background: #e0e7ff; color: #3730a3; }

        .price-cell {
            text-align: right;
            font-family: monospace;
            font-size: 1.05em;
        }

        .table-wrap th, .table-wrap td {
            padding: 14px 16px;
        }
        .table-wrap th:last-child, .table-wrap td:last-child {
            text-align: center;
        }
        .vehicle-image {
            width: 80px;
            height: 50px;
            object-fit: cover;
            border-radius: 6px;
        }
    </style>
</head>
<body>
    <div class="vehicles-wrapper">
        <div class="vehicles-header">
            <h2><?= $customer ? 'Available Vehicles' : 'All Vehicles' ?></h2>
            <?php if ($admin): ?>
                <a class="btn btn-primary" href="add_vehicle.php">Add Vehicle</a>
            <?php endif; ?>
        </div>

        <div class="vehicles-card">
            <div class="table-wrap">
                <table>
                    <tr>
                        <th>Name</th>
                        <th>Image</th>
                        <th>Brand</th>
                        <th>Model</th>
                        <th>Registration</th>
                        <th>Price (TZS)</th>
                        <th>Status</th>
                        <?php if ($admin || $customer): ?>
                            <th>Action</th>
                        <?php endif; ?>
                    </tr>

                    <?php foreach ($vehicles as $vehicle): ?>
                    <tr>
                        <td><?= htmlspecialchars($vehicle['vehicle_name']); ?></td>
                        <td>
                            <?php
                                $imageUrl = !empty($vehicle['image_url'])
                                    ? '../' . htmlspecialchars($vehicle['image_url'])
                                    : 'https://placehold.co/600x400/e0e7ff/3730a3?text=' . urlencode($vehicle['brand']);
                            ?>
                            <img src="<?= $imageUrl; ?>" alt="<?= htmlspecialchars($vehicle['vehicle_name']); ?>" class="vehicle-image">
                        </td>
                        <td><?= htmlspecialchars($vehicle['brand']); ?></td>
                        <td><?= htmlspecialchars($vehicle['model']); ?></td>
                        <td><?= htmlspecialchars($vehicle['registration_number']); ?></td>
                        <td class="price-cell"><?= number_format((float)($vehicle['price_per_day'] ?? 0), 2); ?></td>
                        <td><span class="status-badge <?= strtolower(htmlspecialchars($vehicle['status'])); ?>"><?= htmlspecialchars($vehicle['status']); ?></span></td>
                        <?php if ($admin): ?>
                        <td>
                            <a href="edit_vehicle.php?vehicle_id=<?= htmlspecialchars($vehicle['vehicle_id']); ?>">Edit</a>
                            |
                            <a href="delete_vehicle.php?vehicle_id=<?= htmlspecialchars($vehicle['vehicle_id']); ?>" onclick="return confirm('Are you sure you want to delete this vehicle?')">Delete</a>
                        </td>
                        <?php elseif ($customer): ?>
                        <td>
                            <a href="../bookings/add_booking.php?vehicle_id=<?= htmlspecialchars($vehicle['vehicle_id'] ?? $vehicle['id'] ?? ''); ?>" class="btn btn-primary" style="padding: 8px 14px; font-size: 0.9rem;">Book Now</a>
                        </td>
                        <?php endif; ?>
                    </tr>
                    <?php endforeach; ?>
                </table>
            </div>
        </div>
    </div>
</body>
</html>