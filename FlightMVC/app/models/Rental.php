<?php
declare(strict_types=1);

class Rental {
    private PDO $db;
    
    public function __construct() {
        $this->db = Flight::get('db');
    }
    
    public function paginate(int $page = 1, int $perPage = 10, string $sort = 'start_date', string $dir = 'DESC', string $q = '', ?string $status = null, ?int $agencyId = null, ?string $from = null, ?string $to = null): array {
        $offset = ($page - 1) * $perPage;
        
        $allowedSort = ['start_date', 'end_date', 'total', 'status'];
        if (!in_array($sort, $allowedSort, true)) {
            $sort = 'start_date';
        }
        
        $dir = strtoupper($dir) === 'ASC' ? 'ASC' : 'DESC';
        
        $sql = 'SELECT r.*, c.last_name, c.first_name, u.name as user_name 
                FROM rental r 
                JOIN customer c ON r.customer_id = c.id 
                JOIN user u ON r.user_id = u.id 
                WHERE r.deleted_at IS NULL';
        $params = [];
        
        if ($q !== '') {
            $sql .= ' AND (r.id LIKE ? OR c.last_name LIKE ? OR c.first_name LIKE ?)';
            $searchParam = "%$q%";
            $params = array_merge($params, [$searchParam, $searchParam, $searchParam]);
        }
        
        if ($status !== null && in_array($status, ['ongoing', 'finished', 'cancelled'], true)) {
            $sql .= ' AND r.status = ?';
            $params[] = $status;
        }
        
        if ($agencyId !== null) {
            $sql .= ' AND EXISTS (SELECT 1 FROM rental_line rl JOIN vehicle v ON rl.vehicle_id = v.id WHERE rl.rental_id = r.id AND v.agency_id = ?)';
            $params[] = $agencyId;
        }
        
        if ($from !== null) {
            $sql .= ' AND r.start_date >= ?';
            $params[] = $from;
        }
        
        if ($to !== null) {
            $sql .= ' AND r.end_date <= ?';
            $params[] = $to;
        }
        
        $sql .= " ORDER BY r.$sort $dir LIMIT ? OFFSET ?";
        
        $stmt = $this->db->prepare($sql);
        foreach ($params as $i => $param) {
            $stmt->bindValue($i + 1, $param, PDO::PARAM_STR);
        }
        $stmt->bindValue(count($params) + 1, $perPage, PDO::PARAM_INT);
        $stmt->bindValue(count($params) + 2, $offset, PDO::PARAM_INT);
        $stmt->execute();
        $items = $stmt->fetchAll();
        
        // Count total
        $countSql = 'SELECT COUNT(*) FROM rental r WHERE r.deleted_at IS NULL';
        if ($q !== '') {
            $countSql .= ' AND (r.id LIKE ? OR EXISTS (SELECT 1 FROM customer c WHERE c.id = r.customer_id AND (c.last_name LIKE ? OR c.first_name LIKE ?)))';
        }
        if ($status !== null && in_array($status, ['ongoing', 'finished', 'cancelled'], true)) {
            $countSql .= ' AND r.status = ?';
        }
        if ($agencyId !== null) {
            $countSql .= ' AND EXISTS (SELECT 1 FROM rental_line rl JOIN vehicle v ON rl.vehicle_id = v.id WHERE rl.rental_id = r.id AND v.agency_id = ?)';
        }
        if ($from !== null) {
            $countSql .= ' AND r.start_date >= ?';
        }
        if ($to !== null) {
            $countSql .= ' AND r.end_date <= ?';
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
            SELECT r.*, c.last_name, c.first_name, c.phone, c.email, c.license_number, u.name as user_name, u.role as user_role
            FROM rental r 
            JOIN customer c ON r.customer_id = c.id 
            JOIN user u ON r.user_id = u.id 
            WHERE r.id = ? AND r.deleted_at IS NULL
        ');
        $stmt->execute([$id]);
        return $stmt->fetch() ?: null;
    }
    
    public function getLines(int $rentalId): array {
        $stmt = $this->db->prepare('
            SELECT rl.*, v.plate, v.brand, v.model, v.daily_price as current_daily_price,
                   a.name as agency_name, a.city as agency_city, a.address as agency_address, a.phone as agency_phone
            FROM rental_line rl
            JOIN vehicle v ON rl.vehicle_id = v.id
            JOIN agency a ON v.agency_id = a.id
            WHERE rl.rental_id = ?
        ');
        $stmt->execute([$rentalId]);
        return $stmt->fetchAll();
    }
    
    public function checkOverlap(int $vehicleId, string $startDate, string $endDate, ?int $excludeRentalId = null): ?array {
        $sql = 'SELECT r.id, r.start_date, r.end_date, v.plate, v.brand, v.model
                FROM rental r
                JOIN rental_line rl ON r.id = rl.rental_id
                JOIN vehicle v ON rl.vehicle_id = v.id
                WHERE rl.vehicle_id = ? 
                AND r.status = \'ongoing\'
                AND r.deleted_at IS NULL
                AND r.start_date <= ?
                AND r.end_date >= ?';
        
        $params = [$vehicleId, $endDate, $startDate];
        
        if ($excludeRentalId !== null) {
            $sql .= ' AND r.id != ?';
            $params[] = $excludeRentalId;
        }
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        $result = $stmt->fetch();
        return $result ?: null;
    }
    
    public function create(int $customerId, int $userId, string $startDate, string $endDate, array $lines): int {
        $this->db->beginTransaction();
        
        try {
            // Calculate total
            $total = 0;
            foreach ($lines as $line) {
                $days = $this->calculateDays($startDate, $endDate);
                $total += $days * $line['applied_daily_price'];
            }
            
            // Insert rental
            $stmt = $this->db->prepare('INSERT INTO rental (customer_id, user_id, start_date, end_date, status, total) VALUES (?, ?, ?, ?, ?, ?)');
            $stmt->execute([$customerId, $userId, $startDate, $endDate, 'ongoing', $total]);
            $rentalId = (int) $this->db->lastInsertId();

            // Record initial status
            $this->recordStatusChange($rentalId, null, 'ongoing', $userId);
            
            // Insert lines
            $lineStmt = $this->db->prepare('INSERT INTO rental_line (rental_id, vehicle_id, days, applied_daily_price) VALUES (?, ?, ?, ?)');
            foreach ($lines as $line) {
                $days = $this->calculateDays($startDate, $endDate);
                $lineStmt->execute([$rentalId, $line['vehicle_id'], $days, $line['applied_daily_price']]);
            }
            
            $this->db->commit();
            return $rentalId;
        } catch (Exception $e) {
            $this->db->rollBack();
            throw $e;
        }
    }
    
    public function update(int $id, string $startDate, string $endDate, array $lines): bool {
        $this->db->beginTransaction();
        
        try {
            // Calculate new total
            $total = 0;
            foreach ($lines as $line) {
                $days = $this->calculateDays($startDate, $endDate);
                $total += $days * $line['applied_daily_price'];
            }
            
            // Update rental
            $stmt = $this->db->prepare('UPDATE rental SET start_date = ?, end_date = ?, total = ? WHERE id = ?');
            $stmt->execute([$startDate, $endDate, $total, $id]);
            
            // Delete old lines
            $this->db->prepare('DELETE FROM rental_line WHERE rental_id = ?')->execute([$id]);
            
            // Insert new lines
            $lineStmt = $this->db->prepare('INSERT INTO rental_line (rental_id, vehicle_id, days, applied_daily_price) VALUES (?, ?, ?, ?)');
            foreach ($lines as $line) {
                $days = $this->calculateDays($startDate, $endDate);
                $lineStmt->execute([$id, $line['vehicle_id'], $days, $line['applied_daily_price']]);
            }
            
            $this->db->commit();
            return true;
        } catch (Exception $e) {
            $this->db->rollBack();
            throw $e;
        }
    }
    
    public function updateStatus(int $id, string $status, int $userId): bool {
        if (!in_array($status, ['ongoing', 'finished', 'cancelled'], true)) {
            return false;
        }

        // Get current status
        $stmt = $this->db->prepare('SELECT status FROM rental WHERE id = ? AND deleted_at IS NULL');
        $stmt->execute([$id]);
        $rental = $stmt->fetch();

        if ($rental === false) {
            return false;
        }

        $oldStatus = $rental['status'];

        // Check if transition is allowed
        if (!$this->isTransitionAllowed($oldStatus, $status)) {
            return false;
        }

        // Update status
        $stmt = $this->db->prepare('UPDATE rental SET status = ? WHERE id = ? AND deleted_at IS NULL');
        $result = $stmt->execute([$status, $id]);

        // Record history if update succeeded and status changed
        if ($result && $oldStatus !== $status) {
            $this->recordStatusChange($id, $oldStatus, $status, $userId);
        }

        return $result;
    }

    private function isTransitionAllowed(string $fromStatus, string $toStatus): bool {
        $allowedTransitions = [
            'ongoing' => ['finished', 'cancelled'],
            'finished' => [],
            'cancelled' => []
        ];

        return isset($allowedTransitions[$fromStatus]) && in_array($toStatus, $allowedTransitions[$fromStatus], true);
    }

    private function recordStatusChange(int $rentalId, ?string $oldStatus, string $newStatus, int $userId): void {
        $stmt = $this->db->prepare('INSERT INTO rental_status_history (rental_id, old_status, new_status, user_id) VALUES (?, ?, ?, ?)');
        $stmt->execute([$rentalId, $oldStatus, $newStatus, $userId]);
    }

    public function getStatusHistory(int $rentalId): array {
        $stmt = $this->db->prepare('
            SELECT rsh.*, u.name as user_name
            FROM rental_status_history rsh
            JOIN user u ON rsh.user_id = u.id
            WHERE rsh.rental_id = ?
            ORDER BY rsh.changed_at DESC
        ');
        $stmt->execute([$rentalId]);
        return $stmt->fetchAll();
    }
    
    public function delete(int $id): bool {
        // Soft delete
        $stmt = $this->db->prepare('UPDATE rental SET deleted_at = datetime(\'now\') WHERE id = ?');
        return $stmt->execute([$id]);
    }
    
    public function isOwner(int $rentalId, int $userId): bool {
        $stmt = $this->db->prepare('SELECT COUNT(*) FROM rental WHERE id = ? AND user_id = ?');
        $stmt->execute([$rentalId, $userId]);
        return (int) $stmt->fetchColumn() > 0;
    }
    
    private function calculateDays(string $startDate, string $endDate): int {
        $start = new DateTime($startDate);
        $end = new DateTime($endDate);
        $interval = $start->diff($end);
        return $interval->days + 1;
    }
    
    public function getVehiclePrice(int $vehicleId): ?int {
        $stmt = $this->db->prepare('SELECT daily_price FROM vehicle WHERE id = ? AND deleted_at IS NULL');
        $stmt->execute([$vehicleId]);
        $result = $stmt->fetch();
        return $result ? (int) $result['daily_price'] : null;
    }

    // Méthodes pour l'API (TP Webservice)
    public static function lister(?string $statut = null, ?int $limite = null, int $decalage = 0): array
    {
        $db = Flight::get('db');
        $sql = 'SELECT r.*, c.last_name, c.first_name, u.name as user_name
                FROM rental r
                JOIN customer c ON r.customer_id = c.id
                JOIN user u ON r.user_id = u.id
                WHERE r.deleted_at IS NULL';
        $params = [];

        if ($statut !== null && in_array($statut, ['ongoing', 'finished', 'cancelled'], true)) {
            $sql .= ' AND r.status = ?';
            $params[] = $statut;
        }

        $sql .= ' ORDER BY r.id DESC';

        if ($limite !== null) {
            $sql .= ' LIMIT ? OFFSET ?';
            $params[] = $limite;
            $params[] = $decalage;
        }

        $stmt = $db->prepare($sql);
        foreach ($params as $i => $param) {
            $stmt->bindValue($i + 1, $param);
        }
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function compter(?string $statut = null): int
    {
        $db = Flight::get('db');
        $sql = 'SELECT COUNT(*) FROM rental WHERE deleted_at IS NULL';
        $params = [];

        if ($statut !== null && in_array($statut, ['ongoing', 'finished', 'cancelled'], true)) {
            $sql .= ' AND status = ?';
            $params[] = $statut;
        }

        $stmt = $db->prepare($sql);
        foreach ($params as $i => $param) {
            $stmt->bindValue($i + 1, $param);
        }
        $stmt->execute();
        return (int) $stmt->fetchColumn();
    }

    public static function trouver(int $id): ?array
    {
        $db = Flight::get('db');
        $stmt = $db->prepare('
            SELECT r.*, c.last_name, c.first_name, c.phone, c.email, u.name as user_name
            FROM rental r
            JOIN customer c ON r.customer_id = c.id
            JOIN user u ON r.user_id = u.id
            WHERE r.id = ? AND r.deleted_at IS NULL
        ');
        $stmt->execute([$id]);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return $result ?: null;
    }
}
