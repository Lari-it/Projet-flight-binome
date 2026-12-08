<?php
declare(strict_types=1);

class Category {
    private PDO $db;
    
    public function __construct() {
        $this->db = Flight::get('db');
    }
    
    public function all(): array {
        $stmt = $this->db->query('SELECT * FROM category ORDER BY label');
        return $stmt->fetchAll();
    }
    
    public function find(int $id): ?array {
        $stmt = $this->db->prepare('SELECT * FROM category WHERE id = ?');
        $stmt->execute([$id]);
        return $stmt->fetch() ?: null;
    }
    
    public function create(string $label, ?string $description): int {
        $stmt = $this->db->prepare('INSERT INTO category (label, description) VALUES (?, ?)');
        $stmt->execute([$label, $description]);
        return (int) $this->db->lastInsertId();
    }
    
    public function update(int $id, string $label, ?string $description): bool {
        $stmt = $this->db->prepare('UPDATE category SET label = ?, description = ? WHERE id = ?');
        return $stmt->execute([$label, $description, $id]);
    }
    
    public function delete(int $id): bool {
        $stmt = $this->db->prepare('DELETE FROM category WHERE id = ?');
        return $stmt->execute([$id]);
    }
    
    public function hasVehicles(int $id): bool {
        $stmt = $this->db->prepare('SELECT COUNT(*) FROM vehicle WHERE category_id = ? AND deleted_at IS NULL');
        $stmt->execute([$id]);
        return (int) $stmt->fetchColumn() > 0;
    }
    
    public function findByLabel(string $label): ?array {
        $stmt = $this->db->prepare('SELECT * FROM category WHERE label = ?');
        $stmt->execute([$label]);
        return $stmt->fetch() ?: null;
    }
    
    public function findByLabelExcludingId(string $label, int $excludeId): ?array {
        $stmt = $this->db->prepare('SELECT * FROM category WHERE label = ? AND id != ?');
        $stmt->execute([$label, $excludeId]);
        return $stmt->fetch() ?: null;
    }
}
