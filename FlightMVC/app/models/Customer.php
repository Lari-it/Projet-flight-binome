<?php
declare(strict_types=1);

class Customer {
    private PDO $db;
    
    public function __construct() {
        $this->db = Flight::get('db');
    }
    
    public function paginate(int $page = 1, int $perPage = 10, string $sort = 'last_name', string $dir = 'ASC', string $q = ''): array {
        $offset = ($page - 1) * $perPage;
        
        // Whitelist for sort
        $allowedSort = ['last_name', 'first_name', 'created_at'];
        if (!in_array($sort, $allowedSort, true)) {
            $sort = 'last_name';
        }
        
        $dir = strtoupper($dir) === 'DESC' ? 'DESC' : 'ASC';
        
        $sql = 'SELECT * FROM customer WHERE deleted_at IS NULL';
        $params = [];
        
        if ($q !== '') {
            $sql .= ' AND (last_name LIKE ? OR first_name LIKE ? OR phone LIKE ? OR license_number LIKE ?)';
            $searchParam = "%$q%";
            $params = array_fill(0, 4, $searchParam);
        }
        
        $sql .= " ORDER BY $sort $dir LIMIT ? OFFSET ?";
        
        $stmt = $this->db->prepare($sql);
        foreach ($params as $i => $param) {
            $stmt->bindValue($i + 1, $param, PDO::PARAM_STR);
        }
        $stmt->bindValue(count($params) + 1, $perPage, PDO::PARAM_INT);
        $stmt->bindValue(count($params) + 2, $offset, PDO::PARAM_INT);
        $stmt->execute();
        $items = $stmt->fetchAll();
        
        // Count total
        $countSql = 'SELECT COUNT(*) FROM customer WHERE deleted_at IS NULL';
        if ($q !== '') {
            $countSql .= ' AND (last_name LIKE ? OR first_name LIKE ? OR phone LIKE ? OR license_number LIKE ?)';
        }
        $countStmt = $this->db->prepare($countSql);
        foreach ($params as $i => $param) {
            $countStmt->bindValue($i + 1, $param, PDO::PARAM_STR);
        }
        $countStmt->execute();
        $total = (int) $countStmt->fetchColumn();
        
        return [
            'items' => $items,
            'page' => $page,
            'pages' => (int) ceil($total / $perPage),
            'total' => $total,
            'per_page' => $perPage,
        ];
    }
    
    public function find(int $id): ?array {
        $stmt = $this->db->prepare('SELECT * FROM customer WHERE id = ? AND deleted_at IS NULL');
        $stmt->execute([$id]);
        return $stmt->fetch() ?: null;
    }
    
    public function create(string $lastName, string $firstName, string $phone, ?string $email, string $licenseNumber): int {
        $stmt = $this->db->prepare('INSERT INTO customer (last_name, first_name, phone, email, license_number) VALUES (?, ?, ?, ?, ?)');
        $stmt->execute([$lastName, $firstName, $phone, $email, $licenseNumber]);
        return (int) $this->db->lastInsertId();
    }
    
    public function update(int $id, string $lastName, string $firstName, string $phone, ?string $email, string $licenseNumber): bool {
        $stmt = $this->db->prepare('UPDATE customer SET last_name = ?, first_name = ?, phone = ?, email = ?, license_number = ? WHERE id = ? AND deleted_at IS NULL');
        return $stmt->execute([$lastName, $firstName, $phone, $email, $licenseNumber, $id]);
    }
    
    public function delete(int $id): bool {
        // Soft delete
        $stmt = $this->db->prepare('UPDATE customer SET deleted_at = datetime(\'now\') WHERE id = ?');
        return $stmt->execute([$id]);
    }
    
    public function hasRentals(int $id): bool {
        $stmt = $this->db->prepare('SELECT COUNT(*) FROM rental WHERE customer_id = ? AND deleted_at IS NULL');
        $stmt->execute([$id]);
        return (int) $stmt->fetchColumn() > 0;
    }
    
    public function findByLicenseNumber(string $licenseNumber): ?array {
        $stmt = $this->db->prepare('SELECT * FROM customer WHERE license_number = ? AND deleted_at IS NULL');
        $stmt->execute([$licenseNumber]);
        return $stmt->fetch() ?: null;
    }
    
    public function findByLicenseNumberExcludingId(string $licenseNumber, int $excludeId): ?array {
        $stmt = $this->db->prepare('SELECT * FROM customer WHERE license_number = ? AND id != ? AND deleted_at IS NULL');
        $stmt->execute([$licenseNumber, $excludeId]);
        return $stmt->fetch() ?: null;
    }
    
    public function getRentals(int $id): array {
        $stmt = $this->db->prepare('
            SELECT r.*, u.name as user_name, c.last_name, c.first_name
            FROM rental r
            JOIN user u ON r.user_id = u.id
            JOIN customer c ON r.customer_id = c.id
            WHERE r.customer_id = ? AND r.deleted_at IS NULL
            ORDER BY r.created_at DESC
        ');
        $stmt->execute([$id]);
        return $stmt->fetchAll();
    }
}
