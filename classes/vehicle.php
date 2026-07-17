<?php
class Vehicle {
    private PDO $conn;
    private string $table = "vehicles";

    public ?int $id = null;
    public string $brand;
    public string $model;
    public int $year;
    public float $price_per_day;
    public string $status;

    public function __construct(PDO $db) {
        $this->conn = $db;
    }
    public function create(): bool {
        $query = "INSERT INTO " . $this->table . " (brand, model, year, price_per_day, status) VALUES (:brand, :model, :year, :price_per_day, :status)";
        $stmt = $this->conn->prepare($query);

        // Bind parameters
        $stmt->bindParam(':brand', $this->brand);
        $stmt->bindParam(':model', $this->model);
        $stmt->bindParam(':year', $this->year, PDO::PARAM_INT);
        $stmt->bindParam(':price_per_day', $this->price_per_day);
        $stmt->bindParam(':status', $this->status);

        // Execute the query
        return $stmt->execute();
    }
    public function read() {
        $query = "SELECT * FROM " . $this->table . " ORDER BY id DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }
    public function readOne() {
        $query = "SELECT * FROM " . $this->table . " WHERE id = :id LIMIT 1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $this->id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt;
    }
    public function update(): bool {
        $query = "UPDATE " . $this->table . " SET brand = :brand, model = :model, year = :year, price_per_day = :price_per_day, status = :status WHERE id = :id";
        $stmt = $this->conn->prepare($query);

        // Bind parameters
        $stmt->bindParam(':brand', $this->brand);
        $stmt->bindParam(':model', $this->model);
        $stmt->bindParam(':year', $this->year, PDO::PARAM_INT);
        $stmt->bindParam(':price_per_day', $this->price_per_day);
        $stmt->bindParam(':status', $this->status);
        $stmt->bindParam(':id', $this->id, PDO::PARAM_INT);

        // Execute the query
        return $stmt->execute();
    }
    public function delete(): bool {
        $query = "DELETE FROM " . $this->table . " WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $this->id, PDO::PARAM_INT);
        return $stmt->execute();
    }
}
        