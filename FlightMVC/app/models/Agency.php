<?php
declare(strict_types=1);

class Agency {
    private PDO $db;
    
    public function __construct() {
        $this->db = Flight::get('db');
    }
    
    public function all(): array {
        $stmt = $this->db->query('SELECT * FROM agency WHERE deleted_at IS NULL ORDER BY city, name');
        return $stmt->fetchAll();
    }

    public function find(int $id): ?array {
        $stmt = $this->db->prepare('SELECT * FROM agency WHERE id = ? AND deleted_at IS NULL');
        $stmt->execute([$id]);
        return $stmt->fetch() ?: null;
    }
    
    public function create(string $name, string $city, ?string $address, ?string $phone): int {
        $stmt = $this->db->prepare('INSERT INTO agency (name, city, address, phone) VALUES (?, ?, ?, ?)');
        $stmt->execute([$name, $city, $address, $phone]);
        return (int) $this->db->lastInsertId();
    }
    
    public function update(int $id, string $name, string $city, ?string $address, ?string $phone): bool {
        $stmt = $this->db->prepare('UPDATE agency SET name = ?, city = ?, address = ?, phone = ? WHERE id = ?');
        return $stmt->execute([$name, $city, $address, $phone, $id]);
    }
    
    public function delete(int $id): bool {
        $stmt = $this->db->prepare('DELETE FROM agency WHERE id = ?');
        return $stmt->execute([$id]);
    }
    
    public function hasVehicles(int $id): bool {
        $stmt = $this->db->prepare('SELECT COUNT(*) FROM vehicle WHERE agency_id = ? AND deleted_at IS NULL');
        $stmt->execute([$id]);
        return (int) $stmt->fetchColumn() > 0;
    }
}
