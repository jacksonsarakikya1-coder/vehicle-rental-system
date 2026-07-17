<?php

require_once __DIR__ . '/user.php';

class Customer extends User
{
    private string $username;
    private ?string $phone;
    private ?string $drivingLicense;

    public function __construct(
        int $id,
        string $fullName,
        string $email,
        string $password,
        string $role,
        string $username,
        ?string $phone = null,
        ?string $drivingLicense = null
    ) {
        parent::__construct($id, $fullName, $email, $password, $role);

        $this->username = $username;
        $this->phone = $phone;
        $this->drivingLicense = $drivingLicense;
    }

    public function dashboard(): string
    {
        return '../dashboard/customer_dashboard.php';
    }

    public function getUsername(): string
    {
        return $this->username;
    }

    public function getPhone(): ?string
    {
        return $this->phone;
    }

    public function getDrivingLicense(): ?string
    {
        return $this->drivingLicense;
    }

    public function setUsername(string $username): void
    {
        $this->username = $username;
    }

    public function setPhone(?string $phone): void
    {
        $this->phone = $phone;
    }

    public function setDrivingLicense(?string $drivingLicense): void
    {
        $this->drivingLicense = $drivingLicense;
    }

    public function updateProfile(PDO $conn): bool
    {
        $query = "UPDATE users SET full_name = :full_name, phone = :phone, email = :email, driving_license = :driving_license, username = :username WHERE id = :id";
        $stmt = $conn->prepare($query);

        $stmt->bindValue(':full_name', $this->fullName);
        $stmt->bindValue(':phone', $this->phone);
        $stmt->bindValue(':email', $this->email);
        $stmt->bindValue(':driving_license', $this->drivingLicense);
        $stmt->bindValue(':username', $this->username);
        $stmt->bindValue(':id', $this->id, PDO::PARAM_INT);

        return $stmt->execute();
    }

    public function updatePassword(PDO $conn, string $hashedPassword): bool
    {
        $query = "UPDATE users SET password = :password WHERE id = :id";
        $stmt = $conn->prepare($query);

        $stmt->bindValue(':password', $hashedPassword);
        $stmt->bindValue(':id', $this->id, PDO::PARAM_INT);

        return $stmt->execute();
    }

    public static function findById(PDO $conn, int $id): ?Customer
    {
        $query = "SELECT * FROM users WHERE id = :id AND role = 'customer' LIMIT 1";
        $stmt = $conn->prepare($query);
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        return $row ? self::fromRow($row) : null;
    }

    public static function findByUsername(PDO $conn, string $username): ?Customer
    {
        $query = "SELECT * FROM users WHERE username = :username AND role = 'customer' LIMIT 1";
        $stmt = $conn->prepare($query);
        $stmt->execute([':username' => $username]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        return $row ? self::fromRow($row) : null;
    }

    private static function fromRow(array $row): Customer
    {
        return new Customer(
            (int) $row['id'], 
            $row['full_name'], 
            $row['email'], 
            $row['password'], 
            $row['role'], 
            $row['username'], 
            $row['phone'] ?? null, 
            $row['driving_license'] ?? null
        );
    }
}
