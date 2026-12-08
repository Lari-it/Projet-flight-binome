<?php
declare(strict_types=1);

class User {
    private PDO $db;
    
    public function __construct() {
        $this->db = Flight::get('db');
    }
    
    public function findByEmail(string $email): ?array {
        $stmt = $this->db->prepare('SELECT * FROM user WHERE email = ?');
        $stmt->execute([$email]);
        return $stmt->fetch() ?: null;
    }
    
    public function findById(int $id): ?array {
        $stmt = $this->db->prepare('SELECT id, name, email, role, is_active, created_at FROM user WHERE id = ?');
        $stmt->execute([$id]);
        return $stmt->fetch() ?: null;
    }
    
    public function create(string $name, string $email, string $password): int {
        $passwordHash = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $this->db->prepare('INSERT INTO user (name, email, password_hash, role) VALUES (?, ?, ?, ?)');
        $stmt->execute([$name, $email, $passwordHash, 'user']);
        return (int) $this->db->lastInsertId();
    }
    
    public function updatePassword(int $id, string $newPassword): bool {
        $passwordHash = password_hash($newPassword, PASSWORD_DEFAULT);
        $stmt = $this->db->prepare('UPDATE user SET password_hash = ? WHERE id = ?');
        return $stmt->execute([$passwordHash, $id]);
    }
    
    public function update(int $id, string $name, string $email): bool {
        $stmt = $this->db->prepare('UPDATE user SET name = ?, email = ? WHERE id = ?');
        return $stmt->execute([$name, $email, $id]);
    }
    
    public function updateRole(int $id, string $role): bool {
        $stmt = $this->db->prepare('UPDATE user SET role = ? WHERE id = ?');
        return $stmt->execute([$role, $id]);
    }
    
    public function toggleActive(int $id, bool $isActive): bool {
        $stmt = $this->db->prepare('UPDATE user SET is_active = ? WHERE id = ?');
        return $stmt->execute([$isActive ? 1 : 0, $id]);
    }
    
    public function paginate(int $page = 1, int $perPage = 10): array {
        $offset = ($page - 1) * $perPage;
        
        $stmt = $this->db->prepare('SELECT id, name, email, role, is_active, created_at FROM user ORDER BY created_at DESC LIMIT ? OFFSET ?');
        $stmt->bindValue(1, $perPage, PDO::PARAM_INT);
        $stmt->bindValue(2, $offset, PDO::PARAM_INT);
        $stmt->execute();
        $items = $stmt->fetchAll();
        
        $countStmt = $this->db->query('SELECT COUNT(*) FROM user');
        $total = (int) $countStmt->fetchColumn();
        
        return [
            'items' => $items,
            'page' => $page,
            'pages' => (int) ceil($total / $perPage),
            'total' => $total,
            'per_page' => $perPage,
        ];
    }
}
