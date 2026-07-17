<?php
require_once __DIR__ . '/config/Database.php';

$db = new Database();
$conn = $db->connect();

try {
    $conn->beginTransaction();

    $users = [
        [
            'full_name' => 'John Doe',
            'phone' => '0700000000',
            'email' => 'john@example.com',
            'driving_license' => 'DL123456',
            'username' => 'john',
            'password' => password_hash('password123', PASSWORD_DEFAULT),
            'role' => 'customer'
        ],
        [
            'full_name' => 'Jane Smith',
            'phone' => '0711111111',
            'email' => 'jane@example.com',
            'driving_license' => 'DL654321',
            'username' => 'jane',
            'password' => password_hash('secret123', PASSWORD_DEFAULT),
            'role' => 'customer'
        ]
    ];

    $userExistsStmt = $conn->prepare("SELECT COUNT(*) FROM users WHERE email = ?");
    $userInsertStmt = $conn->prepare(
        "INSERT INTO users (full_name, phone, email, driving_license, username, password, role) VALUES (?, ?, ?, ?, ?, ?, ?)"
    );

    foreach ($users as $user) {
        $userExistsStmt->execute([$user['email']]);
        if ($userExistsStmt->fetchColumn() == 0) {
            $userInsertStmt->execute([
                $user['full_name'],
                $user['phone'],
                $user['email'],
                $user['driving_license'],
                $user['username'],
                $user['password'],
                $user['role'],
            ]);
        }
    }

    $adminExists = $conn->prepare("SELECT COUNT(*) FROM admins WHERE username = ?");
    $adminExists->execute(['admin']);
    if ($adminExists->fetchColumn() == 0) {
        $adminStmt = $conn->prepare(
            "INSERT INTO admins (full_name, username, email, password) VALUES (?, ?, ?, ?)"
        );
        $adminStmt->execute([
            'Administrator',
            'admin',
            'admin@example.com',
            password_hash('admin123', PASSWORD_DEFAULT),
        ]);
    }

    $vehicles = [
        [
            'vehicle_name' => 'Toyota Urban Cruiser',
            'brand' => 'Toyota',
            'model' => 'Urban Cruiser',
            'year' => 2023,
            'registration_number' => 'T123ABC',
            'image_url' => 'https://placehold.co/600x400/2563eb/white?text=Cruiser',
            'vehicle_type' => 'SUV',
            'price_per_day' => 90000.00,
            'status' => 'Available',
            'description' => 'Compact SUV, great for city and adventure.'
        ],
        [
            'vehicle_name' => 'Suzuki Ertiga',
            'brand' => 'Honda',
            'model' => 'Ertiga',
            'year' => 2023,
            'registration_number' => 'T789GHI',
            'image_url' => 'https://placehold.co/600x400/14b8a6/white?text=Ertiga',
            'vehicle_type' => 'MPV',
            'price_per_day' => 85000.00,
            'status' => 'Available',
            'description' => 'A 7-seater MPV, perfect for family transport.'
        ],
        [
            'vehicle_name' => 'Mitsubishi Pajero Sport',
            'brand' => 'Nissan',
            'model' => 'Pajero Sport',
            'year' => 2022,
            'registration_number' => 'T321JKL',
            'image_url' => 'https://placehold.co/600x400/334155/white?text=Pajero',
            'vehicle_type' => 'SUV',
            'price_per_day' => 180000.00,
            'status' => 'Booked',
            'description' => 'Rugged and reliable off-road SUV.'
        ],
        [
            'vehicle_name' => 'Land Rover Discovery',
            'brand' => 'Toyota',
            'model' => 'Discovery',
            'year' => 2021,
            'registration_number' => 'T456DEF',
            'image_url' => 'https://placehold.co/600x400/94a3b8/white?text=Discovery',
            'vehicle_type' => 'SUV',
            'price_per_day' => 280000.00,
            'status' => 'Rented',
            'description' => 'Premium luxury SUV with great capability.'
        ],
        [
            'vehicle_name' => 'Subaru Forester',
            'brand' => 'Hyundai',
            'model' => 'Forester',
            'year' => 2022,
            'registration_number' => 'T654MNO',
            'image_url' => 'https://placehold.co/600x400/0ea5e9/white?text=Forester',
            'vehicle_type' => 'SUV',
            'price_per_day' => 120000.00,
            'status' => 'Maintenance',
            'description' => 'Known for its Symmetrical All-Wheel Drive.'
        ],
        [
            'vehicle_name' => 'Isuzu D-Max',
            'brand' => 'Ford',
            'model' => 'D-Max',
            'year' => 2021,
            'registration_number' => 'T987PQR',
            'image_url' => 'https://placehold.co/600x400/f97316/white?text=D-Max',
            'vehicle_type' => 'Pickup',
            'price_per_day' => 130000.00,
            'status' => 'Available',
            'description' => 'A very tough and reliable pickup truck.'
        ],
        [
            'vehicle_name' => 'Range Rover Evoque',
            'brand' => 'BMW',
            'model' => 'Evoque',
            'year' => 2023,
            'registration_number' => 'T741STU',
            'image_url' => 'https://placehold.co/600x400/1e293b/white?text=Evoque',
            'vehicle_type' => 'SUV',
            'price_per_day' => 250000.00,
            'status' => 'Rented',
            'description' => 'A stylish and compact luxury SUV.'
        ],
        [
            'vehicle_name' => 'Volkswagen Tiguan',
            'brand' => 'Mercedes-Benz',
            'model' => 'Tiguan',
            'year' => 2022,
            'registration_number' => 'T852VWX',
            'image_url' => 'https://placehold.co/600x400/64748b/white?text=Tiguan',
            'vehicle_type' => 'SUV',
            'price_per_day' => 140000.00,
            'status' => 'Available',
            'description' => 'A practical and comfortable family SUV.'
        ],
        [
            'vehicle_name' => 'Toyota RAV4',
            'brand' => 'Suzuki',
            'model' => 'RAV4',
            'year' => 2021,
            'registration_number' => 'T963YZA',
            'image_url' => 'https://placehold.co/600x400/ef4444/white?text=RAV4',
            'vehicle_type' => 'SUV',
            'price_per_day' => 115000.00,
            'status' => 'Booked',
            'description' => 'One of the most popular and reliable SUVs.'
        ],
        [
            'vehicle_name' => 'Mazda CX-5',
            'brand' => 'Kia',
            'model' => 'CX-5',
            'year' => 2023,
            'registration_number' => 'T159BCD',
            'image_url' => 'https://placehold.co/600x400/84cc16/white?text=Sportage',
            'vehicle_type' => 'SUV',
            'price_per_day' => 135000.00,
            'status' => 'Available',
            'description' => 'Known for its beautiful design and driving dynamics.'
        ]
    ];

    $vehicleStmt = $conn->prepare(
        "INSERT INTO vehicles (vehicle_name, brand, model, year, registration_number, image_url, vehicle_type, price_per_day, status, description) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)"
    );

    foreach ($vehicles as $vehicle) {
        $vehicleStmt->execute([
            $vehicle['vehicle_name'],
            $vehicle['brand'],
            $vehicle['model'],
            $vehicle['year'],
            $vehicle['registration_number'],
            $vehicle['image_url'],
            $vehicle['vehicle_type'],
            $vehicle['price_per_day'],
            $vehicle['status'],
            $vehicle['description'],
        ]);
    }

    $conn->commit();
    echo "Database seeded successfully with users and vehicles.\n";
} catch (PDOException $e) {
    $conn->rollBack();
    echo "Database seed failed: " . $e->getMessage() . "\n";
    exit(1);
}
