<?php
declare(strict_types=1);

class Vehicle {
    private PDO $db;
    
    public function __construct() {
        $this->db = Flight::get('db');
    }
    
    public function paginate(int $page = 1, int $perPage = 10, string $sort = 'plate', string $dir = 'ASC', string $q = '', ?int $categoryId = null, ?int $agencyId = null, ?string $status = null): array {
        $offset = ($page - 1) * $perPage;
        
        // Whitelist for sort
        $allowedSort = ['plate', 'brand', 'daily_price', 'status'];
        if (!in_array($sort, $allowedSort, true)) {
            $sort = 'plate';
        }
        
        $dir = strtoupper($dir) === 'DESC' ? 'DESC' : 'ASC';
        
        $sql = 'SELECT v.*, c.label as category_label, a.name as agency_name, a.city as agency_city 
                FROM vehicle v 
                JOIN category c ON v.category_id = c.id 
                JOIN agency a ON v.agency_id = a.id 
                WHERE v.deleted_at IS NULL';
        $params = [];
        
        if ($q !== '') {
            $sql .= ' AND (v.plate LIKE ? OR v.brand LIKE ? OR v.model LIKE ?)';
            $searchParam = "%$q%";
            $params = array_merge($params, [$searchParam, $searchParam, $searchParam]);
        }
        
        if ($categoryId !== null) {
            $sql .= ' AND v.category_id = ?';
            $params[] = $categoryId;
        }
        
        if ($agencyId !== null) {
            $sql .= ' AND v.agency_id = ?';
            $params[] = $agencyId;
        }
        
        if ($status !== null && in_array($status, ['available', 'rented', 'maintenance'], true)) {
            $sql .= ' AND v.status = ?';
            $params[] = $status;
        }
        
        $sql .= " ORDER BY v.$sort $dir LIMIT ? OFFSET ?";
        
        $stmt = $this->db->prepare($sql);
        foreach ($params as $i => $param) {
            $stmt->bindValue($i + 1, $param, PDO::PARAM_STR);
        }
        $stmt->bindValue(count($params) + 1, $perPage, PDO::PARAM_INT);
        $stmt->bindValue(count($params) + 2, $offset, PDO::PARAM_INT);
        $stmt->execute();
        $items = $stmt->fetchAll();
        
        // Count total
        $countSql = 'SELECT COUNT(*) FROM vehicle v WHERE v.deleted_at IS NULL';
        if ($q !== '') {
            $countSql .= ' AND (v.plate LIKE ? OR v.brand LIKE ? OR v.model LIKE ?)';
        }
        if ($categoryId !== null) {
            $countSql .= ' AND v.category_id = ?';
        }
        if ($agencyId !== null) {
            $countSql .= ' AND v.agency_id = ?';
        }
        if ($status !== null && in_array($status, ['available', 'rented', 'maintenance'], true)) {
            $countSql .= ' AND v.status = ?';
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
        $stmt = $this->db->prepare('
            SELECT v.*, c.label as category_label, a.name as agency_name, a.city as agency_city 
            FROM vehicle v 
            JOIN category c ON v.category_id = c.id 
            JOIN agency a ON v.agency_id = a.id 
            WHERE v.id = ? AND v.deleted_at IS NULL
        ');
        $stmt->execute([$id]);
        return $stmt->fetch() ?: null;
    }
    
    public function create(string $plate, string $brand, string $model, int $year, int $dailyPrice, string $status, int $categoryId, int $agencyId): int {
        $stmt = $this->db->prepare('INSERT INTO vehicle (plate, brand, model, year, daily_price, status, category_id, agency_id) VALUES (?, ?, ?, ?, ?, ?, ?, ?)');
        $stmt->execute([$plate, $brand, $model, $year, $dailyPrice, $status, $categoryId, $agencyId]);
        return (int) $this->db->lastInsertId();
    }
    
    public function update(int $id, string $plate, string $brand, string $model, int $year, int $dailyPrice, string $status, int $categoryId, int $agencyId): bool {
        $stmt = $this->db->prepare('UPDATE vehicle SET plate = ?, brand = ?, model = ?, year = ?, daily_price = ?, status = ?, category_id = ?, agency_id = ? WHERE id = ? AND deleted_at IS NULL');
        return $stmt->execute([$plate, $brand, $model, $year, $dailyPrice, $status, $categoryId, $agencyId, $id]);
    }
    
    public function delete(int $id): bool {
        // Soft delete
        $stmt = $this->db->prepare('UPDATE vehicle SET deleted_at = datetime(\'now\') WHERE id = ?');
        return $stmt->execute([$id]);
    }
    
    public function hasRentals(int $id): bool {
        $stmt = $this->db->prepare('SELECT COUNT(*) FROM rental_line rl JOIN rental r ON rl.rental_id = r.id WHERE rl.vehicle_id = ? AND r.deleted_at IS NULL');
        $stmt->execute([$id]);
        return (int) $stmt->fetchColumn() > 0;
    }
    
    public function findByPlate(string $plate): ?array {
        $stmt = $this->db->prepare('SELECT * FROM vehicle WHERE plate = ? AND deleted_at IS NULL');
        $stmt->execute([$plate]);
        return $stmt->fetch() ?: null;
    }
    
    public function findByPlateExcludingId(string $plate, int $excludeId): ?array {
        $stmt = $this->db->prepare('SELECT * FROM vehicle WHERE plate = ? AND id != ? AND deleted_at IS NULL');
        $stmt->execute([$plate, $excludeId]);
        return $stmt->fetch() ?: null;
    }
    
    public function getRentalHistory(int $id): array {
        $stmt = $this->db->prepare('
            SELECT r.*, c.last_name, c.first_name, u.name as user_name
            FROM rental_line rl
            JOIN rental r ON rl.rental_id = r.id
            JOIN customer c ON r.customer_id = c.id
            JOIN user u ON r.user_id = u.id
            WHERE rl.vehicle_id = ? AND r.deleted_at IS NULL
            ORDER BY r.start_date DESC
        ');
        $stmt->execute([$id]);
        return $stmt->fetchAll();
    }
}
